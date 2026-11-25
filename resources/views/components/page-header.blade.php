
@props([
    'title',
    'description' => '',
    'backUrl' => null,
    'backLabel' => 'Kembali'
])

<div class="bg-[#232e4e] text-white rounded-2xl p-8 mb-6">

    @if($backUrl)
        <a href="{{ $backUrl }}"
           class="inline-flex items-center gap-2
                  text-sm text-slate-200
                  hover:text-white mb-5">
            <span>←</span>
            <span>{{ $backLabel }}</span>
        </a>
    @endif

    <h1 class="text-3xl font-bold">
        {{ $title }}
    </h1>

    @if($description)
        <p class="mt-3 text-slate-200">
            {{ $description }}
        </p>
    @endif

</div>
