<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CompanyProfile;
use App\Models\InternshipPost;
use App\Models\Major;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\MajorSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Component\Process\Process;
use Tests\TestCase;
use Throwable;

/**
 * Pengujian konkurensi nyata pada PostgreSQL terpisah (database: pkloka_test)
 * untuk memverifikasi penguncian baris (SELECT ... FOR UPDATE / lockForUpdate)
 * saat dua proses menerima pelamar secara serentak pada kuota terakhir.
 */
#[Group('pgsql-concurrency')]
class PostgreSqlConcurrencyTest extends TestCase
{
    private string $previousConnection = 'sqlite';

    private bool $pgsqlReady = false;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previousConnection = (string) config('database.default', 'sqlite');

        try {
            DB::connection('pgsql_test')->getPdo();
            $this->pgsqlReady = true;
        } catch (Throwable $e) {
            $this->markTestSkipped(
                'Database uji PostgreSQL (pkloka_test) tidak tersedia: '.$e->getMessage()
            );
        }

        // Jalankan migrasi bersih dan seeder jurusan di database terpisah pkloka_test
        DB::setDefaultConnection('pgsql_test');
        Artisan::call('migrate:fresh', [
            '--database' => 'pgsql_test',
            '--force' => true,
        ]);
        $this->seed(MajorSeeder::class);
    }

    protected function tearDown(): void
    {
        if ($this->pgsqlReady) {
            DB::purge('pgsql_test');
        }
        DB::setDefaultConnection($this->previousConnection);

        parent::tearDown();
    }

    public function test_concurrent_accept_on_last_quota_slot_allows_only_one_student_on_postgresql(): void
    {
        $major = Major::where('name', 'Pengembangan Perangkat Lunak')->firstOrFail();

        $compUser = User::create([
            'name' => 'HRD Konkurensi',
            'email' => 'hrd-conc@test.com',
            'password' => 'password',
            'role' => User::ROLE_COMPANY,
            'approval_status' => User::STATUS_APPROVED,
        ]);
        $company = CompanyProfile::create([
            'user_id' => $compUser->id,
            'company_name' => 'PT Konkurensi Lampung',
            'address' => 'Jl. Sudirman, Bandar Lampung',
            'contact' => '0812-7000-9001',
        ]);

        // Kuota 2, namun 1 kursi sudah terisi -> tersisa tepat 1 kursi terakhir
        $post = InternshipPost::create([
            'company_id' => $company->id,
            'major_id' => $major->id,
            'title' => 'Junior Backend Developer',
            'description' => 'Pengujian konkurensi kuota terakhir PostgreSQL',
            'quota' => 2,
            'deadline' => now()->addDays(14)->toDateString(),
        ]);

        $students = [];
        for ($i = 1; $i <= 3; $i++) {
            $u = User::create([
                'name' => "Siswa Konkurensi {$i}",
                'email' => "conc-siswa{$i}@test.com",
                'password' => 'password',
                'role' => User::ROLE_STUDENT,
                'approval_status' => User::STATUS_APPROVED,
            ]);
            $students[$i] = StudentProfile::create([
                'user_id' => $u->id,
                'nisn' => '006770000'.$i,
                'school_name' => config('pkloka.school_name'),
                'major_id' => $major->id,
            ]);
        }

        // Kursi 1 sudah terisi
        Application::create([
            'student_id' => $students[1]->id,
            'post_id' => $post->id,
            'application_date' => today(),
            'status' => Application::STATUS_ACCEPTED,
        ]);

        // Dua pelamar memperebutkan 1 kursi terakhir secara serentak
        $appA = Application::create([
            'student_id' => $students[2]->id,
            'post_id' => $post->id,
            'application_date' => today(),
            'status' => Application::STATUS_PENDING,
        ]);
        $appB = Application::create([
            'student_id' => $students[3]->id,
            'post_id' => $post->id,
            'application_date' => today(),
            'status' => Application::STATUS_PENDING,
        ]);

        // Jalankan 2 proses PHP paralel yang disinkronkan di barrier file sebelum memanggil accept()
        $results = $this->runConcurrentAcceptWorkers([
            ['company_user_id' => $compUser->id, 'application_id' => $appA->id],
            ['company_user_id' => $compUser->id, 'application_id' => $appB->id],
        ]);

        $successCount = count(array_filter($results, fn (array $r) => ($r['type'] ?? null) === 'success'));
        $errorCount = count(array_filter($results, fn (array $r) => ($r['type'] ?? null) === 'error'));

        $this->assertSame(1, $successCount, 'Harus tepat 1 proses yang berhasil menerima pelamar. Output: '.json_encode($results));
        $this->assertSame(1, $errorCount, 'Proses kedua harus gagal karena kuota penuh. Output: '.json_encode($results));

        $errorResult = array_values(array_filter($results, fn (array $r) => ($r['type'] ?? null) === 'error'))[0];
        $this->assertSame('Kuota lowongan sudah penuh.', $errorResult['message']);

        // Verifikasi kondisi akhir database PostgreSQL: tepat 2 diterima (tidak pernah melebihi kuota)
        $acceptedTotal = Application::where('post_id', $post->id)
            ->where('status', Application::STATUS_ACCEPTED)
            ->count();
        $pendingTotal = Application::where('post_id', $post->id)
            ->where('status', Application::STATUS_PENDING)
            ->count();

        $this->assertSame(2, $acceptedTotal);
        $this->assertSame(1, $pendingTotal);
    }

    public function test_concurrent_accept_same_student_by_two_companies_allows_only_one_on_postgresql(): void
    {
        $major = Major::where('name', 'Pengembangan Perangkat Lunak')->firstOrFail();

        $comp1User = User::create([
            'name' => 'HRD Perusahaan 1',
            'email' => 'conc-c1@test.com',
            'password' => 'password',
            'role' => User::ROLE_COMPANY,
            'approval_status' => User::STATUS_APPROVED,
        ]);
        $comp1 = CompanyProfile::create([
            'user_id' => $comp1User->id,
            'company_name' => 'PT Serentak Satu',
            'address' => 'Bandar Lampung',
            'contact' => '0812-7000-9101',
        ]);
        $post1 = InternshipPost::create([
            'company_id' => $comp1->id,
            'major_id' => $major->id,
            'title' => 'Posisi Satu',
            'description' => 'Desc 1',
            'quota' => 3,
            'deadline' => now()->addDays(14)->toDateString(),
        ]);

        $comp2User = User::create([
            'name' => 'HRD Perusahaan 2',
            'email' => 'conc-c2@test.com',
            'password' => 'password',
            'role' => User::ROLE_COMPANY,
            'approval_status' => User::STATUS_APPROVED,
        ]);
        $comp2 = CompanyProfile::create([
            'user_id' => $comp2User->id,
            'company_name' => 'PT Serentak Dua',
            'address' => 'Bandar Lampung',
            'contact' => '0812-7000-9102',
        ]);
        $post2 = InternshipPost::create([
            'company_id' => $comp2->id,
            'major_id' => $major->id,
            'title' => 'Posisi Dua',
            'description' => 'Desc 2',
            'quota' => 3,
            'deadline' => now()->addDays(14)->toDateString(),
        ]);

        $studentUser = User::create([
            'name' => 'Siswa Diperebutkan',
            'email' => 'conc-rebut@test.com',
            'password' => 'password',
            'role' => User::ROLE_STUDENT,
            'approval_status' => User::STATUS_APPROVED,
        ]);
        $student = StudentProfile::create([
            'user_id' => $studentUser->id,
            'nisn' => '0067700099',
            'school_name' => config('pkloka.school_name'),
            'major_id' => $major->id,
        ]);

        $app1 = Application::create([
            'student_id' => $student->id,
            'post_id' => $post1->id,
            'application_date' => today(),
            'status' => Application::STATUS_PENDING,
        ]);
        $app2 = Application::create([
            'student_id' => $student->id,
            'post_id' => $post2->id,
            'application_date' => today(),
            'status' => Application::STATUS_PENDING,
        ]);

        $results = $this->runConcurrentAcceptWorkers([
            ['company_user_id' => $comp1User->id, 'application_id' => $app1->id],
            ['company_user_id' => $comp2User->id, 'application_id' => $app2->id],
        ]);

        $successCount = count(array_filter($results, fn (array $r) => ($r['type'] ?? null) === 'success'));
        $errorCount = count(array_filter($results, fn (array $r) => ($r['type'] ?? null) === 'error'));

        $this->assertSame(1, $successCount, 'Siswa hanya boleh diterima oleh tepat 1 perusahaan. Output: '.json_encode($results));
        $this->assertSame(1, $errorCount, 'Perusahaan kedua harus gagal menerima siswa yang sudah diterima. Output: '.json_encode($results));

        $acceptedCount = Application::where('student_id', $student->id)
            ->where('status', Application::STATUS_ACCEPTED)
            ->count();
        $rejectedCount = Application::where('student_id', $student->id)
            ->where('status', Application::STATUS_REJECTED)
            ->count();

        $this->assertSame(1, $acceptedCount);
        $this->assertSame(1, $rejectedCount);
    }

    /**
     * Menjalankan dua proses PHP paralel yang menunggu pada barrier bersama lalu
     * memanggil Company\ApplicantController::accept secara serentak ke PostgreSQL pkloka_test.
     *
     * @param  array<int, array{company_user_id: int, application_id: int}>  $jobs
     * @return array<int, array{type: ?string, message: ?string}>
     */
    private function runConcurrentAcceptWorkers(array $jobs): array
    {
        $pgConfig = config('database.connections.pgsql_test');
        $barrierDir = storage_path('framework/testing/pg_barrier_'.bin2hex(random_bytes(6)));
        mkdir($barrierDir, 0777, true);

        $goFile = $barrierDir.DIRECTORY_SEPARATOR.'go';
        $workerScript = <<<'PHP'
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$companyUserId = (int) $argv[1];
$applicationId = (int) $argv[2];
$readyFile = $argv[3];
$goFile = $argv[4];

Illuminate\Support\Facades\DB::setDefaultConnection('pgsql_test');
$user = App\Models\User::findOrFail($companyUserId);
$application = App\Models\Application::findOrFail($applicationId);

$request = Illuminate\Http\Request::create("/company/applications/{$applicationId}/accept", 'PATCH');
$session = $app->make('session.store');
$session->start();
$request->setLaravelSession($session);
$request->setUserResolver(fn () => $user);

// Tandai worker sudah siap lalu tunggu sinyal serentak dari proses induk
file_put_contents($readyFile, 'ready');
$deadline = microtime(true) + 10.0;
while (! file_exists($goFile) && microtime(true) < $deadline) {
    usleep(1000);
}

$controller = $app->make(App\Http\Controllers\Company\ApplicantController::class);
$controller->accept($request, $application);

$type = $session->has('success') ? 'success' : ($session->has('error') ? 'error' : null);
$message = $type ? $session->get($type) : null;

echo json_encode(['type' => $type, 'message' => $message], JSON_UNESCAPED_UNICODE);
PHP;

        $env = array_merge($_ENV, [
            'APP_ENV' => 'testing',
            'DB_CONNECTION' => 'pgsql_test',
            'PGSQL_TEST_HOST' => (string) ($pgConfig['host'] ?? '127.0.0.1'),
            'PGSQL_TEST_PORT' => (string) ($pgConfig['port'] ?? '5432'),
            'PGSQL_TEST_DATABASE' => (string) ($pgConfig['database'] ?? 'pkloka_test'),
            'PGSQL_TEST_USERNAME' => (string) ($pgConfig['username'] ?? 'postgres'),
            'PGSQL_TEST_PASSWORD' => (string) ($pgConfig['password'] ?? ''),
            'SESSION_DRIVER' => 'array',
            'CACHE_STORE' => 'array',
        ]);

        $processes = [];
        $readyFiles = [];

        try {
            foreach ($jobs as $index => $job) {
                $readyFile = $barrierDir.DIRECTORY_SEPARATOR."ready_{$index}";
                $readyFiles[] = $readyFile;

                $process = new Process(
                    [PHP_BINARY, '-r', $workerScript, (string) $job['company_user_id'], (string) $job['application_id'], $readyFile, $goFile],
                    base_path(),
                    $env,
                    null,
                    30
                );
                $process->start();
                $processes[] = $process;
            }

            // Tunggu sampai seluruh worker selesai booting Laravel sebelum dilepas bersamaan
            $waitDeadline = microtime(true) + 15.0;
            while (microtime(true) < $waitDeadline) {
                $allReady = true;
                foreach ($readyFiles as $rf) {
                    if (! file_exists($rf)) {
                        $allReady = false;
                        break;
                    }
                }
                if ($allReady) {
                    break;
                }
                usleep(5000);
            }

            // Lepas semua worker pada saat yang sama
            file_put_contents($goFile, 'go');

            $results = [];
            foreach ($processes as $idx => $process) {
                $process->wait();
                $this->assertTrue(
                    $process->isSuccessful(),
                    "Worker #{$idx} gagal (exit {$process->getExitCode()}): ".$process->getErrorOutput().' '.$process->getOutput()
                );

                $decoded = json_decode(trim($process->getOutput()), true);
                $this->assertIsArray($decoded, "Output worker #{$idx} bukan JSON valid: ".$process->getOutput());
                $results[] = $decoded;
            }

            return $results;
        } finally {
            foreach (glob($barrierDir.DIRECTORY_SEPARATOR.'*') ?: [] as $f) {
                @unlink($f);
            }
            @rmdir($barrierDir);
        }
    }
}
