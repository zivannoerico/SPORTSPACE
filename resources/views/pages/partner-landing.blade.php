@extends('layouts.public')

@section('title', 'Untuk Mitra Venue')
@section('description', 'Daftarkan venue futsal, mini soccer, badminton, basket, atau gym milikmu di SportSpace dan kelola jadwal serta pemesanan lebih teratur.')

@section('content')
    {{-- Partner Hero --}}
    <section class="bg-deep text-paper">
        <div class="page-container grid items-center gap-12 py-14 sm:py-20 lg:grid-cols-[1.05fr_1fr]">
            <div>
                <p class="t-eyebrow !text-sport">Kemitraan SportSpace</p>
                <h1 class="t-display mt-4 !text-paper">Kelola Venue Olahragamu Lebih Teratur.</h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-paper/75 sm:text-lg">
                    Jangkau lebih banyak pemain futsal, mini soccer, badminton, basket, dan gym. Atur daftar lapangan, jam operasional, hingga pemesanan dari satu dashboard mitra.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-ui.button href="{{ url('/register/mitra') }}" variant="accent" size="lg">
                        Daftar Sebagai Mitra <x-ui.icon name="arrow-right" />
                    </x-ui.button>
                    <x-ui.button href="{{ url('/partner') }}" variant="outline" size="lg" class="!border-paper/30 !text-paper hover:!border-paper hover:!bg-paper/10">
                        Lihat Pratinjau Dashboard
                    </x-ui.button>
                </div>
            </div>
            <x-ui.photo src="images/venues/mini-soccer.jpg" sport="mini-soccer" alt="Lapangan olahraga mitra SportSpace" ratio="aspect-[4/3]" class="!rounded-[0.5rem] ring-1 ring-paper/10" />
        </div>
    </section>

    {{-- Benefits --}}
    <section class="page-section">
        <div class="page-container">
            <x-ui.section-heading
                eyebrow="Keuntungan mitra"
                title="Dirancang untuk operasional pemilik venue sehari-hari"
                description="Bukan sekadar direktori — SportSpace membantu mencatat jadwal, mengelola fasilitas, dan merapikan pemesanan." />

            <div class="mt-12 grid gap-8 md:grid-cols-3">
                @foreach ([
                    ['Jangkauan Pemain Lebih Luas', 'Venue di Kabupaten Banyuwangi tampil terstruktur berdasarkan kecamatan, jenis olahraga, fasilitas, dan harga sehingga mudah ditemukan pemain.'],
                    ['Pengelolaan Lapangan & Gym', 'Atur tarif per jam untuk lapangan atau paket akses harian dan membership khusus untuk fasilitas gym.'],
                    ['Kontrol Jadwal & Pemesanan', 'Tandai jam tutup atau blokir tanggal perawatan, pantau status pembayaran, dan lihat ringkasan performa venue.'],
                ] as [$title, $desc])
                    <div class="border-t-2 border-deep pt-5">
                        <h3 class="t-heading">{{ $title }}</h3>
                        <p class="t-body mt-2.5 text-sm text-muted">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How Partnership Works --}}
    <section class="page-section border-y border-line bg-mist/60">
        <div class="page-container grid gap-12 lg:grid-cols-[0.85fr_1.15fr]">
            <x-ui.section-heading
                eyebrow="Alur kemitraan"
                title="Empat langkah mulai bergabung"
                description="Proses pendaftaran dan verifikasi mitra dilakukan secara transparan." />

            <ol class="divide-y divide-line border-y border-line">
                @foreach ([
                    ['Ajukan Pendaftaran Mitra', 'Isi data penanggung jawab dan profil usaha venue melalui formulir pendaftaran mitra.'],
                    ['Verifikasi Akun oleh Admin', 'Tim SportSpace meninjau kelengkapan data pengajuan mitra untuk menjaga kepercayaan pelanggan.'],
                    ['Tambahkan Venue & Fasilitas', 'Unggah foto venue, daftar lapangan atau paket gym, jam buka, serta informasi rekening penerimaan.'],
                    ['Mulai Terima Pemesanan', 'Venue tampil di katalog publik setelah disetujui dan siap menerima pemesanan dari pelanggan.'],
                ] as $i => [$title, $text])
                    <li class="grid grid-cols-[3rem_1fr] gap-4 py-6">
                        <span class="font-display text-2xl font-semibold text-forest/50 tabular-nums">0{{ $i + 1 }}</span>
                        <div>
                            <h3 class="t-heading">{{ $title }}</h3>
                            <p class="t-meta mt-1.5">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FAQ + CTA --}}
    <section class="page-section">
        <div class="page-container grid gap-12 lg:grid-cols-[0.85fr_1.15fr]">
            <x-ui.section-heading eyebrow="FAQ Mitra" title="Pertanyaan seputar kemitraan" />
            <div class="divide-y divide-line border-y border-line">
                @foreach ([
                    ['Jenis venue apa saja yang dapat mendaftar?', 'Venue futsal, mini soccer, badminton, basket, maupun pusat kebugaran/gym dapat bergabung, termasuk kompleks multi-olahraga.'],
                    ['Apakah satu akun mitra bisa mengelola lebih dari satu venue?', 'Ya. Dashboard mitra dirancang agar pemilik dapat mengelola beberapa cabang venue beserta lapangan dan jadwal masing-masing.'],
                    ['Bagaimana pengaturan untuk venue gym?', 'Untuk kategori gym, mitra dapat menampilkan paket akses harian, paket sesi, maupun membership tanpa dipaksa mengikuti format slot lapangan per jam.'],
                ] as $i => [$q, $a])
                    <div class="py-5">
                        <button type="button" data-accordion-btn aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="faq-m-{{ $i }}"
                                class="flex w-full items-center justify-between gap-4 text-left font-display text-lg font-semibold text-deep">
                            <span>{{ $q }}</span>
                            <x-ui.icon name="chevron-down" data-accordion-icon class="transition-transform {{ $i === 0 ? 'rotate-180' : '' }}" />
                        </button>
                        <div id="faq-m-{{ $i }}" @if($i !== 0) hidden @endif class="mt-3 text-sm leading-relaxed text-muted">
                            {{ $a }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="page-container mt-16">
            <div class="flex flex-col items-start justify-between gap-6 rounded-panel bg-forest p-8 text-paper sm:p-12 md:flex-row md:items-center">
                <div class="max-w-xl">
                    <h2 class="t-title !text-paper">Siap mengenalkan venuemu ke lebih banyak pemain?</h2>
                    <p class="mt-3 text-paper/80">Ajukan pendaftaran mitra sekarang — proses cepat dan terarah.</p>
                </div>
                <x-ui.button href="{{ url('/register/mitra') }}" variant="accent" size="lg">
                    Gabung Sebagai Mitra <x-ui.icon name="arrow-up-right" />
                </x-ui.button>
            </div>
        </div>
    </section>
@endsection
