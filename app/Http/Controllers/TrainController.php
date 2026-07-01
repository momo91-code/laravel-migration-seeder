<?php

namespace App\Http\Controllers;

use App\Models\Train;
use Illuminate\Http\Request;

class TrainController extends Controller
{
    public function index()
    {
        $trains = Train::where('orario_partenza', '>=', now())
            ->orderBy('orario_partenza', 'asc')
            ->get();

        return view('home', compact('trains'));
    }
};
