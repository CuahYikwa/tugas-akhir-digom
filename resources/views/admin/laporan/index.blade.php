@extends('layouts.admin')

@section('title', 'Laporan & Statistik')
@section('page_title', 'Laporan Rekapitulasi Pelayanan')

@section('content')

    <div class="card-admin p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <form action="{{ route('admin.laporan.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <label class="small fw-semibold text-nowrap">Filter Tahun Kegiatan:</label>
                <select name="tahun" class="form-select form-select-sm" style="width: 130px;">
                    <option value="">Semua Tahun</option>
                    @for($y = date('Y'); $y >= 2023; $y--)
                        <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                <button type="submit" class="btn btn-sm btn-navy">Terapkan</button>
            </form>

            <a href="{{ route('admin.laporan.cetak', ['tahun' => request('tahun')]) }}" target="_blank" class="btn btn-warning fw-bold text-dark">
                <i class="fas fa-print me-2"></i> Cetak Laporan Resmi (PDF / Print)
            </a>
        </div>
    </div>

    <!-- Tabel Rekapitulasi Gereja & Jemaat -->
    <div class="card-admin overflow-hidden mb-4">
        <div class="p-3 px-4 border-bottom bg-light">
            <h6 class="fw-bold mb-0" style="color: #0F294A;">Rekapitulasi Data Jemaat, Pengurus & Kegiatan per Gereja</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0 small">
                <thead style="background-color: #0F294A; color: #FFFFFF;">
                    <tr class="text-center">
                        <th width="50">No</th>
                        <th class="text-start">Nama Gereja</th>
                        <th class="text-start">Gembala Sidang</th>
                        <th>Kepala Keluarga</th>
                        <th>Laki-laki</th>
                        <th>Perempuan</th>
                        <th>Total Jemaat</th>
                        <th>Pengurus</th>
                        <th>Kegiatan</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sumKK = 0; $sumL = 0; $sumP = 0; $sumTotal = 0; $sumPengurus = 0; $sumKegiatan = 0;
                    @endphp
                    @foreach($gerejas as $idx => $g)
                        @php
                            $totalBaris = $g->jemaat_count > 0 ? $g->jemaat_count : $g->jumlah_jemaat_manual;
                            $sumKK += $g->kepala_keluarga_count;
                            $sumL += $g->jemaat_laki_count;
                            $sumP += $g->jemaat_perempuan_count;
                            $sumTotal += $totalBaris;
                            $sumPengurus += $g->pengurus_count;
                            $sumKegiatan += $g->kegiatans_count;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="fw-bold">{{ $g->nama_gereja }}</td>
                            <td>{{ $g->nama_gembala ?? '-' }}</td>
                            <td class="text-center">{{ $g->kepala_keluarga_count }}</td>
                            <td class="text-center">{{ $g->jemaat_laki_count }}</td>
                            <td class="text-center">{{ $g->jemaat_perempuan_count }}</td>
                            <td class="text-center fw-bold text-primary">{{ $totalBaris }}</td>
                            <td class="text-center">{{ $g->pengurus_count }}</td>
                            <td class="text-center">{{ $g->kegiatans_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr class="text-center">
                        <td colspan="3" class="text-end">TOTAL KESELURUHAN</td>
                        <td>{{ $sumKK }}</td>
                        <td>{{ $sumL }}</td>
                        <td>{{ $sumP }}</td>
                        <td class="text-primary">{{ $sumTotal }}</td>
                        <td>{{ $sumPengurus }}</td>
                        <td>{{ $sumKegiatan }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

@endsection