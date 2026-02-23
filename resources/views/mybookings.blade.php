@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<h2 class="text-3xl font-bold text-emerald-900 mb-6">My Bookings</h2>

<!-- Today's Reservations -->
<div class="mb-8 bg-emerald-50 p-4 rounded-xl border border-emerald-200">
    <h3 class="font-bold text-emerald-800 mb-2 italic underline text-sm">Today's Existing Reservations</h3>
    <ul class="text-sm text-emerald-700 space-y-1">
        <li>• IT Lab 1: Reserved 8:00 AM - 10:00 AM (Sir. Amor Vincent Canono)</li>
        <li>• Covered Court: Reserved 1:00 PM - 3:00 PM (PE Dept)</li>
    </ul>
</div>

<!-- Booking Form -->
<form class="bg-white p-6 rounded-2xl shadow-md border border-emerald-100">
    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-bold text-gray-700">Select Facility</label>
            <select class="w-full border-emerald-200 rounded-lg p-2 focus:ring-emerald-500">
                <option>IT Laboratory 1</option>
                <option>Multi-purpose Hall</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700">Date</label>
            <input type="date" class="w-full border-emerald-200 rounded-lg p-2">
        </div>
    </div>
    <button class="w-full bg-emerald-600 text-white font-bold py-3 rounded-xl hover:bg-emerald-700">Confirm Reservation</button>
</form>
@endsection
