<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persons', function (Blueprint $table) {
            $table->id();
            $table->string('title', 30)->nullable();
            $table->string('first_name')->index();
            $table->string('middle_name')->nullable()->index();
            $table->string('last_name')->index();
            $table->enum('gender', ['male', 'female', 'other'])->index();
            $table->date('date_of_birth')->nullable()->index();
            $table->date('date_of_death')->nullable()->index();
            $table->string('place_of_birth')->nullable()->index();
            $table->string('nationality')->nullable()->index();
            $table->string('state')->nullable()->index();
            $table->string('lga')->nullable()->index();
            $table->string('village')->nullable()->index();
            $table->text('home_address')->nullable();
            $table->text('current_address')->nullable();
            $table->string('occupation')->nullable()->index();
            $table->string('company')->nullable();
            $table->string('phone', 30)->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->string('religion')->nullable()->index();
            $table->string('tribe')->nullable()->index();
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed', 'separated'])->default('single')->index();
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->nullable();
            $table->enum('genotype', ['AA', 'AS', 'SS', 'AC', 'SC'])->nullable();
            $table->longText('biography')->nullable();
            $table->string('passport')->nullable();
            $table->foreignId('father_id')->nullable()->constrained('persons')->nullOnDelete();
            $table->foreignId('mother_id')->nullable()->constrained('persons')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['alive', 'dead', 'unknown'])->default('alive')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['first_name', 'last_name']);
            $table->index(['father_id', 'mother_id']);
        });

        Schema::create('husbands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->unique()->constrained('persons')->cascadeOnDelete();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->timestamps();
        });

        Schema::create('wives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->unique()->constrained('persons')->cascadeOnDelete();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->timestamps();
        });

        Schema::create('marriages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('husband_id')->constrained('husbands')->cascadeOnDelete();
            $table->foreignId('wife_id')->constrained('wives')->cascadeOnDelete();
            $table->enum('marriage_type', ['traditional', 'court', 'religious', 'customary'])->index();
            $table->enum('status', ['in_marriage', 'in_divorce', 'widowed'])->default('in_marriage')->index();
            $table->date('marriage_date')->nullable()->index();
            $table->string('marriage_place')->nullable()->index();
            $table->date('divorce_date')->nullable()->index();
            $table->decimal('dowry', 12, 2)->nullable();
            $table->string('marriage_certificate')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['husband_id', 'wife_id']);
        });

        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marriage_id')->constrained('marriages')->cascadeOnDelete();
            $table->foreignId('person_id')->unique()->constrained('persons')->cascadeOnDelete();
            $table->boolean('wedlock')->default(true)->index();
            $table->unsignedSmallInteger('birth_order')->nullable()->index();
            $table->boolean('adopted')->default(false)->index();
            $table->enum('status', ['alive', 'dead'])->default('alive')->index();
            $table->timestamps();

            $table->index(['marriage_id', 'birth_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('children');
        Schema::dropIfExists('marriages');
        Schema::dropIfExists('wives');
        Schema::dropIfExists('husbands');
        Schema::dropIfExists('persons');
    }
};
