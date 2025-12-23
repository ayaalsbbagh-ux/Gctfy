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
        Schema::create('gctf__people', function (Blueprint $table) {
            $table->id('sno');
            $table->string('name',100)->unique();
            $table->string('fathername',100);
            $table->string('mothername',100);
            $table->string('lastname',100)->nullable();
            $table->string('nationnumber',20)->unique();
            $table->string('phonenumber',15)->nullable();
            $table->text('address',50)->nullable();
            $table->string('nation')->nullable();
            $table->index(['name', 'fathername']);
            $table->index('nationnumber');
            $table->index('phonenumber');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gctf__people');
    }
};
