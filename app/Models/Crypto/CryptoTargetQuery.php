<?php

namespace App\Models\Crypto;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 時間
use Carbon\Carbon;

class CryptoTargetQuery extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'crypto_target_log_query';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'target_id',
        'symbol',
        'side',
        'way',
        'round',
        'leverage',
        'value',
        'quantity',
        'cdr',
        'price',
        'day_high',
        'day_low',
        'year_high',
        'year_low',
        'one_val',
        'one_term',
        'two_val',
        'two_term',
        'three_val',
        'three_term',
        'four_val',
        'four_term',
        'contract',
        // 'api_data',
        // 'api_response',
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
        'remark',
    ];

    /**
     * 給定預設值
     */
    protected $attributes = [
        'side' => 'SELL',
        'way' => 1,
        'round' => 1,
        'leverage' => 10,
        'value' => 10,
        'one_term' => false,
        'two_term' => false,
        'three_term' => false,
        'four_term' => false,
        'contract' => false,
        'order_status' => 'READY',
        'profit_status' => 'READY',
        'stop_status' => 'READY',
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
        // 'order_data' => 'json',
        // 'order_response' => 'json',
        // 'profit_data' => 'json',
        // 'profit_response' => 'json',
        // 'stop_data' => 'json',
        // 'stop_response' => 'json',
        // 'remark' => 'json',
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

    // public function getCreatedAtAttribute($value)
    // {
    //     return Carbon::createFromTimestamp(strtotime($value))
    //                  ->timezone('Asia/Taipei');
    // }

    // public function getUpdatedAtAttribute($value)
    // {
    //     return Carbon::createFromTimestamp(strtotime($value))
    //                  ->timezone('Asia/Taipei');
    // }

    /**
     * 關係
     */

    /**
     * 反向關係
     */
    public function rbTarget()
    {
        return $this->belongsTo('App\Models\Crypto\CryptoTarget', 'target_id', 'id')
            ->withDefault([
                'title' => '不存在！',
            ]);
    }
}
