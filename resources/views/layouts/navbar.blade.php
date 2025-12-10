<nav 
    class="w-full bg-[#1e1e2f]/95 backdrop-blur-sm border-b border-[#2c2c3c] px-6 py-3 flex items-center justify-between shadow">

    {{-- LEFT: BRAND --}}
    <div class="flex items-center gap-2 text-white font-bold text-lg">
        <i class="bi bi-boxes text-xl"></i>
        MyApp
    </div>

    {{-- MOBILE TOGGLER --}}
    <button 
        @click="navOpen = !navOpen"
        class="text-gray-300 lg:hidden text-2xl focus:outline-none">
        <i class="bi bi-list"></i>
    </button>

    {{-- RIGHT: NAV ITEMS --}}
    <div 
        x-data="{ open:false }"
        class="hidden lg:flex items-center gap-6">

        {{-- User Dropdown --}}
        <div class="relative" x-data="{ open:false }">

            <button 
                @click="open = !open"
                class="flex items-center gap-2 text-white hover:text-gray-300 transition">

                {{-- AVATAR --}}
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1e1e2f&color=fff"
                    class="w-8 h-8 rounded-full">

                <span class="font-medium">{{ Auth::user()->name }}</span>

                <i class="bi bi-chevron-down text-sm transition" 
                   :class="open ? 'rotate-180' : ''"></i>
            </button>

            {{-- DROPDOWN MENU --}}
            <div 
                x-show="open"
                @click.outside="open = false"
                x-transition
                class="absolute right-0 mt-3 w-40 bg-[#1e1e2f] border border-[#2c2c3c] rounded-xl shadow-lg py-2 z-50">

                <a href="#" 
                   class="flex items-center gap-2 px-4 py-2 text-gray-200 hover:bg-gray-700/40 rounded-lg transition">
                    <i class="bi bi-person"></i> Profile
                </a>

                <hr class="border-[#2c2c3c] my-2">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button 
                        class="w-full flex items-center gap-2 px-4 py-2 text-red-400 hover:bg-red-600/20 rounded-lg transition font-semibold">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>

            </div>

        </div>
    </div>

    {{-- MOBILE MENU DROPDOWN (Full width) --}}
    <div 
        x-data="{ navOpen:false }"
        x-show="navOpen"
        x-collapse
        class="lg:hidden absolute top-full left-0 w-full bg-[#1e1e2f]/95 border-b border-[#2c2c3c] shadow-lg z-40">

        <div class="px-6 py-4 flex flex-col space-y-3">

            {{-- Profile --}}
            <a href="#"
               class="flex items-center gap-3 text-gray-200 hover:bg-gray-700/40 px-3 py-2 rounded-lg transition">
                <i class="bi bi-person"></i> Profile
            </a>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button 
                    class="flex items-center gap-3 text-red-400 hover:bg-red-600/20 px-3 py-2 rounded-lg transition font-semibold">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>

        </div>

    </div>

</nav>
