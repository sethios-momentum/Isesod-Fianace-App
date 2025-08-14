<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    //
    use HasFactory;

    protected $table = 'expenses_categories';

    protected $fillable = [
        'name', 'code', 'description', 'budget_allocation',
    ];

    public function expenses()
    {
        return $this->hasMany(AdministrativeExpence::class);
    }
}
