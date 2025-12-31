<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (!Schema::hasColumn('pages', 'layout_id')) {
                $table->foreignId('layout_id')
                    ->nullable()
                    ->constrained('layouts')
                    ->nullOnDelete()
                    ->after('id');
            }

            if (!Schema::hasColumn('pages', 'created_by')) {
                $table->unsignedBigInteger('created_by')->default(0)->after('content');
            }

            if (!Schema::hasColumn('pages', 'content')) {
                $table->longText('content')->nullable()->after('title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            if (Schema::hasColumn('pages', 'layout_id')) {
                $table->dropForeign(['layout_id']);
                $table->dropColumn('layout_id');
            }
            if (Schema::hasColumn('pages', 'created_by')) {
                $table->dropColumn('created_by');
            }
            if (Schema::hasColumn('pages', 'content')) {
                $table->dropColumn('content');
            }
        });
    }
};
