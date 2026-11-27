<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AlumniController extends BaseController
{
    public function index()
    {
        return view('public/alumni', [
            'title'     => 'Alumni & Tracer Study',
            'activeNav' => 'alumni',
            'metaDescription' => 'Informasi jaringan alumni dan tracer study Politeknik Negeri Sriwijaya.',
        ]);
    }
}
