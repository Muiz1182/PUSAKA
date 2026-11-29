<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\ExamSchedule;
use App\Models\Proctor;
use App\Models\Room;
use App\Models\School;
use App\Models\Student;
use App\Services\DistributionEngine;
use App\Services\ProctorScheduleEngine;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Sekolah
        $school = School::create([
            'name' => 'SMP NEGERI 1 PUSAKA',
            'npsn' => '20108976',
            'address' => 'Jl. Bhayangkara No. 12, Kelurahan Pasir Impun',
            'subdistrict' => 'Mandalajati',
            'regency' => 'Kota Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40195',
            'phone' => '(022) 7208945',
            'email' => 'admin@smpn1pusaka.sch.id',
            'website' => 'https://smpn1pusaka.sch.id',
            'principal_name' => 'Dr. H. Bambang Suryono, M.Pd.',
            'principal_nip' => '19680312 199303 1 005',
            'committee_leader_name' => 'Dra. Hj. Nurjanah, M.M.Pd.',
            'committee_leader_nip' => '19750918 200212 2 003',
            'logo_url' => null,
        ]);

        // 2. Data Asesmen
        $assessment = Assessment::create([
            'school_id' => $school->id,
            'name' => 'Asesmen Sumatif Akhir Semester (ASAS) Ganjil',
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-05',
            'is_active' => true,
        ]);

        // 3. Data Ruangan (5 Ruang x 20 Meja = 100 Kapasitas)
        $roomsData = [
            ['code' => 'R-01', 'name' => 'Ruang 01 (Gedung A Lantai 1)', 'capacity' => 20, 'columns_count' => 4],
            ['code' => 'R-02', 'name' => 'Ruang 02 (Gedung A Lantai 1)', 'capacity' => 20, 'columns_count' => 4],
            ['code' => 'R-03', 'name' => 'Ruang 03 (Gedung A Lantai 2)', 'capacity' => 20, 'columns_count' => 4],
            ['code' => 'R-04', 'name' => 'Ruang 04 (Gedung B Lantai 1)', 'capacity' => 20, 'columns_count' => 4],
            ['code' => 'R-05', 'name' => 'Ruang 05 (Lab Komputer 1)', 'capacity' => 20, 'columns_count' => 4],
        ];

        foreach ($roomsData as $r) {
            Room::create(array_merge($r, ['school_id' => $school->id]));
        }

        // 4. Data Guru / Pengawas Ujian
        $proctorsData = [
            ['name' => 'Ahmad Fauzi, S.Pd.', 'nip' => '19810415 200604 1 012', 'subject' => 'Matematika', 'role' => 'pengawas'],
            ['name' => 'Rina Marlina, M.Pd.', 'nip' => '19850220 200903 2 008', 'subject' => 'Bahasa Indonesia', 'role' => 'pengawas'],
            ['name' => 'Budi Santoso, S.Si.', 'nip' => '19790812 200501 1 007', 'subject' => 'IPA', 'role' => 'pengawas'],
            ['name' => 'Dewi Sartika, S.Pd.', 'nip' => '19871103 201101 2 015', 'subject' => 'Bahasa Inggris', 'role' => 'pengawas'],
            ['name' => 'Eko Prasetyo, S.Sos.', 'nip' => '19830625 200801 1 011', 'subject' => 'IPS', 'role' => 'pengawas'],
            ['name' => 'Fitriani, S.Pd.I.', 'nip' => '19880914 201403 2 004', 'subject' => 'Pendidikan Agama Islam', 'role' => 'pengawas'],
            ['name' => 'Gunawan Wibowo, S.Pd.', 'nip' => '19820130 200701 1 009', 'subject' => 'Pendidikan Pancasila', 'role' => 'pengawas'],
            ['name' => 'Heni Puspitasari, S.Pd.', 'nip' => '19890719 201502 2 006', 'subject' => 'Informatika', 'role' => 'pengawas'],
            ['name' => 'Irfan Hakim, S.Or.', 'nip' => '19860322 201001 1 014', 'subject' => 'PJOK', 'role' => 'pengawas'],
            ['name' => 'Joko Triyono, S.Sn.', 'nip' => '19781210 200312 1 003', 'subject' => 'Seni Budaya', 'role' => 'pengawas'],
            ['name' => 'Kartika Sari, S.Pd.', 'nip' => '19910508 201801 2 007', 'subject' => 'Prakarya', 'role' => 'pengawas'],
            ['name' => 'Lutfi Zulkarnain, S.Kom.', 'nip' => '19930817 201903 1 008', 'subject' => 'Teknisi / Proktor', 'role' => 'proktor'],
        ];

        foreach ($proctorsData as $idx => $p) {
            Proctor::create(array_merge($p, [
                'school_id' => $school->id,
                'code' => sprintf('%02d', $idx + 1),
                'phone' => '0812' . rand(10000000, 99999999),
            ]));
        }

        // 5. Data Siswa (100 Siswa: Kelas VII-A, VII-B, VII-C, VIII-A, VIII-B)
        $classes = ['VII-A', 'VII-B', 'VII-C', 'VIII-A', 'VIII-B'];
        $indonesianFirstNamesL = ['Aditya', 'Bayu', 'Candra', 'Dimas', 'Fajar', 'Galih', 'Hafiz', 'Ihsan', 'Kevin', 'Mahendra', 'Naufal', 'Pratama', 'Rafi', 'Satria', 'Teguh', 'Wahyu', 'Yusuf', 'Zacky', 'Bintang', 'Arya'];
        $indonesianFirstNamesP = ['Aisyah', 'Bella', 'Citra', 'Dinda', 'Elsa', 'Farah', 'Gita', 'Hani', 'Indah', 'Jasmine', 'Kirana', 'Lestari', 'Melani', 'Nabila', 'Putri', 'Rania', 'Salsabila', 'Tiara', 'Wulan', 'Zahra'];
        $lastNames = ['Kusuma', 'Saputra', 'Ramadhan', 'Wijaya', 'Hidayat', 'Pradana', 'Utami', 'Lestari', 'Permata', 'Santoso', 'Nugroho', 'Prabowo', 'Wulandari', 'Anggraini', 'Firmansyah'];

        $nisCounter = 2425001;
        $nisnCounter = 3108920001;

        foreach ($classes as $classIndex => $className) {
            for ($i = 0; $i < 20; $i++) {
                $gender = ($i % 2 === 0) ? 'L' : 'P';
                $firstName = ($gender === 'L') ? $indonesianFirstNamesL[$i % count($indonesianFirstNamesL)] : $indonesianFirstNamesP[$i % count($indonesianFirstNamesP)];
                $lastName = $lastNames[($classIndex * 4 + $i) % count($lastNames)];
                $fullName = $firstName . ' ' . $lastName;

                Student::create([
                    'school_id' => $school->id,
                    'nis' => (string) $nisCounter++,
                    'nisn' => (string) $nisnCounter++,
                    'name' => $fullName,
                    'gender' => $gender,
                    'class_name' => $className,
                    'birth_place' => 'Bandung',
                    'birth_date' => '2012-' . sprintf('%02d', ($i % 12) + 1) . '-' . sprintf('%02d', ($i % 28) + 1),
                ]);
            }
        }

        // 6. Data Jadwal Ujian
        $schedulesData = [
            ['exam_date' => '2026-12-01', 'session_number' => 1, 'time_start' => '07:30', 'time_end' => '09:30', 'subject_name' => 'Bahasa Indonesia'],
            ['exam_date' => '2026-12-01', 'session_number' => 2, 'time_start' => '10:00', 'time_end' => '11:30', 'subject_name' => 'Pendidikan Agama Islam & BP'],
            ['exam_date' => '2026-12-02', 'session_number' => 1, 'time_start' => '07:30', 'time_end' => '09:30', 'subject_name' => 'Matematika'],
            ['exam_date' => '2026-12-02', 'session_number' => 2, 'time_start' => '10:00', 'time_end' => '11:30', 'subject_name' => 'Pendidikan Pancasila'],
            ['exam_date' => '2026-12-03', 'session_number' => 1, 'time_start' => '07:30', 'time_end' => '09:30', 'subject_name' => 'Ilmu Pengetahuan Alam (IPA)'],
            ['exam_date' => '2026-12-04', 'session_number' => 1, 'time_start' => '07:30', 'time_end' => '09:30', 'subject_name' => 'Bahasa Inggris'],
        ];

        foreach ($schedulesData as $s) {
            ExamSchedule::create(array_merge($s, [
                'assessment_id' => $assessment->id,
                'class_level' => 'Semua',
            ]));
        }

        // 7. Jalankan Otomasi Engine Alokasi Kursi (Campur Silang Antar Kelas)
        $distributionEngine = new DistributionEngine();
        $distributionEngine->allocate($assessment, 'interleaved_class');

        // 8. Jalankan Otomasi Engine Penugasan Pengawas Ujian
        $proctorEngine = new ProctorScheduleEngine();
        $proctorEngine->generate($assessment);
    }
}
