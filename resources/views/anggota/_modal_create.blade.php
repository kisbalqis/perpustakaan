<div class="modal fade" id="createAnggotaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-sm">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Anggota</h5>
                <button type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf

                <div class="modal-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">No Anggota</label>
                        <input type="text"
                            name="no_anggota"
                            class="form-control"
                            value="{{ old('no_anggota') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text"
                            name="nama"
                            class="form-control"
                            value="{{ old('nama') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date"
                            name="tanggal_lahir"
                            class="form-control"
                            value="{{ old('tanggal_lahir') }}"
                            required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary btn-sm">Simpan</button>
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
