<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $table = 'plan';

    protected $primaryKey = 'planid'; // Set correct primary key

    public $incrementing = true; // Ensure auto-increment behavior

    protected $fillable = [
        'firstname', 
        'lastname', 
        'mobile_number', 
        'address', 
        'plan', 
        'validity', 
        'payment_method', 
        'dateofplan', 
        'date_expiration',
        'status',  
        'user_id' // Make sure user_id is fillable
    ];

    protected $casts = [
        'date_expiration' => 'date',
    ];

    // Define the relationship with the User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

