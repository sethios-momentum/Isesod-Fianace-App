<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialReport extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'title', 'period_start', 'period_end', 'generated_by',
        'type', 'file_path', 'parameters', 'status',
    ];

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
