@extends('admin_pc.layouts.app')

@section('title', 'Quản lý Khách hàng')

@section('content')
<div class="pv-admin-container">
    <div class="pv-page-header">
        <h2 class="pv-page-title"><i class="fas fa-users-cog mr-2"></i> Quản lý Khách hàng</h2>
        <p class="pv-page-subtitle">Xem và quản lý danh sách người dùng trong hệ thống PC Store</p>
    </div>

    <div class="pv-glass-card">
        <div class="table-container">
            <table class="pv-custom-table">
                <thead>
                    <tr>
                        <th width="80">ID</th>
                        <th>Khách hàng</th>
                        <th>Thông tin liên hệ</th>
                        <th>Địa chỉ</th>
                        <th width="150">Vai trò</th>
                        <th width="150">Ngày đăng ký</th>
                        <th width="100">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td><span class="pv-id-tag">#{{ $u->id }}</span></td>
                        <td>
                            <div class="pv-user-info">
                                <div class="pv-avatar-small">{{ strtoupper(substr($u->name ?? $u->full_name, 0, 1)) }}</div>
                                <span class="pv-username">{{ $u->name ?? $u->full_name }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="pv-contact-info">
                                <div><i class="far fa-envelope mr-1"></i> {{ $u->email }}</div>
                                <div class="pv-phone"><i class="fas fa-phone-alt mr-1"></i> {{ $u->phone ?? '---' }}</div>
                            </div>
                        </td>
                        <td><span class="pv-address-text">{{ $u->address ?? 'Chưa cập nhật' }}</span></td>
                        <td>
                            <span class="pv-role-badge {{ $u->role == 'admin' ? 'is-admin' : 'is-user' }}">
                                {{ $u->role == 'admin' ? 'Quản trị viên' : 'Khách hàng' }}
                            </span>
                        </td>
                        <td><span class="pv-date-text">{{ $u->created_at ? $u->created_at->format('d/m/Y') : 'Chưa rõ' }}</span></td>
                        <td>
                            @if($u->role != 'admin')
                            <form action="{{ route('pc_admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa khách hàng này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="pv-action-btn pv-btn-delete" title="Xóa khách hàng">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                            @else
                            <span class="pv-lock-icon"><i class="fas fa-lock"></i></span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 20px;">
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<style>
    /* Container & Header */
    .pv-admin-container { animation: fadeIn 0.5s ease; }
    .pv-page-header { margin-bottom: 30px; }
    .pv-page-title { font-size: 1.8rem; color: #fff; margin-bottom: 5px; font-weight: 700; }
    .pv-page-subtitle { color: #94a3b8; font-size: 0.95rem; }

    /* Card Styling */
    .pv-glass-card {
        background: rgba(30, 41, 59, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
    }

    /* Table Styling */
    .table-container { overflow-x: auto; width: 100%; }
    .pv-custom-table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
    .pv-custom-table th {
        color: #64748b;
        text-transform: uppercase;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 1px;
        padding: 12px 20px;
        text-align: left;
    }
    .pv-custom-table tbody tr {
        background: rgba(15, 23, 42, 0.3);
        transition: transform 0.2s, background 0.2s;
    }
    .pv-custom-table tbody tr:hover {
        background: rgba(56, 189, 248, 0.05);
        transform: scale(1.005);
    }
    .pv-custom-table td {
        padding: 16px 20px;
        color: #e2e8f0;
        vertical-align: middle;
        border-top: 1px solid rgba(255, 255, 255, 0.03);
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
    }
    .pv-custom-table td:first-child { border-left: 1px solid rgba(255, 255, 255, 0.03); border-radius: 12px 0 0 12px; }
    .pv-custom-table td:last-child { border-right: 1px solid rgba(255, 255, 255, 0.03); border-radius: 0 12px 12px 0; }

    /* Components */
    .pv-id-tag { color: #38bdf8; font-family: monospace; font-weight: 600; }
    .pv-user-info { display: flex; align-items: center; gap: 12px; }
    .pv-avatar-small {
        width: 35px; height: 35px; border-radius: 10px;
        background: linear-gradient(135deg, #38bdf8, #818cf8);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; color: white; font-size: 0.9rem;
    }
    .pv-username { font-weight: 600; font-size: 1rem; }
    .pv-contact-info { font-size: 0.9rem; color: #94a3b8; }
    .pv-phone { margin-top: 4px; color: #cbd5e1; }
    .pv-address-text { font-size: 0.9rem; color: #94a3b8; }
    
    .pv-role-badge {
        padding: 6px 14px; border-radius: 8px; font-size: 0.75rem; font-weight: 700;
        display: inline-block; text-transform: uppercase;
    }
    .is-admin { background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.2); }
    .is-user { background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); }

    .pv-action-btn {
        width: 35px; height: 35px; border-radius: 8px; border: none;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: 0.2s;
    }
    .pv-btn-delete { background: rgba(244, 63, 94, 0.1); color: #f43f5e; }
    .pv-btn-delete:hover { background: #f43f5e; color: white; box-shadow: 0 0 15px rgba(244, 63, 94, 0.4); }
    .pv-lock-icon { color: #475569; font-size: 1.1rem; }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection
