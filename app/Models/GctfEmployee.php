<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GctfEmployee extends Model
{
    protected $table = 'gctf__employees';
    protected $primaryKey = 'eno';
    protected $fillable = [
        'ename',
        'elastname',];
        public function employees()
        {
            return $this->hasMany(GctfEmployee::class, 'Getf_Directory_id');
          //  return $this->hasMany(GctfEmployee::class, 'Gctf_Directory_id', 'dno');
        }
       
}
