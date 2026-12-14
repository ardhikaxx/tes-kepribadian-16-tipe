@extends('layouts.admin')

@section('title', 'Manajemen Administrator')
@section('breadcrumb', 'Admin / Akun Administrator')
@section('breadcrumb_mobile', 'Admin / Akun')
@section('page_title', 'Manajemen Akun Administrator')
@section('page_title_mobile', 'Akun Admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <p class="small text-secondary mb-0">Kelola hak akses administrator. Akun yang sedang dipakai login tidak dapat dinonaktifkan atau dihapus.</p>
        <button type="button" class="btn btn-forest btn-sm" data-bs-toggle="modal" data-bs-target="#createAdminModal">
            <i data-lucide="plus" style="width:16px;height:16px;"></i>
            <span>Tambah Admin</span>
        </button>
    </div>

    <div class="paper-card p-3 p-md-4">
        <div class="table-responsive tk-responsive-table">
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
                            <td data-label="Nama" class="tk-cell-span-4 tk-order-1">
                                <div class="fw-semibold">{{ $adm->name }}</div>
                                @if($isSelf)<span class="badge-editorial border-0 small">Akun Anda</span>@endif
                            </td>
                            <td data-label="Email" class="tk-cell-span-3 tk-order-3 small">{{ $adm->email }}</td>
                            <td data-label="Telepon" class="tk-cell-span-3 tk-order-4 small">{{ $adm->phone }}</td>
                            <td data-label="Status" class="tk-cell-span-2 tk-cell-end tk-order-2">
                                @if($adm->is_active)
                                    <span class="badge rounded-pill" style="background-color:#D9F5F2;color:#0B5A53;">Aktif</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td data-label="Aksi" class="text-end tk-cell-actions tk-order-5">
                                <div class="d-inline-flex flex-wrap align-items-center justify-content-end gap-2">
                                    <button type="button" class="btn btn-outline-forest btn-sm" data-bs-toggle="modal" data-bs-target="#editAdminModal{{ $adm->id }}">
                                        Edit
                                    </button>
                                    @if(!$isSelf)
                                        <form method="POST" action="{{ route('admin.admins.toggle', $adm) }}" class="d-inline-flex m-0" data-confirm="Ubah status aktif akun admin {{ $adm->name }}?" data-confirm-title="Ubah Status Admin">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-forest btn-sm">
                                                {{ $adm->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.admins.destroy', $adm) }}" class="d-inline-flex m-0" data-confirm="Hapus permanen akun administrator {{ $adm->name }}?" data-confirm-title="Hapus Admin" data-confirm-button="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $admins->onEachSide(1)->links('components.pagination-numbers') }}</div>
    </div>

    <!-- Edit Admin Modals -->
    @foreach($admins as $adm)
        @php $isSelf = $adm->id === $currentAdminId; @endphp
        <x-admin-modal
            id="editAdminModal{{ $adm->id }}"
            title="Edit Admin: {{ $adm->name }}"
            subtitle="Perbarui profil, kontak, atau kata sandi administrator."
            badge="{{ $isSelf ? 'Akun Anda' : 'Administrator' }}"
            icon="user-cog"
            tone="mint"
            :action="route('admin.admins.update', $adm)"
            method="PUT"
            submitLabel="Simpan Perubahan"
            submitIcon="save"
        >
            <div>
                <label class="form-label small fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" value="{{ $adm->name }}" class="form-control form-control-editorial" minlength="2" maxlength="100" required>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ $adm->email }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ $adm->phone }}" class="form-control form-control-editorial" placeholder="081234567890" required>
                </div>
            </div>

            <div class="tk-modal-hint-strip">
                <div class="small fw-semibold mb-2" style="color: var(--ink);">Ubah Kata Sandi (Opsional)</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small text-secondary mb-1">Password Baru</label>
                        <x-password-input name="password" placeholder="Kosongkan jika tetap" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small text-secondary mb-1">Konfirmasi Password</label>
                        <x-password-input name="password_confirmation" placeholder="Ulangi password baru" />
                    </div>
                </div>
            </div>

            @if(!$isSelf)
                <div class="tk-modal-option-card">
                    <div class="form-check form-switch mb-0">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="admActive{{ $adm->id }}" {{ $adm->is_active ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="admActive{{ $adm->id }}">Akun Aktif</label>
                    </div>
                    <div class="small text-secondary mt-1">Nonaktifkan jika akun ini sementara tidak boleh masuk ke panel admin.</div>
                </div>
            @else
                <input type="hidden" name="is_active" value="1">
                <div class="tk-modal-hint-strip small text-secondary d-flex align-items-center gap-2">
                    <i data-lucide="shield-check" style="width:16px;height:16px;color:var(--mint-dark);flex-shrink:0;"></i>
                    <span>Akun yang sedang Anda gunakan selalu tetap aktif untuk menjaga akses panel.</span>
                </div>
            @endif
        </x-admin-modal>
    @endforeach

    <!-- Create Admin Modal -->
    <x-admin-modal
        id="createAdminModal"
        title="Tambah Akun Administrator"
        subtitle="Buat akses administrator baru untuk mengelola konten, soal, dan pengguna."
        badge="Admin Baru"
        icon="user-plus"
        tone="violet"
        :action="route('admin.admins.store')"
        method="POST"
        submitLabel="Tambah Admin"
        submitIcon="plus"
    >
        <div>
            <label class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" name="name" class="form-control form-control-editorial" placeholder="Contoh: Rania Putri" minlength="2" maxlength="100" required>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Email Aktif</label>
                <input type="email" name="email" class="form-control form-control-editorial" placeholder="admin@domain.com" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control form-control-editorial" placeholder="081234567890" required>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Kata Sandi</label>
                <x-password-input name="password" placeholder="Minimal 8 karakter" required />
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                <x-password-input name="password_confirmation" placeholder="Ulangi kata sandi" required />
            </div>
        </div>

        <div class="tk-modal-option-card">
            <div class="form-check form-switch mb-0">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="newAdmActive" checked>
                <label class="form-check-label small fw-semibold" for="newAdmActive">Aktifkan Akun Sekarang</label>
            </div>
            <div class="small text-secondary mt-1">Admin baru dapat langsung masuk menggunakan email atau nomor teleponnya.</div>
        </div>
    </x-admin-modal>
@endsection
