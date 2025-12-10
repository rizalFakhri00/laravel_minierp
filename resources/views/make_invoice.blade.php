@extends('layouts.app')

@section('title', 'Create Invoice')

@section('content')
<div class="w-full max-w-7xl mx-auto py-6">
    <h1 class="text-2xl font-semibold text-slate-800 mb-6">Create Invoice</h1>

    <div class="grid grid-cols-4 gap-6 items-start">

        {{-- LEFT SIDE (PO + GR) --}}
        <div class="col-span-2 flex flex-col gap-6">

            {{-- PURCHASE ORDER DETAIL --}}
            <div class="bg-white rounded-2xl shadow p-6 border border-slate-200">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Purchase Order Detail</h2>

                <div class="space-y-3 text-sm text-slate-700">
                    <div class="flex justify-between">
                        <span class="text-slate-500">PO Number</span>
                        <span class="font-medium">{{ $purchase_order->order_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Supplier</span>
                        <span class="font-medium">{{ $purchase_order->supplier->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Total Items</span>
                        <span class="font-medium">{{ $purchase_order->items->sum('quantity') }} Items</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Total Amount</span>
                        <span class="font-medium">Rp {{ number_format($purchase_order->items->sum('total_price'), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- GOOD RECEIPTS --}}
            <div class="bg-white rounded-2xl shadow p-6 border border-slate-200">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Good Receipts</h2>

                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-100 text-slate-600">
                            <tr>
                                <th class="px-3 py-2 text-left">No</th>
                                <th class="px-3 py-2 text-left">Date</th>
                                <th class="px-3 py-2 text-left">Qty</th>
                                <th class="px-3 py-2 text-left">Unit Price</th>
                                <th class="px-3 py-2 text-left">Condition</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($good_receipt->items as $gr_item)
                            <tr class="border-b">
                                <td class="px-3 py-2">{{ $loop->iteration }}</td>
                                <td class="px-3 py-2">{{ $gr_item->created_at->format('Y-m-d') }}</td>
                                <td class="px-3 py-2">{{ $gr_item->quantity_received }}</td>
                                <td class="px-3 py-2">Rp {{ number_format($gr_item->poItem->price, 0, ',', '.') }}</td>

                                <td class="px-3 py-2">
                                    @if ($gr_item->condition == "good")
                                    <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700 border border-green-200">
                                        Good
                                    </span>
                                    @else
                                    <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-700 border border-red-200">
                                        Damaged
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>

        </div>


        {{-- RIGHT SIDE (INVOICE FORM) --}}
        <div class="col-span-2">
            <div class="bg-white rounded-2xl shadow p-6 border border-slate-200 h-full">
                <h2 class="text-lg font-semibold text-slate-800 mb-4">Input Invoice</h2>

                <form action="{{ route('insertInvoice') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Invoice Number --}}
                    <div>
                        <label class="text-sm text-slate-600">Invoice Number</label>
                        <input type="text" 
                            name="invoice_number"
                            class="mt-1 w-full rounded-xl border-slate-300 focus:ring-2 focus:ring-blue-500"
                            value="{{ App\Models\Invoice::generateInvoiceNumber() }}"
                            readonly>
                    </div>

                    {{-- Invoice Date --}}
                    <div>
                        <label class="text-sm text-slate-600">Invoice Date</label>
                        <input type="date" 
                            name="invoice_date"
                            class="mt-1 w-full rounded-xl border-slate-300 focus:ring-2 focus:ring-blue-500"
                            value="{{ now()->format('Y-m-d') }}">
                    </div>

                    {{-- Amount --}}
                    <div>
                        <label class="text-sm text-slate-600">Invoice Amount</label>
                        <input 
                            id="invoice-input"
                            name="amount"
                            type="text"
                            class="mt-1 w-full rounded-xl border-slate-300 focus:ring-2 focus:ring-blue-500"
                            value="{{ $recommendationTotalInvoice }}"
                        >
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="text-sm text-slate-600">Description</label>
                        <textarea rows="4"
                            name="description"
                            class="mt-1 w-full rounded-xl border-slate-300 focus:ring-2 focus:ring-blue-500"
                            placeholder="Write any additional notes..."></textarea>
                    </div>

                    {{-- HARUS ADA purchase_order_id --}}
                    <input type="hidden" name="purchase_order_id" value="{{ $purchase_order->id }}">

                    {{-- Submit --}}
                    <div class="pt-2">
                        <button 
                            class="w-full py-3 rounded-xl bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                            Submit Invoice
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection

@section('javascript')
<script>
    // Format angka → Rp 1.234.567,00
    function formatRupiahFull(number) {
        return 'Rp ' + number.toLocaleString('id-ID');
    }

    // Ambil angka murni dari string "Rp 1.234.000,00"
    function extractNumber(str) {
        return Number(
            str.replace(/[^0-9]/g, '') // hapus semua kecuali angka
        );
    }

    const input = document.getElementById('invoice-input');

    // Saat FOCUS → ubah jadi angka bersih (tanpa Rp, tanpa koma)
    input.addEventListener('focus', () => {
        const num = extractNumber(input.value);
        input.value = num ? num : '';
    });

    // Saat INPUT → tampilkan angka dengan pemisah ribuan (tanpa Rp, tanpa ,00)
    input.addEventListener('input', () => {
        let num = extractNumber(input.value);
        if (!num) {
            input.value = '';
            return;
        }
        input.value = num.toLocaleString('id-ID'); // contoh → 1.200.000
    });

    // Saat BLUR → ubah jadi format Rupiah lengkap
    input.addEventListener('blur', () => {
        let num = extractNumber(input.value);
        if (!num) {
            input.value = '';
            return;
        }
        input.value = formatRupiahFull(num); // contoh → Rp 1.200.000,00
    });

    document.addEventListener('DOMContentLoaded', () => {
        const num = extractNumber(input.value);
        if (num) {
            input.value = formatRupiahFull(num);
        }
        
    });
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('invoice-input');
        const num = Number(input.value.replace(/[^0-9]/g, ''));
        if (num) {
            input.value = 'Rp ' + num.toLocaleString('id-ID');
        }
    });

</script>

@endsection