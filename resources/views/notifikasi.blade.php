<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifications - DONE CELL</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            font-size: 16px;
        }

        body {
            background: #080e1a;
            color: #f0f4ff;
        }
    </style>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

<div class="max-w-2xl mx-auto px-5 py-6">

    {{-- HEADER --}}
    <div class="mb-6">

        <h1 class="text-2xl font-bold text-[#f0f4ff] mt-3">
            Notifications
        </h1>

        <p class="text-sm text-[#8892a4] mt-1">
            Updates about your repair request
        </p>

    </div>


    {{-- QR CODE TRACKING --}}
    @if(in_array($request->status, ['received', 'in_progress', 'completed']))

        @php
            $trackingUrl = url('/tracking') . '?request_id=' . urlencode($request->request_id);

            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' . urlencode($trackingUrl);
        @endphp

        <div class="mt-5 p-4 rounded-xl
                    bg-[#080e1a]
                    border border-[#1a2744]
                    text-center">

            <h3 class="text-sm font-semibold text-[#f0f4ff] mb-2">
                QR Code Tracking
            </h3>

            <p class="text-xs text-[#8892a4] mb-4">
                Scan QR Code untuk melihat perkembangan servis HP Anda.
            </p>

            <div class="inline-block bg-white p-3 rounded-xl">
                <img src="{{ $qrUrl }}"
                     alt="QR Tracking"
                     class="w-40 h-40">
            </div>

            {{-- BUTTON LACAK --}}
            <div class="mt-4">

                <a href="{{ $trackingUrl }}"
                   class="inline-flex items-center justify-center gap-2
                          px-5 py-2.5 rounded-lg
                          bg-[#22d3ee]
                          text-[#080e1a]
                          font-bold text-sm
                          hover:bg-[#06b6d4]
                          transition">

                    Lacak Servis
                    <span>→</span>

                </a>

            </div>

        </div>

    @endif


    {{-- NOTIFICATION --}}
    @if($request)

        @php
            $status = $request->status;

            $isFixedPrice = $request->fixed_price !== null;
        @endphp

        <div class="p-4 rounded-xl
                    bg-[#0f1729]
                    border border-[#1a2744]
                    mb-4">

            <div class="flex items-start gap-3">

                {{-- ICON --}}
                <div class="w-11 h-11 rounded-xl shrink-0
                            {{ $isFixedPrice
                                ? 'bg-[rgba(16,185,129,0.1)] border border-[rgba(16,185,129,0.2)]'
                                : 'bg-[rgba(245,158,11,0.1)] border border-[rgba(245,158,11,0.2)]' }}
                            flex items-center justify-center text-xl">

                    {{ $isFixedPrice ? '✓' : '◷' }}

                </div>


                {{-- CONTENT --}}
                <div class="flex-1 min-w-0">

                    <div class="flex items-start justify-between gap-3">

                        <div>

                            <h2 class="font-semibold text-[#f0f4ff]">

                                @if($isFixedPrice)
                                    Fixed price set
                                @else
                                    Repair request received
                                @endif

                            </h2>

                            <p class="text-xs text-[#8892a4] mt-1">
                                Request {{ $request->request_id }}
                            </p>

                        </div>


                        {{-- STATUS --}}
                        <span class="px-2 py-1 rounded-lg
                                     text-xs font-medium
                                     shrink-0
                                     {{ $isFixedPrice
                                         ? 'bg-green-500/10 text-green-400'
                                         : 'bg-yellow-500/10 text-yellow-400' }}">

                            @if($isFixedPrice)
                                Ready
                            @else
                                Waiting
                            @endif

                        </span>

                    </div>


                    {{-- MESSAGE --}}
                    <p class="text-sm text-[#8892a4]
                              leading-relaxed mt-3">

                        @if($isFixedPrice)

                            The technician has reviewed your device and
                            determined the fixed repair price.
                            Please review the price and choose a payment method.

                        @else

                            Your repair request has been submitted successfully.
                            Our technician will inspect your device and determine
                            the fixed repair price.

                        @endif

                    </p>


                    {{-- DEVICE INFO --}}
                    <div class="mt-4 pt-3 border-t border-[#1a2744]">

                        {{-- DEVICE --}}
                        <div class="flex justify-between items-start gap-4 py-2">

                            <span class="text-xs text-[#8892a4] shrink-0">
                                Device
                            </span>

                            <span class="text-xs text-right text-[#f0f4ff] font-medium">
                                {{ $request->brand }}
                                {{ $request->model }}
                            </span>

                        </div>


                        {{-- DAMAGE --}}
                        <div class="flex justify-between items-start gap-4 py-2">

                            <span class="text-xs text-[#8892a4] shrink-0">
                                Damage
                            </span>

                            <span class="text-xs text-right text-[#f0f4ff] font-medium">
                                {{ $request->damage_name }}
                            </span>

                        </div>


                        {{-- ESTIMATED PRICE --}}
                        <div class="flex justify-between items-start gap-4 py-2">

                            <span class="text-xs text-[#8892a4] shrink-0">
                                Estimated Price
                            </span>

                            <span class="text-xs text-right text-[#22d3ee] font-mono">

                                Rp{{ number_format(
                                    $request->estimated_price_min,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                                –

                                Rp{{ number_format(
                                    $request->estimated_price_max,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </div>


                        {{-- FIXED PRICE --}}
                        @if($isFixedPrice)

                            <div class="flex justify-between items-start gap-4 py-2">

                                <span class="text-xs text-[#8892a4] shrink-0">
                                    Fixed Price
                                </span>

                                <span class="text-xs text-right text-green-400 font-mono font-semibold">

                                    Rp{{ number_format(
                                        $request->fixed_price,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </span>

                            </div>

                        @endif

                    </div>


                    {{-- ACTION BUTTONS --}}
                    @if($isFixedPrice)

                        <div class="flex flex-wrap items-center gap-2 mt-5">

                            {{-- KEMBALI --}}
                            <a href="/customer/home"
                               class="inline-flex items-center justify-center gap-2
                                      px-4 py-2.5 rounded-lg
                                      border border-[#263650]
                                      text-[#f0f4ff]
                                      text-sm font-semibold
                                      hover:bg-[#1a2744]
                                      transition">

                                ← Kembali

                            </a>


                            {{-- LANJUT --}}
                            <a href="/fixed-price"
                               class="inline-flex items-center justify-center gap-2
                                      px-4 py-2.5 rounded-lg
                                      bg-[#22d3ee]
                                      text-[#080e1a]
                                      text-sm font-bold
                                      hover:bg-[#06b6d4]
                                      transition">

                                Lanjut →

                            </a>

                        </div>

                    @endif

                </div>

            </div>

        </div>


        {{-- NOTIFICATION HINT --}}
        @unless($isFixedPrice)

            <div class="flex items-start gap-3
                        px-4 py-3.5
                        rounded-xl
                        bg-[rgba(34,211,238,0.06)]
                        border border-[rgba(34,211,238,0.15)]
                        mb-5">

                <span class="text-[#22d3ee] text-lg shrink-0">
                    🔔
                </span>

                <p class="text-sm text-[#8892a4]">

                    We'll send you a notification as soon as the fixed price
                    is ready. Average response time:

                    <span class="text-[#f0f4ff] font-medium">
                        1–2 hours
                    </span>.

                </p>

            </div>

        @endunless

    @else

        {{-- EMPTY STATE --}}
        <div class="p-6 rounded-xl
                    bg-[#0f1729]
                    border border-[#1a2744]
                    text-center">

            <div class="text-3xl mb-3">
                🔔
            </div>

            <h2 class="font-semibold text-[#f0f4ff]">
                No notifications
            </h2>

            <p class="text-sm text-[#8892a4] mt-2">
                You don't have any repair updates yet.
            </p>

        </div>

    @endif


    {{-- BACK HOME --}}
    @unless($request && $isFixedPrice)

        <div class="mt-5">

            <a href="/customer/home"
               class="inline-flex items-center justify-center gap-2
                      px-5 py-2.5
                      rounded-lg
                      border border-[#263650]
                      text-[#f0f4ff]
                      text-sm font-semibold
                      hover:bg-[#0f1729]
                      transition">

                ← Kembali

            </a>

        </div>

    @endunless

</div>

</body>
</html>