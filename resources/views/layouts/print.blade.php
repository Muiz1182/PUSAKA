<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cetak Dokumen Administrasi Ujian') - PUSAKA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/pusaka-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style id="dynamic-print-style">
        @page {
            size: @yield('page-size', '215mm 330mm');
            margin: @yield('page-margin', '5mm 6mm');
        }
    </style>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            html, body {
                background: white !important;
                color: black !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                height: auto !important;
                overflow: visible !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            #print-document-root {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
            .page-sheet {
                box-shadow: none !important;
                margin: 0 !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                min-height: auto !important;
                box-sizing: border-box !important;
                break-inside: avoid !important;
                page-break-inside: avoid !important;
                break-after: page !important;
                page-break-after: always !important;
            }
            .page-sheet:last-of-type,
            .page-sheet:last-child {
                break-after: auto !important;
                page-break-after: auto !important;
            }
            .card-item {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }
        }
        @media screen {
            body {
                background-color: #0F172A;
                color: #0F172A;
            }
            .page-sheet {
                background: white;
                width: 215mm;
                min-height: 330mm;
                margin: 20px auto;
                padding: 8mm 10mm;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4), 0 8px 10px -6px rgba(0, 0, 0, 0.4);
                border: 1px solid #CBD5E1;
                box-sizing: border-box;
                transition: width 0.15s ease, min-height 0.15s ease;
            }
            .page-sheet-landscape {
                width: 330mm !important;
                min-height: 215mm !important;
                padding: 6mm 8mm !important;
            }
        }
    </style>
</head>
<body class="font-sans antialiased text-slate-900">
    <!-- Top Action Bar (Screen Only) -->
    <header class="no-print sticky top-0 z-50 bg-slate-900 text-white shadow-xl border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 py-2.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center text-xs font-semibold uppercase tracking-wider text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 px-3 py-1.5 rounded transition">
                    ← Kembali
                </a>
                <span class="text-slate-600 hidden sm:inline">|</span>
                <span class="text-xs sm:text-sm font-bold text-slate-100 truncate max-w-[200px] sm:max-w-xs md:max-w-md">@yield('document-name')</span>
            </div>

            <!-- Toolbar Pengaturan Kertas & Orientasi Printer (F4 Fokus Utama) -->
            <div class="flex items-center flex-wrap gap-2">
                <!-- Pilihan Ukuran Kertas -->
                <div class="flex items-center space-x-1.5 bg-slate-800/90 border border-slate-700 rounded-lg p-1 text-xs">
                    <span class="text-slate-400 pl-1.5 font-medium hidden md:inline">Kertas:</span>
                    <select id="paperSizeSelect" onchange="onPaperSettingsChanged()" class="bg-slate-900 text-white text-xs font-semibold rounded px-2 py-1 border border-slate-600 focus:outline-none focus:ring-1 focus:ring-blue-500 cursor-pointer">
                        <option value="F4" selected>F4 / Folio (215 x 330 mm)</option>
                        <option value="A4">A4 (210 x 297 mm)</option>
                    </select>
                </div>

                <!-- Pilihan Orientasi Cetak (Landscape / Portrait) -->
                <div class="inline-flex rounded-lg bg-slate-800/90 border border-slate-700 p-1 text-xs">
                    <button type="button" id="btnOrientLandscape" onclick="setOrientation('landscape')" title="Mode Mendatar (Landscape)" class="px-2.5 py-1 rounded text-xs font-bold transition flex items-center space-x-1 cursor-pointer">
                        <span>📑 Landscape</span>
                    </button>
                    <button type="button" id="btnOrientPortrait" onclick="setOrientation('portrait')" title="Mode Tegak (Portrait)" class="px-2.5 py-1 rounded text-xs font-bold transition flex items-center space-x-1 cursor-pointer">
                        <span>📄 Portrait</span>
                    </button>
                </div>

                <!-- Tombol Cetak / Print -->
                <button onclick="window.print()" class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs sm:text-sm px-4 py-1.5 rounded-lg shadow transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Cetak (Ctrl+P)</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Document Content Sheet -->
    <main id="print-document-root">
        @yield('content')
    </main>

    <script>
        // Konfigurasi Default Sesuai Halaman yang Sedang Dibuka
        let currentOrientation = "@yield('page-orientation', 'portrait')";
        let currentPaper = "@yield('page-paper', 'F4')";

        function applyPrintLayout() {
            let widthMm, heightMm, margin;
            if (currentPaper === 'F4') {
                widthMm = currentOrientation === 'landscape' ? 330 : 215;
                heightMm = currentOrientation === 'landscape' ? 215 : 330;
                margin = currentOrientation === 'landscape' ? '5mm 7mm' : '5mm 6mm';
            } else {
                widthMm = currentOrientation === 'landscape' ? 297 : 210;
                heightMm = currentOrientation === 'landscape' ? 210 : 297;
                margin = currentOrientation === 'landscape' ? '5mm 7mm' : '5mm 6mm';
            }

            // Update aturan @page CSS agar browser printer dialog (Chrome dll) langsung mengikuti orientasi & ukuran kertas
            const styleEl = document.getElementById('dynamic-print-style');
            if (styleEl) {
                styleEl.innerHTML = `
                    @page {
                        size: ${widthMm}mm ${heightMm}mm;
                        margin: ${margin};
                    }
                `;
            }

            // Update tampilan visual kertas di layar
            document.querySelectorAll('.page-sheet').forEach(sheet => {
                if (currentOrientation === 'landscape') {
                    sheet.classList.add('page-sheet-landscape');
                    sheet.style.width = widthMm + 'mm';
                    sheet.style.minHeight = heightMm + 'mm';
                } else {
                    sheet.classList.remove('page-sheet-landscape');
                    sheet.style.width = widthMm + 'mm';
                    sheet.style.minHeight = heightMm + 'mm';
                }
            });

            // Update status tombol UI
            const btnLandscape = document.getElementById('btnOrientLandscape');
            const btnPortrait = document.getElementById('btnOrientPortrait');
            const paperSelect = document.getElementById('paperSizeSelect');

            if (paperSelect) paperSelect.value = currentPaper;

            if (btnLandscape && btnPortrait) {
                if (currentOrientation === 'landscape') {
                    btnLandscape.className = 'px-2.5 py-1 rounded text-xs font-bold transition flex items-center space-x-1 cursor-pointer bg-blue-600 text-white shadow-sm';
                    btnPortrait.className = 'px-2.5 py-1 rounded text-xs font-bold transition flex items-center space-x-1 cursor-pointer text-slate-400 hover:text-white hover:bg-slate-700/60';
                } else {
                    btnPortrait.className = 'px-2.5 py-1 rounded text-xs font-bold transition flex items-center space-x-1 cursor-pointer bg-blue-600 text-white shadow-sm';
                    btnLandscape.className = 'px-2.5 py-1 rounded text-xs font-bold transition flex items-center space-x-1 cursor-pointer text-slate-400 hover:text-white hover:bg-slate-700/60';
                }
            }
        }

        function setOrientation(orientation) {
            currentOrientation = orientation;
            applyPrintLayout();
        }

        function onPaperSettingsChanged() {
            const paperSelect = document.getElementById('paperSizeSelect');
            if (paperSelect) {
                currentPaper = paperSelect.value;
                applyPrintLayout();
            }
        }

        // Jalankan saat halaman pertama kali dimuat
        document.addEventListener('DOMContentLoaded', () => {
            applyPrintLayout();
        });
    </script>
</body>
</html>
