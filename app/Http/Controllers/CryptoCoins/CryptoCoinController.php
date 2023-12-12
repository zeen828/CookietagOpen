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
        $data['title'] = 'Binance Api';
        $data['message'] = 'Api Btc';
        $data['code'] = $request->get('code', env('BANK_CODE', 'will'));

        return view('vue.CryptoCoin.pages.index', $data);
    }
}
