<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class OrderExport implements FromView
{
    protected $data;

    public function __construct($data)
    {
        $this->data['data'] = $data;
    }

    public function view(): View
    {
        return view('exports.orders', $this->data);
    }
}