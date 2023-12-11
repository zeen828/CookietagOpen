<?php

namespace App\Http\Controllers\CryptoCoins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CryptoCoinController extends Controller
{
    //
    public function IndexPage(Request $request)
    {
        $data = [];
        // /Users/cookietag/Code/Tests/openai/resources/views/vue/CryptoCoin/html/layout.blade.php
        return view('vue.CryptoCoin.html.layout', $data);
    }
}
