<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\States;

class countryController extends Controller
{
    public function getStates($country){
        $states = States::where('country_id', $country)->get();
        $data = '';
        foreach($states as $s){
            $data .= '<option value="'.$s->id.'">'.$s->name.'</option>';
        }
        return $data;
    }
}
