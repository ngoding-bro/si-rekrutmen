@props(['action'])
<form action="{{ $action }}" method="POST" class="d-inline" data-confirm="Data yang dihapus tidak bisa dikembalikan.">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3"></i> Hapus</button>
</form>
