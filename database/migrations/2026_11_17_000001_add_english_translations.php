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
        Schema::table('topics', function (Blueprint $table) {
            $table->string('name_en')->nullable()->after('name_sr');
            $table->string('description_en')->nullable()->after('description');
        });

        Schema::table('words', function (Blueprint $table) {
            $table->string('english')->nullable()->after('serbian');
        });

        Schema::table('example_sentences', function (Blueprint $table) {
            $table->string('english')->nullable()->after('serbian');
        });

        Schema::table('stories', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title_sr');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stories', fn (Blueprint $table) => $table->dropColumn('title_en'));
        Schema::table('example_sentences', fn (Blueprint $table) => $table->dropColumn('english'));
        Schema::table('words', fn (Blueprint $table) => $table->dropColumn('english'));
        Schema::table('topics', fn (Blueprint $table) => $table->dropColumn(['name_en', 'description_en']));
    }
};
