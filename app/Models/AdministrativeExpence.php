<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdministrativeExpence extends Model
{
    //
    use HasFactory;

    protected $table = 'administrative_expences';

    protected $fillable = [
        'reference', 'amount', 'category_id', 'payment_method',
        'description', 'payment_date', 'recipient', 'status',
        'document_path', 'approved_by', 'budget_id',
    ];

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function budget()
    {
        return $this->belongsTo(Budget::class);

    }
}
