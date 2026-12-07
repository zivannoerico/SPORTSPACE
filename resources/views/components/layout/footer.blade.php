<footer class="bg-deep text-paper/75">
    <div class="page-container py-14 sm:py-16">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1.2fr]">
            <div class="max-w-sm sm:col-span-2 lg:col-span-1">
                <x-brand.logo tone="light" />
                <p class="mt-4 text-sm leading-relaxed">
                    SportSpace menghubungkan pemain dengan venue futsal, mini soccer, badminton, basket, dan gym di wilayah Kabupaten Banyuwangi, Jawa Timur.
                </p>
            </div>

            <div>
                <h2 class="font-sans text-xs font-semibold tracking-[0.14em] text-sport uppercase">Navigasi</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ url('/') }}" class="transition-colors hover:text-paper">Beranda</a></li>
                    <li><a href="{{ url('/venues') }}" class="transition-colors hover:text-paper">Jelajahi Lapangan</a></li>
                    <li><a href="{{ url('/cara-kerja') }}" class="transition-colors hover:text-paper">Cara Kerja</a></li>
                    <li><a href="{{ url('/mitra') }}" class="transition-colors hover:text-paper">Untuk Mitra</a></li>
                    <li><a href="{{ url('/design-system') }}" class="transition-colors hover:text-paper">Design System</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-sans text-xs font-semibold tracking-[0.14em] text-sport uppercase">Olahraga</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ url('/venues?sport=futsal') }}" class="transition-colors hover:text-paper">Futsal</a></li>
                    <li><a href="{{ url('/venues?sport=mini-soccer') }}" class="transition-colors hover:text-paper">Mini Soccer</a></li>
                    <li><a href="{{ url('/venues?sport=badminton') }}" class="transition-colors hover:text-paper">Badminton</a></li>
                    <li><a href="{{ url('/venues?sport=basket') }}" class="transition-colors hover:text-paper">Basket</a></li>
                    <li><a href="{{ url('/venues?sport=gym') }}" class="transition-colors hover:text-paper">Gym</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-sans text-xs font-semibold tracking-[0.14em] text-sport uppercase">Kontak & Pratinjau Portal</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    <li>halo@sportspace.example</li>
                    <li>+62 800-0000-0000</li>
                </ul>
                <div class="mt-4 flex flex-wrap gap-2 text-xs">
                    <a href="{{ url('/customer') }}" class="rounded-full border border-paper/20 px-2.5 py-1 text-paper/80 hover:border-sport hover:text-sport">Customer</a>
                    <a href="{{ url('/partner') }}" class="rounded-full border border-paper/20 px-2.5 py-1 text-paper/80 hover:border-sport hover:text-sport">Mitra</a>
                    <a href="{{ url('/admin') }}" class="rounded-full border border-paper/20 px-2.5 py-1 text-paper/80 hover:border-sport hover:text-sport">Super Admin</a>
                </div>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-2 border-t border-paper/15 pt-6 text-xs text-paper/60 sm:flex-row sm:justify-between">
            <p>&copy; {{ now()->year }} SportSpace. Hak cipta dilindungi.</p>
            <p>Platform pemesanan fasilitas olahraga Kabupaten Banyuwangi, Jawa Timur.</p>
        </div>
    </div>
</footer>
