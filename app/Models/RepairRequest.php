<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepairRequest extends Model
{
    protected $fillable = [
        'listing_id',
        'user_id',
        'status',
        'description',
    ];

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tickets()
    {
        return $this->hasMany(RepairTicket::class);
    }

    public function repairTicket() {
        return $this->hasOne(RepairTicket::class);
    }
}
