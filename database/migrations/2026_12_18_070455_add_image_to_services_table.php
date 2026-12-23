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
        Schema::table('services', function (Blueprint $table) {
            $table->json('name')->change();
            $table->json('description')->change();
            $table->string('image')->nullable()->after('description');
            $table->string('image_icon')->nullable()->after('image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('name')->change();
            $table->string('description')->change();
            $table->dropColumn('image');
            $table->dropColumn('image_icon');
        });
    }
};
