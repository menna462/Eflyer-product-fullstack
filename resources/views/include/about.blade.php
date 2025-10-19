@extends('index')
@section('page-title', 'About')
@section('content')
<style>
.text-about{
    font-size: 30px;
    text-align: center;
    /* color: black; */
    font-weight: bold;
    margin: 50px;
}
.socials-icons a i{
    font-size: 30px;
    margin: 10px
}
</style>
  <!-- start about -->
  <p class="text-about">About</p>
  <div class="container custom-container mb-5">
    <div class="row g-4 align-items-center">
      <div class="col-md-6">
        <img src={{ asset('frontend/images/about.jpg') }} alt="Office" class="img-fluid rounded hanging-chair">
      </div>
        <div class="col-md-6">
            <h1 class="text-danger">Excellence 4You</h1>
            <h3>Excellence is not just a motto — it's what we live by in every detail.</h3>
            <h2 class="fw-bold">Who We Are</h2>
            <p>At Excellence 4You, we believe that true quality starts with the details. We are a comprehensive online store offering a wide selection of carefully curated products that combine high quality and variety to meet your needs and exceed your expectations</p>
            <h2 class="fw-bold">Our Vision</h2>
            <p>Our goal is to be the first destination for those seeking reliability and premium quality — through a smooth, refined shopping experience built on innovation and genuine customer care.</p>
                <h2 class="fw-bold">Why Choose Us</h2>
            <p>We provide you with carefully selected, high-quality products and a seamless, secure shopping experience — supported by fast, responsive customer service and exclusive offers that bring real value to your journey..</p>
            <h2>Our Commitment to You</h2>
            <p>
                At Excellence 4You, your satisfaction is at the heart of everything we do. We promise a shopping experience that reflects your standards — built on trust, quality, and a constant drive to improve so we always meet and exceed your expectations.</p>
            <hr>
            <div class="socials-icons text-center ">
              <a href="#" class="me-3 text-dark "><i class="fa-brands fa-facebook"></i></a>
              <a href="#" class="me-3 text-dark"><i class="fa-brands fa-twitter"></i></a>
              <a href="#" class="me-3 text-dark"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>
    </div>
</div>
<!-- end about -->
@endsection

