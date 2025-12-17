<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assign extends Model
{
    use HasFactory;

    // Define the table associated with the model
    protected $table = 'assign'; // Check if the table is named correctly

    // Define the primary key for the model
    protected $primaryKey = 'assignid'; // Adjust to the actual primary key of the table

    // Mass-assignable attributes
    protected $fillable = [
        'techid', 'id', 'repairid', // These should match the actual column names in your assign table
    ];

    // Relationship with Technician
    public function technician()
    {
        return $this->belongsTo(Technicians::class, 'techid', 'techid');
    }

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class, 'id', 'id');
    }

    public function repair()
    {
        return $this->belongsTo(Repairs::class, 'repairid', 'repairid');
    }
}
