<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Roles;
use App\Models\Settings;

class posHeader extends Component
{
    public $title;
    public function __construct($data)
    {
        $this->title = $data;
    }

    public function render()
    {
        $data = [
            'role' => Roles::where('id', session('role'))->first(),
            'settings' => Settings::web_settings(),
        ];     
    
        return view('components.pos-header', $data);
    }
}
