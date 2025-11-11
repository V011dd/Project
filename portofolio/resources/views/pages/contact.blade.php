@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-6 mb-5">
            <h1 class="mb-4">Hubungi Saya</h1>
            <p class="lead mb-4">Silakan hubungi saya untuk diskusi project atau kolaborasi.</p>
            
            <div class="contact-info">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary rounded-circle p-3 me-3">
                        <i class="fas fa-envelope text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Email</h5>
                        <p class="mb-0">void5470@gmail.com</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success rounded-circle p-3 me-3">
                        <i class="fas fa-phone text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Telepon</h5>
                        <p class="mb-0">+62 895-3276-97023</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-info rounded-circle p-3 me-3">
                        <i class="fas fa-map-marker-alt text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Lokasi</h5>
                        <p class="mb-0">Makassar, Indonesia</p>
                    </div>
                </div>
            </div>
            
            <div class="social-links mt-4">
                <a href="#" class="btn btn-outline-dark me-2">
                    <i class="fab fa-github me-2"></i>GitHub
                </a>
                <a href="#" class="btn btn-outline-primary me-2">
                    <i class="fab fa-linkedin me-2"></i>LinkedIn
                </a>
                <a href="#" class="btn btn-outline-danger">
                    <i class="fab fa-instagram me-2"></i>Instagram
                </a>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">Kirim Pesan</h5>
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subjek</label>
                            <input type="text" class="form-control" id="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection