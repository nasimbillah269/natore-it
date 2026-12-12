<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    //
    
    
    public function portfolioCtgs(){
        return $this->hasMany(post_catagory::class,'post_id')->where('type',1)->orderBy('shorting','asc');
    }
    
    
}
