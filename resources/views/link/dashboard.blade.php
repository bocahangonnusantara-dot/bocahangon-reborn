@auth
@php($websiteFavorit = app(\App\Services\LinkCollectionService::class)->items(auth()->id())->filter(fn($l)=>$l->favorite)->take(8))
<section class="en-home-card"><div class="en-home-heading"><h3>Akses Cepat Website</h3><a href="{{ route('link') }}">Kelola Link &#8594;</a></div><div class="en-home-links">
@forelse($websiteFavorit as $website)<a href="{{ $website->url }}" target="_blank" rel="noopener noreferrer"><span aria-hidden="true">&#8599;</span>{{ $website->nama }}</a>@empty<p>Belum ada website favorit. Pilih bintang pada Modul Link.</p>@endforelse
</div></section>
@endauth
