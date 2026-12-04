
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Request - DONE CELL</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

<main class="max-w-4xl mx-auto px-4 py-6">

    <div class="mb-6">

    <div class="flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold">Detail Request</h1>
                <p class="text-[11px] text-gray-400 mt-1">
                    Kelola permintaan servis customer.
                </p>
            </div>

            <span class="px-3 py-1 rounded-lg text-[10px] font-semibold
                {{ $repairRequest->status === 'completed' ? 'bg-green-400/10 text-green-400' : 'bg-yellow-400/10 text-yellow-400' }}">
                {{ $repairRequest->status }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 rounded-lg p-3 mb-4 text-xs">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 rounded-lg p-3 mb-4 text-xs">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 rounded-lg p-3 mb-4 text-xs">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- DETAIL PESANAN --}}

    <section class="bg-[#0f1729] border border-[#263650] rounded-xl p-4 mb-4">

        <div class="flex justify-between items-center mb-4">
            <div>
                <p class="text-gray-400 text-[11px]">Request ID</p>
                <h2 class="font-bold text-base mt-1">
                    {{ $repairRequest->request_id }}
                </h2>
            </div>

            <span class="text-[9px] text-gray-500">
                DETAIL PESANAN
            </span>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">

            <div>
                <p class="text-gray-500 text-[10px] mb-1">Nama Customer</p>
                <p class="text-xs font-semibold">
                    {{ $repairRequest->customer_name }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-[10px] mb-1">No. Telepon</p>
                <p class="text-xs font-semibold">
                    {{ $repairRequest->phone ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-[10px] mb-1">Merek HP</p>
                <p class="text-xs font-semibold">
                    {{ $repairRequest->brand }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-[10px] mb-1">Model HP</p>
                <p class="text-xs font-semibold">
                    {{ $repairRequest->model }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-[10px] mb-1">Kategori Kerusakan</p>
                <p class="text-xs font-semibold">
                    {{ $repairRequest->category }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-[10px] mb-1">Nama Kerusakan</p>
                <p class="text-xs font-semibold">
                    {{ $repairRequest->damage_name }}
                </p>
            </div>

        </div>

        <div class="border-t border-[#263650] mt-4 pt-4">
            <p class="text-gray-500 text-[10px] mb-2">
                Deskripsi Customer
            </p>

            <div class="bg-[#080e1a] rounded-lg p-3 text-xs text-gray-300">
                {{ $repairRequest->description ?? 'Tidak ada deskripsi.' }}
            </div>
        </div>

        <div class="border-t border-[#263650] mt-4 pt-4">
            <p class="text-gray-500 text-[10px] mb-1">
                Estimasi Harga
            </p>

            <p class="text-base font-bold">
                Rp {{ number_format($repairRequest->estimated_price_min, 0, ',', '.') }}
                -
                Rp {{ number_format($repairRequest->estimated_price_max, 0, ',', '.') }}
            </p>
        </div>

    </section>

    {{-- PENERIMAAN PERANGKAT --}}

    <section class="bg-[#0f1729] border border-[#263650] rounded-xl p-4 mb-4">

        <div class="flex items-center gap-2.5 mb-4">
            <div class="w-8 h-8 rounded-lg bg-cyan-400/10 flex items-center justify-center text-cyan-400">
                ✓
            </div>

            <div>
                <h2 class="text-xs font-bold">Penerimaan Perangkat</h2>
                <p class="text-gray-500 text-[10px]">
                    Konfirmasi bahwa HP sudah diterima.
                </p>
            </div>
        </div>

        @if($repairRequest->status === 'waiting_fixed_price')

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <p class="text-xs text-gray-400">
                    HP belum ditandai diterima oleh admin.
                </p>

                <form action="{{ url('/admin/requests/' . $repairRequest->id . '/receive') }}"
                    method="POST">

                    @csrf

                    <button type="submit"
                        onclick="return confirm('Konfirmasi bahwa HP sudah diterima?')"
                        class="px-4 py-2 rounded-lg bg-cyan-400 text-[#080e1a] text-[11px] font-bold hover:bg-cyan-300">

                        Tandai HP Diterima

                    </button>

                </form>

            </div>

        @else

            <div class="flex justify-between items-center gap-3">

                <div>
                    <p class="text-xs text-green-400 font-semibold">
                        HP sudah diterima.
                    </p>

                    <p class="text-[10px] text-gray-500 mt-1">
                        Konfirmasi penerimaan berhasil.
                    </p>
                </div>

                <span class="px-3 py-1 rounded-lg bg-green-500/10 text-green-400 text-[10px]">
                    Diterima
                </span>

            </div>

        @endif

    </section>

    {{-- QR CODE TRACKING --}}

    <section class="bg-[#0f1729] border border-[#263650] rounded-xl p-4 mb-4">

        <div class="flex items-center gap-2.5 mb-4">

            <div class="w-8 h-8 rounded-lg bg-cyan-400/10 flex items-center justify-center text-cyan-400">
                ▦
            </div>

            <div>
                <h2 class="text-xs font-bold">QR Code Tracking</h2>
                <p class="text-gray-500 text-[10px]">
                    Berikan QR Code kepada customer untuk melacak servis.
                </p>
            </div>

        </div>

        @if($repairRequest->status !== 'waiting_fixed_price')

            @php
                $trackingUrl = url('/tracking') . '?request_id=' . urlencode($repairRequest->request_id);

                $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($trackingUrl);
            @endphp

            <div class="border border-[#263650] rounded-lg p-5 text-center">

                <div class="inline-block bg-white p-3 rounded-lg mb-3">
                    <img src="{{ $qrUrl }}"
                        alt="QR Code Tracking"
                        class="w-40 h-40">
                </div>

                <h3 class="text-xs font-semibold mb-1">
                    QR Tracking Siap
                </h3>

                <p class="text-gray-500 text-[10px] mb-4">
                    Scan QR untuk membuka halaman tracking.
                </p>

                <button type="button"
                    onclick="copyTrackingUrl('{{ $trackingUrl }}')"
                    class="px-4 py-2 rounded-lg bg-cyan-400 text-[#080e1a] text-[11px] font-bold hover:bg-cyan-300">

                    Salin Link Tracking

                </button>

            </div>

        @else

            <div class="border border-dashed border-[#354763] rounded-lg p-5 text-center">

                <div class="w-12 h-12 mx-auto rounded-lg bg-[#1a2744] flex items-center justify-center mb-3 text-2xl text-gray-400">
                    ▦
                </div>

                <h3 class="text-xs font-semibold mb-1">
                    QR Code Belum Tersedia
                </h3>

                <p class="text-gray-500 text-[10px]">
                    Konfirmasi HP diterima terlebih dahulu.
                </p>

            </div>

        @endif

    </section>

    {{-- UPDATE STATUS DAN HARGA FINAL --}}

    @php
        $serviceLabels = [
            'waiting_fixed_price' => 'Menunggu HP Diterima',
            'received' => 'HP Diterima',
            'in_progress' => 'Sedang Diperbaiki',
            'completed' => 'Selesai',
            'waiting_payment' => 'Menunggu Pembayaran',
            'waiting_payment_verification' => 'Menunggu Verifikasi Pembayaran',
        ];

        $statusColors = [
            'waiting_fixed_price' => 'bg-yellow-400/10 text-yellow-400',
            'received' => 'bg-yellow-400/10 text-yellow-400',
            'in_progress' => 'bg-blue-400/10 text-blue-400',
            'completed' => 'bg-green-400/10 text-green-400',
            'waiting_payment' => 'bg-orange-400/10 text-orange-400',
            'waiting_payment_verification' => 'bg-orange-400/10 text-orange-400',
        ];

        $canUpdateStatus = in_array($repairRequest->status, ['received', 'in_progress']);

        $selectedStatus = old('status', $repairRequest->status);

        $showPrice = $repairRequest->status === 'completed'
            || $selectedStatus === 'completed';
    @endphp

    <section class="bg-[#0f1729] border border-[#263650] rounded-xl p-4 mb-4">

        <div class="flex items-center gap-2.5 mb-4">

            <div class="w-8 h-8 rounded-lg bg-cyan-400/10 flex items-center justify-center text-cyan-400">
                ↻
            </div>

            <div>
                <h2 class="text-xs font-bold">Update Status Servis</h2>
                <p class="text-gray-500 text-[10px]">
                    Perbarui status servis dan tentukan harga final.
                </p>
            </div>

        </div>

        <div class="bg-[#080e1a] border border-[#263650] rounded-lg p-3 mb-4">

            <p class="text-gray-500 text-[10px] mb-2">
                STATUS SAAT INI
            </p>

            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-semibold
                {{ $statusColors[$repairRequest->status] ?? 'bg-gray-500/10 text-gray-400' }}">

                {{ $serviceLabels[$repairRequest->status] ?? $repairRequest->status }}

            </span>

        </div>

        @if($canUpdateStatus || $repairRequest->status === 'completed')

            <form action="{{ url('/admin/requests/' . $repairRequest->id . '/update') }}"
                method="POST">

                @csrf

                @if($canUpdateStatus)

                    <label for="status"
                        class="block text-[11px] text-gray-400 mb-2">

                        Ubah Status Servis

                    </label>

                    <select name="status"
                        id="status"
                        required
                        class="w-full bg-[#080e1a] border border-[#263650] rounded-lg px-3 py-2.5 text-xs text-white outline-none focus:border-cyan-400">

                        @if($repairRequest->status === 'received')

                            <option value="received"
                                {{ $selectedStatus === 'received' ? 'selected' : '' }}>
                                HP Diterima
                            </option>

                            <option value="in_progress"
                                {{ $selectedStatus === 'in_progress' ? 'selected' : '' }}>
                                Sedang Diperbaiki
                            </option>

                        @elseif($repairRequest->status === 'in_progress')

                            <option value="in_progress"
                                {{ $selectedStatus === 'in_progress' ? 'selected' : '' }}>
                                Sedang Diperbaiki
                            </option>

                            <option value="completed"
                                {{ $selectedStatus === 'completed' ? 'selected' : '' }}>
                                Selesai
                            </option>

                        @endif

                    </select>

                @else

                    <input type="hidden" name="status" value="completed">

                    <p class="text-xs text-green-400 mb-4">
                        ✓ Perbaikan sudah selesai. Admin masih bisa mengubah harga final.
                    </p>

                @endif

                {{-- INPUT HARGA FINAL --}}

                <div id="priceSection"
                    class="{{ $showPrice ? '' : 'hidden' }} mt-4">

                    <div class="border-t border-[#263650] pt-4">

                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-8 h-8 rounded-lg bg-cyan-400/10 flex items-center justify-center text-cyan-400">
                                Rp
                            </div>

                            <div>
                                <h2 class="text-xs font-bold">
                                    Penentuan Harga Final
                                </h2>

                                <p class="text-gray-500 text-[10px]">
                                    Masukkan harga akhir servis customer.
                                </p>
                            </div>
                        </div>

                        <label for="fixed_price"
                            class="block text-[11px] text-gray-400 mb-2">
                            Harga Servis (Rp)
                        </label>

                        <input
                            type="number"
                            name="fixed_price"
                            id="fixed_price"
                            min="1"
                            step="1"
                            value="{{ old('fixed_price', $repairRequest->fixed_price) }}"
                            placeholder="Contoh: 350000"
                            {{ $showPrice ? 'required' : '' }}
                            class="w-full bg-[#080e1a] border border-[#263650] rounded-lg px-3 py-3 text-xs text-white outline-none focus:border-cyan-400">

                        <p class="text-gray-500 text-[10px] mt-2">
                            Harga ini akan menjadi harga akhir yang harus dibayar customer.
                        </p>

                        @error('fixed_price')
                            <p class="text-xs text-red-400 mt-2">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>

                <button type="submit"
                    class="w-full mt-4 px-4 py-2.5 rounded-lg bg-cyan-400 text-[#080e1a] text-[11px] font-bold hover:bg-cyan-300">

                    Simpan Perubahan

                </button>

            </form>

        @else

            <p class="text-xs text-gray-500">
                Konfirmasi HP diterima untuk mulai memperbarui status servis.
            </p>

        @endif

    </section>

    {{-- STATUS PEMBAYARAN --}}

    <section class="bg-[#0f1729] border border-[#263650] rounded-xl p-4">

        <h2 class="text-xs font-bold mb-3">
            Status Pembayaran
        </h2>

        <span class="inline-flex px-3 py-1 rounded-full bg-yellow-400/10 text-yellow-400 text-[10px] font-semibold">
            {{ $repairRequest->status }}
        </span>

    </section>

    <footer class="text-center mt-6 text-gray-600 text-[10px]">
        © {{ date('Y') }} DONE CELL. All rights reserved.
    </footer>

</main>

<script>
    function copyTrackingUrl(url) {
        navigator.clipboard.writeText(url)
            .then(() => alert('Link tracking berhasil disalin.'))
            .catch(() => prompt('Salin link tracking berikut:', url));
    }

    const statusSelect = document.getElementById('status');
    const priceSection = document.getElementById('priceSection');
    const fixedPriceInput = document.getElementById('fixed_price');

    function togglePriceInput() {
        if (!statusSelect || !priceSection || !fixedPriceInput) {
            return;
        }

        if (statusSelect.value === 'completed') {
            priceSection.classList.remove('hidden');
            fixedPriceInput.required = true;
        } else {
            priceSection.classList.add('hidden');
            fixedPriceInput.required = false;
            fixedPriceInput.value = '';
        }
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', togglePriceInput);
        togglePriceInput();
    }
</script>

</body>
</html>
