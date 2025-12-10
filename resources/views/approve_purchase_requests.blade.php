@extends('layouts.app')

@section('title', 'Approve Purchase Requests')

@section('content')
<div class="w-full">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        Approve Purchase Request
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @forelse ($purchase_requests as $pr)
            <div class="bg-white shadow-md rounded-xl p-5 border border-gray-100 hover:shadow-lg transition">

                {{-- HEADER --}}
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="text-sm text-gray-500">Request Number</p>
                        <p class="font-semibold text-gray-800">{{ $pr->request_number }}</p>
                    </div>

                    {{-- STATUS BADGE --}}
                    <span class="px-3 py-1 text-xs rounded-full
                        @if($pr->status=='pending') bg-yellow-100 text-yellow-800
                        @elseif($pr->status=='approved') bg-green-100 text-green-800
                        @elseif($pr->status=='rejected') bg-red-100 text-red-800
                        @else bg-gray-200 text-gray-600 @endif">
                        {{ strtoupper($pr->status) }}
                    </span>
                </div>

                {{-- INFO --}}
                <div class="text-sm space-y-1 mb-3">
                    <p><span class="font-semibold">Department:</span> {{ $pr->department->name }}</p>
                    <p><span class="font-semibold">Requested By:</span> {{ $pr->user->name }} - {{ $pr->user->jobTitle->name }} {{ $pr->user->department->name }} </p>
                    <p><span class="font-semibold">Created:</span> {{ $pr->created_at->diffForHumans() }}</p>
                </div>

                {{-- ITEMS --}}
                <div class="mt-3">
                    <p class="font-semibold text-gray-700 mb-1">Items:</p>
                    <ul class="list-disc pl-5 text-sm text-gray-700 space-y-1">
                        @foreach ($pr->items as $item)
                            <li>{{ $item->item->name }} ({{ $item->quantity }})</li>
                        @endforeach
                    </ul>
                </div>

                {{-- NOTES --}}
                <div class="mt-3">
                    <p class="font-semibold text-gray-700 mb-1">Notes:</p>
                    <div class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg min-h-14">
                        {{ $pr->notes ?? '-' }}
                    </div>
                </div>

                {{-- ACTION BUTTONS --}}
                <div class="mt-4 flex gap-3">
                    @if ($pr->status == 'pending')
                        <form action="{{ route('purchaseRequest.approve', $pr['id']) }}" method="POST">
                        @csrf
                        @method('PATCH')

                            <input type="hidden" name="action" value="approved">

                            <button 
                                class="confirm-btn px-4 py-1.5 bg-green-500 text-white rounded-md"
                                data-title="Setujui PR ini?"
                                data-text="PR akan berubah menjadi APPROVED."
                                data-color="#16a34a"
                                data-icon="question"
                                data-confirm-text="Ya, Setujui!"
                            >
                                Approve
                            </button>

                        </form>

                        <form action="{{ route('purchaseRequest.reject', $pr['id']) }}" method="POST">
                        @csrf
                        @method('PATCH')

                            <input type="hidden" name="action" value="rejected">

                            <button 
                                class="confirm-btn px-4 py-1.5 bg-red-500 text-white rounded-md"
                                data-title="Tolak PR ini?"
                                data-text="PR akan menjadi REJECTED."
                                data-color="#dc2626"
                                data-icon="warning"
                                data-confirm-text="Ya, Tolak!"
                            >
                                Reject
                            </button>
                        </form>

                    @endif
                </div>

            </div>
        @empty
            {{-- CARD KOSONG --}}
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-10 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 13h6m-6 4h6m2 4H7a2 2 0 01-2-2V5a2 2 0 012-2h5l2 2h5a2 2 0 012 2v14a2 2 0 01-2 2z" />
                        </svg>
                    </div>

                    <p class="text-lg font-semibold text-gray-700">Tidak ada Purchase Request</p>
                    <p class="text-sm text-gray-500">Semua pengajuan telah diproses atau belum ada data masuk.</p>
                </div>
            </div>
        @endforelse


    </div>
</div>
@endsection
