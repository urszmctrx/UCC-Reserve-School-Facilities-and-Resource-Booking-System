<script src="https://cdn.tailwindcss.com"></script>

<div class="min-h-screen flex items-center justify-center relative bg-gradient-to-br from-emerald-900 via-emerald-800 to-emerald-700">

    <!-- Background watermark logo -->
    <div class="absolute inset-0 flex items-center justify-center opacity-10">
        <img src="{{ asset('images/ucc_logo.png') }}" alt="Union Christian College Logo">
    </div>

<div class="absolute top-4 right-4 flex space-x-4">
    <img src="{{ asset('images/sbs_logo.jpg') }}" alt="SBS Logo" class="w-12 h-12 object-contain">
    <img src="{{ asset('images/seas_logo.jpg') }}" alt="SEAS Logo" class="w-12 h-12 object-contain">
    <img src="{{ asset('images/shes_logo.jpg') }}" alt="SHES Logo" class="w-12 h-12 object-contain">
</div>

    <!-- Login Card -->
    <div class="relative max-w-md w-full bg-white p-10 rounded-2xl shadow-2xl border-t-8 border-emerald-600">

        <!-- Logo -->
        <div class="flex justify-center mb-4">
            <img src="{{ asset('images/ucc_logo.png') }}" class="w-32 h-auto mx-auto mb-4" alt="Logo">
        </div>

        <!-- Title -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-emerald-900">
                Union Christian College
            </h1>
            <p class="text-sm text-emerald-600 mt-1">
                Facility & Resource Booking System
            </p>
        </div>

        <!-- Login Form -->
        <form id="loginForm">
            <div class="mb-5">
                <label class="block text-sm font-semibold text-emerald-800 mb-2">
                    Username
                </label>
                <input id="username" type="text" placeholder="••••-••••"
                    class="w-full px-4 py-3 rounded-lg border border-emerald-300 focus:ring-2 focus:ring-emerald-500 outline-none transition">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-emerald-800 mb-2">
                    Password
                </label>
                <input id="password" type="password" placeholder="••••"
                    class="w-full px-4 py-3 rounded-lg border border-emerald-300 focus:ring-2 focus:ring-emerald-500 outline-none transition">
            </div>

            <p id="errorMsg" class="hidden text-red-600 text-sm mb-4 text-center">
                Invalid ID or Password
            </p>

            <button type="submit"
                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-lg transition-all shadow-lg transform hover:scale-[1.02]">
                Sign In
            </button>
        </form>
    </div>
</div>

<script>
    document.getElementById("loginForm").addEventListener("submit", function (e) {
        e.preventDefault();

        const username = document.getElementById("username").value;
        const password = document.getElementById("password").value;

        const users = [
            { username: "2023-0730", password: "4089" },
            { username: "2023-0295", password: "6564" },
            { username: "admin", password: "admin123" }
        ];

        const isValid = users.some(user =>
            user.username === username && user.password === password
        );

        if (isValid) {
            window.location.href = "{{ route('dashboard') }}";
        } else {
            document.getElementById("errorMsg").classList.remove("hidden");
        }
    });
</script>
