<x-app-layout>
    <div class="py-10 max-w-5xl mx-auto space-y-6">
        <h1 class="text-3xl font-bold text-gray-800">User Dashboard</h1>

        <p class="text-lg text-gray-600">
            Welcome, {{ $me['name'] ?? 'User' }} ({{ $me['role'] ?? '' }})
        </p>

        <div class="mt-6">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="px-4 py-2 bg-red-600 text-white rounded">Logout</button>
            </form>
        </div>
    </div>
</x-app-layout>
