<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySlider extends Model
{
    protected $table = 'company_sliders';

    protected $fillable = [
        'image',
        'title',
        'subtitle1',
        'subtitle2',
        'subtitle3',
    ];
}
