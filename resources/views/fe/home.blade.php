
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Essence Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400;1,600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    
    @include('fe.partials.scroll-smoother')
</head>
<body>

<nav>
   <a href="/#home"> <div class=""><img src="{{ asset('img/hotel-logo.png') }}" alt="Logo Hotel" width="110" height="110" data-aos="fade-right">             </div></a>
    <div class="nav-links">
        <a href="/#home" data-aos="fade-down">Home</a>
        <a href="/#rooms" data-aos="fade-down" data-aos-delay="200">Rooms & Suites</a>
        <a href="/#restaurant" data-aos="fade-down" data-aos-delay="300">Restaurant</a>
        <a href="/#contact" data-aos="fade-down" data-aos-delay="400">Contact</a>
    </div>
    
    <div style="display: flex; gap: 1rem; align-items: center;" data-aos="fade-left"> 
        @if(auth()->check())
            <div class="user-dropdown-wrapper">
                <button class="user-btn" onclick="toggleDropdown()">
                    @include('fe.partials.user-avatar')
                    {{ auth()->user()->name }}
                </button>
                <div class="dropdown-menu" id="userDropdown">
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="fas fa-user"></i> My Profile
                    </a>
                    <a href="{{ route('my-bookings') }}" class="dropdown-item">
                        <i class="fas fa-bookmark"></i> My Bookings
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
                        @csrf
                        <button type="submit" class="dropdown-item dropdown-logout" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="nav-btn">Login</a>
        @endif
    </div>
</nav>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('active');
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const wrapper = document.querySelector('.user-dropdown-wrapper');
        if (!wrapper.contains(event.target)) {
            dropdown.classList.remove('active');
        }
    });
}

// Smooth scroll navigation for internal links with GSAP
document.addEventListener('DOMContentLoaded', function() {
    // Memilih semua link navbar dan tombol hero yang menggunakan anchor tag (#)
    const navLinks = document.querySelectorAll('.nav-links a[href*="#"], .hero-actions a, .food-hero-btn');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href.includes('#')) {
                e.preventDefault();
                const targetId = href.split('#')[1];
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    if (window.lenis) {
                        // Menggunakan Lenis untuk scroll, dengan offset -80px agar tidak tertutup Navbar
                        window.lenis.scrollTo(targetElement, {
                            offset: -80,
                            duration: 1.2
                        });
                    } else {
                        // Fallback jika Lenis gagal dimuat
                        targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            }
        });
    });
});

// Add menu item to cart from home page
function addToCartFromHome(menuId, menuName, price, fotoUrl) {
    // Store item in sessionStorage for cart
    let cart = JSON.parse(sessionStorage.getItem('restaurantCart') || '[]');
    
    // Check if item already exists
    let existingItem = cart.find(item => item.id === menuId);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: menuId,
            name: menuName,
            price: price,
            quantity: 1,
            image: fotoUrl
        });
    }
    
    sessionStorage.setItem('restaurantCart', JSON.stringify(cart));
    
    // Show confirmation toast
    showToast('✓ Item added to cart!');
    
    // Scroll to restaurant section
    setTimeout(() => {
        document.getElementById('restaurant').scrollIntoView({ behavior: 'smooth' });
    }, 300);
}

// Change hero image when clicking menu card
function changeHeroImage(imageUrl, element) {
    // Update the hero image
    const heroImage = document.getElementById('heroImageDisplay');
    if (heroImage) {
        // Remove animation class to reset
        heroImage.style.animation = 'none';
        
        // Force reflow to restart animation
        void heroImage.offsetWidth;
        
        // Update image
        heroImage.src = imageUrl;
        
        // Re-apply animation
        heroImage.style.animation = 'slideInFromRight 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
    }
    
    // Update active state
    const allMenuCards = document.querySelectorAll('.food-menu-card');
    allMenuCards.forEach(card => card.classList.remove('active'));
    element.classList.add('active');
}

// Simple toast notification
function showToast(message) {
    const toast = document.createElement('div');
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        background: #4a9e6c;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}


// Add slide animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(400px); opacity: 0; }
    }
