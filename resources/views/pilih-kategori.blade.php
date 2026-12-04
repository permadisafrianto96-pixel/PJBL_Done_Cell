<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Damage Category - DONE CELL</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-6">

    {{-- Header --}}
    <div class="mb-6">

        
        <h1 class="text-xl font-bold text-[#f0f4ff] mt-3">
            Damage Category
        </h1>

        <p class="text-xs text-[#8892a4] mt-1">
            Step 3 of 4 — Select the severity of damage
        </p>

    </div>


    {{-- Progress --}}
    <div class="flex gap-2 mb-6">

        <div class="flex-1">
            <div class="h-1 w-full rounded-full bg-[#22d3ee]"></div>
            <p class="text-[10px] text-[#22d3ee] mt-1 text-center">Brand</p>
        </div>

        <div class="flex-1">
            <div class="h-1 w-full rounded-full bg-[#22d3ee]"></div>
            <p class="text-[10px] text-[#22d3ee] mt-1 text-center">Model</p>
        </div>

        <div class="flex-1">
            <div class="h-1 w-full rounded-full bg-[#22d3ee]"></div>
            <p class="text-[10px] text-[#22d3ee] mt-1 text-center">Category</p>
        </div>

        <div class="flex-1">
            <div class="h-1 w-full rounded-full bg-[#1a2744]"></div>
            <p class="text-[10px] text-[#4a5568] mt-1 text-center">Damage</p>
        </div>

    </div>


    {{-- Selected Device --}}
    <div class="flex items-center gap-2 mb-5 px-3 py-2.5
                rounded-xl bg-[#0f1729]
                border border-[#1a2744] text-xs">

        <span class="text-[#8892a4]">
            Device:
        </span>

        <span class="font-semibold text-[#f0f4ff]">
            {{ $brand }} {{ $model }}
        </span>

    </div>


    {{-- Categories --}}
    <div class="flex flex-col gap-3">

        @foreach($damageCategories as $cat)

            <a href="/demage-list?category={{ urlencode($cat['name']) }}"
               class="block p-4 rounded-xl
                      bg-[#0f1729]
                      border border-[#1a2744]
                      hover:border-[#22d3ee]/40
                      transition group">

                <div class="flex items-center gap-3">

                    {{-- Icon --}}
                    <div
                        class="w-10 h-10 rounded-xl
                               flex items-center justify-center
                               text-lg shrink-0
                               transition-transform
                               group-hover:scale-105"
                        style="background-color: {{ $cat['bgColor'] }}"
                    >
                        @if($cat['name'] === 'Light Damage')
                            🔧
                        @elseif($cat['name'] === 'Moderate Damage')
                            ⚙️
                        @else
                            🔩
                        @endif
                    </div>


                    {{-- Content --}}
                    <div class="flex-1 min-w-0">

                        <div class="flex items-center justify-between gap-2">

                            <h3 class="font-semibold text-[#f0f4ff] text-sm">
                                {{ $cat['name'] }}
                            </h3>

                            <span class="text-[#4a5568] text-sm
                                         group-hover:translate-x-0.5
                                         transition-transform">
                                →
                            </span>

                        </div>


                        <p class="text-xs text-[#8892a4] mt-1 leading-relaxed">
                            {{ $cat['description'] }}
                        </p>


                        {{-- Repair Count --}}
                        <div class="flex items-center mt-2">

                            <span
                                class="text-[10px] font-semibold
                                       px-2 py-1 rounded-full"
                                style="
                                    background-color: {{ $cat['bgColor'] }};
                                    color: {{ $cat['color'] }};
                                "
                            >
                                {{ $damageCount[$cat['name']] }}
                                repair type{{ $damageCount[$cat['name']] > 1 ? 's' : '' }}
                            </span>

                        </div>

                    </div>

                </div>

            </a>

        @endforeach

    </div>

</div>

</body>
</html>
