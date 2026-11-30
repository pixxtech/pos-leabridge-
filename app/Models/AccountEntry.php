<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountEntry extends Model
{
    use HasFactory;
    protected $table = "account_entries";
    protected $primaryKey = "entry_id";
    protected $fillable = [
        'description',
        'entry_date',
        'entry_amount',
        'account',
        'is_negative',
        // 'warehouse',
    ];
    public $timestamps = false;

}
