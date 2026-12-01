@php
    $dayMap = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => "Jum'at",
        'Saturday' => 'Sabtu',
    ];
    $monthMap = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agt',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    $scheduleCount = isset($schedules) ? $schedules->count() : 0;
    $isDense = $scheduleCount > 12;
    $groupedSchedules = isset($schedules)
        ? $schedules->groupBy(fn($item) => $item->exam_date ? $item->exam_date->format('Y-m-d') : 'tanpa-tanggal')
        : collect();
@endphp

<!-- SISI BELAKANG KARTU PESERTA: JADWAL ASESMEN (UKURAN IDENTIK 86mm) -->
<div class="card-item border-[1.5px] border-black p-1.5 bg-white text-black flex flex-col justify-between overflow-hidden shadow-2xs" style="height: 86mm; max-height: 86mm; box-sizing: border-box; break-inside: avoid; page-break-inside: avoid;">
    <!-- 1. HEADER JADWAL -->
    <div>
        <div class="text-center leading-tight pb-0.5 border-b-[1.2px] border-black">
            <div class="font-black text-[5.8pt] uppercase tracking-tight text-black leading-tight">
                JADWAL {{ $school->card_header_line_2 ?? 'ASESMEN SUMATIF' }}
            </div>
            <div class="font-bold text-[4.6pt] uppercase text-slate-800 mt-0.5 truncate">
                {{ $school->card_school_name ?? $school->name }} &bull; TA {{ $assessment->academic_year }}
            </div>
        </div>

        <!-- 2. TABEL JADWAL ASESMEN -->
        @if($scheduleCount === 0)
            <div class="mt-6 border border-dashed border-slate-400 bg-slate-50 p-3 text-center text-[5.5pt] text-slate-700 leading-relaxed">
                <div class="font-bold text-black uppercase mb-0.5">Jadwal Asesmen Belum Diisi</div>
                <div>Lengkapi daftar mata pelajaran di menu Jadwal &amp; Pengawas agar tampil otomatis di belakang kartu.</div>
            </div>
        @else
            <table class="w-full mt-1 border-collapse border border-black text-black {{ $isDense ? 'text-[4.1pt] leading-[1.06]' : 'text-[4.7pt] leading-[1.14]' }}">
                <thead>
                    <tr class="bg-slate-200 font-extrabold uppercase text-center text-black">
                        <th class="border border-black py-[2px] px-[2px] w-[28%]">Hari / Tgl</th>
                        <th class="border border-black py-[2px] px-[2px] w-[26%]">Waktu</th>
                        <th class="border border-black py-[2px] px-[2px] text-left">Mata Pelajaran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($groupedSchedules as $dateKey => $daySchedules)
                        @php
                            $firstItem = $daySchedules->first();
                            $dateObj = $firstItem->exam_date;
                            $dayName = $dateObj ? ($dayMap[$dateObj->format('l')] ?? $dateObj->format('l')) : '-';
                            $dateLabel = $dateObj ? ($dateObj->format('j') . ' ' . ($monthMap[(int)$dateObj->format('n')] ?? $dateObj->format('M')) . ' ' . $dateObj->format('Y')) : '-';
                        @endphp
                        @foreach($daySchedules as $idx => $sch)
                        <tr>
                            @if($idx === 0)
                                <td class="border border-black px-[2px] {{ $isDense ? 'py-[1px]' : 'py-[1.5px]' }} text-center align-middle bg-slate-50/70" rowspan="{{ $daySchedules->count() }}">
                                    <div class="font-bold text-black leading-tight">{{ $dayName }}</div>
                                    <div class="text-[4pt] text-slate-700 leading-tight whitespace-nowrap">{{ $dateLabel }}</div>
                                </td>
                            @endif
                            <td class="border border-black px-[2px] {{ $isDense ? 'py-[1px]' : 'py-[1.5px]' }} text-center align-middle font-mono whitespace-nowrap {{ $isDense ? 'text-[3.9pt]' : 'text-[4.3pt]' }}">
                                {{ $sch->time_start }}-{{ $sch->time_end }}
                            </td>
                            <td class="border border-black px-[3px] {{ $isDense ? 'py-[1px]' : 'py-[1.5px]' }} align-middle font-bold text-black break-words">
                                {{ $sch->subject_name }}
                            </td>
                        </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- 3. CATATAN SINGKAT PESERTA -->
    <div class="mt-auto pt-0.5 border-t border-black text-[4.3pt] leading-tight text-black">
        <div class="font-extrabold uppercase tracking-tight">Catatan Peserta:</div>
        <ul class="list-disc pl-2.5 mt-0.5 space-y-0">
            <li>Kartu peserta wajib dibawa selama asesmen berlangsung.</li>
            <li>Hadir di ruang ujian 15 menit sebelum jadwal dimulai.</li>
        </ul>
    </div>
</div>
