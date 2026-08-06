@extends('layout.customer')

@section('title', 'Edit Profil - Toko Kita')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Edit Profil</h2>
        </div>

        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <img id="photoPreview"
                            src="{{ auth()->user()->photo ? asset('storage/' . auth()->user()->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=28a745&color=fff&size=128' }}"
                            class="rounded-circle border border-3 border-success"
                            width="128" height="128" style="object-fit: cover;">
                    </div>
                    <h5 class="mt-2 mb-0">{{ auth()->user()->name }}</h5>
                    @if (auth()->user()->store_name)
                        <small class="text-muted">{{ auth()->user()->store_name }}</small>
                    @endif
                </div>

                <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" id="username"
                            class="form-control @error('username') is-invalid @enderror"
                            value="{{ old('username', auth()->user()->username) }}" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Username digunakan untuk login.</div>
                    </div>

                    <div class="mb-3">
                        <label for="store_name" class="form-label">Nama Toko</label>
                        <input type="text" name="store_name" id="store_name"
                            class="form-control @error('store_name') is-invalid @enderror"
                            value="{{ old('store_name', auth()->user()->store_name) }}"
                            placeholder="Contoh: Toko Aneka Jaya">
                        @error('store_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Nama toko akan ditampilkan di kwitansi.</div>
                    </div>

                    <div class="mb-4">
                        <label for="photo" class="form-label">Foto Profil</label>
                        <input type="file" name="photo" id="photo"
                            class="form-control @error('photo') is-invalid @enderror"
                            accept="image/jpg,image/jpeg,image/png">
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Format: JPG/PNG. Maksimal 2MB.</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                document.getElementById('photoPreview').src = ev.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush