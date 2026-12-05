<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\CompanyProfile;
use App\Models\InternshipPost;
use App\Models\Major;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $schoolName = config('pkloka.school_name', 'SMKN 4 Bandar Lampung');

        // 1. Pastikan Admin Sekolah
        User::firstOrCreate(
            ['email' => 'admin@pkloka.test'],
            [
                'name' => 'Admin '.$schoolName,
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        // Ambil ID Jurusan sesuai daftar resmi Bab 3.3.1 (MajorSeeder)
        $pengembanganPerangkatLunak = Major::where('name', 'Pengembangan Perangkat Lunak')->firstOrFail();
        $desainKomunikasiVisual = Major::where('name', 'Desain Komunikasi Visual')->firstOrFail();
        $perhotelan = Major::where('name', 'Perhotelan')->firstOrFail();
        $tataBoga = Major::where('name', 'Tata Boga')->firstOrFail();
        $akuntansi = Major::where('name', 'Akuntansi dan Keuangan Lembaga')->firstOrFail();

        // 2. Perusahaan 1: PT Solusi Teknologi Nusantara (Disetujui)
        $userComp1 = User::firstOrCreate(
            ['email' => 'tech@solusi.test'],
            [
                'name' => 'Budi Hartono (HRD)',
                'password' => Hash::make('password'),
                'role' => User::ROLE_COMPANY,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $comp1 = CompanyProfile::firstOrCreate(
            ['user_id' => $userComp1->id],
            [
                'company_name' => 'PT Solusi Teknologi Nusantara',
                'description' => 'Perusahaan software house di Bandar Lampung yang berfokus pada pengembangan aplikasi web, mobile, dan transformasi digital instansi serta UMKM.',
                'address' => 'Jl. Jenderal Sudirman No. 88, Enggal, Kota Bandar Lampung',
                'contact' => '0812-7234-5678 (HR Department)',
            ]
        );

        $postPerangkatLunak1 = InternshipPost::firstOrCreate(
            ['company_id' => $comp1->id, 'title' => 'Junior Web Developer (Laravel & Tailwind)'],
            [
                'major_id' => $pengembanganPerangkatLunak->id,
                'description' => "Persyaratan:\n1. Memahami dasar pemrograman PHP, HTML, CSS, JavaScript.\n2. Mengenal dasar framework Laravel dan database relasional.\n3. Disiplin, memiliki rasa ingin tahu tinggi, dan mampu bekerja dalam tim.\n\nTugas Utama:\n- Membantu tim engineer mengembangkan fitur modul web.\n- Melakukan pengujian fitur dan dokumentasi kode.",
                'quota' => 3,
                'deadline' => now()->addDays(30)->toDateString(),
            ]
        );

        $postDesain1 = InternshipPost::firstOrCreate(
            ['company_id' => $comp1->id, 'title' => 'UI/UX & Graphic Designer Intern'],
            [
                'major_id' => $desainKomunikasiVisual->id,
                'description' => "Persyaratan:\n1. Mampu mengoperasikan Figma dan Adobe Illustrator/Photoshop.\n2. Memiliki pemahaman tentang tata letak, tipografi, dan hierarki visual.\n3. Membawa portofolio desain visual sederhana.",
                'quota' => 2,
                'deadline' => now()->addDays(25)->toDateString(),
            ]
        );

        // 3. Perusahaan 2: CV Kreasi Media Digital Lampung (Disetujui)
        $userComp2 = User::firstOrCreate(
            ['email' => 'kreasi@media.test'],
            [
                'name' => 'Maya Anggraini (Lead Creative)',
                'password' => Hash::make('password'),
                'role' => User::ROLE_COMPANY,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $comp2 = CompanyProfile::firstOrCreate(
            ['user_id' => $userComp2->id],
            [
                'company_name' => 'CV Kreasi Media Digital Lampung',
                'description' => 'Creative agency dan rumah produksi di Kedaton, Bandar Lampung yang melayani branding, desain grafis, animasi 2D/3D, dan pengembangan konten digital.',
                'address' => 'Jl. Zainal Abidin Pagar Alam No. 45, Kedaton, Kota Bandar Lampung',
                'contact' => '0857-6811-2233 (Studio Kreasi)',
            ]
        );

        $postDesain2 = InternshipPost::firstOrCreate(
            ['company_id' => $comp2->id, 'title' => 'Junior 2D Animator & Illustrator'],
            [
                'major_id' => $desainKomunikasiVisual->id,
                'description' => "Persyaratan:\n1. Menguasai perangkat lunak Adobe After Effects dan Illustrator.\n2. Memahami prinsip dasar animasi dan ilustrasi vektor.\n3. Bersedia belajar membuat aset grafis kampanye digital.",
                'quota' => 2,
                'deadline' => now()->addDays(20)->toDateString(),
            ]
        );

        $postPerangkatLunak2 = InternshipPost::firstOrCreate(
            ['company_id' => $comp2->id, 'title' => 'Frontend & CMS Support Intern'],
            [
                'major_id' => $pengembanganPerangkatLunak->id,
                'description' => "Persyaratan:\n1. Siswa jurusan Pengembangan Perangkat Lunak.\n2. Terbiasa dengan HTML, CSS responsif, dan dasar JavaScript.\n3. Rapi dalam mengelola konten website klien.",
                'quota' => 2,
                'deadline' => now()->addDays(28)->toDateString(),
            ]
        );

        // 4. Perusahaan 3: Hotel Grand Lampung & Convention (Disetujui)
        $userComp3 = User::firstOrCreate(
            ['email' => 'hrd@grandlampung.test'],
            [
                'name' => 'Hendra Pratama (HR Manager)',
                'password' => Hash::make('password'),
                'role' => User::ROLE_COMPANY,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $comp3 = CompanyProfile::firstOrCreate(
            ['user_id' => $userComp3->id],
            [
                'company_name' => 'Hotel Grand Lampung & Convention',
                'description' => 'Hotel bintang 4 terkemuka di pusat Kota Bandar Lampung dengan fasilitas convention hall, restoran internasional, dan standar pelayanan perhotelan profesional.',
                'address' => 'Jl. Raden Intan No. 16, Tanjung Karang Pusat, Kota Bandar Lampung',
                'contact' => '0721-256222 (Ext. HRD 104)',
            ]
        );

        $postPerhotelan = InternshipPost::firstOrCreate(
            ['company_id' => $comp3->id, 'title' => 'Front Office & Hospitality Intern'],
            [
                'major_id' => $perhotelan->id,
                'description' => "Kualifikasi:\n1. Siswa jurusan Perhotelan berpenampilan rapi dan ramah.\n2. Memiliki keterampilan komunikasi yang baik (Bahasa Indonesia & dasar Bahasa Inggris).\n3. Siap mematuhi standar grooming perhotelan.",
                'quota' => 4,
                'deadline' => now()->addDays(40)->toDateString(),
            ]
        );

        $postTataBoga = InternshipPost::firstOrCreate(
            ['company_id' => $comp3->id, 'title' => 'Pastry & Kitchen Assistant Intern'],
            [
                'major_id' => $tataBoga->id,
                'description' => "Kualifikasi:\n1. Siswa jurusan Tata Boga dengan minat kuat di bidang pastry & bakery.\n2. Memahami standar sanitasi dan keamanan pangan.\n3. Disiplin, cekatan, dan mampu bekerja dalam ritme dapur hotel.",
                'quota' => 2,
                'deadline' => now()->addDays(35)->toDateString(),
            ]
        );

        // 5. Perusahaan 4: KAP Marwah & Rekan Bandar Lampung (Disetujui)
        $userComp4 = User::firstOrCreate(
            ['email' => 'kap@marwah.test'],
            [
                'name' => 'Siti Marwah, SE, Ak (Managing Partner)',
                'password' => Hash::make('password'),
                'role' => User::ROLE_COMPANY,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $comp4 = CompanyProfile::firstOrCreate(
            ['user_id' => $userComp4->id],
            [
                'company_name' => 'Kantor Akuntan Publik Marwah & Rekan',
                'description' => 'Firma jasa akuntansi, audit laporan keuangan, dan konsultasi perpajakan terpercaya di Kota Bandar Lampung sejak tahun 2014.',
                'address' => 'Jl. Teuku Umar No. 112, Kedaton, Kota Bandar Lampung',
                'contact' => '0813-6987-5432 (Office Admin)',
            ]
        );

        $postAkuntansi = InternshipPost::firstOrCreate(
            ['company_id' => $comp4->id, 'title' => 'Staf Administrasi & Pembukuan Keuangan'],
            [
                'major_id' => $akuntansi->id,
                'description' => "Persyaratan:\n1. Siswa jurusan Akuntansi dan Keuangan Lembaga.\n2. Menguasai Microsoft Excel dasar (VLOOKUP, SUMIF, Pivot Table).\n3. Teliti, jujur, dan bertanggung jawab terhadap kerahasiaan data.",
                'quota' => 2,
                'deadline' => now()->addDays(18)->toDateString(),
            ]
        );

        // 6. Perusahaan 5: PT Logistik Niaga Lampung (Menunggu verifikasi admin)
        $userComp5 = User::firstOrCreate(
            ['email' => 'info@logistikniaga.test'],
            [
                'name' => 'Denny Kurniawan (Manajer Operasional)',
                'password' => Hash::make('password'),
                'role' => User::ROLE_COMPANY,
                'approval_status' => User::STATUS_PENDING,
            ]
        );

        CompanyProfile::firstOrCreate(
            ['user_id' => $userComp5->id],
            [
                'company_name' => 'PT Logistik Niaga Lampung',
                'description' => 'Penyedia jasa pengiriman kargo dan pergudangan terpadu lintas Sumatra dan Jawa yang beroperasi dekat Pelabuhan Panjang.',
                'address' => 'Jl. Soekarno Hatta Km. 8, Panjang, Kota Bandar Lampung',
                'contact' => '0821-7944-5566 (Customer Relations)',
            ]
        );

        // 7. Perusahaan 6: CV Berkah Jaya Mandiri (Ditolak dengan alasan penolakan)
        $userComp6 = User::firstOrCreate(
            ['email' => 'cs@berkahjaya.test'],
            [
                'name' => 'Rudi Santoso (Pemilik Usaha)',
                'password' => Hash::make('password'),
                'role' => User::ROLE_COMPANY,
                'approval_status' => User::STATUS_REJECTED,
            ]
        );

        CompanyProfile::firstOrCreate(
            ['user_id' => $userComp6->id],
            [
                'company_name' => 'CV Berkah Jaya Mandiri',
                'description' => 'Usaha perdagangan umum dan distribusi perlengkapan kantor.',
                'address' => 'Jl. Pangeran Antasari No. 50, Kedamaian, Kota Bandar Lampung',
                'contact' => '0852-6900-1122',
                'rejection_reason' => 'Profil usaha dan rencana pembimbingan siswa belum melampirkan bidang keahlian yang selaras dengan kompetensi keahlian '.$schoolName.'.',
            ]
        );

        // 8. Siswa 1: Ahmad Fauzan (Pengembangan Perangkat Lunak - Diterima di PT Solusi Teknologi Nusantara)
        $userSiswa1 = User::firstOrCreate(
            ['email' => 'ahmad@siswa.test'],
            [
                'name' => 'Ahmad Fauzan',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $student1 = StudentProfile::firstOrCreate(
            ['user_id' => $userSiswa1->id],
            [
                'nisn' => '0061234501',
                'school_name' => $schoolName,
                'major_id' => $pengembanganPerangkatLunak->id,
                'address' => 'Jl. Pangeran Antasari Gg. Melati No. 12, Sukabumi, Bandar Lampung',
                'phone' => '0812-7100-0101',
            ]
        );

        Application::firstOrCreate(
            ['student_id' => $student1->id, 'post_id' => $postPerangkatLunak1->id],
            [
                'application_date' => now()->subMonths(2)->toDateString(),
                'status' => Application::STATUS_ACCEPTED,
                'portfolio_file' => $this->createDemoPortfolioPdf(
                    'demo-ahmad-fauzan.pdf',
                    'Ahmad Fauzan',
                    'Pengembangan Perangkat Lunak',
                    '1. Aplikasi Sistem Inventaris Lab Komputer berbasis Laravel & PostgreSQL. 2. Website Profil Sekolah Responsif menggunakan Tailwind CSS. 3. API Manajemen Tugas Harian dengan autentikasi sesi dan validasi terstruktur.'
                ),
                'portfolio_url' => null,
                'notes' => 'Saya antusias mempraktikkan kemampuan pengembangan web Laravel yang telah saya pelajari di '.$schoolName.'.',
            ]
        );

        Application::firstOrCreate(
            ['student_id' => $student1->id, 'post_id' => $postPerangkatLunak2->id],
            [
                'application_date' => now()->subMonths(2)->subDays(2)->toDateString(),
                'status' => Application::STATUS_REJECTED,
                'notes' => 'Saya ingin belajar pengelolaan website dan frontend modern.',
                'rejection_reason' => 'Otomatis dibatalkan karena siswa telah diterima di tempat PKL lain.',
            ]
        );

        // 9. Siswa 2: Siti Nurhaliza (Desain Komunikasi Visual - Menunggu di PT Solusi Teknologi Nusantara)
        $userSiswa2 = User::firstOrCreate(
            ['email' => 'siti@siswa.test'],
            [
                'name' => 'Siti Nurhaliza',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $student2 = StudentProfile::firstOrCreate(
            ['user_id' => $userSiswa2->id],
            [
                'nisn' => '0061234502',
                'school_name' => $schoolName,
                'major_id' => $desainKomunikasiVisual->id,
                'address' => 'Jl. Kartini No. 34, Tanjung Karang Pusat, Bandar Lampung',
                'phone' => '0857-7200-0202',
            ]
        );

        Application::firstOrCreate(
            ['student_id' => $student2->id, 'post_id' => $postDesain1->id],
            [
                'application_date' => now()->subDays(2)->toDateString(),
                'status' => Application::STATUS_PENDING,
                'portfolio_file' => $this->createDemoPortfolioPdf(
                    'demo-siti-nurhaliza.pdf',
                    'Siti Nurhaliza',
                    'Desain Komunikasi Visual',
                    '1. Desain UI/UX Aplikasi Pemesanan Kantin Sekolah menggunakan Figma. 2. Seri Poster Digital Kegiatan OSIS & Hari Pendidikan Nasional. 3. Paket Identitas Visual dan Ilustrasi Media Sosial UMKM Lokal.'
                ),
                'portfolio_url' => null,
                'notes' => 'Berikut portofolio desain antarmuka aplikasi dan ilustrasi digital yang pernah saya kerjakan.',
            ]
        );

        // 10. Siswa 3: Dimas Arya (Pengembangan Perangkat Lunak - Menunggu di PT Solusi Teknologi Nusantara)
        $userSiswa3 = User::firstOrCreate(
            ['email' => 'dimas@siswa.test'],
            [
                'name' => 'Dimas Arya',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $student3 = StudentProfile::firstOrCreate(
            ['user_id' => $userSiswa3->id],
            [
                'nisn' => '0061234503',
                'school_name' => $schoolName,
                'major_id' => $pengembanganPerangkatLunak->id,
                'address' => 'Jl. Teuku Umar No. 78, Kedaton, Bandar Lampung',
                'phone' => '0821-7300-0303',
            ]
        );

        Application::firstOrCreate(
            ['student_id' => $student3->id, 'post_id' => $postPerangkatLunak1->id],
            [
                'application_date' => now()->subDay()->toDateString(),
                'status' => Application::STATUS_PENDING,
                'portfolio_file' => $this->createDemoPortfolioPdf(
                    'demo-dimas-arya.pdf',
                    'Dimas Arya',
                    'Pengembangan Perangkat Lunak',
                    '1. Landing Page Katalog Produk UMKM menggunakan HTML5 dan Tailwind CSS. 2. Modul CRUD Data Anggota Ekstrakurikuler berbasis PHP & Laravel. 3. Dashboard Monitoring Absensi Kelas dengan filter data.'
                ),
                'portfolio_url' => null,
                'notes' => 'Saya menguasai dasar Tailwind CSS dan integrasi backend Laravel. Siap belajar dan berkontribusi.',
            ]
        );

        // 11. Siswa 4: Rina Fitriani (Perhotelan - Diterima di Hotel Grand Lampung)
        $userSiswa4 = User::firstOrCreate(
            ['email' => 'rina@siswa.test'],
            [
                'name' => 'Rina Fitriani',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $student4 = StudentProfile::firstOrCreate(
            ['user_id' => $userSiswa4->id],
            [
                'nisn' => '0061234504',
                'school_name' => $schoolName,
                'major_id' => $perhotelan->id,
                'address' => 'Jl. Pramuka No. 20, Rajabasa, Bandar Lampung',
                'phone' => '0813-7400-0404',
            ]
        );

        Application::firstOrCreate(
            ['student_id' => $student4->id, 'post_id' => $postPerhotelan->id],
            [
                'application_date' => now()->subMonth()->toDateString(),
                'status' => Application::STATUS_ACCEPTED,
                'notes' => 'Memiliki pengalaman praktik front office sekolah dan lomba kompetensi siswa bidang perhotelan.',
            ]
        );

        // 12. Siswa 5: Bima Sakti (Pengembangan Perangkat Lunak - Belum Melamar Sama Sekali)
        $userSiswa5 = User::firstOrCreate(
            ['email' => 'bima@siswa.test'],
            [
                'name' => 'Bima Sakti',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        StudentProfile::firstOrCreate(
            ['user_id' => $userSiswa5->id],
            [
                'nisn' => '0061234505',
                'school_name' => $schoolName,
                'major_id' => $pengembanganPerangkatLunak->id,
                'address' => 'Jl. Gajah Mada No. 5, Tanjung Karang Timur, Bandar Lampung',
                'phone' => '0852-7500-0505',
            ]
        );

        // 13. Siswa 6: Nadia Kusuma (Akuntansi dan Keuangan Lembaga - Diterima bulan ini di KAP Marwah & Rekan)
        $userSiswa6 = User::firstOrCreate(
            ['email' => 'nadia@siswa.test'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $student6 = StudentProfile::firstOrCreate(
            ['user_id' => $userSiswa6->id],
            [
                'nisn' => '0061234506',
                'school_name' => $schoolName,
                'major_id' => $akuntansi->id,
                'address' => 'Jl. Sultan Agung No. 19, Way Halim, Bandar Lampung',
                'phone' => '0819-7600-0606',
            ]
        );

        Application::firstOrCreate(
            ['student_id' => $student6->id, 'post_id' => $postAkuntansi->id],
            [
                'application_date' => now()->subDays(3)->toDateString(),
                'status' => Application::STATUS_ACCEPTED,
                'notes' => 'Menguasai pembukuan akuntansi dasar, jurnal umum, dan spreadsheet laporan keuangan.',
            ]
        );

        // 14. Siswa 7: Putri Ayu Lestari (Desain Komunikasi Visual - Diterima 3 bulan lalu di CV Kreasi Media Digital Lampung)
        $userSiswa7 = User::firstOrCreate(
            ['email' => 'putri@siswa.test'],
            [
                'name' => 'Putri Ayu Lestari',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $student7 = StudentProfile::firstOrCreate(
            ['user_id' => $userSiswa7->id],
            [
                'nisn' => '0061234507',
                'school_name' => $schoolName,
                'major_id' => $desainKomunikasiVisual->id,
                'address' => 'Jl. Kimaja No. 27, Way Halim, Bandar Lampung',
                'phone' => '0856-7700-0707',
            ]
        );

        Application::firstOrCreate(
            ['student_id' => $student7->id, 'post_id' => $postDesain2->id],
            [
                'application_date' => now()->subMonths(3)->toDateString(),
                'status' => Application::STATUS_ACCEPTED,
                'portfolio_file' => $this->createDemoPortfolioPdf(
                    'demo-putri-ayu-lestari.pdf',
                    'Putri Ayu Lestari',
                    'Desain Komunikasi Visual',
                    '1. Motion Graphic Promosi Penerimaan Peserta Didik Baru (PPDB). 2. Kumpulan Ilustrasi Vektor Karakter dan Infografis Edukasi Sekolah. 3. Desain Feed Instagram & Banner Kampanye Literasi Digital.'
                ),
                'portfolio_url' => null,
                'notes' => 'Berpengalaman membuat motion graphic dan ilustrasi untuk media sosial sekolah.',
            ]
        );

        // 15. Siswa 8: Reza Pahlevi (Tata Boga - Ditolak di Hotel Grand Lampung)
        $userSiswa8 = User::firstOrCreate(
            ['email' => 'reza@siswa.test'],
            [
                'name' => 'Reza Pahlevi',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STUDENT,
                'approval_status' => User::STATUS_APPROVED,
            ]
        );

        $student8 = StudentProfile::firstOrCreate(
            ['user_id' => $userSiswa8->id],
            [
                'nisn' => '0061234508',
                'school_name' => $schoolName,
                'major_id' => $tataBoga->id,
                'address' => 'Jl. Cut Nyak Dien No. 14, Palapa, Bandar Lampung',
                'phone' => '0822-7800-0808',
            ]
        );

        Application::firstOrCreate(
            ['student_id' => $student8->id, 'post_id' => $postTataBoga->id],
            [
                'application_date' => now()->subDays(6)->toDateString(),
                'status' => Application::STATUS_REJECTED,
                'notes' => 'Saya berminat belajar pengolahan pastry dan roti di dapur hotel.',
                'rejection_reason' => 'Jadwal shift dapur belum sesuai dengan jadwal sekolah pada gelombang ini. Silakan daftar pada gelombang berikutnya.',
            ]
        );
    }

    private function createDemoPortfolioPdf(string $filename, string $studentName, string $majorName, string $summary): string
    {
        $path = 'portfolios/'.$filename;

        if (! Storage::disk('local')->exists($path)) {
            Storage::disk('local')->put($path, self::buildSamplePortfolioPdf($studentName, $majorName, $summary));
        }

        return $path;
    }

    public static function buildSamplePortfolioPdf(string $studentName, string $majorName, string $summary): string
    {
        $escape = static fn (string $text): string => str_replace(
            ['\\', '(', ')'],
            ['\\\\', '\\(', '\\)'],
            preg_replace('/[^\x20-\x7E]/', ' ', $text) ?? ''
        );

        $lines = [
            ['font' => 'F2', 'size' => 18, 'y' => 760, 'text' => 'PORTOFOLIO SISWA PKL - PKLoka'],
            ['font' => 'F1', 'size' => 11, 'y' => 736, 'text' => config('pkloka.school_name', 'SMKN 4 Bandar Lampung')],
            ['font' => 'F2', 'size' => 12, 'y' => 695, 'text' => 'Nama Siswa : '.$studentName],
            ['font' => 'F1', 'size' => 11, 'y' => 675, 'text' => 'Kompetensi Keahlian : '.$majorName],
            ['font' => 'F2', 'size' => 12, 'y' => 635, 'text' => 'Ringkasan Karya & Proyek:'],
        ];

        $y = 615;
        foreach (explode("\n", wordwrap($summary, 78, "\n", true)) as $wrappedLine) {
            $lines[] = ['font' => 'F1', 'size' => 11, 'y' => $y, 'text' => $wrappedLine];
            $y -= 18;
        }

        $stream = "BT\n";
        foreach ($lines as $line) {
            $stream .= sprintf("/%s %d Tf 1 0 0 1 56 %d Tm (%s) Tj\n", $line['font'], $line['size'], $line['y'], $escape($line['text']));
        }
        $stream .= "ET\n";

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>',
            6 => "<< /Length ".strlen($stream)." >>\nstream\n".$stream.'endstream',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];

        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }
}
