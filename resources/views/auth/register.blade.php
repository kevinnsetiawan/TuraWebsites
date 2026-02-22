<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-gray-900">Gabung Tura 🚀</h2>
        <p class="text-gray-500 mt-2">Mulai bagikan karya terbaikmu hari ini.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="space-y-1">
            <x-input-label for="name" :value="__('Nama Lengkap')" class="font-bold text-gray-700" />
            <x-text-input id="name" class="block mt-1 w-full rounded-xl border-gray-200 focus:ring-black focus:border-black" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-6 space-y-1">
            <x-input-label for="email" :value="__('Email')" class="font-bold text-gray-700" />
            <x-text-input id="email" class="block mt-1 w-full rounded-xl border-gray-200 focus:ring-black focus:border-black" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-6 space-y-1">
            <x-input-label for="password" :value="__('Password')" class="font-bold text-gray-700" />

            <x-text-input id="password" class="block mt-1 w-full rounded-xl border-gray-200 focus:ring-black focus:border-black"
                            type="password"
                            name="password"
                            required autocomplete="new-password"
                            placeholder="Maks. 8 karakter" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-6 space-y-1">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="font-bold text-gray-700" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-xl border-gray-200 focus:ring-black focus:border-black"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password"
                            placeholder="Ketik ulang password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-8">
            <x-primary-button class="w-full justify-center py-4 rounded-xl bg-black hover:bg-gray-800 text-white font-bold text-lg shadow-xl hover:scale-[1.02] transition duration-200">
                {{ __('Daftar Sekarang') }}
            </x-primary-button>
        </div>

        <div class="mt-8 text-center text-sm text-gray-600">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-500 transition">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>
