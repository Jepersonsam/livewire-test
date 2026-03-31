<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $c1 = Customer::create(['name' => 'Budi', 'city' => 'Jakarta']);
        Order::create(['customer_id' => $c1->id, 'total' => 6000000]);
        Order::create(['customer_id' => $c1->id, 'total' => 5000000]);

        $c2 = Customer::create(['name' => 'Siti', 'city' => 'Surabaya']);
        Order::create(['customer_id' => $c2->id, 'total' => 12000000]);

        $c3 = Customer::create(['name' => 'Andi', 'city' => 'Bandung']);
        Order::create(['customer_id' => $c3->id, 'total' => 3000000]);
        Order::create(['customer_id' => $c3->id, 'total' => 2000000]);

        $c4 = Customer::create(['name' => 'Joko', 'city' => 'Jakarta']);
        Order::create(['customer_id' => $c4->id, 'total' => 2000000]);
    }
}
