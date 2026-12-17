
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Homify</title>
    @vite(['resources/css/dashboard.css', 'resources/css/profile.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>Homify<span>.</span></h2>
            <p>Find your comfortable place</p>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('penyewa.dashboard') }}" class="menu-item">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('penyewa.riwayat') }}" class="menu-item">
                <span>▤</span> My Bookings
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="menu-item logout">
                    <span>↪</span> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h3>My Profile</h3>
                <p>Manage your personal account information.</p>
            </div>

            <a href="{{ route('penyewa.profile') }}" class="user-info">
                @if(auth()->user()->photo)
                    <img src="{{ asset('storage/' . auth()->user()->photo) }}"
                         class="user-avatar" alt="Profile Photo">
                @else
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif

                <div class="user-details">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>My Account</small>
                </div>
            </a>
        </header>

        <section class="profile-page">
            <div class="profile-heading">
                <div>
                    <h1>Profile Information</h1>
                    <p>Here are your personal account details.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="profile-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-avatar">
                        @if(auth()->user()->photo)
                            <img src="{{ asset('storage/' . auth()->user()->photo) }}"
                                 alt="Profile Photo">
                        @else
                            <span>{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    <div class="profile-user-name">
                        <h2>{{ auth()->user()->name }}</h2>
                        <p>Homify Renter Account</p>
                    </div>
                </div>

                <div class="profile-divider"></div>

                <div class="profile-information">
                    <div class="profile-field">
                        <span>Full Name</span>
                        <strong>{{ auth()->user()->name }}</strong>
                    </div>

                    <div class="profile-field">
                        <span>Email Address</span>
                        <strong>{{ auth()->user()->email }}</strong>
                    </div>

                    <div class="profile-field">
                        <span>Account Type</span>
                        <strong>Renter</strong>
                    </div>
                </div>

                <div class="profile-actions">
                    <a href="{{ route('penyewa.profile.edit') }}" class="edit-profile-button">
                        Edit Profile
                    </a>
                </div>
            </div>
        </section>

    </main>
</div>

</body>
</html>
