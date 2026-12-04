
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Brand - DONE CELL</title>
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
                Tambah Brand HP
            </h1>

            <p class="text-sm text-[#8892a4] mt-1">
                Masukkan informasi brand smartphone baru.
            </p>

        </div>


        <!-- FORM CARD -->
        <div class="bg-[#0f1729] border border-[#1a2744]
                    rounded-2xl overflow-hidden">

            <div class="p-6 border-b border-[#1a2744]">

                <div class="flex items-center gap-4">

                    <!-- LOGO DONE CELL -->
                    <div class="w-12 h-12 rounded-xl
                                bg-[#22d3ee]
                                flex items-center justify-center
                                shrink-0">

                        <span class="text-lg font-black text-[#080e1a]">
                            D
                        </span>

                    </div>

                    <div>
                        <h2 class="font-semibold text-[#f0f4ff]">
                            Informasi Brand
                        </h2>

                        <p class="text-xs text-[#8892a4] mt-1">
                            Lengkapi nama brand HP.
                        </p>
                    </div>

                </div>

            </div>


            <!-- FORM -->
            <form action="{{ route('brands.store') }}" method="POST" class="p-6">

                @csrf

                <div class="mb-6">

                    <label for="name"
                           class="block text-sm font-medium text-[#dbe4f0] mb-2">
                        Nama Brand
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           maxlength="255"
                           placeholder="Contoh: Samsung"
                           class="w-full bg-[#080e1a]
                                  border border-[#1a2744]
                                  rounded-xl px-4 py-3
                                  text-sm text-white
                                  placeholder-[#4b5870]
                                  outline-none
                                  focus:border-[#22d3ee]
                                  focus:ring-1 focus:ring-[#22d3ee]/30
                                  transition">

                    @error('name')
                        <p class="text-xs text-red-400 mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="text-xs text-[#64748b] mt-2">
                        Contoh: Xiaomi, Samsung, OPPO, Vivo, Infinix.
                    </p>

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
                        Simpan Brand
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>
</html>
