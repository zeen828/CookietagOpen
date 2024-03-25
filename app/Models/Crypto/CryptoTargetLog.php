<?php

namespace App\Models\Crypto;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 時間
use Carbon\Carbon;

class CryptoTargetLog extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'crypto_target_log';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'target_id',
        'crypto',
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
        'contract',
        // 'api_data',
        // 'api_response',
        'order_data',
        'order_response',
        'profit_data',
        'profit_response',
        'stop_data',
        'stop_response',
    ];

    /**
     * 給定預設值
     */
    protected $attributes = [
        'one_term' => false,
        'two_term' => false,
        'three_term' => false,
        'contract' => false,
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
    protected $casts = [];

    /**
     * The other attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    public function getCreatedAtAttribute($value)
    {
        return Carbon::createFromTimestamp(strtotime($value))
                     ->timezone('Asia/Taipei');
    }

    public function getUpdatedAtAttribute($value)
    {
        return Carbon::createFromTimestamp(strtotime($value))
                     ->timezone('Asia/Taipei');
    }

    /**
     * 關係
     */

    /**
     * 反向關係
     */
}
