<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingAccount extends Model
{
    protected $fillable = [
        'enterprise_id',
        'plan',
        'balance'
    ];

    public function enterprise()
    {
        return $this->belongsTo(Enterprise::class);
    }
}
