@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<h1 class="text-3xl font-bold text-emerald-900 mb-6">Reports</h1>

<!-- Report Filters -->
<form class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <input type="date" class="border rounded p-2" />
    <input type="date" class="border rounded p-2" />
    <select class="border rounded p-2">
        <option selected disabled>Select Facility</option>
        <option>Computer Lab 1</option>
        <option>Room 301</option>
        <option>Projector A</option>
    </select>
    <select class="border rounded p-2">
        <option>All Status</option>
        <option>Approved</option>
        <option>Pending</option>
        <option>Rejected</option>
    </select>
    <div class="md:col-span-4 flex gap-3 mt-2">
        <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Generate Report</button>
        <button class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Export PDF</button>
        <button class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">Export Excel</button>
    </div>
</form>

<!-- Reports Table -->
<table class="w-full border-collapse bg-white rounded-xl shadow overflow-hidden">
    <thead>
        <tr class="bg-gray-200 text-left">
            <th class="p-3">Facility</th>
            <th class="p-3">Date</th>
            <th class="p-3">Time</th>
            <th class="p-3">Purpose</th>
            <th class="p-3">Requested By</th>
            <th class="p-3">Status</th>
        </tr>
    </thead>
    <tbody>
        <tr class="border-b">
            <td class="p-3">Computer Lab 1</td>
            <td class="p-3">2026-02-01</td>
            <td class="p-3">08:00 - 10:00</td>
            <td class="p-3">IT Class</td>
            <td class="p-3">BSIT 3A</td>
            <td class="p-3 text-green-600 font-medium">Approved</td>
        </tr>
        <tr class="border-b">
            <td class="p-3">Room 301</td>
            <td class="p-3">2026-02-03</td>
            <td class="p-3">13:00 - 15:00</td>
            <td class="p-3">Faculty Meeting</td>
            <td class="p-3">College Admin</td>
            <td class="p-3 text-red-600 font-medium">Rejected</td>
        </tr>
    </tbody>
</table>
@endsection
