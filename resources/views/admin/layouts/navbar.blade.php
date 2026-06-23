@php
    $currentUser = \App\Models\User::find(session('user_id'));
@endphp

<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">

        <div class="btn-group">
            <button type="button" class="btn btn-primary" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                <div class="user-panel d-flex">
                    <div class="image">
                        <img src="{{ $currentUser && $currentUser->profile_photo
                                ? asset('storage/' . $currentUser->profile_photo)
                                : asset('admin/dist/img/user2-160x160.jpg') }}"
                             class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a href="#" class="d-block text-white">
                            {{ $currentUser?->first_name }}
                            {{ $currentUser?->last_name }}
                        </a>
                        <small class="text-white-50" style="font-size:10px;letter-spacing:.5px;">
                            {{ strtoupper((string) session('user_role')) }}
                        </small>
                    </div>
                </div>
            </button>
            <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="sr-only">Toggle Dropdown</span>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="{{ route('admin.profile') }}">
                    <i class="fas fa-user-circle mr-2" style="color:#1F8A70;"></i> My Profile
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item text-danger"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>
            </div>
        </div>

    </ul>
</nav>
