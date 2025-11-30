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
        /**
         * We were able to do this change easly because we have no record in the tickets table yet.
         * but if we have we need to additional steps to migrate existing IDs to UUIDs.
         * 1. Add a new UUID column.
         * 2. Populate the new column with UUIDs for existing records (and take care of any foreign keys).
         * 3. Drop the old ID column.
         * 4. Rename the new UUID column to ID.
         */
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('id');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->uuid('id')->primary()->first();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('id');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->id()->first();
        });
    }
};
