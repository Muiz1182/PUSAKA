<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <!--[if gte mso 9]>
    @verbatim
    <xml>
        <x:ExcelWorkbook>
            <x:ExcelWorksheets>
                <x:ExcelWorksheet>
                    <x:Name>Data Pengawas & Jadwal</x:Name>
                    <x:WorksheetOptions>
                        <x:DisplayGridlines/>
                        <x:Print>
                            <x:ValidPrinterInfo/>
                            <x:PaperSizeIndex>9</x:PaperSizeIndex>
                        </x:Print>
                    </x:WorksheetOptions>
                </x:ExcelWorksheet>
            </x:ExcelWorksheets>
        </x:ExcelWorkbook>
    </xml>
    @endverbatim
    <![endif]-->
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            color: #000000;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        .title-main {
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
        }
        .title-sub {
            font-size: 11pt;
            font-weight: bold;
            text-align: center;
        }
        .title-meta {
            font-size: 9pt;
            text-align: center;
            color: #475569;
        }
        .section-header {
            background-color: #1E293B;
            color: #FFFFFF;
            font-size: 11pt;
            font-weight: bold;
            padding: 8px 10px;
        }
        .th-header {
            background-color: #0284C7;
            color: #FFFFFF;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #000000;
            padding: 6px;
            font-size: 9.5pt;
        }
        .td-cell {
            border: 1px solid #000000;
            padding: 5px 8px;
            vertical-align: middle;
            font-size: 9pt;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .num-text { mso-number-format: "\@"; }
        .bg-zebra { background-color: #F8FAFC; }
    </style>
</head>
<body>
    <!-- KOP UTAMA LAPORAN EXCEL -->
    <table>
        <tr>
            <td colspan="7" class="title-main">{{ $school->name }}</td>
        </tr>
        <tr>
            <td colspan="7" class="title-sub">REKAPITULASI DATA PENGAWAS & MATRIKS JADWAL ASESMEN</td>
        </tr>
        <tr>
            <td colspan="7" class="title-meta">{{ $assessment->name }} - Tahun Pelajaran {{ $assessment->academic_year ?? '2026/2027' }}</td>
        </tr>
        <tr>
            <td colspan="7" class="title-meta">Diunduh pada: {{ now()->translatedFormat('l, d F Y - H:i') }} WIB</td>
        </tr>
        <tr><td colspan="7" style="height: 15px;"></td></tr>
    </table>

    <!-- 1. TABEL DAFTAR GURU & PENGAWAS UJIAN -->
    <table>
        <thead>
            <tr>
                <th colspan="6" class="section-header" style="text-align: left;">1. DAFTAR GURU / PENGAWAS & REKAP BEBAN TUGAS</th>
            </tr>
            <tr>
                <th class="th-header" style="width: 40px;">No</th>
                <th class="th-header" style="width: 70px;">Kode</th>
                <th class="th-header" style="width: 260px;">Nama Guru / Pengawas</th>
                <th class="th-header" style="width: 190px;">NIP</th>
                <th class="th-header" style="width: 180px;">Jabatan</th>
                <th class="th-header" style="width: 120px;">Beban Tugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proctors as $index => $proctor)
            <tr class="{{ $index % 2 == 1 ? 'bg-zebra' : '' }}">
                <td class="td-cell text-center">{{ $index + 1 }}</td>
                <td class="td-cell text-center font-bold" style="background-color: #F8FAFC;">{{ $proctor->code ?? sprintf('%02d', $index + 1) }}</td>
                <td class="td-cell font-bold text-left">{{ $proctor->name }}</td>
                <td class="td-cell num-text text-center">{{ !empty($proctor->nip) ? $proctor->nip : '-' }}</td>
                <td class="td-cell text-left">{{ $proctor->role ?: ($proctor->subject ?? 'Guru') }}</td>
                <td class="td-cell font-bold text-center" style="background-color: {{ $proctor->assignments_count > 0 ? '#EFF6FF' : '#FFFFFF' }};">
                    {{ $proctor->assignments_count }} Tugas
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="td-cell text-center" style="color: #64748B; padding: 12px;">
                    Belum ada data pengawas yang diinput.
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #E2E8F0; font-weight: bold;">
                <td colspan="5" class="td-cell text-right">TOTAL GURU / PENGAWAS:</td>
                <td class="td-cell text-center">{{ $proctors->count() }} Orang</td>
            </tr>
        </tfoot>
    </table>

    <br><br>

    <!-- 2. TABEL MATRIKS JADWAL PENUGASAN PENGAWAS PER RUANG & MAPEL -->
    <table>
        <thead>
            <tr>
                <th colspan="8" class="section-header" style="text-align: left; background-color: #0F172A;">
                    2. MATRIKS JADWAL TUGAS PENGAWASAN PER RUANGAN & MATA PELAJARAN
                </th>
            </tr>
            <tr>
                <th class="th-header" style="width: 40px; background-color: #2563EB;">No</th>
                <th class="th-header" style="width: 150px; background-color: #2563EB;">Hari, Tanggal</th>
                <th class="th-header" style="width: 120px; background-color: #2563EB;">Waktu Ujian</th>
                <th class="th-header" style="width: 200px; background-color: #2563EB;">Mata Pelajaran</th>
                <th class="th-header" style="width: 100px; background-color: #2563EB;">Ruang Ujian</th>
                <th class="th-header" style="width: 80px; background-color: #2563EB;">Kode</th>
                <th class="th-header" style="width: 240px; background-color: #2563EB;">Nama Pengawas Bertugas</th>
                <th class="th-header" style="width: 180px; background-color: #2563EB;">NIP Pengawas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments as $idx => $assign)
            <tr class="{{ $idx % 2 == 1 ? 'bg-zebra' : '' }}">
                <td class="td-cell text-center">{{ $idx + 1 }}</td>
                <td class="td-cell text-center">
                    {{ $assign->schedule?->exam_date ? \Carbon\Carbon::parse($assign->schedule->exam_date)->translatedFormat('l, d/m/Y') : '-' }}
                </td>
                <td class="td-cell text-center num-text font-bold">
                    {{ $assign->schedule?->time_start ?? '' }} - {{ $assign->schedule?->time_end ?? '' }} WIB
                </td>
                <td class="td-cell text-left font-bold">
                    {{ $assign->schedule?->subject_name ?? '-' }}
                </td>
                <td class="td-cell text-center font-bold" style="background-color: #F1F5F9;">
                    {{ $assign->room?->name ?? ($assign->room?->code ?? '-') }}
                </td>
                <td class="td-cell text-center font-bold" style="background-color: #EFF6FF; color: #1D4ED8;">
                    {{ $assign->proctor?->code ?? '-' }}
                </td>
                <td class="td-cell text-left font-bold" style="color: #0F172A;">
                    {{ $assign->proctor?->name ?? 'Belum Ditugaskan' }}
                </td>
                <td class="td-cell num-text text-center">
                    {{ !empty($assign->proctor?->nip) ? $assign->proctor->nip : '-' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="td-cell text-center" style="color: #64748B; padding: 12px;">
                    Jadwal tugas belum di-rolling. Silakan klik tombol "⚡ Otomasi Rolling Pengawas" di aplikasi.
                </td>
            </tr>
            @endforelse
        </tbody>
        @if($assignments->isNotEmpty())
        <tfoot>
            <tr style="background-color: #E2E8F0; font-weight: bold;">
                <td colspan="6" class="td-cell text-right">TOTAL PENUGASAN TERJADWAL:</td>
                <td colspan="2" class="td-cell text-center">{{ $assignments->count() }} Penugasan Ruang</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <br><br>

    <!-- LEMBAR PENGESAHAN PEJABAT TERKAIT -->
    <table>
        <tr>
            <td colspan="3" class="text-left" style="width: 40%;">
                Mengetahui,<br>
                Kepala {{ $school->name }}<br><br><br><br>
                <strong><u>{{ $school->principal_name }}</u></strong><br>
                NIP. {{ $school->principal_nip }}
            </td>
            <td style="width: 20%;"></td>
            <td colspan="4" class="text-left" style="width: 40%;">
                {{ $school->regency ?? 'Probolinggo' }}, {{ now()->translatedFormat('d F Y') }}<br>
                Ketua Panitia Asesmen,<br><br><br><br>
                <strong><u>{{ $school->committee_leader_name }}</u></strong><br>
                NIP. {{ $school->committee_leader_nip }}
            </td>
        </tr>
    </table>
</body>
</html>
