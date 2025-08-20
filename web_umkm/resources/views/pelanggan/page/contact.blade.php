@extends('pelanggan.layout.index')

@section('content')
<div class="container mt-5 mb-5">

    <div class="row">
        <div class="col text-center">
            <h1 class="display-4">Kontak Kami</h1>
            <p class="lead">Jims Honey Poris</p>
            <hr>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <h3 class="mb-3">Tentang Kami</h3>
            <p>
                Jims Honey Poris merupakan toko tas produk Indonesia yang terletak di Poris, Tangerang. 
                Toko tas ini berdiri sejak tahun 2023, Toko ini menyediakan
                beberapa produk atau pilihan fashion wanita berupa tas, dompet, dan jam tangan. 
            </p>
        </div>
        <div class="col-md-6">
            <img src="/images/toko4.jpg" alt="Foto Restoran" class="img-fluid rounded shadow-sm">
        </div>
    </div>

    <div class="row mt-5">
        <div class="col text-center">
            <h3 class="mb-3">Hubungi Kami</h3>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Alamat</h5>
                    <p class="card-text">
                        Jl.Alas Tua No39-A, Cipondoh Indah, Kec. Cipondoh, Kota Tangerang, Banten 15148
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Telepon</h5>
                    <p class="card-text">0821-2241-0984</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Email</h5>
                    <p class="card-text">JimsHoneyPoris@gmail.com</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Google Maps Section -->
    <div class="row mt-5">
        <div class="col text-center mb-4">
            <h3>Lokasi Kami</h3>
        </div>
        <div class="col-12">
            <div class="map-container" style="width: 100%; height: 450px; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.5974776365823!2d106.68883067475796!3d-6.186824360679287!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f929f0fdfe45%3A0x96b484a839622fb3!2sJl.%20Alas%20Tua%20No.39A%2C%20Poris%20Gaga%2C%20Kec.%20Batuceper%2C%20Kota%20Tangerang%2C%20Banten%2015122!5e0!3m2!1sen!2sid!4v1709457106434!5m2!1sen!2sid"
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>

    <!-- Informasi Tambahan -->
    <div class="row mt-4 mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Petunjuk Arah</h5>
                    <p class="card-text">
                        Toko kami terletak di Jl. Alas Tua No39-A, dekat dengan:
                        <ul>
                            <li>Pasar Poris</li>
                            <li>Terminal Poris</li>
                            <li>Stasiun Poris</li>
                        </ul>
                        <strong>Jam Operasional:</strong><br>
                        Senin - Minggu: 09:00 - 21:00 WIB
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

