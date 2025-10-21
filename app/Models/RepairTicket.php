<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class RepairTicket extends Model
{
    protected $fillable = ['repair_request_id', 'user_id', 'status', 'description'];

    public function repairRequest() {
        return $this->belongsTo(RepairRequest::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
