<div class="toast-container position-fixed bottom-0 end-0 p-3">
    @if(session('success'))
        <div class="toast text-bg-dark border-0" role="status"><div class="d-flex">
            <div class="toast-body"><i class="bi bi-check-circle-fill text-warning me-2"></i>{{ session('success') }}</div>
            <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>
    @endif
    @if(session('error') || $errors->any())
        <div class="toast text-bg-dark border-0" role="alert"><div class="d-flex">
            <div class="toast-body"><i class="bi bi-exclamation-circle-fill text-danger me-2"></i>{{ session('error') ?? 'Ada isian yang belum benar. Periksa kolom yang ditandai merah.' }}</div>
            <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>
    @endif
</div>

<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content text-center p-3">
        <div class="modal-body">
            <div class="confirm-icon"><i class="bi bi-trash3"></i></div>
            <h5 class="mt-3">Hapus data ini?</h5>
            <p class="text-muted small mb-0" id="confirmText"></p>
        </div>
        <div class="d-flex gap-2 p-3 pt-0">
            <button class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">Batal</button>
            <button class="btn btn-danger flex-fill" id="confirmYes">Ya, hapus</button>
        </div>
    </div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
