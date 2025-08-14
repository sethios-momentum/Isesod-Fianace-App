<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FrequentQuestionAnswer extends Model
{
    //

    protected $fillable =[
        "subject",
        "slug",
        "question",
        "answer",
        "statut"
    ];
}
