
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EventEase - Plan Your Perfect Event</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #17233d;
            --purple: #7655d9;
            --light-purple: #a78bfa;
            --soft: #f0ebff;
            --white: #ffffff;
            --text: #555;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--dark);
            background: #fff;
        }

        a {
            text-decoration: none;
        }

        /* Header */

        .header {
            width: 100%;
            background: white;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 3px 18px rgba(0,0,0,0.06);
        }

        .navbar {
            max-width: 1250px;
            margin: auto;
            padding: 17px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: linear-gradient(135deg, #7655d9, #a78bfa);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: bold;
        }

        .brand-name {
            font-size: 25px;
            font-weight: 800;
            color: black;
        }

        .brand-tagline {
            font-size: 9px;
            color: black;
            letter-spacing: 2px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 27px;
        }

        .nav-links a {
            color: var(--dark);
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--purple);
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-btn {
            color: var(--purple);
            border: 1px solid var(--purple);
            padding: 10px 21px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
        }

        .register-btn {
            background: var(--purple);
            color: white;
            padding: 11px 22px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 700;
        }

        .login-btn:hover {
            background: var(--soft);
        }

        .register-btn:hover,
        .primary-btn:hover {
            background: #6040c2;
        }

        /* Hero Section */

        .hero {
            width: 100%;
            min-height: 620px;

            background:
                linear-gradient(
                    90deg,
                    rgba(15, 20, 35, 0.82),
                    rgba(15, 20, 35, 0.50),
                    rgba(15, 20, 35, 0.18)
                ),
                url("{{ asset('images/732f5b63-a80a-432b-be9c-1ff1eadcb292.png') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            display: flex;
            align-items: center;
            padding: 80px 8%;
            position: relative;
        }

        .hero-content {
            max-width: 720px;
            color: white;
        }

        .hero-label {
            display: inline-block;
            padding: 9px 18px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.35);
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 60px;
            line-height: 1.2;
            margin-bottom: 22px;
            color: white;
        }

        .hero h1 span {
            color: #d3baff;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.9;
            color: #f0f0f0;
            max-width: 590px;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .primary-btn {
            display: inline-block;
            background: var(--purple);
            color: white;
            padding: 15px 29px;
            border-radius: 8px;
            font-weight: 700;
            transition: 0.3s;
        }

        .outline-btn {
            display: inline-block;
            background: transparent;
            border: 1px solid white;
            color: white;
            padding: 14px 29px;
            border-radius: 8px;
            font-weight: 700;
            transition: 0.3s;
        }

        .outline-btn:hover {
            background: white;
            color: var(--dark);
        }

        /* Stats */

        .stats {
            max-width: 1100px;
            margin: -45px auto 65px;
            position: relative;
            z-index: 2;
            background: white;
            box-shadow: 0 8px 35px rgba(0,0,0,0.09);
            border-radius: 15px;
            padding: 28px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            text-align: center;
        }

        .stat-item {
            padding: 12px;
            border-right: 1px solid #eee;
        }

        .stat-item:last-child {
            border-right: none;
        }

        .stat-item h2 {
            color: var(--purple);
            font-size: 30px;
            margin-bottom: 5px;
        }

        .stat-item p {
            color: black;
            font-size: 14px;
        }

        /* Common Section */

        .section {
            padding: 75px 25px;
        }

        .section-inner {
            max-width: 1150px;
            margin: auto;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-heading span {
            color: var(--purple);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            margin: 12px 0;
        }

        .section-heading p {
            color: black;
            max-width: 600px;
            margin: auto;
            line-height: 1.8;
        }

        /* Categories */

        .categories {
            background: #faf9ff;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
        }

        
.category-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
}

.category-card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #eee9ff;
    transition: 0.3s;
}

.category-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 30px rgba(118,85,217,0.15);
}

.category-card img {
    width: 100%;
    height: 190px;
    object-fit: cover;
    display: block;
}

.category-info {
    padding: 20px 15px;
    text-align: center;
}

