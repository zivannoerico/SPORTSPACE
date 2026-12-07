@extends('layouts.public')

@section('title', 'Cara Kerja')
@section('description', 'Langkah mudah menemukan, memesan, dan mengonfirmasi lapangan futsal, mini soccer, badminton, basket, atau gym di SportSpace.')

@section('content')
    <section class="bg-deep text-paper">
        <div class="page-container py-14 sm:py-20">
            <p class="t-eyebrow !text-sport">Panduan pelanggan</p>
            <h1 class="t-display mt-3 max-w-3xl !text-paper">Dari cari venue sampai bermain, enam langkah jelas.</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-paper/75 sm:text-lg">
                SportSpace menyederhanakan proses pemesanan lapangan dan akses gym dengan transparansi jadwal, harga, serta verifikasi pembayaran manual yang terpantau.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <x-ui.button href="{{ url('/venues') }}" variant="accent" size="lg">
                    Jelajahi Lapangan <x-ui.icon name="arrow-right" />
                </x-ui.button>
                <x-ui.button href="{{ url('/mitra') }}" variant="outline" size="lg" class="!border-paper/30 !text-paper hover:!border-paper hover:!bg-paper/10">
                    Saya pemilik venue
                </x-ui.button>
            </div>
        </div>
    </section>

    {{-- 6-step Journey --}}
    <section class="page-section">
        <div class="page-container">
            <x-ui.section-heading
                eyebrow="Alur pemesanan"
                title="Enam tahap pemesanan di SportSpace"
                description="Setiap status booking dapat dipantau langsung melalui dashboard pelanggan." />

            <ol class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['01', 'Temukan Venue', 'Cari venue di Kabupaten Banyuwangi berdasarkan wilayah kecamatan, kategori olahraga (Futsal, Mini Soccer, Badminton, Basket, Gym), dan kisaran harga.'],
                    ['02', 'Pilih Olahraga & Jadwal', 'Bandingkan lapangan dan slot jam bermain. Khusus Gym, pilih akses harian, paket sesi, atau membership.'],
                    ['03', 'Lengkapi Data Pemesanan', 'Periksa ringkasan venue, tanggal, durasi atau paket, lalu lengkapi data pemesan.'],
                    ['04', 'Lakukan Pembayaran Manual', 'Transfer sesuai nominal tagihan ke rekening resmi yang tertera pada detail pemesanan, lalu unggah bukti transfer.'],
                    ['05', 'Tunggu Verifikasi Pembayaran', 'Tim memverifikasi bukti pembayaranmu. Status berubah otomatis dari Menunggu Verifikasi menjadi Terkonfirmasi.'],
                    ['06', 'Terima Konfirmasi Booking', 'Dapatkan kode booking resmi di dashboard dan tunjukkan saat tiba di lokasi venue.'],
                ] as [$num, $title, $desc])
                    <li class="flex flex-col rounded-panel border border-line bg-white p-6">
                        <span class="font-display text-3xl font-semibold text-forest/45 tabular-nums">{{ $num }}</span>
                        <h3 class="t-heading mt-4">{{ $title }}</h3>
                        <p class="t-body mt-2 text-sm text-muted">{{ $desc }}</p>
                    </li>
                @endforeach
            </ol>

            {{-- Distinction: Court vs Gym --}}
            <div class="mt-14 grid gap-6 rounded-panel border border-line bg-mist/60 p-6 sm:p-8 lg:grid-cols-2">
                <div>
                    <p class="t-eyebrow">Lapangan per jam</p>
                    <h3 class="t-heading mt-2">Futsal, Mini Soccer, Badminton, &amp; Basket</h3>
                    <p class="t-meta mt-2">Pemesanan dilakukan berdasarkan pilihan lapangan, tanggal bermain, dan durasi jam. Cocok untuk main bareng tim maupun latihan rutin.</p>
                </div>
                <div class="border-t border-line pt-6 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8">
                    <p class="t-eyebrow">Akses fleksibel</p>
                    <h3 class="t-heading mt-2">Gym &amp; Pusat Kebugaran</h3>
                    <p class="t-meta mt-2">Tidak dibatasi slot lapangan per jam. Pelanggan dapat memilih akses harian (day pass), paket kunjungan sesi, atau membership bulanan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="page-section border-t border-line bg-white">
        <div class="page-container grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
            <x-ui.section-heading eyebrow="Pertanyaan umum" title="Hal yang sering ditanyakan" />
            <div class="divide-y divide-line border-y border-line">
                @foreach ([
                    ['Bagaimana proses pembayaran manual bekerja?', 'Setelah membuat pesanan, kamu akan melihat nomor rekening tujuan dan nominal transfer. Unggah foto atau tangkapan layar bukti transfer di halaman detail booking untuk diverifikasi.'],
                    ['Berapa lama proses verifikasi pembayaran?', 'Verifikasi biasanya diproses pada jam operasional venue. Kamu dapat memantau statusnya kapan saja di menu Booking Saya.'],
                    ['Apakah jadwal bisa dibatalkan?', 'Pembatalan dapat diajukan sebelum jadwal dimulai melalui halaman detail booking sesuai ketentuan masing-masing venue.'],
                ] as $i => [$q, $a])
                    <div class="py-5">
                        <button type="button" data-accordion-btn aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="faq-hw-{{ $i }}"
                                class="flex w-full items-center justify-between gap-4 text-left font-display text-lg font-semibold text-deep">
                            <span>{{ $q }}</span>
                            <x-ui.icon name="chevron-down" data-accordion-icon class="transition-transform {{ $i === 0 ? 'rotate-180' : '' }}" />
                        </button>
                        <div id="faq-hw-{{ $i }}" @if($i !== 0) hidden @endif class="mt-3 text-sm leading-relaxed text-muted">
                            {{ $a }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
