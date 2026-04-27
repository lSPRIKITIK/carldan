<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $primaryKey = 'ClientID';

    protected $fillable = [
        'ClientFN',
        'ClientMN',
        'ClientLN',
        'ClientContact',
        'ClientAddress'
    ];

    public function orders(): HasMany {
        return $this->hasMany(Order::class, 'ClientID', 'ClientID');
    }


}
