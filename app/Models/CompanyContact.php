<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyContact extends Model
{
    protected $table = 'company_contact';

    protected $fillable = [
        'company_name',
        'address',
        'phone',
        'whatsapp',
        'email1',
        'email2'
    ];
}
