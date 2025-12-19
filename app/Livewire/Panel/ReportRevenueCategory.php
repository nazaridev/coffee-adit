<?php

namespace App\Livewire\Panel;

use Livewire\Attributes\Title;
use Livewire\Component;

class ReportRevenueCategory extends Component
{
    #[Title("Laporan Pendapatan Kategori")]
    public function render()
    {
        return view('livewire.panel.report-revenue-category');
    }
}
