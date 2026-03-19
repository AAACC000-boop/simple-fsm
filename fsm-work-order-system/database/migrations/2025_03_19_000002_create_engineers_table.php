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
            $table->tinyInteger('level')->comment('工程师等级 1-5');
            $table->string('contact_phone');
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('status', ['idle', 'busy'])->default('idle')->comment('空闲/忙碌');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('engineers');
    }
};
