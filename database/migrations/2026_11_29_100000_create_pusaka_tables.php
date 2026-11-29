<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('SMP NEGERI 1 PUSAKA');
            $table->string('npsn', 20)->default('10801234');
            $table->text('address')->default('Jl. Pendidikan No. 45, Kompleks Pendidikan');
            $table->string('subdistrict')->default('Sukamaju');
            $table->string('regency')->default('Kota Nusantara');
            $table->string('province')->default('Jawa Barat');
            $table->string('postal_code', 10)->default('40123');
            $table->string('phone', 30)->default('(022) 7654321');
            $table->string('email', 100)->default('info@smpn1pusaka.sch.id');
            $table->string('website', 100)->default('https://smpn1pusaka.sch.id');
            $table->string('principal_name')->default('Drs. H. Ahmad Sanusi, M.Pd.');
            $table->string('principal_nip', 30)->default('19720510 199803 1 002');
            $table->string('committee_leader_name')->default('Siti Rahmawati, S.Pd., M.Si.');
            $table->string('committee_leader_nip', 30)->default('19840815 200902 2 005');
            $table->string('logo_url')->nullable();
            $table->timestamps();
        });

        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name')->default('Asesmen Sumatif Akhir Semester (ASAS)');
            $table->string('academic_year', 20)->default('2026/2027');
            $table->string('semester', 10)->default('Ganjil');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('code', 20); // e.g. R-01
            $table->string('name', 100); // e.g. Ruang 01
            $table->integer('capacity')->default(20);
            $table->integer('columns_count')->default(4); // Baris/kolom meja
            $table->string('location_description')->nullable();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('nis', 30);
            $table->string('nisn', 30)->index();
            $table->string('name');
            $table->enum('gender', ['L', 'P'])->default('L');
            $table->string('class_name', 30)->index(); // e.g. VII-A, VIII-B
            $table->string('photo_url')->nullable();
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->timestamps();
        });

        Schema::create('proctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name');
            $table->string('nip', 40)->nullable();
            $table->string('subject', 100)->nullable();
            $table->string('phone', 30)->nullable();
            $table->enum('role', ['pengawas', 'panitia', 'proktor', 'teknisi'])->default('pengawas');
            $table->timestamps();
        });

        Schema::create('exam_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('assessments')->cascadeOnDelete();
            $table->date('exam_date');
            $table->integer('session_number')->default(1);
            $table->string('time_start', 10)->default('07:30');
            $table->string('time_end', 10)->default('09:30');
            $table->string('subject_name');
            $table->string('class_level', 30)->default('Semua');
            $table->timestamps();
        });

        Schema::create('seat_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('assessments')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->integer('seat_number'); // 1, 2, 3..
            $table->integer('session_number')->default(1);
            $table->string('exam_number', 50)->index(); // No Peserta e.g. 01-07-001
            $table->timestamps();

            $table->unique(['assessment_id', 'room_id', 'seat_number', 'session_number'], 'unique_seat_in_room');
            $table->unique(['assessment_id', 'student_id'], 'unique_student_in_assessment');
        });

        Schema::create('proctor_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('assessments')->cascadeOnDelete();
            $table->foreignId('exam_schedule_id')->constrained('exam_schedules')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->foreignId('proctor_id')->constrained('proctors')->cascadeOnDelete();
            $table->string('duty_role', 50)->default('Pengawas Utama'); // e.g. Pengawas 1, Pengawas 2
            $table->timestamps();

            $table->unique(['exam_schedule_id', 'room_id', 'duty_role'], 'unique_schedule_room_duty');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proctor_assignments');
        Schema::dropIfExists('seat_allocations');
        Schema::dropIfExists('exam_schedules');
        Schema::dropIfExists('proctors');
        Schema::dropIfExists('students');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('assessments');
        Schema::dropIfExists('schools');
    }
};
