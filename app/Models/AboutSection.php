<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class AboutSection extends Model
{
     protected $fillable =[
        'image',
        'sub_heading',
        'heading',
        'description',
        'description_two',
        
     ];
}
