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
        Schema::table('gctf__directories', function (Blueprint $table) {
            if (!Schema::hasColumn('gctf__directories', 'deleted_at')) {
                $table->timestamp('deleted_at')->nullable()->after('updated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('gctf__directories', function (Blueprint $table) {
            $table->dropColumn('deleted_at');
        });
    }
};

