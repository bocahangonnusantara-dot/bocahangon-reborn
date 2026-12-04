@php
    $currentRouteName = request()->route()?->getName() ?? '';
    $segments = $currentRouteName === 'surat-surat.index'
        ? []
        : explode('.', substr($currentRouteName, strlen('surat-surat.')));
    $breadcrumbMap = [
        'surat-kuasa' => 'Surat Kuasa',
        'surat-pernyataan' => 'Surat Pernyataan',
        'dispenda-bapenda' => 'DISPENDA / BAPENDA',
        'bpn' => 'BPN',
        'kpp' => 'KPP',
        'perizinan' => 'Perizinan',
    ];
    $breadcrumbs = [];
    $routePrefix = 'surat-surat';

    if ($currentRouteName === 'surat-surat.index') {
        $breadcrumbs[] = ['label' => 'Surat-Surat', 'route' => null];
    } else {
        $breadcrumbs[] = ['label' => 'Surat-Surat', 'route' => 'surat-surat.index'];

        foreach ($segments as $index => $segment) {
            $routePrefix .= '.' . $segment;
            $isCurrent = $index === array_key_last($segments);
            $label = $isCurrent
                ? trim($__env->yieldContent('page-title'))
                : ($breadcrumbMap[$segment] ?? \Illuminate\Support\Str::headline($segment));

            $breadcrumbs[] = [
                'label' => $label !== '' ? $label : ($breadcrumbMap[$segment] ?? \Illuminate\Support\Str::headline($segment)),
                'route' => $isCurrent ? null : $routePrefix,
            ];
        }
    }
@endphp

<nav class="surat-surat-breadcrumb" aria-label="Breadcrumb">
    @foreach ($breadcrumbs as $index => $breadcrumb)
        @if ($index > 0)
            <span class="surat-surat-breadcrumb-separator" aria-hidden="true">/</span>
        @endif

        @if ($breadcrumb['route'])
            <a href="{{ route($breadcrumb['route']) }}">{{ $breadcrumb['label'] }}</a>
        @else
            <span aria-current="page">{{ $breadcrumb['label'] }}</span>
        @endif
    @endforeach
</nav>
