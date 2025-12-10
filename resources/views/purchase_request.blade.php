@extends('layouts.app')

@section('title', 'Create Purchase Request')

@section('content')

{{-- PAGE HEADER --}}
<div class="w-full">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-1">
            <div class="bg-white shadow-lg rounded-2xl p-6">

                {{-- JUDUL --}}
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-800">Create Purchase Request</h1>
                </div>

                <hr class="my-5">

                {{-- FORM --}}
                <form action="{{ route('purchaseRequest.store', ['depart' => $depart]) }}" method="POST">
                    @csrf

                    {{-- REQUESTED BY --}}
                    <div class="mb-4">
                        <label class="block font-semibold text-gray-700 mb-1">Requested By</label>
                        <input type="text"
                            class="w-full border-gray-300 rounded-xl shadow-sm"
                            value="{{ auth()->user()->name }}" readonly>
                        <input type="hidden" name="requested_by" value="{{ auth()->id() }}">
                    </div>

                    {{-- DEPARTMENT --}}
                    <div class="mb-4">
                        <label class="block font-semibold text-gray-700 mb-1">Department</label>
                        <select name="department_id"
                            class="w-full border-gray-300 rounded-xl shadow-sm"
                            required>
                            <option value="" disabled selected>Pilih Department</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}" {{ $dept->id == auth()->user()->department->id ? "selected" : "" }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- NOTES --}}
                    <div class="mb-4">
                        <label class="block font-semibold text-gray-700 mb-1">Notes</label>
                        <textarea name="notes"
                            class="w-full border-gray-300 rounded-xl shadow-sm max-h-32 overflow-y-auto"
                            rows="3"
                            placeholder="Tambahkan catatan tambahan (opsional)"></textarea>
                    </div>

                    <hr class="my-5">

                    {{-- ITEMS HEADER --}}
                    <label class="block font-semibold text-gray-700 mb-2">Items</label>

                    <div id="items-wrapper">

                        {{-- DEFAULT FIRST ROW --}}
                        <div class="grid grid-cols-12 gap-3 mb-3 item-row">

                            {{-- Product --}}
                            <div class="col-span-7">
                                <select name="items[0][item_id]"
                                    class="w-full border-gray-300 rounded-xl shadow-sm"
                                    required>
                                    <option value="" disabled selected>Pilih Produk</option>
                                    @foreach ($items as $product)
                                        <option value="{{ $product->id }}">
                                            {{ $product->name }} (Stock: {{ $product->stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Qty --}}
                            <div class="col-span-3">
                                <input type="number"
                                    name="items[0][qty]"
                                    class="w-full border-gray-300 rounded-xl shadow-sm"
                                    min="1"
                                    placeholder="Qty"
                                    required>
                            </div>

                            {{-- Add Button --}}
                            <div class="col-span-2">
                                <button type="button"
                                    class="add-row w-full bg-green-500 text-white font-bold rounded-xl py-2 hover:bg-green-600">
                                    +
                                </button>
                            </div>

                        </div>

                    </div>

                    <hr class="my-5">

                    {{-- SUBMIT --}}
                    <button
                        class="bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700 shadow">
                        Submit Request
                    </button>

                </form>

            </div>
        </div>
        
        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-2xl p-6">

                {{-- JUDUL --}}
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-800">Table Purchase Request : {{ auth()->user()->department->name }} Department</h1>
                </div>

                <hr class="my-5">

                {{-- FORM --}}
                <table class="min-w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-sm text-gray-600 uppercase">
                            <th class="px-4 py-3 border-b">Request Number</th>
                            <th class="px-4 py-3 border-b">Depart</th>
                            <th class="px-4 py-3 border-b">Created</th>
                            <th class="px-4 py-3 border-b">Items</th>
                            <th class="px-4 py-3 border-b">Status</th>
                            <th class="px-4 py-3 border-b">Notes</th>
                            <th class="px-4 py-3 border-b">Action</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-800">
                        @forelse ($purchase_requests as $pr)
                            <tr class="border-b hover:bg-gray-50">

                                <!-- Request Number -->
                                <td class="px-4 py-3">{{ $pr->request_number }}</td>

                                <!-- Department -->
                                <td class="px-4 py-3">{{ $pr->department->name }}</td>

                                <!-- Created -->
                                <td class="px-4 py-3 text-sm">
                                    {{ $pr->user->name }} / {{ $pr->created_at->diffForHumans() }}
                                </td>

                                <!-- Items list -->
                                <td class="px-4 py-3">
                                    <ul class="list-disc pl-5 space-y-1 text-sm">
                                        @foreach ($pr->items as $item)
                                            <li>{{ $item->item->name }} ({{ $item->quantity }})</li>
                                        @endforeach
                                    </ul>
                                </td>

                                <!-- Status Badge -->
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded text-xs 
                                        @if($pr->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($pr->status == 'approved') bg-green-100 text-green-800
                                        @elseif($pr->status == 'rejected') bg-red-100 text-red-800
                                        @else bg-gray-200 text-gray-700 @endif
                                    ">
                                        {{ ucfirst($pr->status) }}
                                    </span>
                                </td>

                                <!-- Notes (scrollable) -->
                                <td class="px-4 py-3">
                                    <div class="max-h-20 overflow-y-auto text-sm text-gray-700 p-2 bg-gray-50 rounded">
                                        {{ $pr->notes ?? '-' }}
                                    </div>
                                </td>
                                
                                @if (auth()->user()->id == $pr->requested_by && strtolower($pr->status) == "pending")
                                    <td class="px-4 py-3">
                                        <form action="{{ route('purchaseRequest.destroy', $pr->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                class="confirm-btn w-8 h-8 flex items-center justify-center 
                                                    bg-red-500 text-white rounded-xl hover:bg-red-600"
                                                data-title="Hapus data ini?"
                                                data-text="Aksi ini tidak bisa dikembalikan."
                                                data-color="#e11d48"
                                                data-confirm-text="Ya, Hapus!"
                                                    >
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    </td>
                                @else
                                    <td class="px-4 py-3">
                                        <span class="w-8 h-8 flex items-center justify-center 
                                            bg-gray-300 text-white rounded-xl">
                                            —
                                        </span>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                                    Tidak ada Purchase Request.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>


            </div>
        </div>

    </div>
</div>


@endsection


{{-- JAVASCRIPT --}}
@section('javascript')
<script>
    let index = 1;

    document.addEventListener('click', function(e) {

        // ADD NEW ITEM ROW
        if (e.target.classList.contains('add-row')) {

            const template = `
                <div class="grid grid-cols-12 gap-3 mb-3 item-row">

                    <div class="col-span-7">
                        <select name="items[${index}][item_id]"
                            class="w-full border-gray-300 rounded-xl shadow-sm" required>
                            <option value="" disabled selected>Pilih Produk</option>
                            @foreach ($items as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->name }} (Stock: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-3">
                        <input type="number"
                            name="items[${index}][qty]"
                            class="w-full border-gray-300 rounded-xl shadow-sm"
                            min="1"
                            placeholder="Qty"
                            required>
                    </div>

                    <div class="col-span-2">
                        <button type="button"
                            class="remove-row w-full bg-red-500 text-white font-bold rounded-xl py-2 hover:bg-red-600">
                            −
                        </button>
                    </div>

                </div>
            `;

            document.querySelector('#items-wrapper').insertAdjacentHTML('beforeend', template);
            index++;
        }

        // REMOVE ITEM ROW
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('.item-row').remove();
        }
    });
</script>
@endsection
