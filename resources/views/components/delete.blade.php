@props(['action', 'pesan' => 'Data yang dihapus tidak bisa dikembalikan.'])
<form action="{{ $action }}" method="POST" class="d-inline" data-confirm="{{ $pesan }}">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3"></i> Hapus</button>
</form>
