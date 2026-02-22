<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($karya) ? __('Edit Karya') : __('Unggah Karya Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ isset($karya) ? route('karya.update', $karya) : route('karya.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($karya))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 font-bold mb-2">Judul Karya</label>
                        <input type="text" name="title" id="title" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" value="{{ old('title', $karya->title ?? '') }}" required>
                        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="content" class="block text-gray-700 font-bold mb-2">Konten / Deskripsi</label>
                        <textarea name="content" id="content" rows="6" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>{{ old('content', $karya->content ?? '') }}</textarea>
                        @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="cover_image" class="block text-gray-700 font-bold mb-2">Foto Sampul</label>
                        @if(isset($karya) && $karya->cover_image)
                            <img src="{{ asset('storage/' . $karya->cover_image) }}" alt="Current Cover" class="w-32 h-32 object-cover mb-2 rounded">
                        @endif
                        <input type="file" name="cover_image" id="cover_image" class="w-full" {{ isset($karya) ? '' : 'required' }}>
                        <p class="text-gray-500 text-xs mt-1">Format: JPG, PNG, JPG (Maks. 2MB)</p>
                        @error('cover_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end">
                        <x-primary-button>
                            {{ isset($karya) ? __('Simpan Perubahan') : __('Unggah Karya') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
