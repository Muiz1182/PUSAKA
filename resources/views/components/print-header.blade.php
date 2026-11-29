@props(['school', 'assessment' => null, 'title' => null, 'subTitle' => null])

<div class="border-b-2 border-black pb-2 mb-4">
    <div class="flex items-center justify-between text-center relative">
        <!-- Logo Kiri: Logo Pemda / Yayasan / Kemenag -->
        <div class="w-18 h-18 flex items-center justify-center shrink-0">
            @if($school->show_logo_left)
                @if($school->logo_left_url)
                    <img src="{{ asset($school->logo_left_url) }}" alt="Logo Kiri" class="max-h-16 max-w-16 object-contain">
                @else
                    <div class="w-16 h-16 border border-black flex flex-col items-center justify-center text-[8px] font-bold uppercase text-center p-1 bg-white">
                        <span>LOGO</span>
                        <span class="text-[6.5pt] text-slate-500">DAERAH</span>
                    </div>
                @endif
            @else
                <div class="w-16 h-16"></div>
            @endif
        </div>

        <!-- Teks Kop Lembaga Resmi -->
        <div class="flex-1 px-4 leading-tight">
            @if($school->header_line_1)
                <h3 class="text-xs font-semibold tracking-wider uppercase text-black">{{ $school->header_line_1 }}</h3>
            @endif
            @if($school->header_line_2)
                <h4 class="text-xs font-semibold tracking-wider uppercase text-black">{{ $school->header_line_2 }}</h4>
            @endif
            <h1 class="text-base font-bold tracking-wide uppercase text-black mt-0.5">{{ $school->name }}</h1>
            <p class="text-[9pt] text-black mt-0.5">
                {{ $school->address }}, Kec. {{ $school->subdistrict }}, {{ $school->regency }} - NPSN: {{ $school->npsn }}
            </p>
            <p class="text-[8pt] text-black">
                Telp: {{ $school->phone }} | Email: {{ $school->email }} | Website: {{ $school->website }}
            </p>
        </div>

        <!-- Logo Kanan: Tut Wuri Handayani / Sekolah -->
        <div class="w-18 h-18 flex items-center justify-center shrink-0">
            @if($school->show_logo_right)
                @if($school->logo_right_url)
                    <img src="{{ asset($school->logo_right_url) }}" alt="Logo Kanan" class="max-h-16 max-w-16 object-contain">
                @else
                    <div class="w-16 h-16 border border-black flex flex-col items-center justify-center text-[8px] font-bold uppercase text-center p-1 bg-white">
                        <span>TUT WURI</span>
                        <span class="text-[6.5pt] text-slate-500">SEKOLAH</span>
                    </div>
                @endif
            @else
                <div class="w-16 h-16"></div>
            @endif
        </div>
    </div>
    <!-- Garis Ganda Resmi Kop Surat (Tebal & Tipis) -->
    <div class="mt-1.5 border-b border-black"></div>
</div>

@if($title)
    <div class="text-center my-3">
        <h2 class="text-sm font-bold uppercase tracking-wider text-black underline underline-offset-2">{{ $title }}</h2>
        @if($subTitle)
            <p class="text-xs font-medium uppercase tracking-wide text-black mt-0.5">{{ $subTitle }}</p>
        @endif
        @if($assessment)
            <p class="text-[10pt] font-semibold text-black mt-0.5">
                {{ strtoupper($assessment->name) }} TAHUN AJARAN {{ $assessment->academic_year }}
            </p>
        @endif
    </div>
@endif
