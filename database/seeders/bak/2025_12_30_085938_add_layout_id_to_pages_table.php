<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

Schema::table('pages', function (Blueprint $table) {
    if (!Schema::hasColumn('pages', 'created_by')) {
        $table->unsignedBigInteger('created_by')->nullable()->after('content');
    }

    if (!Schema::hasColumn('pages', 'layout_id')) {
        $table->foreignId('layout_id')
            ->nullable()
            ->after('content')
            ->constrained('layouts')
            ->nullOnDelete();
    }
});
