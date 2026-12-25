<?php

namespace Database\Seeders;

use App\Models\Komisi;
use App\Models\StrukturOrganisasi;
use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Default Admin Klasis / Daerah
        User::updateOrCreate(
            ['email' => 'admin@gkiibaliemtengah.or.id'],
            [
                'name' => 'Admin GKII Daerah Baliem Tengah',
                'password' => Hash::make('AdminGkii2026!'),
                'role' => 'admin_klasis',
                'gereja_id' => null,
                'is_active' => true,
            ]
        );

        // 2. Pengaturan Awal Konten Homepage & Profil
        $settings = [
            ['key' => 'site_title', 'value' => 'Sistem Informasi GKII Daerah Baliem Tengah', 'type' => 'text'],
            ['key' => 'site_logo', 'value' => '', 'type' => 'image'],
            ['key' => 'hero_title', 'value' => 'SELAMAT DATANG DI WEBSITE GKII WAMENA', 'type' => 'text'],
            ['key' => 'hero_description', 'value' => 'Kami mempersembahkan sebuah platform inovatif untuk memudahkan pengelolaan data jemaat, kegiatan, dan pengurus gereja. Aplikasi ini dirancang untuk memberikan kemudahan dan efisiensi dalam mengelola segala informasi terkait GKII Daerah Baliem Tengah.', 'type' => 'textarea'],
            ['key' => 'hero_paragraph_2', 'value' => 'Pengelolaan Data Jemaat: Simpan dan akses informasi jemaat dengan mudah dan cepat. Manajemen Kegiatan: Atur dan pantau kegiatan gereja dari satu tempat. Dapatkan informasi mengenai pengurus gereja.', 'type' => 'textarea'],
            ['key' => 'hero_bg_image', 'value' => '', 'type' => 'image'],
            ['key' => 'profil_gereja', 'value' => "Gereja Kemah Injil Indonesia (GKII) Daerah Baliem Tengah merupakan bagian dari persekutuan gereja-gereja Injili yang melayani di wilayah Lembah Baliem, Wamena, Provinsi Papua Pegunungan.\n\nMelalui Sistem Informasi terpadu ini, Badan Pengurus Daerah (BPD) GKII Daerah Baliem Tengah berkomitmen menghadirkan transparansi, tertib administrasi pelayanan, serta keterhubungan informasi antar 15 jemaat lokal dan seluruh komisi pelayanan.", 'type' => 'textarea'],
            ['key' => 'visi', 'value' => '[Silakan masukkan Visi resmi GKII Daerah Baliem Tengah melalui menu Pengaturan Website di Dashboard Admin]', 'type' => 'textarea'],
            ['key' => 'misi', 'value' => "1. [Misi pertama GKII Daerah Baliem Tengah - dapat diubah oleh Admin Klasis]\n2. [Misi kedua GKII Daerah Baliem Tengah - dapat diubah oleh Admin Klasis]\n3. [Misi ketiga GKII Daerah Baliem Tengah - dapat diubah oleh Admin Klasis]", 'type' => 'textarea'],
            ['key' => 'kontak_whatsapp', 'value' => '6281200000000', 'type' => 'text'],
            ['key' => 'kontak_email', 'value' => 'sekretariat@gkiibaliemtengah.or.id', 'type' => 'text'],
            ['key' => 'kontak_alamat', 'value' => 'Kantor Badan Pengurus Daerah (BPD) GKII Daerah Baliem Tengah, Wamena, Kabupaten Jayawijaya, Papua Pegunungan', 'type' => 'textarea'],
            ['key' => 'sosmed_facebook', 'value' => 'https://facebook.com', 'type' => 'text'],
            ['key' => 'sosmed_instagram', 'value' => 'https://instagram.com', 'type' => 'text'],
            ['key' => 'footer_text', 'value' => '© 2026 Gereja Kemah Injil Indonesia (GKII) Daerah Baliem Tengah. Hak Cipta Dilindungi.', 'type' => 'text'],
        ];

        foreach ($settings as $item) {
            WebsiteSetting::updateOrCreate(['key' => $item['key']], $item);
        }

        // 3. Struktur Organisasi Resmi GKII Daerah Baliem Tengah
        $inti = [
            ['jabatan' => 'Ketua', 'nama_pejabat' => 'Pdt. Atius Yikwa, S.Th., M.Pd.', 'tingkat' => 'ketua', 'urutan' => 1],
            ['jabatan' => 'Wakil Ketua', 'nama_pejabat' => 'Pdt. Anton Ogaai, S.Th.', 'tingkat' => 'wakil_ketua', 'urutan' => 2],
            ['jabatan' => 'Sekretaris I', 'nama_pejabat' => 'Pdt. Weja Marian, S.Th.', 'tingkat' => 'sekretaris', 'urutan' => 3],
            ['jabatan' => 'Sekretaris II', 'nama_pejabat' => 'Rince Ripka Kogoya', 'tingkat' => 'sekretaris', 'urutan' => 4],
            ['jabatan' => 'Bendahara I', 'nama_pejabat' => 'Pdt. Tani Salamen, S.Th., M.Si.', 'tingkat' => 'bendahara', 'urutan' => 5],
            ['jabatan' => 'Bendahara II', 'nama_pejabat' => 'Yulianus Pabika, S.Pd.', 'tingkat' => 'bendahara', 'urutan' => 6],
        ];

        foreach ($inti as $pejabat) {
            StrukturOrganisasi::updateOrCreate(
                ['jabatan' => $pejabat['jabatan'], 'nama_pejabat' => $pejabat['nama_pejabat']],
                $pejabat
            );
        }

        // 4. Data 10 Komisi & Ketua Komisi
        $komisiList = [
            ['nama' => 'Pelayanan Anak dan Remaja', 'ketua' => 'Pdt. Endang Sudarningsi Yogobi, S.Th.', 'jabatan' => 'Ketua Komisi Pelayanan Anak dan Remaja', 'urutan' => 1],
            ['nama' => 'Pemuda', 'ketua' => 'Vic. Herlince B. Lendang, S.Pd.K.', 'jabatan' => 'Ketua Komisi Pemuda', 'urutan' => 2],
            ['nama' => 'Perkaria', 'ketua' => 'Ev. Esau Elosak', 'jabatan' => 'Ketua Komisi Perkaria', 'urutan' => 3],
            ['nama' => 'Perkawan', 'ketua' => 'Kevira Haluk, A.Md.Pd., S.Kom.', 'jabatan' => 'Ketua Komisi Perkawan', 'urutan' => 4],
            ['nama' => 'Penginjilan', 'ketua' => 'Vic. Imanuel Wantik, S.Pak.', 'jabatan' => 'Ketua Komisi Penginjilan', 'urutan' => 5],
            ['nama' => 'Pendidikan', 'ketua' => 'A. Jhon Walela, S.Pd., M.M.', 'jabatan' => 'Ketua Komisi Pendidikan', 'urutan' => 6],
            ['nama' => 'Pembangunan', 'ketua' => 'Opius Yikwa, S.Ip.', 'jabatan' => 'Ketua Komisi Pembangunan', 'urutan' => 7],
            ['nama' => 'Sosial dan Tanggap Bencana', 'ketua' => 'Dr. Roni Ogai', 'jabatan' => 'Ketua Komisi Sosial dan Tanggap Bencana', 'urutan' => 8],
            ['nama' => 'Litbang dan Multimedia', 'ketua' => 'Vic. Yonatan S. Duwiri, S.Th.', 'jabatan' => 'Ketua Komisi Litbang dan Multimedia', 'urutan' => 9],
            ['nama' => 'LP2KI2 Baliem Tengah', 'ketua' => 'Marthen Medlama, S.Pd., M.Si., MTESOL', 'jabatan' => 'Ketua LP2KI2 Baliem Tengah', 'urutan' => 10],
        ];

        foreach ($komisiList as $k) {
            $komisi = Komisi::updateOrCreate(
                ['nama_komisi' => $k['nama']],
                ['urutan' => $k['urutan']]
            );

            StrukturOrganisasi::updateOrCreate(
                ['jabatan' => $k['jabatan'], 'nama_pejabat' => $k['ketua']],
                [
                    'komisi_id' => $komisi->id,
                    'tingkat' => 'ketua_komisi',
                    'urutan' => $k['urutan'],
                ]
            );
        }
    }
}