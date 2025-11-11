<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Coche;


class CocheController extends Controller
{
    function index(): View {
        $coches = Coche::all();
        return view('coches.index', compact('coches'));
    }
}
