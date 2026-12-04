
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repair Summary - DONE CELL</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#080e1a] text-white">

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-6">

    {{-- Header --}}
    <div class="mb-6">

        <h1 class="text-xl font-bold text-[#f0f4ff] mt-3">
            Repair Summary
        </h1>

        <p class="text-xs text-[#8892a4] mt-1">
            Review details before requesting a fixed price
        </p>

    </div>


    {{-- Damage Info --}}
    <div class="p-4 mb-3 rounded-xl
                bg-[#0f1729]
                border border-[#1a2744]">

        <div class="flex items-start gap-3 mb-3">

            {{-- Damage Icon --}}
            <div class="w-10 h-10 rounded-xl
                        flex items-center justify-center
                        text-lg shrink-0
                        bg-[#22d3ee]/10">

                @if($damage['id'] == 1 || $damage['id'] == 2)
                    🔧
                @elseif($damage['id'] == 3 || $damage['id'] == 4)
                    🔋
                @elseif($damage['id'] == 5)
                    📱
                @elseif($damage['id'] == 6)
                    ⚡
                @elseif($damage['id'] == 7)
                    🧩
                @else
                    🛠️
                @endif

            </div>


            <div class="min-w-0">

                {{-- Category --}}
                <div class="mb-1.5">

                    <span class="px-2 py-1 rounded-md
                                 text-[10px] font-medium
                                 bg-green-500/10
                                 text-green-400">

                        {{ $category }}

                    </span>

                </div>


                {{-- Damage Name --}}
                <h2 class="text-base font-bold text-[#f0f4ff]">

                    {{ $damage['name'] }}

                </h2>

            </div>

        </div>


        {{-- Description --}}
        <p class="text-xs text-[#8892a4] leading-relaxed">

            {{ $damage['description'] }}

        </p>

    </div>


    {{-- Repair Details --}}
    <div class="p-4 mb-3 rounded-xl
                bg-[#0f1729]
                border border-[#1a2744]">

        <h3 class="text-xs font-semibold text-[#f0f4ff] mb-2">
            Repair Details
        </h3>


        <div class="flex flex-col divide-y divide-[#1a2744]">

            {{-- Brand --}}
            <div class="flex justify-between items-center py-2.5 gap-3">

                <div class="flex items-center gap-2
                            text-xs text-[#8892a4]">

                    📱 Brand

                </div>

                <span class="text-xs font-semibold text-[#f0f4ff] text-right">

                    {{ $brand }}

                </span>

            </div>


            {{-- Model --}}
            <div class="flex justify-between items-center py-2.5 gap-3">

                <div class="flex items-center gap-2
                            text-xs text-[#8892a4]">

                    📱 Phone Model

                </div>

                <span class="text-xs font-semibold text-[#f0f4ff] text-right">

                    {{ $model }}

                </span>

            </div>


            {{-- Damage --}}
            <div class="flex justify-between items-center py-2.5 gap-3">

                <div class="flex items-center gap-2
                            text-xs text-[#8892a4]">

                    🔧 Damage Type

                </div>

                <span class="text-xs font-semibold text-[#f0f4ff] text-right">

                    {{ $damage['name'] }}

                </span>

            </div>


            {{-- Duration --}}
            <div class="flex justify-between items-center py-2.5 gap-3">

                <div class="flex items-center gap-2
                            text-xs text-[#8892a4]">

                    ⏱ Est. Duration

                </div>

                <span class="text-xs font-semibold text-[#f0f4ff] text-right">

                    {{ $damage['days'] == 1
                        ? 'Same day'
                        : $damage['days'] . ' days'
                    }}

                </span>

            </div>

        </div>

    </div>


    {{-- Estimated Price --}}
    <div
        class="rounded-xl p-4 mb-4"
        style="
            background: linear-gradient(
                135deg,
                rgba(34,211,238,0.08) 0%,
                rgba(34,211,238,0.04) 100%
            );

            border: 1px solid rgba(34,211,238,0.2);
        "
    >

        <p class="text-[10px] font-semibold
                  text-[#22d3ee]
                  uppercase tracking-wider mb-2">

            Estimated Price Range

        </p>


        <p class="text-xl sm:text-2xl font-bold
                  text-[#22d3ee]
                  font-mono">

            Rp{{ number_format($damage['price_min'], 0, ',', '.') }}

            <span class="text-base text-[#0891b2] mx-1">
                –
            </span>

            Rp{{ number_format($damage['price_max'], 0, ',', '.') }}

        </p>


        <div class="flex items-start gap-2 mt-2.5">

            <span class="text-[#8892a4] text-xs shrink-0">
                ⚠
            </span>

            <p class="text-[10px] text-[#8892a4] leading-relaxed">

                This is an estimate. Our technician will inspect your
                device and provide a definitive fixed price, which may
                differ from the estimate.

            </p>

        </div>

    </div>


    {{-- Description --}}
    <form action="/repair-request" method="POST">

        @csrf

        <div class="mb-4">

            <label class="block text-xs font-medium
                          text-[#f0f4ff] mb-2">

                Describe the issue (optional)

            </label>


            <textarea
                name="description"
                rows="3"
                placeholder="E.g. Screen cracked after dropping phone. Touch still partially works on the top half."
                class="w-full px-3 py-2.5 rounded-xl
                       bg-[#0f1729]
                       border border-[#1a2744]
                       text-sm text-white
                       placeholder-[#4a5568]
                       focus:outline-none
                       focus:border-[#22d3ee]
                       resize-none"
            ></textarea>

        </div>


        {{-- Submit --}}
        <div class="flex justify-end">

            <button
                type="submit"
                class="flex items-center justify-center
                       gap-2 px-4 py-2 rounded-lg
                       bg-[#22d3ee]
                       text-[#080e1a]
                       text-xs font-semibold
                       hover:bg-[#67e8f9]
                       transition"
            >

                🔧 Request Fixed Price →

            </button>

        </div>

    </form>


    <p class="text-[10px] text-[#4a5568]
              text-center mt-3 leading-relaxed">

        By submitting, you agree to our service terms.
        No payment is collected until you accept the fixed price.

    </p>

</div>

</body>
</html>
