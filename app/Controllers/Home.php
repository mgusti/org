<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'            => 'Beranda - Organisasi',
            'meta_description' => 'Organisasi yang bergerak untuk membangun komunitas dan menciptakan dampak positif.',
            'org_name'         => 'Organisasi',
        ];

        return view('home', $data);
    }
}
