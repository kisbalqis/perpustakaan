<div class="modal fade" id="editAnggotaModal{{ $anggota->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">


            <div class="modal-header bg-warning">
                <h5 class="modal-title text-dark">Edit Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">No Anggota</label>
                        <input type="text" name="no_anggota"
                               class="form-control"
                               value="{{ old('no_anggota', $anggota->no_anggota) }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama"
                               class="form-control"
                               value="{{ old('nama', $anggota->nama) }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir"
                               class="form-control"
                               value="{{ old('tanggal_lahir', \Carbon\Carbon::parse($anggota->tanggal_lahir)->format('Y-m-d')) }}"
                               required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>
