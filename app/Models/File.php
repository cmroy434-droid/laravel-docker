<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $fillable = ['path','original_name','mime_type','size'];
    public function fileable() { return $this->morphTo(); }
}
