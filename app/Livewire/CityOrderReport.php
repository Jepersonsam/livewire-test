<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;

class CityOrderReport extends Component
{
    public function render()
    {
        $reports = Order::select('customers.city')
            ->selectRaw('COUNT(orders.id) as total_orders')
            ->selectRaw('SUM(orders.total) as total_nominal')
            ->join('customers', 'orders.customer_id', '=', 'customers.id')
            ->groupBy('customers.city')
            ->havingRaw('SUM(orders.total) > ?', [10000000])
            ->get();

        return view('livewire.city-order-report', [
            'reports' => $reports
        ]);
    }
}
