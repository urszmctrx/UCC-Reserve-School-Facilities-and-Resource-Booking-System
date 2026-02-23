@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Header -->
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-emerald-900">Dashboard</h1>
    <a href="{{ route('login') }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-semibold transition shadow-sm">
        Logout
    </a>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-2xl shadow text-center border-b-4 border-emerald-400">
        <p class="text-gray-500">Total Facilities</p>
        <p class="text-3xl font-bold text-emerald-700 mt-2">20</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow text-center border-b-4 border-emerald-400">
        <p class="text-gray-500">Reservations Today</p>
        <p class="text-3xl font-bold text-emerald-700 mt-2">8</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow text-center border-b-4 border-emerald-400">
        <p class="text-gray-500">Pending Requests</p>
        <p class="text-3xl font-bold text-emerald-700 mt-2">5</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow text-center border-b-4 border-emerald-400">
        <p class="text-gray-500">Approved Bookings</p>
        <p class="text-3xl font-bold text-emerald-700 mt-2">42</p>
    </div>
</div>

<!-- Recent Reservations -->
<div class="grid md:grid-cols-2 gap-8">

    <!-- Recent Reservations Table -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h2 class="text-xl font-bold mb-4">📅 Recent Reservations</h2>
        <ul class="space-y-3 text-gray-700">
            <li class="flex justify-between">
                <span>Computer Lab</span>
                <span class="text-sm text-gray-500">Today</span>
            </li>
            <li class="flex justify-between">
                <span>Lecture Hall A</span>
                <span class="text-sm text-gray-500">Tomorrow</span>
            </li>
            <li class="flex justify-between">
                <span>Auditorium</span>
                <span class="text-sm text-gray-500">Mar 15</span>
            </li>
        </ul>
    </div>

    <!-- Available Facilities -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h2 class="text-xl font-bold mb-4">🏫 Available Facilities</h2>
        <div class="grid grid-cols-2 gap-4">
            <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg text-center">Library</span>
            <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg text-center">Lab</span>
            <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg text-center">Auditorium</span>
            <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-lg text-center">Classroom</span>
        </div>
    </div>

</div>
@endsection
