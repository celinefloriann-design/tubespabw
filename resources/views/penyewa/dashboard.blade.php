
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Homify</title>
    @vite(['resources/css/dashboard.css', 'resources/js/app.js'])
</head>
<body>

<div class="dashboard-container">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>Homify<span>.</span></h2>
            <p>Find your place to stay</p>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('penyewa.dashboard') }}" class="menu-item active">
                <span>⌂</span> Dashboard
            </a>

            <a href="{{ route('penyewa.riwayat') }}" class="menu-item">
                <span>▤</span> My Bookings
            </a>
        </nav>

        <div class="sidebar-bottom">
            @auth
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="menu-item logout">
                        <span>↪</span> Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="menu-item logout">
                    <span>↪</span> Login
                </a>
            @endauth
        </div>
    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h3>Dashboard</h3>
                <p>Find your comfortable place to stay.</p>
            </div>

            @auth
                <a href="{{ route('penyewa.profile') }}" class="user-info">

                    <div class="user-avatar">
                        @if(auth()->user()->photo)
                            <img
                                src="{{ asset('storage/' . auth()->user()->photo) }}"
                                alt="Profile Photo"
                            >
                        @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="user-details">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->email }}</small>
                    </div>

                </a>
            @else
                <a href="{{ route('login') }}" class="user-info">
                    <div class="user-avatar">G</div>

                    <div class="user-details">
                        <strong>Guest</strong>
                        <small>Login to your account</small>
                    </div>
                </a>
            @endauth
        </header>

        <section class="welcome-section">
            <div>
                <h1>Find Your Next Home!</h1>
                <p>Discover a comfortable boarding house that feels like home.</p>
            </div>
        </section>

        <section class="search-section">
            <div class="search-box">
                <span>⌕</span>
                <input type="text" id="searchInput"
                       placeholder="Search boarding house...">
            </div>

            <select id="typeFilter">
                <option value="">All Types</option>
                <option value="Putri">Female</option>
                <option value="Putra">Male</option>
                <option value="Campur">Mixed</option>
            </select>
        </section>

        <section class="property-section">
            <div class="section-heading">
                <div>
                    <h2>Available Boarding Houses</h2>
                    <p>Find a place that suits your needs.</p>
                </div>
            </div>

            <div class="property-grid" id="propertyGrid">
                @forelse($properties as $property)
                    <article class="property-card"
                             data-name="{{ strtolower($property['name']) }}"
                             data-location="{{ strtolower($property['location']) }}"
                             data-type="{{ $property['type'] }}">

                        <div class="property-image">
                            <span class="property-type">{{ $property['type'] }}</span>
                            <div class="property-placeholder">Homify</div>
                        </div>

                        <div class="property-info">
                            <h3>{{ $property['name'] }}</h3>

                            <p class="property-location">
                                <span>⌖</span> {{ $property['location'] }}
                            </p>

                            <div class="property-bottom">
                                <div class="property-price">
                                    <strong>
                                        Rp {{ number_format($property['min_price'], 0, ',', '.') }}
                                        – Rp {{ number_format($property['max_price'], 0, ',', '.') }}
                                    </strong>
                                    <small>/ month</small>
                                </div>

                                <a href="{{ route('penyewa.property.show', $property['id']) }}"
                                   class="detail-button">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p>No boarding houses available.</p>
                @endforelse
            </div>

            <p id="noResults" class="no-results" style="display:none;">
                No boarding houses found.
            </p>
        </section>

    </main>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const typeFilter = document.getElementById('typeFilter');
    const propertyCards = document.querySelectorAll('.property-card');
    const noResults = document.getElementById('noResults');

    function filterProperties() {
        const keyword = searchInput.value.toLowerCase();
        const selectedType = typeFilter.value;
        let visibleCount = 0;

        propertyCards.forEach(card => {
            const name = card.dataset.name;
            const location = card.dataset.location;
            const type = card.dataset.type;

            const matchesSearch =
                name.includes(keyword) || location.includes(keyword);

            const matchesType = !selectedType || type === selectedType;

            if (matchesSearch && matchesType) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterProperties);
    typeFilter.addEventListener('change', filterProperties);
</script>

</body>
</html>
