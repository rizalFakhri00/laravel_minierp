@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="w-full">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">


        <!-- LEFT COLUMN (2 GRID WIDE) -->
        <div class="space-y-6">

            <!-- PURCHASE ORDERS -->
            <div class="p-6 rounded-2xl bg-gradient-to-br from-green-50 to-white border border-green-100 shadow-md h-[450px] flex flex-col">

                <!-- HEADER (fixed) -->
                <div class="flex items-center gap-3 mb-4 flex-none">
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                        <svg class="w-7 h-7 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M3 7h18M3 12h18M3 17h18" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-slate-800">Purchase Orders</h2>
                        <p class="text-sm text-slate-500">Daftar PO terkait</p>
                    </div>
                </div>

                <!-- SCROLL AREA -->
                <div class="space-y-4 overflow-y-auto flex-grow pr-2">

                    <!-- PO CARD 1 -->
                    <div class="rounded-xl bg-white border border-green-100 p-5 shadow-sm hover:shadow transition">

                        <!-- INFO -->
                        <div class="grid grid-cols-2 gap-4 mb-5 text-[15px]">

                            <!-- No Order -->
                            <div class="flex flex-col">
                                <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">No Order</span>
                                <span class="font-semibold text-slate-800">{{ $purchase_order->order_number }}</span>
                            </div>

                            <!-- Supplier -->
                            <div class="flex flex-col">
                                <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">Supplier</span>
                                <span class="font-semibold text-slate-800">{{ $purchase_order->supplier->name }}</span>
                            </div>

                            <!-- Status -->
                            <div class="flex flex-col">
                                <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">Status</span>

                                <!-- BADGE -->
                                <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-lg 
                                            bg-green-50 text-green-700 border border-green-200 w-fit">
                                        {{ $purchase_order->status }}
                                </span>
                            </div>

                            <!-- Created By -->
                            <div class="flex flex-col">
                                <span class="text-xs font-medium text-slate-500 uppercase tracking-wide">Created By</span>
                                <span class="font-semibold text-slate-800">{{ $purchase_order->createdBy->name }}</span>
                            </div>

                        </div>

                        <!-- TABLE -->
                        <h4 class="font-semibold text-slate-700 mb-2">Items</h4>

                        <div class="overflow-hidden rounded-xl border border-slate-200">
                            <table class="w-full text-[14px]">
                                <thead class="bg-slate-50 text-slate-600">
                                    <tr>
                                        <th class="py-2 px-3 text-left font-semibold">Item</th>
                                        <th class="py-2 px-3 text-left font-semibold">Qty</th>
                                        <th class="py-2 px-3 text-left font-semibold">Price</th>
                                        <th class="py-2 px-3 text-left font-semibold">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y text-slate-700">
                                    @foreach ($purchase_order->items as $po_item)
                                        <tr>
                                            <td class="py-2 px-3">{{ $po_item->prItem->item->name }}</td>
                                            <td class="py-2 px-3">{{ $po_item->quantity }}</td>
                                            <td class="py-2 px-3">Rp {{ number_format($po_item->price, 0, ',', '.') }}</td>
                                            <td class="py-2 px-3">Rp {{ number_format($po_item->total_price, 0, ',', '.') }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PURCHASE REQUEST -->
            <div class="p-6 rounded-2xl bg-gradient-to-br from-blue-50 to-white border border-blue-100 shadow-md h-[400px] flex flex-col">

                <!-- HEADER (fixed) -->
                <div class="flex items-center gap-3 mb-4 flex-none">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                        <svg class="w-7 h-7 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6m-6 0h6" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-slate-800">Purchase Request</h2>
                        <p class="text-sm text-slate-500">Detail request</p>
                    </div>
                </div>

                <!-- CONTENT SCROLL (flex-grow + height auto) -->
                <div class="overflow-y-auto flex-grow pr-2">

                    <div class="border border-slate-200 rounded-xl p-5 bg-white shadow-sm">

                        <!-- GRID INFO -->
                        <div class="grid grid-cols-2 gap-y-4 text-[15px] text-slate-700">

                            <div>
                                <p class="text-xs text-slate-500 uppercase tracking-wide">No Request</p>
                                <p class="font-semibold text-slate-800">{{ $purchase_request->request_number }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500 uppercase tracking-wide">Department</p>
                                <p class="font-semibold text-slate-800">{{ $purchase_request->department->name }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500 uppercase tracking-wide">Status</p>
                                <p class="font-semibold text-green-600">{{ $purchase_request->status }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500 uppercase tracking-wide">Approved At</p>
                                <p class="font-semibold text-slate-800">{{ $purchase_request->approved_at->format('Y-m-d') }}</p>
                            </div>
                        </div>

                        <!-- NOTES -->
                        <div class="mt-6">
                            <h3 class="text-sm font-semibold text-slate-700">Notes</h3>
                            <p class="text-[15px] text-slate-600 leading-relaxed mt-1">
                                {{ $purchase_request->notes ? $purchase_request->notes : '-' }}
                            </p>
                        </div>

                    </div>


                    <div class="mt-6">
                        <h3 class="font-semibold text-slate-700 mb-2">Items</h3>
                        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                            <table class="w-full text-[15px] border-collapse">
                                <thead>
                                    <tr class="text-slate-500 border-b">
                                        <th class="py-2 text-left w-1/3">Item</th>
                                        <th class="py-2 text-left w-16">Qty</th>
                                        <th class="py-2 text-left">List PO</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y text-slate-700">
                                    @foreach ($purchase_request->items as $pr_item)
                                        <tr>
                                            <!-- ITEM NAME -->
                                            <td class="py-2">
                                                {{ $pr_item->item->name }}
                                            </td>

                                            <!-- QTY -->
                                            <td class="py-2">
                                                {{ $pr_item->quantity }}
                                            </td>

                                            <!-- LIST PO RAPI -->
                                            <td class="py-2">
                                                <ul class="list-disc list-inside space-y-0.5">
                                                    @foreach ($pr_item->poItems as $have_po)
                                                        <li class="text-[14px] text-slate-600">
                                                            <a href="{{ route('detailPurchasingOrder',  $have_po->purchaseOrder->order_number) }}"> {{ $have_po->purchaseOrder->order_number }} ({{ $have_po->quantity }}) </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN (Good Receipt + Invoice) -->
        <div class="space-y-6">

            <!-- GOOD RECEIPTS -->
            <div class="p-6 rounded-2xl bg-white/70 backdrop-blur-xl border border-purple-100/50 shadow-sm h-[450px] flex flex-col">

                <!-- HEADER (tidak ikut overflow) -->
                <div class="flex items-center gap-3 mb-5 flex-none">
                    <div class="w-12 h-12 rounded-xl bg-purple-100/60 backdrop-blur flex items-center justify-center shadow-inner">
                        <svg class="w-7 h-7 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16m-7 5h7"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-slate-800 tracking-wide">Good Receipts</h2>
                        <p class="text-sm text-slate-500">Barang diterima</p>
                    </div>
                </div>

                <!-- SCROLL AREA -->
                <div class="overflow-y-auto pr-1 space-y-5 flex-1">

                    <!-- ITEM CARD -->
                    <div class="p-5 bg-white/80 backdrop-blur rounded-2xl border border-purple-100 shadow-sm">
                        <div class="flex justify-between items-center mb-3">
                            <p class="text-lg font-semibold text-slate-800">{{ $purchase_order->order_number }}</p>
                            <span class="px-3 py-1 text-xs font-medium bg-green-50 text-green-700 rounded-lg border border-green-200">
                                Completed
                            </span>
                        </div>

                        <div class="space-y-1 text-slate-700 mb-4">
                            <p><span class="font-medium">Received At: </span>{{ $good_receipt->received_at }}</p>
                            <p><span class="font-medium">Received By: </span>{{ $good_receipt->receivedBy->name }}</p>
                        </div>

                        <h4 class="font-semibold text-slate-800 mb-2">Items</h4>

                        <!-- TABLE ITEMS -->
                        <div class="overflow-hidden rounded-xl border border-slate-200">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50">
                                    <tr class="text-left text-slate-600">
                                        <th class="px-4 py-2">Item</th>
                                        <th class="px-4 py-2">Qty</th>
                                        <th class="px-4 py-2">Condition</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    @foreach ($good_receipt->items as $gr_item)
                                    <tr>
                                        <td class="px-4 py-2">{{ $gr_item->poItem->prItem->item->name }}</td>
                                        <td class="px-4 py-2">{{ $gr_item->quantity_received }}</td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-md">
                                                {{ $gr_item->condition }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INVOICES -->
            <div class="p-6 rounded-2xl bg-white/70 backdrop-blur-xl border border-orange-100/60 shadow-sm h-[400px] flex flex-col">
                <!-- HEADER (tetap di atas) -->
                <div class="flex items-center gap-3 mb-5 flex-none">
                    <div class="w-12 h-12 rounded-xl bg-orange-100/60 backdrop-blur flex items-center justify-center shadow-inner">
                        <svg class="w-7 h-7 text-orange-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3z"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-slate-800 tracking-wide">Invoices</h2>
                        <p class="text-sm text-slate-500">Pembayaran vendor</p>
                    </div>
                </div>

                <!-- SCROLL AREA -->
                <div class="overflow-y-auto pr-1 space-y-5 flex-1">

                    <!-- INVOICE 1 -->
                    <div class="p-5 bg-white/80 backdrop-blur rounded-2xl border border-orange-100 shadow-sm">

                        <div class="flex justify-between items-center mb-3">
                            <p class="text-lg font-semibold text-slate-800">PO-001</p>
                            <span class="px-3 py-1 text-xs font-medium bg-green-50 text-green-700 rounded-lg border border-green-200">
                                Paid
                            </span>
                        </div>

                        <!-- INFO -->
                        <div class="grid grid-cols-2 gap-y-1 text-slate-700 text-[15px] mb-4">
                            <p><span class="font-medium">Invoice No:</span> INV-77821</p>
                            <p><span class="font-medium">Amount:</span> 41.500.000</p>
                            <p><span class="font-medium">Verified By:</span> Finance</p>
                            <p><span class="font-medium">Paid At:</span> 2025-11-24</p>
                        </div>

                    </div>

                    <!-- INVOICE 2 -->
                    <div class="p-5 bg-white/80 backdrop-blur rounded-2xl border border-orange-100 shadow-sm">

                        <div class="flex justify-between items-center mb-3">
                            <p class="text-lg font-semibold text-slate-800">PO-002</p>

                            <!-- PENDING BADGE -->
                            <span class="px-3 py-1 text-xs font-medium bg-yellow-50 text-yellow-700 rounded-lg border border-yellow-200">
                                Pending
                            </span>
                        </div>

                        <!-- INFO -->
                        <div class="grid grid-cols-2 gap-y-1 text-slate-700 text-[15px] mb-4">
                            <p><span class="font-medium">Invoice No:</span> INV-88911</p>
                            <p><span class="font-medium">Amount:</span> 750.000</p>
                            <p><span class="font-medium">Verified By:</span> Finance</p>
                            <p><span class="font-medium">Paid At:</span> -</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>
@endsection

