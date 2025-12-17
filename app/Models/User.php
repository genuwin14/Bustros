<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class User extends Model
{
    use HasFactory;
    protected $table = 'user';
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'cp_no',
        'address',
        'front_id',  // Add front_id
        'back_id',   // Add back_id
    ];   

    public function repairs()
    {
        return $this->hasMany(Repairs::class, 'id', 'id'); // Adjust the column names if necessary
    }

    public function plan()
    {
        return $this->hasOne(Plan::class, 'user_id', 'id'); // Corrected to use 'user_id' as the foreign key
    }

    public function payments()
    {
        return $this->hasMany(Payments::class, 'user_id', 'id') // Use 'user_id' as the foreign key
                    ->orderBy('date_of_payment', 'desc');
    }
}