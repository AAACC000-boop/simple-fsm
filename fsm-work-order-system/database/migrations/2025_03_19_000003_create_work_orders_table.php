<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->foreignId('customer_id')->constrained('customers');
            $table->tinyInteger('required_level')->comment('所需工程师等级 1-5');
            $table->foreignId('engineer_id')->nullable()->constrained('engineers');
            $table->enum('status', ['pending', 'processing', 'completed'])->default('pending')->comment('待接单/处理中/已完成');
            $table->timestamp('started_at')->nullable()->comment('开始时间');
            $table->timestamp('completed_at')->nullable()->comment('完成时间');
            $table->text('solution')->nullable()->comment('处理方案');
            $table->integer('work_duration')->nullable()->comment('工作用时(分钟)');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};
