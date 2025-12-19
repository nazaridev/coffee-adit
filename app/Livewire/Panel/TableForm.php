<?php

namespace App\Livewire\Panel;

use App\Models\Table;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

class TableForm extends Component
{
    public $newTable;

    #[Validate('required')]
    public $name;

    public function onSubmitTable()
    {
        $this->validate();

        if (is_null($this->newTable->id)) {
            Table::create([
                "name" => $this->name
            ]);
    
            Session::flash('message', 'Data berhasil ditambah');
        }else {
            $this->newTable->update([
                "name" => $this->name
            ]);

             Session::flash('message', 'Data berhasil diupdate');
        }

        return $this->redirect(route('dashboard.meja'), true);
    }

    public function mount(Table $table)
    {
        if (!is_null($table)) {
            $this->newTable = $table;

            $this->name = $this->newTable->name;
        }
    }

    public function render()
    {
        return view('livewire.panel.table-form')->title(is_null($this->newTable->id) ? 'Tambah Meja' : 'Edit Meja');
    }
}
