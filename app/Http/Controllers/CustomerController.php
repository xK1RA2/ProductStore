<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function edit($customerId)
    {
        
        $Customer = Customer::findOrFail($customerId);
        
        return view('customers.edit', ['customer' => $Customer]);
    }
    public function destroy($id)
    {
        
        $customer = Customer::findOrFail($id);

        $customer->delete();

        return redirect()->route('customer')->with('success', 'Customer deleted successfully.');
    }
    public function update(Request $request, $id)
    {
      
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'username' => 'required|string|max:255',
        ]);

    
        $customer = Customer::findOrFail($id);

      
        $customer->update([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
        ]);

        
        return redirect()->route('customer')->with('success', 'Customer updated successfully.');
    }
}
