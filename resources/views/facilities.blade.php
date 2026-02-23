@extends('layouts.app')

@section('title', 'Facilities')

@section('content')
<div class="p-6">

    <h1 class="text-3xl font-bold text-yellowAccent mb-6">School Facilities</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- IT Laboratory 1 -->
        <div class="bg-emeraldDark text-yellow-50 p-5 rounded-2xl shadow-md border border-yellowAccent">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold">IT Laboratory 1</h3>
                <span class="bg-green-600 text-white text-xs px-2 py-1 rounded-full font-bold">Available</span>
            </div>
            <p class="text-yellow-200 text-sm mb-4">Equipped with 40 PCs and high-speed internet.</p>
            <a href="{{ route('bookresource') }}" class="block text-center bg-yellowAccent text-emeraldDark py-2 rounded-lg hover:bg-yellow-400 transition">Book Now</a>
        </div>

        <!-- Audio Visual Room -->
        <div class="bg-emeraldDark text-yellow-50 p-5 rounded-2xl shadow-md border border-yellowAccent">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold">Audio Visual Room</h3>
                <span class="bg-red-600 text-white text-xs px-2 py-1 rounded-full font-bold">Maintenance</span>
            </div>
            <p class="text-yellow-200 text-sm mb-4">Currently undergoing AC repairs.</p>
            <button disabled class="w-full bg-gray-500 text-white py-2 rounded-lg cursor-not-allowed">Unavailable</button>
        </div>

        <!-- Library -->
        <div class="bg-emeraldDark text-yellow-50 p-5 rounded-2xl shadow-md border border-yellowAccent">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold">Library</h3>
                <span class="bg-green-600 text-white text-xs px-2 py-1 rounded-full font-bold">Available</span>
            </div>
            <p class="text-yellow-200 text-sm mb-4">Silent study rooms and over 10,000 books.</p>
            <a href="{{ route('bookresource') }}" class="block text-center bg-yellowAccent text-emeraldDark py-2 rounded-lg hover:bg-yellow-400 transition">Book Now</a>
        </div>

        <!-- Congregation Chapel -->
        <div class="bg-emeraldDark text-yellow-50 p-5 rounded-2xl shadow-md border border-yellowAccent">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold">Congregation Chapel</h3>
                <span class="bg-green-600 text-white text-xs px-2 py-1 rounded-full font-bold">Available</span>
            </div>
            <p class="text-yellow-200 text-sm mb-4">For worship services and community events.</p>
            <a href="{{ route('bookresource') }}" class="block text-center bg-yellowAccent text-emeraldDark py-2 rounded-lg hover:bg-yellow-400 transition">Book Now</a>
        </div>

        <!-- Social Hall -->
        <div class="bg-emeraldDark text-yellow-50 p-5 rounded-2xl shadow-md border border-yellowAccent">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold">Social Hall</h3>
                <span class="bg-green-600 text-white text-xs px-2 py-1 rounded-full font-bold">Available</span>
            </div>
            <p class="text-yellow-200 text-sm mb-4">Perfect for student gatherings and functions.</p>
            <a href="{{ route('bookresource') }}" class="block text-center bg-yellowAccent text-emeraldDark py-2 rounded-lg hover:bg-yellow-400 transition">Book Now</a>
        </div>

        <!-- SHES Simulation Room -->
        <div class="bg-emeraldDark text-yellow-50 p-5 rounded-2xl shadow-md border border-yellowAccent">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold">SHES Simulation Room</h3>
                <span class="bg-yellow-500 text-white text-xs px-2 py-1 rounded-full font-bold">Reserved</span>
            </div>
            <p class="text-yellow-200 text-sm mb-4">Simulation equipment for SHES courses.</p>
            <button disabled class="w-full bg-gray-500 text-white py-2 rounded-lg cursor-not-allowed">Unavailable</button>
        </div>

        <!-- Conference Hall -->
        <div class="bg-emeraldDark text-yellow-50 p-5 rounded-2xl shadow-md border border-yellowAccent">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold">Conference Hall</h3>
                <span class="bg-green-600 text-white text-xs px-2 py-1 rounded-full font-bold">Available</span>
            </div>
            <p class="text-yellow-200 text-sm mb-4">For meetings and seminars with full AV support.</p>
            <a href="{{ route('bookresource') }}" class="block text-center bg-yellowAccent text-emeraldDark py-2 rounded-lg hover:bg-yellow-400 transition">Book Now</a>
        </div>

        <!-- Oikumene Chapel -->
        <div class="bg-emeraldDark text-yellow-50 p-5 rounded-2xl shadow-md border border-yellowAccent">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xl font-bold">Oikumene Chapel</h3>
                <span class="bg-green-600 text-white text-xs px-2 py-1 rounded-full font-bold">Available</span>
            </div>
            <p class="text-yellow-200 text-sm mb-4">Used for interfaith services and programs.</p>
            <a href="{{ route('bookresource') }}" class="block text-center bg-yellowAccent text-emeraldDark py-2 rounded-lg hover:bg-yellow-400 transition">Book Now</a>
        </div>

    </div>
</div>
@endsection
