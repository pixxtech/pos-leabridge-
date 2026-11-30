<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;

class ProductsImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        if($row[0] != 'product_name'){
            $data['product_name'] = $row[0];
            $data['product_code'] = $row[1];
            $data['prefered_supplier'] = $row[2];
            $data['prefered_code'] = $row[3];
            $data['brand'] = $row[4];
            $data['category'] = $row[5];
            $data['product_description'] = $row[6];
            $data['product_image'] = $row[7];
            $data['is_featured'] = (int) $row[8];
            $data['is_gallery'] = (int) $row[9];
            $data['product_slug'] = $row[10];
            $data['product_condition'] = $row[11];
            $data['product_type'] = $row[12];
            $data['meta_title'] = $row[13];
            $data['meta_description'] = $row[14];
            $data['meta_keywords'] = $row[15];
            $data['for_website'] = $row[16];
            $data['warehouse'] = $row[17];
            $data['updated_at'] = $row[18];
            $query = Product::firstOrCreate($data);
            echo $query->id.'<br>';
        }
        // return new Product([
        //     'name'
        //  ]);
    }
}
