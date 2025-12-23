<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GctfDirectory extends Model
{
    use SoftDeletes;
    
    protected $table = 'gctf__directories';
    protected $primaryKey = 'dno'; // ← هذا السطر مهم
    protected $fillable = [
        'dname',
        'dfloor', 
        'dbuilding',
        'dmanager',
        'dphone',
        'ddescription',];
    public $incrementing = true; // عمود dno هو auto-increment
    public $timestamps = true;
    
    // العلاقات
    public function employees()
    {
        return $this->hasMany(GctfEmployee::class, 'Getf_Directory_id');
      //  return $this->hasMany(GctfEmployee::class, 'Gctf_Directory_id', 'dno');
    }
}
