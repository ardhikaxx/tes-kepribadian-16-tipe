@extends('layouts.admin')

@section('title', 'Manajemen Administrator')
@section('breadcrumb', 'Admin / Akun Administrator')
@section('page_title', 'Manajemen Akun Administrator')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="small text-secondary mb-0">Kelola hak akses administrator. Akun yang sedang dipakai login tidak dapat dinonaktifkan atau dihapus.</p>
        <button type="button" class="btn btn-forest btn-sm" data-bs-toggle="modal" data-bs-target="#createAdminModal">
            <i data-lucide="plus" style="width:16px;height:16px;"></i>
            <span>Tambah Admin</span>
        </button>
    </div>

    <div class="paper-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="small text-secondary">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $adm)
                        @php $isSelf = $adm->id === $currentAdminId; @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $adm->name }}</div>
                                @if($isSelf)<span class="badge-editorial border-0 small">Akun Anda</span>@endif
                            </td>
                            <td class="small">{{ $adm->email }}</td>
                            <td class="small">{{ $adm->phone }}</td>
                            <td>
                                @if($adm->is_active)
                                    <span class="badge rounded-pill" style="background-color:#E4EFE7;color:#1E4635;">Aktif</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-outline-forest btn-sm" data-bs-toggle="modal" data-bs-target="#editAdminModal{{ $adm->id }}">
                                        Edit
                                    </button>
                                    @if(!$isSelf)
                                        <form method="POST" action="{{ route('admin.admins.toggle', $adm) }}" data-confirm="Ubah status aktif akun admin {{ $adm->name }}?" data-confirm-title="Ubah Status Admin">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-forest btn-sm">
                                                {{ $adm->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.admins.destroy', $adm) }}" data-confirm="Hapus permanen akun administrator {{ $adm->name }}?" data-confirm-title="Hapus Admin" data-confirm-button="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editAdminModal{{ $adm->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('admin.admins.update', $adm) }}" class="modal-content paper-card border-0">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Admin: {{ $adm->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body d-flex flex-column gap-3">
                                        <div>
                                            <label class="form-label small fw-semibold">Nama</label>
                                            <input type="text" name="name" value="{{ $adm->name }}" class="form-control form-control-editorial" required>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Email</label>
                                            <input type="email" name="email" value="{{ $adm->email }}" class="form-control form-control-editorial" required>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Nomor Telepon</label>
                                            <input type="text" name="phone" value="{{ $adm->phone }}" class="form-control form-control-editorial" required>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Password Baru (Opsional)</label>
                                            <input type="password" name="password" class="form-control form-control-editorial" placeholder="Biarkan kosong jika tidak diganti">
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                                            <input type="password" name="password_confirmation" class="form-control form-control-editorial">
                                        </div>
                                        @if(!$isSelf)
                                            <div class="form-check">
                                                <input type="hidden" name="is_active" value="0">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="admActive{{ $adm->id }}" {{ $adm->is_active ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="admActive{{ $adm->id }}">Akun Aktif</label>
                                            </div>
                                        @else
                                            <input type="hidden" name="is_active" value="1">
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-forest btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-forest btn-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $admins->links() }}</div>
    </div>

    <!-- Create Admin Modal -->
    <div class="modal fade" id="createAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('admin.admins.store') }}" class="modal-content paper-card border-0">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Akun Administrator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-3">
                    <div>
                        <label class="form-label small fw-semibold">Nama</label>
                        <input type="text" name="name" class="form-control form-control-editorial" required>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control form-control-editorial" required>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control form-control-editorial" placeholder="081234567890" required>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control form-control-editorial" required>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-editorial" required>
                    </div>
                    <div class="form-check">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="newAdmActive" checked>
                        <label class="form-check-label small" for="newAdmActive">Aktifkan Akun</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-forest btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-forest btn-sm">Tambah Admin</button>
                </div>
            </form>
        </div>
    </div>
@endsection
