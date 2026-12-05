<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\InternshipPost;
use App\Models\Major;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const MONTH_LABELS = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /** Rekap data siswa, statistik pelamaran, progres penempatan per semester SMK, dan tren penyerapan per jurusan. */
    public function index(Request $request): View
    {
        $studentsTotal = StudentProfile::count();
        $studentsPlaced = StudentProfile::whereHas('applications', fn ($q) => $q->accepted())->count();

        $companiesByStatus = User::query()
            ->where('role', User::ROLE_COMPANY)
            ->selectRaw('approval_status, count(*) as total')
            ->groupBy('approval_status')
            ->pluck('total', 'approval_status');

        $applicationsByStatus = Application::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $applicationsAccepted = (int) ($applicationsByStatus[Application::STATUS_ACCEPTED] ?? 0);
        $applicationsPending = (int) ($applicationsByStatus[Application::STATUS_PENDING] ?? 0);
        $applicationsRejected = (int) ($applicationsByStatus[Application::STATUS_REJECTED] ?? 0);
        $applicationsTotal = $applicationsAccepted + $applicationsPending + $applicationsRejected;

        $stats = [
            'students_total' => $studentsTotal,
            'students_placed' => $studentsPlaced,
            'students_unplaced' => max(0, $studentsTotal - $studentsPlaced),
            'placement_rate' => $studentsTotal > 0 ? round(($studentsPlaced / $studentsTotal) * 100) : 0,
            'companies_total' => (int) $companiesByStatus->sum(),
            'companies_pending' => (int) ($companiesByStatus[User::STATUS_PENDING] ?? 0),
            'companies_approved' => (int) ($companiesByStatus[User::STATUS_APPROVED] ?? 0),
            'companies_rejected' => (int) ($companiesByStatus[User::STATUS_REJECTED] ?? 0),
            'posts_total' => InternshipPost::count(),
            'posts_open' => InternshipPost::open()
                ->whereHas('company.user', fn ($q) => $q->where('approval_status', User::STATUS_APPROVED))
                ->count(),
            'applications_total' => $applicationsTotal,
            'applications_pending' => $applicationsPending,
            'applications_accepted' => $applicationsAccepted,
            'applications_rejected' => $applicationsRejected,
            'accepted_pct' => $applicationsTotal > 0 ? round(($applicationsAccepted / $applicationsTotal) * 100, 1) : 0,
            'pending_pct' => $applicationsTotal > 0 ? round(($applicationsPending / $applicationsTotal) * 100, 1) : 0,
            'rejected_pct' => $applicationsTotal > 0 ? round(($applicationsRejected / $applicationsTotal) * 100, 1) : 0,
        ];

        // Progres Penempatan PKL Semester Ganjil SMK per Tahun Ajaran (Jul–Des)
        $now = now();
        $activeAcademicStartYear = (int) $now->format('n') >= 7
            ? (int) $now->format('Y')
            : (int) $now->format('Y') - 1;

        $currentPeriod = $this->buildOddSemesterOption($activeAcademicStartYear);
        $previousPeriod = $this->buildOddSemesterOption($activeAcademicStartYear - 1);

        $semesterOptions = [
            $currentPeriod['key'] => $currentPeriod,
            $previousPeriod['key'] => $previousPeriod,
        ];

        $selectedPeriodKey = (string) $request->query('periode', $currentPeriod['key']);
        $activeSemester = $semesterOptions[$selectedPeriodKey] ?? $currentPeriod;

        $semesterApps = Application::query()
            ->whereDate('application_date', '>=', $activeSemester['start']->toDateString())
            ->whereDate('application_date', '<=', $activeSemester['end']->toDateString())
            ->get(['application_date', 'status']);

        $monthlyPlacements = [];
        for ($i = 0; $i < 6; $i++) {
            $monthDate = $activeSemester['start']->copy()->addMonths($i);
            $key = $monthDate->format('Y-m');

            $monthItems = $semesterApps->filter(
                fn ($app) => $app->application_date && $app->application_date->format('Y-m') === $key
            );

            $acceptedCount = $monthItems->where('status', Application::STATUS_ACCEPTED)->count();
            $pendingCount = $monthItems->where('status', Application::STATUS_PENDING)->count();
            $rejectedCount = $monthItems->where('status', Application::STATUS_REJECTED)->count();
            $totalCount = $monthItems->count();

            $monthlyPlacements[] = [
                'key' => $key,
                'label' => self::MONTH_LABELS[(int) $monthDate->format('n')].' '.$monthDate->format('y'),
                'short_label' => self::MONTH_LABELS[(int) $monthDate->format('n')],
                'accepted' => $acceptedCount,
                'pending' => $pendingCount,
                'rejected' => $rejectedCount,
                'total' => $totalCount,
                'acceptance_rate' => $totalCount > 0 ? round(($acceptedCount / $totalCount) * 100) : 0,
            ];
        }

        $semesterTotalApps = $semesterApps->count();
        $semesterTotalAccepted = $semesterApps->where('status', Application::STATUS_ACCEPTED)->count();
        $semesterTotalPending = $semesterApps->where('status', Application::STATUS_PENDING)->count();
        $semesterTotalRejected = $semesterApps->where('status', Application::STATUS_REJECTED)->count();

        $semesterSummary = [
            'key' => $activeSemester['key'],
            'label' => $activeSemester['label'],
            'short_label' => $activeSemester['short_label'],
            'range_label' => $activeSemester['range_label'],
            'total_applications' => $semesterTotalApps,
            'total_accepted' => $semesterTotalAccepted,
            'total_pending' => $semesterTotalPending,
            'total_rejected' => $semesterTotalRejected,
            'acceptance_rate' => $semesterTotalApps > 0
                ? round(($semesterTotalAccepted / $semesterTotalApps) * 100)
                : 0,
        ];

        // Tren Penyerapan Siswa Berdasarkan Jurusan
        $majorsAbsorption = Major::withCount([
            'studentProfiles as total_students',
            'studentProfiles as placed_students' => fn ($q) => $q->whereHas('applications', fn ($a) => $a->accepted()),
            'studentProfiles as pending_students' => fn ($q) => $q->whereHas('applications', fn ($a) => $a->pending()),
            'internshipPosts as total_posts',
        ])
            ->withSum('internshipPosts as total_quota', 'quota')
            ->orderBy('name')
            ->get()
            ->map(function ($major) {
                $major->unplaced_students = max(0, $major->total_students - $major->placed_students);
                $major->total_quota = (int) ($major->total_quota ?? 0);
                $major->absorption_rate = $major->total_students > 0
                    ? round(($major->placed_students / $major->total_students) * 100)
                    : 0;

                return $major;
            });

        // Perusahaan menunggu persetujuan
        $pendingCompanies = User::where('role', User::ROLE_COMPANY)
            ->where('approval_status', User::STATUS_PENDING)
            ->with('companyProfile')
            ->latest()
            ->take(5)
            ->get();

        // 5 Lamaran siswa terbaru
        $recentApplications = Application::with(['student.user', 'student.major', 'post.company'])
            ->latest('application_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'monthlyPlacements',
            'semesterSummary',
            'semesterOptions',
            'majorsAbsorption',
            'pendingCompanies',
            'recentApplications'
        ));
    }

    /**
     * Membentuk rentang periode PKL Semester Ganjil SMK (Juli–Desember) untuk suatu tahun ajaran.
     *
     * @return array{key: string, label: string, short_label: string, range_label: string, start: Carbon, end: Carbon}
     */
    private function buildOddSemesterOption(int $startYear): array
    {
        $academicYear = $startYear.'/'.($startYear + 1);

        return [
            'key' => "{$startYear}-ganjil",
            'label' => "Semester Ganjil {$academicYear}",
            'short_label' => "TA {$academicYear}",
            'range_label' => "Jul – Des {$startYear}",
            'start' => Carbon::create($startYear, 7, 1)->startOfMonth(),
            'end' => Carbon::create($startYear, 12, 31)->endOfDay(),
        ];
    }
}
