<div class="modal fade" id="editBukuModal{{ $buku->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" class="modal-content">
                @csrf
                @method('PUT')

                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Edit Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul Buku</label>
                        <input type="text" name="judul_buku" class="form-control"
                            value="{{ $buku->judul_buku }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" class="form-control"
                            value="{{ $buku->penerbit }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Dimensi</label>
                        <input type="text" name="dimensi" class="form-control"
                            value="{{ $buku->dimensi }}">
                    </div>

                    <div class="mb-3">
                        <label>Stock</label>
                        <input type="number" name="stock" class="form-control"
                            value="{{ $buku->stock }}" min="0" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-warning btn-sm">Update</button>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>

    </div>
</div>
