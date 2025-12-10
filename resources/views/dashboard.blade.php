@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- HEADER --}}
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-500 mt-1">Welcome back, {{ Auth::user()->name }} 👋</p>
    </div>
</div>

{{-- 3 METRIC CARDS --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    {{-- Card 1 --}}
    <div class="rounded-2xl bg-white/70 backdrop-blur-lg shadow-md border border-white/40 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Requests</p>
                <h2 class="text-2xl font-bold text-gray-800 mt-1">120</h2>
            </div>
            <div class="bg-blue-500/10 text-blue-600 p-3 rounded-xl">
                <i class="bi bi-clipboard-check text-xl"></i>
            </div>
        </div>
    </div>

    {{-- Card 2 --}}
    <div class="rounded-2xl bg-white/70 backdrop-blur-lg shadow-md border border-white/40 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pending Approval</p>
                <h2 class="text-2xl font-bold text-gray-800 mt-1">15</h2>
            </div>
            <div class="bg-yellow-500/10 text-yellow-600 p-3 rounded-xl">
                <i class="bi bi-hourglass-split text-xl"></i>
            </div>
        </div>
    </div>

    {{-- Card 3 --}}
    <div class="rounded-2xl bg-white/70 backdrop-blur-lg shadow-md border border-white/40 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Completed</p>
                <h2 class="text-2xl font-bold text-gray-800 mt-1">89</h2>
            </div>
            <div class="bg-green-500/10 text-green-600 p-3 rounded-xl">
                <i class="bi bi-check2-circle text-xl"></i>
            </div>
        </div>
    </div>

</div>

{{-- WELCOME CARD --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <div class="rounded-3xl bg-white/70 backdrop-blur-xl shadow-xl border border-white/40 p-8">
        <h3 class="text-2xl font-semibold text-gray-800">Welcome, {{ Auth::user()->name }} 🎉</h3>
        <p class="text-gray-600 mt-2 leading-relaxed">
            This is your dashboard content area.  
            You can customize this section to show PR tables, metrics, charts, or quick actions.
        </p>
    </div>

</div>

@endsection
