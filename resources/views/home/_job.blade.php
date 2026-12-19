@php $sisa = today()->diffInDays($l->tanggal_tutup, false); @endphp
<a href="{{ route('karir.show', $l) }}" class="job-card {{ $l->terbuka ? '' : 'closed' }}">
    <div class="d-flex justify-content-between align-items-start gap-2">
        <span class="dept">{{ $l->posisi->departemen }}</span>
        @if(! $l->terbuka)<span class="badge text-bg-secondary">Ditutup</span>
        @elseif($sisa <= 7)<span class="badge badge-soon">Segera berakhir</span>
        @else<span class="small text-muted">{{ $l->lamarans_count }} pelamar</span>@endif
    </div>
    <h3>{{ $l->judul }}</h3>
    <div class="job-tags">
        <span><i class="bi bi-geo-alt"></i> {{ $l->lokasi }}</span>
        <span><i class="bi bi-briefcase"></i> {{ $l->tipe }}</span>
        @if($l->gaji)<span><i class="bi bi-cash-stack"></i> {{ $l->gaji }}</span>@endif
    </div>
    <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($l->deskripsi, 95) }}</p>
    <div class="job-foot">
        <span><i class="bi bi-person-plus"></i> Kuota {{ $l->kuota }}</span>
        <span><i class="bi bi-hourglass-split"></i> {{ $l->terbuka ? 'Tutup ' . $l->tanggal_tutup->diffForHumans() : 'Ditutup ' . $l->tanggal_tutup->translatedFormat('d M Y') }}</span>
    </div>
</a>
