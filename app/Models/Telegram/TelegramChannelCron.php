<?php

namespace App\Models\Telegram;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 軟刪除
use Illuminate\Database\Eloquent\SoftDeletes;

class TelegramChannelCron extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'telegram_channel_cron';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'cron_date',
        'cron_time',
        'channel_id',
        'output',
        'title',
        'message',
        'poll',
        'line',
        'button',
        'file',
        'cron',
        'send',
        'status',
    ];

    /**
     * 給定預設值
     */
    protected $attributes = [
        'output' => 'message',
        'cron' => false,
        'send' => false,
        'status' => false,
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'deleted_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'poll' => 'json',
        'line' => 'json',
        'button' => 'json',
        'file' => 'json',
    ];

    /**
     * The other attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // poll - 投票
    public function getPollAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setPollAttribute($value)
    {
        $this->attributes['poll'] = json_encode(array_values($value));
    }

    // line - 線
    public function getLineAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setLineAttribute($value)
    {
        $this->attributes['line'] = json_encode(array_values($value));
    }

    // button - 按鈕
    public function getButtonAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setButtonAttribute($value)
    {
        $this->attributes['button'] = json_encode(array_values($value));
    }

    // file - 檔案
    public function getFileAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setFileAttribute($value)
    {
        $this->attributes['file'] = json_encode(array_values($value));
    }

    /**
     * 關係
     */
    public function rChannel()
    {
        return $this->hasOne('App\Models\Telegram\TelegramChannel', 'id', 'channel_id');
    }

    /**
     * 反向關係
     */
}
