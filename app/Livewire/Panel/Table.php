<?php

namespace App\Livewire\Panel;

use App\Models\Table as ModelsTable;
use Livewire\Attributes\Title;
use Livewire\Component;

class Table extends Component
{
    public $tables;

    public function __construct()
    {
        $this->tables = ModelsTable::get();
    }

    #[Title("Meja")]
    public function render()
    {
        return view('livewire.panel.table');
    }
}
