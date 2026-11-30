<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailsLog extends Model
{
    use HasFactory;
    protected $table ="emails_log";
    protected $fillable = [
        'subject',
        'message',
        'send_to_all',
        'send_to_subscribers',
        'send_to_admin',
        'send_to_individual',
        'emails_list',
        'is_draft',
        'is_sent',
        'warehouse_id',
        'created_at',
        'send_at',

    ];
    public $timestamps = false;
    protected $primaryKey = 'email_id';

}
