<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\ExamSchedule;
use App\Models\Proctor;
use App\Models\ProctorAssignment;
use App\Models\School;
use App\Services\ProctorScheduleEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProctorController extends Controller
{
    protected function getActiveContext()
    {
        $school = School::firstOrFail();
        $assessment = Assessment::where('school_id', $school->id)->where('is_active', true)->firstOrFail();
        return [$school, $assessment];
    }

    public function index()
    {
        [$school, $assessment] = $this->getActiveContext();

        $proctors = Proctor::where('school_id', $school->id)
            ->withCount(['assignments' => function ($q) use ($assessment) {
                $q->where('assessment_id', $assessment->id);
            }])
            ->orderBy('name')
            ->get();

        $schedules = ExamSchedule::where('assessment_id', $assessment->id)
            ->with(['assignments.proctor', 'assignments.room'])
            ->orderBy('exam_date')
            ->orderBy('session_number')
            ->get();

        return view('dashboard.proctors', compact('school', 'assessment', 'proctors', 'schedules'));
    }

    /**
     * Export Data Pengawas & Jadwal Penugasan ke Excel (.xls atau .csv)
     */
    public function exportExcel(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $proctors = Proctor::where('school_id', $school->id)
            ->withCount(['assignments' => function ($q) use ($assessment) {
                $q->where('assessment_id', $assessment->id);
            }])
            ->orderByRaw('CAST(code AS INTEGER) ASC, code ASC, name ASC')
            ->get();

        $schedules = ExamSchedule::where('assessment_id', $assessment->id)
            ->with(['assignments.proctor', 'assignments.room'])
            ->orderBy('exam_date')
            ->orderBy('session_number')
            ->get();

        // Ambil seluruh alokasi tugas pengawas yang telah ter-rolling
        $assignments = ProctorAssignment::where('assessment_id', $assessment->id)
            ->with(['proctor', 'room', 'schedule'])
            ->get()
            ->sortBy(function ($item) {
                return sprintf(
                    '%s-%02d-%s',
                    $item->schedule?->exam_date?->format('Ymd') ?? '99999999',
                    $item->schedule?->session_number ?? 0,
                    $item->room?->code ?? 'ZZ'
                );
            })->values();

        // Jika opsi CSV dipilih
        if ($request->get('format') === 'csv') {
            $filename = "data_pengawas_" . date('Ymd_His') . ".csv";
            return response()->stream(function () use ($proctors) {
                $handle = fopen('php://output', 'w');
                fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM
                fputcsv($handle, ['No', 'Kode', 'Nama Guru / Pengawas', 'NIP', 'Jabatan', 'Jumlah Tugas']);
                foreach ($proctors as $idx => $p) {
                    fputcsv($handle, [
                        $idx + 1,
                        $p->code ?? sprintf('%02d', $idx + 1),
                        $p->name,
                        !empty($p->nip) ? (string) $p->nip : '-',
                        ucfirst($p->role),
                        $p->assignments_count . ' Tugas',
                    ]);
                }
                fclose($handle);
            }, 200, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ]);
        }

        // Format Excel Standar Berformat (.xls yang didukung langsung Excel & Google Sheets)
        $cleanSchool = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($school->name));
        $filename = "rekap_pengawas_dan_jadwal_{$cleanSchool}_" . date('Ymd_His') . ".xls";

        return response()->streamDownload(function () use ($school, $assessment, $proctors, $schedules, $assignments) {
            echo view('exports.proctors-excel', compact('school', 'assessment', 'proctors', 'schedules', 'assignments'))->render();
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Tambah Pengawas Satuan
     */
    public function store(Request $request)
    {
        [$school] = $this->getActiveContext();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:20',
            'nip' => 'nullable|string|max:40',
            'subject' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:pengawas,panitia,proktor,teknisi',
        ]);

        $validated['school_id'] = $school->id;
        $validated['name'] = trim($validated['name']);

        if (empty($validated['code'])) {
            $count = Proctor::where('school_id', $school->id)->count();
            $validated['code'] = sprintf('%02d', $count + 1);
        } else {
            $validated['code'] = trim($validated['code']);
            if (is_numeric($validated['code']) && strlen($validated['code']) === 1) {
                $validated['code'] = sprintf('%02d', (int)$validated['code']);
            }
        }

        Proctor::create($validated);

        return redirect()->route('proctors')->with('success', "Guru/Pengawas [{$validated['code']}] {$validated['name']} berhasil ditambahkan.");
    }

    /**
     * Download Template File Excel / CSV untuk Import Pengawas
     * Format: No, Nama Lengkap, NIP, Jabatan, Kode
     */
    public function downloadTemplate(Request $request)
    {
        $filename = "template_import_pengawas.csv";

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM agar Excel Windows langsung membaca dengan rapi

            fputcsv($handle, ['No', 'Nama Lengkap', 'NIP', 'Jabatan', 'Kode']);
            fputcsv($handle, ['1', 'Drs. H. Bambang Sudarsono, M.Pd.', '19680512 199403 1 005', 'Pengawas', '01']);
            fputcsv($handle, ['2', 'Siti Nurhaliza, S.Pd.', '19820718 200801 2 014', 'Pengawas', '02']);
            fputcsv($handle, ['3', 'Ahmad Fauzi, S.Si.', '19850422 201001 1 019', 'Pengawas', '03']);
            fputcsv($handle, ['4', 'Dewi Anggraini, S.Pd.', '19891103 201502 2 006', 'Pengawas', '04']);
            fputcsv($handle, ['5', 'Rahmat Hidayat, S.Kom.', '19940215 202012 1 008', 'Proktor', '05']);
            fputcsv($handle, ['6', 'Eko Prasetyo, S.Sos.', '19790610 200501 1 009', 'Panitia', '06']);

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Import Pengawas dari Upload File (.xlsx, .xls, .csv, .txt)
     */
    public function importFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // max 10MB
        ]);

        [$school] = $this->getActiveContext();
        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $realPath = $file->getRealPath();

        $rows = [];

        try {
            if ($extension === 'xlsx') {
                $rows = $this->parseXlsxFile($realPath);
            } else {
                $rows = $this->parseDelimitedFile($realPath);
            }

            if (empty($rows)) {
                return back()->with('error', 'File kosong atau format baris data tidak terdeteksi.');
            }

            $imported = $this->processProctorRows($rows, $school);

            return redirect()->route('proctors')->with('success', "Berhasil mengimpor {$imported} guru / pengawas dari file {$file->getClientOriginalName()}!");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses file import: ' . $e->getMessage());
        }
    }

    /**
     * Import Cepat Pengawas dari Copy-Paste Excel
     */
    public function importPaste(Request $request)
    {
        $request->validate([
            'raw_data' => 'required|string',
        ]);

        [$school] = $this->getActiveContext();

        $rawData = trim($request->raw_data);
        $lines = preg_split("/\r\n|\n|\r/", $rawData);

        $rows = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            $cols = str_contains($line, "\t") ? explode("\t", $line) : (str_contains($line, ";") ? str_getcsv($line, ";") : str_getcsv($line, ","));
            $rows[] = array_map(fn($c) => trim($c, " \t\n\r\0\x0B\"'"), $cols);
        }

        try {
            $imported = $this->processProctorRows($rows, $school);
            return redirect()->route('proctors')->with('success', "Berhasil menambahkan {$imported} pengawas/panitia dari Excel!");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses data pengawas: ' . $e->getMessage());
        }
    }

    /**
     * Helper Pemroses Baris Data Pengawas (Shared antara Upload File & Copy-Paste)
     * Format Kolom: [No] [Nama Lengkap] [NIP] [Jabatan] [Kode]
     */
    protected function processProctorRows(array $rows, School $school): int
    {
        $imported = 0;
        $counter = Proctor::where('school_id', $school->id)->count() + 1;

        DB::transaction(function () use ($rows, $school, &$imported, &$counter) {
            foreach ($rows as $cols) {
                if (empty($cols)) continue;

                // Lewati baris header jika ada
                $headerCheck = strtolower(implode(' ', $cols));
                if (str_contains($headerCheck, 'nama') && (str_contains($headerCheck, 'nip') || str_contains($headerCheck, 'jabatan') || str_contains($headerCheck, 'peran') || str_contains($headerCheck, 'kode'))) {
                    continue;
                }

                // Cek apakah kolom pertama adalah nomor urut (1, 2, 3...)
                if (count($cols) >= 3 && is_numeric($cols[0]) && strlen($cols[0]) <= 4) {
                    array_shift($cols);
                }

                // Kolom 0: Nama Lengkap
                $name = trim($cols[0] ?? '');
                if (empty($name)) continue;

                // Kolom 1: NIP
                $nip = !empty($cols[1]) ? trim($cols[1]) : null;
                if ($nip && stripos($nip, 'E+') !== false) {
                    $nip = sprintf('%.0f', (float)$nip);
                }

                // Kolom 2: Jabatan / Peran (Pengawas, Panitia, Proktor, Teknisi)
                $roleStr = strtolower(trim($cols[2] ?? 'pengawas'));
                $role = 'pengawas';
                if (str_contains($roleStr, 'panitia')) $role = 'panitia';
                elseif (str_contains($roleStr, 'proktor')) $role = 'proktor';
                elseif (str_contains($roleStr, 'teknisi')) $role = 'teknisi';

                // Kolom 3: Kode Pengawas
                $code = !empty($cols[3]) ? trim($cols[3]) : null;
                if (empty($code)) {
                    $code = sprintf('%02d', $counter);
                }
                if (is_numeric($code) && strlen($code) === 1) {
                    $code = sprintf('%02d', (int)$code);
                }

                Proctor::updateOrCreate(
                    [
                        'school_id' => $school->id,
                        'name' => $name,
                    ],
                    [
                        'code' => $code,
                        'nip' => $nip,
                        'role' => $role,
                    ]
                );

                $counter++;
                $imported++;
            }
        });

        return $imported;
    }

    /**
     * Parser Native untuk File Spreadsheet XLSX (via ZipArchive & SimpleXML)
     */
    protected function parseXlsxFile(string $filePath): array
    {
        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \RuntimeException('Tidak dapat membuka file Excel (.xlsx). Pastikan file tidak rusak.');
        }

        // 1. Ekstrak string bersama (Shared Strings)
        $strings = [];
        if (($idx = $zip->locateName('xl/sharedStrings.xml')) !== false) {
            $xml = simplexml_load_string($zip->getFromIndex($idx));
            if ($xml) {
                foreach ($xml->si as $val) {
                    if (isset($val->t)) {
                        $strings[] = (string) $val->t;
                    } elseif (isset($val->r)) {
                        $t = '';
                        foreach ($val->r as $r) {
                            $t .= (string) $r->t;
                        }
                        $strings[] = $t;
                    } else {
                        $strings[] = '';
                    }
                }
            }
        }

        // 2. Baca lembar kerja utama (Sheet 1)
        $rows = [];
        $sheetPath = 'xl/worksheets/sheet1.xml';
        if (($sheetIdx = $zip->locateName($sheetPath)) !== false) {
            $sheetXml = simplexml_load_string($zip->getFromIndex($sheetIdx));
            if ($sheetXml && isset($sheetXml->sheetData->row)) {
                foreach ($sheetXml->sheetData->row as $row) {
                    $rowData = [];
                    foreach ($row->c as $c) {
                        $val = '';
                        $type = (string) $c['t'];

                        if ($type === 's') {
                            $sIdx = (int) $c->v;
                            $val = $strings[$sIdx] ?? '';
                        } elseif ($type === 'inlineStr' && isset($c->is->t)) {
                            $val = (string) $c->is->t;
                        } else {
                            $val = (string) ($c->v ?? '');
                        }

                        // Petakan kolom berdasarkan huruf (A, B, C...)
                        $colRef = preg_replace('/[0-9]/', '', (string) $c['r']);
                        $colIndex = 0;
                        for ($i = 0; $i < strlen($colRef); $i++) {
                            $colIndex = $colIndex * 26 + (ord(strtoupper($colRef[$i])) - ord('A') + 1);
                        }
                        $colIndex -= 1;

                        $rowData[$colIndex] = trim($val);
                    }

                    // Urutkan index kolom agar urutan array berurutan
                    if (!empty($rowData)) {
                        ksort($rowData);
                        $rows[] = array_values($rowData);
                    }
                }
            }
        }

        $zip->close();
        return $rows;
    }

    /**
     * Parser Delimited (CSV, TSV, TXT, HTML Table XLS)
     */
    protected function parseDelimitedFile(string $filePath): array
    {
        $content = file_get_contents($filePath);

        // Jika file adalah XLS berbentuk tabel HTML
        if (stripos($content, '<table') !== false && stripos($content, '<tr') !== false) {
            $rows = [];
            if (preg_match_all('/<tr[^>]*>(.*?)<\/tr>/is', $content, $trMatches)) {
                foreach ($trMatches[1] as $tr) {
                    if (preg_match_all('/<t[dh][^>]*>(.*?)<\/t[dh]>/is', $tr, $tdMatches)) {
                        $cols = array_map(function ($cell) {
                            return trim(html_entity_decode(strip_tags($cell), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                        }, $tdMatches[1]);
                        if (!empty(array_filter($cols))) {
                            $rows[] = $cols;
                        }
                    }
                }
            }
            if (!empty($rows)) {
                return $rows;
            }
        }

        // Standard CSV / TSV / TXT parsing
        $lines = preg_split("/\r\n|\n|\r/", $content);
        $rows = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            if (str_contains($line, "\t")) {
                $cols = explode("\t", $line);
            } elseif (str_contains($line, ";")) {
                $cols = str_getcsv($line, ";");
            } else {
                $cols = str_getcsv($line, ",");
            }

            $cols = array_map(fn($c) => trim($c, " \t\n\r\0\x0B\"'"), $cols);
            if (!empty(array_filter($cols))) {
                $rows[] = $cols;
            }
        }

        return $rows;
    }

    /**
     * Update Pengawas
     */
    public function update(Request $request, Proctor $proctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:20',
            'nip' => 'nullable|string|max:40',
            'subject' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'role' => 'required|in:pengawas,panitia,proktor,teknisi',
        ]);

        if (!empty($validated['code'])) {
            $validated['code'] = trim($validated['code']);
            if (is_numeric($validated['code']) && strlen($validated['code']) === 1) {
                $validated['code'] = sprintf('%02d', (int)$validated['code']);
            }
        }

        $proctor->update($validated);

        return redirect()->route('proctors')->with('success', "Data {$proctor->name} berhasil diperbarui.");
    }

    /**
     * Hapus Pengawas
     */
    public function destroy(Proctor $proctor)
    {
        $name = $proctor->name;
        $proctor->delete();

        return redirect()->route('proctors')->with('success', "Data {$name} telah dihapus.");
    }

    /**
     * Reset / Kosongkan Data Pengawas
     */
    public function resetAll()
    {
        [$school, $assessment] = $this->getActiveContext();

        DB::transaction(function () use ($school, $assessment) {
            ProctorAssignment::where('assessment_id', $assessment->id)->delete();
            Proctor::where('school_id', $school->id)->delete();
        });

        return redirect()->route('proctors')->with('success', 'Seluruh data pengawas berhasil dikosongkan.');
    }

    /**
     * Buat Otomatis Template Jadwal Ujian Standar (Sesuai Jadwal Resmi 6 Hari / 11 Mata Pelajaran)
     */
    public function generateStandardSchedules()
    {
        [$school, $assessment] = $this->getActiveContext();

        // Jadwal resmi sesuai kurikulum asesmen sekolah
        $standardSubjects = [
            // Hari 1: Kamis, 3 Desember 2025
            ['date' => '2025-12-03', 'session' => 1, 'start' => '07.00', 'end' => '09.00', 'subject' => 'Bahasa Indonesia'],
            ['date' => '2025-12-03', 'session' => 2, 'start' => '10.00', 'end' => '11.30', 'subject' => 'PAI & Budi Pekerti'],

            // Hari 2: Jum\'at, 4 Desember 2025
            ['date' => '2025-12-04', 'session' => 1, 'start' => '07.00', 'end' => '09.00', 'subject' => 'Matematika'],

            // Hari 3: Sabtu, 5 Desember 2025
            ['date' => '2025-12-05', 'session' => 1, 'start' => '07.00', 'end' => '09.00', 'subject' => 'Bahasa Inggris'],
            ['date' => '2025-12-05', 'session' => 2, 'start' => '09.30', 'end' => '11.00', 'subject' => 'Pendidikan Pancasila (PPKn)'],

            // Hari 4: Senin, 7 Desember 2025
            ['date' => '2025-12-07', 'session' => 1, 'start' => '07.00', 'end' => '09.00', 'subject' => 'IPA'],
            ['date' => '2025-12-07', 'session' => 2, 'start' => '10.00', 'end' => '11.30', 'subject' => 'Informatika'],

            // Hari 5: Selasa, 8 Desember 2025
            ['date' => '2025-12-08', 'session' => 1, 'start' => '07.00', 'end' => '08.30', 'subject' => 'IPS'],
            ['date' => '2025-12-08', 'session' => 2, 'start' => '09.30', 'end' => '11.00', 'subject' => 'PJOK'],

            // Hari 6: Rabu, 9 Desember 2025
            ['date' => '2025-12-09', 'session' => 1, 'start' => '07.00', 'end' => '08.30', 'subject' => 'Bahasa Jawa'],
            ['date' => '2025-12-09', 'session' => 2, 'start' => '09.30', 'end' => '11.00', 'subject' => 'Seni Budaya / Prakarya'],
        ];

        DB::transaction(function () use ($assessment, $standardSubjects) {
            ExamSchedule::where('assessment_id', $assessment->id)->delete();

            foreach ($standardSubjects as $s) {
                ExamSchedule::create([
                    'assessment_id' => $assessment->id,
                    'exam_date' => $s['date'],
                    'session_number' => $s['session'],
                    'time_start' => $s['start'],
                    'time_end' => $s['end'],
                    'subject_name' => $s['subject'],
                    'class_level' => 'Semua Tingkat',
                ]);
            }

            // Selaraskan rentang tanggal asesmen
            $assessment->update([
                'start_date' => '2025-12-03',
                'end_date' => '2025-12-09',
            ]);
        });

        return redirect()->route('proctors')->with('success', 'Jadwal 11 mata pelajaran (6 hari ujian) berhasil di-generate sesuai jadwal resmi.');
    }

    /**
     * Tambah Jadwal Asesmen Manual
     */
    public function storeSchedule(Request $request)
    {
        [$school, $assessment] = $this->getActiveContext();

        $validated = $request->validate([
            'exam_date' => 'required|date',
            'session_number' => 'nullable|integer|min:1|max:10',
            'time_start' => 'required|string|max:10',
            'time_end' => 'required|string|max:10',
            'subject_name' => 'required|string|max:150',
            'class_level' => 'nullable|string|max:50',
        ]);

        // Otomatis urutkan urutan jam pada hari tersebut jika session_number tidak diinput
        if (empty($validated['session_number'])) {
            $existingCount = ExamSchedule::where('assessment_id', $assessment->id)
                ->where('exam_date', $validated['exam_date'])
                ->count();
            $validated['session_number'] = $existingCount + 1;
        }

        $validated['assessment_id'] = $assessment->id;
        $validated['class_level'] = !empty($validated['class_level']) ? $validated['class_level'] : 'Semua Tingkat';

        $schedule = ExamSchedule::create($validated);

        return redirect()->route('proctors')->with('success', "Jadwal ujian {$schedule->subject_name} berhasil ditambahkan.");
    }

    /**
     * Update Jadwal Asesmen
     */
    public function updateSchedule(Request $request, ExamSchedule $schedule)
    {
        $validated = $request->validate([
            'exam_date' => 'required|date',
            'session_number' => 'nullable|integer|min:1|max:10',
            'time_start' => 'required|string|max:10',
            'time_end' => 'required|string|max:10',
            'subject_name' => 'required|string|max:150',
            'class_level' => 'nullable|string|max:50',
        ]);

        if (empty($validated['session_number'])) {
            $validated['session_number'] = $schedule->session_number ?? 1;
        }

        $validated['class_level'] = !empty($validated['class_level']) ? $validated['class_level'] : 'Semua Tingkat';

        $schedule->update($validated);

        return redirect()->route('proctors')->with('success', "Jadwal ujian {$schedule->subject_name} berhasil diperbarui.");
    }

    /**
     * Hapus Satu Sesi Jadwal Asesmen
     */
    public function destroySchedule(ExamSchedule $schedule)
    {
        $subject = $schedule->subject_name;
        $schedule->delete();

        return redirect()->route('proctors')->with('success', "Jadwal ujian {$subject} telah dihapus.");
    }

    /**
     * Kosongkan Seluruh Jadwal Asesmen
     */
    public function resetSchedules()
    {
        [$school, $assessment] = $this->getActiveContext();

        DB::transaction(function () use ($assessment) {
            ExamSchedule::where('assessment_id', $assessment->id)->delete();
        });

        return redirect()->route('proctors')->with('success', 'Seluruh jadwal ujian berhasil dikosongkan.');
    }
}
