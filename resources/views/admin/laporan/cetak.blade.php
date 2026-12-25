<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan — GKII Daerah Baliem Tengah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', serif; color: #000; background: #fff; font-size: 12pt; }
        .kop-surat { border-bottom: 3px double #000; padding-bottom: 12px; margin-bottom: 24px; text-align: center; }
        .kop-surat h4 { font-weight: bold; margin-bottom: 2px; text-transform: uppercase; }
        .kop-surat h5 { font-weight: bold; margin-bottom: 4px; }
        table th, table td { border: 1px solid #000 !important; padding: 6px 8px !important; font-size: 10.5pt; }
        @media print {
            .no-print { display: none !important; }
            @page { size: A4 portrait; margin: 1.5cm; }
        }
    </style>
</head>
<body class="p-4">

    <div class="no-print mb-4 text-end">
        <button onclick="window.print()" class="btn btn-primary fw-bold px-4">Cetak / Simpan PDF</button>
    </div>

    <div class="kop-surat">
        <h4>GEREJA KEMAH INJIL INDONESIA (GKII)</h4>
        <h5>BADAN PENGURUS DAERAH (BPD) BALIEM TENGAH</h5>
        <small>Alamat: Wamena, Kabupaten Jayawijaya, Provinsi Papua Pegunungan</small>
    </div>

    <div class="text-center mb-4">
        <h5 class="fw-bold text-decoration-underline mb-1">
            {{ $isKlasis ? 'LAPORAN REKAPITULASI DATA PELAYANAN DAERAH' : 'LAPORAN DATA PELAYANAN JEMAAT LOKAL' }}
        </h5>
        <p class="small mb-0">Tanggal Cetak: {{ now()->translatedFormat('d F Y') }}</p>
    </div>

    <h6 class="fw-bold mb-2">I. Rekapitulasi Statistik Gereja, Jemaat, dan Pengurus</h6>
    <table class="table table-bordered mb-4">
        <thead>
            <tr class="text-center fw-bold table-light">
                <th width="40">No</th>
                <th>Nama Gereja</th>
                <th>Gembala Sidang</th>
                <th>KK</th>
                <th>L</th>
                <th>P</th>
                <th>Total Jemaat</th>
                <th>Pengurus</th>
                <th>Kegiatan</th>
            </tr>
        </thead>
        <tbody>
            @php $tKK = 0; $tL = 0; $tP = 0; $tAll = 0; $tPeng = 0; $tKeg = 0; @endphp
            @foreach($gerejas as $i => $g)
                @php
                    $tot = $g->jemaat_count > 0 ? $g->jemaat_count : $g->jumlah_jemaat_manual;
                    $tKK += $g->kepala_keluarga_count;
                    $tL += $g->jemaat_laki_count;
                    $tP += $g->jemaat_perempuan_count;
                    $tAll += $tot;
                    $tPeng += $g->pengurus_count;
                    $tKeg += $g->kegiatans_count;
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $g->nama_gereja }}</td>
                    <td>{{ $g->nama_gembala ?? '-' }}</td>
                    <td class="text-center">{{ $g->kepala_keluarga_count }}</td>
                    <td class="text-center">{{ $g->jemaat_laki_count }}</td>
                    <td class="text-center">{{ $g->jemaat_perempuan_count }}</td>
                    <td class="text-center fw-bold">{{ $tot }}</td>
                    <td class="text-center">{{ $g->pengurus_count }}</td>
                    <td class="text-center">{{ $g->kegiatans_count }}</td>
                </tr>
            @endforeach
            <tr class="fw-bold table-light text-center">
                <td colspan="3" class="text-end">JUMLAH TOTAL</td>
                <td>{{ $tKK }}</td>
                <td>{{ $tL }}</td>
                <td>{{ $tP }}</td>
                <td>{{ $tAll }}</td>
                <td>{{ $tPeng }}</td>
                <td>{{ $tKeg }}</td>
            </tr>
        </tbody>
    </table>

    <h6 class="fw-bold mb-2">II. Daftar Kegiatan Pelayanan ({{ $kegiatans->count() }} Agenda)</h6>
    <table class="table table-bordered mb-5">
        <thead>
            <tr class="text-center fw-bold table-light">
                <th width="40">No</th>
                <th>Tanggal</th>
                <th>Nama Kegiatan</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Penyelenggara</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kegiatans as $idx => $k)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="text-center">{{ $k->tanggal_kegiatan->format('d/m/Y') }}</td>
                    <td>{{ $k->judul }}</td>
                    <td>{{ $k->kategori }}</td>
                    <td>{{ $k->lokasi }}</td>
                    <td>{{ $k->gereja->nama_gereja ?? 'BPD Baliem Tengah' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada data kegiatan tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan Pimpinan Daerah -->
    <div class="row mt-5 text-center">
        <div class="col-6">
            <p class="mb-5">Mengetahui,<br><strong>Ketua BPD GKII Daerah Baliem Tengah</strong></p>
            <p class="fw-bold text-decoration-underline mt-4 mb-0">
                {{ $ketuaDaerah->nama_pejabat ?? 'Pdt. Atius Yikwa, S.Th., M.Pd.' }}
            </p>
        </div>
        <div class="col-6">
            <p class="mb-5">Wamena, {{ now()->translatedFormat('d F Y') }}<br><strong>Sekretaris I BPD GKII Daerah Baliem Tengah</strong></p>
            <p class="fw-bold text-decoration-underline mt-4 mb-0">
                {{ $sekretarisDaerah->nama_pejabat ?? 'Pdt. Weja Marian, S.Th.' }}
            </p>
        </div>
    </div>

</body>
</html>