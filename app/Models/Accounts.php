<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Warehouse;

class Accounts extends Model
{
    use HasFactory;
    protected $table = 'accounts';
    protected $fillable = [
        'account_number',
        'account_name',
        'initial_balance',
        'total_balance',
        'account_description',
        'for_warehouse',
        'warehouse_id',
    ];

    public static function get_all_accounts(){
        $acc = Accounts::all()->toArray();
        foreach($acc as $k => $a){
            if($a['for_warehouse']){
                $w = Warehouse::select('warehouse_name')->where('id',$a['warehouse_id'])->first()->toArray();
                $acc[$k]['warehouse'] =  $w['warehouse_name'];
            }else{
                $acc[$k]['warehouse'] =  '-';
            }
        }
        return $acc;
    }

}
