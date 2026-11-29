@extends('layouts.public')

@section('title', 'PKLoka - Temukan & Daftar PKL Impianmu!')

@section('content')

    <!-- HERO SECTION -->
    <section id="beranda" class="relative overflow-hidden pt-8 pb-12 lg:pt-10 lg:pb-12 bg-gradient-to-b from-[#F4F9F6] via-white to-white">
        <div class="absolute top-0 right-0 -z-10 w-[500px] h-[500px] bg-gradient-to-br from-teal-200/35 to-emerald-100/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-20 left-10 -z-10 w-72 h-72 bg-teal-100/35 rounded-full blur-2xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                <!-- Left Column: Copy & Search -->
                <div class="lg:col-span-6 space-y-5 text-center lg:text-left relative z-10">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-teal-100/90 border border-teal-200 text-[#0F4C3A] text-xs font-semibold shadow-xs">
                        <svg class="w-4 h-4 text-[#0F4C3A] shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Platform Resmi PKL {{ config('pkloka.school_name') }}</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl lg:text-[3.35rem] font-extrabold text-slate-900 tracking-tight leading-[1.08]">
                        Temukan &amp; Daftar <br class="hidden sm:inline">
                        <span class="text-[#0F4C3A]">PKL Impianmu!</span>
                    </h1>

                    <p class="text-sm sm:text-lg text-slate-600 leading-relaxed max-w-xl mx-auto lg:mx-0">
                        PKLoka hadir sebagai platform terpusat yang menghubungkan siswa, mitra perusahaan, dan pihak {{ config('pkloka.school_name') }} dalam penyelenggaraan Praktik Kerja Lapangan.
                    </p>
                </div>

                <!-- Right Column: Illustration -->
                <div class="lg:col-span-6 relative flex justify-center lg:justify-end min-h-[280px] sm:min-h-[380px]">
                    <div class="absolute inset-0 rounded-[48%_0_42%_8%] bg-gradient-to-br from-emerald-100 via-teal-100 to-teal-200/70 opacity-90"></div>
                    <div class="absolute inset-0 rounded-[48%_0_42%_8%] bg-[url('/images/about-building.png')] bg-cover bg-center opacity-70 mix-blend-multiply"></div>
                    <div class="relative w-full max-w-[540px] self-end">
                        <div class="overflow-hidden">
                            <img src="{{ asset('images/hero-students.png') }}"
                                 alt="Siswa PKLoka"
                                 class="mx-auto w-[74%] max-h-[380px] object-contain object-bottom drop-shadow-xl transform hover:scale-[1.02] transition-transform duration-300">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION FITUR UTAMA (5 Fitur Sesuai Infografik) -->
    <section id="fitur" class="py-10 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-6 space-y-1">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Fitur Utama PKLoka</h2>
                <p class="text-sm text-slate-500">Semua kebutuhan pengelolaan PKL terintegrasi dalam satu platform</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-100 hover:border-teal-200 shadow-sm hover:shadow-md transition-all group text-center space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-teal-50 text-[#0F4C3A] flex items-center justify-center group-hover:bg-[#0F4C3A] group-hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm text-slate-800">Pencarian Lowongan</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Filter lowongan otomatis sesuai kompetensi keahlian siswa.</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-100 hover:border-teal-200 shadow-sm hover:shadow-md transition-all group text-center space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-teal-50 text-[#0F4C3A] flex items-center justify-center group-hover:bg-[#0F4C3A] group-hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm text-slate-800">Pendaftaran &amp; Pelacakan</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Kirim lamaran beserta CV dan pantau status seleksi langsung.</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-100 hover:border-teal-200 shadow-sm hover:shadow-md transition-all group text-center space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-teal-50 text-[#0F4C3A] flex items-center justify-center group-hover:bg-[#0F4C3A] group-hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm text-slate-800">Verifikasi Perusahaan</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Kurasi mitra industri resmi oleh admin sekolah sebelum membuka lowongan.</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-100 hover:border-teal-200 shadow-sm hover:shadow-md transition-all group text-center space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-teal-50 text-[#0F4C3A] flex items-center justify-center group-hover:bg-[#0F4C3A] group-hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm text-slate-800">Dashboard &amp; Laporan</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Statistik penempatan per bulan, rasio seleksi, dan ekspor rekap CSV.</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-100 hover:border-teal-200 shadow-sm hover:shadow-md transition-all group text-center space-y-2 sm:col-span-2 lg:col-span-1">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-teal-50 text-[#0F4C3A] flex items-center justify-center group-hover:bg-[#0F4C3A] group-hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-sm text-slate-800">Pengelolaan Profil</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Pembaruan biodata siswa, data instansi, dan keamanan kata sandi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION TENTANG PKLOKA -->
    <section id="tentang" class="py-10 bg-gradient-to-b from-white via-[#F4F9F6] to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 relative">
                    <div class="relative h-52 sm:h-60 rounded-[36%_16%_16%_16%] shadow-xl shadow-teal-900/5 overflow-hidden border border-teal-100">
                        <img src="{{ asset('images/about-building.png') }}"
                             alt="Gedung {{ config('pkloka.school_name') }}"
                             class="w-full h-full object-cover">
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-3">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-teal-100 text-[#0F4C3A] text-xs font-bold">
                        Tentang PKLoka
                    </div>

                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Solusi Digital Pengelolaan PKL untuk {{ config('pkloka.school_name') }}
                    </h2>

                    <p class="text-sm text-slate-600 leading-relaxed">
                        PKLoka dirancang untuk memudahkan proses pencarian, pendaftaran, seleksi, dan pelaporan Praktik Kerja Lapangan secara terstruktur, transparan, dan bebas penumpukan pendaftaran.
                    </p>

                    <div class="lg:hidden space-y-2 pt-2">
                        <p class="flex items-start gap-2.5 text-xs font-semibold text-slate-700"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0F4C3A] text-white text-[10px]">✓</span><span>Terintegrasi untuk Siswa, Perusahaan, dan Sekolah</span></p>
                        <p class="flex items-start gap-2.5 text-xs font-semibold text-slate-700"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0F4C3A] text-white text-[10px]">✓</span><span>Penguncian otomatis saat siswa diterima PKL</span></p>
                        <p class="flex items-start gap-2.5 text-xs font-semibold text-slate-700"><span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0F4C3A] text-white text-[10px]">✓</span><span>Akses aman dengan pembagian peran dan penyimpanan CV privat</span></p>
                    </div>
                </div>

                <div class="hidden lg:block lg:col-span-2 border-l border-teal-200 pl-6 space-y-4 text-xs text-slate-700">
                    <p class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0F4C3A] text-white text-[10px]">✓</span><span>Terintegrasi untuk Siswa, Perusahaan, dan Sekolah</span></p>
                    <p class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0F4C3A] text-white text-[10px]">✓</span><span>Penguncian otomatis saat siswa diterima PKL</span></p>
                    <p class="flex items-start gap-2.5"><span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0F4C3A] text-white text-[10px]">✓</span><span>Keamanan berbasis peran &amp; penyimpanan berkas privat</span></p>
                </div>
            </div>
        </div>
    </section>

@endsection
