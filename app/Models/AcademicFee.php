<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicFee extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'code',
        'amount',
        'filiere_id',
        'promotion_id',
        'frequency',
        'deadline',
        'is_active',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'deadline' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the filiere that owns the academic fee.
     */
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    /**
     * Get the promotion that owns the academic fee.
     */
    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    /**
     * Scope a query to only include active fees.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include fees for a specific filiere.
     */
    public function scopeForFiliere($query, $filiereId)
    {
        return $query->where('filiere_id', $filiereId);
    }

    /**
     * Scope a query to only include fees for a specific promotion.
     */
    public function scopeForPromotion($query, $promotionId)
    {
        return $query->where('promotion_id', $promotionId);
    }
}
