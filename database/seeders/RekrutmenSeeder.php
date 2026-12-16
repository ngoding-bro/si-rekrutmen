<?php

namespace Database\Seeders;

use App\Models\{Dokumen, Lamaran, Lowongan, Pelamar, Posisi, Seleksi};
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
        ])->map(fn ($p) => Posisi::create(['nama' => $p[0], 'departemen' => $p[1], 'deskripsi' => $p[2]]));

        // 2. Lowongan (6 record, FK ke posisi)
        $lowongan = collect([
            [0, 'Backend Developer Laravel', 3, 'buka'],
            [0, 'Frontend Developer', 2, 'buka'],
            [1, 'UI/UX Designer Junior', 1, 'buka'],
            [2, 'Staf Akuntansi', 2, 'buka'],
            [3, 'HR Officer Rekrutmen', 1, 'buka'],
            [4, 'Digital Marketing Specialist', 2, 'tutup'],   // belum ada pelamar (demo LEFT JOIN)
        ])->map(fn ($l, $i) => Lowongan::create([
            'posisi_id' => $posisi[$l[0]]->id,
            'judul' => $l[1],
            'deskripsi' => 'Dibutuhkan kandidat yang jujur, disiplin, dan mau belajar.',
            'kuota' => $l[2],
            'status' => $l[3],
            'tanggal_buka' => now()->subDays(30),
            'tanggal_tutup' => $l[3] === 'buka' ? now()->addDays(30) : now()->subDays(2),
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
    }
}
