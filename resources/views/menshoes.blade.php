{{-- @extends('layouts.master')
@section('title')
Men Shoes | Stylish - Shoes Online Store
@endsection

@section('content')
 <section id="intro" class="position-relative mt-4">
    <div class="container-lg">
      <div class="swiper main-swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="card d-flex flex-row align-items-end border-0 large jarallax-keep-img">
              <img src="images/card-image1.jpg" alt="shoes" class="img-fluid jarallax-img">
              <div class="cart-concern p-3 m-3 p-lg-5 m-lg-5">
                <h2 class="card-title display-3 light">Stylish shoes for Women</h2>
                <a href="index.html"
                  class="text-uppercase light mt-3 d-inline-block text-hover fw-bold light-border">Shop Now</a>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="row g-4">
              <div class="col-lg-12 mb-4">
                <div class="card d-flex flex-row align-items-end border-0 jarallax-keep-img">
                  <img src="images/card-image2.jpg" alt="shoes" class="img-fluid jarallax-img">
                  <div class="cart-concern p-3 m-3 p-lg-5 m-lg-5">
                    <h2 class="card-title style-2 display-4 light">Sports Wear</h2>
                    <a href="index.html"
                      class="text-uppercase light mt-3 d-inline-block text-hover fw-bold light-border">Shop Now</a>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="card d-flex flex-row align-items-end border-0 jarallax-keep-img">
                  <img src="images/card-image3.jpg" alt="shoes" class="img-fluid jarallax-img">
                  <div class="cart-concern p-3 m-3 p-lg-5 m-lg-5">
                    <h2 class="card-title style-2 display-4 light">Fashion Shoes</h2>
                    <a href="index.html"
                      class="text-uppercase light mt-3 d-inline-block text-hover fw-bold light-border">Shop Now</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="card d-flex flex-row align-items-end border-0 large jarallax-keep-img">
              <img src="images/card-image4.jpg" alt="shoes" class="img-fluid jarallax-img">
              <div class="cart-concern p-3 m-3 p-lg-5 m-lg-5">
                <h2 class="card-title display-3 light">Stylish shoes for men</h2>
                <a href="index.html"
                  class="text-uppercase light mt-3 d-inline-block text-hover fw-bold light-border">Shop Now</a>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="row g-4">
              <div class="col-lg-12 mb-4">
                <div class="card d-flex flex-row align-items-end border-0 jarallax-keep-img">
                  <img src="images/card-image5.jpg" alt="shoes" class="img-fluid jarallax-img">
                  <div class="cart-concern p-3 m-3 p-lg-5 m-lg-5">
                    <h2 class="card-title style-2 display-4 light">Men Shoes</h2>
                    <a href="index.html"
                      class="text-uppercase light mt-3 d-inline-block text-hover fw-bold light-border">Shop Now</a>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="card d-flex flex-row align-items-end border-0 jarallax-keep-img">
                  <img src="images/card-image6.jpg" alt="shoes" class="img-fluid jarallax-img">
                  <div class="cart-concern p-3 m-3 p-lg-5 m-lg-5">
                    <h2 class="card-title style-2 display-4 light">Women Shoes</h2>
                    <a href="index.html"
                      class="text-uppercase light mt-3 d-inline-block text-hover fw-bold light-border">Shop Now</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </section>


@endsection --}}



{{-- @extends('layouts.master')

@section('title')
Men Shoes | Stylish - Shoes Online Store
@endsection

@section('content') --}}
{{-- ============================================================================ --}}


 
  

