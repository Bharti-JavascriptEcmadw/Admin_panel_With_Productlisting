<!-- Hero Banner Section -->
<div id="heroBanner" class="carousel slide mt-5" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-inner">

    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="https://picsum.photos/1920/500?random=1" class="d-block w-100 img-fluid hero-img" alt="Slide 1">
      <div class="carousel-caption d-none d-md-block text-start">
        <h1 class="fw-bold display-5">Big Sale on Electronics</h1>
        <p class="lead">Up to 50% off on top brands</p>
        <a href="#" class="btn btn-warning btn-lg shadow">Shop Now</a>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="https://picsum.photos/1920/500?random=2" class="d-block w-100 img-fluid hero-img" alt="Slide 2">
      <div class="carousel-caption d-none d-md-block text-center">
        <h1 class="fw-bold display-5">Fashion Deals</h1>
        <p class="lead">Trendy styles at amazing prices</p>
        <a href="#" class="btn btn-warning btn-lg shadow">Shop Now</a>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="https://picsum.photos/1920/500?random=3" class="d-block w-100 img-fluid hero-img" alt="Slide 3">
      <div class="carousel-caption d-none d-md-block text-end">
        <h1 class="fw-bold display-5">Home Essentials</h1>
        <p class="lead">Upgrade your home today</p>
        <a href="#" class="btn btn-warning btn-lg shadow">Shop Now</a>
      </div>
    </div>

  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#heroBanner" data-bs-slide="prev">
    <span class="carousel-control-prev-icon bg-dark rounded-circle"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroBanner" data-bs-slide="next">
    <span class="carousel-control-next-icon bg-dark rounded-circle"></span>
  </button>

  <!-- Indicators -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#heroBanner" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#heroBanner" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#heroBanner" data-bs-slide-to="2"></button>
  </div>
</div>

<style>
.hero-img {
  height: 500px;        
  object-fit: cover;    
}

.carousel-caption h1 {
  text-shadow: 0 2px 8px rgba(0,0,0,0.7);
}

.carousel-caption p {
  text-shadow: 0 1px 6px rgba(0,0,0,0.6);
}

@media (max-width: 768px) {
  .hero-img { height: 350px; }
}
@media (max-width: 480px) {
  .hero-img { height: 250px; }
}
</style>
