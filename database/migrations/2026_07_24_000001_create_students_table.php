<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 120);
            $table->string('phone', 25);
            $table->string('address');
            $table->string('education', 80);
            $table->string('programming_language', 80);
            $table->enum('status', ['registered', 'tested', 'passed', 'failed'])->default('registered');
            $table->unsignedTinyInteger('score')->nullable();
            $table->date('test_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
