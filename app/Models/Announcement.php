<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Announcement extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'priority', // low|normal|high
        'start_at',
        'end_at',
        'is_pinned',
        'author_id',
        'target_type', // Filiere|Promotion|User (polymorphique)
        'target_id',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_pinned' => 'boolean',
    ];

    // Auteur du communiqué
    public function author()
    {
        return $this->belongsTo(User::class);
    }

    // Cible polymorphique (Filiere, Promotion, ou User spécifique)
    public function target(): MorphTo
    {
        return $this->morphTo();
    }
}
