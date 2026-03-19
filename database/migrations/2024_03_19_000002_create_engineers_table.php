<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('engineers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->tinyInteger('level')->unsigned()->default(1);
            $table->string('phone');
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('status', ['idle', 'busy'])->default('idle');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('engineers');
    }
};
