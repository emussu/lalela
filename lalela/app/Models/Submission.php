<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    // The table associated with the model (optional if table name is plural of model)
    protected $table = 'submissions';

    // Fields that are mass assignable
    protected $fillable = [
        'mde_name',
        'till_no',
        'msisdn',
        'simiccid',
        'processed_by',
    ];
}