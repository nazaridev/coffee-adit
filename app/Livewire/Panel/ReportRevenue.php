<?php

namespace App\Livewire\Panel;

use Livewire\Attributes\Title;
use Livewire\Component;

class ReportRevenue extends Component
{
    #[Title("Laporan Pendapatan")]
    public function render()
    {
        return view('livewire.panel.report-revenue');
    }
}
