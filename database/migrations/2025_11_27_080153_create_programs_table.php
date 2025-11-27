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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('category'); // Accounting or Finance
            $table->string('type'); // Executive, MQA, ACCA, etc.
            $table->string('level'); // Bachelor, Master, PhD, etc.
            $table->string('duration');
            $table->decimal('rating', 3, 1)->default(4.5);
            $table->decimal('price', 10, 2);
            $table->string('instructor');
            $table->string('instructor_company');
            $table->string('instructor_photo')->nullable();
            $table->string('certification');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('content');
            $table->json('learning_outcomes')->nullable();
            $table->boolean('is_hardcoded')->default(false); // To mark hardcoded programs
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
