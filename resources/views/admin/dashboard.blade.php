<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DONE CELL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

@php
    $activeRequest = session('activeRequest');
    $repairRequests = $activeRequest ? [$activeRequest] : [];

    $newRequests = collect($repairRequests)
        ->where('status', 'waiting_fixed_price')->count();

    $awaitingPayment = collect($repairRequests)
        ->where('status', 'waiting_payment')->count();

    $verification = collect($repairRequests)
        ->whereIn('status', [
            'waiting_verification',
            'waiting_site_payment'
        ])->count();

    $successful = collect($repairRequests)
        ->where('status', 'payment_successful')->count();

    $totalRevenue = collect($repairRequests)
        ->filter(fn ($request) =>
            ($request['status'] ?? null) === 'payment_successful'
            && isset($request['fixedPrice'])
        )->sum('fixedPrice');

    $recentRequests = collect($repairRequests)
        ->sortByDesc(fn ($request) => $request['createdAt'] ?? '')
        ->take(5);

    $statusLabels = [
        'waiting_fixed_price' => 'Waiting Fixed Price',
        'waiting_payment' => 'Waiting Payment',
        'waiting_verification' => 'Waiting Verification',
        'waiting_site_payment' => 'Waiting Site Payment',
        'payment_rejected' => 'Payment Rejected',
        'payment_successful' => 'Payment Successful',
    ];

    $statusClasses = [
        'waiting_fixed_price' => 'bg-yellow-500/10 text-yellow-400',
        'waiting_payment' => 'bg-orange-500/10 text-orange-400',
        'waiting_verification' => 'bg-blue-500/10 text-blue-400',
        'waiting_site_payment' => 'bg-orange-500/10 text-orange-400',
        'payment_rejected' => 'bg-red-500/10 text-red-400',
        'payment_successful' => 'bg-green-500/10 text-green-400',
    ];
@endphp

