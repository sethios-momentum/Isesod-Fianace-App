<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    //
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'title',
        'content',
        'notification_type',
        'send_email',
        'send_sms',
        'send_in_app',
        'scheduled_at',
        'sent_at',
        'status',
        'creator_id',
        'target_type', // Polymorphique: 'user', 'role', 'filiere', 'promotion'
        'target_id',
    ];

    protected $casts = [
        'send_email' => 'boolean',
        'send_sms' => 'boolean',
        'send_in_app' => 'boolean',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function target()
    {
        return $this->morphTo();
    }

    public function logs()
    {
        return $this->hasMany(NotificationLog::class);
    }
}
