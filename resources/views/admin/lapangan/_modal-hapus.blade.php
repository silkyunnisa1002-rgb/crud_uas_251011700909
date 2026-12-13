{{-- Modal konfirmasi hapus. Action form diisi lewat JavaScript (admin.js). --}}
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="formHapus" action="">
                @csrf
                @method('DELETE')

                <div class="modal-body text-center p-4 pt-5">
                    <div class="modal-icon"><i class="bi bi-trash3"></i></div>
                    <h2 class="h3 text-uppercase text-white" id="modalHapusLabel">Hapus data?</h2>
                    <p class="text-muted mb-0">
                        Data <strong class="text-white" id="namaHapus">lapangan</strong> akan dihapus permanen
                        beserta gambarnya. Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>

                <div class="modal-footer justify-content-center border-0 pb-4 gap-2">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger-maroon">
                        <i class="bi bi-trash3 me-1"></i> Ya, hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
