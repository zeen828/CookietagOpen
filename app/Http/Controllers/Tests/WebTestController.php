<?php

namespace App\Http\Controllers\Tests;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// 藍新
use Ycs77\NewebPay\Facades\NewebPay;

class WebTestController extends Controller
{
    //
    public function NewebPayIndex()
    {
        return view('paypay.newebpay_index');
    }

    public function NewebPayPost(Request $request)
    {
        $email = $request->input('email');
        // var_dump($email);
        $amt = $request->input('amt');
        // var_dump($email);

        $no = 'AI_Service_' . time();   // 訂單編號
        // $amt = 320;                     // 交易金額
        $desc = '客戶智能服務';           // 商品名稱
        // $email = 'will@cookietag.com';  // 付款人信箱

        $res = NewebPay::payment($no, $amt, $desc, $email)->submit();

        echo $res;
    }
}
