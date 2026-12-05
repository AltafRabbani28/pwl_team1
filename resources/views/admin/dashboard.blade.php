@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Administrator')
@section('page_description', 'Rekap penempatan PKL, verifikasi mitra, dan analitik penyerapan jurusan')

@section('content')
<div class="space-y-6 sm:space-y-8">

    <!-- Admin Welcome Header & Quick Export -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-50 text-[#0F4C3A] border border-teal-200">
                {{ config('pkloka.school_name') }}
            </span>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                Selamat datang, {{ auth()->user()->name }}!
            </h2>
            <p class="text-xs sm:text-sm text-slate-500">
                Pantau rekap penempatan siswa, verifikasi perusahaan mitra, dan tren penyerapan per jurusan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.students.create') }}"
               class="px-4 py-2.5 bg-[#0F4C3A] hover:bg-[#0A3629] text-white text-xs font-bold rounded-xl shadow-xs transition inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Siswa</span>
            </a>
            <a href="{{ route('admin.students.export') }}"
               class="px-4 py-2.5 bg-teal-50 hover:bg-teal-100 text-[#0F4C3A] border border-teal-200 text-xs font-bold rounded-xl transition inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Ekspor Rekap CSV</span>
            </a>
        </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between hover:border-teal-300 transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Total Siswa</span>
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-[#0F4C3A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-3xl font-black text-slate-900">{{ $stats['students_total'] }}</p>
                <p class="text-xs text-slate-500 mt-1">
                    <span class="text-[#0F4C3A] font-semibold">{{ $stats['students_placed'] }} Ditempatkan</span> &bull; {{ $stats['students_unplaced'] }} Belum
                </p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between hover:border-teal-300 transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Total Perusahaan</span>
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-[#0F4C3A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-3xl font-black text-slate-900">{{ $stats['companies_total'] }}</p>
                <p class="text-xs text-slate-500 mt-1">
                    <span class="text-emerald-700 font-semibold">{{ $stats['companies_approved'] }} Disetujui</span> &bull; {{ $stats['companies_rejected'] }} Ditolak
                </p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between hover:border-teal-300 transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Lowongan Aktif</span>
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-[#0F4C3A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-3xl font-black text-slate-900">{{ $stats['posts_open'] }}</p>
                <p class="text-xs text-slate-500 mt-1">
                    Dari {{ $stats['posts_total'] }} total lowongan
                </p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between hover:border-teal-300 transition">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">Rasio Penempatan</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
            <div>
                <p class="text-3xl font-black text-slate-900">{{ $stats['placement_rate'] }}%</p>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $stats['applications_total'] }} total lamaran masuk
                </p>
            </div>
        </div>
    </div>

    <!-- Rekap Penempatan Bulanan & Ringkasan Status Lamaran (Data Langsung dari Database) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <!-- Left: Tabel Rekap Progres Penempatan PKL per Bulan -->
        <div class="lg:col-span-7 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-3 border-b border-slate-100">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="font-extrabold text-base text-slate-900">Progres Penempatan PKL</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-50 text-[#0F4C3A] border border-teal-200">
                            {{ $semesterSummary['label'] }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">
                        Rekap bulanan pengajuan dan hasil seleksi PKL siswa kelas XI ({{ $semesterSummary['range_label'] }})
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                    @foreach ($semesterOptions as $opt)
                        <a href="{{ route('admin.dashboard', ['periode' => $opt['key']]) }}"
                           class="px-2.5 py-1 rounded-lg text-[11px] font-bold border transition {{ $semesterSummary['key'] === $opt['key'] ? 'bg-[#0F4C3A] text-white border-[#0F4C3A]' : 'bg-white text-slate-600 border-slate-200 hover:bg-teal-50 hover:text-[#0F4C3A]' }}">
                            {{ $opt['short_label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                <span class="text-slate-600">
                    Total periode ini: <strong class="text-[#0F4C3A]">{{ $semesterSummary['total_accepted'] }} siswa diterima</strong> dari <strong class="text-slate-800">{{ $semesterSummary['total_applications'] }} lamaran masuk</strong>
                </span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                    Tingkat diterima: {{ $semesterSummary['acceptance_rate'] }}%
                </span>
            </div>

            <div class="overflow-x-auto rounded-xl border border-slate-200/80">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wide text-slate-500">
                            <th class="py-2.5 px-3.5">Bulan</th>
                            <th class="py-2.5 px-3 text-center">Lamaran</th>
                            <th class="py-2.5 px-3 text-center">Diterima</th>
                            <th class="py-2.5 px-3 text-center">Menunggu</th>
                            <th class="py-2.5 px-3 text-center">Ditolak</th>
                            <th class="py-2.5 px-3.5 text-right">Rasio</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach ($monthlyPlacements as $item)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-2.5 px-3.5 font-bold text-slate-800 whitespace-nowrap">{{ $item['label'] }}</td>
                                <td class="py-2.5 px-3 text-center font-bold text-slate-900">{{ $item['total'] }}</td>
                                <td class="py-2.5 px-3 text-center">
                                    <span class="inline-flex items-center justify-center min-w-7 px-2 py-0.5 rounded-full text-[11px] font-bold {{ $item['accepted'] > 0 ? 'bg-teal-50 text-[#0F4C3A] border border-teal-200' : 'text-slate-400' }}">
                                        {{ $item['accepted'] }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <span class="inline-flex items-center justify-center min-w-7 px-2 py-0.5 rounded-full text-[11px] font-bold {{ $item['pending'] > 0 ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'text-slate-400' }}">
                                        {{ $item['pending'] }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <span class="inline-flex items-center justify-center min-w-7 px-2 py-0.5 rounded-full text-[11px] font-bold {{ $item['rejected'] > 0 ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'text-slate-400' }}">
                                        {{ $item['rejected'] }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3.5 text-right whitespace-nowrap">
                                    @if ($item['total'] > 0)
                                        <span class="font-bold text-[#0F4C3A]">{{ $item['acceptance_rate'] }}%</span>
                                    @else
                                        <span class="text-slate-300">&mdash;</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-50 border-t border-slate-200/80 text-xs font-extrabold text-slate-900">
                            <td class="py-2.5 px-3.5">Total</td>
                            <td class="py-2.5 px-3 text-center">{{ $semesterSummary['total_applications'] }}</td>
                            <td class="py-2.5 px-3 text-center text-[#0F4C3A]">{{ $semesterSummary['total_accepted'] }}</td>
                            <td class="py-2.5 px-3 text-center text-amber-700">{{ $semesterSummary['total_pending'] }}</td>
                            <td class="py-2.5 px-3 text-center text-rose-700">{{ $semesterSummary['total_rejected'] }}</td>
                            <td class="py-2.5 px-3.5 text-right text-[#0F4C3A]">{{ $semesterSummary['acceptance_rate'] }}%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Right: Ringkasan Persentase Status Lamaran (Diterima / Menunggu / Ditolak) -->
        <div class="lg:col-span-5 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h3 class="font-extrabold text-base text-slate-900">Persentase Status Lamaran</h3>
                <p class="text-xs text-slate-500">Ringkasan jumlah dan persentase seluruh lamaran siswa</p>
            </div>

            <div class="space-y-3 flex-1 flex flex-col justify-center">
                <!-- Total Lamaran Summary Box -->
                <div class="p-4 rounded-xl bg-teal-50/60 border border-teal-200/70 flex items-center justify-between gap-3">
                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-wide text-[#0F4C3A]">Total Lamaran Tercatat</span>
                        <p class="text-2xl font-black text-slate-900 mt-0.5">
                            {{ $stats['applications_total'] }} <span class="text-xs font-semibold text-slate-500">lamaran</span>
                        </p>
                    </div>
                    <div class="px-3 py-2 rounded-xl bg-white border border-teal-200 text-right shrink-0">
                        <span class="block text-lg font-black text-[#0F4C3A] leading-none">{{ $stats['accepted_pct'] }}%</span>
                        <span class="block text-[10px] font-bold uppercase tracking-wide text-slate-500 mt-1">Diterima</span>
                    </div>
                </div>

                <!-- 3-Status Clickable Summary Rows -->
                <a href="{{ route('admin.applications.index', ['status' => 'accepted']) }}"
                   class="block p-3.5 rounded-xl bg-teal-50/40 hover:bg-teal-50 border border-teal-200/70 transition space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#0F4C3A] shrink-0"></span>
                            <div class="min-w-0">
                                <span class="block text-xs font-bold text-slate-900">Diterima</span>
                                <span class="block text-[11px] text-slate-500 truncate">Siswa sudah lolos seleksi mitra</span>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-sm font-black text-slate-900">{{ $stats['applications_accepted'] }}</span>
                            <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-teal-100 text-[#0F4C3A]">{{ $stats['accepted_pct'] }}%</span>
                        </div>
                    </div>
                    <div class="w-full h-2 bg-slate-200/80 rounded-full overflow-hidden">
                        <div class="h-full bg-[#0F4C3A] rounded-full" style="width: {{ $stats['accepted_pct'] }}%"></div>
                    </div>
                </a>

                <a href="{{ route('admin.applications.index', ['status' => 'pending']) }}"
                   class="block p-3.5 rounded-xl bg-amber-50/40 hover:bg-amber-50 border border-amber-200/70 transition space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 shrink-0"></span>
                            <div class="min-w-0">
                                <span class="block text-xs font-bold text-slate-900">Menunggu</span>
                                <span class="block text-[11px] text-slate-500 truncate">Sedang ditinjau oleh perusahaan</span>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-sm font-black text-slate-900">{{ $stats['applications_pending'] }}</span>
                            <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800">{{ $stats['pending_pct'] }}%</span>
                        </div>
                    </div>
                    <div class="w-full h-2 bg-slate-200/80 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-500 rounded-full" style="width: {{ $stats['pending_pct'] }}%"></div>
                    </div>
                </a>

                <a href="{{ route('admin.applications.index', ['status' => 'rejected']) }}"
                   class="block p-3.5 rounded-xl bg-rose-50/40 hover:bg-rose-50 border border-rose-200/70 transition space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-600 shrink-0"></span>
                            <div class="min-w-0">
                                <span class="block text-xs font-bold text-slate-900">Ditolak</span>
                                <span class="block text-[11px] text-slate-500 truncate">Belum memenuhi kriteria mitra</span>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-sm font-black text-slate-900">{{ $stats['applications_rejected'] }}</span>
                            <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-800">{{ $stats['rejected_pct'] }}%</span>
                        </div>
                    </div>
                    <div class="w-full h-2 bg-slate-200/80 rounded-full overflow-hidden">
                        <div class="h-full bg-rose-600 rounded-full" style="width: {{ $stats['rejected_pct'] }}%"></div>
                    </div>
                </a>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                <span class="text-slate-400">Klik kartu status untuk melihat daftar</span>
                <a href="{{ route('admin.applications.index') }}" class="font-bold text-[#0F4C3A] hover:underline shrink-0">
                    Monitoring Lamaran &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Tren Penyerapan Siswa per Jurusan -->
    <div id="majors-absorption-section" class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
            <div>
                <h3 class="font-extrabold text-base text-slate-900">Tren Penyerapan Siswa per Jurusan</h3>
                <p class="text-xs text-slate-500">Ringkasan jumlah siswa diterima, menunggu keputusan, dan total lowongan di setiap kompetensi keahlian</p>
            </div>

            <!-- Satu Tombol Dropdown Ekspor -->
            <div class="relative shrink-0" id="export-dropdown-wrapper">
                <button type="button" id="btn-export-dropdown"
                        onclick="toggleExportDropdown()"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0F4C3A] hover:bg-[#0A3629] text-white text-xs font-bold shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Ekspor</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="export-dropdown-menu"
                     class="hidden absolute right-0 mt-2 w-60 bg-white rounded-xl border border-slate-200 shadow-lg p-1.5 z-30 space-y-1">
                    <a href="{{ route('admin.students.export', ['penempatan' => 'sudah']) }}"
                       onclick="closeExportDropdown()"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-emerald-800 hover:bg-emerald-50 transition">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                        <span>Ekspor Sudah Ditempatkan</span>
                    </a>
                    <a href="{{ route('admin.students.export', ['penempatan' => 'belum']) }}"
                       onclick="closeExportDropdown()"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-amber-800 hover:bg-amber-50 transition">
                        <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                        <span>Ekspor Belum Ditempatkan</span>
                    </a>
                    <div class="border-t border-slate-100 my-1"></div>
                    <a href="{{ route('admin.students.export') }}"
                       onclick="closeExportDropdown()"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                        <span class="w-2 h-2 rounded-full bg-[#0F4C3A] shrink-0"></span>
                        <span>Ekspor Semua Penempatan</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($majorsAbsorption as $major)
                <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/40 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h4 class="text-sm font-bold text-slate-900 truncate">{{ $major->name }}</h4>
                            <p class="text-[11px] text-slate-500">
                                {{ $major->placed_students }} dari {{ $major->total_students }} siswa diterima
                            </p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold shrink-0 {{ $major->absorption_rate >= 50 ? 'bg-teal-100 text-[#0F4C3A]' : 'bg-amber-100 text-amber-800' }}">
                            {{ $major->absorption_rate }}%
                        </span>
                    </div>

                    <div class="w-full h-2 bg-slate-200/80 rounded-full overflow-hidden">
                        <div class="h-full bg-[#0F4C3A] rounded-full transition-all duration-500"
                             style="width: {{ $major->absorption_rate }}%"></div>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <div class="p-2.5 rounded-lg bg-emerald-50/80 border border-emerald-200/70">
                            <span class="block text-[10px] font-bold uppercase tracking-wide text-emerald-700">Diterima</span>
                            <span class="block text-sm font-black text-emerald-900 mt-0.5">{{ $major->placed_students }} <span class="text-[11px] font-semibold text-emerald-700">Siswa</span></span>
                        </div>
                        <div class="p-2.5 rounded-lg bg-amber-50/80 border border-amber-200/70">
                            <span class="block text-[10px] font-bold uppercase tracking-wide text-amber-700">Menunggu</span>
                            <span class="block text-sm font-black text-amber-900 mt-0.5">{{ $major->pending_students }} <span class="text-[11px] font-semibold text-amber-700">Siswa</span></span>
                        </div>
                        <div class="p-2.5 rounded-lg bg-teal-50/80 border border-teal-200/70">
                            <span class="block text-[10px] font-bold uppercase tracking-wide text-[#0F4C3A]">Total Lowongan</span>
                            <span class="block text-sm font-black text-slate-900 mt-0.5">{{ $major->total_posts }} <span class="text-[11px] font-semibold text-slate-600">Lowongan</span></span>
                            <span class="block text-[10px] font-semibold text-[#0F4C3A] mt-0.5">Kuota {{ $major->total_quota }} Siswa</span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-xs text-slate-400 py-6">Belum ada data jurusan.</p>
            @endforelse
        </div>
    </div>

    <!-- Bottom Row: Perusahaan Menunggu Verifikasi & Lamaran Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Pending Companies -->
        <div class="lg:col-span-5 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900">Menunggu Verifikasi Mitra</h3>
                <p class="text-xs text-slate-500">Pendaftaran perusahaan terbaru</p>
            </div>

            <div class="space-y-3">
                @forelse ($pendingCompanies as $companyUser)
                    <div class="p-3.5 rounded-xl border border-slate-100 bg-slate-50/50 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ $companyUser->companyProfile?->company_name ?? $companyUser->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $companyUser->email }} &bull; {{ $companyUser->created_at->format('d M Y') }}</p>
                        </div>
                        <a href="{{ route('admin.companies.index', ['status' => 'pending']) }}"
                           class="px-3 py-1.5 rounded-lg bg-[#0F4C3A] hover:bg-[#0A3629] text-white text-xs font-bold shrink-0 transition">
                            Tinjau
                        </a>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">
                        Semua pendaftaran perusahaan telah diverifikasi.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="lg:col-span-7 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base text-slate-900">Pengajuan Lamaran Terbaru</h3>
                    <p class="text-xs text-slate-500">Aktivitas pendaftaran PKL siswa terkini</p>
                </div>
                <a href="{{ route('admin.applications.index') }}" class="text-xs font-bold text-[#0F4C3A] hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentApplications as $app)
                    <div class="py-3 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ $app->student->user->name }}</p>
                            <p class="text-xs text-slate-500 truncate">
                                {{ $app->post->title }} &bull; <span class="text-slate-700 font-medium">{{ $app->post->company->company_name }}</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="text-[11px] text-slate-400">{{ $app->application_date->format('d M Y') }}</span>
                            @if ($app->status === 'accepted')
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">Diterima</span>
                            @elseif ($app->status === 'rejected')
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-800 border border-rose-200">Ditolak</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Menunggu</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">
                        Belum ada pengajuan lamaran siswa.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    function toggleExportDropdown() {
        const menu = document.getElementById('export-dropdown-menu');
        if (menu) menu.classList.toggle('hidden');
    }

    function closeExportDropdown() {
        const menu = document.getElementById('export-dropdown-menu');
        if (menu) menu.classList.add('hidden');
    }

    document.addEventListener('click', (event) => {
        const wrapper = document.getElementById('export-dropdown-wrapper');
        if (wrapper && !wrapper.contains(event.target)) {
            closeExportDropdown();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeExportDropdown();
    });
</script>
@endpush
@endsection
