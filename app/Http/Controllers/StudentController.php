<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\School;
use App\Models\SeatAllocation;
use App\Models\Student;
use App\Services\DistributionEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentController extends Controller
{
    protected function getActiveContext()
    {
        $school = School::firstOrCreate([], [
            'name' => 'SMP NEGERI 9 PROBOLINGGO',
            'npsn' => '20566374',
            'principal_name' => 'HENNY PURWATI, S.Si',
            'principal_nip' => '1987103020060402032',
        ]);

        $assessment = Assessment::firstOrCreate(
            ['school_id' => $school->id, 'is_active' => true],
            [
                'name' => 'Asesmen Sumatif Akhir Semester (ASAS) Ganjil',
                'academic_year' => '2026/2027',
                'semester' => 'Ganjil',
            ]
        );

        return [$school, $assessment];
    }

    public function index(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $query = Student::where('school_id', $school->id);

        if ($request->filled('class_name')) {
            $query->where('class_name', $request->class_name);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('class_name')->orderBy('name')->paginate(30)->withQueryString();
        $classes = Student::where('school_id', $school->id)->distinct()->pluck('class_name')->sort();
        $totalStudents = Student::where('school_id', $school->id)->count();
        $allocatedStudents = SeatAllocation::where('assessment_id', $assessment->id)->count();

        return view('dashboard.students', compact('school', 'assessment', 'students', 'classes', 'totalStudents', 'allocatedStudents'));
    }

    /**
     * Import Cepat dengan Copy-Paste teks dari Excel / Google Sheets
     */
    public function importPaste(Request $request, DistributionEngine $engine)
    {
        $request->validate([
            'raw_data' => 'required|string',
            'default_class' => 'nullable|string|max:30',
        ]);

        [$school, $assessment] = $this->getActiveContext();

        $rawData = trim($request->raw_data);
        $lines = preg_split("/\r\n|\n|\r/", $rawData);

        $imported = 0;
        $defaultClass = $request->input('default_class', 'VII A');

        DB::beginTransaction();
        try {
            // Dapatkan nomor urut counter awal untuk NIS jika kosong
            $lastNis = Student::where('school_id', $school->id)->max('id') ?: 0;
            $counter = 2425001 + $lastNis;

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) {
                    continue;
                }

                // Deteksi pembatas kolom: Tab (\t) dari Excel, Titik Koma (;), atau Koma (,)
                if (str_contains($line, "\t")) {
                    $cols = explode("\t", $line);
                } elseif (str_contains($line, ";")) {
                    $cols = str_getcsv($line, ";");
                } else {
                    $cols = str_getcsv($line, ",");
                }

                // Bersihkan setiap kolom dari spasi berlebih
                $cols = array_map(fn($c) => trim($c, " \t\n\r\0\x0B\"'"), $cols);

                // Lewati jika ini adalah baris header (misal mengandung kata "nama", "nis", "kelas")
                $firstRowCheck = strtolower(implode(' ', $cols));
                if (str_contains($firstRowCheck, 'nama') && (str_contains($firstRowCheck, 'nis') || str_contains($firstRowCheck, 'kelas'))) {
                    continue;
                }

                $parsed = $this->parseColumns($cols, $defaultClass, $counter);
                if (!$parsed || empty($parsed['name'])) {
                    continue;
                }

                Student::create([
                    'school_id' => $school->id,
                    'nis' => $parsed['nis'],
                    'nisn' => $parsed['nisn'],
                    'name' => strtoupper($parsed['name']),
                    'gender' => $parsed['gender'],
                    'class_name' => $parsed['class_name'],
                    'room_target' => $parsed['room_target'],
                ]);

                $counter++;
                $imported++;
            }

            // AUTO-SINKRONISASI: Segera alokasikan murid ke ruangan, generate nomor peserta, label meja, kartu, denah
            $distResult = $engine->allocate($assessment, 'interleaved_class');

            DB::commit();

            return redirect()->route('students')->with('success', "Berhasil mengimpor {$imported} murid! Sistem telah otomatis memetakan {$distResult['allocated']} kursi di {$distResult['rooms_used']} ruangan ujian.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses data murid: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Import melalui Upload File (.csv atau .txt)
     */
    public function importFile(Request $request, DistributionEngine $engine)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        [$school, $assessment] = $this->getActiveContext();

        $content = file_get_contents($request->file('file')->getRealPath());
        $lines = preg_split("/\r\n|\n|\r/", $content);

        $imported = 0;
        $counter = 2425001 + (Student::where('school_id', $school->id)->max('id') ?: 0);

        DB::beginTransaction();
        try {
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;

                $cols = str_contains($line, "\t") ? explode("\t", $line) : (str_contains($line, ";") ? str_getcsv($line, ";") : str_getcsv($line, ","));
                $cols = array_map(fn($c) => trim($c, " \t\n\r\0\x0B\"'"), $cols);

                $firstRowCheck = strtolower(implode(' ', $cols));
                if (str_contains($firstRowCheck, 'nama') && (str_contains($firstRowCheck, 'nis') || str_contains($firstRowCheck, 'kelas'))) {
                    continue;
                }

                $parsed = $this->parseColumns($cols, 'VII A', $counter);
                if (!$parsed || empty($parsed['name'])) continue;

                Student::create([
                    'school_id' => $school->id,
                    'nis' => $parsed['nis'],
                    'nisn' => $parsed['nisn'],
                    'name' => strtoupper($parsed['name']),
                    'gender' => $parsed['gender'],
                    'class_name' => $parsed['class_name'],
                    'room_target' => $parsed['room_target'],
                ]);

                $counter++;
                $imported++;
            }

            // AUTO-SINKRONISASI
            $distResult = $engine->allocate($assessment, 'interleaved_class');
            DB::commit();

            return redirect()->route('students')->with('success', "File berhasil diimpor! {$imported} data murid masuk, dan seluruh administrasi ujian otomatis diperbarui.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membaca file: ' . $e->getMessage());
        }
    }

    /**
     * Tambah Murid Baru (Manual Satuan)
     */
    public function store(Request $request, DistributionEngine $engine)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|max:30', // No Peserta
            'class_name' => 'required|string|max:30',
            'room_target' => 'nullable|string|max:50',
            'gender' => 'nullable|in:L,P',
        ]);

        [$school, $assessment] = $this->getActiveContext();

        $nis = trim($request->nis);
        $nisn = $request->nisn ?: $nis;
        $gender = $request->gender ?: 'L';

        Student::create([
            'school_id' => $school->id,
            'nis' => $nis,
            'nisn' => $nisn,
            'name' => strtoupper(trim($request->name)),
            'class_name' => strtoupper(trim($request->class_name)),
            'room_target' => $request->room_target ? trim($request->room_target) : null,
            'gender' => $gender,
        ]);

        // Auto alokasi ulang
        $engine->allocate($assessment, 'interleaved_class');

        return redirect()->route('students')->with('success', "Murid {$request->name} berhasil ditambahkan dan langsung terdata.");
    }

    /**
     * Update Data Murid
     */
    public function update(Request $request, Student $student, DistributionEngine $engine)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|max:30',
            'class_name' => 'required|string|max:30',
            'room_target' => 'nullable|string|max:50',
            'gender' => 'nullable|in:L,P',
        ]);

        [$school, $assessment] = $this->getActiveContext();

        $student->update([
            'name' => strtoupper(trim($request->name)),
            'class_name' => strtoupper(trim($request->class_name)),
            'nis' => trim($request->nis),
            'nisn' => $request->nisn ?: trim($request->nis),
            'room_target' => $request->room_target ? trim($request->room_target) : null,
            'gender' => $request->gender ?: $student->gender,
        ]);

        $engine->allocate($assessment, 'interleaved_class');

        return redirect()->route('students')->with('success', "Data murid {$student->name} berhasil diperbarui.");
    }

    /**
     * Hapus Satu Murid
     */
    public function destroy(Student $student, DistributionEngine $engine)
    {
        [$school, $assessment] = $this->getActiveContext();

        $name = $student->name;
        $student->delete();

        // Auto alokasi ulang jika masih ada murid tersisa
        $engine->allocate($assessment, 'interleaved_class');

        return redirect()->route('students')->with('success', "Data murid {$name} telah dihapus.");
    }

    /**
     * Kosongkan Seluruh Database Siswa (Reset Clean Slate)
     */
    public function resetAll(Request $request, DistributionEngine $engine)
    {
        [$school, $assessment] = $this->getActiveContext();

        DB::transaction(function () use ($school, $assessment) {
            SeatAllocation::where('assessment_id', $assessment->id)->delete();
            Student::where('school_id', $school->id)->delete();
        });

        return redirect()->route('students')->with('success', 'Database murid telah berhasil dikosongkan. Siap untuk input baru.');
    }

    /**
     * Unduh Template CSV untuk Contoh Pengisian (Nama, No Peserta, Kelas, Ruang)
     */
    public function downloadTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_data_murid_pusaka.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Nama', 'No Peserta', 'Kelas', 'Ruang']);
            fputcsv($handle, ['ABDULLAH AL GHAZALI', '7001', 'VII A', 'Ruang 1']);
            fputcsv($handle, ['AISYAH PUTRI KIRANA', '7002', 'VII A', 'Ruang 1']);
            fputcsv($handle, ['BIMA ARYA PRATAMA', '7003', 'VII B', 'Ruang 2']);
            fputcsv($handle, ['CINTA AULIA PERMATA', '7004', 'VII B', 'Ruang 2']);
            fputcsv($handle, ['DIMAS PRASETYA', '7005', 'VII C', 'Ruang 3']);
            fputcsv($handle, ['ELSA RAHMAWATI', '7006', 'VII C', 'Ruang 3']);
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Parser Kolom Cerdas & Fleksibel untuk 4 Kolom: [Nama, No Peserta, Kelas, Ruang]
     */
    protected function parseColumns(array $cols, string $defaultClass, int $counter): ?array
    {
        // Hilangkan elemen yang benar-benar kosong di ujung
        while (count($cols) > 0 && end($cols) === '') {
            array_pop($cols);
        }

        if (empty($cols)) {
            return null;
        }

        // Jika kolom pertama hanya nomor urut (1, 2, 3...) dan total kolom >= 5
        if (count($cols) >= 5 && is_numeric($cols[0]) && (int)$cols[0] < 500 && strlen($cols[0]) <= 3) {
            array_shift($cols); // Buang kolom nomor urut
        }

        $name = '';
        $className = $defaultClass;
        $gender = 'L';
        $noPeserta = (string) $counter;
        $ruang = null;

        $count = count($cols);

        if ($count >= 4) {
            // Cek apakah [No Peserta, Nama, Kelas, Ruang] atau [Nama, No Peserta, Kelas, Ruang]
            if (is_numeric($cols[0]) && !is_numeric($cols[1])) {
                $noPeserta = $cols[0];
                $name = $cols[1];
                $className = !empty($cols[2]) ? $cols[2] : $defaultClass;
                $ruang = !empty($cols[3]) ? $cols[3] : null;
            } else {
                // [Nama, No Peserta, Kelas, Ruang] - Format Standar PUSAKA
                $name = $cols[0];
                $noPeserta = !empty($cols[1]) ? $cols[1] : $noPeserta;
                $className = !empty($cols[2]) ? $cols[2] : $defaultClass;
                $ruang = !empty($cols[3]) ? $cols[3] : null;
            }
        } elseif ($count === 3) {
            // [Nama, No Peserta, Kelas]
            $name = $cols[0];
            $noPeserta = !empty($cols[1]) ? $cols[1] : $noPeserta;
            $className = !empty($cols[2]) ? $cols[2] : $defaultClass;
        } elseif ($count === 2) {
            // [Nama, No Peserta] atau [Nama, Kelas]
            $name = $cols[0];
            if (is_numeric($cols[1])) {
                $noPeserta = $cols[1];
            } else {
                $className = !empty($cols[1]) ? $cols[1] : $defaultClass;
            }
        } else {
            // 1 kolom: [Nama]
            $name = $cols[0];
        }

        // Standardisasi nama kelas: misal VII-A -> VII A
        $className = str_replace('-', ' ', strtoupper(trim($className)));

        return [
            'name' => trim($name),
            'class_name' => $className,
            'room_target' => $ruang ? trim($ruang) : null,
            'gender' => $gender,
            'nis' => trim($noPeserta),
            'nisn' => trim($noPeserta),
        ];
    }

    protected function normalizeGender(string $val): string
    {
        $v = strtoupper(trim($val));
        if (in_array($v, ['P', 'PEREMPUAN', 'WANITA', 'FEMALE', 'F'])) {
            return 'P';
        }
        return 'L';
    }
}
