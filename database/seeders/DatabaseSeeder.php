<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Material;
use App\Models\Product;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Production;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
       
        $dexter = Employee::create(['EmployeeFN' => 'Dexter', 'EmployeeLN' => 'Aquino']);
        $carmelita = Employee::create(['EmployeeFN' => 'Carmelita', 'EmployeeLN' => 'Aquino']);
        $kyle = Employee::create(['EmployeeFN' => 'John Kyle', 'EmployeeLN' => 'Banico']);

       
        $client1 = Client::create([
            'ClientFN' => 'Juan',
            'ClientLN' => 'Dela Cruz',
            'ClientContact' => '09171234567',
            'ClientAddress' => 'Roxas Ave, Davao City'
        ]);
        
        $client2 = Client::create([
            'ClientFN' => 'Maria',
            'ClientLN' => 'Clara',
            'ClientContact' => '09181234567',
            'ClientAddress' => 'Bolton St, Davao City'
        ]);

       
        $wood = Material::create(['MaterialName' => 'Mahogany Wood Base', 'Stocks' => 50]);
        $acrylic = Material::create(['MaterialName' => 'Clear Acrylic Sheet', 'Stocks' => 30]);
        $goldPlate = Material::create(['MaterialName' => 'Gold Engraving Plate', 'Stocks' => 100]);
        $screws = Material::create(['MaterialName' => 'Mounting Screws', 'Stocks' => 500]);

       
        $plaque = Product::create([
            'ProductName' => 'Premium Wood Plaque',
            'ProductType' => 'Plaque',
            'Price' => 1500.00
        ]);
        
       
        $plaque->materials()->sync([
            $wood->Material_ID => ['RequiredQuantity' => 1],
            $goldPlate->Material_ID => ['RequiredQuantity' => 1],
            $screws->Material_ID => ['RequiredQuantity' => 2],
        ]);

        $trophy = Product::create([
            'ProductName' => 'Acrylic Championship Trophy',
            'ProductType' => 'Trophy',
            'Price' => 2500.00
        ]);
        
        
        $trophy->materials()->sync([
            $acrylic->Material_ID => ['RequiredQuantity' => 1],
            $wood->Material_ID => ['RequiredQuantity' => 1],
        ]);

       
        $order1 = Order::create([
            'ClientID' => $client1->ClientID,
            'ProductID' => $plaque->ProductID,
            'Quantity' => 5,
            'EmployeeID' => $dexter->EmployeeID,
        ]);

       
        $wood->decrement('Stocks', 5);
        $goldPlate->decrement('Stocks', 5);
        $screws->decrement('Stocks', 10);

       
        Payment::create([
            'orderID' => $order1->OrderID,
            'employeeID' => $carmelita->EmployeeID,
            'paymentType' => 'Cash Payment',
            'paymentDate' => Carbon::now()->subDays(2),
            'totalAmount' => 3750.00 // 50% of (1500 * 5)
        ]);

        
        Production::create([
            'OrderID' => $order1->OrderID,
            'ProdStartDate' => Carbon::now()->subDays(1),
            'ProdFinishedDate' => null,
            'ProductionNote' => 'Engraving design approved by client. Currently cutting the wood bases.',
        ]);
    }
}