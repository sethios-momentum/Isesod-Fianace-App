<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    //
    use HasFactory;

    protected $table = 'promotions';

    protected $fillable = [
        'year', 'start_date', 'end_date',
        'status', 'capacity',
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
      /**
     * Get all academic fees for this promotion.
     */
    public function academicFees()
    {
        return $this->hasMany(AcademicFee::class);
    }

    /**
     * Get the filieres associated with this promotion.
     * (Si vous avez une relation many-to-many entre promotions et filieres)
     */
    public function filieres()
    {
        return $this->belongsToMany(Filiere::class);
    }
}
