<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // content column already exists
            // no changes needed here
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            //
        });
    }
};
