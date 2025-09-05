@extends('layouts.master')
@section('title')
  Stylish - Login
@endsection

@section('content')
  <section class="login-section py-5 my-5">
    <div class="container-lg">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="card shadow-sm border-0">
            <div class="card-body p-5">
              <h2 class="card-title text-center mb-4">Login</h2>
              <form action="{{ route('login.user') }}" method="POST">
                @csrf
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control ps-3 text-input @error('email') is-invalid @enderror" 
                         id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="mb-4">
                  <label for="password" class="form-label">Password</label>
                  <input type="password" class="form-control ps-3 text-input @error('password') is-invalid @enderror" 
                         id="password" name="password" placeholder="Enter your password" required>
                  @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <div class="checkbox d-flex justify-content-between mb-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label" for="remember">Remember me</label>
                  </div>
                  <a href="#" class="text-decoration-none">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-red hvr-sweep-to-right dark-sweep w-100">Login</button>
              </form>
              <div class="text-center mt-4">
                <p>Don't have an account? <a href="/register" class="text-decoration-none fw-bold">Register here</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection