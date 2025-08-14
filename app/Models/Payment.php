<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'reference', 'amount', 'payment_method', 'status',
        'payment_date', 'academic_fee_id', 'student_id',
        'receipt_url', 'currency',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicFee()
    {
        return $this->belongsTo(AcademicFee::class);
    }
}
