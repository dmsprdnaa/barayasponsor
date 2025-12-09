<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyAboutItem extends Model
{
    protected $table = 'company_about_items';

    protected $fillable = [
        'title',
        'desc',
        'about_id'
    ];

    public function about()
    {
        return $this->belongsTo(CompanyAbout::class, 'about_id');
    }
}
