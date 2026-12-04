<!DOCTYPE html>
<html lang="{{ session('locale', 'id') }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        {{ session('locale', 'id') === 'id' ? 'Beranda - DONE CELL' : 'Home - DONE CELL' }}
    </title>

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html {
            font-size: 16px;
        }
    </style>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

@php
    $locale = session('locale', 'id');
    $isId = $locale === 'id';

    $user = session('user', []);
    $activeRequest = session('activeRequest');

    $userName = $user['name'] ?? 'User';
@endphp

{{-- NAVBAR --}}
<nav class="relative z-20 bg-[#080e1a]/95 border-b border-[#1a2744]">
    <div class="max-w-7xl mx-auto px-5 md:px-8">
        <div class="h-16 flex items-center justify-between">

            {{-- LOGO --}}
            <a href="/customer/home" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-[#22d3ee] flex items-center justify-center">
                    <span class="text-sm font-black text-[#080e1a]">D</span>
                </div>

                <span class="font-bold tracking-tight text-base">
                    DONE <span class="text-[#22d3ee]">CELL</span>
                </span>
            </a>

            {{-- NAV LINKS --}}
            <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="/customer/home" class="text-[#22d3ee]">
                    {{ $isId ? 'Beranda' : 'Home' }}
                </a>

                <a href="/select-brand" class="text-[#a0aec0] hover:text-[#22d3ee] transition">
                    {{ $isId ? 'Servis HP' : 'Repair' }}
                </a>

                <a href="/repair-history" class="text-[#a0aec0] hover:text-[#22d3ee] transition">
                    {{ $isId ? 'Riwayat' : 'History' }}
                </a>

                <a href="/about" class="text-[#a0aec0] hover:text-[#22d3ee] transition">
                    {{ $isId ? 'Tentang Kami' : 'Notifications' }}
                </a>
            </div>

            {{-- USER --}}
            <div class="flex items-center gap-2.5">
                <a href="/notifications"
                   class="relative w-8 h-8 rounded-full border border-[#263650]
                          flex items-center justify-center text-sm
                          hover:border-[#22d3ee] transition">
                    🔔
                </a>

                <a href="/profile"
                   class="flex items-center gap-2 p-1.5 pr-3 rounded-full
                          bg-[#0f1729] border border-[#1a2744] hover:border-[#22d3ee] transition">

                    <div class="w-6 h-6 rounded-full bg-[#22d3ee]/15
                                flex items-center justify-center text-xs">
                        👤
                    </div>

                    <span class="hidden sm:block text-xs font-semibold">
                        {{ $userName }}
                    </span>
                </a>
            </div>

        </div>
    </div>
</nav>


{{-- HERO --}}
<section class="relative">
    <div class="relative min-h-[420px] md:min-h-[465px] overflow-hidden">

        <img src="/images/phone-bg-1.png"
             alt="Smartphone Repair"
             class="absolute inset-0 w-full h-full object-cover opacity-35">

        <div class="absolute inset-0 bg-gradient-to-r
                    from-[#080e1a] via-[#080e1a]/90 to-[#080e1a]/50">
        </div>

        <div class="absolute inset-0 bg-gradient-to-t
                    from-[#080e1a] via-transparent to-transparent">
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 md:px-8
                    min-h-[420px] md:min-h-[465px]
                    flex items-center">

            <div class="max-w-xl py-12">

                <div class="inline-flex items-center gap-2
                            px-4 py-2 rounded-full
                            bg-[#22d3ee]/10 border border-[#22d3ee]/20
                            text-[#22d3ee] text-xs font-semibold mb-6">

                    <span class="w-2 h-2 rounded-full bg-[#22d3ee]"></span>
                    DONE CELL SERVICE
                </div>

                <h1 class="text-3xl md:text-5xl font-extrabold
                           leading-tight tracking-tight">

                    {{ $isId ? 'HP Bermasalah?' : 'Phone Problem?' }}

                    <span class="block text-[#22d3ee]">
                        {{ $isId ? 'Kami Siap Membantu.' : 'We Are Here To Help.' }}
                    </span>
                </h1>

                <p class="text-[#a0aec0] text-sm md:text-base
                          leading-relaxed mt-5 max-w-lg">
                    {{ $isId
                        ? 'Temukan solusi terbaik untuk kerusakan HP Anda. Pilih perangkat, periksa kerusakan, dan dapatkan estimasi biaya servis dengan mudah.'
                        : 'Find the best solution for your phone problems. Select your device, check the damage, and get a repair estimate easily.' }}
                </p>

                <div class="flex flex-wrap gap-3 mt-6">

                    <a href="/select-brand"
                       class="px-6 py-3 rounded-xl
                              bg-[#22d3ee] text-[#07111f]
                              font-bold text-sm
                              hover:bg-cyan-300 hover:-translate-y-1
                              transition shadow-lg shadow-cyan-500/10">

                        {{ $isId ? 'Mulai Servis Sekarang' : 'Start Repair Now' }}
                        <span class="ml-2">→</span>
                    </a>

                    <a href="/repair-history"
                       class="px-6 py-3 rounded-xl
                              bg-white/5 border border-white/15
                              font-semibold text-sm hover:bg-white/10 transition">

                        {{ $isId ? 'Lihat Riwayat' : 'View History' }}
                    </a>
                </div>

                {{-- SMALL INFO --}}
                <div class="flex flex-wrap gap-6 mt-9">
                    <div>
                        <p class="text-lg font-bold text-[#22d3ee]">Easy</p>
                        <p class="text-xs text-[#718096]">
                            {{ $isId ? 'Proses sederhana' : 'Simple process' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-lg font-bold text-[#22d3ee]">Clear</p>
                        <p class="text-xs text-[#718096]">
                            {{ $isId ? 'Estimasi transparan' : 'Clear estimates' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-lg font-bold text-[#22d3ee]">Fast</p>
                        <p class="text-xs text-[#718096]">
                            {{ $isId ? 'Mudah digunakan' : 'Easy to use' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


{{-- QUICK REPAIR PANEL --}}
<section class="relative z-10 max-w-7xl mx-auto px-5 md:px-8 -mt-6">
    <div class="bg-[#0f1729] border border-[#263650]
                rounded-2xl shadow-2xl p-4 md:p-5">

        <div class="flex flex-col md:flex-row md:items-center
                    justify-between gap-4">

            <div>
                <p class="text-xs text-[#22d3ee] font-semibold tracking-wider uppercase">
                    {{ $isId ? 'Butuh bantuan?' : 'Need assistance?' }}
                </p>

                <h2 class="text-base md:text-lg font-bold mt-1">
                    {{ $isId ? 'Mulai dari masalah HP Anda.' : 'Start with your phone problem.' }}
                </h2>

                <p class="text-xs text-[#8892a4] mt-1.5">
                    {{ $isId
                        ? 'Pilih merek HP untuk melihat pilihan servis yang tersedia.'
                        : 'Choose your phone brand to see available repair options.' }}
                </p>
            </div>

            <a href="/select-brand"
               class="shrink-0 text-center px-6 py-3
                      rounded-xl bg-[#22d3ee]
                      text-[#07111f] font-bold text-xs
                      hover:bg-cyan-300 transition">

                {{ $isId ? 'Pilih Perangkat' : 'Choose Device' }} →
            </a>

        </div>
    </div>
</section>


{{-- MAIN CONTENT --}}
<main class="max-w-7xl mx-auto px-5 md:px-8 pt-10 pb-10">

    {{-- POPULAR SERVICES --}}
    <section class="mb-11">

        <div class="flex items-end justify-between mb-5">
            <div>
                <p class="text-[10px] text-[#22d3ee] font-bold uppercase tracking-[2px]">
                    {{ $isId ? 'Layanan Kami' : 'Our Services' }}
                </p>

                <h2 class="text-lg md:text-xl font-bold mt-1.5">
                    {{ $isId ? 'Solusi untuk HP Anda' : 'Solutions For Your Phone' }}
                </h2>

                <p class="text-xs text-[#718096] mt-1.5">
                    {{ $isId ? 'Berbagai jenis perbaikan yang tersedia.' : 'Various repair services available.' }}
                </p>
            </div>

            <a href="/select-brand"
               class="hidden sm:block text-xs text-[#22d3ee] hover:text-cyan-300 transition">
                {{ $isId ? 'Lihat semua →' : 'View all →' }}
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">

            {{-- LCD --}}
            <a href="/select-brand"
               class="group relative overflow-hidden rounded-xl
                      bg-[#0f1729] border border-[#1a2744]
                      p-3.5 hover:border-[#22d3ee]/60
                      hover:-translate-y-1 transition">

                <div class="absolute -right-8 -top-8 w-24 h-24
                            rounded-full bg-cyan-500/5 blur-2xl">
                </div>

                <div class="relative z-10">
                    <div class="w-9 h-9 rounded-lg bg-cyan-500/10
                                flex items-center justify-center text-base mb-3">
                        📱
                    </div>

                    <h3 class="font-bold text-sm">LCD</h3>

                    <p class="text-[11px] text-[#8892a4] mt-1.5 leading-relaxed">
                        {{ $isId ? 'Perbaikan dan penggantian layar.' : 'Screen repair and replacement.' }}
                    </p>

                    <div class="mt-3 text-[#22d3ee] text-[11px] font-semibold">
                        {{ $isId ? 'Selengkapnya' : 'Learn more' }} →
                    </div>
                </div>
            </a>


            {{-- BATTERY --}}
            <a href="/select-brand"
               class="group relative overflow-hidden rounded-xl
                      bg-[#0f1729] border border-[#1a2744]
                      p-3.5 hover:border-[#22d3ee]/60
                      hover:-translate-y-1 transition">

                <div class="absolute -right-8 -top-8 w-24 h-24
                            rounded-full bg-cyan-500/5 blur-2xl">
                </div>

                <div class="relative z-10">
                    <div class="w-9 h-9 rounded-lg bg-cyan-500/10
                                flex items-center justify-center text-base mb-3">
                        🔋
                    </div>

                    <h3 class="font-bold text-sm">Battery</h3>

                    <p class="text-[11px] text-[#8892a4] mt-1.5 leading-relaxed">
                        {{ $isId ? 'Penggantian baterai HP.' : 'Phone battery replacement.' }}
                    </p>

                    <div class="mt-3 text-[#22d3ee] text-[11px] font-semibold">
                        {{ $isId ? 'Selengkapnya' : 'Learn more' }} →
                    </div>
                </div>
            </a>


            {{-- BUTTON --}}
            <a href="/select-brand"
               class="group relative overflow-hidden rounded-xl
                      bg-[#0f1729] border border-[#1a2744]
                      p-3.5 hover:border-[#22d3ee]/60
                      hover:-translate-y-1 transition">

                <div class="absolute -right-8 -top-8 w-24 h-24
                            rounded-full bg-cyan-500/5 blur-2xl">
                </div>

                <div class="relative z-10">
                    <div class="w-9 h-9 rounded-lg bg-cyan-500/10
                                flex items-center justify-center text-base mb-3">
                        🔘
                    </div>

                    <h3 class="font-bold text-sm">Button</h3>

                    <p class="text-[11px] text-[#8892a4] mt-1.5 leading-relaxed">
                        {{ $isId ? 'Perbaikan tombol HP.' : 'Phone button repair.' }}
                    </p>

                    <div class="mt-3 text-[#22d3ee] text-[11px] font-semibold">
                        {{ $isId ? 'Selengkapnya' : 'Learn more' }} →
                    </div>
                </div>
            </a>


            {{-- DEAD PHONE --}}
            <a href="/select-brand"
               class="group relative overflow-hidden rounded-xl
                      bg-[#0f1729] border border-[#1a2744]
                      p-3.5 hover:border-[#22d3ee]/60
                      hover:-translate-y-1 transition">

                <div class="absolute -right-8 -top-8 w-24 h-24
                            rounded-full bg-cyan-500/5 blur-2xl">
                </div>

                <div class="relative z-10">
                    <div class="w-9 h-9 rounded-lg bg-cyan-500/10
                                flex items-center justify-center text-base mb-3">
                        ⚡
                    </div>

                    <h3 class="font-bold text-sm">Dead Phone</h3>

                    <p class="text-[11px] text-[#8892a4] mt-1.5 leading-relaxed">
                        {{ $isId ? 'Mengatasi HP tidak menyala.' : 'Fix phones that will not turn on.' }}
                    </p>

                    <div class="mt-3 text-[#22d3ee] text-[11px] font-semibold">
                        {{ $isId ? 'Selengkapnya' : 'Learn more' }} →
                    </div>
                </div>
            </a>

        </div>

        <p class="text-[10px] text-[#64748b] mt-3">
            {{ $isId
                ? 'Jenis layanan dan estimasi harga dapat berbeda berdasarkan model serta kondisi HP.'
                : 'Services and estimated prices may vary depending on phone model and condition.' }}
        </p>

    </section>


    {{-- ACTIVE REPAIR --}}
    <section class="mb-11">

        <div class="flex items-end justify-between mb-5">
            <div>
                <p class="text-[10px] text-[#22d3ee] font-bold uppercase tracking-[2px]">
                    {{ $isId ? 'Aktivitas Anda' : 'Your Activity' }}
                </p>

                <h2 class="text-lg md:text-xl font-bold mt-1.5">
                    {{ $isId ? 'Status Servis' : 'Repair Status' }}
                </h2>

                <p class="text-xs text-[#718096] mt-1.5">
                    {{ $isId ? 'Pantau permintaan servis terbaru Anda.' : 'Track your latest repair request.' }}
                </p>
            </div>

            <a href="/repair-history"
               class="text-xs text-[#22d3ee] hover:text-cyan-300 transition">
                {{ $isId ? 'Riwayat →' : 'History →' }}
            </a>
        </div>

        @if($activeRequest)

            <a href="/repair-history"
               class="block bg-[#0f1729] border border-[#1a2744]
                      rounded-xl p-4
                      hover:border-[#22d3ee]/50 transition">

                <div class="flex flex-col sm:flex-row sm:items-center
                            justify-between gap-4">

                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-cyan-500/10
                                    flex items-center justify-center text-lg">
                            📱
                        </div>

                        <div>
                            <h3 class="font-bold text-base">
                                {{ $activeRequest['brand'] ?? 'Unknown Brand' }}
                                {{ $activeRequest['model'] ?? '' }}
                            </h3>

                            <p class="text-xs text-[#8892a4] mt-1">
                                {{ $activeRequest['damageName'] ?? 'Repair Request' }}
                            </p>
                        </div>
                    </div>

                    <span class="w-fit px-3 py-1.5 rounded-full
                                 bg-cyan-500/10 text-cyan-400
                                 text-[11px] font-semibold">
                        {{ $isId ? 'Menunggu' : 'Waiting' }}
                    </span>
                </div>

                <div class="mt-4 pt-4 border-t border-[#1a2744]
                            flex justify-between text-[11px] text-[#718096]">

                    <span>
                        #{{ $activeRequest['requestId'] ?? 'REQ-001' }}
                    </span>

                    <span class="text-[#22d3ee]">
                        {{ $isId ? 'Lihat detail →' : 'View details →' }}
                    </span>
                </div>
            </a>

        @else

            <div class="relative overflow-hidden rounded-xl
                        bg-[#0f1729] border border-[#1a2744]
                        p-5 md:p-6 text-center">

                <div class="absolute w-52 h-52 rounded-full
                            bg-cyan-500/5 blur-3xl
                            left-1/2 top-1/2 -translate-x-1/2
                            -translate-y-1/2">
                </div>

                <div class="relative z-10">
                    <div class="w-9 h-9 rounded-lg bg-cyan-500/10 mx-auto
                                flex items-center justify-center text-lg">
                        🔧
                    </div>

                    <h3 class="text-sm font-bold mt-3">
                        {{ $isId ? 'Belum Ada Permintaan Servis' : 'No Repair Requests Yet' }}
                    </h3>

                    <p class="text-xs text-[#8892a4] mt-2 max-w-md mx-auto">
                        {{ $isId
                            ? 'Anda belum memiliki permintaan servis. Mulai pemeriksaan HP Anda sekarang.'
                            : 'You have no repair requests yet. Start checking your phone now.' }}
                    </p>

                    <a href="/select-brand"
                       class="inline-flex items-center gap-2
                              mt-4 px-4 py-2 rounded-lg
                              bg-[#22d3ee] text-[#07111f]
                              text-xs font-bold hover:bg-cyan-300 transition">

                        {{ $isId ? 'Mulai Servis' : 'Start Repair' }} →
                    </a>
                </div>
            </div>

        @endif

    </section>


    {{-- HOW IT WORKS --}}
    <section class="mb-11">

        <div class="text-center mb-6">
            <p class="text-[10px] text-[#22d3ee] font-bold uppercase tracking-[2px]">
                {{ $isId ? 'Proses Servis' : 'Repair Process' }}
            </p>

            <h2 class="text-lg md:text-xl font-bold mt-1.5">
                {{ $isId ? 'Semudah Tiga Langkah' : 'As Easy As Three Steps' }}
            </h2>

            <p class="text-xs text-[#718096] mt-2">
                {{ $isId ? 'Tidak perlu bingung, ikuti proses sederhana berikut.' : 'No confusion, just follow these simple steps.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="relative text-center px-3">
                <div class="w-10 h-10 mx-auto rounded-xl
                            bg-cyan-500/10 border border-cyan-400/20
                            flex items-center justify-center text-lg">
                    📱
                </div>

                <span class="block text-[10px] text-[#22d3ee] font-bold mt-4">
                    STEP 01
                </span>

                <h3 class="font-bold text-sm mt-1.5">
                    {{ $isId ? 'Pilih Perangkat' : 'Choose Device' }}
                </h3>

                <p class="text-[11px] text-[#8892a4] mt-1.5 leading-relaxed">
                    {{ $isId
                        ? 'Pilih merek dan model HP yang ingin Anda servis.'
                        : 'Select the brand and model of your phone.' }}
                </p>
            </div>


            <div class="relative text-center px-3">
                <div class="w-10 h-10 mx-auto rounded-xl
                            bg-cyan-500/10 border border-cyan-400/20
                            flex items-center justify-center text-lg">
                    🔍
                </div>

                <span class="block text-[10px] text-[#22d3ee] font-bold mt-4">
                    STEP 02
                </span>

                <h3 class="font-bold text-sm mt-1.5">
                    {{ $isId ? 'Pilih Kerusakan' : 'Select Damage' }}
                </h3>

                <p class="text-[11px] text-[#8892a4] mt-1.5 leading-relaxed">
                    {{ $isId
                        ? 'Tentukan kategori dan jenis kerusakan HP.'
                        : 'Choose the category and type of damage.' }}
                </p>
            </div>


            <div class="relative text-center px-3">
                <div class="w-10 h-10 mx-auto rounded-xl
                            bg-cyan-500/10 border border-cyan-400/20
                            flex items-center justify-center text-lg">
                    💰
                </div>

                <span class="block text-[10px] text-[#22d3ee] font-bold mt-4">
                    STEP 03
                </span>

                <h3 class="font-bold text-sm mt-1.5">
                    {{ $isId ? 'Dapatkan Estimasi' : 'Get Estimate' }}
                </h3>

                <p class="text-[11px] text-[#8892a4] mt-1.5 leading-relaxed">
                    {{ $isId
                        ? 'Lihat estimasi biaya dan lanjutkan permintaan servis.'
                        : 'View the estimated price and continue your request.' }}
                </p>
            </div>

        </div>
    </section>


    {{-- CTA BANNER --}}
    <section class="relative overflow-hidden rounded-2xl
                    bg-[#0c192b] border border-[#1a2744]">

        <div class="absolute -right-16 -top-20
                    w-60 h-60 rounded-full
                    bg-cyan-500/10 blur-3xl">
        </div>

        <div class="relative z-10 p-5 md:p-6
                    flex flex-col md:flex-row
                    items-center justify-between gap-5">

            <div>
                <p class="text-[10px] font-bold text-[#22d3ee] tracking-[2px] uppercase">
                    DONE CELL SERVICE
                </p>

                <h2 class="text-lg md:text-xl font-bold mt-2">
                    {{ $isId ? 'Siap memperbaiki HP Anda?' : 'Ready to repair your phone?' }}
                </h2>

                <p class="text-xs text-[#8892a4] mt-2 max-w-lg">
                    {{ $isId
                        ? 'Mulai proses pemeriksaan dan temukan estimasi servis yang sesuai.'
                        : 'Start the inspection process and find a suitable repair estimate.' }}
                </p>
            </div>

            <a href="/select-brand"
               class="shrink-0 px-5 py-2.5 rounded-lg
                      bg-[#22d3ee] text-[#07111f]
                      text-xs font-bold hover:bg-cyan-300 transition">

                {{ $isId ? 'Mulai Sekarang' : 'Get Started' }} →
            </a>

        </div>
    </section>

</main>


{{-- FOOTER --}}
<footer class="border-t border-[#1a2744] bg-[#060b14]">

    <div class="max-w-7xl mx-auto px-5 md:px-8 py-6">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- BRAND --}}
            <div>
                <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-lg bg-[#22d3ee] flex items-center justify-center">
                        <span class="text-xs font-black text-[#080e1a]">D</span>
                    </div>
                    <span class="text-base font-bold tracking-tight">
                        DONE <span class="text-[#22d3ee]">CELL</span>
                    </span>
                </div>

                <p class="text-[11px] text-[#718096] mt-3 leading-relaxed max-w-xs">
                    {{ $isId
                        ? 'Solusi praktis untuk kebutuhan perbaikan smartphone Anda.'
                        : 'Practical solutions for your smartphone repair needs.' }}
                </p>
            </div>


            {{-- NAVIGATION --}}
            <div>
                <h3 class="font-bold text-xs mb-3">
                    {{ $isId ? 'Navigasi' : 'Navigation' }}
                </h3>

                <div class="flex flex-col gap-2.5 text-[11px] text-[#8892a4]">
                    <a href="/customer/home" class="hover:text-[#22d3ee] transition">
                        {{ $isId ? 'Beranda' : 'Home' }}
                    </a>

                    <a href="/select-brand" class="hover:text-[#22d3ee] transition">
                        {{ $isId ? 'Mulai Servis' : 'Start Repair' }}
                    </a>

                    <a href="/repair-history" class="hover:text-[#22d3ee] transition">
                        {{ $isId ? 'Riwayat Servis' : 'Repair History' }}
                    </a>

                    <a href="/profile" class="hover:text-[#22d3ee] transition">
                        {{ $isId ? 'Profil' : 'Profile' }}
                    </a>
                </div>
            </div>


            {{-- SUPPORT --}}
            <div>
                <h3 class="font-bold text-xs mb-3">
                    Support
                </h3>

                <div class="flex flex-col gap-2.5 text-[11px] text-[#8892a4]">
                    <p>DONE CELL Service</p>

                    <p>
                        {{ $isId ? 'Layanan perbaikan smartphone' : 'Smartphone repair service' }}
                    </p>

                    <a href="/notifications" class="hover:text-[#22d3ee] transition">
                        {{ $isId ? 'Pusat Notifikasi' : 'Notification Center' }}
                    </a>
                </div>
            </div>

        </div>


        <div class="border-t border-[#1a2744] mt-6 pt-4
                    flex flex-col sm:flex-row
                    justify-between gap-2">

            <p class="text-[10px] text-[#64748b]">
                © {{ date('Y') }} DONE CELL. All rights reserved.
            </p>

            <p class="text-[10px] text-[#64748b]">
                Smartphone Repair Service
            </p>

        </div>

    </div>

</footer>

</body>
</html>