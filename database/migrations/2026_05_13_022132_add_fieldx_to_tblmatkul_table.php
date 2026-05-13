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
        Schema::table('tblmatkul', function (Blueprint $table) {
            $table->string('pakailab')->after('sks');
            $table->string('jeniskelas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tblmatkul', function (Blueprint $table) {
            //
        });
    }
};
