<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-extrabold text-3xl text-gray-900 leading-tight">
                    {{ __('Eksplorasi Karya') }}
                </h2>
                <p class="text-gray-500 mt-1">Inspirasi dari seluruh anggota komunitas Tura.</p>
            </div>
            @auth
                <a href="{{ route('karya.create') }}" class="bg-black text-white px-6 py-3 rounded-xl font-bold hover:bg-gray-800 transition shadow-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Unggah Karya
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($karyas as $karya)
                    <div class="group bg-white rounded-3xl overflow-hidden hover:shadow-2xl transition duration-500 border border-gray-100 flex flex-col h-full">
                        <div class="relative overflow-hidden h-64">
                            <img src="{{ asset('storage/' . $karya->cover_image) }}" alt="{{ $karya->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500 font-bold">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                                <span class="text-white font-medium">Lihat Detail</span>
                            </div>
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <h3 class="text-2xl font-bold mb-3 group-hover:text-blue-600 transition truncate">{{ $karya->title }}</h3>
                            <div class="flex items-center gap-2 mb-4 text-sm text-gray-500 font-medium">
                                <div class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center text-[10px] font-bold text-gray-600 uppercase">
                                    {{ substr($karya->user->name, 0, 1) }}
                                </div>
                                <span>{{ $karya->user->name }}</span>
                                <span class="mx-1">•</span>
                                <span>{{ $karya->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-600 mb-6 text-sm line-clamp-3 leading-relaxed">
                                {{ $karya->content }}
                            </p>
                            <div class="mt-auto">
                                <a href="{{ route('karya.show', $karya) }}" class="inline-block w-full text-center py-4 bg-gray-50 border border-gray-100 rounded-2xl font-bold text-gray-800 hover:bg-black hover:text-white hover:border-black transition duration-300 shadow-sm">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-24 text-center bg-white rounded-[3rem] border-2 border-dashed border-gray-200 shadow-sm">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Karya</h3>
                        <p class="text-gray-500 mb-8">Jadilah yang pertama untuk membagikan kreativitasmu!</p>
                        @auth
                            <a href="{{ route('karya.create') }}" class="bg-black text-white px-8 py-4 rounded-2xl font-bold hover:scale-105 transition shadow-lg inline-block">Mulai Berkarya</a>
                        @else
                            <a href="{{ route('register') }}" class="bg-black text-white px-8 py-4 rounded-2xl font-bold hover:scale-105 transition shadow-lg inline-block">Gabung Sekarang</a>
                        @endauth
                    </div>
                @endforelse
            </div>
            <div class="mt-16">
                {{ $karyas->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
