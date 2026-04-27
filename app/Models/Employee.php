<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $primaryKey = 'EmployeeID';

    protected $fillable = [
        'EmployeeFN',
        'EmployeeMN',
        'EmployeeLN'
    ];

    public function payments(): HasMany {
        return $this->hasMany (Payment::class, 'employeeID', 'EmployeeID');       
    }

    public function orders(): HasMany {
        return $this->hasMany (Order::class, 'employeeID', 'EmployeeID');
    }
}
