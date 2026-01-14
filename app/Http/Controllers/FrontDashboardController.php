<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\Struktur;
use Illuminate\Http\Request;

class FrontDashboardController extends Controller
{
    public function index()
    {
        $data['fields'] = Field::get();
        $data['struktur'] = Struktur::get();
        return view('pages.front.dashboard.index',$data);
    }
}
