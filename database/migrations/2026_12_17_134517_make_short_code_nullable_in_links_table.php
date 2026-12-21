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
        Schema::table('links', function (Blueprint $table) {
            $table->string('short_code', 16)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('links', function (Blueprint $table) {
            $table->string('short_code', 16)->nullable(false)->change();
        });
    }
};
