<!-- resources/views/components/action-buttons.blade.php -->
<div class="flex space-x-2">
    <button
        class="bg-blue-500 text-white px-2 py-1 rounded"
        wire:click="$dispatch('editProduct', { id: {{ $id }} })"
    >
        Edit
    </button>

    <button
        class="bg-red-500 text-white px-2 py-1 rounded"
        wire:click="$dispatch('deleteProduct', { id: {{ $id }} })"
    >
        Delete
    </button>
</div>
