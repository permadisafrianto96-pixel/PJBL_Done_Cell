
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Brand & Model HP - DONE CELL</title>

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
    @endphp

    <div class="max-w-6xl mx-auto px-5 py-6">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center
                    justify-between gap-5 pt-4 md:pt-8 mb-8">

            <div class="flex items-center gap-3">

                <!-- LOGO DONE CELL -->
                <div class="w-11 h-11 rounded-xl
                            bg-[#22d3ee]
                            flex items-center justify-center
                            shrink-0">

                    <span class="text-lg font-black text-[#080e1a]">
                        D
                    </span>

                </div>

                <!-- PAGE TITLE -->
                <div>

                    <h1 class="text-2xl font-bold text-[#f0f4ff]">
                        Brand & Model HP
                    </h1>

                    <p class="text-sm text-[#8892a4] mt-1">
                        Kelola brand dan model HP
                    </p>

                </div>

            </div>


            <!-- ACTION BUTTONS -->
            <div class="flex flex-wrap items-center gap-3">

                <a href="{{ route('brands.index') }}"
                   class="px-4 py-2.5 rounded-xl
                          border border-[#1a2744]
                          text-sm text-[#22d3ee]
                          hover:bg-[#22d3ee]/10
                          transition">

                    Kelola Brand

                </a>

                <a href="{{ route('phone-models.create') }}"
                   class="px-4 py-2.5 rounded-xl
                          bg-blue-500
                          text-white
                          text-sm font-semibold
                          hover:bg-blue-600
                          transition">

                    + Tambah Model HP

                </a>

            </div>

        </div>


        <!-- SUCCESS MESSAGE -->
        @if(session('success'))

            <div class="mb-6 px-5 py-3 rounded-xl
                        bg-green-500/10
                        border border-green-500/20
                        text-sm text-green-400">

                {{ session('success') }}

            </div>

        @endif


        <!-- ERROR MESSAGE -->
        @if(session('error'))

            <div class="mb-6 px-5 py-3 rounded-xl
                        bg-red-500/10
                        border border-red-500/20
                        text-sm text-red-400">

                {{ session('error') }}

            </div>

        @endif


        <!-- BRAND LIST HEADER -->
        <div class="flex items-center justify-between mb-4">

            <p class="text-sm text-[#8892a4]">
                Daftar Brand dan Model HP
            </p>

            <span class="text-xs font-medium text-[#22d3ee]">
                {{ $brands->count() }} Brand
            </span>

        </div>


        <!-- BRAND & MODEL -->
        <div class="space-y-4">

            @forelse ($brands as $brand)

                <div class="bg-[#0f1729]
                            border border-[#1a2744]
                            rounded-2xl
                            overflow-hidden
                            hover:border-[#243356]
                            transition">

                    <!-- BRAND HEADER -->
                    <div class="px-6 py-4
                                border-b border-[#1a2744]
                                flex items-center justify-between">

                        <div class="flex items-center gap-3">

                            <!-- BRAND INITIAL -->
                            <div class="w-11 h-11 rounded-xl
                                        flex items-center justify-center
                                        text-white font-bold text-base
                                        shrink-0
                                        bg-cyan-500/10
                                        text-cyan-400
                                        border border-cyan-500/20
                                        transition-transform
                                        hover:scale-105">

                                {{ $brandLogos[$brand->name] ?? strtoupper(substr($brand->name, 0, 2)) }}

                            </div>


                            <!-- BRAND INFORMATION -->
                            <div>

                                <h2 class="font-bold text-[#f0f4ff] text-base">

                                    {{ $brand->name }}

                                </h2>

                                <p class="text-xs text-[#8892a4] mt-0.5">

                                    {{ $brand->phoneModels->count() }} model HP

                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- MODEL LIST -->
                    <div class="divide-y divide-[#1a2744]">

                        @forelse ($brand->phoneModels as $phoneModel)

                            <div class="px-6 py-4
                                        flex items-center justify-between
                                        gap-3
                                        hover:bg-[#111c31]
                                        transition">

                                <!-- MODEL INFORMATION -->
                                <div class="flex items-center gap-3 min-w-0">

                                    <!-- SMARTPHONE OUTLINE ICON -->
                                    <div class="w-9 h-9 rounded-lg
                                                bg-[rgba(34,211,238,0.08)]
                                                text-[#22d3ee]
                                                flex items-center justify-center
                                                shrink-0">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             width="20"
                                             height="20"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.8"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <rect x="5" y="2" width="14" height="20" rx="2"/>

                                            <path d="M12 18h.01"/>

                                        </svg>

                                    </div>


                                    <!-- MODEL NAME -->
                                    <span class="text-sm text-[#dbe4f0]">

                                        {{ $phoneModel->name }}

                                    </span>

                                </div>


                                <!-- MODEL ACTIONS -->
                                <div class="flex items-center gap-2 shrink-0">

                                    <!-- EDIT -->
                                    <a href="{{ route('phone-models.edit', $phoneModel->id) }}"
                                       class="px-3 py-1.5 rounded-lg
                                              border border-cyan-500/20
                                              text-xs text-cyan-400
                                              hover:bg-cyan-500/10
                                              transition">

                                        Edit

                                    </a>


                                    <!-- DELETE -->
                                    <form action="{{ route('phone-models.destroy', $phoneModel->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus model {{ $phoneModel->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg
                                                       border border-red-500/20
                                                       text-xs text-red-400
                                                       hover:bg-red-500/10
                                                       transition">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </div>

                        @empty

                            <div class="px-6 py-6 text-sm text-[#8892a4]">

                                Belum ada model untuk brand ini.

                            </div>

                        @endforelse

                    </div>

                </div>

            @empty

                <!-- EMPTY STATE -->
                <div class="bg-[#0f1729]
                            border border-[#1a2744]
                            rounded-2xl
                            p-10
                            text-center">

                    <!-- LOGO DONE CELL -->
                    <div class="w-14 h-14 mx-auto rounded-xl
                                bg-[#22d3ee]
                                flex items-center justify-center">

                        <span class="text-xl font-black text-[#080e1a]">
                            D
                        </span>

                    </div>

                    <h3 class="text-base font-bold text-[#f0f4ff] mt-4">

                        Belum Ada Brand dan Model HP

                    </h3>

                    <p class="text-sm text-[#8892a4] mt-2">

                        Tambahkan brand HP terlebih dahulu.

                    </p>

                    <a href="{{ route('brands.index') }}"
                       class="inline-block mt-5
                              px-5 py-2.5 rounded-xl
                              border border-[#1a2744]
                              text-[#22d3ee]
                              text-sm font-semibold
                              hover:bg-[#22d3ee]/10
                              transition">

                        Kelola Brand

                    </a>

                </div>

            @endforelse

        </div>


        <!-- FOOTER -->
        <div class="mt-5 p-4 rounded-xl
                    bg-[#0f1729]
                    border border-[#1a2744]">

            <p class="text-xs text-[#8892a4] text-center">

                Manage your smartphone brands and models with

                <span class="text-[#22d3ee] font-semibold">
                    DONE CELL
                </span>.

            </p>

        </div>

    </div>

</body>
</html>
