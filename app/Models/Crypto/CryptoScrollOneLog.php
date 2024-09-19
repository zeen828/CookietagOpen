<?php

namespace App\Models\Crypto;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 時間
use Carbon\Carbon;

class CryptoScrollOneLog extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'crypto_scroll_one_log';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'target_id',
        'symbol',
        'side',
        'scroll',
        'round',
        'margintype',
        'leverage',
        'value',
        'quantity',
        'price',
        'profit',
        'stop',
        'contract',
        'order_data',
        'order_response',
        'order_id',
        'order_status',
        'profit_data',
        'profit_response',
        'profit_id',
        'profit_status',
        'stop_data',
        'stop_response',
        'stop_id',
        'stop_status',
        'settlement',
        'remark',
    ];

    /**
     * 給定預設值
     */
    protected $attributes = [
        'symbol' => 'BTCUSDT',
        'side' => 'SELL',
        'scroll' => 1,
        'round' => 1,
        'leverage' => 10,
        'value' => 10,
        'profit' => 15,
        'stop' => 25,
        'contract' => false,
        'order_status' => 'READY',
        'profit_status' => 'READY',
        'stop_status' => 'READY',
        'settlement' => '0',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'remark' => 'json',
    ];

    /**
     * The other attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    /**
     * 關係
     */

    /**
     * 反向關係
     */
    public function rbTarget()
    {
        return $this->belongsTo('App\Models\Crypto\CryptoScrollTargetOne', 'target_id', 'id')
            ->withDefault([
                'symbol' => '不存在！',
            ]);
    }
}
