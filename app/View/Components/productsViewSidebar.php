<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Settings;

class productsViewSidebar extends Component
{

    public function __construct()
    {
        //
    }

    
    public function render()
    {
        $data = [
            'parent_categories' => Category::get_parent_categories(),
            'brands'            => Brand::all(),
            'currency'          => Settings::active_currency(),
            'warehouse'         => session('warehouse'),
        ];
        return view('components.products-view-sidebar', $data);
    }
}
