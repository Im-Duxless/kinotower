@props(['name'])

<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('play') <path d="M9 6.5 17 12l-8 5.5z" fill="currentColor" stroke="none"/> @break
        @case('grid') <rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/> @break
        @case('film') <rect x="3.5" y="4.5" width="17" height="15" rx="2"/><path d="M8 4.5v15m8-15v15M4 10h4m-4 4h4m8-4h4m-4 4h4"/> @break
        @case('people') <circle cx="9" cy="8" r="3"/><path d="M3.5 19v-1a4 4 0 0 1 4-4h3a4 4 0 0 1 4 4v1m1-14a3 3 0 0 1 0 6m1 3a4 4 0 0 1 4 4v1"/> @break
        @case('chat') <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H5l1.2-3A7.5 7.5 0 1 1 20 11.5Z"/><path d="M9 10h7m-7 3h4"/> @break
        @case('logout') <path d="M10.5 5H5v14h5.5m3-11 4 4-4 4M9 12h10"/> @break
        @case('arrow') <path d="M5 12h14m-6-6 6 6-6 6"/> @break
        @case('eye') <path d="M3 12s3.3-5.5 9-5.5 9 5.5 9 5.5-3.3 5.5-9 5.5S3 12 3 12Z"/><circle cx="12" cy="12" r="2.2"/> @break
        @case('globe') <circle cx="12" cy="12" r="8"/><ellipse cx="12" cy="12" rx="3.6" ry="8"/><path d="M4 12h16"/> @break
    @endswitch
</svg>
