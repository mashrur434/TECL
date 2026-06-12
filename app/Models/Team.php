<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['image', 'name',  'designation','member_id'];

       public function member()
{
    return $this->belongsTo(Member::class,'member_id');
}

   
    
 



}
