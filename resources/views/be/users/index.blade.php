@extends('layouts.admin-panel')

@section('page-title', 'Kelola User')

@push('styles')
<style>
    .user-table-wrap {
        background: #fff;
        border-radius: 14px;
         padding: 20px;
        border: 0.5px solid #E8EAF2;
        margin-top: 20px;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .table-title {
        font-size: 16px;
        font-weight: 600;
        color: #1A1D2E;
    }

    .btn-add {
        background: #8199a5;
        color: white;
        padding: 10px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: background .2s;
    }

    .btn-add:hover {
        background: #6b7f8f;
    }

    .user-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .user-table th {
        text-align: left;
        padding: 12px;
        background: #F4F6FB;
        color: #8B90A7;
        font-weight: 600;
        border-bottom: 1px solid #E8EAF2;
    }
    
    /* Column widths for users table */
    .user-table th:nth-child(1),
    .user-table td:nth-child(1) { width: 6%; }
    
    .user-table th:nth-child(2),
    .user-table td:nth-child(2) { width: 18%; }
    
    .user-table th:nth-child(3),
    .user-table td:nth-child(3) { width: 18%; }
    
    .user-table th:nth-child(4),
    .user-table td:nth-child(4) { width: 14%; }
    
    .user-table th:nth-child(5),
    .user-table td:nth-child(5) { width: 12%; }
    
    .user-table th:nth-child(6),
    .user-table td:nth-child(6) { width: 12%; }
    
    .user-table th:nth-child(7),
    .user-table td:nth-child(7) { width: 12%; }
    
    .user-table th:nth-child(8),
    .user-table td:nth-child(8) { width: 8%; }

    .user-table td {
        padding: 12px;
        border-bottom: 1px solid #E8EAF2;
        color: #3D4263;
    }

    .user-table tr:hover {
        background: #FAFBFD;
    }

    .user-id {
        font-weight: 600;
        color: #1A1D2E;
    }

    .role-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .role-admin {
        background: #FEE2E2;
        color: #DC2626;
    }

    .role-user {
        background: #DBEAFE;
        color: #1D4ED8;
    }

    .role-owner {
        background: #D1FAE5;
        color: #16A34A;
    }

    .email-text {
        font-size: 12px;
        color: #6B7291;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-edit {
        background: #3B82F6;
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: background .2s;
    }

    .btn-edit:hover {
        background: #1D4ED8;
    }

    .btn-delete {
        background: #F43F5E;
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: background .2s;
    }

    .btn-delete:hover {
        background: #DC2626;
    }

    .alert-success {
        background: #DCFCE7;
        color: #16A34A;
        padding: 12px 14px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 13px;
        border-left: 4px solid #16A34A;
    }

    .alert-error {
        background: #FEE2E2;
        color: #DC2626;
        padding: 12px 14px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 13px;
        border-left: 4px solid #DC2626;
    }

    .pagination {
        display: flex;
        gap: 6px;
        margin-top: 20px;
        justify-content: center;
    }

    .pagination a, .pagination span {
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #E8EAF2;
        text-decoration: none;
        color: #6B7291;
        font-size: 12px;
    }

    .pagination a:hover {
        background: #F4F6FB;
    }

    .pagination .active span {
        background: #8199a5;
        color: white;
        border-color: #8199a5;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #8B90A7;
    }

    .empty-state svg {
        width: 60px;
        height: 60px;
        margin-bottom: 16px;
        opacity: 0.5;
    }
</style>
@endpush

@section('content')
<div style="padding: 0px;">

    @if ($message = Session::get('success'))
        <div class="alert-success">{{ $message }}</div>
    @endif

    @if ($message = Session::get('error'))
        <div class="alert-error">{{ $message }}</div>
    @endif

    <div class="user-table-wrap">
        <div class="table-header">
            <h2 class="table-title">Daftar User ({{ $users->total() }} user)</h2>
            <a href="{{ route('users.create') }}" class="btn-add">+ Tambah User</a>
        </div>

        @if ($users->count() > 0)
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Rekening</th>
                        <th>Nomor</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td><span class="user-id">#{{ $user->id }}</span></td>
                            <td>
                                <div>{{ $user->name }}</div>
                                <div class="email-text">{{ $user->email }}</div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->bank_account_number ?? '-' }}</td>
                            <td>{{ $user->phone ?? '-' }}</td>
                            <td>
                                <span class="role-badge 
                                    {{ $user->role === 'admin' ? 'role-admin' : ($user->role === 'owner' ? 'role-owner' : 'role-user') }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td style="text-align: center;">
                                <div class="action-buttons" style="justify-content: center;">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn-edit">Edit</a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Yakin hapus user ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                {{ $users->links() }}
            </div>
        @else
            <div class="empty-state">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6 20a3 3 0 01-3-3V7a3 3 0 013-3h12a3 3 0 013 3v10" />
                </svg>
                <p>Belum ada user</p>
                <a href="{{ route('users.create') }}" class="btn-add" style="margin-top: 16px;">Tambah User Pertama</a>
            </div>
        @endif
    </div>

</div>
@endsection
