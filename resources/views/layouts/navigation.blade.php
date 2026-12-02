<nav x-data="{ open: false }" class="border-b border-sand bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center" aria-label="9teenclothes, ke beranda">
                        <img src="{{ Storage::disk('public')->url('logo/9teenclothes-logo.png') }}"
                             alt="Logo 9teenclothes"
                             width="160" height="40"
                             class="h-10 w-auto">
                        <span class="ms-2 text-base font-semibold tracking-tight text-ink">9teenclothes</span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        Beranda
                    </x-nav-link>

                    <x-nav-link :href="route('katalog')" :active="request()->routeIs('katalog', 'katalog.series', 'produk.show')">
                        Katalog
                    </x-nav-link>

                    <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                        Tentang Kami
                    </x-nav-link>

                    @auth
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                            Admin
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <div class="hidden sm:ms-6 sm:flex sm:items-center">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-ink-soft transition duration-150 ease-in-out hover:text-ink focus:outline-none">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profil
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    Keluar
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="btn-primary px-4 py-2">
                        Masuk
                    </a>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button type="button"
                        @click="open = ! open"
                        :aria-expanded="open ? 'true' : 'false'"
                        aria-controls="mobile-menu"
                        aria-label="Buka menu navigasi"
                        class="inline-flex items-center justify-center rounded-md p-2.5 text-ink-soft transition duration-150 ease-in-out hover:bg-paper hover:text-ink focus:outline-none focus:bg-paper focus:text-ink">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" x-show="open" x-cloak class="sm:hidden">
        <div class="space-y-1 pb-3 pt-2">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                Beranda
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('katalog')" :active="request()->routeIs('katalog', 'katalog.series', 'produk.show')">
                Katalog
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                Tentang Kami
            </x-responsive-nav-link>

            @auth
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                    Admin
                </x-responsive-nav-link>
            @endauth
        </div>

        <div class="border-t border-sand pb-1 pt-4">
            @auth
                <div class="px-4">
                    <div class="text-base font-medium text-ink">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-ink-soft">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        Profil
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            Keluar
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="px-4">
                    <a href="{{ route('login') }}" class="block px-4 py-3 text-sm font-medium text-denim hover:text-denim-dark">
                        Masuk
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
