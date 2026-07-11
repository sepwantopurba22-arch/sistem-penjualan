@extends('layout.app')

@section('title', 'Riwayat Aktivitas')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Riwayat Aktivitas</h2>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Aksi</label>
                <select name="action" class="form-select">
                    <option value="">Semua Aksi</option>
                    <option value="create" {{ request('action') == 'create' ? 'selected' : '' }}>Tambah</option>
                    <option value="update" {{ request('action') == 'update' ? 'selected' : '' }}>Ubah</option>
                    <option value="delete" {{ request('action') == 'delete' ? 'selected' : '' }}>Hapus</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipe Data</label>
                <select name="model" class="form-select">
                    <option value="">Semua Tipe</option>
                    @foreach($models as $key => $label)
                        <option value="{{ $key }}" {{ request('model') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Akun</label>
                <select name="user_id" class="form-select">
                    <option value="">Semua Akun</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>Waktu</th>
                        <th>Akun</th>
                        <th>Aksi</th>
                        <th>Tipe Data</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-nowrap">{{ $activity->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>
                                @if ($activity->user)
                                    <span class="fw-semibold">{{ $activity->user->name }}</span>
                                    <br>
                                    <small class="text-muted">{{ $activity->user->email }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $activity->actionBadge() }}">
                                    {{ $activity->actionLabel() }}
                                </span>
                            </td>
                            <td>{{ $activity->modelLabel() }}</td>
                            <td>{{ $activity->label ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-clock-history fs-1 d-block mb-2"></i>
                                Belum ada aktivitas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $activities->links() }}
</div>

@endsection