`;
document.head.appendChild(style);
</script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true,        
    offset: 80,
    disable: false,
    startEvent: 'DOMContentLoaded',
    initClassName: 'aos-init',
    animatedClassName: 'aos-animate',
    useClassNames: false,
    disableMutationObserver: false,
  });
</script>

<div class="hero-outer" id="home">
    <section class="hero">
        
        <div class="hero-text" >
            <p class="hero-eyebrow">Crafting Tomorrow's Living Experience</p>
            <h1 class="hero-title">
                Experience The Purest Essence Of Luxury Stay
            </h1>
            <div class="hero-actions">
                <a href="#rooms" class="btn-primary" style="display:inline-block; background: var(--white); color: var(--blue-deeper); text-decoration: none;">Explore Rooms</a>
            </div>
        </div>

        <div class="hero-image-placeholder"></div>

    </section>

    <img src="{{ asset('img/gedung1.png') }}" alt="Luxury Stay" class="hero-popping-image"  data-aos="fade-left" data-aos-delay="200">
</div>

<section class="tagline-section">
    <div class="tagline-img-left"   >
        <img src="{{ asset('img/room5.png')}}" alt="Premium room">
    </div>
   <div class="tagline-center" data-aos="fade-up"> 
    <div class="tagline-diamond"></div>
    <h2 class="tagline-headline serif">
        Where <em>purity</em> meets boundless <em>comfort</em>.
    </h2>
    <p class="tagline-body">We curate every detail to bring the true essence of luxury into your sanctuary.</p>
</div>
    <div class="tagline-img-right">
        <img src="{{ asset('img/closeup1.png')}}" alt="Kolam renang">
    </div>
</section>


<section class="inclusions-section" data-aos="fade-up">
    <div class="inclusions-overlay"></div>
    
    <div class="inclusions-text">
        <div>
            <h2 class="inc-title serif">
                Our timeless <em>inclusions</em>
            </h2>
            <p class="inc-body">We've been creating dream homes our clients are thrilled to call their own. Delighting them with hand-picked finishes, accessories and accents.</p>
        </div>
        
         <div class="hero-actions">
                <a href="#rooms" class="btn-primary-action" style="background: var(--white); color: var(--blue-deeper); text-decoration: none; margin: -1rem 0;">Explore Rooms</a>
            </div>
    </div>
</section>

<div class="search-bar-wrap" >
    <form action="{{ route('rooms.search') }}" method="GET" class="search-bar">
        <div class="search-field">
            <label>Check-in</label>
            <input type="date" name="check_in" value="{{ request('check_in') ?? '' }}">
        </div>
        <div class="search-divider"></div>
        <div class="search-field">
            <label>Check-out</label>
            <input type="date" name="check_out" value="{{ request('check_out') ?? '' }}">
        </div>
        <div class="search-divider"></div>
        <div class="search-field">
            <label>Guests</label>
            <select name="guests">
                <option value="">Select Number</option>
                <option value="1" {{ request('guests') === '1' ? 'selected' : '' }}>1 Guest</option>
                <option value="2" {{ request('guests') === '2' ? 'selected' : '' }}>2 Guests</option>
                <option value="3" {{ request('guests') === '3' ? 'selected' : '' }}>3+ Guests</option>
            </select>
        </div>
        <div class="search-divider"></div>
        <div class="search-stat">
            <span class="num">{{ $rooms->count() ?? 24 }}</span>
            <span class="lbl">Available Rooms</span>
        </div>
        <button type="submit" class="btn-search">Search Rooms</button>
    </form>
</div>

<section class="featured-section" id="rooms">
    <div class="section-header">
        <h2 class="section-title serif">Featured Rooms <span>+ Types</span></h2>
        <a href="#" class="see-all">View All →</a>
    </div>
    <div class="room-grid" >
        @foreach($rooms as $room)
        <a href="{{ route('room.show', $room) }}" style="text-decoration: none; color: inherit;"> 
            <div class="room-card" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 200 }}" data-aos-duration="500">
                <div class="room-img">
                    <img src="{{ $room->image_url }}" alt="{{ $room->type->name }}">
                    <span class="room-badge">{{ $room->type->rooms()->where('status', 'available')->count() }} Tersedia</span>
                </div>
                <div class="room-info">
                    <h3 class="room-name">{{ $room->type->name ?? 'Standard' }}</h3>
                    <div class="room-footer">
                        <div class="room-price">
                            Rp {{ number_format($room->type->price ?? 0) }}
                            <small>/ night</small>
                        </div>
                       <button class="btn-book" @if($room->status !== 'available') disabled @endif>
    <i class="fas fa-arrow-right"></i>
</button>
                    </div>
                </div>
            </div>
        </a>
        @endforeach


        {{-- FALLBACK jika $rooms kosong / untuk preview --}}
        @if(isset($rooms) && $rooms->isEmpty())
        <a href="#" style="text-decoration: none; color: inherit;">
            <div class="room-card">
                <div class="room-img">
                    <img src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&auto=format&fit=crop&q=80" alt="Deluxe">
                    <span class="room-badge">Deluxe</span>
                </div>
                <div class="room-info">
                    <h3 class="room-name">Suite Deluxe 101</h3>
                    <div class="room-footer">
                        <div class="room-price">Rp 850.000 <small>/ night</small></div>
                        <button class="btn-book">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </a>
        <a href="#" style="text-decoration: none; color: inherit;">
            <div class="room-card">
                <div class="room-img">
                    <img src="https://images.unsplash.com/photo-1586611292717-f828b167408c?w=600&auto=format&fit=crop&q=80" alt="Superior">
                    <span class="room-badge">Superior</span>
                </div>
                <div class="room-info">
                    <h3 class="room-name">Kamar Superior 202</h3>
                    <div class="room-footer">
                        <div class="room-price">Rp 650.000 <small>/ malam</small></div>
                        <button class="btn-book">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </a>
        <a href="#" style="text-decoration: none; color: inherit;">
            <div class="room-card">
                <div class="room-img">
                    <img src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=600&auto=format&fit=crop&q=80" alt="Standard">
                    <span class="room-badge">Standard</span>
                </div>
                <div class="room-info">
                    <h3 class="room-name">Kamar Standard 305</h3>
                    <div class="room-footer">
                        <div class="room-price">Rp 400.000 <small>/ malam</small></div>
                        <button class="btn-book">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </a>
        @endif
    </div>
</section>



<div class="food-hero-wrap" data-aos="fade-up">

  {{-- KIRI: Teks --}}
  <div class="food-hero-left" >
    <p class="food-hero-eyebrow">Award-Winning Culinary</p>
    <h1 class="food-hero-title">
      Discover Our<br>Finest <em>Culinary</em><br>Excellence
    </h1>
    <p class="food-hero-sub">
      Our online food ordering service provides a seamless and convenient experience to order from your favourite restaurants.
    </p>
    <a href="#restaurant" class="food-hero-btn">
      </span>
      Order Now
    </a>
  </div>

  {{-- TENGAH: Gambar utama --}}
  <div class="food-hero-center">
    <div class="food-hero-img-circle">
      @php
        $firstMenu = isset($menus) && $menus->count() > 0 ? $menus->first() : null;
        $firstImage = $firstMenu && $firstMenu->foto_url 
          ? (str_starts_with($firstMenu->foto_url, 'http') ? $firstMenu->foto_url : asset('storage/' . $firstMenu->foto_url))
          : asset('img/udang.png');
      @endphp
      <img src="{{ $firstImage }}" alt="Featured dish" id="heroImageDisplay">
    </div>
  </div>




  {{-- KANAN: Menu cards --}}
  <div class="food-hero-right" >
    @php
      $displayMenus = isset($menus) ? $menus->take(3) : collect([]);
    @endphp
    
    @forelse($displayMenus as $index => $menu)
      @php
        $menuImage = $menu->foto_url 
          ? (str_starts_with($menu->foto_url, 'http') ? $menu->foto_url : asset('storage/' . $menu->foto_url))
          : asset('img/udang.png');
        $isActive = $index === 0 ? 'active' : '';
      @endphp
      <button class="food-menu-card {{ $isActive }}" onclick="changeHeroImage('{{ $menuImage }}', this)">
        <div class="food-menu-thumb">
          <img src="{{ $menuImage }}" alt="{{ $menu->name }}">
        </div>
        <div>
          <p class="food-menu-name">{{ $menu->name }}</p>
          <p class="food-menu-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
        </div>
      </button>
    @empty
      <button class="food-menu-card active" onclick="changeHeroImage('{{ asset('img/menu1.png') }}', this)">
        <div class="food-menu-thumb">
          <img src="{{ asset('img/menu1.png') }}" alt="Grilled Chicken">
        </div>
        <div>
          <p class="food-menu-name">Grilled Chicken With Vegetable</p>
          <p class="food-menu-price">$18</p>
        </div>
      </button>
      <button class="food-menu-card" onclick="changeHeroImage('{{ asset('img/menu2.png') }}', this)">
        <div class="food-menu-thumb">
          <img src="{{ asset('img/menu2.png') }}" alt="Stakes">
        </div>
        <div>
          <p class="food-menu-name">Stakes With Apples And Tomatoes</p>
          <p class="food-menu-price">$24</p>
        </div>
      </button>
      <button class="food-menu-card" onclick="changeHeroImage('{{ asset('img/menu3.png') }}', this)">
        <div class="food-menu-thumb">
          <img src="{{ asset('img/menu3.png') }}" alt="Grilled Takes">
        </div>
        <div>
          <p class="food-menu-name">Grilled Takes With Vegetables</p>
          <p class="food-menu-price">$16</p>
        </div>
      </button>
    @endforelse
  </div>

</div>
<!-- RESTAURANT SECTION -->
<section class="restaurant-section" id="restaurant">
    <div class="restaurant-header" data-aos="fade-up">
        <h2>Our <em>Featured</em> Dishes</h2>
        <p >Carefully selected menu items that showcase the best of our culinary creations.</p>
    </div>

    <div class="menu-grid">
        @php
            $menusDisplay = isset($menus) ? $menus : collect([]);
        @endphp

        @forelse($menusDisplay as $menu)
<a href="{{ route('restaurant.show', $menu) }}" style="text-decoration: none; color: inherit;">
    <div class="menu-card" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 200 }}" data-aos-duration="500" >
        <div class="menu-img-wrapper">
            @if($menu->foto_url)
                <img src="{{ str_starts_with($menu->foto_url, 'http') ? $menu->foto_url : asset('storage/' . $menu->foto_url) }}" alt="{{ $menu->name }}">
            @else
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#bbb;font-size:2.5rem;">
                    <i class="fas fa-utensils"></i>
                </div>
            @endif
            <span class="menu-badge">Popular</span>
        </div>
        <div class="menu-details">
            <h3 class="menu-name">{{ $menu->name }}</h3>
        
            <div class="menu-footer-item">
                <div class="menu-price">
                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                    <small>/portion</small>
                </div>
                <button class="btn-view-menu" onclick="event.preventDefault(); event.stopPropagation();">
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</a>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 2rem; color: var(--text-mid);">
                <p>Menu items coming soon...</p>
            </div>
        @endforelse
    </div>
</section>



<section class="why-section" id="about">
    <div class="why-grid">
        <div class="why-text" data-aos="fade-right">
            <p class="sup">Our Excellence</p>
            <h2 class="why-title serif">
                Why Choose<br><em>Essence Hotel?</em>
            </h2>
            <p class="why-body">Far beyond a place to stay — we provide an unforgettable journey, defined by sincere hospitality and consistent international standards.</p>
            <div class="features-list">
                <div class="feat-item" data-aos="fade-right" data-aos-delay="100">
                    <div class="feat-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.562.562 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                    </div>
                    <div class="feat-name">5-Star Excellence</div>
                    <div class="feat-desc">Nationally recognized with top awards for hospitality for five consecutive years.</div>
                </div>
                <div class="feat-item" data-aos="fade-right" data-aos-delay="200">
                    <div class="feat-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    </div>
                    <div class="feat-name">Personalized Service</div>
                    <div class="feat-desc">A private butler is available 24/7 to cater to your every desire.</div>
                </div>
                <div class="feat-item" data-aos="fade-right" data-aos-delay="300">
                    <div class="feat-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                    </div>
                    <div class="feat-name">Secure Sanctuary</div>
                    <div class="feat-desc">Advanced 24-hour security systems with discreet and highly trained professionals.</div>
                </div>
                <div class="feat-item" data-aos="fade-right" data-aos-delay="400">
                    <div class="feat-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.5c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 012.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 00.322-1.672V3a.75.75 0 01.75-.75A2.25 2.25 0 0116.5 4.5c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 01-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 00-1.423-.23H5.904M14.25 9h2.25M5.904 18.75c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 01-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 10.203 4.167 9.75 5 9.75h1.053c.472 0 .745.556.5.96a8.958 8.958 0 00-1.302 4.665c0 1.194.232 2.333.654 3.375z"/></svg>
                    </div>
                    <div class="feat-name">Guest Satisfaction</div>
                    <div class="feat-desc">98% of our guests recommend the Essence experience to their inner circle.</div>
                </div>
            </div>
        </div>
        <div class="why-imgs" >
            <div class="why-img-a" data-aos="fade-left" data-aos-delay="300">
                <img src="{{ asset('img/makan.png') }}" alt="Hotel view" >
            </div>
            <div class="why-img-b" data-aos="fade-left" data-aos-delay="600">
                <img src="{{ asset('img/lobby.png') }}" alt="Lobby">
            </div>
            <div class="why-img-c" data-aos="fade-left" data-aos-delay="900">
                <img src="{{ asset('img/mandi.png') }}" alt="Restaurant">
            </div>
        </div>
    </div>

    <!-- CONTACT SECTION -->
<section class="contact-section" id="contact">
  <div class="contact-inner">

    <div class="contact-left" data-aos="fade-right">
      <p class="contact-eyebrow">Get In Touch</p>
      <h2 class="contact-title">
        We'd love to<br>hear from <em>you</em>.
      </h2>
      <p class="contact-desc">
        Whether you're planning your next stay, have a special request, or simply wish to know more — our team is always here for you.
      </p>

      <div class="contact-info-list" data-aos="fade-up" data-aos-delay="300">
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
          <div class="contact-info-text">
            <p class="contact-info-label">Address</p>
            <p class="contact-info-value">Jl. Sudirman No. 88, Jakarta Pusat 10220</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fas fa-phone"></i></div>
          <div class="contact-info-text">
            <p class="contact-info-label">Phone</p>
            <p class="contact-info-value">+62 21 5555 8888</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
          <div class="contact-info-text">
            <p class="contact-info-label">Email</p>
            <p class="contact-info-value">hello@essencehotel.com</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="fas fa-clock"></i></div>
          <div class="contact-info-text">
            <p class="contact-info-label">Reception Hours</p>
            <p class="contact-info-value">Open 24 Hours · 7 Days a Week</p>
          </div>
        </div>
      </div>
    </div>

    <!-- KANAN: Map -->
    <div class="contact-map-wrap" data-aos="fade-left" data-aos-delay="300">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322328!2d106.8195613!3d-6.2087634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJl.%20Jend.%20Sudirman%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1234567890"
        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
      </iframe>
    </div>

  </div>
</section>
</section>
<footer>
    <div class="footer-grid">
        <div>
            <div class="footer-brand-name">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('img/hotel-logo.png') }}" alt="HotelKita Logo" class="footer-logo">
                </a>
            </div>
            <p class="footer-tagline">Experience the purest essence of luxury stay, where every detail is meticulously crafted to ensure your ultimate comfort and tranquility.</p>
        </div>

        <div class="footer-col">
            <h4>Rooms</h4>
            <ul>
                <li><a href="#">Standard Room</a></li>
                <li><a href="#">Superior Room</a></li>
                <li><a href="#">Deluxe Room</a></li>
                <li><a href="#">Junior Suite Room</a></li>
                <li><a href="#">Suite Room</a></li>

            </ul>
        </div>

        <div class="footer-col">
            <h4>Amenities</h4>
            <ul>
                <li><a href="#">Swimming Pool</a></li>
                <li><a href="#">Spa & Wellness</a></li>
                <li><a href="#">Restaurant</a></li>
                <li><a href="#">Meeting Rooms</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Info</h4>
            <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Policies</a></li>
                <li><a href="{{ route('login') }}">Admin Login</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <p>© {{ date('Y') }} Essence Hotel. All rights reserved.</p>
    </div>
</footer>
</body>
</html>

