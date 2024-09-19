<?php

namespace App\Models\Crypto;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoScrollTargetOne extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'crypto_scroll_target_one';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'symbol',
        'scroll',
        'round',
        'side',
        'price_start',
        'price_end',
        'price_revise',
        'margintype',
        'leverage',
        'leverage_scroll',
        'value',
        'profit',
        'stop',
        'strategy',
        'status',
    ];

    /**
     * 給定預設值
     */
    protected $attributes = [
        'symbol' => 'BTCUSDT',
        'scroll' => 1,
        'round' => 1,
        'side' => 'PAUSE',
        'price_start' => 0,
        'price_end' => 0,
        'price_revise' => 0,
        'leverage' => 10,
        'leverage_scroll' => 1,
        'value' => 10,
        'profit' => 15,
        'stop' => 25,
        'status' => false,
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'strategy' => 'json',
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
    public function rTargetLog()
    {
        return $this->hasOne('App\Models\Crypto\CryptoScrollOneLog', 'id', 'target_id');
    }

    /**
     * 反向關係
     */
}
