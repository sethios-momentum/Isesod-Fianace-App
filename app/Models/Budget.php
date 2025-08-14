<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'fiscal_year', 'total_amount', 'remaining_amount',
        'start_date', 'end_date', 'status',
    ];

    public function expenses()
    {
        return $this->hasMany(AdministrativeExpence::class);
    }

    public function categories()
    {
        return $this->hasMany(ExpenseCategory::class);
    }
}
