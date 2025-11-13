<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;
    protected $fillable = ['client_id','assigned_to','stage','notes'];
    public function client() { return $this->belongsTo(Client::class); }
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to'); }
}
