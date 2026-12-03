<div class="btn-group" role="group">
    <button type="button" class="btn btn-sm btn-primary btn-edit-matkul" title="Edit Mata Kuliah"
        data-action="{{ route(auth()->user()->prefix . 'akademik.mata-kuliah-update', $item->code) }}"
        data-code="{{ $item->code }}"
        data-name="{{ $item->name }}"
        data-kurikulum="{{ $item->kurikulum_id }}"
        data-prodi="{{ $item->prodi_id }}"
        data-requi="{{ $item->requi_id }}"
        data-dosen1="{{ $item->dosen1_id }}"
        data-dosen2="{{ $item->dosen2_id }}"
        data-dosen3="{{ $item->dosen3_id }}"
        data-semester="{{ $item->semester }}"
        data-bsks="{{ $item->bsks }}"
        data-desc="{{ $item->desc }}"
        data-status="{{ $item->status ?? 'Aktif' }}">
        <i class="fas fa-edit"></i>
    </button>
    <form action="{{ route(auth()->user()->prefix . 'akademik.mata-kuliah-delete', $item->code) }}" method="POST" class="d-inline" id="delete-form-{{ $item->code }}">
        @csrf
        @method('DELETE')
        <button type="button" class="btn btn-sm btn-danger" title="Hapus Mata Kuliah" onclick="confirmDelete('{{ $item->code }}')">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</div>
