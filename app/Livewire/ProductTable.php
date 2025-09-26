<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\{Column};
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;


use Livewire\Component;

class ProductTable extends PowerGridComponent
{
    public string $tableName = 'product_table';

    public $newProduct = [
        'id' => null,
        'name' => '',
        'description' => '',
        'price' => null,
        'priceAfterDiscount' => null,
        'quantity' => null,
    ];

    protected $listeners = [
        'editProduct',
        'deleteProduct',
    ];

    public function datasource(): Builder
    {
        return Product::query();
    }

 public function setUp(): array
{
    return [
        PowerGrid::header()
            ->showSearchInput()
            ->showToggleColumns(),

        PowerGrid::footer()
            ->showPerPage()
            ->showRecordCount()
    ];
}



    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Name', 'name')->sortable()->searchable(),
            Column::make('Description', 'description'),
            Column::make('Price', 'price')->sortable(),
            Column::make('Discount', 'priceAfterDiscount')->sortable(),
            Column::make('Quantity', 'quantity')->sortable(),
            
            Column::action('Actions'),
        ];  
    }
    
   public function actions($row): array
{
    return [
        Button::add('edit')
            ->slot('<span>Edit</span>') // Use Blade/HTML string
            ->class('bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded')
            ->dispatch('editProduct', ['id' => $row->id]),

        Button::add('delete')
            ->slot('<span>Delete</span>')
            ->class('bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded')
            ->dispatch('deleteProduct', ['id' => $row->id]),
    ];
}



    public function openAddModal()
    {
        $this->reset('newProduct');
        $this->dispatchBrowserEvent('open-modal');
    }

    public function editProduct($params)
    {
        $product = Product::findOrFail($params['id']);
        $this->newProduct = $product->toArray();
        $this->dispatchBrowserEvent('open-modal');
    }

    public function deleteProduct($params)
    {
        Product::findOrFail($params['id'])->delete();
        $this->dispatchBrowserEvent('alert', ['message' => 'Product deleted']);
        $this->emit('pg:refresh');
    }

    public function saveProduct()
    {
        $this->validate([
            'newProduct.name' => 'required|string|max:255',
            'newProduct.description' => 'nullable|string',
            'newProduct.price' => 'required|numeric|min:0',
            'newProduct.priceAfterDiscount' => 'nullable|numeric|min:0',
            'newProduct.quantity' => 'required|integer|min:0',
        ]);

        Product::updateOrCreate(
            ['id' => $this->newProduct['id']],
            $this->newProduct
        );

        $this->dispatchBrowserEvent('close-modal');
        $this->dispatchBrowserEvent('alert', ['message' => 'Product saved successfully']);
        $this->emit('pg:refresh');
    }
}
