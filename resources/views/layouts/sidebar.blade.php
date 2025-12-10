<div 
    class="fixed left-0 top-0 h-full w-64 bg-white/80 backdrop-blur-xl border-r border-gray-200 shadow-xl flex flex-col">

    {{-- BRAND --}}
    <div class="px-6 py-5 border-b border-gray-200">
        <h1 class="text-xl font-bold text-gray-800">MyApp</h1>
        <p class="text-sm text-gray-500 -mt-1">Admin Panel</p>
    </div>

    {{-- MENU LIST --}}
    <nav class="flex-1 overflow-y-auto py-4">

        {{-- DASHBOARD --}}
        <a href="{{ route('dashboard') }}"
        x-data="{ active: window.location.pathname.startsWith('/dashboard') }"
        :class="active 
                ? 'bg-gray-200 text-black font-semibold' 
                : 'text-gray-700 hover:bg-gray-100'"
        class="sidebar-link mx-3 flex items-center gap-3 px-4 py-3 rounded-xl transition">

            <i class="bi bi-speedometer2 text-lg"></i>
            <span class="font-medium">Dashboard</span>
        </a>


        {{-- PURCHASE REQUEST PARENT --}}
        <div 
            x-data="{
                open: false,
                depart: window.location.pathname.split('/')[1], // ambil {depart} otomatis
                init() {
                    // jika path dimulai dengan /{depart}/make-pr atau /{depart}/approve-pr ...
                    this.open = window.location.pathname.includes('/make-pr') 
                            || window.location.pathname.includes('/approve-pr');
                }
            }"
            class="mt-2"
        >
            {{-- PARENT BUTTON --}}
            <button 
                @click="open = !open"
                :class="open ? 'bg-gray-200 text-black' : 'text-gray-700 hover:bg-gray-100'"
                class="w-full mx-3 flex items-center justify-between px-4 py-3 rounded-xl transition"
            >
                <div class="flex items-center gap-3">
                    <i class="bi bi-folder text-lg"></i>
                    <span class="font-medium">Purchase Request</span>
                </div>

                <i class="bi bi-chevron-right transition duration-300"
                :class="open ? 'rotate-90' : ''"></i>
            </button>

            {{-- SUBMENU --}}
            @php
                $departUrl = strtolower(str_replace(' ', '-', auth()->user()->department->name));
            @endphp

            <div x-show="open" x-collapse class="mt-1 ml-10 space-y-1">

                {{-- List Purchase Request --}}
                <a 
                    href="{{ route('showMakePurchaseRequest', $departUrl) }}"
                    x-data="{ active: window.location.pathname.includes('/make-pr') }"
                    :class="active 
                        ? 'text-black font-semibold bg-gray-100 rounded-lg'
                        : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg'"
                    class="block px-3 py-2 text-sm transition"
                >
                    List Purchase Request
                </a>


                {{-- Approval (hanya manager, tapi tetap tampil saja) --}}
                <a 
                    href="{{ route('showApprovePurchaseRequest', $departUrl) }}"
                    x-data="{ active: window.location.pathname.includes('/approve-pr') }"
                    :class="active 
                        ? 'text-black font-semibold bg-gray-100 rounded-lg'
                        : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg'"
                    class="block px-3 py-2 text-sm transition"
                >
                    Approve PR
                </a>

            </div>
        </div>
        
        <!-- INPUT PURCHASE ORDER -->
        <div 
            x-data="{
                open: false,
                depart: window.location.pathname.split('/')[1],
                init() {
                    this.open = 
                        window.location.pathname.includes('/make-po') 
                        || window.location.pathname.includes('/approve-po');
                }
            }"
            class="mt-2"
        >
            {{-- PARENT BUTTON --}}
            <button 
                @click="open = !open"
                :class="open ? 'bg-gray-200 text-black' : 'text-gray-700 hover:bg-gray-100'"
                class="w-full mx-3 flex items-center justify-between px-4 py-3 rounded-xl transition"
            >
                <div class="flex items-center gap-3">
                    <i class="bi bi-folder text-lg"></i>
                    <span class="font-medium">Purchase Order</span>
                </div>

                <i class="bi bi-chevron-right transition duration-300"
                    :class="open ? 'rotate-90' : ''"></i>
            </button>

            <div x-show="open" x-collapse class="mt-1 ml-10 space-y-1">

                {{-- List Purchase Order --}}
                <a 
                    href="{{ route('showMakePurchaseOrder', $departUrl) }}"
                    x-data="{ active: window.location.pathname.includes('/make-po') }"
                    :class="active 
                        ? 'text-black font-semibold bg-gray-100 rounded-lg'
                        : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg'"
                    class="block px-3 py-2 text-sm transition"
                >
                    List Purchase Order
                </a>

                {{-- Approval Purchase Order --}}
                <a 
                    href="{{ route('showApprovePurchaseOrder', $departUrl) }}"
                    x-data="{ active: window.location.pathname.includes('/approve-po') }"
                    :class="active 
                        ? 'text-black font-semibold bg-gray-100 rounded-lg'
                        : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg'"
                    class="block px-3 py-2 text-sm transition"
                >
                    Approve PO
                </a>

            </div>
        </div>
        
        <!-- INPUT GOOD RECEIPTS  -->
        <div 
            x-data="{
                open: false,
                depart: window.location.pathname.split('/')[1],
                init() {
                    this.open = 
                        window.location.pathname.includes('/make-good-receipts')
                }
            }"
            class="mt-2"
        >
            {{-- PARENT BUTTON --}}
            <button 
                @click="open = !open"
                :class="open ? 'bg-gray-200 text-black' : 'text-gray-700 hover:bg-gray-100'"
                class="w-full mx-3 flex items-center justify-between px-4 py-3 rounded-xl transition"
            >
                <div class="flex items-center gap-3">
                    <i class="bi bi-folder text-lg"></i>
                    <span class="font-medium">Good Receipts</span>
                </div>

                <i class="bi bi-chevron-right transition duration-300"
                    :class="open ? 'rotate-90' : ''"></i>
            </button>

            <div x-show="open" x-collapse class="mt-1 ml-10 space-y-1">

                {{-- List Purchase Order --}}
                <a 
                    href="{{ route('showMakeGoodReceipts', $departUrl) }}"
                    x-data="{ active: window.location.pathname.includes('/make-good-receipts') }"
                    :class="active 
                        ? 'text-black font-semibold bg-gray-100 rounded-lg'
                        : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg'"
                    class="block px-3 py-2 text-sm transition"
                >
                    Make Good Receipts
                </a>

            </div>
        </div>

    </nav>

</div>
