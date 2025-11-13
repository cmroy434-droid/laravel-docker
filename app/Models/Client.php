<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $fillable = ['name','email','phone','company','address'];
    public function leads() { return $this->hasMany(Lead::class); }
    public function activities() { return $this->hasMany(Activity::class); }
    public function files() { return $this->morphMany(File::class, 'fileable'); }
}
