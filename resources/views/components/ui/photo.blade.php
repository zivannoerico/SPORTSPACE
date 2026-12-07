{{--
    Venue photograph slot.
    Pass `src` (path under /public, e.g. images/venues/futsal.jpg) once real photos exist.
    Without `src`, a court-line placeholder in the brand palette is shown instead.
--}}
@props(['src' => null, 'alt' => '', 'sport' => 'futsal', 'ratio' => 'aspect-[4/3]'])

<div {{ $attributes->class(['relative overflow-hidden rounded-panel bg-forest', $ratio]) }}>
    @if ($src && file_exists(public_path($src)))
        <img src="{{ asset($src) }}" alt="{{ $alt }}" loading="lazy" class="absolute inset-0 size-full object-cover">
    @else
        <svg class="absolute inset-0 size-full text-sport/30" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" fill="none" stroke="currentColor" stroke-width="2" role="img" aria-label="{{ $alt ?: 'Ilustrasi lapangan ' . $sport }}">
            @switch($sport)
                @case('badminton')
                    <rect x="60" y="30" width="280" height="240" />
                    <path d="M60 150h280M60 70h280M60 230h280M200 30v40M200 230v40M60 110h280M60 190h280" />
                    @break
                @case('basket')
                    <rect x="30" y="40" width="340" height="220" />
                    <path d="M200 40v220" />
                    <circle cx="200" cy="150" r="38" />
                    <path d="M30 100h60v100H30M370 100h-60v100h60" />
                    @break
                @default
                    <rect x="30" y="40" width="340" height="220" />
                    <path d="M200 40v220" />
                    <circle cx="200" cy="150" r="36" />
                    <path d="M30 105h50v90H30M370 105h-50v90h50" />
            @endswitch
        </svg>
    @endif
</div>
