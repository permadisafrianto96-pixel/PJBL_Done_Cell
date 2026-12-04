@php
    $notifications = session('notifications', []);
    $user = session('user', []);

    $myNotifs = collect($notifications)
        ->filter(function ($notification) use ($user) {
            return ($notification['userId'] ?? null) === ($user['id'] ?? null);
        })
        ->sortByDesc(function ($notification) {
            return $notification['createdAt'] ?? '';
        });

    $unread = $myNotifs->where('read', false)->count();

    $notifTitles = [
        'new_request' => 'New Repair Request',
        'verification_pending' => 'Payment Proof Submitted',
        'pay_now' => 'Pay on Site — Pending Confirmation',
        'payment_successful' => 'Payment Confirmed',
        'payment_rejected' => 'Payment Rejected',
    ];

    $notifIcons = [
        'fixed_price_set' => '🔧',
        'choose_payment' => '💳',
        'verification_pending' => '🕐',
        'payment_successful' => '✓',
        'payment_rejected' => '✕',
        'pay_now' => '💳',
        'pickup_ready' => '📱',
        'new_request' => '🔔',
    ];

    $notifColors = [
        'fixed_price_set' => 'text-cyan-400 bg-cyan-400/10',
        'choose_payment' => 'text-orange-400 bg-orange-400/10',
        'verification_pending' => 'text-cyan-400 bg-cyan-400/10',
        'payment_successful' => 'text-green-400 bg-green-400/10',
        'payment_rejected' => 'text-red-400 bg-red-400/10',
        'pay_now' => 'text-yellow-400 bg-yellow-400/10',
        'pickup_ready' => 'text-green-400 bg-green-400/10',
        'new_request' => 'text-orange-400 bg-orange-400/10',
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

<div class="min-h-screen lg:flex">

    {{-- Sidebar Desktop --}}
    <aside class="hidden lg:flex lg:w-64 lg:flex-col bg-[#0b1220] border-r border-[#1a2744] shrink-0">
        <div class="px-6 py-7 border-b border-[#1a2744]">
            <a href="/admin/dashboard" class="text-xl font-extrabold tracking-wide text-white">
                DONE <span class="text-cyan-400">CELL</span>
            </a>
            <p class="text-xs text-[#8892a4] mt-2">Admin Panel</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="/admin/dashboard"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#8892a4] hover:text-white hover:bg-[#151f33] transition">
                Dashboard
            </a>

            <a href="/admin/requests"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#8892a4] hover:text-white hover:bg-[#151f33] transition">
                Repair Requests
            </a>

            <a href="/admin/payments"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#8892a4] hover