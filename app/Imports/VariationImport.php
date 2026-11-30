<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;

class VariationImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        if($row[0] != 'pos_code'){
            $data['pos_code'] = $row[0];
            $data['variation_name'] = $row[1];
            $data['product_id'] = $row[2];
            $data['product_weight'] = $row[3];
            $data['frame_size'] = $row[4];
            $data['wheel_size'] = $row[5];
            $data['colour'] = $row[6];
            $data['cost_price'] = $row[7];
            $data['sale_price'] = $row[8];
            $query = Product::add_excel_product_variation($data);
            //echo $query->variation_id."<br>";
        }
        // return new Product([
        //     'name'
        // ]);
    }
}
