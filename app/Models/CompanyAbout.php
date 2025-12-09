<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyAbout extends Model
{
    protected $table = 'company_about';

    protected $fillable = [
        'image',
        'description'
    ];

    public function items()
    {
        return $this->hasMany(CompanyAboutItem::class, 'about_id');
    }
}
