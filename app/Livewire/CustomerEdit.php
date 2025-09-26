<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Customer;

class CustomerEdit extends Component
{
    public $customerId;
    public $name;
    public $username;
    public $email;

    public function mount($customerId)
    {
        dd($customerId);
        
        $customer = Customer::findOrFail($customerId);

        $this->customerId = $customer->id;
        $this->name = $customer->name;
        $this->username = $customer->username;
        $this->email = $customer->email;
    }
    


    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $customer = Customer::findOrFail($this->customerId);

        $customer->update([
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
        ]);

        session()->flash('message', 'Customer updated successfully.');

        return redirect()->route('customers.index');
    }

    public function render()
    {
        return view('livewire.customer-edit');
    }
}
