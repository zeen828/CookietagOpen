<?php

namespace App\Libraries\PayPay;

class NewebPay
{
    protected $Debug;
    protected $Conf;
    protected $RedisKey;

    private $MerchantID;
    private $HashKey;
    private $HashIV;
    private $Version = '1.5';
    private $Url;

    public function __construct()
    {
        // $this->Conf = config('binance');
    }

    public function loadPro()
    {
        // echo "<br/><b>", __FUNCTION__, "</b><br/>\n";

        $this->MerchantID = env('NEWEBPAY_MERCHANT_ID');
        $this->HashKey = env('NEWEBPAY_HASH_KEY');
        $this->HashIV = env('NEWEBPAY_HASH_IV');
        $this->Url = 'https://core.newebpay.com/MPG/mpg_gateway';
    }

    public function loadTest()
    {
        // echo "<br/><b>", __FUNCTION__, "</b><br/>\n";

        $this->MerchantID = env('NEWEBPAY_TEST_MERCHANT_ID');
        $this->HashKey = env('NEWEBPAY_TEST_HASH_KEY');
        $this->HashIV = env('NEWEBPAY_TEST_HASH_IV');
        $this->Url = 'https://ccore.newebpay.com/MPG/mpg_gateway';
    }

    public function createMpgAesEncrypt($parameter)
    {
        // echo "<br/><b>", __FUNCTION__, "</b><br/>\n";

        // echo "<br/>parameter:<br/>\n";
        // var_dump($parameter);

        $parameter = http_build_query($parameter);
        // echo "<br/>parameter:<br/>\n";
        // var_dump($parameter);

        $strSsl = openssl_encrypt($parameter, 'AES-256-CBC', $this->HashKey, OPENSSL_RAW_DATA, $this->HashIV);
        // echo "<br/>strSsl:<br/>\n";
        // var_dump($strSsl);

        // $strEncrypt = base64_encode($strSsl);
        $strEncrypt = bin2hex($strSsl);
        // echo "<br/>strEncrypt:<br/>\n";
        // var_dump($strEncrypt);

        return $strEncrypt;
    }

    public function createShaEncrypt($tradeInfo)
    {
        // echo "<br/><b>", __FUNCTION__, "</b><br/>\n";
        // 4.1.6 CheckValue

        // echo "<br/>tradeInfo:<br/>\n";
        // var_dump($tradeInfo);

        $shaStr = 'HashKey=' . $this->HashKey . '&' . $tradeInfo . '&HashIV=' . $this->HashIV;
        // $shaStr = 'IV=' . $this->HashIV . '&' . $tradeInfo . '&Key=' . $this->HashKey;
        // echo "<br/>shaStr:<br/>\n";
        // var_dump($shaStr);

        $strHash = hash("sha256", $shaStr);
        // echo "<br/>strHash:<br/>\n";
        // var_dump($strHash);

        $strStoupper = strtoupper($strHash);
        // echo "<br/>strStoupper:<br/>\n";
        // var_dump($strStoupper);

        return $strStoupper;
    }

    public function sendPaymentRequest($orderNo, $amt, $itemDesc)
    {
        // echo "<br/><b>", __FUNCTION__, "</b><br/>\n";

        $tradeInfoArray = [
            'MerchantID' => $this->MerchantID,// 商店代號
            'RespondType' => 'JSON',// 回傳格式
            'TimeStamp' => time(),// 時間戳記
            'Version' => $this->Version,// 串接程式版本
            // 'LangType' => 'zh-tw',// 語系:en, zh-tw, jp
            'MerchantOrderNo' => $orderNo,// 商店訂單編號
            'Amt' => $amt,// 訂單金額
            'ItemDesc' => $itemDesc,// 商品資訊
            // 'TradeLimit' => '',// 交易有效時間
            // 'ExpireDate' => '',// 繳費有效期限
            // 'ReturnURL' => '',// 支付完成 返回商店網址
            // 'NotifyURL' => '',// 支付通知網址
            // 'CustomerURL' => '',// 商店取號網址
            // 'ClientBackURL' => '',// 返回商店網址
            // 'Email' => '',// 付款人電子信箱
            // 'EmailModify' => '',// 付款人電子信箱是否開放修改
            // 'LoginType' => '',// 藍新金流會員
            // 'OrderComment' => '',// 商店備註
            'CREDIT' => 1,// 信用卡一次付清啟用
            // 'ANDROIDPAY' => '',// Google Pay啟用
            // 'SAMSUNGPAY' => '',// Samsung Pay啟用
            // 'LINEPAY' => '',// LINE Pay
            // 'ImageUrl' => '',// LINE Pay產品圖檔連結網址
            // 'InstFlag' => '',// 信用卡分期付款啟用
            // 'CreditRed' => '',// 信用卡紅利啟用
            // 'UNIONPAY' => '',// 信用卡銀聯卡啟用
            // 'CREDITAE' => '',// 信用卡美國運通卡啟用
            // 'WEBATM' => '',// WEBATM啟用
            // 'VACC' => '',// ATM轉帳啟用
            // 'BankType' => '',// 金融機構
            // 'CVS' => '',// 超商代碼繳費啟用
            // 'BARCODE' => '',// 超商條碼繳費啟用
            // 'ESUNWALLET' => '',// 玉山Wallet
            // 'TAIWANPAY' => '',// 台灣Pay
            // 'BITOPAY' => '',
            // 'FULA' => '',
            // 'CVSCOM' => '',// 物流啟用
            // 'EZPAY' => '',// 簡單付電子錢包
            // 'EZPWECHAT' => '',// 簡單付微信支付
            // 'EZPALIPAY' => '',// 簡單付支付寶
            // 'LgsType' => '',// 物流型態
        ];

        $tradeInfo = $this->createMpgAesEncrypt($tradeInfoArray);
        // var_dump($tradeInfo);

        $tradeSha = $this->createShaEncrypt($tradeInfo);
        // var_dump($tradeSha);

        // 參數參考文件「4.2.1請 求參數」
        $data = [
            'MerchantID' => $this->MerchantID,// 商店代號
            'TradeInfo' => $tradeInfo,// 交易資料 AES 加密
            'TradeSha' => $tradeSha,// 交易資料 SHA256 加密
            'Version' => $this->Version,// 串接程式版本
            // 'EncryptType' => '',// 加密模式
        ];

        return $this->curlPost($this->Url, $data);
    }

    public function curlPost($url, $postData)
    {
        // echo "<br/><b>", __FUNCTION__, "</b><br/>\n";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
    }
}
