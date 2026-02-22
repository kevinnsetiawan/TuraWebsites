<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tura - Komunitas Karya Kreatif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-900">
    <nav class="fixed w-full z-50 glass shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <div class="w-8 h-8 bg-black rounded-lg flex items-center justify-center">
                        <span class="text-white font-black text-xl italic">T</span>
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight">Tura.</span>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8 font-semibold">
                        <a href="#about" class="hover:text-black text-gray-600 transition">Tentang</a>
                        <a href="#vision" class="hover:text-black text-gray-600 transition">Visi & Misi</a>
                        <a href="{{ route('karya.index') }}" class="hover:text-black text-gray-600 transition">Eksplorasi Karya</a>
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-black text-white px-5 py-2 rounded-full hover:bg-gray-800 transition shadow-lg">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-black transition">Masuk</a>
                            <a href="{{ route('register') }}" class="bg-black text-white px-5 py-2 rounded-full hover:bg-gray-800 transition shadow-lg ml-2">Gabung</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center lg:text-left grid lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h1 class="text-5xl lg:text-7xl font-extrabold leading-tight mb-6">
                            Wadah Kreativitas <span class="text-blue-600">Komunitas Tura</span>
                        </h1>
                        <p class="text-xl text-gray-600 mb-8 max-w-lg mx-auto lg:mx-0">
                            Tempat berkumpulnya para kreator untuk berbagi inspirasi, memamerkan karya terbaik, dan tumbuh bersama dalam ekosistem digital yang dinamis.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <a href="{{ route('karya.index') }}" class="bg-black text-white px-8 py-4 rounded-full font-bold text-lg hover:scale-105 transition shadow-2xl">Lihat Semua Karya</a>
                            <a href="{{ route('register') }}" class="bg-white text-black border-2 border-black px-8 py-4 rounded-full font-bold text-lg hover:bg-gray-50 transition">Gabung Sekarang</a>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse"></div>
                        <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse delay-1000"></div>
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Community workspace" class="rounded-3xl shadow-2xl relative z-10">
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="order-2 lg:order-1">
                        <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Collaboration" class="rounded-3xl shadow-xl">
                    </div>
                    <div class="order-1 lg:order-2">
                        <h2 class="text-4xl font-bold mb-6 italic tracking-tight underline decoration-blue-500 decoration-4 underline-offset-8">Tentang Tura.</h2>
                        <p class="text-lg text-gray-700 leading-relaxed mb-6">
                            Tura lahir dari semangat kolaborasi. Kami percaya bahwa setiap individu memiliki potensi kreatif yang luar biasa jika didukung oleh lingkungan yang tepat.
                        </p>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mt-1">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <span class="font-medium">Komunitas Berbasis Karya</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mt-1">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <span class="font-medium">Akses ke Berbagai Portofolio</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Vision & Mission Section -->
        <section id="vision" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold mb-4">Visi & Misi Kami</h2>
                    <div class="w-20 h-1 bg-black mx-auto"></div>
                </div>
                <div class="grid md:grid-cols-2 gap-12">
                    <div class="bg-white p-10 rounded-3xl shadow-sm border border-gray-100">
                        <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center mb-6 text-white text-2xl">👁️</div>
                        <h3 class="text-2xl font-bold mb-4">Visi</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Menjadi pusat ekosistem kreatif terkemuka yang menghubungkan ribuan bakat di seluruh Nusantara dalam satu platform kolaboratif yang terintegrasi.
                        </p>
                    </div>
                    <div class="bg-white p-10 rounded-3xl shadow-sm border border-gray-100">
                        <div class="w-12 h-12 bg-purple-600 rounded-2xl flex items-center justify-center mb-6 text-white text-2xl">🚀</div>
                        <h3 class="text-2xl font-bold mb-4">Misi</h3>
                        <ul class="space-y-3 text-gray-600">
                            <li>• Menyediakan platform pameran karya yang inklusif.</li>
                            <li>• Membangun jaringan profesional antar anggota komunitas.</li>
                            <li>• Mendorong pertumbuhan ekonomi kreatif dari tingkat akar rumput.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Latest Works Section -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-4">
                    <div>
                        <h2 class="text-4xl font-bold mb-4">Karya Terbaru</h2>
                        <p class="text-gray-600">Intip apa yang sedang dikerjakan oleh anggota komunitas kami.</p>
                    </div>
                    <a href="{{ route('karya.index') }}" class="text-blue-600 font-bold hover:underline flex items-center gap-1 group">
                        Lihat Semua <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($latestKaryas as $karya)
                        <div class="group bg-gray-50 rounded-3xl overflow-hidden hover:shadow-2xl transition duration-500 border border-gray-100">
                            <div class="relative overflow-hidden h-64">
                                <img src="{{ asset('storage/' . $karya->cover_image) }}" alt="{{ $karya->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                                    <span class="text-white font-medium">Lihat Detail</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold mb-2 group-hover:text-blue-600 transition">{{ $karya->title }}</h3>
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="w-6 h-6 bg-gray-300 rounded-full overflow-hidden">
                                        <div class="flex items-center justify-center w-full h-full text-[10px] font-bold uppercase">{{ substr($karya->user->name, 0, 1) }}</div>
                                    </div>
                                    <span class="text-sm text-gray-500 font-medium">{{ $karya->user->name }}</span>
                                </div>
                                <p class="text-gray-600 mb-6 text-sm line-clamp-2">
                                    {{ $karya->content }}
                                </p>
                                <a href="{{ route('karya.show', $karya) }}" class="inline-block w-full text-center py-3 bg-white border border-gray-200 rounded-xl font-bold text-gray-800 hover:bg-black hover:text-white transition">Baca Selengkapnya</a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-20 text-center bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                            <p class="text-gray-500 text-lg">Belum ada karya yang diunggah.</p>
                            <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">Jadilah yang pertama!</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-blue-600 rounded-[3rem] p-12 lg:p-20 text-center text-white relative overflow-hidden shadow-2xl">
                    <div class="relative z-10">
                        <h2 class="text-4xl lg:text-5xl font-extrabold mb-6 italic italic">Siap Menunjukkan Bakatmu?</h2>
                        <p class="text-xl opacity-90 mb-10 max-w-2xl mx-auto">
                            Bergabunglah dengan ratusan anggota lainnya dan mulailah membangun portofoliomu hari ini.
                        </p>
                        <a href="{{ route('register') }}" class="bg-white text-blue-600 px-10 py-4 rounded-full font-black text-xl hover:scale-105 transition shadow-lg inline-block">Mulai Sekarang</a>
                    </div>
                    <!-- Decorative shapes -->
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full"></div>
                    <div class="absolute -bottom-10 -left-10 w-64 h-64 bg-black/10 rounded-full"></div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-white py-12 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-500">
            <p>&copy; {{ date('Y') }} Tura Community. Built with Laravel 11 & Tailwind CSS.</p>
        </div>
    </footer>
</body>
</html>
