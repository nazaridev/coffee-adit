<?php

namespace App\Livewire\Panel;

use Livewire\Attributes\Title;
use Livewire\Component;

class ReportRevenueMenu extends Component
{
    #[Title("Laporan Pendapatan Menu")]
    public function render()
    {
        return view('livewire.panel.report-revenue-menu');
    }
}
