
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Brand - DONE CELL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

    <div class="max-w-xl mx-auto px-6 py-8">

        <!-- HEADER -->
        <div class="pt-4 mb-8">

            <p class="text-xs font-semibold tracking-widest
                      text-orange-400 uppercase mt-8 mb-2">
                Master Data
            </p>

            <h1 class="text-2xl font-bold text-[#f0f4ff]">
                Edit Brand HP
            </h1>

            <p class="text-sm text-[#8892a4] mt-1">
                Perbarui informasi brand smartphone.
            </p>

        </div>


        <!-- FORM CARD -->
        <div class="bg-[#0f1729] border border-[#1a2744]
                    rounded-2xl overflow-hidden">

            <div class="p-6 border-b border-[#1a2744]">

                <div class="flex items-center gap-4">

                    <!-- BRAND INITIAL -->
                    <div class="w-12 h-12 rounded-xl
                                flex items-center justify-center
                                text-white font-bold text-base shrink-0
                                bg-cyan-500/10
                                text-cyan-400
                                border border-cyan-500/20">

                        {{ [
                            'Xiaomi' => 'MI',
                            'Samsung' => 'SA',
                            'OPPO' => 'OP',
                            'Vivo' => 'VI',
                            'Infinix' => 'IN',
                            'iPhone' => 'IP'
                        ][$brand->name] ?? strtoupper(substr($brand->name, 0, 2)) }}

                    </div>

                    <div>
                        <h2 class="font-semibold text-[#f0f4ff]">
                            {{ $brand->name }}
                        </h2>

                        <p class="text-xs text-[#8892a4] mt-1">
                            Sedang mengedit data brand.
                        </p>
                    </div>

                </div>

            </div>


            <!-- FORM -->
            <form action="{{ route('brands.update', $brand->id) }}"
                  method="POST"
                  class="p-6">

                @csrf
                @method('PUT')

                <div class="mb-6">

                    <label for="name"
                           class="block text-sm font-medium text-[#dbe4f0] mb-2">
                        Nama Brand
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $brand->name) }}"
                           required
                           maxlength="255"
                           class="w-full bg-[#080e1a]
                                  border border-[#1a2744]
                                  rounded-xl px-4 py-3
                                  text-sm text-white
                                  outline-none
                                  focus:border-[#22d3ee]
                                  focus:ring-1 focus:ring-[#22d3ee]/30
                                  transition">

                    @error('name')
                        <p class="text-xs text-red-400 mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- BUTTONS -->
                <div class="flex flex-col sm:flex-row gap-3">

                    <a href="{{ route('brands.index') }}"
                       class="flex-1 text-center px-5 py-3 rounded-xl
                              border border-[#1a2744]
                              text-sm text-[#8892a4]
                              hover:text-white hover:bg-[#111c31]
                              transition">
                        Batal
                    </a>

                    <button type="submit"
                            class="flex-1 px-5 py-3 rounded-xl
                                   bg-blue-500
                                   text-sm font-semibold text-white
                                   hover:bg-blue-600
                                   transition">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>
</html>
