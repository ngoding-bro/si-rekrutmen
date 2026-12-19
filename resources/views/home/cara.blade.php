@extends('layouts.public')
@section('title', 'Cara Melamar')
@section('content')
<section class="page-head">
    <div class="container">
        <h1>Cara melamar</h1>
        <p class="lead text-muted mb-0">Dari memilih lowongan sampai menerima hasil, ini yang akan kamu lalui.</p>
    </div>
</section>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            @php
                $langkah = [
                    ['search', 'Pilih lowongan', 'Buka halaman Lowongan, lalu cari memakai kata kunci, departemen, atau tipe kerja. Baca deskripsi dan persyaratan di halaman detail sebelum memutuskan melamar.'],
                    ['file-earmark-arrow-up', 'Isi form dan unggah CV', 'Isi nama, email, nomor telepon, dan pendidikan terakhir. Unggah CV dalam format PDF, DOC, atau DOCX dengan ukuran maksimal 4 MB. Gunakan email dan nomor telepon yang aktif karena keduanya dipakai untuk mengecek status.'],
                    ['clipboard-check', 'Ikuti tahap seleksi', 'Tim rekrutmen memeriksa lamaranmu lalu menjalankan tahap seleksi. Tahapan yang dijalankan bisa berbeda untuk tiap lowongan.'],
                    ['trophy', 'Terima hasil', 'Setelah seluruh tahap selesai, status lamaranmu berubah menjadi Diterima atau Ditolak. Kamu bisa melihatnya kapan saja di halaman Cek status.'],
                ];
                $tahap = [
                    'Administrasi' => 'Pemeriksaan kelengkapan data dan kesesuaian CV dengan persyaratan lowongan.',
                    'Tes Tulis' => 'Tes untuk mengukur kemampuan dasar yang dibutuhkan pada posisi tersebut.',
                    'Wawancara HR' => 'Perbincangan tentang latar belakang, motivasi, dan harapanmu bersama tim HR.',
                    'Wawancara User' => 'Wawancara dengan calon atasan atau tim tempat kamu akan bekerja.',
                ];
                $arti = [
                    'diproses' => 'Lamaranmu sudah masuk dan menunggu diperiksa.',
                    'lulus_administrasi' => 'Data dan CV-mu memenuhi syarat, lanjut ke tahap berikutnya.',
                    'wawancara' => 'Kamu sedang atau akan menjalani wawancara.',
                    'diterima' => 'Selamat, kamu diterima pada posisi ini.',
                    'ditolak' => 'Lamaranmu belum dapat dilanjutkan untuk lowongan ini.',
                ];
            @endphp

            @foreach($langkah as $i => [$ic, $judul, $isi])
                <div class="how-step">
                    <div class="how-no">{{ $i + 1 }}</div>
                    <div><h4 class="mb-1"><i class="bi bi-{{ $ic }} me-2 text-muted"></i>{{ $judul }}</h4><p class="text-muted mb-0">{{ $isi }}</p></div>
                </div>
            @endforeach

            <h3 class="mt-5 mb-3">Tahap seleksi</h3>
            <div class="row g-3">
                @foreach($tahap as $nama => $isi)
                    <div class="col-sm-6"><div class="card h-100"><div class="card-body">
                        <div class="fw-bold mb-1">{{ $nama }}</div><div class="small text-muted">{{ $isi }}</div>
                    </div></div></div>
                @endforeach
            </div>

            <h3 class="mt-5 mb-3">Arti status lamaran</h3>
            <div class="card"><ul class="list-group list-group-flush">
                @foreach(\App\Models\Lamaran::STATUS as $k => $label)
                    <li class="list-group-item d-flex align-items-center gap-3 py-3">
                        <span class="badge text-bg-{{ ['diterima' => 'success', 'ditolak' => 'danger', 'wawancara' => 'info', 'lulus_administrasi' => 'primary'][$k] ?? 'secondary' }}" style="min-width:140px">{{ $label }}</span>
                        <span class="text-muted">{{ $arti[$k] }}</span>
                    </li>
                @endforeach
            </ul></div>

            <h3 class="mt-5 mb-3">Pertanyaan yang sering diajukan</h3>
            <div class="accordion faq" id="faq">
                @foreach([
                    ['Apakah melamar dikenai biaya?', 'Tidak. Melamar lewat portal ini gratis.'],
                    ['Format dan ukuran CV apa yang diterima?', 'PDF, DOC, dan DOCX dengan ukuran maksimal 4 MB.'],
                    ['Boleh melamar lebih dari satu lowongan?', 'Boleh. Kamu bisa melamar ke beberapa lowongan, tetapi satu email hanya dapat melamar sekali pada lowongan yang sama.'],
                    ['Bagaimana cara mengetahui status lamaran?', 'Buka halaman Cek status, lalu masukkan email dan nomor telepon yang kamu pakai saat melamar.'],
                    ['Kenapa tombol lamar tidak muncul?', 'Lowongan tersebut sudah ditutup, karena melewati tanggal penutupan atau ditutup oleh tim rekrutmen.'],
                    ['Dokumen apa saja yang perlu disiapkan?', 'Saat melamar cukup CV. Dokumen lain seperti ijazah, transkrip nilai, KTP, atau sertifikat dapat diminta tim rekrutmen pada tahap selanjutnya.'],
                ] as $i => [$tanya, $jawab])
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#f{{ $i }}">{{ $tanya }}</button></h2>
                        <div id="f{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faq"><div class="accordion-body text-muted">{{ $jawab }}</div></div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card apply-card"><div class="card-body p-4">
                <h4>Siap melamar?</h4>
                <p class="text-muted">Lihat lowongan yang sedang dibuka dan kirim lamaranmu hari ini.</p>
                <a href="{{ route('karir.index') }}" class="btn btn-sun w-100 mb-2">Lihat lowongan</a>
                <a href="{{ route('status') }}" class="btn btn-outline-primary w-100">Cek status lamaran</a>
                <hr>
                <div class="fw-semibold mb-2">Tips singkat</div>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-1">Pakai email dan nomor telepon yang aktif.</li>
                    <li class="mb-1">Sesuaikan CV dengan persyaratan lowongan.</li>
                    <li class="mb-1">Cek status secara berkala.</li>
                    <li>Simpan email yang kamu pakai melamar.</li>
                </ul>
            </div></div>
        </div>
    </div>
</div>
@endsection
