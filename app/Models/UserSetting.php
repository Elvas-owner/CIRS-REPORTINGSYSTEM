<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'notif_email',
        'notif_sms',
        'notif_status_updates',
        'theme',
        'allow_location',
        'allow_analytics',
    ];
}
