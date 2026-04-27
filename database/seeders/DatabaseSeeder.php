<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Client;
use App\Models\Material;
use App\Models\Product;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        
        $employee1 = Employee::create([
            'EmployeeFN' => 'Dexter', 
            'EmployeeMN' => 'B.',
            'EmployeeLN' => 'Aquino', 
        ]);

        $employee2 = Employee::create([
            'EmployeeFN' => 'Carmelita', 
            'EmployeeMN' => 'B.', 
            'EmployeeLN' => 'Aquino', 
        ]);

        
        $client1 = Client::create([
            'ClientFN' => 'Ateneo de Davao', 
            'ClientLN' => 'University', 
            'ClientContact' => '09123456789',
            'ClientAddress' => 'Roxas Ave, Davao City'
        ]);

        $client2 = Client::create([
            'ClientFN' => 'University of', 
            'ClientLN' => 'Mindanao',  
            'ClientContact' => '09987654321',
            'ClientAddress' => 'Bolton St, Davao City'
        ]);

        
        $material1 = Material::create([
            'MaterialName' => 'Premium Wood Base', 
            'MaterialType' => 'Wood', 
            'Stocks' => 100,
            'Price' => 250.00
        ]);

        $material2 = Material::create([
            'MaterialName' => 'Clear Acrylic Sheet', 
            'MaterialType' => 'Acrylic', 
            'Stocks' => 50,
            'Price' => 500.00
        ]);

        
        $product1 = Product::create([
            'MaterialID' => $material1->Material_ID, 
            'ProductName' => 'Academic Excellence Plaque',
            'ProductType' => 'Plaque', 
            'Price' => 1500.00 
        ]);

        $product2 = Product::create([
            'MaterialID' => $material2->Material_ID, 
            'ProductName' => 'Sports Championship Trophy',
            'ProductType' => 'Trophy', 
            'Price' => 2500.00 
        ]);

        
        $order1 = Order::create([
            'EmployeeID' => $employee1->EmployeeID,
            'ProductID' => $product1->ProductID,
            'ClientID' => $client1->ClientID,
            'Quantity' => 50, 
        ]);

        
        $order2 = Order::create([
            'EmployeeID' => $employee2->EmployeeID,
            'ProductID' => $product2->ProductID,
            'ClientID' => $client2->ClientID,
            'Quantity' => 10, 
        ]);

        
        Payment::create([
            'orderID' => $order1->OrderID,
            'employeeID' => $employee1->EmployeeID,
            'paymentType' => 'Cash Payment',
            'paymentDate' => Carbon::now()->subDays(5), 
            'totalAmount' => 37500.00,
        ]);

        
        Payment::create([
            'orderID' => $order2->OrderID,
            'employeeID' => $employee2->EmployeeID,
            'paymentType' => 'Online Payment',
            'paymentDate' => Carbon::now()->subDays(2), 
            'totalAmount' => 12500.00,
        ]);
        
        
        Payment::create([
            'orderID' => $order2->OrderID,
            'employeeID' => $employee2->EmployeeID,
            'paymentType' => 'Cash Payment',
            'paymentDate' => Carbon::now(), 
            'totalAmount' => 12500.00,
        ]);
    }
}