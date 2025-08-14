<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cicursalle extends Model
{
    //

    protected $fillable =[
        "long_name",
        "abreviation",
        "slug",
        "thumbnail",
        "logo",
        "agreement_number",
        "about",
        "type_cicursalle"
    ];
}
