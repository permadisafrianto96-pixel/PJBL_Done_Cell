
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Repair Requests - DONE CELL</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

@php
    $filter = request('filter', 'all');

    if ($filter === 'all') {
        $filteredRequests = $repairRequests;

    } elseif ($filter === 'need_price') {
        $filteredRequests = $repairRequests->filter(function ($req) {
            return $req->status === 'completed'
                && $req->fixed_price === null;
        });

    } elseif ($filter === 'awaiting_payment') {
        $filteredRequests = $repairRequests->filter(function ($req) {
            return (
                $req->status === 'completed'
                && $req->fixed_price !== null
            ) || in_array($req->status, [
                'waiting_payment',
                'waiting_site_payment',
            ]);
        });

    } else {
        $filteredRequests = $repairRequests->where('status', $filter);
    }

    $filteredRequests = $filteredRequests->sortByDesc('created_at');

    $statusLabels = [
        'waiting_fixed_price' => 'Waiting for Device',
        'received' => 'HP Diterima',
        'in_progress' => 'Sedang Diperbaiki',
        'completed' => 'Selesai',
        'waiting_payment' => 'Waiting Payment',
        'waiting_payment_verification' => 'Payment Verification',
        'waiting_verification' => 'Waiting Verification',
        'waiting_site_payment' => 'Waiting Site Payment',
        'payment_rejected' => 'Payment Rejected',
        'payment_successful' => 'Payment Successful',
    ];

    $statusClasses = [
        'waiting_fixed_price' => 'bg-yellow-500/10 text-yellow-400',
        'received' => 'bg-yellow-500/10 text-yellow-400',
        'in_progress' => 'bg-blue-500/10 text-blue-400',
        'completed' => 'bg-green-500/10 text-green-400',
        'waiting_payment' => 'bg-orange-500/10 text-orange-400',
        'waiting_payment_verification' => 'bg-blue-500/10 text-blue-400',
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
                <h1 class="text-lg font-bold">DONE CELL</h1>
                <p class="text-[10px] tracking-widest text-[#8892a4]">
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
                      text-[#8892a4] hover:text-white hover:bg-[#1a2744]
                      text-sm transition">
                <span>▦</span> Dashboard
            </a>

            <a href="/admin/requests"
               class="flex items-center gap-3 px-3 py-3 rounded-xl
                      bg-orange-500/10 border border-orange-500/20
                      text-orange-400 text-sm font-medium">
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

    {{-- KONTEN --}}

    <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-8 py-5 lg:py-8">

        {{-- MENU MOBILE --}}

        <details class="lg:hidden mb-6 bg-[#0f1729]
                        border border-[#1a2744] rounded-2xl p-4">

            <summary class="cursor-pointer text-sm font-semibold">
                📱 DONE CELL — Menu Admin ☰
            </summary>

            <nav class="grid grid-cols-2 gap-2 mt-4">

                <a href="/admin/dashboard"
                   class="rounded-lg px-3 py-2.5 text-sm text-[#cbd5e1]
                          hover:bg-[#1a2744]">
                    Dashboard
                </a>

                <a href="/admin/requests"
                   class="rounded-lg px-3 py-2.5 text-sm bg-orange-500/10
                          text-orange-400">
                    Requests
                </a>

                <a href="/admin/payments"
                   class="rounded-lg px-3 py-2.5 text-sm text-[#cbd5e1]
                          hover:bg-[#1a2744]">
                    Payments
                </a>

                <a href="/admin/notifications"
                   class="rounded-lg px-3 py-2.5 text-sm text-[#cbd5e1]
                          hover:bg-[#1a2744]">
                    Notifications
                </a>

                <a href="/admin/history"
                   class="rounded-lg px-3 py-2.5 text-sm text-[#cbd5e1]
                          hover:bg-[#1a2744]">
                    History
                </a>

                <a href="/admin/master"
                   class="rounded-lg px-3 py-2.5 text-sm text-[#cbd5e1]
                          hover:bg-[#1a2744]">
                    Data Master
                </a>

                <a href="/admin/profile"
                   class="col-span-2 rounded-lg px-3 py-2.5 text-sm
                          text-[#cbd5e1] hover:bg-[#1a2744]">
                    Profile Admin
                </a>

            </nav>

        </details>

        <div class="max-w-5xl mx-auto">

            {{-- HEADER --}}

            <header class="mb-6">

                <h1 class="text-2xl font-bold text-[#f0f4ff]">
                    Repair Requests
                </h1>

                <p class="text-sm text-[#8892a4] mt-1">
                    Review and manage customer repair requests
                </p>

            </header>

            @if(session('success'))
                <div class="bg-green-500/10 border border-green-500/20
                            text-green-400 rounded-lg p-3 mb-4 text-xs">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500/10 border border-red-500/20
                            text-red-400 rounded-lg p-3 mb-4 text-xs">
                    {{ session('error') }}
                </div>
            @endif

            {{-- FILTER --}}

            <div class="flex gap-2 mb-6 overflow-x-auto pb-1">

                @foreach ([
                    'all' => 'All Active',
                    'need_price' => 'Need Price',
                    'awaiting_payment' => 'Awaiting Payment'
                ] as $key => $label)

                    <a href="/admin/requests?filter={{ $key }}"
                       class="px-4 py-2 rounded-xl text-sm font-medium
                              whitespace-nowrap
                              {{ $filter === $key
                                  ? 'bg-orange-500/10 text-orange-400 border border-orange-500/20'
                                  : 'text-[#8892a4] border border-[#1a2744] hover:border-[#243356]' }}">

                        {{ $label }}

                    </a>

                @endforeach

            </div>

            {{-- REQUEST LIST --}}

            @if ($filteredRequests->isEmpty())

                <div class="rounded-2xl border border-[#1a2744]
                            bg-[#0c1424] p-10 text-center">

                    <div class="text-4xl mb-3">🔧</div>

                    <h2 class="font-semibold text-[#f0f4ff]">
                        No requests
                    </h2>

                    <p class="text-sm text-[#8892a4] mt-1">
                        No repair requests match this filter.
                    </p>

                </div>

            @else

                <div class="flex flex-col gap-4">

                    @foreach ($filteredRequests as $req)

                        @php
                            $status = $req->status ?? '';

                            $statusLabel = $statusLabels[$status] ?? $status;

                            if ($status === 'completed' && $req->fixed_price !== null) {
                                $statusLabel = 'Waiting Payment';
                            }

                            $statusClass = $statusClasses[$status]
                                ?? 'bg-gray-500/10 text-gray-400';

                            if ($status === 'completed' && $req->fixed_price !== null) {
                                $statusClass = 'bg-orange-500/10 text-orange-400';
                            }
                        @endphp

                        <div class="rounded-2xl border border-[#1a2744]
                                    bg-[#0c1424] p-5">

                            <div class="flex items-start justify-between
                                        gap-3 mb-4">

                                <div>

                                    <p class="font-bold text-[#f0f4ff]">
                                        {{ $req->customer_name ?? 'Customer' }}
                                    </p>

                                    <p class="text-xs text-[#8892a4] mt-1">
                                        {{ $req->phone ?? '-' }}
                                    </p>

                                </div>

                                <span class="px-2.5 py-1 rounded-lg text-xs
                                             font-medium {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>

                            </div>

                            <div class="divide-y divide-[#1a2744] mb-4 text-sm">

                                <div class="flex justify-between py-2 gap-4">

                                    <span class="text-[#8892a4]">
                                        Request ID
                                    </span>

                                    <span class="font-medium text-right">
                                        {{ $req->request_id ?? '-' }}
                                    </span>

                                </div>

                                <div class="flex justify-between py-2 gap-4">

                                    <span class="text-[#8892a4]">
                                        Device
                                    </span>

                                    <span class="font-medium text-right">
                                        {{ $req->brand ?? '-' }}
                                        {{ $req->model ?? '-' }}
                                    </span>

                                </div>

                                <div class="flex justify-between py-2 gap-4">

                                    <span class="text-[#8892a4]">
                                        Damage
                                    </span>

                                    <span class="font-medium text-right">
                                        {{ $req->damage_name ?? '-' }}
                                    </span>

                                </div>

                                <div class="flex justify-between py-2 gap-4">

                                    <span class="text-[#8892a4]">
                                        Estimated
                                    </span>

                                    <span class="font-mono text-[#8892a4]
                                                 text-xs text-right">

                                        Rp {{ number_format($req->estimated_price_min ?? 0, 0, ',', '.') }}

                                        –

                                        Rp {{ number_format($req->estimated_price_max ?? 0, 0, ',', '.') }}

                                    </span>

                                </div>

                                @if ($req->fixed_price !== null)

                                    <div class="flex justify-between py-2 gap-4">

                                        <span class="text-[#8892a4]">
                                            Fixed Price
                                        </span>

                                        <span class="font-mono font-bold text-[#22d3ee]">

                                            Rp {{ number_format($req->fixed_price, 0, ',', '.') }}

                                        </span>

                                    </div>

                                @endif

                            </div>

                            {{-- ACTIONS --}}

                            <div class="flex items-center gap-2 flex-wrap">

                                <a href="/admin/requests/{{ $req->id }}"
                                   class="px-3 py-2 rounded-xl text-sm
                                          text-[#8892a4] border border-[#1a2744]
                                          hover:text-white hover:border-[#243356]">

                                    👁 Details

                                </a>

                                <span class="ml-auto text-xs text-[#4a5568] font-mono">
                                    #{{ $req->id }}
                                </span>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

    </main>

</div>

</body>
</html>
