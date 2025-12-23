<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gctf__employees', function (Blueprint $table) {
            $table->id('eno');
            $table->string('ename')->unique();
            $table->string('elastname')->nullable();
            $table->unsignedBigInteger('Gctf_Directory_id');
            $table->foreign('Gctf_Directory_id')->references('dno')->on('gctf__directories')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gctf__employees');
    }
};
