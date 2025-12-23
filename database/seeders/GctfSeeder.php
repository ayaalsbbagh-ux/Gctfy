<?php

namespace Database\Seeders;

use App\Models\GcttPerson;
use App\Models\GcttEmployee;
use App\Models\GcttDirectory;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GctfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   // database/seeders/GctfSeeder.php
public function run(): void
{
    // أضف أقسام
    GcttDirectory::create([
        'dname' => 'الإدارة العامة',
        'dfloor' => 'الأول'
    ]);
    
    GcttDirectory::create([
        'dname' => 'قسم IT',
        'dfloor' => 'الثاني'
    ]);
    
    // أضف أشخاص
    GcttPerson::create([
        'name' => 'أحمد محمد',
        'fathername' => 'محمد',
        'mothername' => 'فاطمة',
        'nationnumber' => '299010100001',
        'phonenumber' => '0912345678'
    ]);
    
    // أضف موظفين
    GcttEmployee::create([
        'ename' => 'أحمد',
        'elastname' => 'محمد',
        'Gctf_Directory_id' => 1 // مرتبط بالقسم الأول
    ]);
    
    // تشغيل السيدر
    // php artisan db:seed --class=GctfSeeder
}}
