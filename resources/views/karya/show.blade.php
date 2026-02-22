<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('karya.index') }}" class="p-2 hover:bg-gray-100 rounded-full transition text-gray-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-extrabold text-2xl text-gray-900 leading-tight">
                Detail Karya
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-[3rem] overflow-hidden shadow-2xl border border-gray-100">
                <div class="relative h-[30rem]">
                    <img src="{{ asset('storage/' . $karya->cover_image) }}" alt="{{ $karya->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end p-12">
                        <div>
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-xl font-black text-black shadow-lg uppercase">
                                    {{ substr($karya->user->name, 0, 1) }}
                                </div>
                                <div class="text-white">
                                    <p class="font-bold text-lg mb-0 leading-tight">{{ $karya->user->name }}</p>
                                    <p class="text-white/70 text-sm whitespace-nowrap">{{ $karya->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                            <h1 class="text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                                {{ $karya->title }}
                            </h1>
                        </div>
                    </div>
                </div>

                <div class="p-12">
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed space-y-6">
                        {!! nl2br(e($karya->content)) !!}
                    </div>

                    <div class="mt-16 pt-12 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-6">
                        @auth
                            @if($karya->user_id === auth()->id())
                                <div class="flex gap-4 w-full sm:w-auto">
                                    <a href="{{ route('karya.edit', $karya) }}" class="flex-1 sm:flex-none text-center px-8 py-4 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg">Edit Karya</a>
                                    <form action="{{ route('karya.destroy', $karya) }}" method="POST" class="flex-1 sm:flex-none" onsubmit="return confirm('Apakah Anda yakin ingin menghapus karya ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full px-8 py-4 bg-red-50 text-red-600 border border-red-100 rounded-2xl font-bold hover:bg-red-100 transition">Hapus</button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                        
                        <div class="flex items-center gap-4">
                            <span class="text-gray-400 font-medium">Bagikan:</span>
                            <div class="flex gap-2">
                                <button class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center text-gray-500 hover:bg-black hover:text-white transition">f</button>
                                <button class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center text-gray-500 hover:bg-black hover:text-white transition">t</button>
                                <button class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center text-gray-500 hover:bg-black hover:text-white transition">in</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-12 text-center">
                <a href="{{ route('karya.index') }}" class="inline-flex items-center gap-2 text-gray-500 font-bold hover:text-black transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path></svg>
                    Kembali ke Eksplorasi
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
