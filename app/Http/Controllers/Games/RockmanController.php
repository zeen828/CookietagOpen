<?php

namespace App\Http\Controllers\Games;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RockmanController extends Controller
{
    public function Index(Request $request)
    {
        return view('games.rockman');
    }
}
