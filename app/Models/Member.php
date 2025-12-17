<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'member';

    // Specify the primary key
    protected $primaryKey = 'memberid';

    // Define the fields that are mass assignable
    protected $fillable = [
        'name',
        'email',
        'contact_no',
        'date_joined',
        'plan',
        'price',
    ];
}
