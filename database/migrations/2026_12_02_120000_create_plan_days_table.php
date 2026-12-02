<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_days', function (Blueprint $table) {
            $table->id();
            $table->string('plan_name');
            $table->date('due_on')->nullable();
            $table->string('chapters');
            $table->unsignedInteger('day_no')->default(0);
            $table->boolean('read_done')->default(false);
            $table->string('reader');
            $table->text('margin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_days');
    }
};
