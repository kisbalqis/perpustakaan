<div class="modal fade" id="kembaliModal{{ $peminjaman->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('peminjaman.kembalikan', $peminjaman->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Kembalikan Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p>
                        Yakin ingin mengembalikan buku:
                    </p>

                    <ul class="mb-0">
                        <li><strong>Judul:</strong> {{ $peminjaman->buku->judul_buku }}</li>
                        <li><strong>Peminjam:</strong> {{ $peminjaman->anggota->nama }}</li>
                    </ul>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success btn-sm">
                        Kembalikan
                    </button>
                    <button type="button"
                        class="btn btn-secondary btn-sm"
                        data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
