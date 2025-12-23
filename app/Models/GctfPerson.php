<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GctfPerson extends Model
{
    protected $table = 'getf_people';
    
    protected $fillable = [
        'sno', 'name', 'fathername', 'mothername', 
        'lastname', 'nationnumber', 'phonenumber', 
        'address', 'nation'
    ];
    public function people()
    {
        return $this->hasMany(GctfPerson::class, 'employee_id');  
    }
}
