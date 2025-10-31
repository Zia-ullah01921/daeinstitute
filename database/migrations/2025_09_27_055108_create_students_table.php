<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('roll_no')->nullable(); // ✅ Add here
              $table->string('year');
            $table->string('name');
            $table->string('father_name');
            $table->string('reg_no');
            $table->string('session');
            $table->string('diploma');
            $table->string('conduct_at');
            $table->string('photo')->nullable();
            $table->integer('total_obt');
            $table->integer('total_marks');
            $table->integer('percentage');
            $table->string('grade');
            $table->date('issue_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};