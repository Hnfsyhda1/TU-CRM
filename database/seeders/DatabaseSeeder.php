<?php

namespace Database\Seeders;

use App\Models\BalasanTiket;
use App\Models\JenisDokumen;
use App\Models\KategoriLayanan;
use App\Models\PengajuanDokumen;
use App\Models\TiketCrm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        Storage::disk('public')->makeDirectory('syarat');
        Storage::disk('public')->makeDirectory('hasil');
        $samplePdf = "%PDF-1.4\n1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n2 0 obj<< /Type /Pages /Kids [3 0 R] /Count 1 >>endobj\n3 0 obj<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>endobj\n4 0 obj<< /Length 74 >>stream\nBT /F1 14 Tf 72 700 Td (Dokumen Resmi Tata Usaha Sekolah - Sistem CRM) Tj ET\nendstream\nendobj\n5 0 obj<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>endobj\nxref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n0000000365 00000 n \ntrailer<< /Size 6 /Root 1 0 R >>\nstartxref\n435\n%%EOF";
        Storage::disk('public')->put('syarat/contoh_berkas_syarat.pdf', $samplePdf);
        Storage::disk('public')->put('hasil/contoh_surat_resmi_tu.pdf', $samplePdf);

        // 1. 2 Akun Admin Tata Usaha
        $admins = [
            User::create([
                'name' => 'Rina Kartika, S.Adm.',
                'email' => 'admin1@sekolah.sch.id',
                'password' => $password,
                'role' => 'admin',
                'nomor_induk' => '198804122015032001',
                'no_telepon' => '081280001001',
            ]),
            User::create([
                'name' => 'Dedi Kurniawan, S.Kom.',
                'email' => 'admin2@sekolah.sch.id',
                'password' => $password,
                'role' => 'admin',
                'nomor_induk' => '199207192019031004',
                'no_telepon' => '081280001002',
            ]),
        ];

        // 2. 15 Akun Siswa
        $namaSiswa = [
            'Ahmad Fauzi', 'Siti Rahma', 'Muhammad Rizky Pratama', 'Nabila Putri Azzahra',
            'Dimas Saputra', 'Anisa Fitriani', 'Fajar Nugroho', 'Dewi Lestari',
            'Bagas Ramadhan', 'Putri Indah Permata', 'Rendi Setiawan', 'Aulia Zahra',
            'Ilham Maulana', 'Intan Nuraini', 'Galih Wicaksono',
        ];
        $siswaUsers = [];
        foreach ($namaSiswa as $i => $nama) {
            $num = $i + 1;
            $siswaUsers[] = User::create([
                'name' => $nama,
                'email' => "siswa{$num}@sekolah.sch.id",
                'password' => $password,
                'role' => 'siswa',
                'nomor_induk' => '2410' . str_pad((string) $num, 4, '0', STR_PAD_LEFT),
                'no_telepon' => '08571100' . str_pad((string) $num, 4, '0', STR_PAD_LEFT),
            ]);
        }

        // 3. 15 Akun Orang Tua / Wali Murid
        $namaOrtu = [
            'Bpk. Hendra Gunawan', 'Ibu Sri Wahyuni', 'Bpk. Bambang Sutrisno', 'Ibu Ratna Sari',
            'Bpk. Agus Salim', 'Ibu Yanti Susilowati', 'Bpk. Rudi Hartono', 'Ibu Nurhayati',
            'Bpk. Eko Prasetyo', 'Ibu Siti Aminah', 'Bpk. Wahyu Hidayat', 'Ibu Endang Lestari',
            'Bpk. Slamet Riyadi', 'Ibu Dewi Anggraini', 'Bpk. Taufik Hidayat',
        ];
        $ortuUsers = [];
        foreach ($namaOrtu as $i => $nama) {
            $num = $i + 1;
            $ortuUsers[] = User::create([
                'name' => $nama,
                'email' => "ortu{$num}@sekolah.sch.id",
                'password' => $password,
                'role' => 'orangtua',
                'nomor_induk' => '3674' . str_pad((string) $num, 6, '0', STR_PAD_LEFT),
                'no_telepon' => '08139900' . str_pad((string) $num, 4, '0', STR_PAD_LEFT),
            ]);
        }

        // 4. 5 Data Master Kategori Layanan CRM
        $kategoriList = [
            ['nama_kategori' => 'Administrasi Akademik & Rapor', 'deskripsi' => 'Pertanyaan dan kendala terkait akses rapor digital, NISN, serta data pokok siswa.'],
            ['nama_kategori' => 'Keuangan & Administrasi SPP', 'deskripsi' => 'Konfirmasi bukti pembayaran, keringanan biaya pendidikan, dan administrasi keuangan.'],
            ['nama_kategori' => 'Kesiswaan & Tata Tertib', 'deskripsi' => 'Konsultasi perizinan siswa, surat panggilan orang tua, dan pembinaan kesiswaan.'],
            ['nama_kategori' => 'Beasiswa & Bantuan Pendidikan', 'deskripsi' => 'Informasi dan kendala berkas Program Indonesia Pintar (PIP) maupun beasiswa prestasi.'],
            ['nama_kategori' => 'Fasilitas & Layanan Umum', 'deskripsi' => 'Masukan serta pelaporan sarana prasarana sekolah dan pelayanan loket Tata Usaha.'],
        ];
        $kategoris = [];
        foreach ($kategoriList as $kat) {
            $kategoris[] = KategoriLayanan::create($kat);
        }

        // 5. 5 Data Master Jenis Dokumen
        $dokumenList = [
            [
                'nama_dokumen' => 'Surat Keterangan Aktif Siswa',
                'syarat' => 'Scan Kartu Pelajar atau halaman identitas Rapor semester terakhir (Format PDF/JPG/PNG, maks. 2 MB).',
            ],
            [
                'nama_dokumen' => 'Legalisir Rapor / Ijazah',
                'syarat' => 'Scan dokumen asli rapor/ijazah yang akan dilegalisir dalam satu berkas PDF (maks. 2 MB).',
            ],
            [
                'nama_dokumen' => 'Surat Keterangan Berkelakuan Baik',
                'syarat' => 'Scan Kartu Pelajar dan surat pengantar dari Wali Kelas (Format PDF/JPG/PNG, maks. 2 MB).',
            ],
            [
                'nama_dokumen' => 'Surat Rekomendasi Beasiswa / KIP',
                'syarat' => 'Scan Kartu Keluarga (KK), Kartu Pelajar, dan transkrip nilai semester terakhir (maks. 2 MB).',
            ],
            [
                'nama_dokumen' => 'Surat Keterangan Pindah Sekolah (Mutasi)',
                'syarat' => 'Scan surat permohonan orang tua bermaterai dan surat penerimaan dari sekolah tujuan (maks. 2 MB).',
            ],
        ];
        $jenisDokumens = [];
        foreach ($dokumenList as $dok) {
            $jenisDokumens[] = JenisDokumen::create($dok);
        }

        // 6. 25 Transaksi Pengajuan Dokumen (PJU-001 .. PJU-025)
        $keperluanContoh = [
            'Persyaratan administrasi pendaftaran lomba olimpiade sains tingkat kota.',
            'Kelengkapan berkas pengajuan beasiswa prestasi akademik semester ganjil.',
            'Keperluan administrasi perpanjangan kepesertaan BPJS Kesehatan keluarga.',
            'Persyaratan pendaftaran seleksi masuk perguruan tinggi jalur prestasi.',
            'Kelengkapan dokumen administrasi tunjangan anak pada instansi orang tua.',
        ];
        $statusPengajuanPool = [
            'Selesai', 'Selesai', 'Selesai', 'Selesai', 'Selesai',
            'Selesai', 'Selesai', 'Selesai', 'Selesai', 'Selesai',
            'Diproses', 'Diproses', 'Diproses', 'Diproses', 'Diproses',
            'Menunggu', 'Menunggu', 'Menunggu', 'Menunggu', 'Menunggu',
            'Menunggu', 'Menunggu', 'Ditolak', 'Ditolak', 'Ditolak',
        ];

        for ($i = 1; $i <= 25; $i++) {
            $kode = 'PJU-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
            $pemohon = ($i % 4 === 0) ? $ortuUsers[($i - 1) % 15] : $siswaUsers[($i - 1) % 15];
            $jenis = $jenisDokumens[($i - 1) % 5];
            $status = $statusPengajuanPool[$i - 1];

            PengajuanDokumen::create([
                'id_pengajuan' => $kode,
                'id_siswa' => $pemohon->id,
                'id_jenis_dokumen' => $jenis->id_jenis_dokumen,
                'keperluan' => $keperluanContoh[($i - 1) % 5],
                'file_syarat' => 'syarat/contoh_berkas_syarat.pdf',
                'file_hasil' => $status === 'Selesai' ? 'hasil/contoh_surat_resmi_tu.pdf' : null,
                'status_pengajuan' => $status,
                'catatan_admin' => $status === 'Ditolak'
                    ? 'Berkas pindaian Kartu Pelajar kurang terbaca, mohon unggah ulang dengan resolusi lebih jelas.'
                    : null,
                'created_at' => now()->subDays(26 - $i)->subHours($i % 6),
                'updated_at' => now()->subDays(26 - $i),
            ]);
        }

        // 7. 25 Tiket Pengaduan CRM (TKT-001 .. TKT-025)
        $subjekTiketContoh = [
            'Kendala Akses Portal Rapor Digital Semester Ganjil',
            'Perbaikan Penulisan Nama pada Data Pokok Siswa (Dapodik)',
            'Konfirmasi Verifikasi Bukti Transfer Administrasi Sekolah',
            'Pertanyaan Jadwal Pengambilan Berkas Beasiswa PIP',
            'Permohonan Informasi Prosedur Surat Keterangan Aktif Siswa',
        ];
        $deskripsiTiketContoh = [
            'Selamat pagi Bapak/Ibu Tata Usaha, akun portal rapor digital anak saya belum dapat diakses menggunakan NIS terdaftar. Mohon bantuannya untuk pengecekan.',
            'Mohon izin melaporkan terdapat perbedaan satu huruf pada ejaan nama anak saya di kartu identitas akademik. Berkas akta kelahiran siap kami lampirkan.',
            'Kami telah melakukan pembayaran administrasi sekolah melalui transfer bank kemarin sore, mohon konfirmasi apakah status pembayaran sudah terverifikasi.',
            'Selamat siang, kami ingin menanyakan kelengkapan dokumen tambahan dan jadwal pencairan bantuan pendidikan bagi siswa penerima rekomendasi.',
            'Mohon informasi estimasi waktu penerbitan surat keterangan aktif siswa untuk keperluan administrasi instansi.',
        ];
        $statusTiketPool = [
            'Selesai', 'Selesai', 'Selesai', 'Selesai', 'Selesai',
            'Selesai', 'Selesai', 'Selesai', 'Diproses', 'Diproses',
            'Diproses', 'Diproses', 'Diproses', 'Diproses', 'Diproses',
            'Buka', 'Buka', 'Buka', 'Buka', 'Buka',
            'Buka', 'Buka', 'Buka', 'Buka', 'Buka',
        ];

        $tikets = [];
        for ($i = 1; $i <= 25; $i++) {
            $kode = 'TKT-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
            $ortu = $ortuUsers[($i - 1) % 15];
            $kategori = $kategoris[($i - 1) % 5];
            $status = $statusTiketPool[$i - 1];

            $tikets[] = TiketCrm::create([
                'id_tiket' => $kode,
                'id_orangtua' => $ortu->id,
                'id_kategori' => $kategori->id_kategori,
                'subjek_tiket' => $subjekTiketContoh[($i - 1) % 5],
                'deskripsi' => $deskripsiTiketContoh[($i - 1) % 5],
                'status_tiket' => $status,
                'created_at' => now()->subDays(25 - $i)->subHours($i % 5),
                'updated_at' => now()->subDays(25 - $i),
            ]);
        }

        // 8. 10 Riwayat Balasan Tiket (tb_balasan_tiket)
        for ($i = 0; $i < 10; $i++) {
            $tiket = $tikets[$i];
            $isAdmin = ($i % 2 === 0);
            $pengirim = $isAdmin ? $admins[$i % 2] : User::find($tiket->id_orangtua);

            BalasanTiket::create([
                'id_tiket' => $tiket->id_tiket,
                'id_pengguna' => $pengirim->id,
                'isi_balasan' => $isAdmin
                    ? 'Terima kasih atas laporannya Bapak/Ibu. Tim Tata Usaha telah melakukan pengecekan dan memperbarui data terkait pada sistem akademik sekolah.'
                    : 'Baik Bapak/Ibu staf Tata Usaha, terima kasih banyak atas respons cepat dan bantuannya. Akses data sudah normal kembali.',
                'created_at' => now()->subDays(12 - $i)->addHours(2),
                'updated_at' => now()->subDays(12 - $i)->addHours(2),
            ]);
        }
    }
}