{{-- <div class="product-card" style="display:inline-block; width: 300px; height: 300px; position: relative; overflow: hidden; border: 1px solid #eee; margin: 10px;">
  <!-- Product Image -->
  <div class="product-image" style="height: 180px; overflow: hidden;">
    <img src="{{url($item -> image )}}" alt="Men's Running Shoes" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
  </div>
  
  <!-- Product Info -->
  <div class="product-info p-3" style="height: 120px; display: flex; flex-direction: column; justify-content: space-between;">

    <div>
      <h5 class="product-title mb-1" style="font-size: 14px; font-weight: 600;"> {{$item -> name}} </h5>
      <p class="product-price mb-2" style="font-size: 16px; font-weight: 700; color: #111;">$ {{$item -> price}}</p>
    </div> --}}

  {{-- @foreach ($products as $item)

    <div class="product-card" style="display:inline-block; width: 300px; height: 300px; position: relative; overflow: hidden; border: 1px solid #eee; margin: 10px;">
  <!-- Product Image -->
  <div class="product-image" style="height: 180px; overflow: hidden;">
    <img src="{{url($item->image)}}" alt="Men's Running Shoes" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
  </div>
  
  <!-- Product Info -->
  <div class="product-info p-3" style="height: 120px; display: flex; flex-direction: column; justify-content: space-between;">
    <div>
      <h5 class="product-title mb-1" style="font-size: 14px; font-weight: 600;">{{$item->name}}</h5>
      <p class="product-price mb-2" style="font-size: 16px; font-weight: 700; color: #111;">$ {{$item->price}}</p>
    </div>
    
    
    <!-- Action Buttons -->
    <div class="product-actions d-flex justify-content-between">
      <!-- View Button -->
      <button class="btn btn-sm btn-outline-dark" 
              style="width: 30%; padding: 5px; font-size: 12px;"
              data-bs-toggle="modal" 
              data-bs-target="#productModal{{$item->id}}">
        <svg width="14" height="14" fill="currentColor" class="me-1">
          <use xlink:href="#quick-view"></use>
        </svg>
        View
      </button>
      
      {{-- <!-- Delete Button -->
      <button class="btn btn-sm btn-outline-danger" 
              style="width: 30%; padding: 5px; font-size: 12px;"
              onclick="confirmDelete()">
        <svg width="14" height="14" fill="currentColor" class="me-1">
          <use xlink:href="#close"></use>
        </svg>
        Delete
      </button> --}}
      
      <!-- Buy Button -->
      {{-- <button class="btn btn-sm btn-black hvr-sweep-to-right" 
              style="width: 30%; padding: 5px; font-size: 12px; color: white;">
        <svg width="14" height="14" fill="currentColor" class="me-1">
          <use xlink:href="#shopping-cart"></use>
        </svg>
        Buy
      </button>
    </div> --}}
  {{-- </div>
 </div>

@endforeach  --}}








@extends('layouts.master')

@section('title')
Men Shoes | Stylish - Shoes Online Store
@endsection

@section('content')

<div>
 

   @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div> 
     @endif

</div>

@foreach ($products as $item)
<div class="product-card" style="display:inline-block; width: 300px; height: 300px; position: relative; overflow: hidden; border: 1px solid #eee; margin: 10px;">
  <!-- Product Image -->
  <div class="product-image" style="height: 180px; overflow: hidden;">
    <img src="{{ url($item->image) }}" alt="{{ $item->name }}" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
  </div>
  
  <!-- Product Info -->
  <div class="product-info p-3" style="height: 120px; display: flex; flex-direction: column; justify-content: space-between;">
    <div>
      <h5 class="product-title mb-1" style="font-size: 14px; font-weight: 600;">{{ $item->name }}</h5>
      <p class="product-price mb-2" style="font-size: 16px; font-weight: 700; color: #111;">${{ number_format($item->price, 2) }}</p>
    </div>
    
    <!-- Action Buttons -->
    <div class="product-actions d-flex justify-content-between">
      <!-- View Button -->
      <button class="btn btn-sm btn-outline-dark" 
              style="width: 30%; padding: 5px; font-size: 12px;"
              data-bs-toggle="modal" 
              data-bs-target="#productModal{{ $item->id }}">
        <svg width="14" height="14" fill="currentColor" class="me-1">
          <use xlink:href="#quick-view"></use>
        </svg>
        View
      </button>

      {{-- add to cart button --}}
      <a class="btn btn-sm btn-black hvr-sweep-to-right"
       style="width: 30%; padding: 5px; font-size: 12px;" href="{{route('addtocart', $item->id)}}" >Add To Cart</a>

      <!-- Buy Button -->
      <button class="btn btn-sm btn-black hvr-sweep-to-right" 
              style="width: 30%; padding: 5px; font-size: 12px; color: white;">
        <svg width="14" height="14" fill="currentColor" class="me-1">
          <use xlink:href="#shopping-cart"></use>
        </svg>
        Buy
      </button>
    </div>
  </div>
</div>

<!-- Product Modal - Unique for each product -->
<div class="modal fade" id="productModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen-md-down modal-md modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <div class="row">
          <div class="col-lg-12 col-md-12 mb-3">
            <div class="image-holder">
              <img src="{{ url($item->image) }}" alt="{{ $item->name }}" class="img-fluid">
            </div>
          </div>
          <div class="col-lg-12 col-md-12">
            <div class="summary">
              <div class="summary-content fs-6">
                <div class="product-header d-flex justify-content-between mt-4">
                  <h3 class="display-7">{{ $item->name }}</h3>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <span class="product-price fs-3">${{ number_format($item->price, 2) }}</span>
                <div class="product-details">
                  <p class="fs-7">{{ $item->description }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endforeach


{{-- ========================================================================= --}}
<script>
function confirmDelete() {
  if(confirm('Are you sure you want to remove this item?')) {
    // Add your delete logic here
    alert('Item removed successfully');
  }
}
</script>
@endsection
