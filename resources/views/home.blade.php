<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Rasa Nusantara - Restoran & Kafe</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <meta property="og:image" content="https://bolt.new/static/og_default.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="https://bolt.new/static/og_default.png">
</head>
  <body>
    <header class="header">
      <nav class="nav-container">
        <div class="logo">
          <h2>Rasa Nusantara</h2>
        </div>
        <ul class="nav-menu">
          <li><a href="#home">Beranda</a></li>
          <li><a href="#profile">Profile</a></li>
          <li><a href="#menu">Menu</a></li>
          <li><a href="#gallery">Suasana</a></li>
          <li><a href="#location">Lokasi</a></li>
        </ul>
        <div class="nav-buttons">
          <a href="{{ route('order.index') }}" class="btn btn-primary">Pesan Sekarang</a>
          <a href="{{ route('member.create') }}" class="btn btn-secondary">Join Member</a>
        </div>
      </nav>
    </header>

    <section id="home" class="hero">
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <h1 class="hero-title">Cita Rasa Autentik<br>dalam Setiap Hidangan</h1>
        <p class="hero-subtitle">Nikmati pengalaman kuliner terbaik dengan sentuhan tradisional dan modern</p>
        <div class="hero-buttons">
          <a href="#menu" class="btn btn-hero-primary">Lihat Menu</a>
          <a href="#location" class="btn btn-hero-secondary">Kunjungi Kami</a>
        </div>
      </div>
    </section>

    <section id="profile" class="profile">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Tentang Kami</span>
          <h2 class="section-title">Cerita Rasa Nusantara</h2>
        </div>
        <div class="profile-content">
          <div class="profile-text">
            <p class="lead">Sejak tahun 2015, Rasa Nusantara telah menjadi destinasi kuliner favorit bagi pecinta masakan autentik Indonesia.</p>
            <p>Kami menghadirkan cita rasa tradisional yang dipadukan dengan sentuhan modern, menciptakan pengalaman bersantap yang tak terlupakan. Setiap hidangan kami dibuat dengan bahan-bahan pilihan berkualitas tinggi dan bumbu rempah asli Nusantara.</p>
            <p>Dengan suasana yang hangat dan pelayanan ramah, kami berkomitmen untuk memberikan pengalaman kuliner terbaik bagi setiap tamu yang datang.</p>
            <div class="profile-stats">
              <div class="stat-item">
                <h3>9+</h3>
                <p>Tahun Berdiri</p>
              </div>
              <div class="stat-item">
                <h3>50+</h3>
                <p>Menu Pilihan</p>
              </div>
              <div class="stat-item">
                <h3>15K+</h3>
                <p>Pelanggan Puas</p>
              </div>
            </div>
          </div>
          <div class="profile-image">
            <img src="https://images.pexels.com/photos/1581384/pexels-photo-1581384.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Restaurant Interior">
          </div>
        </div>
      </div>
    </section>

    <section id="menu" class="menu">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Menu Spesial</span>
          <h2 class="section-title">Hidangan Pilihan Kami</h2>
        </div>
        <div class="menu-grid">
          <div class="menu-card">
            <div class="menu-image">
              <img src="https://img.freepik.com/premium-photo/photo-delicious-tasty-nasi-goreng-plate-top-view_763111-17313.jpg" alt="Nasi Goreng Spesial">
              <span class="menu-badge">Best Seller</span>
            </div>
            <div class="menu-info">
              <h3>Nasi Goreng Spesial</h3>
              <p>Nasi goreng dengan bumbu rahasia, telur mata sapi, ayam suwir, dan kerupuk</p>
              <div class="menu-footer">
                <span class="price">Rp 45.000</span>
                <span class="rating">⭐ 4.8</span>
              </div>
            </div>
          </div>

          <div class="menu-card">
            <div class="menu-image">
              <img src="https://cdn0-production-images-kly.akamaized.net/gGm4jmmz03tCaYSZV47NwdMsnGE=/1x84:1000x647/1200x675/filters:quality(75):strip_icc():format(jpeg)/kly-media-production/medias/3549328/original/043938900_1629781494-shutterstock_1412734586.jpg" alt="Soto Ayam">
            </div>
            <div class="menu-info">
              <h3>Soto Ayam Kampung</h3>
              <p>Kuah soto kuning dengan ayam kampung empuk, telur, dan perkedel</p>
              <div class="menu-footer">
                <span class="price">Rp 38.000</span>
                <span class="rating">⭐ 4.7</span>
              </div>
            </div>
          </div>

          <div class="menu-card">
            <div class="menu-image">
              <img src="https://img.freepik.com/premium-photo/photo-rendang-curry-traditional-indonesian-food-generative-ai_667511-2672.jpg" alt="Rendang">
              <span class="menu-badge">Chef's Pick</span>
            </div>
            <div class="menu-info">
              <h3>Rendang Sapi Premium</h3>
              <p>Daging sapi empuk dengan bumbu rempah asli Padang yang kaya rasa</p>
              <div class="menu-footer">
                <span class="price">Rp 55.000</span>
                <span class="rating">⭐ 4.9</span>
              </div>
            </div>
          </div>

          <div class="menu-card">
            <div class="menu-image">
              <img src="https://cdn0-production-images-kly.akamaized.net/G5ixuiK4HtCegxQomNnJV9E8P_g=/1x435:1080x1043/1200x675/filters:quality(75):strip_icc():format(jpeg)/kly-media-production/medias/4122583/original/038772000_1660370558-Gado-Gado_-_Jakarta.jpg" alt="Gado-Gado">
            </div>
            <div class="menu-info">
              <h3>Gado-Gado Jakarta</h3>
              <p>Sayuran segar dengan bumbu kacang kental dan lontong</p>
              <div class="menu-footer">
                <span class="price">Rp 32.000</span>
                <span class="rating">⭐ 4.6</span>
              </div>
            </div>
          </div>

          <div class="menu-card">
            <div class="menu-image">
              <img src="https://th.bing.com/th/id/R.bfad1e9899688aacce771d009d3148e2?rik=nnwkI4X9i9TBog&riu=http%3a%2f%2fgrosirmesin.com%2fwp-content%2fuploads%2f2019%2f08%2fd823a1284bbd539e91df1402c1afafcc.jpg&ehk=GhPsR8FweM5%2fMtXeIVH1SL4anLcYIY8XK0MFCuSlhY4%3d&risl=&pid=ImgRaw&r=0" alt="Es Teh Manis">
            </div>
            <div class="menu-info">
              <h3>Es Teh Tarik Susu</h3>
              <p>Teh pilihan dengan susu segar dan gula aren</p>
              <div class="menu-footer">
                <span class="price">Rp 18.000</span>
                <span class="rating">⭐ 4.5</span>
              </div>
            </div>
          </div>

          <div class="menu-card">
            <div class="menu-image">
              <img src="https://www.aeki-aice.org/wp-content/uploads/2024/12/Jenis-jenis-Kopi-Nusantara.jpg" alt="Kopi">
            </div>
            <div class="menu-info">
              <h3>Kopi Nusantara</h3>
              <p>Kopi arabica pilihan dari perkebunan lokal terbaik</p>
              <div class="menu-footer">
                <span class="price">Rp 22.000</span>
                <span class="rating">⭐ 4.7</span>
              </div>
            </div>
          </div>
        </div>
        <div class="menu-cta">
          <a href="#pesan" class="btn btn-large">Lihat Menu Lengkap</a>
        </div>
      </div>
    </section>

    <section id="gallery" class="gallery">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Galeri</span>
          <h2 class="section-title">Suasana Tempat Kami</h2>
          <p class="section-description">Nikmati pengalaman bersantap dalam suasana yang nyaman dan menyenangkan</p>
        </div>
        <div class="gallery-grid">
          <div class="gallery-item gallery-large">
            <img src="https://images.pexels.com/photos/1581384/pexels-photo-1581384.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Interior Restoran">
            <div class="gallery-overlay">
              <h3>Ruang Utama</h3>
            </div>
          </div>
          <div class="gallery-item">
            <img src="https://images.pexels.com/photos/67468/pexels-photo-67468.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Outdoor Seating">
            <div class="gallery-overlay">
              <h3>Outdoor Area</h3>
            </div>
          </div>
          <div class="gallery-item">
            <img src="https://images.pexels.com/photos/1126728/pexels-photo-1126728.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Private Dining">
            <div class="gallery-overlay">
              <h3>Private Dining</h3>
            </div>
          </div>
          <div class="gallery-item">
            <img src="https://vakansiinfo.com/wp-content/uploads/2023/07/IMG_20230719_233711_1_1-jpg.webp" alt="Bar Area">
            <div class="gallery-overlay">
              <h3>Coffee Bar</h3>
            </div>
          </div>
          <div class="gallery-item">
            <img src="https://assets.pikiran-rakyat.com/crop/0x0:0x0/750x500/photo/2023/04/12/3168883839.jpg" alt="Cozy Corner">
            <div class="gallery-overlay">
              <h3>Cozy Corner</h3>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="location" class="location">
      <div class="container">
        <div class="section-header">
          <span class="section-tag">Lokasi</span>
          <h2 class="section-title">Kunjungi Kami</h2>
        </div>
        <div class="location-content">
          <div class="location-info">
            <div class="info-card">
              <div class="info-icon">📍</div>
              <div class="info-text">
                <h3>Alamat</h3>
                <p>Jl. Raya Kuliner No. 123<br>Jakarta Selatan, DKI Jakarta 12345</p>
              </div>
            </div>
            <div class="info-card">
              <div class="info-icon">🕐</div>
              <div class="info-text">
                <h3>Jam Operasional</h3>
                <p>Senin - Jumat: 10.00 - 22.00<br>Sabtu - Minggu: 09.00 - 23.00</p>
              </div>
            </div>
            <div class="info-card">
              <div class="info-icon">📞</div>
              <div class="info-text">
                <h3>Kontak</h3>
                <p>Telepon: (021) 1234-5678<br>WhatsApp: +62 812-3456-7890</p>
              </div>
            </div>
            <div class="info-card">
              <div class="info-icon">✉️</div>
              <div class="info-text">
                <h3>Email</h3>
                <p>info@rasanusantara.com<br>reservasi@rasanusantara.com</p>
              </div>
            </div>
          </div>
          <div class="location-map">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.0!2d106.8!3d-6.3!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTgnMDAuMCJTIDEwNsKwNDgnMDAuMCJF!5e0!3m2!1sen!2sid!4v1234567890"
              width="100%"
              height="100%"
              style="border:0;"
              allowfullscreen=""
              loading="lazy">
            </iframe>
          </div>
        </div>
      </div>
    </section>

    <footer class="footer">
      <div class="container">
        <div class="footer-content">
          <div class="footer-column">
            <h3 class="footer-logo">Rasa Nusantara</h3>
            <p>Menghadirkan cita rasa autentik Indonesia dalam setiap hidangan dengan kualitas terbaik dan pelayanan terbaik.</p>
            <div class="social-links">
              <a href="#" aria-label="Instagram">📷</a>
              <a href="#" aria-label="Facebook">📘</a>
              <a href="#" aria-label="Twitter">🐦</a>
              <a href="#" aria-label="TikTok">🎵</a>
            </div>
          </div>
          <div class="footer-column">
            <h4>Menu Cepat</h4>
            <ul>
              <li><a href="#home">Beranda</a></li>
              <li><a href="#profile">Tentang Kami</a></li>
              <li><a href="#menu">Menu</a></li>
              <li><a href="#gallery">Galeri</a></li>
              <li><a href="#location">Lokasi</a></li>
            </ul>
          </div>
          <div class="footer-column">
            <h4>Layanan</h4>
            <ul>
              <li><a href="#pesan">Pesan Online</a></li>
              <li><a href="#member">Membership</a></li>
              <li><a href="#">Catering</a></li>
              <li><a href="#">Private Event</a></li>
              <li><a href="#">Gift Card</a></li>
            </ul>
          </div>
          <div class="footer-column">
            <h4>Informasi</h4>
            <ul>
              <li><a href="#">Kebijakan Privasi</a></li>
              <li><a href="#">Syarat & Ketentuan</a></li>
              <li><a href="#">FAQ</a></li>
              <li><a href="#">Karir</a></li>
              <li><a href="#">Hubungi Kami</a></li>
            </ul>
          </div>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2025 Rasa Nusantara.</p>
        </div>
      </div>
    </footer>
  </body>
</html>
