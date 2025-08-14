<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    //
    use HasFactory;

    protected $table = 'notification_logs';

    protected $fillable = [
        'notification_id',
        'recipient_id',
        'channel',
        'status',
        'error_message',
        'opened_at',
    ];

    public function notification()
    {
        return $this->belongsTo(Notification::class);
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }
}
