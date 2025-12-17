<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repairs extends Model
{
    use HasFactory;

    // Define the table associated with the model
    protected $table = 'repair_request';  // This should match the table name

    // Define the primary key for the model
    protected $primaryKey = 'repairid';  // The primary key field

    // Specify the fields that can be mass assigned
    protected $fillable = [
        'id',             // The user ID who requested the repair
        'repair_status',
        'problem',        // Add the problem field to the fillable array
        'request_date',
        'finish_request', // The finish request date (nullable)
    ];

    /**
     * Define the relationship with the User model.
     */
    public function user()
    {
        // A repair request belongs to a user (one-to-many inverse)
        return $this->belongsTo(User::class, 'id', 'id');
    }
    
}
