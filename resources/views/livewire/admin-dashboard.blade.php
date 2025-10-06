<x-app-layout>
    <div class="py-10 max-w-5xl mx-auto space-y-6">
        <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>

        <p class="text-lg text-gray-600">
            Welcome, {{ $me['name'] ?? 'Admin' }} ({{ $me['role'] ?? '' }})
        </p>

        <div class="grid grid-cols-2 gap-4 mt-8">
            <a href="#" class="border p-4 rounded shadow text-center bg-white">Manage Products</a>
            <a href="#" class="border p-4 rounded shadow text-center bg-white">Manage Users</a>
        </div>

        <div class="mt-6">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="px-4 py-2 bg-red-600 text-white rounded">Logout</button>
            </form>
        </div>
    </div>
</x-app-layout>
