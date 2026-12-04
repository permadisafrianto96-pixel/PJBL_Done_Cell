
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Brands - DONE CELL</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            font-size: 16px;
        }
    </style>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

    @php
        $brandLogos = [
            'Xiaomi' => 'MI',
            'Samsung' => 'SA',
            'OPPO' => 'OP',
            'Vivo' => 'VI',
            'Infinix' => 'IN',
            'iPhone' => 'IP',
        ];

        $brandDescs = [
            'Xiaomi' => 'Redmi, Poco, Mi series and more',
            'Samsung' => 'Galaxy A, M, S, and Note series',
            'OPPO' => 'A series, Reno, Find X series',
            'Vivo' => 'V series, Y series, X series',
            'Infinix' => 'Note, Hot, Zero series',
            'iPhone' => 'iPhone series',
        ];
    @endphp

    <div class="max-w-6xl mx-auto px-5 py-6">

        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center
                    justify-between gap-4 mb-6">

            <div>

                <h1 class="text-2xl font-bold text-[#f0f4ff] mt-3">
                    Manage Brands
                </h1>

                <p class="text-sm text-[#8892a4] mt-1">
                    Kelola brand smartphone DONE CELL.
                </p>

            </div>

            <!-- ADD BRAND -->
            <a href="{{ route('brands.create') }}"
               class="inline-flex items-center justify-center
                      px-5 py-2.5 rounded-xl
                      bg-[#22d3ee]
                      text-[#080e1a]
                      text-sm font-semibold
                      hover:bg-[#67e8f9]
                      transition">

                + Tambah Brand

            </a>

        </div>


        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div class="mb-5 p-3 rounded-xl
                        bg-green-500/10
                        border border-green-500/20
                        text-sm text-green-400">

                {{ session('success') }}

            </div>

        @endif


        <!-- ERROR MESSAGE -->
        @if(session('error'))

            <div class="mb-5 p-3 rounded-xl
                        bg-red-500/10
                        border border-red-500/20
                        text-sm text-red-400">

                {{ session('error') }}

            </div>

        @endif


        <!-- BRAND COUNT -->
        <div class="flex items-center justify-between mb-4">

            <p class="text-sm text-[#8892a4]">
                Daftar Brand HP
            </p>

            <span class="text-xs text-[#22d3ee] font-medium">
                {{ $brands->count() }} Brand
            </span>

        </div>


        <!-- BRAND CARDS -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">

            @forelse($brands as $brand)

                <div class="p-4 rounded-xl
                            bg-[#0f1729]
                            border border-[#1a2744]
                            group
                            hover:border-[#243356]
                            transition">

                    <!-- BRAND INFORMATION -->
                    <div class="flex items-center gap-3">

                        <!-- BRAND LOGO -->
                        <div class="w-11 h-11 rounded-xl
                                    flex items-center justify-center
                                    text-white font-bold text-base shrink-0
                                    bg-cyan-500/10
                                    text-cyan-400
                                    border border-cyan-500/20
                                    group-hover:scale-105
                                    transition-transform">

                            {{ $brandLogos[$brand->name] ?? strtoupper(substr($brand->name, 0, 2)) }}

                        </div>


                        <!-- BRAND NAME -->
                        <div class="flex-1 min-w-0">

                            <h3 class="font-bold text-[#f0f4ff] text-base">

                                {{ $brand->name }}

                            </h3>

                            <p class="text-xs text-[#8892a4] mt-0.5">

                                {{ $brandDescs[$brand->name] ?? 'Smartphone dan perangkat lainnya' }}

                            </p>

                        </div>

                    </div>


                    <!-- MODEL COUNT -->
                    <div class="mt-4 pt-3 border-t border-[#1a2744]">

                        <p class="text-xs text-[#8892a4]">

                            {{ $brand->phoneModels->count() }} model HP terdaftar

                        </p>

                    </div>


                    <!-- ACTION BUTTONS -->
                    <div class="flex items-center gap-2 mt-4">

                        <!-- EDIT -->
                        <a href="{{ route('brands.edit', ['brand' => $brand->id]) }}"
                           class="flex-1 text-center
                                  px-3 py-2 rounded-lg
                                  border border-cyan-500/20
                                  text-cyan-400
                                  text-xs font-medium
                                  hover:bg-cyan-500/10
                                  transition">

                            Edit

                        </a>


                        <!-- DELETE -->
                        <form action="{{ route('brands.destroy', ['brand' => $brand->id]) }}"
                              method="POST"
                              class="flex-1"
                              onsubmit="return confirm('Yakin ingin menghapus brand {{ $brand->name }}?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="w-full px-3 py-2 rounded-lg
                                           border border-red-500/20
                                           text-red-400
                                           text-xs font-medium
                                           hover:bg-red-500/10
                                           transition">

                                Hapus

                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <!-- EMPTY STATE -->
                <div class="sm:col-span-2 lg:col-span-3
                            p-10 rounded-xl
                            bg-[#0f1729]
                            border border-[#1a2744]
                            text-center">

                    <div class="w-12 h-12 mx-auto rounded-xl
                                flex items-center justify-center
                                bg-cyan-500/10
                                border border-cyan-500/20
                                text-cyan-400
                                font-bold text-base">

                        ?

                    </div>

                    <h3 class="font-bold text-[#f0f4ff] mt-4">
                        Belum Ada Brand
                    </h3>

                    <p class="text-xs text-[#8892a4] mt-1">
                        Tambahkan brand HP untuk mulai mengelola data.
                    </p>

                    <a href="{{ route('brands.create') }}"
                       class="inline-flex mt-5 px-5 py-2.5 rounded-lg
                              bg-[#22d3ee]
                              text-[#080e1a]
                              text-sm font-semibold
                              hover:bg-[#67e8f9]
                              transition">

                        + Tambah Brand

                    </a>

                </div>

            @endforelse

        </div>


        <!-- FOOTER INFO -->
        <div class="mt-5 p-4 rounded-xl
                    bg-[#0f1729]
                    border border-[#1a2744]">

            <p class="text-xs text-[#8892a4] text-center">

                Manage your smartphone brands and models
                with <span class="text-[#22d3ee] font-semibold">DONE CELL</span>.

            </p>

        </div>

    </div>

</body>
</html>
