<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    use HasFactory;

    protected $primaryKey = 'ProductionID';

    protected $fillable = [
        'OrderID',
        'ProductionNote',
        'ProdStartDate',
        'ProdFinishedDate',
    ];
    
    public function order()
    {
        return $this->belongsTo(Order::class, 'OrderID', 'OrderID');
    }
}