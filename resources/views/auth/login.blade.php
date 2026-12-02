<x-guest-layout>
    <x-slot name="title">Masuk</x-slot>

    <div class="mb-6">
        <h1 class="text-lg font-semibold tracking-tight text-ink">Masuk ke panel admin</h1>
        <p class="mt-1 text-sm text-ink-soft">Halaman ini hanya untuk pengelola toko.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="mt-1 block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4 block">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-sand-dark text-denim shadow-sm focus:ring-denim" name="remember">
                <span class="ms-2 text-sm text-ink-soft">Ingat saya</span>
            </label>
        </div>

        <div class="mt-6 flex items-center justify-between gap-3">
            @if (Route::has('password.request'))
                <a class="text-sm text-ink-soft underline hover:text-ink" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif

            <x-primary-button>
                Masuk
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
