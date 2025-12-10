@extends('layouts.app')

@section('title', 'Create Purchase Order')

@section('content')
<div x-data="poForm()" class="w-full">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ========================= -->
        <!-- LEFT COLUMN: PR + ITEMS  -->
        <!-- ========================= -->
        <div class="lg:col-span-1 space-y-6">

            <!-- PR LIST -->
            <div class="bg-white shadow rounded-xl p-5 flex flex-col h-[400px]">
                <h2 class="text-lg font-semibold mb-4 shrink-0">
                    Pilih Purchase Request
                </h2>

                <div class="space-y-3 overflow-y-auto pr-2 flex-1">
                    @forelse ($approved_purchase_requests as $pr)
                        <label class="flex items-start gap-3 p-3 border rounded-xl hover:bg-gray-50 cursor-pointer">
                            <input 
                                type="radio" 
                                name="selected_pr"
                                value="{{ $pr->id }}"
                                @click="selectPR({{ $pr->id }})"
                                class="mt-1"
                            >

                            <div>
                                <p class="font-semibold">{{ $pr->request_number }}</p>
                                <p class="text-sm text-gray-600">
                                    Dept: {{ $pr->department->name }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    Approved: {{ $pr->approved_at }}
                                </p>

                                @if ($pr->status == "completed")
                                    <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-lg">Completed</span>
                                @else
                                    <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-700 rounded-lg">Partial</span>
                                @endif
                            </div>
                        </label>
                    @empty
                        <p class="text-gray-500 text-sm">No approved purchase requests available.</p>
                    @endforelse
                </div>
            </div>

            <!-- ITEM LIST -->
            <div class="bg-white shadow rounded-xl p-5 flex flex-col h-[400px]">
                <h2 class="text-lg font-semibold mb-4 shrink-0">
                    Items dari: 
                    <span class="text-blue-600" x-text="selectedPR.number"></span>
                </h2>

                <div class="overflow-y-auto flex-1 pr-2 space-y-2">
                    <template x-if="selectedPR.items.length === 0">
                        <p class="text-gray-500 text-sm">Tidak ada item.</p>
                    </template>

                    <template x-for="item in selectedPR.items">
                        <div class="flex items-center justify-between border p-3 rounded-xl">
                            <div>
                                <p class="font-medium" x-text="item.name"></p>
                                <p class="text-sm text-gray-600">
                                    Qty: <span x-text="item.qty"></span>
                                </p>
                            </div>

                            <template x-if="item.in_po">
                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-lg">
                                    Done
                                </span>
                            </template>

                            <template x-if="!item.in_po">
                                <input 
                                    type="checkbox" 
                                    class="w-4 h-4"
                                    x-model="item.selected"
                                >
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- ========================= -->
        <!-- RIGHT COLUMN              -->
        <!-- ========================= -->
        <div class="lg:col-span-2 space-y-6" x-show="selectedPR.items.length > 0">

            <!-- EXISTING PO LIST -->
            <div class="bg-white shadow rounded-xl p-5">
                <h2 class="text-lg font-semibold mb-4">PO untuk PR ini</h2>

                <template x-if="selectedPR.pos.length === 0">
                    <p class="text-gray-500 text-sm">Belum ada PO.</p>
                </template>

                <div 
                    class="space-y-3 overflow-y-auto max-h-60 min-h-[200px] pr-2"
                    x-show="selectedPR.pos.length > 0"
                >
                    <template x-for="po in selectedPR.pos">
                        <div class="border rounded-xl p-3">
                            <p class="font-semibold" x-text="po.po_number"></p>
                            <p class="text-sm text-gray-600">
                                Tanggal: <span x-text="po.po_date"></span>
                            </p>
                            <p class="text-sm text-gray-600">
                                Status: <span x-text="po.po_status"></span>
                            </p>
                        </div>
                    </template>
                </div>
            </div>

            <!-- CREATE NEW PO (BIGGER HEIGHT) -->
            <div class="bg-white shadow rounded-xl p-5 min-h-[500px] flex flex-col">
                <h2 class="text-lg font-semibold mb-4">Buat Purchase Order</h2>

                <form method="POST" action="{{ route('purchase-orders.store') }}">
                @csrf

                <input type="hidden" name="pr_id" :value="selectedPR.id">

                <!-- FORM ATAS -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">

                    <div class="md:col-span-1">
                        <label class="text-sm text-gray-600">Created By</label>
                        <input 
                            type="text"
                            readonly
                            value="{{ auth()->user()->name }}"
                            class="mt-1 w-full border rounded-lg p-2 bg-gray-100 text-gray-600"
                        >
                    </div>

                    <div class="md:col-span-1">
                        <label class="text-sm text-gray-600">PR Number</label>
                        <input 
                            type="text"
                            readonly
                            :value="selectedPR.number"
                            class="mt-1 w-full border rounded-lg p-2 bg-gray-100 text-gray-600"
                        >
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-sm text-gray-600">Supplier</label>
                        <select class="mt-1 w-full border rounded-lg p-2" name="supplier">
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">
                                    {{ $supplier->name }} ({{ $supplier->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <!-- SCROLL AREA — ONLY ITEMS -->
                <div class="flex-1 overflow-y-auto pr-2">

                    <h3 class="text-sm font-medium mb-3">Items</h3>

                    <template x-if="selectedPR.items.filter(i => i.selected).length === 0">
                        <p class="text-gray-500 text-sm">Belum ada item dipilih.</p>
                    </template>

                    <template x-for="item in selectedPR.items.filter(i => i.selected)" :key="item.id">
                        <div class="border rounded-xl p-4 mb-3">

                            <input type="hidden" :name="'items['+item.id+'][id]'" :value="item.id">
                            <input type="hidden" :name="'items['+item.id+'][price]'" :value="item.price">
                            <input type="hidden" :name="'items['+item.id+'][total]'" :value="item.total">

                            <!-- Item Name -->
                            <p class="font-semibold text-gray-800 mb-3" x-text="item.name"></p>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                                <!-- Quantity -->
                                <div>
                                    <label class="text-sm text-gray-600">Quantity</label>
                                    <input type="number"
                                        min="1"
                                        :max="item.qty"
                                        x-model="item.qty"
                                        @input="updateTotal(item)"
                                        :name="'items['+item.id+'][qty]'"
                                        class="mt-1 w-full border rounded-lg p-2"
                                    >
                                </div>

                                <!-- Price -->
                                <div>
                                    <label class="text-sm text-gray-600">Price</label>
                                    <input type="text"
                                        class="mt-1 w-full border rounded-lg p-2"
                                        x-model="item.priceInput"
                                        @input="handlePriceInput(item)"
                                        @blur="formatPrice(item)"
                                        @focus="unformatPrice(item)"
                                    >
                                </div>

                                <!-- Total -->
                                <div>
                                    <label class="text-sm text-gray-600">Total</label>
                                    <input 
                                        type="text"
                                        x-model="item.totalDisplay"
                                        readonly
                                        class="mt-1 w-full border rounded-lg p-2 bg-gray-100 text-gray-700"
                                    >
                                </div>

                            </div>
                        </div>
                    </template>

                </div>

                <!-- FOOTER BUTTON -->
                <div class="pt-3 border-t mt-4" x-show="selectedPR.items.filter(i => i.selected).length > 0">
                    <button 
                        type="submit"
                        class="confirm-btn w-full md:w-auto px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl"
                        data-title="Buat PO dari PR ini?"
                        data-text="PO akan dibuat berdasarkan item yang dipilih."
                        data-color="#2563eb"
                        data-icon="info"
                        data-confirm-text="Ya, Buat PO!"
                        
                    >
                        Buat PO
                    </button>
                </div>

            </form>

            </div>

        </div>



        </div>

    </div>
</div>

<script>
    function poForm() {
        return {
            selectedPR: {
                id: null,
                number: "",
                items: []
            },

            selectPR(id) {
                // Data dari Blade tersedia via window
                const pr = window.approved_prs.find(p => p.id == id);

                this.selectedPR = {
                    id: pr.id,
                    number: pr.request_number,
                    items: pr.items.map(i => ({
                        id: i.id,
                        name: i.item.name, // ← aman
                        qty: i.quantity,
                        in_po: i.po_items.length > 0,
                    })),
                    pos: pr.purchase_order.map(po => ({
                        po_number: po.order_number,
                        po_date: po.created_at,
                        po_status: po.status,
                    })),
                };
            },
            handlePriceInput(item) {
                item.priceInput = item.priceInput.replace(/[^0-9]/g, '');

                item.price = Number(item.priceInput);

                this.updateTotal(item);
            },

            formatPrice(item) {
                item.priceInput = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                }).format(item.price);
            },

            unformatPrice(item) {
                item.priceInput = item.price?.toString() ?? '';
            },
            updateTotal(item) {
                // Total angka murni
                item.total = (item.qty || 0) * (item.price || 0);

                // Format tampilan ke Rupiah
                item.totalDisplay = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                }).format(item.total);
            }
        };
    }

    // Kirim data Laravel ke JS
    window.approved_prs = @json($approved_purchase_requests);
</script>

@endsection