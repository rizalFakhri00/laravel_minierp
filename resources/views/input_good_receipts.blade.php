@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="w-full px-4">
    <h1 class="text-2xl font-semibold text-slate-800 mb-6">Create Good Receipt</h1>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_2fr] gap-6">

        <!-- LEFT SIDE -->
        <div class="space-y-4">

            <!-- Search -->
            <div class="p-4 bg-white border border-slate-200 rounded-xl shadow-sm">
                <label class="text-sm text-slate-700 font-medium mb-2 block">Search PO</label>
                <input id="po-search" type="search"
                    placeholder="Cari nomor PO / supplier..."
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-[15px]
                           focus:ring-2 focus:ring-slate-200 focus:border-slate-400" />

                <p class="text-xs text-slate-500 mt-2">
                    Pilih PO untuk mulai menerima barang.
                </p>
            </div>

            <!-- PO List -->
            <div class="p-4 bg-white border border-slate-200 rounded-xl shadow-sm max-h-[650px] overflow-y-auto">
                <div id="po-list" class="space-y-3">
                    @foreach($purchase_orders as $po)
                        <label
                            class="block p-4 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer transition">

                            <div class="flex gap-3">
                                <input type="radio"
                                       name="selected_po" 
                                       value="{{ $po->id }}"
                                       data-po='@json($po)'
                                       class="w-4 h-4 accent-slate-800 mt-1">

                                <div class="flex-1 space-y-1">

                                    <div class="flex justify-between">
                                        <div>
                                            <p class="text-[15px] font-semibold text-slate-800">{{ $po->order_number }}</p>
                                            <p class="text-sm text-slate-500">{{ $po->supplier->name }}</p>
                                        </div>

                                        <div class="text-right">
                                            <span class="text-xs text-slate-400">{{ $po->created_at }}</span>

                                            @php
                                                $badgeClass = $po->status === 'Approved'
                                                    ? 'bg-green-50 text-green-700 border-green-200'
                                                    : ($po->status === 'Partial'
                                                        ? 'bg-yellow-50 text-yellow-700 border-yellow-200'
                                                        : 'bg-slate-50 text-slate-700 border-slate-200');
                                            @endphp

                                            <span class="inline-block mt-1 px-2 py-1 rounded-full text-xs border {{ $badgeClass }}">
                                                {{ $po->status }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="pt-2 border-t border-slate-100 text-[13px] text-slate-600 space-y-1">
                                        @foreach($po->items as $it)
                                            <div class="flex justify-between">
                                                <span>{{ $it->PRitem->item->name }}</span>
                                                <span class="text-slate-500">{{ $it->PRitem->quantity }} pcs</span>
                                            </div>
                                        @endforeach
                                    </div>

                                </div>
                            </div>

                        </label>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- RIGHT FORM -->
        <div class="p-5 bg-white border border-slate-200 rounded-xl shadow-sm flex flex-col">

            <form id="gr-form" method="POST" action="{{ route('insertGoodReceipt') }}">
                @csrf

                <!-- Header -->
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <a id="po-detail-link" href="#">
                            <h2 class="text-lg font-semibold text-slate-900" id="po-title">Select a PO</h2>
                        </a>
                        <p class="text-sm text-slate-500" id="po-supplier">Supplier info will appear here</p>
                    </div>

                    <div class="space-y-3 text-right">
                        <div>
                            <label class="text-xs text-slate-500">Received By</label>
                            <input type="text" readonly
                                   value="{{ auth()->user()->name }}"
                                   class="w-40 mt-1 px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-[14px]">
                        </div>
                        <div>
                            <label class="text-xs text-slate-500">Received At</label>
                            <input type="date" 
                                readonly
                                value="{{ now()->format('Y-m-d') }}"
                                class="w-40 mt-1 px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-[14px]">
                        </div>
                    </div>
                </div>
                <input type="hidden" id="purchase_order_id" name="purchase_order_id">
                <input type="hidden" name="good_items" id="good-items-hidden">
                <input type="hidden" name="damaged_items" id="damaged-items-hidden">


                <div class="overflow-y-auto flex-1 pr-1">

                    <!-- Good Items -->
                    <div class="mb-6">
                        <h3 class="text-[15px] font-semibold text-slate-800 mb-3">Good Items</h3>

                        <div id="good-empty" class="text-sm text-slate-500">
                            Pilih PO di kiri untuk menampilkan daftar item.
                        </div>

                        <div id="good-table-container" class="hidden">
                            <div class="rounded-lg border border-slate-200 overflow-hidden">
                                <table class="w-full text-[14px]">
                                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-700">
                                        <tr>
                                            <th class="px-3 py-2 text-left">Item</th>
                                            <th class="px-3 py-2 text-center">Ordered</th>
                                        </tr>
                                    </thead>
                                    <tbody id="good-items-tbody" class="divide-y divide-slate-200 bg-white"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Bad Items -->
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="text-[15px] font-semibold text-slate-800">Damaged / Bad Items</h3>

                            <button type="button" id="add-bad-btn"
                                class="px-3 py-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg text-sm">
                                + Add damaged item
                            </button>
                        </div>

                        <div id="bad-list" class="space-y-3"></div>
                    </div>

                    <!-- Notes -->
                    <div class="mb-6">
                        <label class="text-[15px] text-slate-700 mb-1 block">Notes</label>
                        <textarea rows="3"
                                  class="w-full px-3 py-2 rounded-lg border border-slate-300 text-[14px]"></textarea>
                    </div>

                </div>

                <!-- Footer -->
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button"
                        class="px-4 py-2 border border-slate-300 rounded-lg text-sm">
                        Reset
                    </button>

                    <button type="submit" id="btn-save"
                        class="px-4 py-2 bg-slate-900 text-white rounded-lg text-sm">
                        Save Good Receipt
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- JS: Vanilla to handle selection, rendering, add/remove damaged rows, validation -->
<script>
    (function(){
        // Utils
        const $ = sel => document.querySelector(sel);
        const $$ = sel => Array.from(document.querySelectorAll(sel));

        // Elements
        const poList = document.getElementById('po-list');
        const poSearch = document.getElementById('po-search');
        const poRadios = () => $$('input[name="selected_po"]');
        const poTitle = $('#po-title');
        const poSupplier = $('#po-supplier');
        const purchaseOrderId = $('#purchase_order_id');
        const goodTableContainer = $('#good-table-container');
        const goodItemsTbody = $('#good-items-tbody');
        const goodEmpty = $('#good-empty');
        const addBadBtn = $('#add-bad-btn');
        const badList = $('#bad-list');
        const grForm = $('#gr-form');
        const receivedBy = $('#received-by');
        const receivedAt = $('#received-at');

        // keep current PO data
        let currentPO = null;
        let poMap = {}; // map id -> po data
        // initialize map from radio data attributes
        poRadios().forEach(r => {
            try {
                const po = JSON.parse(r.dataset.po);
                poMap[po.id] = po;
            } catch(e){}
        });

        // Search filter
        poSearch.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            $$('#po-list > label').forEach(label => {
                const text = label.innerText.toLowerCase();
                label.style.display = text.includes(q) ? '' : 'none';
            });
        });

        // select PO handler
        poList.addEventListener('change', (e) => {
            const radio = e.target.closest('input[type="radio"]') ? e.target : null;
            if(!radio) return;
            const po = JSON.parse(radio.dataset.po);
            loadPO(po);
        });

        // load PO data into right panel
        function loadPO(po){
            currentPO = po;
            purchaseOrderId.value = po.id;
            poTitle.textContent = po.order_number;
            
            const link = document.getElementById('po-detail-link');
            link.href = `/detail-po/${po.order_number}`;
            
            poSupplier.textContent = po.supplier.name + ' • ' + po.created_at;
            // render good items table rows
            renderGoodItems(po.items);
            // clear damaged list
            badList.innerHTML = '';
            // show containers
            goodEmpty.style.display = 'none';
            goodTableContainer.classList.remove('hidden');
        }

        function renderGoodItems(items){
            goodItemsTbody.innerHTML = '';

            items.forEach(it => {
                const name = it.pr_item?.item?.name || '(no name)';
                const ordered = it.quantity;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="px-4 py-2">${escapeHtml(name)}</td>
                    <td class="px-4 py-2 text-center">
                        <input 
                            type="number" 
                            min="0" 
                            max="${ordered}"
                            value="${ordered}"
                            data-item-id="${it.id}"
                            data-ordered="${ordered}"
                            name="good_items[${it.id}][quantity]"
                            class="good-qty input-number w-20 mx-auto px-2 py-1 rounded-md border border-slate-200 text-center"
                        />
                        <input type="hidden" name="good_items[${it.id}][purchase_order_item_id]" value="${it.id}">
                    </td>
                `;
                goodItemsTbody.appendChild(tr);

            });

            attachGoodListeners(); // << WAJIB, biar dinamis update damaged row
        }

        function attachGoodListeners(){
            document.querySelectorAll('.good-qty').forEach(input => {
                input.addEventListener('input', () => {
                    updateDamagedRows(input.dataset.itemId);
                });
            });
        }


        function getRemainingQty(itemId) {
            const goodInput = document.querySelector(`.good-qty[data-item-id="${itemId}"]`);
            if (!goodInput) return 0;

            const ordered = parseInt(goodInput.dataset.ordered);
            const goodQty = parseInt(goodInput.value || 0);

            return Math.max(0, ordered - goodQty);
        }

        function updateDamagedRows(itemId){
            const remaining = getRemainingQty(itemId);

            document.querySelectorAll('.bad-item-select').forEach(select => {
                if (select.value == itemId) {

                    const row   = select.closest('.p-4');
                    const qty   = row.querySelector('.bad-qty');
                    const label = row.querySelector('.bad-item-label');

                    // SET READONLY
                    qty.readOnly = true;

                    // UPDATE MAX
                    qty.max = remaining;

                    // UPDATE VALUE (override jadi follow remaining)
                    qty.value = remaining;

                    // LABEL
                    label.textContent =
                        remaining === 0
                            ? "No remaining qty"
                            : `Max damaged allowed: ${remaining}`;
                }
            });
        }



        // Add damaged row
        addBadBtn.addEventListener('click', () => {
            
            if(!currentPO) { alert('Pilih PO dulu di kiri.'); return; }

            const row = document.createElement('div');
            row.className = 'p-4 bg-white/80 rounded-lg border border-red-100 flex items-center gap-3';

            const options = currentPO.items.map(it => 
                `<option value="${it.id}" 
                    data-name="${escapeHtml(it.pr_item?.item?.name || '(no name)')}"
                    data-ordered="${it.quantity}" 
                    data-received="0">
                    ${escapeHtml(it.pr_item?.item?.name || '(no name)')}
                </option>`
            ).join('');

            row.innerHTML = `
                <select class="bad-item-select rounded-md border border-slate-200 px-10 py-2 text-sm" name="damaged_items[index][purchase_order_item_id]">
                    <option value="">-- choose item --</option>
                    ${options}
                </select>

                <input type="number" min="0" value="0" 
                    class="bad-qty rounded-md border border-slate-200 px-3 py-2 w-28 text-sm" name="damaged_items[index][quantity]" />

                <div class="flex-1 text-sm text-slate-700 bad-item-label"></div>

                <button type="button" 
                    class="remove-bad inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 border border-red-200 rounded-lg text-sm">
                    Remove
                </button>
            `;

            badList.appendChild(row);

            const select = row.querySelector('.bad-item-select');
            const qty    = row.querySelector('.bad-qty');
            const label  = row.querySelector('.bad-item-label');

            // Select item → update max dinamis
            select.addEventListener('change', () => {
                const itemId = select.value;
                updateDamagedRows(itemId);
            });
            

            // Remove row
            row.querySelector('.remove-bad').addEventListener('click', () => row.remove());
        });

        // small helpers
        function throwAlert(msg){
            alert(msg);
        }

        function escapeHtml(unsafe) {
            return unsafe
                .replaceAll('&','&amp;')
                .replaceAll('<','&lt;')
                .replaceAll('>','&gt;')
                .replaceAll('"','&quot;')
                .replaceAll("'",'&#039;');
        }

        // ======================
        // HANDLE FORM SUBMIT
        // ======================
        grForm.addEventListener('submit', e => {
            e.preventDefault(); // cegah submit dulu

            const goodItems = [];
            const damagedItems = [];

            // --- KUMPULKAN GOOD ITEMS ---
            document.querySelectorAll('.good-qty').forEach(g => {
                const qty = parseInt(g.value || 0);
                if (qty > 0) {
                    goodItems.push({
                        purchase_order_item_id: g.dataset.itemId,
                        quantity: qty,
                        condition: 'good'
                    });
                }
            });

            // --- KUMPULKAN DAMAGED ITEMS ---
            document.querySelectorAll('.bad-item-select').forEach(sel => {
                const qtyInput = sel.closest('.p-4').querySelector('.bad-qty');
                const qty = parseInt(qtyInput.value || 0);

                if (sel.value && qty > 0) {
                    damagedItems.push({
                        purchase_order_item_id: sel.value,
                        quantity: qty,
                        condition: 'damaged'
                    });
                }
            });

            // MASUKKAN KE HIDDEN FIELDS
            document.getElementById('good-items-hidden').value = JSON.stringify(goodItems);
            document.getElementById('damaged-items-hidden').value = JSON.stringify(damagedItems);

            // SUBMIT BENARAN
            grForm.submit();
        });



    })();
</script>

@endsection