.category-info h3 {
    font-size: 17px;
    margin-bottom: 9px;
    color: #17233d;
}

.category-info p {
    color: black;
    font-size: 13px;
    line-height: 1.6;
}

/* Latest Vendor Services */

.latest-services {
    background: #fff;
}

.service-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.service-card {
    background: white;
    border: 1px solid #eee9ff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(23,35,61,0.06);
    transition: 0.3s;
}

.service-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(118,85,217,0.14);
}

.service-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    display: block;
}

.service-no-image {
    height: 220px;
    background: #f0ebff;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #7655d9;
    font-size: 17px;
    font-weight: 700;
}

.service-details {
    padding: 22px;
}

.service-details h3 {
    font-size: 19px;
    margin-bottom: 10px;
    color: #17233d;
}

.service-category {
    display: inline-block;
    background: #f0ebff;
    color: #7655d9;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    margin-bottom: 12px;
}

.service-details p {
    color: #555;
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 12px;
}

.service-price {
    color: #7655d9;
    font-size: 19px;
    font-weight: 800;
    margin-bottom: 8px;
}

.service-vendor {
    font-size: 13px;
    color: #666;
    margin-bottom: 18px;
}

.service-book-btn {
    display: block;
    text-align: center;
    background: #7655d9;
    color: white;
    padding: 12px;
    border-radius: 8px;
    font-weight: 700;
}

.service-book-btn:hover {
    background: #6040c2;
}

.no-services {
    text-align: center;
    padding: 35px;
    background: #faf9ff;
    border-radius: 12px;
    color: #555;
}

@media(max-width: 900px) {
    .service-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .service-grid {
        grid-template-columns: 1fr;
    }
}


@media(max-width: 900px) {
    .category-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media(max-width: 600px) {
    .category-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}


        .category-card h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .category-card p {
            color: black;
            font-size: 12px;
            line-height: 1.6;
        }

        /* About */

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 55px;
            align-items: center;
        }

        
