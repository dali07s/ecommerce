@extends('layouts.master')

@section('title')
Contact Us | Stylish - Shoes Online Store
@endsection

@section('content')
<section class="contact-section py-5">
  <div class="container-lg">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center mb-5">
        <h1 class="display-4 mb-3">Contact Us</h1>
        <p class="lead">We'd love to hear from you! Whether you have questions about our products, need assistance with an order, or just want to say hello, our team is ready to help.</p>
      </div>
    </div>

    <div class="row g-5">
      <!-- Contact Information -->
      <div class="col-lg-4">
        <div class="contact-info bg-light p-4 rounded shadow-sm h-100">
          <h3 class="h4 mb-4">Get In Touch</h3>
          
          <div class="d-flex mb-4">
            <div class="me-3 text-primary">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
              </svg>
            </div>
            <div>
              <h4 class="h6 mb-1">Phone</h4>
              <p class="mb-0"><a href="tel:0779404120">0779 404 120</a></p>
            </div>
          </div>

          <div class="d-flex mb-4">
            <div class="me-3 text-primary">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
              </svg>
            </div>
            <div>
              <h4 class="h6 mb-1">Email</h4>
              <p class="mb-0"><a href="mailto:abdellah.merzoug@.com">abdellah.merzoug@.com</a></p>
            </div>
          </div>

          <div class="d-flex mb-4">
            <div class="me-3 text-primary">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
              </svg>
            </div>
            <div>
              <h4 class="h6 mb-1">Address</h4>
              <p class="mb-0">123 Shoe Street, Fashion District<br>Toulouse, France</p>
            </div>
          </div>

          <div class="d-flex mb-4">
            <div class="me-3 text-primary">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
              </svg>
            </div>
            <div>
              <h4 class="h6 mb-1">Business Hours</h4>
              <p class="mb-0">Monday - Friday: 9am - 6pm<br>Saturday: 10am - 4pm<br>Sunday: Closed</p>
            </div>
          </div>

          <div class="social-links mt-4">
            <h4 class="h6 mb-3">Follow Us</h4>
            <a href="#" class="me-3 text-dark"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="me-3 text-dark"><i class="fab fa-twitter"></i></a>
            <a href="#" class="me-3 text-dark"><i class="fab fa-instagram"></i></a>
            <a href="#" class="me-3 text-dark"><i class="fab fa-pinterest-p"></i></a>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-8">
        <div class="contact-form bg-white p-4 rounded shadow-sm">
          <h3 class="h4 mb-4">Send Us a Message</h3>
          <form id="contactForm" method="POST">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" class="form-control" id="name" required>
              </div>
              <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" required>
              </div>
            </div>
            <div class="mb-3">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" class="form-control" id="subject" required>
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary px-4 py-2">Send Message</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Map Section -->
    <div class="row mt-5">
      <div class="col-12">
        <div class="map-container rounded overflow-hidden shadow-sm">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2889.216762932494!2d1.444315315364896!3d43.60446217912303!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12aebb6fec7552ff%3A0x406f69c2f411030!2sToulouse%2C%20France!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('styles')
<style>
  .contact-section {
    background-color: #f8f9fa;
  }
  .contact-info svg, .social-links i {
    width: 24px;
    height: 24px;
  }
  .contact-form .form-control {
    border-radius: 0;
    border: 1px solid #ddd;
  }
  .contact-form .btn-primary {
    background-color: #111;
    border-color: #111;
    border-radius: 0;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 1px;
  }
  .contact-form .btn-primary:hover {
    background-color: #333;
    border-color: #333;
  }
  .map-container {
    height: 400px;
    background: #eee;
  }
</style>
@endsection

@section('scripts')
<script>
  document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    // Here you would typically send the form data to your server
    alert('Thank you for your message! We will get back to you soon.');
    this.reset();
  });
</script>
@endsection