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
        public function directory()
        {
            return $this->belongsTo(GctfDirectory::class, 'Getf_Directory_id');
        }
}
