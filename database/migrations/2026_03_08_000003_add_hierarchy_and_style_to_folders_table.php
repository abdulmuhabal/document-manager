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
        Schema::table('folders', function (Blueprint $table) {
            $table->foreignId('parent_id')
                ->nullable()
                ->after('user_id')
                ->constrained('folders')
                ->cascadeOnDelete();
            $table->string('icon', 32)->default('folder')->after('name');
            $table->string('color', 32)->default('sky')->after('icon');

            $table->dropUnique('folders_user_id_name_unique');
            $table->unique(['user_id', 'parent_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('folders', function (Blueprint $table) {
            $table->dropUnique('folders_user_id_parent_id_name_unique');
            $table->unique(['user_id', 'name']);
            $table->dropConstrainedForeignId('parent_id');
            $table->dropColumn(['icon', 'color']);
        });
    }
};
