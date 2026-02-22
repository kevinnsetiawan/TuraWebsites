<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-3xl text-gray-800 leading-tight">
            {{ __('Moderasi Karya') }}
        </h2>
        <p class="text-gray-500 mt-1">Kelola dan tinjau karya dari komunitas Tura.</p>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Total Karya</p>
                    <p class="text-4xl font-black text-black">{{ \App\Models\Karya::count() }}</p>
                </div>
                <div class="bg-yellow-50 p-8 rounded-3xl shadow-sm border border-yellow-100">
                    <p class="text-sm font-bold text-yellow-600 uppercase tracking-wider mb-2">Menunggu Persetujuan</p>
                    <p class="text-4xl font-black text-yellow-700">{{ \App\Models\Karya::where('status', 'pending')->count() }}</p>
                </div>
                <div class="bg-green-50 p-8 rounded-3xl shadow-sm border border-green-100">
                    <p class="text-sm font-bold text-green-600 uppercase tracking-wider mb-2">Telah Disetujui</p>
                    <p class="text-4xl font-black text-green-700">{{ \App\Models\Karya::where('status', 'approved')->count() }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-[2.5rem] border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-8 py-6 text-sm font-black text-gray-500 uppercase tracking-wider">Karya</th>
                                <th class="px-8 py-6 text-sm font-black text-gray-500 uppercase tracking-wider">Penulis</th>
                                <th class="px-8 py-6 text-sm font-black text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-8 py-6 text-sm font-black text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($karyas as $karya)
                                <tr class="hover:bg-gray-50/50 transition duration-200">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <img src="{{ asset('storage/' . $karya->cover_image) }}" class="w-16 h-16 rounded-xl object-cover shadow-sm">
                                            <div>
                                                <p class="font-bold text-gray-900 leading-tight">{{ $karya->title }}</p>
                                                <p class="text-gray-400 text-xs mt-1">{{ Str::limit($karya->content, 50) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <p class="font-semibold text-gray-700">{{ $karya->user->name }}</p>
                                        <p class="text-gray-400 text-xs mt-1">{{ $karya->user->email }}</p>
                                    </td>
                                    <td class="px-8 py-6">
                                        @if($karya->status === 'approved')
                                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-700">Disetujui</span>
                                        @elseif($karya->status === 'rejected')
                                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-red-100 text-red-700">Ditolak</span>
                                        @else
                                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">Menunggu</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('karya.show', $karya) }}" target="_blank" class="p-2 text-gray-400 hover:text-black transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </a>
                                            @if($karya->status !== 'approved')
                                                <form action="{{ route('admin.karya.approve', $karya) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="bg-black text-white px-4 py-2 rounded-xl text-xs font-black hover:bg-gray-800 transition shadow-md">Setujui</button>
                                                </form>
                                            @endif
                                            @if($karya->status !== 'rejected')
                                                <form action="{{ route('admin.karya.reject', $karya) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="bg-red-50 text-red-600 border border-red-100 px-4 py-2 rounded-xl text-xs font-black hover:bg-red-100 transition">Tolak</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
                    {{ $karyas->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
