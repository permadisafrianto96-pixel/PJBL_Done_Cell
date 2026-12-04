<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Servis - DONE CELL</title>
    <script src="https://cdn.tailwindcss.com"></script>



</head>

<body class="min-h-screen bg-[#080e1a] text-white">

   @php
    $requestId = $repairRequest->request_id;
    $brand = $repairRequest->brand;
    $model = $repairRequest->model;
    $damage = $repairRequest->damage_name;
    $currentStatus = $repairRequest->status;

    $steps = [
        [
            'key' => 'received',
            'title' => 'HP Diterima',
            'description' => 'HP telah diterima oleh pihak DONE CELL.',
        ],
        [
            'key' => 'in_progress',
            'title' => 'Sedang Diperbaiki',
            'description' => 'Teknisi sedang melakukan proses perbaikan HP.',
        ],
        [
            'key' => 'completed',
            'title' => 'Selesai',
            'description' => 'Perbaikan HP telah selesai dilakukan.',
        ],
    ];

    $statusOrder = [
        'received' => 0,
        'in_progress' => 1,
        'completed' => 2,
    ];

    $currentIndex = $statusOrder[$currentStatus] ?? -1;

    $currentStatusLabel = [
        'waiting_fixed_price' => 'Menunggu HP Diterima',
        'received' => 'HP Diterima',
        'in_progress' => 'Sedang Diperbaiki',
        'completed' => 'Selesai',
    ][$currentStatus] ?? 'Menunggu Proses';
@endphp

    <!-- NAVBAR -->
    <nav class="border-b border-[#1a2744] bg-[#0b1220]">
        <div class="max-w-2xl mx-auto px-4 py-3 flex items-center justify-between">

            <a href="/" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-cyan-400 flex items-center justify-center">
                    <span class="text-[#080e1a] font-black text-base">D</span>
                </div>

                <span class="text-base font-bold tracking-wide">
                    DONE <span class="text-cyan-400">CELL</span>
                </span>
            </a>

            <span class="text-[11px] text-gray-400">
                Service Tracking
            </span>

        </div>
    </nav>


    <!-- CONTENT -->
    <main class="max-w-2xl mx-auto px-4 py-7">

        <!-- HEADER -->
        <div class="text-center mb-6">

            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-cyan-400/20 bg-cyan-400/10 text-cyan-400 text-[10px] font-semibold mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                LIVE SERVICE TRACKING
            </div>

            <h1 class="text-2xl font-bold mb-2">
                Pantau Servis HP Anda
            </h1>

            <p class="text-gray-400 text-xs">
                Lihat perkembangan proses perbaikan HP Anda melalui halaman ini.
            </p>

        </div>


        <!-- STATUS UTAMA -->
        <div class="bg-[#0f1729] border border-[#263650] rounded-xl p-5 mb-4">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">

                <div>
                    <p class="text-gray-400 text-[11px] mb-1.5">
                        Nomor Permintaan Servis
                    </p>

                    <h2 class="text-lg font-bold">
                        #{{ $requestId }}
                    </h2>
                </div>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-cyan-400/10 text-cyan-400 text-xs font-semibold w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    {{ $currentStatusLabel }}
                </div>

            </div>

            <div class="border-t border-[#263650] pt-4">

                <p class="text-gray-400 text-[11px] mb-3">
                    Informasi Perangkat
                </p>

                <div class="grid grid-cols-2 gap-4">

                    <div>
                        <p class="text-gray-500 text-[10px] mb-1">Merek & Model</p>
                        <p class="font-semibold text-xs">
                            {{ $brand }} {{ $model }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-[10px] mb-1">Kerusakan</p>
                        <p class="font-semibold text-xs">
                            {{ $damage }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

        <!-- TIMELINE -->
        <div class="bg-[#0f1729] border border-[#263650] rounded-xl p-5">

            <h2 class="text-base font-bold mb-1">
                Progres Perbaikan
            </h2>

            <p class="text-gray-400 text-xs mb-6">
                Berikut tahapan proses servis HP Anda.
            </p>


            <div class="relative">

                @foreach ($steps as $index => $step)

                    @php
                        $isCompleted = $index < $currentIndex;
                        $isCurrent = $index === $currentIndex;
                        $isPending = $index > $currentIndex;
                    @endphp

                    <div class="relative flex gap-3 pb-7 last:pb-0">

                        <!-- GARIS TIMELINE -->
                        @if (!$loop->last)
                            <div class="absolute left-[13px] top-8 w-[2px] h-[calc(100%-20px)]
                                {{ $index < $currentIndex ? 'bg-cyan-400' : 'bg-[#263650]' }}">
                            </div>
                        @endif


                        <!-- ICON STATUS -->
                        <div class="relative z-10 w-7 h-7 shrink-0 rounded-full flex items-center justify-center
                            {{ $isCompleted || $isCurrent
                                ? 'bg-cyan-400 text-[#080e1a]'
                                : 'bg-[#1a2744] text-gray-500' }}">

                            @if ($isCompleted)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            @elseif ($isCurrent)
                                <span class="w-2 h-2 rounded-full bg-[#080e1a]"></span>
                            @else
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span>
                            @endif

                        </div>


                        <!-- DETAIL STATUS -->
                        <div class="flex-1 pt-1">

                            <div class="flex flex-wrap items-center gap-2 mb-1.5">

                                <h3 class="text-sm font-semibold
                                    {{ $isPending ? 'text-gray-500' : 'text-white' }}">
                                    {{ $step['title'] }}
                                </h3>

                                @if ($isCurrent)
                                    <span class="text-[9px] px-2 py-1 rounded bg-cyan-400/10 text-cyan-400 font-semibold">
                                        STATUS SAAT INI
                                    </span>
                                @endif

                            </div>

                            <p class="text-xs leading-relaxed
                                {{ $isPending ? 'text-gray-600' : 'text-gray-400' }}">
                                {{ $step['description'] }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>


        <!-- INFORMASI -->
        <div class="mt-4 p-4 rounded-xl border border-[#263650] bg-[#0f1729]">

            <div class="flex gap-3">

                <div class="w-8 h-8 rounded-lg bg-cyan-400/10 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-semibold text-xs mb-1">
                        Informasi Tracking
                    </h3>

                    <p class="text-gray-400 text-[11px] leading-relaxed">
                        Status perbaikan akan diperbarui oleh admin DONE CELL.
                        Silakan scan kembali QR Code yang diberikan untuk melihat perkembangan terbaru.
                    </p>
                </div>

            </div>

        </div>


        <!-- FOOTER -->
        <div class="text-center mt-7">
            <p class="text-gray-500 text-[10px]">
                © {{ date('Y') }} DONE CELL. All rights reserved.
            </p>
        </div>

    </main>

</body>
</html>
