<!-- Top Navbar -->
<nav class="navbar py-2" style="background-color:#0c141f;">
  <div class="container-fluid d-flex flex-wrap align-items-center justify-content-between px-3">

    <!-- Logo -->
    <a class="navbar-brand text-white fw-bold me-2  mb-2 mb-lg-0 ms-5" href="{{ route('website.home') }}  ">
      Shop
    </a>

    <!-- Search bar -->
    <form class="d-flex flex-grow-1 mx-2 my-2 my-lg-0" style="max-width:500px;">
      <input class="form-control border-0 shadow-sm flex-grow-1" type="search" placeholder="Search products..." aria-label="Search" style="height:45px; border-radius:0;">
      <button class="btn shadow-sm" type="submit" style="height:45px; width:50px; background-color:#ff69b4; border-radius:0; color:white;">
        <i class="bi bi-search"></i>
      </button>
    </form>

    <!-- Hamburger (mobile) -->
    <button class="btn text-white d-lg-none ms-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
      <i class="bi bi-list fs-2"></i>
    </button>

    <!-- Desktop Right Icons -->
    <div class="d-none d-lg-flex align-items-center ms-4 text-white mb-2 mb-lg-0 me-5">
      <i class="bi bi-telephone-fill me-2"></i> +91 98765 87770
      <i class="bi bi-envelope-fill ms-3 me-2"></i> support@myshop.com
    </div>
  </div>
</nav>


<!-- Bottom Navbar-->
<nav class="navbar navbar-expand-lg py-2 d-none d-lg-block" style="background-color:#0f2d64;">
  <div class="container-fluid">
    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold">

      <!-- Shop Category Dropdown -->
      <li class="nav-item dropdown me-3">
        <a class="nav-link dropdown-toggle text-white" href="#" id="categoryDropdown" role="button" data-bs-toggle="dropdown">
          Shop by Category
        </a>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="#">Electronics</a></li>
          <li><a class="dropdown-item" href="#">Fashion</a></li>
          <li><a class="dropdown-item" href="#">Home & Kitchen</a></li>
          <li><a class="dropdown-item" href="#">Books</a></li>
          <li><a class="dropdown-item" href="#">Sports</a></li>
        </ul>
      </li>

      <li class="nav-item me-3"><a class="nav-link text-white" href="#">Fashion</a></li>
      <li class="nav-item me-3"><a class="nav-link text-white" href="#">Home & Decor</a></li>
      <li class="nav-item me-3"><a class="nav-link text-white" href="#">Books</a></li>
    </ul>

<ul class="navbar-nav mb-2 mb-lg-0 me-5"> 
    <li class="nav-item d-flex align-items-center me-3">
    @if(Auth::check())
        <form action="{{ route('website.home') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-warning btn-sm text-dark">Logout</button>
        </form>
    @else
        <!-- User is not logged in: show Login & Register -->
        <a href="{{ route('website.home') }}" class="btn btn-outline-light btn-sm me-2">Login</a>
        <a href="{{ route('website.home') }}" class="btn btn-outline-light btn-sm me-2">Register</a>
    @endif
</li>



<li class="nav-item me-3 d-flex flex-column align-items-center text-center">
    <a class="nav-link text-white" href="#">
        <i class="bi bi-person-circle fs-5"></i>
    </a>
    <span style="color: white; font-size: 0.9rem;">
        {{ Auth::check() ? Auth::user()->name : 'Zynep Zehra' }}
    </span>
</li>


      <li class="nav-item">
        <a class="nav-link text-white position-relative" href="{{ route('cart.index') }}">
          <i class="bi bi-cart4 fs-5"></i>
          @php $cart = session()->get('cart', []); @endphp
          @if(count($cart) > 0)
            <span class="badge rounded-pill  text-dark position-absolute top-0 start-100 translate-middle  " style="background-color:aqua ">
              {{ count($cart) }}
            </span>
          @endif
        </a>

        
    <p style="color: white">Cart</p>

      </li>
    </ul>
  </div>
</nav>

<!-- Offcanvas Sidebar  -->
<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">

    <!-- Navigation Links -->
    <ul class="navbar-nav fw-semibold">
      <li class="nav-item dropdown mb-2">
        <a class="nav-link dropdown-toggle text-white" href="#" id="categoryDropdownMobile" role="button" data-bs-toggle="dropdown">
          Shop by Category
        </a>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="#">Electronics</a></li>
          <li><a class="dropdown-item" href="#">Fashion</a></li>
          <li><a class="dropdown-item" href="#">Home & Kitchen</a></li>
          <li><a class="dropdown-item" href="#">Books</a></li>
          <li><a class="dropdown-item" href="#">Sports</a></li>
        </ul>
      </li>

      <li class="nav-item"><a class="nav-link text-white" href="#">Home Decor</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="#">Fashion</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="#">Furniture </a></li>
    </ul>

    <!-- Icons -->
    <div class="d-flex mt-3">
      <a class="nav-link text-white me-3" href="#"><i class="bi bi-person-circle fs-5"></i></a>
  
      <a class="nav-link text-white position-relative" href="{{ route('cart.index') }}">
        <i class="bi bi-cart4 fs-5"></i>
        @php $cart = session()->get('cart', []); @endphp
        @if(count($cart) > 0)
          <span class="badge rounded-pill  text-dark position-absolute top-0 start-100 translate-middle" style="background-color:aqua">
            {{ count($cart) }}
          </span>
        @endif
      </a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
