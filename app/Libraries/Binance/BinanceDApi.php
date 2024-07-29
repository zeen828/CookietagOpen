<?php

namespace App\Libraries\Binance;

use App\Libraries\Binance\BinanceApi;
// Cache
use Illuminate\Support\Facades\Cache;
// Str;
use Illuminate\Support\Str;
// http
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
// 時間
use Carbon\Carbon;

/**
 * 幣本位合約 - Coin-Margined Futures 或 Coin Perpetual Contracts
 * 參考文件 : https://binance-docs.github.io/apidocs/delivery/cn/#185368440e
 */
class BinanceDApi extends BinanceApi
{
    // protected $DApiConf;
    protected $DApiBaseUrl;
    protected $DApiKey;
    protected $DApiSecretKey;
    protected $DApiClient;
    //
    protected $DOrderData = [];
    protected $DProfitData = [];
    protected $DStopData = [];

    public function __construct()
    {
        parent::__construct();
        // $this->DApiConf = config('binance');
        $this->DApiBaseUrl = env('BINANCE_FAPI_BASE_URL', 'https://dapi.binance.com');
        $this->DApiKey = env('BINANCE_ORDER_API_KEY', '');
        $this->DApiSecretKey = env('BINANCE_ORDER_SECRET_KEY', '');
        $this->DApiClient = new Client(['base_uri' => $this->DApiBaseUrl]);
        $this->RedisKey = $this->Conf['redisKey'];
    }

    /**
     * 發送「幣本位合約Rest Api」
     */
    private function SendRestDApi($method, $uri, $params)
    {
        try {
            if ($method == 'GET') {
                $query = http_build_query($params, '', '&');
                $signature = hash_hmac('sha256', $query, $this->DApiSecretKey);
                $params['signature'] = $signature;
            } else {
                $query = http_build_query($params, '', '&');
                $signature = hash_hmac('sha256', $query, $this->DApiSecretKey);
                $params['signature'] = $signature;
            }
            $response = $this->DApiClient->request($method, $uri, [
                'headers' => [
                    'X-MBX-APIKEY' => $this->DApiKey,
                ],
                'query' => $params,
            ]);
            // $this->ApiResponse = $response->getBody();
            return json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            // echo "ExcDApi-A-1\n";
            // 捕獲 HTTP 錯誤響應
            if ($e->hasResponse()) {
                // echo "ExcDApi-A-2\n";
                // $errorResponse = $e->getResponse()->getBody()->getContents();
                return json_decode($e->getResponse()->getBody()->getContents(), true);
            } else {
                // echo "ExcDApi-A-3\n";
                return $e->getMessage();
            }
        } catch (GuzzleException $e) {
            // echo "ExcDApi-B-1\n";
            return $e->getMessage();
        }
    }
}
