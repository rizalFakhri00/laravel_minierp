@extends('layouts.app')

@section('title', 'Purchase Dashboard')

@section('content')

{{-- HEADER DASHBOARD --}}
<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <div>
        <h1 class="fw-bold mb-1">Purchase Dashboard</h1>
    </div>
</div>

{{-- CONTENT --}}
<div class="container-fluid">

    <div class="row mt-3">

        @forelse ($requests as $request)
            <div class="col-12 mb-3">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="fw-bold mb-1">Request #{{ $loop->remaining + 1 }}</h5>
                                <p class="mb-1">
                                    <strong>Requested By:</strong> {{ $request->requester->name }} <br>
                                    <strong>Department:</strong> {{ $request->department->name }} <br>
                                    <strong>Status:</strong> 
                                    <span class="badge {{ $request->status=='approved' ? 'bg-primary' : ($request->status=='rejected' ? 'bg-danger' : 'bg-secondary') }}">
                                        {{ $request->status }}
                                    </span>
                                </p>
                            </div>

                            @if ($request->status == 'pending')
                            <div class="d-flex gap-2">

                                <form action="{{ route('purchase-requests.approve', $request->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-success" type="submit">
                                        <i class="bi bi-bag-check-fill"></i> ACC
                                    </button>
                                </form>

                                <form action="{{ route('purchase-requests.reject', $request->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-danger" type="submit">
                                        <i class="bi bi-bag-x-fill"></i> Reject
                                    </button>
                                </form>

                            </div>
                            @endif

                            {{-- ACTION BUTTON --}}

                        </div>

                        <hr>

                        {{-- ITEMS LIST --}}
                        <h6 class="fw-bold mb-2">Items:</h6>

                        <ul class="list-group">
                            @forelse ($request->items as $item)
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>{{ $item->product->name }}</span>
                                    <span class="fw-bold">Qty: {{ $item->qty }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">No items</li>
                            @endforelse
                        </ul>

                    </div>
                </div>

            </div>
        @empty

            <div class="col-12 text-center mt-5">
                <h5 class="text-muted">Belum ada Purchase Request.</h5>
            </div>

        @endforelse

    </div>

</div>



@endsection
