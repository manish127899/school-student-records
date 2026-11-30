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
            $table->string('admission_no', 20)->unique();
            $table->string('name', 100);
            $table->string('class_name', 10);
            $table->string('section', 5);
            $table->date('date_of_birth');
            $table->string('guardian_name', 100);
            $table->string('guardian_contact', 15);
            $table->enum('status', [
                'active',
                'inactive',
                'transferred',
                'passed_out'
            ])->default('active');
            $table->timestamps();

            $table->index('class_name');
            $table->index('section');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
