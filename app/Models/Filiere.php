<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    //
    use HasFactory;

    protected $table = 'filieres';

    protected $fillable = [
        'code', 'name', 'department', 'duration',
        'degree_level', 'responsable_id',
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function academicFees()
    {
        return $this->hasMany(AcademicFee::class);
    }


    /**
     * Get the promotions associated with this filiere.
     * (Si vous avez une relation many-to-many entre filieres et promotions)
     */
    public function promotions()
    {
        return $this->belongsToMany(Promotion::class);
    }
}
