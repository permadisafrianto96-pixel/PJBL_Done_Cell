<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0B0D10">
    <meta name="description" content="DONE CELL membantu Anda mengajukan servis smartphone, melihat informasi harga, dan memantau proses perbaikan.">
    <title>DONE CELL - Layanan Servis Smartphone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html { scroll-behavior: smooth; }
        body { background: #0B0D10; }
        .hero-glow {
            background: radial-gradient(ellipse at center, rgba(34, 211, 238, .13) 0%, rgba(34, 211, 238, .045) 38%, transparent 72%);
        }
        .grid-pattern {
            background-image: radial-gradient(circle, rgba(139, 148, 158, .22) 1px, transparent 1px);
            background-size: 28px 28px;
            mask-image: linear-gradient(to bottom, black, transparent 88%);
        }
        .glass-panel {
            background: rgba(21, 26, 32, .82);
            backdrop-filter: blur(16px);
        }
        .soft-shadow { box-shadow: 0 24px 80px rgba(0, 0, 0, .34); }
        .cyan-ring { box-shadow: 0 0 0 8px rgba(34, 211, 238, .07), 0 0 34px rgba(34, 211, 238, .12); }
    </style>
</head>

<body class="min-h-screen overflow-x-hidden text-[#F5F7FA] antialiased">

    <!-- Navbar -->
    <nav class="fixed inset-x-0 top-0 z-50 border-b border-[#252C34] bg-[#0B0D10]/90 backdrop-blur-xl">
        <div class="mx-auto flex h-[72px] max-w-7xl items-center justify-between px-5 sm:px-8">
            <a href="/" class="flex items-center gap-3" aria-label="DONE CELL Beranda">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#22D3EE] text-base font-black text-[#0B0D10]">D</span>
                <span class="text-lg font-bold tracking-tight">DONE <span class="text-[#22D3EE]">CELL</span></span>
            </a>

            <div class="hidden items-center gap-8 md:flex">
                <a href="#fitur" class="text-sm text-[#8B949E] transition hover:text-[#F5F7FA]">Fitur</a>
                <a href="#layanan" class="text-sm text-[#8B949E] transition hover:text-[#F5F7FA]">Layanan</a>
                <a href="#cara-kerja" class="text-sm text-[#8B949E] transition hover:text-[#F5F7FA]">Cara Kerja</a>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="/login" class="rounded-lg px-3 py-2 text-sm font-medium text-[#8B949E] transition hover:text-[#F5F7FA] sm:px-4">Masuk</a>
                <a href="/register" class="rounded-lg bg-[#22D3EE] px-4 py-2.5 text-sm font-bold text-[#0B0D10] transition hover:bg-[#06B6D4]">Daftar</a>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero -->
        <section class="relative isolate overflow-hidden px-5 pb-20 pt-32 sm:px-8 sm:pb-28 sm:pt-40">
            <div class="pointer-events-none absolute inset-0 -z-10 grid-pattern opacity-40"></div>
            <div class="pointer-events-none absolute -top-24 left-1/2 -z-10 h-[620px] w-[900px] -translate-x-1/2 rounded-full hero-glow"></div>

            <div class="mx-auto grid max-w-7xl items-center gap-14 lg:grid-cols-[1.02fr_.98fr] lg:gap-10">
                <div class="relative z-10 max-w-2xl">
                    <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-[rgba(34,211,238,.2)] bg-[rgba(34,211,238,.07)] px-4 py-2 text-xs font-semibold tracking-wide text-[#22D3EE] sm:text-sm">
                        <span class="h-2 w-2 rounded-full bg-[#22D3EE] shadow-[0_0_12px_rgba(34,211,238,.8)]"></span>
                        LAYANAN SERVIS SMARTPHONE
                    </div>

                    <h1 class="max-w-2xl text-4xl font-bold leading-[1.12] tracking-tight sm:text-5xl lg:text-[64px]">
                        Saat HP bermasalah,<br>
                        <span class="text-[#22D3EE]">serahkan pada</span><br>
                        DONE CELL.
                    </h1>

                    <p class="mt-6 max-w-xl text-base leading-8 text-[#8B949E] sm:text-lg">
                        Ajukan servis smartphone dengan lebih praktis. Dapatkan informasi harga dan pantau perkembangan perbaikan melalui satu website.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="/register" class="inline-flex items-center justify-center gap-3 rounded-xl bg-[#22D3EE] px-6 py-3.5 text-sm font-bold text-[#0B0D10] shadow-[0_10px_35px_rgba(34,211,238,.16)] transition hover:-translate-y-0.5 hover:bg-[#06B6D4]">
                            Ajukan Servis
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                        <a href="#cara-kerja" class="inline-flex items-center justify-center rounded-xl border border-[#252C34] bg-[#151A20]/70 px-6 py-3.5 text-sm font-semibold text-[#F5F7FA] transition hover:border-[#22D3EE]/40 hover:bg-[#151A20]">
                            Lihat Cara Kerja
                        </a>
                    </div>

                    <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-[#252C34] pt-6 text-sm text-[#8B949E]">
                        <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-[#22D3EE]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/></svg>Informasi harga</span>
                        <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-[#22D3EE]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/></svg>Tracking servis</span>
                        <span class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-[#22D3EE]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/></svg>Pengajuan online</span>
                    </div>
                </div>

                <!-- Hero visual: custom illustration, no external image dependency -->
                <div class="relative mx-auto w-full max-w-[570px]">
                    <div class="absolute inset-8 rounded-full bg-[#22D3EE]/10 blur-3xl"></div>
                    <div class="relative overflow-hidden rounded-[30px] border border-[#252C34] bg-gradient-to-br from-[#151A20] via-[#101419] to-[#0B0D10] p-5 soft-shadow sm:p-7">
                        <div class="absolute right-0 top-0 h-52 w-52 rounded-full bg-[#22D3EE]/[0.06] blur-3xl"></div>
                        <div class="relative flex items-center justify-between border-b border-[#252C34] pb-4">
                            <div>
                                <p class="text-xs font-medium text-[#8B949E]">DONE CELL WORKSPACE</p>
                                <p class="mt-1 text-sm font-semibold">Perawatan perangkat Anda</p>
                            </div>
                            <span class="rounded-full border border-[rgba(34,211,238,.2)] bg-[rgba(34,211,238,.08)] px-3 py-1.5 text-[10px] font-bold tracking-wider text-[#22D3EE]">SMART SERVICE</span>
                        </div>

                        <div class="relative flex min-h-[320px] items-center justify-center py-7 sm:min-h-[355px]">
                            <div class="absolute left-2 top-12 h-16 w-16 rounded-2xl border border-[#252C34] bg-[#0B0D10]/70 p-3 text-[#22D3EE] sm:left-7">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-full w-full"><path d="M12 3 4.5 6v5.5c0 4.3 3.1 7.8 7.5 9.5 4.4-1.7 7.5-5.2 7.5-9.5V6L12 3Z"/><path d="m8.5 12 2.2 2.2 4.8-4.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <div class="absolute right-1 top-20 h-14 w-14 rounded-2xl border border-[#252C34] bg-[#0B0D10]/70 p-3 text-[#22D3EE] sm:right-8">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-full w-full"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5M8 16h3" stroke-linecap="round"/></svg>
                            </div>

                            <div class="relative h-[285px] w-[158px] rounded-[30px] border-[5px] border-[#38414B] bg-[#080A0D] p-2 shadow-[0_24px_65px_rgba(0,0,0,.55)] sm:h-[315px] sm:w-[174px]">
                                <div class="absolute left-1/2 top-1.5 z-10 h-4 w-16 -translate-x-1/2 rounded-full bg-[#38414B]"></div>
                                <div class="relative flex h-full flex-col items-center justify-center overflow-hidden rounded-[22px] bg-gradient-to-b from-[#17242B] via-[#101A20] to-[#0B0D10] px-3 text-center">
                                    <div class="absolute -right-10 -top-8 h-32 w-32 rounded-full bg-[#22D3EE]/10 blur-2xl"></div>
                                    <div class="cyan-ring relative flex h-16 w-16 items-center justify-center rounded-2xl border border-[#22D3EE]/30 bg-[#22D3EE]/10 text-[#22D3EE]">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="h-8 w-8"><rect x="6" y="3" width="12" height="18" rx="2.2"/><path d="M10 6h4M11 18h2" stroke-linecap="round"/></svg>
                                    </div>
                                    <p class="relative mt-5 text-[10px] font-semibold tracking-[.2em] text-[#8B949E]">DONE CELL</p>
                                    <p class="relative mt-2 text-sm font-bold leading-snug">Your phone,<br><span class="text-[#22D3EE]">our care.</span></p>
                                    <div class="relative mt-5 h-1 w-16 overflow-hidden rounded-full bg-[#252C34]"><div class="h-full w-2/3 rounded-full bg-[#22D3EE]"></div></div>
                                    <p class="relative mt-2 text-[9px] text-[#8B949E]">SERVICE EXPERIENCE</p>
                                </div>
                            </div>

                            <div class="absolute bottom-8 left-0 rounded-2xl border border-[#252C34] bg-[#0B0D10]/90 p-3 shadow-xl backdrop-blur sm:bottom-9 sm:left-5">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[rgba(34,211,238,.1)] text-[#22D3EE]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><path d="M4 12h16M12 4v16" stroke-linecap="round"/></svg></span>
                                    <div><p class="text-[10px] text-[#8B949E]">Pengajuan</p><p class="text-xs font-semibold">Lebih praktis</p></div>
                                </div>
                            </div>
                            <div class="absolute bottom-10 right-0 rounded-2xl border border-[#252C34] bg-[#0B0D10]/90 p-3 shadow-xl backdrop-blur sm:bottom-12 sm:right-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[rgba(34,211,238,.1)] text-[#22D3EE]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2" stroke-linecap="round"/></svg></span>
                                    <div><p class="text-[10px] text-[#8B949E]">Status servis</p><p class="text-xs font-semibold">Dapat dipantau</p></div>
                                </div>
                            </div>
                        </div>

                        <div class="relative grid grid-cols-3 gap-2 border-t border-[#252C34] pt-4 text-center">
                            <div><p class="text-sm font-bold text-[#22D3EE]">01</p><p class="mt-1 text-[10px] text-[#8B949E]">Ajukan</p></div>
                            <div><p class="text-sm font-bold text-[#22D3EE]">02</p><p class="mt-1 text-[10px] text-[#8B949E]">Pantau</p></div>
                            <div><p class="text-sm font-bold text-[#22D3EE]">03</p><p class="mt-1 text-[10px] text-[#8B949E]">Selesaikan</p></div>
                        </div>
                    </div>
                    <div class="pointer-events-none absolute -bottom-5 -left-5 -z-10 h-28 w-28 rounded-full border border-[#22D3EE]/10"></div>
                </div>
            </div>
        </section>

        <!-- Supported brands -->
        <section class="border-y border-[#252C34] bg-[#101419] px-5 py-8 sm:px-8">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-5 sm:flex-row">
                <p class="text-center text-xs font-semibold uppercase tracking-[.18em] text-[#8B949E] sm:text-left">Mendukung berbagai merek smartphone</p>
                <div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm font-bold tracking-wide text-[#C8D3E8] sm:gap-x-10">
                    <span>Xiaomi</span><span>Samsung</span><span>OPPO</span><span>vivo</span><span>Infinix</span>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section id="fitur" class="px-5 py-24 sm:px-8 sm:py-28">
            <div class="mx-auto max-w-7xl">
                <div class="mx-auto mb-14 max-w-2xl text-center">
                    <p class="text-xs font-bold uppercase tracking-[.2em] text-[#22D3EE]">Fitur utama</p>
                    <h2 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Servis lebih mudah dipantau.</h2>
                    <p class="mt-4 leading-7 text-[#8B949E]">Semua informasi penting terkait pengajuan servis tersedia dalam satu tempat.</p>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <article class="group rounded-2xl border border-[#252C34] bg-[#151A20] p-7 transition duration-300 hover:-translate-y-1 hover:border-[#22D3EE]/40">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[rgba(34,211,238,.09)] text-[#22D3EE]">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-6 w-6"><path d="M4 5h16v14H4zM8 9h8M8 13h5" stroke-linecap="round"/><path d="M16 16h.01" stroke-linecap="round"/></svg>
                        </div>
                        <h3 class="mt-6 text-lg font-bold">Informasi Harga</h3>
                        <p class="mt-3 text-sm leading-7 text-[#8B949E]">Lihat informasi biaya servis yang diberikan admin setelah proses perbaikan selesai.</p>
                    </article>

                    <article class="group rounded-2xl border border-[#252C34] bg-[#151A20] p-7 transition duration-300 hover:-translate-y-1 hover:border-[#22D3EE]/40">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[rgba(34,211,238,.09)] text-[#22D3EE]">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-6 w-6"><path d="M12 3 4.5 6v5.5c0 4.3 3.1 7.8 7.5 9.5 4.4-1.7 7.5-5.2 7.5-9.5V6L12 3Z"/><path d="m8.5 12 2.2 2.2 4.8-4.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <h3 class="mt-6 text-lg font-bold">Tracking Servis</h3>
                        <p class="mt-3 text-sm leading-7 text-[#8B949E]">Pantau perkembangan perbaikan melalui halaman tracking yang diakses menggunakan QR Code.</p>
                    </article>

                    <article class="group rounded-2xl border border-[#252C34] bg-[#151A20] p-7 transition duration-300 hover:-translate-y-1 hover:border-[#22D3EE]/40">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[rgba(34,211,238,.09)] text-[#22D3EE]">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-6 w-6"><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><path d="M14 14h2v2h-2zM18 14h2M14 18h2M18 18h2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <h3 class="mt-6 text-lg font-bold">Pengajuan Online</h3>
                        <p class="mt-3 text-sm leading-7 text-[#8B949E]">Pilih merek, model, dan jenis kerusakan smartphone sebelum mengirim permintaan servis.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Services -->
        <section id="layanan" class="border-y border-[#252C34] bg-[#101419] px-5 py-24 sm:px-8 sm:py-28">
            <div class="mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[.85fr_1.15fr]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.2em] text-[#22D3EE]">Layanan DONE CELL</p>
                    <h2 class="mt-4 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">Satu tempat untuk berbagai kebutuhan servis.</h2>
                    <p class="mt-5 max-w-lg leading-8 text-[#8B949E]">Pilih perangkat dan jelaskan kendala yang dialami. Informasi tersebut membantu admin memahami permintaan servis Anda.</p>
                    <a href="/register" class="mt-8 inline-flex items-center gap-2 text-sm font-bold text-[#22D3EE] transition hover:gap-3">Mulai pengajuan <span aria-hidden="true">→</span></a>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:gap-5">
                    <div class="rounded-2xl border border-[#252C34] bg-[#151A20] p-5 sm:p-7">
                        <div class="mb-8 flex h-12 w-12 items-center justify-center rounded-xl bg-[#0B0D10] text-[#22D3EE]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="h-6 w-6"><rect x="5" y="2.5" width="14" height="19" rx="2.5"/><path d="M9 5.5h6M11 18.5h2" stroke-linecap="round"/></svg></div>
                        <h3 class="font-bold">Layar & Touchscreen</h3><p class="mt-2 text-xs leading-6 text-[#8B949E]">Kendala tampilan atau respons layar.</p>
                    </div>
                    <div class="mt-7 rounded-2xl border border-[#252C34] bg-[#151A20] p-5 sm:mt-10 sm:p-7">
                        <div class="mb-8 flex h-12 w-12 items-center justify-center rounded-xl bg-[#0B0D10] text-[#22D3EE]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="h-6 w-6"><rect x="3" y="7" width="17" height="10" rx="2"/><path d="M20 10v4M7 10h4" stroke-linecap="round"/></svg></div>
                        <h3 class="font-bold">Baterai</h3><p class="mt-2 text-xs leading-6 text-[#8B949E]">Daya cepat habis atau kendala pengisian.</p>
                    </div>
                    <div class="-mt-7 rounded-2xl border border-[#252C34] bg-[#151A20] p-5 sm:-mt-10 sm:p-7">
                        <div class="mb-8 flex h-12 w-12 items-center justify-center rounded-xl bg-[#0B0D10] text-[#22D3EE]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="h-6 w-6"><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1" stroke-linecap="round"/><circle cx="12" cy="12" r="4"/></svg></div>
                        <h3 class="font-bold">Sistem & Performa</h3><p class="mt-2 text-xs leading-6 text-[#8B949E]">Gangguan sistem atau performa perangkat.</p>
                    </div>
                    <div class="rounded-2xl border border-[#252C34] bg-[#151A20] p-5 sm:p-7">
                        <div class="mb-8 flex h-12 w-12 items-center justify-center rounded-xl bg-[#0B0D10] text-[#22D3EE]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="h-6 w-6"><path d="M12 3 3.8 7.5v9L12 21l8.2-4.5v-9L12 3Z"/><path d="m8 12 2.5 2.5L16 9" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                        <h3 class="font-bold">Kerusakan Lainnya</h3><p class="mt-2 text-xs leading-6 text-[#8B949E]">Sampaikan kendala lain yang dialami HP Anda.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How it works -->
        <section id="cara-kerja" class="px-5 py-24 sm:px-8 sm:py-28">
            <div class="mx-auto max-w-7xl">
                <div class="mx-auto mb-16 max-w-2xl text-center">
                    <p class="text-xs font-bold uppercase tracking-[.2em] text-[#22D3EE]">Alur servis</p>
                    <h2 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl">Bagaimana prosesnya?</h2>
                    <p class="mt-4 leading-7 text-[#8B949E]">Ikuti tahapan pengajuan hingga perangkat selesai diperbaiki.</p>
                </div>

                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="relative">
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#22D3EE]/25 bg-[rgba(34,211,238,.08)] text-sm font-bold text-[#22D3EE]">01</div>
                        <h3 class="font-bold">Pilih Perangkat</h3>
                        <p class="mt-2 text-sm leading-7 text-[#8B949E]">Pilih merek, model HP, dan jenis kerusakan yang dialami.</p>
                    </div>
                    <div class="relative">
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#22D3EE]/25 bg-[rgba(34,211,238,.08)] text-sm font-bold text-[#22D3EE]">02</div>
                        <h3 class="font-bold">Kirim Pengajuan</h3>
                        <p class="mt-2 text-sm leading-7 text-[#8B949E]">Lengkapi informasi yang diperlukan dan kirim permintaan servis.</p>
                    </div>
                    <div class="relative">
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#22D3EE]/25 bg-[rgba(34,211,238,.08)] text-sm font-bold text-[#22D3EE]">03</div>
                        <h3 class="font-bold">Pantau Perbaikan</h3>
                        <p class="mt-2 text-sm leading-7 text-[#8B949E]">Setelah perangkat diterima, gunakan QR Code untuk melihat perkembangan servis.</p>
                    </div>
                    <div class="relative">
                        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl border border-[#22D3EE]/25 bg-[rgba(34,211,238,.08)] text-sm font-bold text-[#22D3EE]">04</div>
                        <h3 class="font-bold">Harga & Pembayaran</h3>
                        <p class="mt-2 text-sm leading-7 text-[#8B949E]">Lihat harga akhir yang diberikan admin, lalu selesaikan pembayaran.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="px-5 pb-24 sm:px-8 sm:pb-28">
            <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[28px] border border-[#252C34] bg-[#151A20] px-6 py-14 text-center sm:px-12 sm:py-16">
                <div class="pointer-events-none absolute left-1/2 top-0 h-64 w-[500px] -translate-x-1/2 rounded-full bg-[#22D3EE]/[0.08] blur-3xl"></div>
                <div class="relative mx-auto max-w-2xl">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[rgba(34,211,238,.1)] text-[#22D3EE]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-6 w-6"><path d="M12 5v14M5 12h14" stroke-linecap="round"/></svg></span>
                    <h2 class="mt-6 text-3xl font-bold tracking-tight sm:text-4xl">Siap mengajukan servis?</h2>
                    <p class="mt-4 leading-7 text-[#8B949E]">Buat akun DONE CELL dan mulai ajukan perbaikan smartphone Anda.</p>
                    <a href="/register" class="mt-8 inline-flex items-center justify-center gap-3 rounded-xl bg-[#22D3EE] px-6 py-3.5 text-sm font-bold text-[#0B0D10] transition hover:bg-[#06B6D4]">Buat Akun <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#252C34] bg-[#0B0D10] px-5 py-8 sm:px-8">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 sm:flex-row">
            <a href="/" class="flex items-center gap-2.5">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#22D3EE] text-xs font-black text-[#0B0D10]">D</span>
                <span class="text-sm font-bold tracking-tight">DONE <span class="text-[#22D3EE]">CELL</span></span>
            </a>
            <p class="text-center text-xs text-[#8B949E]">© 2026 DONE CELL. Seluruh hak cipta dilindungi.</p>
            <div class="flex items-center gap-5 text-xs text-[#8B949E]"><a href="#fitur" class="transition hover:text-[#22D3EE]">Fitur</a><a href="#cara-kerja" class="transition hover:text-[#22D3EE]">Cara Kerja</a></div>
        </div>
    </footer>

</body>
</html>