cat << 'EOF' > resources/views/public/kontak.blade.php
@extends('layouts.public')

@section('title', 'Kontak Sekretariat — GKII Daerah Baliem Tengah')

@section('content')

    @php
        $siteSettings = $settings ?? \App\Models\WebsiteSetting::pluck('value', 'key')->toArray();
        $waRaw = $siteSettings['kontak_whatsapp'] ?? '6281200000000';
        $waClean = preg_replace('/[^0-9]/', '', $waRaw);
        $emailSekretariat = $siteSettings['kontak_email'] ?? 'sekretariat@gkiibaliemtengah.or.id';
        $alamatSekretariat = $siteSettings['kontak_alamat'] ?? 'Wamena, Kabupaten Jayawijaya, Papua Pegunungan';
    @endphp

    <!-- HEADER HALAMAN -->
    <div class="page-header-banner" style="padding-top: 7.5rem;">
        <div class="container">
            <span class="badge bg-warning text-dark mb-2">Layanan Informasi & Sekretariat</span>
            <h1 class="fw-bold mb-2">Hubungi Sekretariat GKII Daerah Baliem Tengah</h1>
            <p class="text-white-50 mb-0">
                Silakan hubungi Badan Pengurus Daerah (BPD) GKII Daerah Baliem Tengah untuk informasi pelayanan, administrasi jemaat, maupun koordinasi kegiatan.
            </p>
        </div>
    </div>

    <!-- KONTEN UTAMA KONTAK -->
    <section class="section-padding" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="row g-4">

                <!-- KOLOM KIRI: INFORMASI KONTAK & JAM PELAYANAN -->
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="card-modern p-4 p-md-5 h-100" style="background: linear-gradient(145deg, #0F294A, #09192F); color: #fff;">
                        <span class="text-warning text-uppercase fw-bold small" style="letter-spacing: 1px;">Kantor Klasis / Daerah</span>
                        <h3 class="fw-bold text-white mt-1 mb-3">Sekretariat BPD GKII Baliem Tengah</h3>
                        <p class="small text-white-50 lh-lg mb-4">
                            Kami terbuka melayani pertanyaan seputar 15 jemaat lokal, surat-menyurat organisasi, serta jadwal pelayanan tingkat daerah di Wamena.
                        </p>

                        <ul class="list-unstyled d-flex flex-column gap-4 mb-4">
                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:44px;height:44px;background:rgba(212,175,55,0.18);color:#D4AF37;">
                                    <i class="fas fa-location-dot"></i>
                                </div>
                                <div>
                                    <small class="text-warning d-block fw-semibold">Alamat Sekretariat</small>
                                    <span class="small text-white-50">{{ $alamatSekretariat }}</span>
                                </div>
                            </li>

                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:44px;height:44px;background:rgba(212,175,55,0.18);color:#D4AF37;">
                                    <i class="fab fa-whatsapp fs-5"></i>
                                </div>
                                <div>
                                    <small class="text-warning d-block fw-semibold">Telepon / WhatsApp</small>
                                    <a href="{{ 'https://wa.me/' . $waClean }}" target="_blank" class="small text-white text-decoration-none">
                                        +{{ $waClean }}
                                    </a>
                                </div>
                            </li>

                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:44px;height:44px;background:rgba(212,175,55,0.18);color:#D4AF37;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <small class="text-warning d-block fw-semibold">Email Resmi</small>
                                    <a href="{{ 'mailto:' . $emailSekretariat }}" class="small text-white text-decoration-none">
                                        {{ $emailSekretariat }}
                                    </a>
                                </div>
                            </li>

                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:44px;height:44px;background:rgba(212,175,55,0.18);color:#D4AF37;">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <small class="text-warning d-block fw-semibold">Jam Pelayanan Kantor</small>
                                    <span class="small text-white-50 d-block">Senin – Jumat: 08.30 – 16.00 WIT</span>
                                    <span class="small text-white-50 d-block">Sabtu: 09.00 – 13.00 WIT</span>
                                </div>
                            </li>
                        </ul>

                        <!-- Media Sosial -->
                        <div class="pt-3 border-top border-secondary border-opacity-25">
                            <small class="text-white-50 d-block mb-2">Ikuti Kanal Resmi Kami:</small>
                            <div class="d-flex gap-2">
                                <a href="{{ 'https://wa.me/' . $waClean }}" target="_blank" class="social-circle" title="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                @if(!empty($siteSettings['sosmed_facebook']))
                                    <a href="{{ $siteSettings['sosmed_facebook'] }}" target="_blank" class="social-circle" title="Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                @endif
                                @if(!empty($siteSettings['sosmed_instagram']))
                                    <a href="{{ $siteSettings['sosmed_instagram'] }}" target="_blank" class="social-circle" title="Instagram">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                @endif
                                <a href="{{ 'mailto:' . $emailSekretariat }}" class="social-circle" title="Email">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: FORMULIR PESAN LANGSUNG KE WHATSAPP SEKRETARIAT -->
                <div class="col-lg-7" data-aos="fade-left">
                    <div class="card-modern p-4 p-md-5 h-100 border-top border-4 border-warning">
                        <span class="section-subtitle">Kirim Pesan Cepat</span>
                        <h3 class="fw-bold mb-2" style="color: #0F294A;">Formulir Kontak Sekretariat</h3>
                        <p class="small text-muted mb-4">
                            Isi formulir di bawah ini untuk terhubung langsung dengan admin sekretariat melalui WhatsApp resmi GKII Daerah Baliem Tengah.
                        </p>

                        <form id="formKontakWa">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" id="waNama" class="form-control" placeholder="Masukkan nama Anda" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold text-dark">Asal Jemaat / Gereja</label>
                                    <input type="text" id="waGereja" class="form-control" placeholder="Contoh: GKII Jemaat Betlehem Wamena">
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-dark">Keperluan / Perihal <span class="text-danger">*</span></label>
                                    <select id="waPerihal" class="form-select" required>
                                        <option value="Informasi Data Jemaat">Informasi Data Jemaat</option>
                                        <option value="Informasi Kegiatan & Ibadah">Informasi Kegiatan & Ibadah</option>
                                        <option value="Administrasi & Surat Menyurat">Administrasi & Surat Menyurat</option>
                                        <option value="Pelayanan Doa & Konseling">Pelayanan Doa & Konseling</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-semibold text-dark">Isi Pesan <span class="text-danger">*</span></label>
                                    <textarea id="waPesan" rows="5" class="form-control" placeholder="Tuliskan pesan atau pertanyaan Anda secara jelas..." required></textarea>
                                </div>

                                <div class="col-12 pt-2 d-flex flex-wrap gap-2">
                                    <button type="submit" class="btn btn-gold">
                                        <i class="fab fa-whatsapp me-2"></i>Kirim via WhatsApp Sekretariat
                                    </button>
                                    <a href="{{ 'mailto:' . $emailSekretariat }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-envelope me-2"></i>Kirim via Email
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.getElementById('formKontakWa').addEventListener('submit', function (e) {
        e.preventDefault();
        const nama = document.getElementById('waNama').value.trim();
        const gereja = document.getElementById('waGereja').value.trim() || '-';
        const perihal = document.getElementById('waPerihal').value;
        const pesan = document.getElementById('waPesan').value.trim();

        const teks = `Shalom Sekretariat GKII Daerah Baliem Tengah,%0A%0A`
            + `*Nama:* ${encodeURIComponent(nama)}%0A`
            + `*Asal Gereja:* ${encodeURIComponent(gereja)}%0A`
            + `*Perihal:* ${encodeURIComponent(perihal)}%0A%0A`
            + `*Pesan:*%0A${encodeURIComponent(pesan)}`;

        window.open(`https://wa.me/{{ $waClean }}?text=${teks}`, '_blank');
    });
</script>
@endpush
EOF