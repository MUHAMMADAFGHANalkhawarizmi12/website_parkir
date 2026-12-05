<!-- HEADER / NAVBAR START -->
<header class="bg-gray-dark sticky top-0 z-50">
    <div class="container mx-auto relative flex justify-between items-center py-4 px-4">

        <!-- LOGO -->
        <a href="{{ url('/') }}" class="flex items-center space-x-3">
            <img src="{{ asset('temlanding/assets/images/pppp.png') }}" alt="Logo" class="h-10 w-10 object-contain">

            <div class="flex items-center">
                <span class="text-base sm:text-lg font-extrabold tracking-wide text-white">
                    MANDIRI
                </span>
                <span class="text-base sm:text-lg font-extrabold tracking-wide text-blue-500">
                    PARKING
                </span>
            </div>
        </a>

        <!-- HAMBURGER MOBILE -->
        <button id="hamburger" type="button" aria-label="Buka menu" aria-expanded="false"
            class="flex items-center justify-center text-white cursor-pointer lg:hidden">

            <svg id="menu-icon" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
            </svg>

            <svg id="close-icon" class="hidden w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <!-- MENU NAVBAR -->
        <nav id="mobile-menu"
            class="hidden absolute top-full left-0 w-full
    bg-gray-dark shadow-xl px-6 py-5
    lg:static lg:flex lg:w-auto lg:bg-transparent
    lg:shadow-none lg:p-0">

            <ul class="flex flex-col lg:flex-row
        items-start lg:items-center gap-5 text-white">

                <li>
                    <a href="{{ url('/') }}" class="hover:text-blue-400 font-semibold">
                        Home
                    </a>
                </li>

                <li>
                    <a href="{{ route('landing.areas') }}" class="hover:text-blue-400 font-semibold">
                        Area Parkir
                    </a>
                </li>

                <li>
                    <a href="{{ route('landing.tariffs') }}" class="hover:text-blue-400 font-semibold">
                        Tarif
                    </a>
                </li>

                <li>
                    <a href="{{ route('landing.cek_tiket') }}" class="hover:text-blue-400 font-semibold">
                        Cek Tiket
                    </a>
                </li>

                <li>
                    <a href="{{ url('/#contact-us') }}" class="hover:text-blue-400 font-semibold">
                        Kontak
                    </a>
                </li>

                <!-- LOGIN / DASHBOARD KHUSUS MOBILE -->
                <li class="w-full border-t border-gray-600 pt-4 lg:hidden">

                    @auth

                        @if (Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                                class="block bg-blue-600 text-white text-center rounded-full px-5 py-3 font-semibold">
                                Dashboard Admin
                            </a>
                        @elseif(Auth::user()->role == 'owner')
                            <a href="{{ route('owner.dashboard') }}"
                                class="block bg-emerald-600 text-white text-center rounded-full px-5 py-3 font-semibold">
                                Dashboard Owner
                            </a>
                        @else
                            <a href="{{ route('petugas.dashboard') }}"
                                class="block bg-amber-600 text-white text-center rounded-full px-5 py-3 font-semibold">
                                Dashboard Petugas
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                            class="block bg-red-500 hover:bg-red-600 text-white text-center rounded-full px-5 py-3 font-semibold">
                            Login
                        </a>

                    @endauth

                </li>

            </ul>
        </nav>


        <!-- TOMBOL LOGIN / DASHBOARD -->
        <div class="hidden sm:flex items-center">

            @auth

                @if (Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="inline-flex items-center px-5 py-2.5
                        bg-gradient-to-r from-blue-600 to-indigo-600
                        text-white font-medium text-sm rounded-full
                        shadow-md hover:from-blue-700 hover:to-indigo-700
                        transition duration-300">
                        Dashboard Admin
                    </a>
                @elseif(Auth::user()->role == 'owner')
                    <a href="{{ route('owner.dashboard') }}"
                        class="inline-flex items-center px-5 py-2.5
                        bg-gradient-to-r from-emerald-600 to-teal-600
                        text-white font-medium text-sm rounded-full
                        shadow-md hover:from-emerald-700 hover:to-teal-700
                        transition duration-300">
                        Dashboard Owner
                    </a>
                @else
                    <a href="{{ route('petugas.dashboard') }}"
                        class="inline-flex items-center px-5 py-2.5
                        bg-gradient-to-r from-amber-600 to-orange-600
                        text-white font-medium text-sm rounded-full
                        shadow-md hover:from-amber-700 hover:to-orange-700
                        transition duration-300">
                        Dashboard Petugas
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                    class="inline-flex items-center px-6 py-2.5
                    bg-red-500 text-white font-medium text-sm
                    rounded-full shadow-md hover:bg-red-600
                    transition duration-300">
                    Login
                </a>

            @endauth

        </div>

    </div>
</header>
<!-- HEADER / NAVBAR END -->


<!-- JAVASCRIPT HAMBURGER -->
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        const closeIcon = document.getElementById('close-icon');

        if (!hamburger || !mobileMenu) return;

        hamburger.addEventListener('click', function() {

            const isOpen = !mobileMenu.classList.contains('hidden');

            mobileMenu.classList.toggle('hidden');

            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');

            hamburger.setAttribute('aria-expanded', !isOpen);

            hamburger.setAttribute(
                'aria-label',
                isOpen ? 'Buka menu' : 'Tutup menu'
            );

        });

        // Tutup menu setelah link diklik
        mobileMenu.querySelectorAll('a').forEach(function(link) {

            link.addEventListener('click', function() {

                mobileMenu.classList.add('hidden');
                menuIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');

                hamburger.setAttribute('aria-expanded', 'false');

            });

        });

    });
</script>
