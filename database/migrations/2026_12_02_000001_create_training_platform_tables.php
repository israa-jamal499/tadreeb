<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['student', 'company', 'supervisor', 'admin'])->default('student')->after('password');
            $table->string('university_id', 20)->nullable()->unique()->after('role'); // رقم الطالب أو الموظف
            $table->string('major')->nullable()->after('university_id');
            $table->string('phone', 30)->nullable()->after('major');
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('field');                 // مجال عمل الشركة
            $table->string('city')->default('غزة');
            $table->text('description')->nullable();
            $table->string('contact_person')->nullable(); // المشرف الميداني
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });

        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('major');                 // التخصص المطلوب
            $table->unsignedSmallInteger('seats')->default(1);
            $table->unsignedSmallInteger('hours_required')->default(120);
            $table->date('start_date');
            $table->date('deadline');
            $table->boolean('is_open')->default(true);
            $table->timestamps();
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->text('note')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected', 'withdrawn'])->default('pending');
            $table->timestamps();
            $table->unique(['opportunity_id', 'student_id']);
        });

        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('hours_required')->default(120);
            $table->enum('status', ['active', 'completed'])->default('active');
            $table->unsignedTinyInteger('company_score')->nullable();     // من 40
            $table->text('company_comment')->nullable();
            $table->unsignedTinyInteger('supervisor_score')->nullable();  // من 60
            $table->text('supervisor_comment')->nullable();
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->decimal('hours', 4, 1);
            $table->text('tasks');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
            $table->unique(['training_id', 'date']);
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('week');
            $table->text('content');
            $table->string('file')->nullable();
            $table->text('feedback')->nullable();
            $table->unsignedTinyInteger('grade')->nullable(); // من 10
            $table->timestamps();
            $table->unique(['training_id', 'week']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('body')->nullable();
            $table->string('link')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['notices', 'messages', 'reports', 'attendances', 'trainings', 'applications', 'opportunities', 'companies'] as $t) {
            Schema::dropIfExists($t);
        }
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['role', 'university_id', 'major', 'phone']));
    }
};
