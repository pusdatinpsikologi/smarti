<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F.PSI - Test Psikologi Digital</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }

        .logo {
            font-weight: bold;
            font-size: 24px;
        }

        nav {
            display: flex;
            align-items: center;
        }

        nav a {
            margin-left: 20px;
            text-decoration: none;
            color: #333;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4a4a4a;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        section {
            margin-bottom: 60px;
        }

        .hero,
        .services,
        .testimonials,
        .clients,
        .cta {
            text-align: center;
        }

        .hero h1 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .hero p {
            margin-bottom: 30px;
        }

        .hero-image,
        .service-image,
        .testimonial-image,
        .client-logo {
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .hero-image {
            height: 300px;
            margin-top: 30px;
        }

        .service-items {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .service-item {
            width: 30%;
        }

        .service-image {
            height: 150px;
            margin-bottom: 15px;
        }

        .service-item h3 {
            margin-bottom: 10px;
        }

        .service-item p {
            margin-bottom: 15px;
        }

        .testimonial-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin: 0 auto 20px;
        }

        .testimonial p {
            max-width: 800px;
            margin: 0 auto 20px;
        }

        .client-logos {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .client-logo {
            width: 18%;
            height: 60px;
            margin-bottom: 20px;
        }

        .cta h2 {
            margin-bottom: 20px;
        }

        .cta p {
            max-width: 600px;
            margin: 0 auto 30px;
        }

        footer {
            background-color: #f0f0f0;
            padding: 40px 0;
            text-align: center;
        }

        footer nav {
            margin-bottom: 20px;
        }

        footer nav a {
            margin: 0 10px;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background-color: #333;
            margin: 2px 0;
        }

        @media (max-width: 768px) {
            .hamburger {
                display: flex;
            }

            nav {
                position: fixed;
                top: 0;
                left: -100%;
                width: 80%;
                height: 100vh;
                background-color: white;
                flex-direction: column;
                align-items: flex-start;
                padding: 20px;
                transition: left 0.3s ease;
                z-index: 1000;
            }

            nav.active {
                left: 0;
            }

            nav a {
                margin: 10px 0;
            }

            .service-items {
                flex-direction: column;
            }

            .service-item {
                width: 100%;
                margin-bottom: 30px;
            }

            .client-logo {
                width: 48%;
            }

            .hero h1 {
                font-size: 28px;
            }

            .button {
                display: block;
                margin: 10px 0;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="logo">F.PSI</div>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <nav>
                <a href="#">Beranda</a>
                <a href="#">Tentang Kami</a>
                <a href="#">Paket Test</a>
                <a href="#">Kontak</a>
                <a href="{{ route('login') }}">Log In</a>
                <a href="{{ route('register') }}" class="button">Daftar</a>
            </nav>
        </header>

        <main>
            <section class="hero">
                <h1>Test Psikologi Digital</h1>
                <p>Occaecat est ipsum reprehenderit reprehenderit veniam anim laborum est esse duis occaecat
                    reprehenderit pariatur.</p>
                <a href="#" class="button">Daftar</a>
                <a href="#" class="button">Pelajari</a>
                <div class="hero-image">
                    <span>Hero Image Placeholder</span>
                </div>
            </section>

            <section class="services">
                <h2>Layanan Kami</h2>
                <p>Do consectetur proident proident id aliquotip aliquotip consequat pariatur ad ex velit do Lorem
                    reprehenderit.</p>
                <div class="service-items">
                    <div class="service-item">
                        <div class="service-image">
                            <span>Image</span>
                        </div>
                        <h3>Personal</h3>
                        <p>Do consectetur proident proident id aliquotip aliquotip consequat.</p>
                        <a href="#" class="button">Pelajari</a>
                    </div>
                    <div class="service-item">
                        <div class="service-image">
                            <span>Image</span>
                        </div>
                        <h3>Perusahaan/Instansi</h3>
                        <p>Adipisicing labore ex nulla dolor et ad sunt aliquip labore id.</p>
                        <a href="#" class="button">Pelajari</a>
                    </div>
                    <div class="service-item">
                        <div class="service-image">
                            <span>Image</span>
                        </div>
                        <h3>Praktisi</h3>
                        <p>Consequat dolor exercitation minim ea aliquip officia et.</p>
                        <a href="#" class="button">Pelajari</a>
                    </div>
                </div>
            </section>

            <section class="testimonials">
                <div class="testimonial">
                    <div class="testimonial-image">
                        <span>Photo</span>
                    </div>
                    <p>"Aliqua cupidatat id duis irure sunt exercitation voluptate cillum. Consectetur ad do in
                        reprehenderit est dolor elit et exercitation do ad. Consectetur ad ex do in reprehenderit est
                        dolor elit et exercitation"</p>
                    <p><strong>Bambang</strong><br>PT Indonesia Sehat</p>
                </div>
            </section>

            <section class="clients">
                <h2>Klien Kami</h2>
                <div class="client-logos">
                    <div class="client-logo">Garuda Indonesia</div>
                    <div class="client-logo">Polri</div>
                    <div class="client-logo">Unilever</div>
                    <div class="client-logo">Bina Nusantara</div>
                    <div class="client-logo">Tiket.com</div>
                </div>
            </section>

            <section class="cta">
                <h2>Kenali Keunggulan Anda dengan Tes Psikologi</h2>
                <p>Qui ut exercitation officia proident enim non tempor tempor ipsum ex nulla ex adipiscing ad consequat
                    enim elit cupidatat drgni.</p>
                <a href="#" class="button">Pilih Test</a>
            </section>
        </main>
    </div>

    <footer>
        <div class="container">
            <nav>
                <a href="#">Tentang Kami</a>
                <a href="#">Paket Test</a>
                <a href="#">Kontak</a>
            </nav>
            <p>&copy; 2022 Test UI UI. - Privacy - Terms - Sitemap</p>
        </div>
    </footer>

    <script>
        const hamburger = document.querySelector('.hamburger');
    const nav = document.querySelector('nav');

    hamburger.addEventListener('click', () => {
        nav.classList.toggle('active');
    });
    </script>
</body>

</html>
