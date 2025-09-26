<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold mb-4">Edit Customer</h1>
        
        <div class="flex justify-center items-center">
        <form  class="flex flex-col w-1/2" >
          @csrf
          <label for="name">Name</label>
          <input type="text" name="name" id="name" value="{{ $customer->name }}">
          <br>

          <label for="email">Email</label>
          <input type="text" name="email" id="email" value="{{ $customer->email }}">

          <br>
          <label for="username">Username</label>
          <input type="text" name="username" id="username" value="{{ $customer->username }}">

          <button type="submit" class="mt-3 bg-blue-500 text-white py-3 hover:bg-blue-700">Save</button>
          </form>
          </div> 
   
          <!-- <livewire:customer-edit :customerId="$customer->id" /> -->
        </x-slot>

</x-app-layout>
