<x-app-layout>
    <div class="py-10">
        <div class="max-w-md mx-auto bg-white p-8 border rounded-lg shadow">
            @if (session('error'))
                <div class="mb-4 text-red-600">{{ session('error') }}</div>
            @endif

            <form wire:submit.prevent="login" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" wire:model="email" class="w-full border rounded px-3 py-2" required>
                    @error('email') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password</label>
                    <input type="password" wire:model="password" class="w-full border rounded px-3 py-2" required>
                    @error('password') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <button class="w-full py-2 rounded bg-indigo-600 text-white">Login</button>
            </form>
        </div>
    </div>
</x-app-layout>
