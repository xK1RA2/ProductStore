<?php

namespace App\Livewire;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\{PowerGridComponent, Column};
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\Button;

class CustomerTable extends PowerGridComponent
{
    public string $tableName = 'customer_table';

    protected $listeners = [
        'editCustomer',
        'deleteCustomer',
    ];

    public function datasource(): Builder
    {
        return Customer::query();
    }

    public function setUp(): array
    {
        return [
            PowerGrid::header()
                ->showSearchInput()
                ->showToggleColumns(),

            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function columns(): array
    {
        return [
            Column::make('ID', 'id')->sortable(),
            Column::make('Name', 'name')->sortable()->searchable(),
            Column::make('Username', 'username'),
            Column::make('Email', 'email'),
            Column::action('actions'),
        ];
    }



public function actions($row): array
{
    return [
        Button::add('edit')
            ->slot('Edit')
            ->class('bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded')
            ->route('customers.edit', ['customer' => $row->id]),

        Button::add('delete')
            ->slot('Delete')
            ->confirmPrompt('Are you sure you want to delete this customer?')
            ->class('bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded')
            ->route('customers.destroy', ['customer' => $row->id])
            ,
    ];
}




    public function editCustomer($id)
{
    $this->selectedCustomer = Customer::find($id);

    $this->dispatchBrowserEvent('openModal');

}



    public function deleteCustomer(array $params)
    {
        $id = $params['id'] ?? null;

        if ($id) {
            Customer::findOrFail($id)->delete();

            $this->dispatchBrowserEvent('alert', ['message' => 'Customer deleted']);
            $this->emit('pg:refresh'); // Refresh PowerGrid
        }
    }
}
