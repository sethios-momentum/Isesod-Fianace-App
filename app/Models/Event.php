<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    //

    protected $fillable = [
        "title",
        "slug",
        "content",
        "statut",
        "thumbnail",
        "event_started_at",
        "event_ended_at"
    ];

}
