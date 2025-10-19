@extends('index')
@section('page-title', 'product')
@section('content')
<style>
    .contact {
        padding: 50px 0;
    }

    .form-massage {
        margin: auto;
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        animation: fadeInUp 0.8s ease;
    }

    .contact-form input,
    .contact-form textarea {
        border: 1px solid #ddd;
        transition: all 0.3s ease-in-out;
    }

    .contact-form input:focus,
    .contact-form textarea:focus {
        border-color: #ffc107;
        box-shadow: 0 0 5px rgba(255, 193, 7, 0.5);
    }

    .btn-contact {
        background: #ffc107;
        color: #fff;
        transition: background 0.3s ease-in-out;
    }

    .btn-contact:hover {
        background: #e0a800;
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .col-6 {
            width: 100% !important;
        }
    }
</style>

<div class="container contact">
    <div class="row">
        <div class="col-6 form-massage">
            <h2>Contact Us for Any Questions</h2>
            <form class="contact-form">
              <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" class="form-control" id="name" />
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Your Email</label>
                <input type="email" class="form-control" id="email" />
              </div>
              <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="phone" />
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Your Message</label>
                <textarea class="form-control" id="message" rows="4"></textarea>
              </div>
              <button type="submit" class="btn btn-contact mb-4 text-center">Send Message</button>
            </form>
          </div>
    </div>
</div>
@endsection

