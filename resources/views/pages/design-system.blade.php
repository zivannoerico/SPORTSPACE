@extends('layouts.public')

@section('title', 'Design System')

@section('content')
    <section class="page-section pb-8">
        <div class="page-container">
            <p class="t-eyebrow">Design system</p>
            <h1 class="t-display mt-3 max-w-3xl">Fondasi visual SportSpace</h1>
            <p class="t-lead mt-5 max-w-2xl">Warna, tipografi, dan komponen dasar yang dipakai di seluruh halaman. Halaman ini hanya referensi statis.</p>
        </div>
    </section>

    {{-- Colors --}}
    <section class="py-10">
        <div class="page-container">
            <h2 class="t-heading mb-5">Warna</h2>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-8">
                @foreach ([
                    ['Deep', '#14251F', 'bg-deep', 'text-paper'],
                    ['Forest', '#243C32', 'bg-forest', 'text-paper'],
                    ['Sport', '#C7F36B', 'bg-sport', 'text-deep'],
                    ['Paper', '#F6F7F2', 'bg-paper border border-line', 'text-ink'],
                    ['Ink', '#252A27', 'bg-ink', 'text-paper'],
                    ['Mist', '#ECEEE5', 'bg-mist', 'text-ink'],
                    ['Line', '#DCDFD3', 'bg-line', 'text-ink'],
                    ['Muted', '#5B665F', 'bg-muted', 'text-paper'],
                ] as [$name, $hex, $bg, $fg])
                    <div class="rounded-panel p-4 pt-12 {{ $bg }} {{ $fg }}">
                        <p class="text-sm font-semibold">{{ $name }}</p>
                        <p class="text-xs opacity-80">{{ $hex }}</p>
                    </div>
                @endforeach
            </div>
            <p class="t-meta mt-4">Deep dan Forest membawa identitas, Sport hanya untuk aksen dan aksi utama, Paper sebagai latar halaman.</p>
        </div>
    </section>

    {{-- Typography --}}
    <section class="py-10">
        <div class="page-container">
            <h2 class="t-heading mb-5">Tipografi</h2>
            <div class="divide-y divide-line rounded-panel border border-line">
                @foreach ([
                    ['t-display', 'Display', 'Bricolage Grotesque 600, hero halaman'],
                    ['t-title', 'Title', 'Judul bagian'],
                    ['t-heading', 'Heading', 'Judul kartu, daftar, dan panel'],
                    ['t-lead', 'Lead', 'Paragraf pembuka di bawah judul'],
                    ['t-body', 'Body', 'Teks isi utama, Instrument Sans'],
                    ['t-meta', 'Meta', 'Keterangan, label, dan informasi pendukung'],
                    ['t-eyebrow', 'Eyebrow', 'Label kecil di atas judul'],
                ] as [$class, $label, $note])
                    <div class="grid items-baseline gap-2 p-5 sm:grid-cols-[9rem_1fr] sm:gap-6">
                        <p class="t-meta">{{ $label }}</p>
                        <div>
                            <p class="{{ $class }}">Lapangan yang tepat</p>
                            <p class="t-meta mt-1">{{ $note }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Buttons & badges --}}
    <section class="py-10">
        <div class="page-container grid gap-10 lg:grid-cols-2">
            <div>
                <h2 class="t-heading mb-5">Tombol</h2>
                <div class="flex flex-wrap items-center gap-3">
                    <x-ui.button variant="primary">Primary</x-ui.button>
                    <x-ui.button variant="accent">Accent</x-ui.button>
                    <x-ui.button variant="outline">Outline</x-ui.button>
                    <x-ui.button variant="ghost">Ghost</x-ui.button>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <x-ui.button size="sm">Kecil</x-ui.button>
                    <x-ui.button size="md">Sedang</x-ui.button>
                    <x-ui.button size="lg">Besar <x-ui.icon name="arrow-right" /></x-ui.button>
                    <x-ui.button disabled>Nonaktif</x-ui.button>
                </div>
            </div>

            <div>
                <h2 class="t-heading mb-5">Badge dan ikon</h2>
                <div class="flex flex-wrap items-center gap-3">
                    <x-ui.badge>Netral</x-ui.badge>
                    <x-ui.badge tone="brand">Brand</x-ui.badge>
                    <x-ui.badge tone="accent"><x-ui.icon name="check" size="size-3.5" /> Tersedia</x-ui.badge>
                </div>
                <div class="mt-5 flex flex-wrap gap-4 text-forest">
                    @foreach (['futsal', 'badminton', 'basketball', 'pin', 'calendar', 'clock', 'search'] as $icon)
                        <span class="grid size-11 place-items-center rounded-control bg-mist" title="{{ $icon }}"><x-ui.icon :name="$icon" size="size-6" /></span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Form --}}
    <section class="py-10">
        <div class="page-container">
            <h2 class="t-heading mb-5">Input</h2>
            <div class="grid max-w-3xl gap-5 sm:grid-cols-2">
                <x-ui.field name="demo_nama" label="Nama lengkap" placeholder="Contoh: Budi Santoso" />
                <x-ui.field name="demo_tanggal" label="Tanggal main" type="date" hint="Contoh teks bantuan." />
            </div>
        </div>
    </section>

    {{-- Photo slots --}}
    <section class="py-10 pb-20">
        <div class="page-container">
            <h2 class="t-heading mb-2">Slot foto venue</h2>
            <p class="t-meta mb-5">Ilustrasi garis lapangan tampil sampai foto asli diberikan lewat atribut <code>src</code>, misalnya <code>images/venues/futsal.jpg</code>.</p>
            <div class="grid gap-4 sm:grid-cols-3">
                <x-ui.photo sport="futsal" alt="Lapangan futsal" />
                <x-ui.photo sport="badminton" alt="Lapangan badminton" />
                <x-ui.photo sport="basket" alt="Lapangan basket" />
            </div>
        </div>
    </section>
@endsection
