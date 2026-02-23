<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'UCC Reserve Booking System')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            emeraldDark: '#064E3B', // Dark emerald for sidebar
            emeraldLight: '#065F46', // Slightly lighter on hover
            yellowAccent: '#FACC15', // Accent yellow
          }
        }
      }
    }
  </script>
</head>
<body class="bg-gray-100 min-h-screen flex">

  <!-- Sidebar -->
  <aside class="w-64 bg-emeraldDark text-yellow-400 shadow-lg flex flex-col">
    <div class="flex items-center gap-2 p-6 border-b border-yellow-500">
      <!-- Logo -->
      <img src="{{ asset('images/ucc_logo.png') }}" alt="UCC Logo" class="w-10 h-10 rounded-full">
      <div>
        <h2 class="text-2xl font-bold text-yellow-400">UCC Booking</h2>
        <p class="text-sm text-yellow-300">Admin Dashboard</p>
      </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 space-y-2">
      <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-lg hover:bg-emeraldLight transition-colors">Dashboard</a>
      <a href="{{ route('facilities') }}" class="block px-4 py-2 rounded-lg hover:bg-emeraldLight transition-colors">Facilities</a>
      <a href="{{ route('bookresource') }}" class="block px-4 py-2 rounded-lg hover:bg-emeraldLight transition-colors">Book Resource</a>
      <a href="{{ route('my_booking') }}" class="block px-4 py-2 rounded-lg hover:bg-emeraldLight transition-colors">My Bookings</a>
      <a href="{{ route('reports') }}" class="block px-4 py-2 rounded-lg hover:bg-emeraldLight transition-colors">Reports</a>
    </nav>

    <!-- Logout -->
    <div class="p-6 border-t border-yellow-500">
      <a href="{{ route('login') }}" class="w-full block text-center bg-yellowAccent text-emeraldDark py-2 rounded-lg font-semibold hover:bg-yellow-400 transition">
        Logout
      </a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-8">
      @yield('content')
  </main>

</body>
</html>
