<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    {{ __("Selamat datang, ") . auth()->user()->name }}!
                </div>
            </div>

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold">Karya Saya</h3>
                <a href="{{ route('karya.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                    + Unggah Karya Baru
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse(auth()->user()->karyas as $karya)
                    <div class="group bg-white rounded-3xl overflow-hidden hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full">
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ asset('storage/' . $karya->cover_image) }}" alt="{{ $karya->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute top-4 right-4">
                                @if($karya->status === 'approved')
                                    <span class="px-3 py-1 bg-green-500 text-white text-[10px] font-black uppercase tracking-wider rounded-full shadow-lg">Disetujui</span>
                                @elseif($karya->status === 'rejected')
                                    <span class="px-3 py-1 bg-red-500 text-white text-[10px] font-black uppercase tracking-wider rounded-full shadow-lg">Ditolak</span>
                                @else
                                    <span class="px-3 py-1 bg-yellow-500 text-white text-[10px] font-black uppercase tracking-wider rounded-full shadow-lg">Menunggu</span>
                                @endif
                            </div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col">
                            <h4 class="font-bold text-lg mb-4 text-gray-900 line-clamp-1">{{ $karya->title }}</h4>
                            <div class="mt-auto flex items-center justify-between border-t border-gray-50 pt-4">
                                <div class="flex gap-3">
                                    <a href="{{ route('karya.show', $karya) }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">Lihat</a>
                                    <a href="{{ route('karya.edit', $karya) }}" class="text-sm font-bold text-gray-600 hover:text-black">Edit</a>
                                </div>
                                <form action="{{ route('karya.destroy', $karya) }}" method="POST" onsubmit="return confirm('Hapus karya ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-sm font-bold text-red-500 hover:text-red-700">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-12 text-center rounded-lg shadow-sm">
                        <p class="text-gray-500">Anda belum mengunggah karya apapun.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
