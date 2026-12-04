<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo MakaraGrowth -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-lg tracking-tight text-blue-950">
                        Makara<span class="text-yellow-500">Growth</span>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('mentors.index')" :active="request()->routeIs('mentors.*')">
                        Mentor Alumni
                    </x-nav-link>

                    <x-nav-link :href="route('growth.index')" :active="request()->routeIs('growth.*')">
                          Growth+
                    </x-nav-link>

                    <x-nav-link :href="route('forum.index')" :active="request()->routeIs('forum.*')">
                        Forum
                    </x-nav-link>

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Makara Nexus
                    </x-nav-link>

                    <x-nav-link :href="route('opportunities.index')" :active="request()->routeIs('opportunities.*')">
                        Katalog Peluang
                    </x-nav-link>

                    <x-nav-link :href="route('applications.index')" :active="request()->routeIs('applications.*')">
                        Lamaran Saya
                    </x-nav-link>

                    <x-nav-link :href="route('portfolio.index')" :active="request()->routeIs('portfolio.*')">
                        Portofolio
                    </x-nav-link>

                    @role('admin')
                        <x-nav-link :href="route('admin.portfolio.index')" :active="request()->routeIs('admin.portfolio.*')">
                            Verifikasi Admin
                        </x-nav-link>
                    @endrole
                    
                    @hasanyrole('perusahaan|admin')
                         <x-nav-link :href="route('partner.talents')" :active="request()->routeIs('partner.*')">
                          Portal Mitra
                         </x-nav-link>
                    @endhasanyrole
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('academic.edit')">
                            Profil Akademik & Minat
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('profile.edit')">
                            Pengaturan Akun
                        </x-dropdown-link>

                        <!-- Authentication -->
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
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Makara Nexus
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('opportunities.index')" :active="request()->routeIs('opportunities.*')">
                Katalog Peluang
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('applications.index')" :active="request()->routeIs('applications.*')">
                Lamaran Saya
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('portfolio.index')" :active="request()->routeIs('portfolio.*')">
                Portofolio
            </x-responsive-nav-link>

            @role('admin')
                <x-responsive-nav-link :href="route('admin.portfolio.index')" :active="request()->routeIs('admin.portfolio.*')">
                    Verifikasi Admin
                </x-responsive-nav-link>
            @endrole
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('academic.edit')">
                    Profil Akademik & Minat
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('profile.edit')">
                    Pengaturan Akun
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>