<div>
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="save" class="max-w-lg mx-auto bg-white p-6 rounded shadow">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-bold mb-2">Name</label>
            <input
                type="text"
                id="name"
                wire:model="name"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label for="username" class="block text-gray-700 font-bold mb-2">Username</label>
            <input
                type="text"
                id="username"
                wire:model="username"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
            >
            @error('username') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
            <input
                type="email"
                id="email"
                wire:model="email"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
            >
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <button
                type="submit"
                class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700"
            >
                Save
            </button>
        </div>
    </form>
</div>
