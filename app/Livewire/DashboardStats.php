<?php

namespace App\Livewire;

use App\Models\Customer;
use Livewire\Component;
use App\Models\User;
use App\Models\Product;

class DashboardStats extends Component
{
    public $totalCustomers;
    public $totalProducts;
    public $totalProfit;

    public function mount()
    {
        $this->totalCustomers = Customer::count();
        $this->totalProducts = Product::count();
        $this->totalProfit = Product::sum('priceAfterDiscount') ?: Product::sum('price');
    }

    public function render()
    {
        return view('livewire.dashboard-stats');
    }
}
