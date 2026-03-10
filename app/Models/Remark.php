<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Remark extends Model
{
    use HasFactory;
    
    protected $fillable=['lead_id','user_id','description','followup_type','followup_date'];
    
    protected $casts = [
          'followup_type' => 'array'
    ];

    public function remark_info()
    {
      return $this->hasOne(ContactUS::class,'id','lead_id');
    }
    
}
