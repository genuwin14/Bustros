<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    use HasFactory;

    // Specify the table name if it's not the default 'payments'
    protected $table = 'payments';

    // Specify the primary key if it's not 'id'
    protected $primaryKey = 'paymentsid';

    // Define the fields that can be mass-assigned
    protected $fillable = ['price', 'date_of_payment', 'planid', 'user_id'];

    // If you want to disable the default timestamp fields (created_at, updated_at)
    // public $timestamps = true;

    // Define the relationship to the Plan model
    public function plan()
    {
        return $this->belongsTo(Plan::class, 'planid', 'planid');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // Specify 'user_id' as the foreign key
    }

}
