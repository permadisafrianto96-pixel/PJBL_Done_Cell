<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Select Damage - DONE CELL</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-6">

    {{-- Header --}}
    <div class="mb-6">

        

        <h1 class="text-xl font-bold text-[#f0f4ff] mt-3">
            Select Damage
        </h1>

        <p class="text-xs text-[#8892a4] mt-1">
            Step 4 of 4 — Choose the specific issue
        </p>

    </div>


    {{-- Progress --}}
    <div class="flex gap-2 mb-6">

        @foreach(['Brand', 'Model', 'Category', 'Damage'] as $step)

            <div class="flex-1 flex flex-col items-center gap-1">

                <div class="h-1 w-full rounded-full bg-[#22d3ee]">
                </div>

                <span class="text-[10px] text-[#22d3ee] font-medium">
                    {{ $step }}
                </span>

            </div>

        @endforeach

    </div>


    {{-- Summary --}}
    <div class="flex flex-wrap items-center gap-2 mb-5
                px-3 py-2.5 rounded-xl
                bg-[#0f1729]
                border border-[#1a2744]
                text-xs">

        <span class="text-[#8892a4]">
            {{ $brand }} {{ $model }}
        </span>

        <span class="text-[#4a5568]">
            ·
        </span>

        <span class="px-2 py-1 rounded-md
                     text-[10px] font-medium
                     bg-green-500/10
                     text-green-400">

            {{ $category }}

        </span>

    </div>


    {{-- Damage List --}}
    <div class="flex flex-col gap-3">

        @foreach($damages as $damage)

            <a href="/damage-detail/{{ $damage['id'] }}?category={{ urlencode($category) }}"
               class="p-4 rounded-xl
                      bg-[#0f1729]
                      border border-[#1a2744]
                      group
                      hover:border-[#22d3ee]/40
                      transition">

                <div class="flex items-start justify-between gap-3">

                    <div class="flex-1 min-w-0">

                        {{-- Title --}}
                        <div class="flex items-center justify-between
                                    gap-2 mb-1.5">

                            <h3 class="font-semibold text-[#f0f4ff] text-sm">
                                {{ $damage['name'] }}
                            </h3>

                            <span class="text-[#4a5568]
                                         group-hover:text-[#22d3ee]
                                         group-hover:translate-x-0.5
                                         transition-all
                                         shrink-0
                                         text-sm">

                                →

                            </span>

                        </div>


                        {{-- Description --}}
                        <p class="text-xs text-[#8892a4]
                                  leading-relaxed mb-3">

                            {{ $damage['description'] }}

                        </p>


                        {{-- Price + Duration --}}
                        <div class="flex flex-wrap items-end justify-between gap-3">

                            <div>

                                <p class="text-[10px] text-[#8892a4] mb-0.5">
                                    Estimated Price
                                </p>

                                <p class="font-mono font-semibold
                                          text-sm text-[#22d3ee]">

                                    Rp{{ number_format($damage['price_min'], 0, ',', '.') }}

                                    –

                                    Rp{{ number_format($damage['price_max'], 0, ',', '.') }}

                                </p>

                            </div>


                            <div class="flex items-center gap-1.5
                                        text-[10px] text-[#8892a4]">

                                <span>⏱</span>

                                @if($damage['days'] == 1)

                                    Same day

                                @else

                                    {{ $damage['days'] }} days

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            </a>

        @endforeach

    </div>

</div>

</body>
</html>