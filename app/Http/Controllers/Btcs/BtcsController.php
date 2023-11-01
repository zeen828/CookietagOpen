<?php

namespace App\Http\Controllers\Btcs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BtcsController extends Controller
{
    public function Home(Request $request)
    {
        $data = [];
        $data['title'] = 'Btc Home';
        $data['message'] = 'Btc Message';
        $data['code'] = $request->get('code', env('BANK_CODE', 'will'));

        return view('vue.btc.home', $data);
        // return view('openai.list', compact('data'));
    }

    public function Sd(Request $request)
    {
        $data = [];
        $data['title'] = 'Btc 屎爹保本流';
        $data['message'] = 'Btc Message';
        $data['code'] = $request->get('code', env('BANK_CODE', 'will'));

        return view('vue.btc.sd', $data);
        // return view('openai.list', compact('data'));
    }

    public function KineCard(Request $request)
    {
        $data = [];
        $data['title'] = 'Btc 屎爹保本流';
        $data['message'] = 'Btc Message';
        $data['code'] = $request->get('code', env('BANK_CODE', 'will'));

        return view('vue.btc.kine_card', $data);
        // return view('openai.list', compact('data'));
    }

    public function getPrices(Request $request)
    {
        $data = [];
        $data['title'] = '交易所Api現貨比較';
        $data['message'] = 'Api現貨比較';
        $data['code'] = $request->get('code', env('BANK_CODE', 'will'));

        return view('vue.btc.get_prices', $data);
    }
}
