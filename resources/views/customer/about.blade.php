<!DOCTYPE html>
<html lang="{{ session('locale', 'id') }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us - DONE CELL</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            font-size: 16px;
            scroll-behavior: smooth;
        }

        body {
            background: #080e1a;
            color: #f0f4ff;
        }
    </style>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

@php
    $isId = session('locale', 'id') === 'id';
@endphp

<nav class="border-b border-[#1a2744] bg-[#080e1a]/95">

    <div class="max-w-7xl mx-auto px-5 md:px-8">

        <div class="h-16 flex items-center justify-between">

            <a href="/customer/home" class="flex items-center gap-2.5">

                <div class="w-8 h-8 rounded-xl bg-[#22d3ee]
                            flex items-center justify-center">

                    <span class="text-sm font-black text-[#080e1a]">
                        D
                    </span>

                </div>

                <span class="font-bold text-base tracking-tight">
                    DONE <span class="text-[#22d3ee]">CELL</span>
                </span>

            </a>

            <a href="/customer/home"
               class="inline-flex items-center gap-2 text-sm
                      text-[#8892a4] hover:text-[#22d3ee] transition">

                ← {{ $isId ? 'Kembali ke Dashboard' : 'Back to Dashboard' }}

            </a>

        </div>

    </div>

</nav>


<main class="max-w-7xl mx-auto px-5 md:px-8 py-8">


    {{-- HERO --}}

    <section class="relative overflow-hidden rounded-2xl
                    border border-[#1a2744]
                    bg-gradient-to-br from-[#0f1d32] to-[#0a1220]
                    p-6 md:p-10 mb-10">

        <div class="absolute -right-20 -top-20
                    w-72 h-72 rounded-full
                    bg-cyan-500/10 blur-3xl">
        </div>

        <div class="relative z-10 grid md:grid-cols-2
                    items-center gap-8">

            <div>

                <span class="inline-flex items-center gap-2
                             px-3 py-1.5 rounded-full
                             bg-cyan-400/10
                             border border-cyan-400/20
                             text-[#22d3ee] text-xs font-semibold">

                    DONE CELL SERVICE

                </span>

                <h1 class="text-3xl md:text-4xl
                           font-extrabold leading-tight mt-5">

                    {{ $isId ? 'Tentang ' : 'About ' }}

                    <span class="text-[#22d3ee]">
                        DONE CELL
                    </span>

                </h1>

                <p class="text-sm md:text-base
                          text-[#a0aec0] leading-relaxed mt-5">

                    {{ $isId
                        ? 'DONE CELL merupakan website layanan servis smartphone yang dirancang untuk memudahkan customer dalam mengajukan perbaikan, mengetahui estimasi biaya, dan memantau perkembangan proses servis.'
                        : 'DONE CELL is a smartphone repair service website designed to help customers submit repair requests, view estimated costs, and monitor their repair progress.'
                    }}

                </p>

                <a href="/select-brand"
                   class="inline-flex items-center gap-2
                          mt-7 px-5 py-2.5 rounded-lg
                          bg-[#22d3ee] text-[#080e1a]
                          text-sm font-bold
                          hover:bg-cyan-300 transition">

                    {{ $isId ? 'Mulai Servis' : 'Start Repair' }}

                    →

                </a>

            </div>


            <div class="flex justify-center">

                <div class="relative w-52 h-52
                            rounded-3xl
                            border border-[#263650]
                            bg-[#080e1a]
                            flex flex-col
                            items-center justify-center">

                    <div class="w-20 h-20 rounded-2xl
                                bg-[#22d3ee]
                                flex items-center justify-center
                                shadow-lg shadow-cyan-500/20">

                        <span class="text-4xl font-black text-[#080e1a]">
                            D
                        </span>

                    </div>

                    <h2 class="text-xl font-extrabold mt-5">
                        DONE <span class="text-[#22d3ee]">CELL</span>
                    </h2>

                    <p class="text-[10px] text-[#718096]
                              tracking-[3px] mt-1">

                        SMARTPHONE REPAIR

                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- ABOUT CONTENT --}}

    <section class="mb-12">

        <div class="mb-6">

            <p class="text-[10px] text-[#22d3ee]
                      font-bold uppercase tracking-[2px]">

                {{ $isId ? 'Mengenal Kami' : 'Who We Are' }}

            </p>

            <h2 class="text-xl md:text-2xl font-bold mt-2">

                {{ $isId ? 'Apa itu DONE CELL?' : 'What is DONE CELL?' }}

            </h2>

        </div>


        <div class="bg-[#0f1729]
                    border border-[#1a2744]
                    rounded-xl p-5 md:p-6">

            <p class="text-sm text-[#a0aec0] leading-8">

                {{ $isId
                    ? 'DONE CELL adalah website yang menyediakan layanan pengajuan servis smartphone secara online. Website ini membantu customer memilih merek dan model perangkat, menentukan jenis kerusakan, serta melihat informasi estimasi biaya perbaikan.'
                    : 'DONE CELL is a website that provides online smartphone repair requests. It helps customers select their device brand and model, identify the type of damage, and view estimated repair costs.'
                }}

            </p>

            <p class="text-sm text-[#a0aec0] leading-8 mt-4">

                {{ $isId
                    ? 'Selain itu, DONE CELL menyediakan fitur tracking menggunakan QR Code agar customer dapat mengetahui perkembangan proses perbaikan HP tanpa harus terus-menerus menanyakan langsung kepada admin.'
                    : 'In addition, DONE CELL provides QR Code tracking so customers can monitor their phone repair progress without repeatedly contacting the administrator.'
                }}

            </p>

        </div>

    </section>


    {{-- PURPOSE --}}

    <section class="mb-12">

        <div class="mb-6">

            <p class="text-[10px] text-[#22d3ee]
                      font-bold uppercase tracking-[2px]">

                {{ $isId ? 'Tujuan Website' : 'Our Purpose' }}

            </p>

            <h2 class="text-xl md:text-2xl font-bold mt-2">

                {{ $isId ? 'Mengapa DONE CELL dibuat?' : 'Why was DONE CELL created?' }}

            </h2>

        </div>


        <div class="grid sm:grid-cols-2 gap-4">

            <div class="bg-[#0f1729]
                        border border-[#1a2744]
                        rounded-xl p-5">

                <div class="w-10 h-10 rounded-xl
                            bg-cyan-500/10
                            flex items-center justify-center
                            text-[#22d3ee] mb-4">

                    <svg class="w-5 h-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.7">

                        <path d="M4 5h16v14H4z"/>
                        <path d="M8 9h8M8 13h5"
                              stroke-linecap="round"/>

                    </svg>

                </div>

                <h3 class="font-bold text-base">

                    {{ $isId ? 'Informasi Harga' : 'Price Information' }}

                </h3>

                <p class="text-xs text-[#8892a4] leading-6 mt-2">

                    {{ $isId
                        ? 'Memberikan gambaran estimasi biaya servis agar customer dapat mempersiapkan dana sebelum melakukan perbaikan.'
                        : 'Providing estimated repair costs so customers can prepare their budget before proceeding with repairs.'
                    }}

                </p>

            </div>


            <div class="bg-[#0f1729]
                        border border-[#1a2744]
                        rounded-xl p-5">

                <div class="w-10 h-10 rounded-xl
                            bg-cyan-500/10
                            flex items-center justify-center
                            text-[#22d3ee] mb-4">

                    <svg class="w-5 h-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.7">

                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"
                              stroke-linecap="round"/>

                    </svg>

                </div>

                <h3 class="font-bold text-base">

                    {{ $isId ? 'Pemantauan Servis' : 'Repair Tracking' }}

                </h3>

                <p class="text-xs text-[#8892a4] leading-6 mt-2">

                    {{ $isId
                        ? 'Memudahkan customer mengetahui perkembangan proses perbaikan melalui fitur tracking berbasis QR Code.'
                        : 'Helping customers monitor repair progress through a QR Code-based tracking feature.'
                    }}

                </p>

            </div>

        </div>

    </section>


    {{-- FEATURES --}}

    <section class="mb-12">

        <div class="mb-6">

            <p class="text-[10px] text-[#22d3ee]
                      font-bold uppercase tracking-[2px]">

                {{ $isId ? 'Fitur Utama' : 'Main Features' }}

            </p>

            <h2 class="text-xl md:text-2xl font-bold mt-2">

                {{ $isId ? 'Apa yang tersedia di DONE CELL?' : 'What does DONE CELL offer?' }}

            </h2>

        </div>


        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">

            @foreach([
                [
                    'icon' => '01',
                    'title' => $isId ? 'Pengajuan Servis' : 'Repair Request',
                    'desc' => $isId ? 'Ajukan perbaikan HP melalui website.' : 'Submit phone repair requests online.'
                ],
                [
                    'icon' => '02',
                    'title' => $isId ? 'Estimasi Harga' : 'Price Estimate',
                    'desc' => $isId ? 'Lihat perkiraan biaya berdasarkan kerusakan.' : 'View estimated costs based on damage.'
                ],
                [
                    'icon' => '03',
                    'title' => $isId ? 'Tracking QR Code' : 'QR Code Tracking',
                    'desc' => $isId ? 'Pantau perkembangan proses perbaikan.' : 'Monitor the repair progress.'
                ],
                [
                    'icon' => '04',
                    'title' => $isId ? 'Pembayaran' : 'Payment',
                    'desc' => $isId ? 'Lihat harga final dan informasi pembayaran.' : 'View final prices and payment information.'
                ]
            ] as $feature)

                <div class="p-4 rounded-xl
                            bg-[#0f1729]
                            border border-[#1a2744]">

                    <span class="text-sm font-bold
                                 text-[#22d3ee]">

                        {{ $feature['icon'] }}

                    </span>

                    <h3 class="font-semibold text-sm mt-4">

                        {{ $feature['title'] }}

                    </h3>

                    <p class="text-xs text-[#8892a4]
                              leading-6 mt-2">

                        {{ $feature['desc'] }}

                    </p>

                </div>

            @endforeach

        </div>

    </section>


    {{-- SUPPORTED BRANDS --}}

    <section class="mb-12">

        <div class="mb-6">

            <p class="text-[10px] text-[#22d3ee]
                      font-bold uppercase tracking-[2px]">

                {{ $isId ? 'Perangkat' : 'Devices' }}

            </p>

            <h2 class="text-xl md:text-2xl font-bold mt-2">

                {{ $isId ? 'Merek Smartphone' : 'Smartphone Brands' }}

            </h2>

            <p class="text-sm text-[#8892a4] mt-2">

                {{ $isId
                    ? 'Beberapa merek smartphone yang tersedia dalam pilihan layanan DONE CELL.'
                    : 'Some smartphone brands available in DONE CELL services.'
                }}

            </p>

        </div>


        <div class="flex flex-wrap gap-3">

            @foreach([
                'Xiaomi',
                'Samsung',
                'OPPO',
                'vivo',
                'Infinix',
                'iPhone'
            ] as $brand)

                <div class="px-5 py-3 rounded-xl
                            bg-[#0f1729]
                            border border-[#1a2744]
                            text-sm font-semibold
                            hover:border-[#22d3ee]/50
                            transition">

                    {{ $brand }}

                </div>

            @endforeach

        </div>

    </section>


    {{-- HOW IT WORKS --}}

    <section class="mb-12">

        <div class="mb-6">

            <p class="text-[10px] text-[#22d3ee]
                      font-bold uppercase tracking-[2px]">

                {{ $isId ? 'Alur Penggunaan' : 'How It Works' }}

            </p>

            <h2 class="text-xl md:text-2xl font-bold mt-2">

                {{ $isId ? 'Bagaimana cara menggunakan DONE CELL?' : 'How to use DONE CELL?' }}

            </h2>

        </div>


        <div class="bg-[#0f1729]
                    border border-[#1a2744]
                    rounded-xl p-5 md:p-6">

            <div class="space-y-6">

                @foreach([
                    [
                        'number' => '01',
                        'title' => $isId ? 'Pilih Perangkat' : 'Select Device',
                        'desc' => $isId ? 'Tentukan merek dan model smartphone yang akan diperbaiki.' : 'Choose the smartphone brand and model.'
                    ],
                    [
                        'number' => '02',
                        'title' => $isId ? 'Pilih Kerusakan' : 'Select Damage',
                        'desc' => $isId ? 'Tentukan kategori dan jenis kerusakan pada perangkat.' : 'Select the damage category and type.'
                    ],
                    [
                        'number' => '03',
                        'title' => $isId ? 'Kirim Pengajuan' : 'Submit Request',
                        'desc' => $isId ? 'Kirim permintaan servis dan serahkan perangkat untuk diperiksa.' : 'Submit a repair request and hand over the device for inspection.'
                    ],
                    [
                        'number' => '04',
                        'title' => $isId ? 'Pantau Perbaikan' : 'Track Repair',
                        'desc' => $isId ? 'Gunakan QR Code untuk mengetahui perkembangan servis HP.' : 'Use the QR Code to monitor repair progress.'
                    ],
                    [
                        'number' => '05',
                        'title' => $isId ? 'Harga Final dan Pembayaran' : 'Final Price and Payment',
                        'desc' => $isId ? 'Setelah perbaikan selesai, admin menetapkan harga final dan customer dapat melakukan pembayaran.' : 'After the repair is completed, the administrator sets the final price and the customer can make a payment.'
                    ]
                ] as $step)

                    <div class="flex items-start gap-4">

                        <div class="w-9 h-9 shrink-0 rounded-xl
                                    bg-cyan-500/10
                                    border border-cyan-400/20
                                    text-[#22d3ee]
                                    flex items-center justify-center
                                    text-xs font-bold">

                            {{ $step['number'] }}

                        </div>

                        <div>

                            <h3 class="text-sm font-bold">

                                {{ $step['title'] }}

                            </h3>

                            <p class="text-xs text-[#8892a4]
                                      leading-6 mt-1">

                                {{ $step['desc'] }}

                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </section>


    {{-- CTA --}}

    <section class="rounded-2xl
                    border border-[#1a2744]
                    bg-[#0f1729]
                    p-6 md:p-8 text-center">

        <h2 class="text-xl md:text-2xl font-bold">

            {{ $isId ? 'Butuh layanan servis HP?' : 'Need smartphone repair service?' }}

        </h2>

        <p class="text-sm text-[#8892a4] mt-3 max-w-lg mx-auto">

            {{ $isId
                ? 'Mulai pengajuan servis dan pantau perkembangan perbaikan melalui DONE CELL.'
                : 'Submit a repair request and monitor its progress through DONE CELL.'
            }}

        </p>

        <div class="flex flex-wrap justify-center gap-3 mt-6">

            <a href="/customer/home"
               class="inline-flex items-center justify-center
                      px-5 py-2.5 rounded-lg
                      border border-[#263650]
                      text-sm font-semibold
                      hover:bg-[#1a2744] transition">

                {{ $isId ? 'Kembali' : 'Back' }}

            </a>

            <a href="/select-brand"
               class="inline-flex items-center justify-center
                      px-5 py-2.5 rounded-lg
                      bg-[#22d3ee] text-[#080e1a]
                      text-sm font-bold
                      hover:bg-cyan-300 transition">

                {{ $isId ? 'Mulai Servis' : 'Start Repair' }}

                →

            </a>

        </div>

    </section>


</main>


<footer class="border-t border-[#1a2744] mt-8">

    <div class="max-w-7xl mx-auto px-5 md:px-8 py-6
                flex flex-col sm:flex-row
                items-center justify-between gap-3">

        <div class="flex items-center gap-2">

            <div class="w-7 h-7 rounded-lg bg-[#22d3ee]
                        flex items-center justify-center">

                <span class="text-xs font-black text-[#080e1a]">
                    D
                </span>

            </div>

            <span class="text-sm font-bold">
                DONE <span class="text-[#22d3ee]">CELL</span>
            </span>

        </div>

        <p class="text-[11px] text-[#64748b]">
            © {{ date('Y') }} DONE CELL. All rights reserved.
        </p>

    </div>

</footer>

</body>
</html>