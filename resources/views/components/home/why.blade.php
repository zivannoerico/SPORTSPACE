{{-- Why SportSpace: editorial split with a numbered list instead of icon cards. Also anchors "Cara Kerja". --}}
<section id="cara-kerja" class="page-section scroll-mt-16">
    <div class="page-container grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
        <div data-reveal class="lg:sticky lg:top-28 lg:self-start">
            <x-ui.section-heading eyebrow="Kenapa SportSpace" title="Cari, bandingkan, dan pesan tanpa ribet."
                description="Semua informasi yang kamu butuhkan sebelum bermain tersedia di satu tempat." />
            <x-ui.photo src="images/venues/badminton.jpg" sport="badminton" alt="Hall badminton indoor dengan lantai kayu"
                class="mt-8 hidden lg:block" ratio="aspect-[4/3]" />
        </div>

        <ol data-reveal-stagger class="divide-y divide-line border-y border-line">
            @foreach ([
                ['Mudah Menemukan Lapangan', 'Cari venue di wilayah Kabupaten Banyuwangi berdasarkan kecamatan, jenis olahraga, dan tanggal bermain tanpa harus menghubungi satu per satu.'],
                ['Informasi Venue yang Jelas', 'Lihat foto, lokasi, fasilitas, dan harga per jam sebelum memutuskan.'],
                ['Pemesanan Lebih Praktis', 'Pilih jadwal yang sesuai dan selesaikan pemesanan dalam beberapa langkah singkat.'],
                ['Beragam Pilihan Olahraga', 'Futsal, badminton, dan basket tersedia dari berbagai venue dalam satu platform.'],
            ] as $i => [$title, $text])
                <li data-reveal class="grid grid-cols-[3rem_1fr] gap-4 py-7 sm:grid-cols-[4rem_1fr]">
                    <span class="font-display text-3xl font-semibold text-forest/40 tabular-nums">0{{ $i + 1 }}</span>
                    <div>
                        <h3 class="t-heading">{{ $title }}</h3>
                        <p class="t-body mt-2 max-w-lg text-muted">{{ $text }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
