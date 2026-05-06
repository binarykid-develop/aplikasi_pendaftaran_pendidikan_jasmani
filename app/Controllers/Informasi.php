<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Informasi extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Informasi Aplikasi',
            'active' => 'informasi'
        ];
        
        return view('admin/informasi/index', $data);
    }
}
