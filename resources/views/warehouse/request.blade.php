@extends('layouts.app')

@section('title', 'Create Purchase Request')

@section('content')

{{-- PAGE HEADER --}}
<div class="flex justify-between items-center mb-6 mt-2">
    <h1 class="text-2xl font-bold text-gray-800">Create Purchase Request</h1>
</div>

<div class="w-full">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2">

            <div class="bg-white shadow-lg rounded-2xl p-6">

                <form action="{{ route('purchase-requests.store') }}" method="POST">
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
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <hr class="my-5">

                    {{-- ITEMS HEADER --}}
                    <label class="block font-semibold text-gray-700 mb-2">Items</label>

                    <div id="items-wrapper">

                        {{-- DEFAULT FIRST ROW --}}
                        <div class="grid grid-cols-12 gap-3 mb-3 item-row">

                            {{-- Product --}}
                            <div class="col-span-7">
                                <select name="items[0][product_id]"
                                    class="w-full border-gray-300 rounded-xl shadow-sm"
                                    required>
                                    <option value="" disabled selected>Pilih Produk</option>
                                    @foreach ($products as $product)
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
                        <select name="items[${index}][product_id]"
                            class="w-full border-gray-300 rounded-xl shadow-sm" required>
                            <option value="" disabled selected>Pilih Produk</option>
                            @foreach ($products as $product)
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
