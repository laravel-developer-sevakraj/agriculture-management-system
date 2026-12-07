<?php
namespace App\Http\Controllers\Admin;
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class contact extends Model
{

    protected $table = 'contact_db';
    protected $fillable = [
        'name',
        'email',
        'phonenumber',
        'message',
    ];
}
