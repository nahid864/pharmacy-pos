@extends('admin.layouts.app')

@section('title', 'My Profile — PharmaCare POS')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">My Profile</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">

        {{-- ── LEFT: Edit Profile ─────────────────────────────── --}}
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h3 class="card-title font-weight-bold mb-0">
                        <i class="fas fa-user-edit mr-2" style="color:#1F8A70;"></i> Edit Profile
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Avatar --}}
                        <div class="row mb-4">
                            <div class="col-12 text-center">
                                <img id="profilePreview"
                                     src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('admin/dist/img/user2-160x160.jpg') }}"
                                     class="img-circle elevation-2"
                                     style="width:110px;height:110px;object-fit:cover;">
                                <div class="mt-2">
                                    <label for="profilePhotoInput" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-camera mr-1"></i> Change Photo
                                    </label>
                                    <input type="file" id="profilePhotoInput" name="profile_photo"
                                           class="d-none" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                                       value="{{ old('first_name', $user->first_name) }}">
                                @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                                       value="{{ old('last_name', $user->last_name) }}">
                                @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Phone / Mobile</label>
                                <input type="text" name="mobile_no" class="form-control"
                                       value="{{ old('mobile_no', $user->mobile_no) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Role</label>
                                <input type="text" class="form-control bg-light"
                                       value="{{ strtoupper($user->role) }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Status</label>
                                <input type="text" class="form-control bg-light"
                                       value="{{ ucfirst($user->status) }}" readonly>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="font-weight-bold">Address</label>
                                <input type="text" name="address" class="form-control"
                                       value="{{ old('address', $user->address) }}" placeholder="Full address">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save mr-1"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>

            {{-- ── Change Password ─────────────────────────── --}}
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-white border-bottom">
                    <h3 class="card-title font-weight-bold mb-0">
                        <i class="fas fa-key mr-2" style="color:#1F8A70;"></i> Change Password
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.change-password') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="font-weight-bold">Current Password <span class="text-danger">*</span></label>
                                <input type="password" name="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       placeholder="Enter current password">
                                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">New Password <span class="text-danger">*</span></label>
                                <input type="password" name="new_password"
                                       class="form-control @error('new_password') is-invalid @enderror"
                                       placeholder="Minimum 8 characters">
                                @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Confirm New Password <span class="text-danger">*</span></label>
                                <input type="password" name="new_password_confirmation"
                                       class="form-control"
                                       placeholder="Re-enter new password">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="fas fa-key mr-1"></i> Change Password
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ── RIGHT: Account Meta ─────────────────────────────── --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h3 class="card-title font-weight-bold mb-0">
                        <i class="fas fa-info-circle mr-2" style="color:#1F8A70;"></i> Account Info
                    </h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted pl-3" style="width:45%">Role</td>
                            <td><span class="badge badge-success">{{ strtoupper($user->role) }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3">Status</td>
                            <td>
                                <span class="badge {{ $user->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3">Last Login</td>
                            <td class="small">
                                {{ $user->last_login_at ? $user->last_login_at->format('d M Y, h:i A') : 'N/A' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted pl-3">Member Since</td>
                            <td class="small">{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('js')
<script>
    document.getElementById('profilePhotoInput').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => document.getElementById('profilePreview').src = e.target.result;
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
