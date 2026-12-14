<div class="poster poster-tone-{{ $film->id % 5 }}">
    <span class="poster-title" aria-hidden="true">{{ $film->name }}</span>
    @if (\Illuminate\Support\Str::startsWith(strtolower(trim($film->link_img ?? '')), ['http://', 'https://']))
        <img src="{{ $film->link_img }}" alt="" loading="lazy" data-poster-image>
    @endif
</div>
