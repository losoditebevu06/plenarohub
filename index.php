<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlenarioHub - Interior Design Solutions | Transform Your Space</title>
    <meta name="description" content="PlenarioHub offers comprehensive interior design services for residential and commercial spaces. Our expert team creates functional, beautiful environments tailored to your lifestyle. Click here to continue exploring our innovative design solutions and discover how we can transform your space into something extraordinary.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        .nav-container-x7k9 {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-wrapper-m4p2 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-section-q8w1 {
            font-size: 1.8rem;
            font-weight: bold;
            color: #ecf0f1;
            text-decoration: none;
        }

        .nav-menu-r5t3 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-item-b9n6 a {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .nav-item-b9n6 a:hover {
            color: #3498db;
        }

        .hero-section-d2l7 {
            background: linear-gradient(rgba(52, 73, 94, 0.8), rgba(44, 62, 80, 0.8)), url('https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .hero-content-f3k8 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-j6m4 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-subtitle-v8p1 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-z9x5 {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
        }

        .cta-button-z9x5:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }

        .services-section-a4h7 {
            padding: 5rem 2rem;
            background: #ffffff;
        }

        .container-w2q9 {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title-u5r8 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
            position: relative;
        }

        .section-title-u5r8::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #e74c3c;
        }

        .services-grid-n7k3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .service-card-p1m6 {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s ease;
            border: 1px solid #e9ecef;
        }

        .service-card-p1m6:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .service-icon-t8y4 {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #e74c3c;
        }

        .about-section-l9x2 {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, #ecf0f1, #bdc3c7);
        }

        .about-content-s6d1 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-text-h4n8 {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #2c3e50;
        }

        .about-image-k2v7 {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .about-image-k2v7 img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .history-section-c3f9 {
            padding: 5rem 2rem;
            background: #ffffff;
        }

        .timeline-wrapper-e7j2 {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline-item-r4k6 {
            display: flex;
            margin-bottom: 3rem;
            position: relative;
        }

        .timeline-year-m8p3 {
            background: #e74c3c;
            color: white;
            padding: 1rem;
            border-radius: 50%;
            font-weight: bold;
            min-width: 80px;
            text-align: center;
            margin-right: 2rem;
        }

        .timeline-content-v5n1 {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            flex: 1;
            border-left: 4px solid #e74c3c;
        }

        .portfolio-section-q1w8 {
            padding: 5rem 2rem;
            background: linear-gradient(45deg, #34495e, #2c3e50);
            color: white;
        }

        .portfolio-grid-x9z4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .portfolio-item-b7h5 {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .portfolio-item-b7h5:hover {
            transform: scale(1.05);
        }

        .portfolio-item-b7h5 img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .portfolio-overlay-d4k2 {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 2rem 1rem 1rem;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .portfolio-item-b7h5:hover .portfolio-overlay-d4k2 {
            transform: translateY(0);
        }

        .testimonials-section-f6m9 {
            padding: 5rem 2rem;
            background: #ffffff;
        }

        .testimonials-grid-j3n7 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .testimonial-card-y8r4 {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            position: relative;
            border-left: 5px solid #e74c3c;
        }

        .testimonial-text-l5p8 {
            font-style: italic;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .testimonial-author-w2k1 {
            font-weight: bold;
            color: #e74c3c;
        }

        .process-section-g9v3 {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }

        .process-steps-h1x6 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .process-step-n4j8 {
            text-align: center;
            padding: 2rem;
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .step-number-t7m2 {
            background: white;
            color: #e67e22;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .team-section-k8p5 {
            padding: 5rem 2rem;
            background: #ffffff;
        }

        .team-grid-r6n3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .team-member-s9l4 {
            text-align: center;
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            transition: transform 0.3s ease;
        }

        .team-member-s9l4:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .member-photo-a3d7 {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            overflow: hidden;
        }

        .member-photo-a3d7 img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .contact-section-u2w9 {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
        }

        .contact-content-v7k8 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-top: 3rem;
        }

        .contact-info-p4m1 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .contact-item-x6n5 {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }

        .contact-icon-z3h9 {
            margin-right: 1rem;
            font-size: 1.3rem;
            color: #e74c3c;
        }

        .footer-section-i8y2 {
            background: #1a252f;
            color: #ecf0f1;
            padding: 3rem 2rem 1rem;
            text-align: center;
        }

        .footer-content-o5r7 {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section-title-q9k4 {
            color: #e74c3c;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .footer-links-m7p6 {
            list-style: none;
        }

        .footer-links-m7p6 li {
            margin-bottom: 0.5rem;
        }

        .footer-links-m7p6 a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links-m7p6 a:hover {
            color: #e74c3c;
        }

        .phone-link-d1s8 {
            color: #e74c3c;
            text-decoration: none;
            font-weight: bold;
        }

        .phone-link-d1s8:hover {
            color: #c0392b;
        }

        .modal-overlay-n2k7 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-f4j9 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-close-h8v3 {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: #e74c3c;
        }

        .continue-button-w5n2 {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            margin: 1rem 0;
            transition: transform 0.3s ease;
        }

        .continue-button-w5n2:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
        }

        .highlight-box-t9m4 {
            background: linear-gradient(45deg, #9b59b6, #8e44ad);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin: 2rem 0;
            text-align: center;
        }

        .stats-section-l3k8 {
            padding: 3rem 2rem;
            background: #34495e;
            color: white;
        }

        .stats-grid-p7n1 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .stat-item-r4w6 {
            padding: 1rem;
        }

        .stat-number-x8j5 {
            font-size: 3rem;
            font-weight: bold;
            color: #e74c3c;
            display: block;
        }

        @media (max-width: 768px) {
            .nav-menu-r5t3 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-j6m4 {
                font-size: 2.5rem;
            }
            
            .about-content-s6d1,
            .contact-content-v7k8 {
                grid-template-columns: 1fr;
            }
            
            .nav-wrapper-m4p2 {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="nav-container-x7k9">
        <div class="nav-wrapper-m4p2">
            <a href="#home" class="logo-section-q8w1">PlenarioHub</a>
            <ul class="nav-menu-r5t3">
                <li class="nav-item-b9n6"><a href="#services">Services</a></li>
                <li class="nav-item-b9n6"><a href="#about">About</a></li>
                <li class="nav-item-b9n6"><a href="#history">History</a></li>
                <li class="nav-item-b9n6"><a href="#portfolio">Portfolio</a></li>
                <li class="nav-item-b9n6"><a href="#testimonials">Reviews</a></li>
                <li class="nav-item-b9n6"><a href="#process">Process</a></li>
                <li class="nav-item-b9n6"><a href="#team">Team</a></li>
                <li class="nav-item-b9n6"><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section id="home" class="hero-section-d2l7">
        <div class="hero-content-f3k8">
            <h1 class="hero-title-j6m4">Transform Your Space</h1>
            <p class="hero-subtitle-v8p1">Creating beautiful, functional interiors that reflect your unique style and enhance your daily life</p>
            <a href="#services" class="cta-button-z9x5">Explore Our Services</a>
        </div>
    </section>

    <section id="services" class="services-section-a4h7">
        <div class="container-w2q9">
            <h2 class="section-title-u5r8">Our Services</h2>
            <div class="services-grid-n7k3">
                <div class="service-card-p1m6">
                    <div class="service-icon-t8y4">🏠</div>
                    <h3>Residential Design</h3>
                    <p>Complete home makeovers that blend comfort with style. We create spaces that truly feel like home, incorporating your personal taste and lifestyle needs into every design decision.</p>
                    <button class="continue-button-w5n2" onclick="showAlert('Residential Design')">Click here to continue</button>
                </div>
                <div class="service-card-p1m6">
                    <div class="service-icon-t8y4">🏢</div>
                    <h3>Commercial Spaces</h3>
                    <p>Professional environments that inspire productivity and reflect your brand identity. From offices to retail spaces, we design with both aesthetics and functionality in mind.</p>
                </div>
                <div class="service-card-p1m6">
                    <div class="service-icon-t8y4">🎨</div>
                    <h3>Color Consultation</h3>
                    <p>Expert guidance on color schemes that enhance mood and atmosphere. Our color specialists help you choose palettes that complement your space and personal preferences.</p>
                </div>
                <div class="service-card-p1m6">
                    <div class="service-icon-t8y4">🪑</div>
                    <h3>Furniture Selection</h3>
                    <p>Curated furniture pieces that combine style, comfort, and durability. We source from trusted manufacturers to ensure quality and longevity in every piece.</p>
                </div>
                <div class="service-card-p1m6">
                    <div class="service-icon-t8y4">💡</div>
                    <h3>Lighting Design</h3>
                    <p>Strategic lighting solutions that transform ambiance and functionality. From natural light optimization to custom fixture selection, we illuminate your space perfectly.</p>
                </div>
                <div class="service-card-p1m6">
                    <div class="service-icon-t8y4">📐</div>
                    <h3>Space Planning</h3>
                    <p>Optimal layout solutions that maximize your space potential. We analyze traffic flow, functionality, and aesthetics to create the most efficient use of every square foot.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about-section-l9x2">
        <div class="container-w2q9">
            <h2 class="section-title-u5r8">About PlenarioHub</h2>
            <div class="about-content-s6d1">
                <div class="about-text-h4n8">
                    <p>At PlenarioHub, we believe that great design has the power to transform not just spaces, but lives. Founded with a passion for creating environments that inspire and delight, our team brings together years of experience in residential and commercial interior design.</p>
                    
                    <p>Our approach is collaborative and client-focused. We listen carefully to your needs, understand your lifestyle, and translate your vision into reality. Whether you're looking to refresh a single room or completely reimagine your entire space, we're here to guide you through every step of the process.</p>
                    
                    <div class="highlight-box-t9m4">
                        <h3>Why Choose Us?</h3>
                        <p>We combine creativity with practicality, ensuring that every design decision serves both aesthetic and functional purposes. Our commitment to quality and attention to detail sets us apart in the industry.</p>
                        <button class="continue-button-w5n2" onclick="showAlert('About Us')">Click here to continue</button>
                    </div>
                </div>
                <div class="about-image-k2v7">
                    <img src="https://images.pexels.com/photos/1571468/pexels-photo-1571468.jpeg" alt="Interior design workspace">
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history-section-c3f9">
        <div class="container-w2q9">
            <h2 class="section-title-u5r8">Our Journey</h2>
            <div class="timeline-wrapper-e7j2">
                <div class="timeline-item-r4k6">
                    <div class="timeline-year-m8p3">2018</div>
                    <div class="timeline-content-v5n1">
                        <h3>The Beginning</h3>
                        <p>PlenarioHub was founded by a team of passionate designers who shared a vision of making exceptional interior design accessible to everyone. Starting with a small studio and big dreams, we began our journey in the heart of the city.</p>
                    </div>
                </div>
                <div class="timeline-item-r4k6">
                    <div class="timeline-year-m8p3">2019</div>
                    <div class="timeline-content-v5n1">
                        <h3>First Major Project</h3>
                        <p>We completed our first large-scale commercial project, transforming a 10,000 square foot office space. This project established our reputation for innovative design solutions and attention to detail, leading to numerous referrals.</p>
                    </div>
                </div>
                <div class="timeline-item-r4k6">
                    <div class="timeline-year-m8p3">2020</div>
                    <div class="timeline-content-v5n1">
                        <h3>Expansion & Growth</h3>
                        <p>Despite global challenges, we expanded our team and services, adding specialized consultants for lighting design and sustainable materials. We also launched our virtual consultation services to better serve clients.</p>
                    </div>
                </div>
                <div class="timeline-item-r4k6">
                    <div class="timeline-year-m8p3">2021</div>
                    <div class="timeline-content-v5n1">
                        <h3>Award Recognition</h3>
                        <p>Our innovative approach to sustainable design earned us recognition from the Regional Design Council. We completed over 150 projects, ranging from cozy apartments to expansive corporate headquarters.</p>
                    </div>
                </div>
                <div class="timeline-item-r4k6">
                    <div class="timeline-year-m8p3">2024</div>
                    <div class="timeline-content-v5n1">
                        <h3>Today & Beyond</h3>
                        <p>Now serving clients across multiple cities, PlenarioHub continues to push the boundaries of interior design. We've completed over 500 projects and maintain our commitment to excellence and innovation in every space we touch.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section-l3k8">
        <div class="container-w2q9">
            <div class="stats-grid-p7n1">
                <div class="stat-item-r4w6">
                    <span class="stat-number-x8j5">500+</span>
                    <p>Projects Completed</p>
                </div>
                <div class="stat-item-r4w6">
                    <span class="stat-number-x8j5">6</span>
                    <p>Years Experience</p>
                </div>
                <div class="stat-item-r4w6">
                    <span class="stat-number-x8j5">98%</span>
                    <p>Client Satisfaction</p>
                </div>
                <div class="stat-item-r4w6">
                    <span class="stat-number-x8j5">15</span>
                    <p>Team Members</p>
                </div>
            </div>
        </div>
    </section>

    <section id="portfolio" class="portfolio-section-q1w8">
        <div class="container-w2q9">
            <h2 class="section-title-u5r8">Our Portfolio</h2>
            <div class="portfolio-grid-x9z4">
                <div class="portfolio-item-b7h5">
                    <img src="https://images.pexels.com/photos/1571453/pexels-photo-1571453.jpeg" alt="Modern living room design">
                    <div class="portfolio-overlay-d4k2">
                        <h3>Contemporary Living</h3>
                        <p>A modern family home featuring clean lines and natural materials</p>
                    </div>
                </div>
                <div class="portfolio-item-b7h5">
                    <img src="https://images.pexels.com/photos/1571467/pexels-photo-1571467.jpeg" alt="Office space design">
                    <div class="portfolio-overlay-d4k2">
                        <h3>Corporate Office</h3>
                        <p>Professional workspace designed for productivity and collaboration</p>
                    </div>
                </div>
                <div class="portfolio-item-b7h5">
                    <img src="https://images.pexels.com/photos/1571452/pexels-photo-1571452.jpeg" alt="Kitchen design">
                    <div class="portfolio-overlay-d4k2">
                        <h3>Gourmet Kitchen</h3>
                        <p>Functional and beautiful kitchen space for culinary enthusiasts</p>
                    </div>
                </div>
                <div class="portfolio-item-b7h5">
                    <img src="https://images.pexels.com/photos/1571463/pexels-photo-1571463.jpeg" alt="Bedroom design">
                    <div class="portfolio-overlay-d4k2">
                        <h3>Master Suite</h3>
                        <p>Serene bedroom retreat with custom built-ins and lighting</p>
                    </div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <button class="continue-button-w5n2" onclick="showAlert('Portfolio')">Click here to continue exploring</button>
            </div>
        </div>
    </section>

    <section id="testimonials" class="testimonials-section-f6m9">
        <div class="container-w2q9">
            <h2 class="section-title-u5r8">Client Reviews</h2>
            <div class="testimonials-grid-j3n7">
                <div class="testimonial-card-y8r4">
                    <p class="testimonial-text-l5p8">"PlenarioHub transformed our outdated office into a modern, inspiring workspace. The team was professional, creative, and delivered exactly what we envisioned. Our employees love coming to work now!"</p>
                    <div class="testimonial-author-w2k1">- Sarah Mitchell, CEO TechFlow Solutions</div>
                </div>
                <div class="testimonial-card-y8r4">
                    <p class="testimonial-text-l5p8">"Working with PlenarioHub was an absolute pleasure. They listened to our needs, respected our budget, and created a beautiful home that perfectly reflects our family's personality. Highly recommended!"</p>
                    <div class="testimonial-author-w2k1">- Michael and Jennifer Rodriguez</div>
                </div>
                                <div class="testimonial-card-y8r4">
                    <p class="testimonial-text-l5p8">"The attention to detail and creative solutions provided by PlenarioHub exceeded our expectations. They turned our small apartment into a spacious, functional living area that we absolutely love."</p>
                    <div class="testimonial-author-w2k1">- Amanda Chen, Marketing Director</div>
                </div>
                <div class="testimonial-card-y8r4">
                    <p class="testimonial-text-l5p8">"From concept to completion, PlenarioHub delivered exceptional service. Their design expertise and project management skills made the entire renovation process smooth and stress-free."</p>
                    <div class="testimonial-author-w2k1">- Robert Thompson, Restaurant Owner</div>
                </div>
                <div class="testimonial-card-y8r4">
                    <p class="testimonial-text-l5p8">"I was amazed by how PlenarioHub transformed our retail space. Customer traffic increased significantly after the redesign, and we've received countless compliments on the new look."</p>
                    <div class="testimonial-author-w2k1">- Lisa Park, Boutique Owner</div>
                </div>
                <div class="testimonial-card-y8r4">
                    <p class="testimonial-text-l5p8">"The team at PlenarioHub has an incredible eye for design and functionality. They created a home office that's both beautiful and highly productive. I couldn't be happier with the results."</p>
                    <div class="testimonial-author-w2k1">- David Williams, Freelance Architect</div>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="process-section-g9v3">
        <div class="container-w2q9">
            <h2 class="section-title-u5r8">Our Design Process</h2>
            <div class="process-steps-h1x6">
                <div class="process-step-n4j8">
                    <div class="step-number-t7m2">1</div>
                    <h3>Initial Consultation</h3>
                    <p>We begin with a comprehensive discussion about your vision, needs, budget, and timeline. This helps us understand your unique requirements and preferences.</p>
                </div>
                <div class="process-step-n4j8">
                    <div class="step-number-t7m2">2</div>
                    <h3>Space Assessment</h3>
                    <p>Our team conducts a thorough evaluation of your space, taking measurements, analyzing lighting, and identifying opportunities for improvement.</p>
                </div>
                <div class="process-step-n4j8">
                    <div class="step-number-t7m2">3</div>
                    <h3>Design Development</h3>
                    <p>We create detailed design concepts, including floor plans, color schemes, and material selections, presenting multiple options for your consideration.</p>
                </div>
                <div class="process-step-n4j8">
                    <div class="step-number-t7m2">4</div>
                    <h3>Implementation</h3>
                    <p>Once approved, we coordinate all aspects of the project, from sourcing materials to managing contractors, ensuring seamless execution of your design.</p>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <button class="continue-button-w5n2" onclick="showAlert('Process')">Click here to continue learning</button>
            </div>
        </div>
    </section>

    <section id="team" class="team-section-k8p5">
        <div class="container-w2q9">
            <h2 class="section-title-u5r8">Meet Our Team</h2>
            <div class="team-grid-r6n3">
                <div class="team-member-s9l4">
                    <div class="member-photo-a3d7">
                        <img src="https://images.pexels.com/photos/1181686/pexels-photo-1181686.jpeg" alt="Team member">
                    </div>
                    <h3>Elena Rodriguez</h3>
                    <p><strong>Lead Designer</strong></p>
                    <p>With over 12 years of experience in residential design, Elena brings creativity and technical expertise to every project. She specializes in sustainable design solutions.</p>
                </div>
                <div class="team-member-s9l4">
                    <div class="member-photo-a3d7">
                        <img src="https://images.pexels.com/photos/1181690/pexels-photo-1181690.jpeg" alt="Team member">
                    </div>
                    <h3>Marcus Johnson</h3>
                    <p><strong>Commercial Design Specialist</strong></p>
                    <p>Marcus focuses on creating productive and inspiring commercial environments. His background in architecture brings structural insight to interior solutions.</p>
                </div>
                <div class="team-member-s9l4">
                    <div class="member-photo-a3d7">
                        <img src="https://images.pexels.com/photos/1181695/pexels-photo-1181695.jpeg" alt="Team member">
                    </div>
                    <h3>Sophie Chen</h3>
                    <p><strong>Color & Lighting Consultant</strong></p>
                    <p>Sophie's expertise in color psychology and lighting design helps create atmospheres that enhance mood and functionality in every space.</p>
                </div>
                <div class="team-member-s9l4">
                    <div class="member-photo-a3d7">
                        <img src="https://images.pexels.com/photos/1181697/pexels-photo-1181697.jpeg" alt="Team member">
                    </div>
                    <h3>James Wilson</h3>
                    <p><strong>Project Manager</strong></p>
                    <p>James ensures every project runs smoothly from start to finish, coordinating timelines, budgets, and quality control with meticulous attention to detail.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="services-section-a4h7" style="background: #ecf0f1;">
        <div class="container-w2q9">
            <h2 class="section-title-u5r8">Specialized Solutions</h2>
            <div class="services-grid-n7k3">
                <div class="service-card-p1m6">
                    <div class="service-icon-t8y4">🌱</div>
                    <h3>Sustainable Design</h3>
                    <p>Eco-friendly materials and energy-efficient solutions that reduce environmental impact while creating healthy living spaces. We prioritize sustainability without compromising on style or functionality.</p>
                </div>
                <div class="service-card-p1m6">
                    <div class="service-icon-t8y4">♿</div>
                    <h3>Accessible Design</h3>
                    <p>Universal design principles that ensure spaces are comfortable and functional for people of all abilities. We create inclusive environments that enhance quality of life for everyone.</p>
                </div>
                <div class="service-card-p1m6">
                    <div class="service-icon-t8y4">🏠</div>
                    <h3>Smart Home Integration</h3>
                    <p>Seamless integration of technology into your living space, from automated lighting and climate control to entertainment systems that enhance daily convenience.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section-u2w9">
        <div class="container-w2q9">
            <h2 class="section-title-u5r8">Get In Touch</h2>
            <div class="contact-content-v7k8">
                <div class="contact-info-p4m1">
                    <h3>Contact Information</h3>
                    <div class="contact-item-x6n5">
                        <span class="contact-icon-z3h9">📍</span>
                        <span>2847 Riverside Drive, Suite 301<br>Chicago, IL 60614</span>
                    </div>
                    <div class="contact-item-x6n5">
                        <span class="contact-icon-z3h9">📞</span>
                        <a href="tel:+13125559847" class="phone-link-d1s8">(312) 555-9847</a>
                    </div>
                    <div class="contact-item-x6n5">
                        <span class="contact-icon-z3h9">✉️</span>
                        <span>hello@plenariohub.com</span>
                    </div>
                    <div class="contact-item-x6n5">
                        <span class="contact-icon-z3h9">🕒</span>
                        <span>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM</span>
                    </div>
                </div>
                <div class="contact-info-p4m1">
                    <h3>Ready to Start Your Project?</h3>
                    <p>Transform your space with PlenarioHub's expert design services. Whether you're planning a complete renovation or looking for design consultation, we're here to help bring your vision to life.</p>
                    <p>Contact us today to schedule your initial consultation and take the first step toward creating the space of your dreams.</p>
                    <div style="margin-top: 2rem;">
                        <button class="cta-button-z9x5" onclick="showAlert('Contact')">Schedule Consultation</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-section-i8y2">
        <div class="footer-content-o5r7">
            <div>
                <h4 class="footer-section-title-q9k4">PlenarioHub</h4>
                <p>Creating beautiful, functional spaces that inspire and delight. Your trusted partner in interior design excellence.</p>
            </div>
            <div>
                <h4 class="footer-section-title-q9k4">Quick Links</h4>
                <ul class="footer-links-m7p6">
                    <li><a href="#services">Our Services</a></li>
                    <li><a href="#portfolio">Portfolio</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-section-title-q9k4">Services</h4>
                <ul class="footer-links-m7p6">
                    <li><a href="#services">Residential Design</a></li>
                    <li><a href="#services">Commercial Spaces</a></li>
                    <li><a href="#services">Color Consultation</a></li>
                    <li><a href="#services">Space Planning</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-section-title-q9k4">Contact Info</h4>
                <p>2847 Riverside Drive, Suite 301<br>Chicago, IL 60614</p>
                <p>Phone: <a href="tel:+13125559847" class="phone-link-d1s8">(312) 555-9847</a></p>
                <p>Email: hello@plenariohub.com</p>
            </div>
        </div>
        <div style="border-top: 1px solid #34495e; padding-top: 2rem; margin-top: 2rem;">
            <p>© 2024 PlenarioHub. All rights reserved. | 
            <a href="#" onclick="showModal('privacy')" style="color: #e74c3c; text-decoration: none;">Privacy Policy</a> | 
            <a href="#" onclick="showModal('terms')" style="color: #e74c3c; text-decoration: none;">Terms of Service</a></p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-n2k7">
        <div class="modal-content-f4j9">
            <button class="modal-close-h8v3" onclick="closeModal('privacy')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>We collect information you provide directly to us, such as when you contact us for design services, request consultations, or subscribe to our newsletter. This may include your name, email address, phone number, and project details.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to provide, maintain, and improve our services, communicate with you about your projects, send you updates about our services, and respond to your inquiries and requests.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy or as required by law.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
            
            <h3>Contact Us</h3>
            <p>If you have any questions about this Privacy Policy, please contact us at hello@plenariohub.com or (312) 555-9847.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-n2k7">
        <div class="modal-content-f4j9">
            <button class="modal-close-h8v3" onclick="closeModal('terms')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using PlenarioHub's services, you accept and agree to be bound by the terms and provision of this agreement.</p>
            
            <h3>Services Description</h3>
            <p>PlenarioHub provides interior design services including but not limited to design consultation, space planning, color consultation, furniture selection, and project management.</p>
            
            <h3>Client Responsibilities</h3>
            <p>Clients are responsible for providing accurate information about their project requirements, timely feedback on design proposals, and payment according to agreed terms.</p>
            
            <h3>Payment Terms</h3>
            <p>Payment terms will be specified in individual project agreements. Generally, we require a deposit to begin work, with remaining payments due according to project milestones.</p>
            
            <h3>Intellectual Property</h3>
            <p>All design concepts, plans, and materials created by PlenarioHub remain our intellectual property until full payment is received.</p>
            
            <h3>Limitation of Liability</h3>
            <p>PlenarioHub's liability is limited to the amount paid for our services. We are not responsible for delays or issues caused by third-party contractors or suppliers.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these terms, contact us at hello@plenariohub.com or (312) 555-9847.</p>
        </div>
    </div>

    <script>
        function showModal(type) {
            document.getElementById(type + '-modal').style.display = 'block';
        }

        function closeModal(type) {
            document.getElementById(type + '-modal').style.display = 'none';
        }

        function showAlert(section) {
            alert('Thank you for your interest in our ' + section + ' services! Contact us at (312) 555-9847 to learn more about how we can help transform your space.');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal-overlay-n2k7')) {
                event.target.style.display = 'none';
            }
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.nav-container-x7k9');
            if (window.scrollY > 100) {
                nav.style.background = 'linear-gradient(135deg, rgba(44, 62, 80, 0.95), rgba(52, 73, 94, 0.95))';
                nav.style.backdropFilter = 'blur(10px)';
            } else {
                nav.style.background = 'linear-gradient(135deg, #2c3e50, #34495e)';
                nav.style.backdropFilter = 'none';
            }
        });

        // Animate elements on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.service-card-p1m6, .testimonial-card-y8r4, .team-member-s9l4');
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                } else {
                    element.style.opacity = '0';
                    element.style.transform = 'translateY(30px)';
                }
            });
        }

        // Initialize animation styles
        document.querySelectorAll('.service-card-p1m6, .testimonial-card-y8r4, .team-member-s9l4').forEach(element => {
            element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
        });

        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);

        // Counter animation for stats
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number-x8j5');
            counters.forEach(counter => {
                const target = parseInt(counter.textContent.replace(/\D/g, ''));
                const suffix = counter.textContent.replace(/\d/g, '');
                let current = 0;
                const increment = target / 100;
                
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.textContent = target + suffix;
                        clearInterval(timer);
                    } else {
                        counter.textContent = Math.floor(current) + suffix;
                    }
                }, 20);
            });
        }

        // Trigger counter animation when stats section is visible
        const statsSection = document.querySelector('.stats-section-l3k8');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        });

        if (statsSection) {
            observer.observe(statsSection);
        }
    </script>
</body>
</html>

