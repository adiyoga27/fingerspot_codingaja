@extends('layouts.admin')

@section('title', 'Manajemen Klien / User')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-secondary">
        <h5 class="mb-0 fw-bold">Daftar Pengguna Sistem</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Klien / Perusahaan</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Total Mesin</th>
                        <th>Terdaftar Sejak</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td class="ps-4 text-muted">{{ $users->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-bold">{{ $user->name }}</div>
                            </td>
                            <td><a href="mailto:{{ $user->email }}" class="text-decoration-none">{{ $user->email }}</a></td>
                            <td>
                                @if($user->role == 'superadmin')
                                    <span class="badge bg-danger">Superadmin</span>
                                @else
                                    <span class="badge bg-primary">User/Klien</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-3">{{ $user->devices_count ?? 0 }} SN</span>
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted mb-3"><i class="bi bi-people x fs-1"></i></div>
                                <h5>Belum ada user terdaftar</h5>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-white border-top-0 py-3">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
