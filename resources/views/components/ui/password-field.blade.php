@props([
    'label' => 'Kata Sandi',
    'name' => 'password',
    'id' => null,
    'hint' => null,
    'requirements' => false,
])

@php($inputId = $id ?? $name)

<div @if($requirements) data-password-meter @endif>
    <div class="mb-1.5 flex items-center justify-between gap-2">
        <label for="{{ $inputId }}" class="block text-sm font-medium text-ink">{{ $label }}</label>
        @isset($action)
            {{ $action }}
        @endisset
    </div>

    <div class="relative">
        <input
            id="{{ $inputId }}"
            name="{{ $name }}"
            type="password"
            @if($requirements) data-password-input @endif
            {{ $attributes->class('h-11 w-full rounded-control border border-line bg-white pr-11 pl-3.5 text-base text-ink placeholder:text-muted/65 transition-[border-color,box-shadow] duration-150 hover:border-forest/45 focus:border-forest focus:ring-3 focus:ring-forest/15 focus:outline-none') }}
        >
        <button
            type="button"
            data-password-toggle="{{ $inputId }}"
            aria-label="Lihat kata sandi"
            class="absolute top-1/2 right-1.5 grid size-8 -translate-y-1/2 place-items-center rounded-control text-muted transition-colors duration-150 hover:bg-mist hover:text-deep focus-visible:outline-forest"
        >
            <span data-eye-show><x-ui.icon name="eye" size="size-4" /></span>
            <span data-eye-hide class="hidden"><x-ui.icon name="eye-off" size="size-4" /></span>
        </button>
    </div>

    @if ($requirements)
        <ul class="mt-2.5 flex flex-wrap gap-x-4 gap-y-1 text-xs text-muted" aria-label="Syarat kata sandi">
            <li data-pw-rule="length" class="inline-flex items-center gap-1.5 transition-colors duration-150 data-[met=true]:font-medium data-[met=true]:text-forest">
                <span class="size-1.5 rounded-full bg-current"></span> Minimal 8 karakter
            </li>
            <li data-pw-rule="letter" class="inline-flex items-center gap-1.5 transition-colors duration-150 data-[met=true]:font-medium data-[met=true]:text-forest">
                <span class="size-1.5 rounded-full bg-current"></span> Mengandung huruf
            </li>
            <li data-pw-rule="number" class="inline-flex items-center gap-1.5 transition-colors duration-150 data-[met=true]:font-medium data-[met=true]:text-forest">
                <span class="size-1.5 rounded-full bg-current"></span> Mengandung angka
            </li>
        </ul>
    @elseif ($hint)
        <p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
    @endif
</div>
