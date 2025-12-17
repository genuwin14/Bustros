<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Technicians extends Model
{
    use HasFactory;

    // Define the table associated with the model
    protected $table = 'technician';

    // Define the primary key for the model
    protected $primaryKey = 'techid';

    // Specify the fields that can be mass assigned
    protected $fillable = ['fname', 'mname', 'lname', 'adminid', 'image'];

    // Define the relationship between Technician and Admin
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'adminid', 'adminid');
    }
    public function status()
    {
        return $this->hasOne(Status::class, 'techid', 'techid');
    }
    public function repairs()
    {
        return $this->hasMany(Repairs::class, 'techid', 'techid');
    }
}
