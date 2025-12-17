<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    // Table associated with the model
    protected $table = 'tech_status';

    // Primary key of the table
    protected $primaryKey = 'tech_statusid';

    // Mass-assignable attributes
    protected $fillable = [
        'techid', 'status','designation',
    ];

    // Relationship with the Technician model
    public function technician()
    {
        return $this->belongsTo(Technicians::class, 'techid', 'techid');
    }
}