.about-image {
    height: 400px;
    border-radius: 18px;
    background-image: url("{{ asset('images/b27941bf-ab0c-4809-a092-ed268a540cf2.png') }}");
    background-size: 100% 100%;
    background-position: center;
    background-repeat: no-repeat;
}


        .about-content span {
            color: var(--purple);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .about-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            line-height: 1.3;
            margin: 15px 0 20px;
        }

        .about-content p {
            color:black;
            line-height: 1.9;
            margin-bottom: 20px;
        }

        .about-points {
            list-style: none;
            margin-bottom: 25px;
        }

        .about-points li {
            margin-bottom: 13px;
            color: black;
            font-size: 14px;
        }

        .about-points li::before {
            content: "✓";
            color: var(--purple);
            font-weight: bold;
            margin-right: 10px;
        }

        /* Features */

        .features {
            background: #faf9ff;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 13px;
            border: 1px solid #eee9ff;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background: var(--soft);
            color: var(--purple);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            margin-bottom: 12px;
            font-size: 18px;
        }

        .feature-card p {
            color: black;
            font-size: 14px;
            line-height: 1.8;
        }

        /* How it works */

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step-card {
            text-align: center;
            padding: 25px;
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: var(--purple);
            color: white;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 800;
        }

        .step-card h3 {
            margin-bottom: 12px;
        }

        .step-card p {
            color: black;
            font-size: 14px;
            line-height: 1.8;
        }

        /* CTA */

        .cta {
            background: linear-gradient(120deg, #17233d, #4c368c);
            padding: 75px 25px;
            text-align: center;
            color: white;
        }

        .cta h2 {
            font-family: 'Playfair Display', serif;
            font-size: 40px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #e4def8;
            margin-bottom: 28px;
            line-height: 1.8;
        }

        /* Footer */

        .footer {
            background: #111a2d;
            color: white;
            padding: 45px 25px 20px;
        }

        .footer-inner {
            max-width: 1150px;
            margin: auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
        }

        .footer h3 {
            margin-bottom: 18px;
            font-size: 18px;
        }

        .footer p {
            color: white;
            font-size: 14px;
            line-height: 1.9;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            color: white;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: white;
        }

        .copyright {
            max-width: 1150px;
            margin: 35px auto 0;
            border-top: 1px solid #30394c;
            padding-top: 20px;
            text-align: center;
            color: white;
            font-size: 13px;
        }

        /* Responsive */

        @media(max-width: 900px) {
            .nav-links {
                display: none;
            }

            .category-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .hero h1 {
                font-size: 48px;
            }

            .about-grid {
                gap: 30px;
            }
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 13px 15px;
                flex-wrap: wrap;
            }

            .brand-name {
                font-size: 21px;
            }

            .nav-buttons {
                gap: 7px;
            }

            .login-btn,
            .register-btn {
                padding: 9px 13px;
                font-size: 12px;
            }

            .hero {
                min-height: 550px;
                padding: 60px 22px;
                background-position: center;
            }

            .hero h1 {
                font-size: 39px;
            }

            .hero p {
                font-size: 15px;
            }

            .stats {
                margin: -25px 15px 40px;
                padding: 15px 5px;
            }

            .stat-item h2 {
                font-size: 22px;
            }

            .stat-item p {
                font-size: 11px;
            }

            .section {
                padding: 55px 18px;
            }

            .section-heading h2,
            .about-content h2 {
                font-size: 30px;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .about-grid,
            .feature-grid,
            .steps-grid,
            .footer-inner {
                grid-template-columns: 1fr;
            }

            .about-image {
                min-height: 280px;
            }

            .cta h2 {
                font-size: 30px;
            }

            .footer-inner {
                gap: 28px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="header">
        <div class="navbar">

            <a href="{{ route('home') }}" class="brand">
                <div class="brand-logo">E</div>
                <div>
                    <div class="brand-name">EventEase</div>
                    <div class="brand-tagline">MAKE MOMENTS MATTER</div>
                </div>
            </a>

            <nav class="nav-links">
                <a href="#home">Home</a>
                <a href="#events">Events</a>
                <a href="#about">About Us</a>
                <a href="#features">Features</a>
                <a href="#how-it-works">How It Works</a>
            </nav>

            <div class="nav-buttons">
                @if(Route::has('login'))
                    <a href="{{ route('login') }}" class="login-btn">Login</a>
                @endif

                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="register-btn">Register</a>
                @endif
            </div>

        </div>
    </header>


    <!-- Hero Section -->
    <section class="hero" id="home">

        <div class="hero-content">

            <div class="hero-label">
                ✨ YOUR EVENT, OUR PASSION
            </div>

            <h1>
                Create Beautiful
                <span>Memories</span>
                With EventEase
            </h1>

            <p>
                Make every celebration unforgettable.
                Discover professional event vendors, explore packages,
                compare prices and plan your special moments with ease.
            </p>

            <div class="hero-buttons">

                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="primary-btn">
                        Get Started →
                    </a>
                @endif

                <a href="#events" class="outline-btn">
                    Explore Events
                </a>

            </div>

        </div>

    </section>


    <!-- Stats -->
    <div class="stats">

        <div class="stat-item">
            <h2>Easy</h2>
            <p>Simple Event Planning</p>
        </div>

        <div class="stat-item">
            <h2>Trusted</h2>
            <p>Professional Vendors</p>
        </div>

        <div class="stat-item">
            <h2>Smart</h2>
            <p>Compare Packages & Prices</p>
        </div>

    </div>


    
<div class="category-grid" id="events">

    <div class="category-card">
        <img src="{{ asset('images/cCCK_qBQzkQVEmMGInwbBUGb6regafRB6Ern-12ZA8zo3DDZRank0FkRMvHaVUgYtEpPAUNba_cNPiSiO98PJRpAxIHbO8CsGRL4a2nv9eARo4QW3U84OF89wrJhg6zb3KVORpnp28hO7jORFPSPKS2lUyWLNfQwqGKcRd3bCbnm2x7vymyeVj3c7fUU_jUY.jfif') }}" alt="Wedding Decoration">
        <div class="category-info">
            <h3>Wedding</h3>
            <p>Make your wedding day unforgettable.</p>
        </div>
    </div>

    <div class="category-card">
        <img src="{{ asset('images/Radiant Mehndi Celebration Glow.png') }}" alt="Mehndi Celebration">
        <div class="category-info">
            <h3>Mehndi</h3>
            <p>Celebrate with beautiful Mehndi decorations.</p>
        </div>
    </div>

    <div class="category-card">
        <img src="{{ asset('images/FYOXdRaccCN8Mjr2C4tnILt1oECRyzFMBH7zKnYYqGNw6iOuUCGSDE8LD4BPst0js45AC5urOG_Nl9aYbA9gq7SAcj5iIInq3EdwUxfh9R9jy1gSeRAU753IHaRUH1B7Q23R18yZxXJBMYIKUofNhG-ceyNeQec-f5iRKiwbmoldNt_j63VP1-LT5UKWv7k.jfif') }}" alt="Walima Decoration">
        <div class="category-info">
            <h3>Walima</h3>
            <p>Elegant arrangements for your special day.</p>
        </div>
    </div>

    <div class="category-card">
        <img src="{{ asset('images/ODhuGvgqqURpKqWYzPQCNk4KGVdiRj8bv7zcNdYctqFamCLlc8TnDnOvH04pZ9hbyJ_6k9jaupK0kM4trgut6VtMEko-WeuOZ26cWgd-XxLIQHg-xRuWujkOAKDa_1Ycy8rouK63DBKYpSn5BoJcW6U3RJKrEgi8t99fP8HOmBpL-z16NO2c2DI8g17Ds5l.jfif') }}" alt="Birthday Celebration">
        <div class="category-info">
            <h3>Birthday</h3>
            <p>Make every birthday celebration special.</p>
        </div>
    </div>

    <div class="category-card">
        <img src="{{ asset('images\CTuVKEAPqV0EY_6FumVGmy-g0VeLe333xHEXnSFFrBPYwteO8A4GjVXzsEyz4ygG6XTZB0lGFndcbpn_HpPDf-LHD4oKi3epr1Xg-3LpdTFMREGpwbEvvs8KKyriiyGp_ltjLWPakJvs_GD6JcnOgv2JHmmgN0fut1xqIjX8BHne4A816zfVUaWnYkRuvJD.jfif') }}" alt="Bridal Shower">
        <div class="category-info">
            <h3>Bridal Shower</h3>
            <p>Beautiful arrangements for memorable moments.</p>
        </div>
    </div>

</div>

<!-- Latest Vendor Services -->
<section class="section latest-services" id="latest-services">

    <div class="section-inner">

        <div class="section-heading">
            <span>EXPLORE OUR SERVICES</span>
            <h2>Latest Services</h2>
            <p>
                Discover services offered by our professional event vendors.
                Find the right service for your special occasion.
            </p>
        </div>

        @if(isset($services) && $services->count() > 0)

            <div class="service-grid">

                @foreach($services as $service)

                    <div class="service-card">

                        @if($service->service_image)
                            <img
                                src="{{ asset('storage/' . $service->service_image) }}"
                                alt="{{ $service->service_name }}"
                            >
                        @else
                            <div class="service-no-image">
                                EventEase Service
                            </div>
                        @endif

                        <div class="service-details">

                            <span class="service-category">
                                {{ $service->category }}
                            </span>

                            <h3>{{ $service->service_name }}</h3>

                            <p>
                                {{ Str::limit($service->description ?? 'Professional event service for your special occasion.', 100) }}
                            </p>

                            <div class="service-price">
                                Rs. {{ number_format($service->price, 2) }}
                            </div>

                            <div class="service-vendor">
                                Vendor: {{ $service->vendor->name ?? 'Event Vendor' }}
                            </div>

                            <a href="{{ route('login') }}"
                               class="service-book-btn">
                                Login to Book →
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="no-services">
                <h3>No Services Available Yet</h3>
                <p>New vendor services will appear here when they become active.</p>
            </div>

        @endif

    </div>

</section>



    <!-- About Section -->
    <section class="section" id="about">

        <div class="section-inner about-grid">

            <div class="about-image"></div>

            <div class="about-content">

                <span>ABOUT EVENTEASE</span>

                <h2>Making Event Planning Simple & Special</h2>

                <p>
                    EventEase is an event management platform designed
                    to make planning your special occasions easier.
                    Customers can explore event services, compare vendor
                    packages and book suitable services in one place.
                </p>

                <ul class="about-points">
                    <li>Explore different event services.</li>
                    <li>Compare vendor packages and prices.</li>
                    <li>Book services according to your needs.</li>
                    <li>Connect with professional event vendors.</li>
                </ul>

                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="primary-btn">
                        Join EventEase →
                    </a>
                @endif

            </div>

        </div>

    </section>


    <!-- Features -->
    <section class="section features" id="features">

        <div class="section-inner">

            <div class="section-heading">
                <span>WHY CHOOSE US</span>
                <h2>Everything You Need in One Place</h2>
                <p>
                    Plan your events with convenient tools and
                    professional event service providers.
                </p>
            </div>

            <div class="feature-grid">

                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <h3>Explore Services</h3>
                    <p>
                        Browse different event services and find
                        suitable vendors for your celebration.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Compare Packages</h3>
                    <p>
                        Compare available packages and prices
                        before choosing a service.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <h3>Easy Booking</h3>
                    <p>
                        Submit your booking requests and manage
                        your event reservations conveniently.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🤝</div>
                    <h3>Trusted Vendors</h3>
                    <p>
                        Discover event vendors and explore
                        their services and business profiles.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <h3>Customer Reviews</h3>
                    <p>
                        Read customer feedback and reviews
                        to make better decisions.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3>Easy to Use</h3>
                    <p>
                        Access EventEase through a simple
                        and responsive website.
                    </p>
                </div>

            </div>

        </div>

    </section>


    <!-- How It Works -->
    <section class="section" id="how-it-works">

        <div class="section-inner">

            <div class="section-heading">
                <span>SIMPLE PROCESS</span>
                <h2>How EventEase Works</h2>
                <p>
                    Start planning your special event in just
                    a few simple steps.
                </p>
            </div>

            <div class="steps-grid">

                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>Create Your Account</h3>
                    <p>
                        Register as a customer and access
                        the EventEase platform.
                    </p>
                </div>

                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>Explore & Choose</h3>
                    <p>
                        Browse event services, compare packages
                        and select your preferred vendor.
                    </p>
                </div>

                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>Book Your Service</h3>
                    <p>
                        Submit your booking request and
                        manage your event booking.
                    </p>
                </div>

            </div>

        </div>

    </section>


    <!-- Call To Action -->
    <section class="cta">

        <h2>Let's Make Your Event Special!</h2>

        <p>
            Start planning your celebration with EventEase today.
            Find services, compare packages and create beautiful memories.
        </p>

        @if(Route::has('register'))
            <a href="{{ route('register') }}" class="primary-btn">
                Get Started Today →
            </a>
        @endif

    </section>


    <!-- Footer -->
    <footer class="footer">

        <div class="footer-inner">

            <div>
                <h3>EventEase</h3>
                <p>
                    Your trusted platform for planning beautiful
                    events. Discover services, compare packages
                    and make every celebration memorable.
                </p>
            </div>

            <div>
                <h3>Quick Links</h3>

                <div class="footer-links">
                    <a href="#home">Home</a>
                    <a href="#events">Events</a>
                    <a href="#about">About Us</a>
                    <a href="#features">Features</a>
                </div>
            </div>

            <div>
                <h3>Account</h3>

                <div class="footer-links">
                    @if(Route::has('login'))
                        <a href="{{ route('login') }}">Login</a>
                    @endif

                    @if(Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                    @endif
                </div>
            </div>

        </div>

        <div class="copyright">
            © {{ date('Y') }} EventEase. All Rights Reserved.
        </div>

    </footer>

</body>
</html>
