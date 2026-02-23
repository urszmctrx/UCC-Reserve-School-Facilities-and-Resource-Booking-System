@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-emerald-900">Admin Dashboard</h1>
</div>

<section class="mb-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-emerald-100 p-6 rounded-xl shadow-sm text-center border-b-4 border-emerald-400">
            <p class="text-emerald-800 font-semibold">Total Reservations</p>
            <span class="text-4xl font-black text-emerald-900">128</span>
        </div>
        <div class="bg-emerald-100 p-6 rounded-xl shadow-sm text-center border-b-4 border-emerald-400">
            <p class="text-emerald-800 font-semibold">Facilities</p>
            <span class="text-4xl font-black text-emerald-900">15</span>
        </div>
        <div class="bg-emerald-100 p-6 rounded-xl shadow-sm text-center border-b-4 border-emerald-400">
            <p class="text-emerald-800 font-semibold">Users</p>
            <span class="text-4xl font-black text-emerald-900">54</span>
        </div>
        <div class="bg-emerald-100 p-6 rounded-xl shadow-sm text-center border-b-4 border-emerald-400 text-red-600">
            <p class="text-emerald-800 font-semibold">Pending</p>
            <span class="text-4xl font-black">7</span>
        </div>
    </div>
</section>

<div class="bg-emerald-50 p-6 rounded-xl border border-emerald-200 shadow-sm">
    <h2 class="text-xl font-bold text-emerald-900 mb-2">Welcome back!</h2>
    <p class="text-emerald-700">Select a category from the sidebar to manage UCC resources.</p>
</div>
@endsection
