<div class="modal fade" id="hapusBukuModal{{ $buku->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="modal-content">
            @csrf
            @method('DELETE')

            <div class="modal-header">
                <h5 class="modal-title">Hapus Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>Yakin ingin menghapus buku:</p>
                <strong>{{ $buku->judul_buku }}</strong> ?
            </div>

            <div class="modal-footer">
                <button class="btn btn-danger btn-sm">Hapus</button>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
</div>
