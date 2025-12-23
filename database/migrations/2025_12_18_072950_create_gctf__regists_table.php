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
        Schema::create('gctf__regists', function (Blueprint $table) {
            $table->id('id');
    
            $table->unsignedBigInteger('Gp_id');
            $table->unsignedBigInteger('Gd_id'); // مرة واحدة فقط!
            
            $table->string('emp')->nullable();
            $table->dateTime('attin')->nullable();
            $table->dateTime('attout')->nullable();
            
            $table->timestamps();
           
           /*$table->foreign('Gctf_Person_id')
                  ->references('sno')
                  ->on('gctf__people')
                  ->onDelete('cascade');
            
            $table->foreign('Gctf_Directory_id')
                  ->references('dno')
                  ->on('gctf__directories')
                  ->onDelete('cascade');*/
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gctf__regists');
    }
};
