<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //
    use HasFactory;

    protected $table = 'students';

    protected $fillable = [
        'matricule', 'user_id', 'promotion_id', 'filiere_id',
        'niveau', 'status', 'date_inscription', 'nationalite',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }
}
