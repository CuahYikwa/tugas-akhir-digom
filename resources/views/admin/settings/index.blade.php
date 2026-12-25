@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('page_title', 'Pengaturan Konten Homepage & Identitas Website')

@section('content')

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- 1. Identitas & Hero Section -->
        <div class="card-admin p-4 p-md-5 mb-4">
            <h5 class="fw-bold mb-4" style="color: #0F294A;">
                <i class="fas fa-image text-warning me-2"></i>1. Identitas Website & Hero Section
            </h5>

            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Judul Website (Title Browser) <span class="text-danger">*</span></label>
                    <input type="text" name="site_title" class="form-control"
                           value="{{ old('site_title', $settings['site_title'] ?? '') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Judul Utama Hero Section <span class="text-danger">*</span></label>
                    <input type="text" name="hero_title" class="form-control"
                           value="{{ old('hero_title', $settings['hero_title'] ?? '') }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi Utama Homepage <span class="text-danger">*</span></label>
                    <textarea name="hero_description" rows="3" class="form-control" required>{{ old('hero_description', $settings['hero_description'] ?? '') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Paragraf Kedua Homepage</label>
                    <textarea name="hero_paragraph_2" rows="3" class="form-control">{{ old('hero_paragraph_2', $settings['hero_paragraph_2'] ?? '') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Logo GKII (Maks. 2MB)</label>
                    <input type="file" name="site_logo" accept="image/*" class="form-control" onchange="previewImage(this, 'previewLogo')">
                    <div class="mt-2">
                        <img id="previewLogo"
                             src="{{ !empty($settings['site_logo']) ? asset('storage/' . $settings['site_logo']) : '#' }}"
                             class="img-thumbnail rounded {{ !empty($settings['site_logo']) ? '' : 'd-none' }}" style="max-height: 90px;">
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Foto Latar Belakang Hero Gereja (Maks. 3MB)</label>
                    <input type="file" name="hero_bg_image" accept="image/*" class="form-control" onchange="previewImage(this, 'previewHeroBg')">
                    <div class="mt-2">
                        <img id="previewHeroBg"
                             src="{{ !empty($settings['hero_bg_image']) ? asset('storage/' . $settings['hero_bg_image']) : '#' }}"
                             class="img-thumbnail rounded {{ !empty($settings['hero_bg_image']) ? '' : 'd-none' }}" style="max-height: 130px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Profil Gereja, Visi & Misi -->
        <div class="card-admin p-4 p-md-5 mb-4">
            <h5 class="fw-bold mb-4" style="color: #0F294A;">
                <i class="fas fa-landmark text-warning me-2"></i>2. Profil Organisasi, Visi & Misi
            </h5>

            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label fw-semibold">Profil GKII Daerah Baliem Tengah <span class="text-danger">*</span></label>
                    <textarea name="profil_gereja" rows="5" class="form-control" required>{{ old('profil_gereja', $settings['profil_gereja'] ?? '') }}</textarea>
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Visi Resmi Organisasi <span class="text-danger">*</span></label>
                    <textarea name="visi" rows="5" class="form-control" required>{{ old('visi', $settings['visi'] ?? '') }}</textarea>
                </div>

                <div class="col-md-7">
                    <label class="form-label fw-semibold">Misi Resmi Organisasi <span class="text-danger">*</span></label>
                    <textarea name="misi" rows="5" class="form-control" required>{{ old('misi', $settings['misi'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 3. Kontak, Media Sosial & Footer -->
        <div class="card-admin p-4 p-md-5 mb-4">
            <h5 class="fw-bold mb-4" style="color: #0F294A;">
                <i class="fas fa-address-book text-warning me-2"></i>3. Kontak, Media Sosial & Footer
            </h5>

            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nomor WhatsApp (Awali 62)</label>
                    <input type="text" name="kontak_whatsapp" class="form-control" placeholder="62812..."
                           value="{{ old('kontak_whatsapp', $settings['kontak_whatsapp'] ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Email Sekretariat</label>
                    <input type="email" name="kontak_email" class="form-control"
                           value="{{ old('kontak_email', $settings['kontak_email'] ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Teks Hak Cipta Footer <span class="text-danger">*</span></label>
                    <input type="text" name="footer_text" class="form-control"
                           value="{{ old('footer_text', $settings['footer_text'] ?? '') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Link Facebook Resmi</label>
                    <input type="url" name="sosmed_facebook" class="form-control"
                           value="{{ old('sosmed_facebook', $settings['sosmed_facebook'] ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Link Instagram Resmi</label>
                    <input type="url" name="sosmed_instagram" class="form-control"
                           value="{{ old('sosmed_instagram', $settings['sosmed_instagram'] ?? '') }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Alamat Lengkap Sekretariat Daerah</label>
                    <textarea name="kontak_alamat" rows="2" class="form-control">{{ old('kontak_alamat', $settings['kontak_alamat'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-4">
            <button type="submit" class="btn btn-navy btn-lg px-5">
                <i class="fas fa-save me-2"></i> Simpan Semua Pengaturan Website
            </button>
        </div>
    </form>

@endsection