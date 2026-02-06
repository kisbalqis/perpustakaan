<div class="modal fade" id="hapusPeminjamanModal{{ $peminjaman->id }}" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Hapus Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('peminjaman.destroy', $peminjaman->id) }}"
                method="POST"
                class="modal-content">

                @csrf
                @method('DELETE')


                <div class="modal-body">
                    <p class="mb-0">
                        Yakin hapus peminjaman:
                    </p>
                    <ul class="mb-0">
                        <li><strong>{{ $peminjaman->anggota->nama }}</strong></li>
                        <li><strong>{{ $peminjaman->buku->judul_buku }}</strong></li>
                    </ul>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-danger btn-sm">Hapus</button>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
