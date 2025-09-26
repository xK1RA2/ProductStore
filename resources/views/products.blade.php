<x-app-layout>

    <x-slot name="header">

    
    
    

<div>
    <button wire:click="openAddModal" class="btn btn-primary">Add Product</button>

 @livewire('product-table')

    <!-- Modal -->
    <div x-data="{ open: false }"
         x-show="open"
         @open-modal.window="open = true"
         @close-modal.window="open = false"
         style="display: none;">
        <div class="modal">
            <form wire:submit.prevent="saveProduct">
                <input type="text" wire:model="newProduct.name" placeholder="Name">
                @error('newProduct.name') <span class="text-red-500">{{ $message }}</span> @enderror

                <input type="text" wire:model="newProduct.description" placeholder="Description">
                <input type="number" wire:model="newProduct.price" placeholder="Price">
                <input type="number" wire:model="newProduct.priceAfterDiscount" placeholder="Discount Price">
                <input type="number" wire:model="newProduct.quantity" placeholder="Quantity">
                @error('newProduct.quantity') <span class="text-red-500">{{ $message }}</span> @enderror

                <button type="submit">Save</button>
                <button type="button" @click="open = false">Cancel</button>
            </form>
        </div>
    </div>
</div>


    </x-slot>

</x-app-layout>