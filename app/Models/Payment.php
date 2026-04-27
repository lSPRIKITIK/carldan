<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $primaryKey = 'PaymentID'; 

    protected $fillable = [
        'orderID',
        'employeeID',
        'paymentType',
        'paymentDate',
        'totalAmount',
    ];

    
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employeeID', 'EmployeeID');
    }

   
    public function order()
    {
        return $this->belongsTo(Order::class, 'orderID', 'OrderID');
    }
}