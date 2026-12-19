<?php

namespace Database\Seeders;

use App\Models\{Dokumen, Lamaran, Lowongan, Pelamar, Posisi, Seleksi, Wawancara};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class RekrutmenSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Posisi (5 record)
        $posisi = collect([
            ['Software Engineer', 'Teknologi Informasi', 'Membangun dan memelihara aplikasi perusahaan.'],
            ['UI/UX Designer', 'Teknologi Informasi', 'Merancang antarmuka dan pengalaman pengguna.'],
            ['Akuntan', 'Keuangan', 'Mengelola pembukuan dan laporan keuangan.'],
            ['HR Officer', 'Sumber Daya Manusia', 'Mengelola rekrutmen dan administrasi karyawan.'],
            ['Digital Marketing', 'Pemasaran', 'Mengelola kampanye pemasaran digital.'],
            ['Data Analyst', 'Teknologi Informasi', 'Mengolah data menjadi wawasan bisnis.'],
            ['Customer Service', 'Operasional', 'Melayani dan menyelesaikan keluhan pelanggan.'],
            ['Staf Administrasi', 'Umum', 'Mengelola arsip dan administrasi kantor.'],
        ])->map(fn ($p) => Posisi::create(['nama' => $p[0], 'departemen' => $p[1], 'deskripsi' => $p[2]]));

        // 2. Lowongan (12 record, FK ke posisi). Indeks 5 sengaja ditutup tanpa pelamar (demo LEFT JOIN)
        $lowongan = collect([
            ['p' => 0, 'judul' => 'Backend Developer Laravel', 'tipe' => 'Penuh Waktu', 'lokasi' => 'Surabaya', 'gaji' => 'Rp 8 - 12 juta', 'kuota' => 3, 'hari' => 30,
                'desc' => 'Membangun dan memelihara REST API serta modul internal perusahaan menggunakan Laravel. Bekerja bersama tim frontend dan analis bisnis dalam siklus sprint dua mingguan.',
                'req' => "Minimal S1 Teknik Informatika atau setara\nMenguasai PHP, Laravel, dan MySQL\nTerbiasa memakai Git\nPengalaman membuat REST API menjadi nilai tambah"],
            ['p' => 0, 'judul' => 'Frontend Developer', 'tipe' => 'Penuh Waktu', 'lokasi' => 'Surabaya', 'gaji' => 'Rp 7 - 10 juta', 'kuota' => 2, 'hari' => 21,
                'desc' => 'Mengembangkan antarmuka web yang responsif dan mudah dipakai, serta bekerja sama dengan desainer untuk menerjemahkan desain menjadi halaman nyata.',
                'req' => "Menguasai HTML, CSS, dan JavaScript\nPaham dasar Bootstrap atau Tailwind\nMemiliki portofolio proyek web\nTeliti terhadap detail tampilan"],
            ['p' => 1, 'judul' => 'UI/UX Designer Junior', 'tipe' => 'Kontrak', 'lokasi' => 'Jarak jauh', 'gaji' => 'Rp 5 - 7 juta', 'kuota' => 1, 'hari' => 14,
                'desc' => 'Merancang alur dan tampilan aplikasi internal, membuat wireframe hingga prototipe, dan melakukan uji kegunaan sederhana bersama pengguna.',
                'req' => "Menguasai Figma\nMemahami prinsip dasar UX\nMemiliki portofolio desain minimal tiga proyek\nMampu menerima masukan dengan baik"],
            ['p' => 2, 'judul' => 'Staf Akuntansi', 'tipe' => 'Penuh Waktu', 'lokasi' => 'Surabaya', 'gaji' => 'Rp 5 - 6,5 juta', 'kuota' => 2, 'hari' => 10,
                'desc' => 'Mencatat transaksi harian, menyusun laporan keuangan bulanan, dan membantu proses rekonsiliasi bank.',
                'req' => "Minimal D3 Akuntansi\nMenguasai Microsoft Excel\nTeliti dan jujur\nPengalaman memakai software akuntansi menjadi nilai tambah"],
            ['p' => 3, 'judul' => 'HR Officer Rekrutmen', 'tipe' => 'Penuh Waktu', 'lokasi' => 'Sidoarjo', 'gaji' => 'Rp 5,5 - 7 juta', 'kuota' => 1, 'hari' => 25,
                'desc' => 'Mengelola proses rekrutmen dari penyaringan CV, penjadwalan wawancara, hingga pengumuman hasil seleksi.',
                'req' => "Minimal S1 Psikologi, Manajemen, atau sejenis\nKomunikasi yang baik\nTerbiasa memakai spreadsheet\nBersedia belajar sistem informasi rekrutmen"],
            ['p' => 4, 'judul' => 'Digital Marketing Specialist', 'tipe' => 'Penuh Waktu', 'lokasi' => 'Surabaya', 'gaji' => 'Rp 6 - 8 juta', 'kuota' => 2, 'hari' => -2,
                'desc' => 'Merencanakan dan menjalankan kampanye iklan digital serta menganalisis performanya setiap pekan.',
                'req' => "Pengalaman mengelola iklan media sosial\nMemahami analitik dasar\nKreatif dan komunikatif"],
            ['p' => 5, 'judul' => 'Data Analyst Junior', 'tipe' => 'Penuh Waktu', 'lokasi' => 'Surabaya', 'gaji' => 'Rp 7 - 9 juta', 'kuota' => 2, 'hari' => 3,
                'desc' => 'Mengolah data operasional menjadi laporan dan dashboard yang membantu manajemen mengambil keputusan.',
                'req' => "Menguasai SQL dan Excel\nMemahami dasar statistik\nTerbiasa membuat visualisasi data\nTeliti dan analitis"],
            ['p' => 6, 'judul' => 'Customer Service', 'tipe' => 'Kontrak', 'lokasi' => 'Surabaya', 'gaji' => 'Rp 4,5 - 5,5 juta', 'kuota' => 4, 'hari' => 18,
                'desc' => 'Melayani pertanyaan pelanggan melalui telepon dan chat serta mencatat setiap keluhan hingga terselesaikan.',
                'req' => "Minimal SMA/SMK\nKomunikasi santun dan jelas\nBersedia bekerja dengan sistem shift\nMampu mengoperasikan komputer"],
            ['p' => 7, 'judul' => 'Staf Administrasi Umum', 'tipe' => 'Magang', 'lokasi' => 'Sidoarjo', 'gaji' => 'Uang saku Rp 2 juta', 'kuota' => 2, 'hari' => 12,
                'desc' => 'Membantu pengarsipan dokumen, input data, dan korespondensi kantor selama masa magang tiga bulan.',
                'req' => "Mahasiswa aktif atau lulusan baru\nMenguasai Microsoft Office\nRapi dan disiplin\nBersedia magang penuh waktu selama tiga bulan"],
            ['p' => 0, 'judul' => 'Mobile Developer Flutter', 'tipe' => 'Penuh Waktu', 'lokasi' => 'Jarak jauh', 'gaji' => 'Rp 9 - 13 juta', 'kuota' => 1, 'hari' => 28,
                'desc' => 'Mengembangkan aplikasi mobile lintas platform untuk layanan pelanggan, mulai dari fitur baru hingga perbaikan performa.',
                'req' => "Menguasai Dart dan Flutter\nPernah merilis aplikasi ke Play Store atau App Store\nMemahami konsumsi REST API"],
            ['p' => 4, 'judul' => 'Content Creator', 'tipe' => 'Paruh Waktu', 'lokasi' => 'Surabaya', 'gaji' => 'Rp 3 - 4 juta', 'kuota' => 2, 'hari' => 6,
                'desc' => 'Membuat konten foto dan video pendek untuk media sosial perusahaan sesuai kalender konten bulanan.',
                'req' => "Terbiasa mengedit foto dan video\nMemahami tren media sosial\nMemiliki portofolio konten"],
            ['p' => 2, 'judul' => 'Internal Auditor', 'tipe' => 'Penuh Waktu', 'lokasi' => 'Surabaya', 'gaji' => 'Rp 8 - 11 juta', 'kuota' => 1, 'hari' => 40,
                'desc' => 'Memeriksa kepatuhan proses bisnis terhadap kebijakan perusahaan dan menyusun rekomendasi perbaikan.',
                'req' => "Minimal S1 Akuntansi\nMemahami standar audit internal\nIntegritas tinggi\nMampu menyusun laporan yang jelas"],
            // Sengaja berstatus buka tetapi tanggal tutup sudah lewat: dipakai untuk demo `php artisan lowongan:tutup-kadaluarsa`
            ['p' => 7, 'judul' => 'Staf Gudang', 'tipe' => 'Kontrak', 'lokasi' => 'Sidoarjo', 'gaji' => 'Rp 4,5 juta', 'kuota' => 2, 'hari' => -1, 'status' => 'buka',
                'desc' => 'Mencatat barang masuk dan keluar serta menjaga kerapian gudang.',
                'req' => "Teliti dan jujur\nBersedia bekerja dengan sistem shift\nSehat jasmani"],
        ])->map(fn ($l, $i) => Lowongan::create([
            'posisi_id' => $posisi[$l['p']]->id,
            'judul' => $l['judul'],
            'deskripsi' => $l['desc'],
            'persyaratan' => $l['req'],
            'lokasi' => $l['lokasi'],
            'tipe' => $l['tipe'],
            'gaji' => $l['gaji'],
            'kuota' => $l['kuota'],
            'status' => $l['status'] ?? ($l['hari'] > 0 ? 'buka' : 'tutup'),
            'tanggal_buka' => now()->subDays(26 - $i * 2),
            'tanggal_tutup' => now()->addDays($l['hari']),
        ]));

        // 3. Pelamar (8 record)
        $pelamar = collect([
            ['Budi Santoso', 'budi@example.com', 'S1'],
            ['Siti Aminah', 'siti@example.com', 'S1'],
            ['Andi Wijaya', 'andi@example.com', 'D3'],
            ['Dewi Lestari', 'dewi@example.com', 'S2'],
            ['Rizky Pratama', 'rizky@example.com', 'S1'],
            ['Nur Hidayah', 'nur@example.com', 'SMA'],
            ['Fajar Nugroho', 'fajar@example.com', 'S1'],
            ['Maya Putri', 'maya@example.com', 'D3'],
        ])->map(fn ($p, $i) => Pelamar::create([
            'nama' => $p[0], 'email' => $p[1], 'pendidikan' => $p[2],
            'telepon' => '0812345678' . $i,
            'tanggal_lahir' => now()->subYears(22 + $i)->toDateString(),
            'alamat' => 'Surabaya, Jawa Timur',
        ]));

        // 4. Lamaran (10 record: pelamar x lowongan)
        $pasangan = [
            [0, 0, 'wawancara'], [1, 0, 'lulus_administrasi'], [2, 1, 'diproses'],
            [3, 2, 'diterima'], [4, 3, 'ditolak'], [5, 3, 'diproses'],
            [6, 4, 'diproses'], [7, 2, 'diproses'], [0, 1, 'diproses'], [3, 0, 'diproses'],
        ];
        $lamaran = collect($pasangan)->map(fn ($p, $i) => Lamaran::create([
            'pelamar_id' => $pelamar[$p[0]]->id,
            'lowongan_id' => $lowongan[$p[1]]->id,
            'status' => $p[2],
            'tanggal_lamar' => now()->subDays(20 - $i),
        ]));

        // 5. Dokumen (8 record + file PDF contoh di storage/app/public/dokumen)
        $pdf = "%PDF-1.1\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n"
            . "3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 200 100]>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF";
        foreach ($pelamar as $i => $p) {
            Storage::disk('public')->put("dokumen/contoh-cv-{$i}.pdf", $pdf);
            Dokumen::create([
                'pelamar_id' => $p->id,
                'jenis' => $i % 2 ? 'Ijazah' : 'CV',
                'file_path' => "dokumen/contoh-cv-{$i}.pdf",
                'nama_asli' => 'contoh-' . strtolower(explode(' ', $p->nama)[0]) . '.pdf',
            ]);
        }

        // 6. Seleksi (6 record; lamaran lain sengaja belum diseleksi -> demo RIGHT JOIN)
        $seleksi = [
            [0, 'Administrasi', 85, 'lulus'], [0, 'Wawancara HR', 78, 'menunggu'],
            [1, 'Administrasi', 80, 'lulus'], [3, 'Administrasi', 90, 'lulus'],
            [3, 'Wawancara User', 88, 'lulus'], [4, 'Administrasi', 45, 'tidak_lulus'],
        ];
        foreach ($seleksi as $s) {
            Seleksi::create([
                'lamaran_id' => $lamaran[$s[0]]->id, 'tahap' => $s[1], 'nilai' => $s[2], 'hasil' => $s[3],
                'catatan' => 'Catatan penilai untuk tahap ' . $s[1] . '.',
                'tanggal_seleksi' => now()->subDays(5),
            ]);
        }

        // 7. Wawancara (6 record)
        $jadwal = [
            [0, 1, '09:30', 'Ruang Meeting Lt. 2', 'Bu Ratna (HR)'],
            [1, 2, '13:00', 'Zoom (tautan dikirim lewat email)', 'Pak Hendra (Engineering Manager)'],
            [3, 3, '10:00', 'Ruang Meeting Lt. 1', 'Bu Ratna (HR)'],
            [2, 4, '14:30', 'Zoom (tautan dikirim lewat email)', 'Bu Wulan (Design Lead)'],
            [4, 5, '09:00', 'Ruang Meeting Lt. 2', 'Pak Dimas (Keuangan)'],
            [5, 6, '15:00', 'Ruang Meeting Lt. 1', 'Bu Ratna (HR)'],
        ];
        foreach ($jadwal as $j) {
            Wawancara::create([
                'lamaran_id' => $lamaran[$j[0]]->id,
                'tanggal' => now()->addDays($j[1])->toDateString(),
                'jam' => $j[2], 'tempat' => $j[3], 'pewawancara' => $j[4],
            ]);
        }

        // 8. Pelamar tambahan dari Factory + Faker agar data lebih bervariasi
        $terbuka = $lowongan->filter(fn ($l) => $l->status === 'buka' && $l->tanggal_tutup->isFuture())->values();
        Pelamar::factory(12)->create()->each(function ($p) use ($terbuka) {
            $terbuka->random(rand(1, 2))->each(fn ($l) => Lamaran::firstOrCreate(
                ['pelamar_id' => $p->id, 'lowongan_id' => $l->id],
                ['status' => collect(array_keys(Lamaran::STATUS))->random(), 'tanggal_lamar' => now()->subDays(rand(1, 14))]
            ));
        });
    }
}
