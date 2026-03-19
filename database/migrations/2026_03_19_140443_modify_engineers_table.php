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
        Schema::table('engineers', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->after('id');
            $table->dropUnique('engineers_account_unique');
            $table->dropColumn('account');
            $table->dropColumn('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('engineers', function (Blueprint $table) {
            $table->string('account')->unique()->after('contact_info');
            $table->string('password')->after('account');
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