<div class="min-h-screen lg:flex">

    {{-- SIDEBAR DESKTOP --}}
    <aside class="hidden lg:flex lg:w-64 lg:shrink-0 lg:flex-col
                  bg-[#0f1729] border-r border-[#1a2744] px-5 py-7">

        <a href="/admin/dashboard" class="flex items-center gap-3 mb-10">
            

            <div>
                <h1 class="text-lg font-bold tracking-wide">DONE CELL</h1>
                <p class="text-[10px] tracking-[0.2em] text-[#8892a4]">
                    ADMIN PANEL
                </p>
            </div>
        </a>

        <p class="text-[10px] font-semibold uppercase tracking-widest
                  text-[#4a5568] px-3 mb-3">
            Menu Utama
        </p>

        <nav class="space-y-2">

            <a href="/admin/dashboard"
               class="flex items-center gap-3 px-3 py-3 rounded-xl
                      bg-orange-500/10 border border-orange-500/20
                      text-orange-400 text-sm font-medium">
                <span>▦</span> Dashboard
            </a>

            <a href="/admin/requests"
               class="flex items-center gap-3 px-3 py-3 rounded-xl
                      text-[#8892a4] hover:text-white hover:bg-[#1a2744]
                      text-sm transition">
                <span>🔧</span> Requests
            </a>

            <a href="/admin/payments"
               class="flex items-center gap-3 px-3 py-3 rounded-xl
                      text-[#8892a4] hover:text-white hover:bg-[#1a2744]
                      text-sm transition">
                <span>💳</span> Payments
            </a>

            <a href="/admin/notifications"
               class="flex items-center gap-3 px-3 py-3 rounded-xl
                      text-[#8892a4] hover:text-white hover:bg-[#1a2744]
                      text-sm transition">
                <span>🔔</span> Notifications
            </a>

            <a href="/admin/history"
               class="flex items-center gap-3 px-3 py-3 rounded-xl
                      text-[#8892a4] hover:text-white hover:bg-[#1a2744]
                      text-sm transition">
                <span>🕘</span> History
            </a>

            <a href="/admin/master"
               class="flex items-center gap-3 px-3 py-3 rounded-xl
                      text-[#8892a4] hover:text-white hover:bg-[#1a2744]
                      text-sm transition">
                <span>🗂️</span> Data Master
            </a>

        </nav>

        <div class="mt-auto pt-8 border-t border-[#1a2744]">
            <a href="/admin/profile"
               class="flex items-center gap-3 px-3 py-3 rounded-xl
                      text-[#8892a4] hover:text-white hover:bg-[#1a2744]
                      text-sm transition">
                <span>👤</span> Profile Admin
            </a>
        </div>
    </aside>


    {{-- KONTEN UTAMA --}}
    <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-8 py-5 lg:py-8">

        {{-- MENU MOBILE --}}
        <details class="lg:hidden mb-6 bg-[#0f1729]
                        border border-[#1a2744] rounded-2xl p-4">

            <summary class="cursor-pointer flex items-center
                            justify-between text-sm font-semibold">
                <span>📱 DONE CELL · Menu Admin</span>
                <span>☰</span>
            </summary>

            <nav class="grid grid-cols-2 gap-2 mt-4">

                <a href="/admin/dashboard"
                   class="rounded-lg bg-orange-500/10 text-orange-400
                          px-3 py-2.5 text-sm">
                    Dashboard
                </a>

                <a href="/admin/requests"
                   class="rounded-lg text-[#cbd5e1] hover:bg-[#1a2744]
                          px-3 py-2.5 text-sm">
                    Requests
                </a>

                <a href="/admin/payments"
                   class="rounded-lg text-[#cbd5e1] hover:bg-[#1a2744]
                          px-3 py-2.5 text-sm">
                    Payments
                </a>

                <a href="/admin/notifications"
                   class="rounded-lg text-[#cbd5e1] hover:bg-[#1a2744]
                          px-3 py-2.5 text-sm">
                    Notifications
                </a>

                <a href="/admin/history"
                   class="rounded-lg text-[#cbd5e1] hover:bg-[#1a2744]
                          px-3 py-2.5 text-sm">
                    History
                </a>

                <a href="/admin/master"
                   class="rounded-lg text-[#cbd5e1] hover:bg-[#1a2744]
                          px-3 py-2.5 text-sm">
                    Data Master
                </a>

                <a href="/admin/profile"
                   class="rounded-lg text-[#cbd5e1] hover:bg-[#1a2744]
                          px-3 py-2.5 text-sm col-span-2">
                    Profile Admin
                </a>

            </nav>
        </details>


        <div class="max-w-6xl mx-auto">

            {{-- HEADER --}}
            <header class="flex items-center justify-between mb-8 pt-2">

                <div>
                    <h2 class="text-2xl font-bold text-[#f0f4ff]">
                        Dashboard
                    </h2>

                    <p class="text-sm text-[#8892a4] mt-1">
                        Overview of all repair operations
                    </p>
                </div>

                <a href="/admin/profile"
                   class="w-10 h-10 rounded-full bg-[#1a2744]
                          flex items-center justify-center
                          text-sm font-bold text-[#22d3ee]
                          hover:bg-[#243356] transition">
                    A
                </a>

            </header>


            {{-- STATISTIK --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

                <div class="bg-[#0f1729] border border-[#1a2744]
                            rounded-2xl p-4">

                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/10
                                    flex items-center justify-center text-xl">
                            🔧
                        </div>
                        <span class="text-xs text-[#4a5568]">New</span>
                    </div>

                    <p class="text-xs text-[#8892a4] mb-1">New Requests</p>
                    <p class="text-2xl font-bold">{{ $newRequests }}</p>
                    <p class="text-xs text-[#4a5568] mt-1">
                        Awaiting fixed price
                    </p>
                </div>


                <div class="bg-[#0f1729] border border-[#1a2744]
                            rounded-2xl p-4">

                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/10
                                    flex items-center justify-center text-xl">
                            💳
                        </div>
                        <span class="text-xs text-[#4a5568]">Payment</span>
                    </div>

                    <p class="text-xs text-[#8892a4] mb-1">
                        Awaiting Payment
                    </p>
                    <p class="text-2xl font-bold">{{ $awaitingPayment }}</p>
                    <p class="text-xs text-[#4a5568] mt-1">
                        Price set, unpaid
                    </p>
                </div>


                <div class="bg-[#0f1729] border border-[#1a2744]
                            rounded-2xl p-4">

                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl bg-cyan-400/10
                                    flex items-center justify-center text-xl">
                            ⏱️
                        </div>
                        <span class="text-xs text-[#4a5568]">Review</span>
                    </div>

                    <p class="text-xs text-[#8892a4] mb-1">
                        Under Verification
                    </p>
                    <p class="text-2xl font-bold">{{ $verification }}</p>
                    <p class="text-xs text-[#4a5568] mt-1">
                        Payment submitted
                    </p>
                </div>


                <div class="bg-[#0f1729] border border-[#1a2744]
                            rounded-2xl p-4">

                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl bg-green-500/10
                                    flex items-center justify-center text-xl">
                            ✓
                        </div>
                        <span class="text-xs text-[#4a5568]">Done</span>
                    </div>

                    <p class="text-xs text-[#8892a4] mb-1">Completed</p>
                    <p class="text-2xl font-bold">{{ $successful }}</p>

                    <p class="text-xs text-[#4a5568] mt-1">
                        Total:
                        <span class="text-green-400">
                            Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                        </span>
                    </p>
                </div>

            </div>


            {{-- NOTIFIKASI --}}
            <a href="/admin/notifications"
               class="flex items-center justify-between gap-4 px-5 py-4
                      rounded-2xl mb-6 bg-orange-500/5
                      border border-orange-500/20
                      hover:border-orange-500/40 transition">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-xl bg-orange-500/10
                                flex items-center justify-center">
                        🔔
                    </div>

                    <div>
                        <p class="text-sm font-medium text-[#f0f4ff]">
                            Check repair requests that require your attention.
                        </p>

                        <p class="text-xs text-[#8892a4] mt-1">
                            Open notifications
                        </p>
                    </div>

                </div>

                <span class="text-orange-400 text-xl">→</span>
            </a>


            {{-- RECENT REQUESTS --}}
            <section class="mb-6">

                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-[#f0f4ff]">
                        Recent Requests
                    </h3>

                    <a href="/admin/requests"
                       class="text-xs text-[#22d3ee] hover:underline">
                        View All →
                    </a>
                </div>


                <div class="flex flex-col gap-3">

                    @forelse($recentRequests as $request)

                        @php
                            $requestStatus = $request['status'] ?? null;

                            $requestStatusLabel =
                                $statusLabels[$requestStatus] ?? 'Waiting';

                            $requestStatusClass =
                                $statusClasses[$requestStatus]
                                ?? 'bg-yellow-500/10 text-yellow-400';
                        @endphp

                        <div class="bg-[#0f1729] border border-[#1a2744]
                                    rounded-2xl p-4
                                    hover:border-[#243356] transition">

                            <div class="flex items-start justify-between
                                        gap-3 mb-3">

                                <div>
                                    <p class="font-semibold text-[#f0f4ff] text-sm">
                                        {{ $request['customerName'] ?? 'Customer' }}
                                    </p>

                                    <p class="text-xs text-[#8892a4] mt-1">
                                        {{ $request['brand'] ?? 'Unknown Brand' }}
                                        {{ $request['model'] ?? '' }}
                                        —
                                        {{ $request['damageName'] ?? 'Repair Request' }}
                                    </p>
                                </div>

                                <span class="px-2.5 py-1 rounded-full
                                             text-xs font-medium
                                             {{ $requestStatusClass }}">
                                    {{ $requestStatusLabel }}
                                </span>

                            </div>


                            <div class="flex items-center justify-between
                                        text-xs text-[#8892a4]">

                                <span class="font-mono">
                                    #{{ $request['requestId']
                                        ?? $request['id']
                                        ?? 'REQ-001' }}
                                </span>

                                <div class="flex items-center gap-3">

                                    @if(isset($request['fixedPrice'])
                                        && $request['fixedPrice'] !== null)

                                        <span class="text-[#22d3ee] font-mono font-semibold">
                                            Rp{{ number_format(
                                                $request['fixedPrice'],
                                                0,
                                                ',',
                                                '.'
                                            ) }}
                                        </span>

                                    @endif

                                    <span>
                                        @if(isset($request['createdAt']))
                                            {{ \Carbon\Carbon::parse(
                                                $request['createdAt']
                                            )->format('d M') }}
                                        @else
                                            -
                                        @endif
                                    </span>

                                </div>
                            </div>

                        </div>

                    @empty

                        <div class="bg-[#0f1729] border border-[#1a2744]
                                    rounded-2xl p-8 text-center">

                            <div class="text-3xl mb-3">🔧</div>

                            <p class="text-sm font-semibold text-[#f0f4ff]">
                                No repair requests yet
                            </p>

                            <p class="text-xs text-[#8892a4] mt-1">
                                New customer requests will appear here.
                            </p>

                        </div>

                    @endforelse

                </div>
            </section>

        </div>
    </main>
</div>

</body>
</html>