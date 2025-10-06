<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kyle Chaena Diego | Web Developer & Designer</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1e40af;
            --secondary-blue: #3b82f6;
            --light-blue: #dbeafe;
            --dark-blue: #1e3a8a;
            --accent-blue: #60a5fa;
            --gradient-blue: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary-blue);
            border-radius: 10px;
        }
        
        /* Navigation */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 15px 0;
            transition: all 0.4s ease;
        }
        
        .navbar.scrolled {
            padding: 10px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 800;
            color: var(--primary-blue);
            font-size: 1.8rem;
            letter-spacing: -0.5px;
        }
        
        .nav-link {
            color: #333;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s;
            position: relative;
        }
        
        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary-blue);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-blue);
        }
        
        .nav-link:hover:after {
            width: 100%;
        }
        
        /* Hero Section */
        .hero {
            background: var(--gradient-blue);
            color: white;
            padding: 160px 0 100px;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .hero:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero h1 {
            font-weight: 800;
            margin-bottom: 20px;
            font-size: 3.5rem;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 35px;
            opacity: 0.9;
            max-width: 600px;
        }
        
        .hero-image-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .hero-image {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            max-width: 85%;
            height: auto;
            transform: perspective(1000px) rotateY(-5deg) rotateX(5deg);
            transition: transform 0.5s ease;
            border: 8px solid rgba(255, 255, 255, 0.1);
        }
        
        .hero-image:hover {
            transform: perspective(1000px) rotateY(0) rotateX(0);
        }
        
        .btn-primary {
            background-color: white;
            color: var(--primary-blue);
            border: none;
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary:hover {
            background-color: var(--light-blue);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .btn-outline-light {
            border: 2px solid white;
            color: white;
            padding: 12px 32px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-outline-light:hover {
            background-color: white;
            color: var(--primary-blue);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        /* Section Titles */
        .section-title {
            font-weight: 800;
            margin-bottom: 60px;
            color: var(--dark-blue);
            position: relative;
            display: inline-block;
            font-size: 2.5rem;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            width: 70px;
            height: 5px;
            background: var(--gradient-blue);
            bottom: -15px;
            left: 0;
            border-radius: 10px;
        }
        
        .section-title.center:after {
            left: 50%;
            transform: translateX(-50%);
        }
        
       /* About Section */
.about {
    padding: 120px 0;
    background-color: #f8fafc;
    text-align: center;
}

.about-content {
    margin-top: 30px;
}

.about .container {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.about .row {
    justify-content: center;
    text-align: left;
}

.about .col-lg-6 {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.about p {
    text-align: center;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.skill-badges-container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
    max-width: 800px;
}

.skill-badge {
    display: inline-block;
    background: var(--gradient-blue);
    color: white;
    padding: 8px 20px;
    border-radius: 50px;
    font-weight: 500;
    box-shadow: 0 4px 10px rgba(30, 64, 175, 0.2);
    transition: all 0.3s;
    text-align: center;
}

.skill-badge:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(30, 64, 175, 0.3);
}

/* For the check items in the second column */
.about .col-lg-6 .row {
    justify-content: center;
}

.about .col-lg-6 .col-md-6 {
    display: flex;
    justify-content: center;
}

.about .col-lg-6 .d-flex {
    max-width: 300px;
    margin: 0 auto;
}
        
        /* Services Section */
        .services {
            padding: 120px 0;
        }
        
        .service-card {
            background-color: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.4s;
            height: 100%;
            border-top: 5px solid var(--accent-blue);
            position: relative;
            overflow: hidden;
        }
        
        .service-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 0;
            background: var(--gradient-blue);
            opacity: 0.05;
            transition: height 0.4s ease;
        }
        
        .service-card:hover:before {
            height: 100%;
        }
        
        .service-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .service-icon {
            font-size: 3rem;
            color: var(--primary-blue);
            margin-bottom: 25px;
            transition: transform 0.3s;
        }
        
        .service-card:hover .service-icon {
            transform: scale(1.1);
        }
        
        /* Works Section */
        .works {
            padding: 120px 0;
            background-color: #f8fafc;
        }
        
        .work-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s;
            margin-bottom: 30px;
            background: white;
        }
        
        .work-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .work-card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .work-card-link:hover {
            text-decoration: none;
            color: inherit;
        }
        
        .work-img {
            height: 220px;
            overflow: hidden;
            position: relative;
        }
        
        .work-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .work-card:hover .work-img img {
            transform: scale(1.1);
        }
        
        .work-content {
            padding: 25px;
        }
        
        .work-link {
            margin-top: 15px;
            color: var(--primary-blue);
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }
        
        .work-card:hover .work-link {
            transform: translateX(5px);
        }
        
        .work-link i {
            margin-left: 8px;
            font-size: 0.9rem;
            transition: transform 0.3s;
        }
        
        .work-card:hover .work-link i {
            transform: translateX(5px);
        }
        
        /* Tech Stack Section */
        .tech-stack {
            padding: 120px 0;
        }
        
        .tech-item {
            background-color: white;
            border-radius: 15px;
            padding: 25px 20px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
            transition: all 0.3s;
            margin-bottom: 25px;
            height: 100%;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .tech-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .tech-icon {
            font-size: 2.5rem;
            color: var(--primary-blue);
            margin-bottom: 15px;
            transition: transform 0.3s;
        }
        
        .tech-item:hover .tech-icon {
            transform: scale(1.1);
        }
        
        /* Contact Section */
        .contact {
            padding: 120px 0;
            background: var(--gradient-blue);
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .contact:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        
        .contact .section-title {
            color: white;
        }
        
        .contact .section-title:after {
            background-color: white;
        }
        
        .contact-info {
            margin-top: 30px;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .contact-icon {
            font-size: 1.8rem;
            margin-right: 20px;
            color: var(--light-blue);
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .contact-form .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 12px 15px;
            color: white;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .contact-form .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .contact-form .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .btn-light {
            background-color: white;
            color: var(--primary-blue);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-light:hover {
            background-color: var(--light-blue);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        
        /* Footer */
        footer {
            background-color: var(--dark-blue);
            color: white;
            padding: 40px 0 20px;
            text-align: center;
        }
        
        .social-icons {
            margin-top: 25px;
        }
        
        .social-icon {
            display: inline-flex;
            width: 50px;
            height: 50px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 50px;
            margin: 0 10px;
            color: white;
            transition: all 0.3s;
            align-items: center;
            justify-content: center;
        }
        
        .social-icon:hover {
            background-color: white;
            color: var(--primary-blue);
            transform: translateY(-8px) scale(1.1);
        }
        
        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        .floating {
            animation: float 5s ease-in-out infinite;
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .hero-image {
                max-width: 70%;
                margin-top: 40px;
            }
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.3rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .hero {
                padding: 140px 0 80px;
                text-align: center;
            }
            
            .hero-image {
                max-width: 80%;
            }
        }
        
        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .btn-primary, .btn-outline-light {
                display: block;
                width: 100%;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">Kyle Chaena Diego</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#works">Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tech">Tech Stack</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content" data-aos="fade-right" data-aos-duration="1000">
                    <h1>Hello, I'm <span class="text-warning">Kyle!</span></h1>
                    <p class="lead">Web Developer | Video Editor | Graphic Designer</p>
                    <p>Creating digital experiences that blend creativity with functionality. With 3 years of experience working with international and local clients.</p>
                    <div class="mt-4">
                        <a href="#contact" class="btn btn-primary me-3">Get In Touch</a>
                        <a href="#works" class="btn btn-outline-light">View My Work</a>
                    </div>
                </div>
                <div class="col-lg-6 hero-image-container" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                    <img src="images/prof1.png" alt="Kyle Diego" class="hero-image floating">
                </div>
            </div>
        </div>
    </section>

  <!-- About Section -->
<section id="about" class="about">
    <div class="container">
        <h2 class="section-title center" data-aos="fade-up">About Me</h2>
        <div class="row">
            <div class="col-lg-10 mx-auto" data-aos="fade-up" data-aos-duration="800">
                <p>I'm a passionate web developer with 3 years of professional experience specializing in front-end development. Throughout my career, I've had the privilege of working with both international and local clients, delivering high-quality digital solutions that exceed expectations.</p>
                <p>My expertise extends beyond coding to include video editing and graphic design, allowing me to create comprehensive digital experiences that are both visually appealing and functionally robust.</p>
                <p>I thrive on solving complex problems and turning ideas into reality through clean, efficient code and compelling visual design. Whether it's building responsive websites, creating engaging video content, or designing eye-catching graphics, I approach every project with attention to detail and a commitment to excellence.</p>
                <br>
                <br>
                <div class="skill-badges-container">
                    <span class="skill-badge">Frontend Development</span>
                    <span class="skill-badge">Video Editing</span>
                    <span class="skill-badge">Graphic Design</span>
                    <span class="skill-badge">UI/UX Design</span>
                    <span class="skill-badge">Responsive Design</span>
                    <span class="skill-badge">Client Collaboration</span>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Services Section -->
    <section id="services" class="services">
        <div class="container">
            <h2 class="section-title center" data-aos="fade-up">Services Offered</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-duration="800">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h4>Personal Brand Website</h4>
                        <p>Custom websites that showcase your unique personal brand and professional identity.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="100">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h4>Corporate Website</h4>
                        <p>Professional websites designed to represent your business and engage customers.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="200">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h4>Capstone Projects</h4>
                        <p>Comprehensive project development for academic or professional showcase.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-duration="800">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-palette"></i>
                        </div>
                        <h4>Web Design</h4>
                        <p>Visually appealing and user-centric designs that enhance user experience.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="100">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4>Mobile Applications</h4>
                        <p>Cross-platform mobile apps that deliver seamless user experiences.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-duration="800" data-aos-delay="200">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <h4>Information Management Systems</h4>
                        <p>Custom systems to organize, process, and manage your business data.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h4>Booking/Reservation Systems</h4>
                        <p>Streamlined systems to manage appointments, bookings, and reservations.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h4>Inventory Management Systems</h4>
                        <p>Efficient solutions to track, manage, and optimize your inventory.</p>
                    </div>
            </div>
            <div class="text-center mt-4" data-aos="fade-up" data-aos-duration="800">
                <p class="lead">And many more services tailored to your specific needs</p>
                <a href="#contact" class="btn btn-primary">Discuss Your Project</a>
            </div>
        </div>
    </section>

    <!-- Works Section -->
    <section id="works" class="works">
        <div class="container">
            <h2 class="section-title center" data-aos="fade-up">My Works</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800">
                    <a href="https://frankadelarosabooks.com/" class="work-card-link" target="_blank">
                        <div class="work-card">
                            <div class="work-img">
                                <img src="images/5.png" alt="Frank Dela Rosa Website">
                            </div>
                            <div class="work-content">
                                <h5>Frank Dela Rosa - Website</h5>
                                <p>A professional website showcasing Frank Dela Rosa's portfolio and services.</p>
                                <div class="work-link">
                                    <span>View Project <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                    <a href="https://frankadelarosa.com/" class="work-card-link" target="_blank">
                        <div class="work-card">
                            <div class="work-img">
                                <img src="images/1.png" alt="Frank Dela Rosa Web Redesign">
                            </div>
                            <div class="work-content">
                                <h5>Frank Dela Rosa (Web Re-design)</h5>
                                <p>Modern redesign of an existing website with improved UX and visual appeal.</p>
                                <div class="work-link">
                                    <span>View Project <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <a href="https://scriptify.us/" class="work-card-link" target="_blank">
                        <div class="work-card">
                            <div class="work-img">
                                <img src="images/2.png" alt="Scriptify.US">
                            </div>
                            <div class="work-content">
                                <h5>Scriptify.US</h5>
                                <p>A platform for scriptwriters to showcase and collaborate on projects.</p>
                                <div class="work-link">
                                    <span>View Project <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800">
                    <a href="https://creatorgames.site/" class="work-card-link" target="_blank">
                        <div class="work-card">
                            <div class="work-img">
                                <img src="images/3.png" alt="Creator Games">
                            </div>
                            <div class="work-content">
                                <h5>Creator Games</h5>
                                <p>Interactive gaming platform for content creators and their communities.</p>
                                <div class="work-link">
                                    <span>View Project <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                    <a href="https://gazello.io/" class="work-card-link" target="_blank">
                        <div class="work-card">
                            <div class="work-img">
                                <img src="images/4.png" alt="Gazello Agency">
                            </div>
                            <div class="work-content">
                                <h5>Gazello Agency</h5>
                                <p>Corporate website for a creative agency specializing in digital marketing.</p>
                                <div class="work-link">
                                    <span>View Project <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                    <a href="https://drive.google.com/drive/folders/16Gcs_htCfMHHUbv18-Om9_oiXmH9fl0v?usp=sharing" class="work-card-link" target="_blank">
                        <div class="work-card">
                            <div class="work-img">
                                <img src="images/6.png" alt="Embedded System">
                            </div>
                            <div class="work-content">
                                <h5>Other Systems</h5>
                                <p>A collection of management, inventory, and reservation systems.</p>
                                <div class="work-link">
                                    <span>View Project <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Tech Stack Section -->
    <section id="tech" class="tech-stack">
        <div class="container">
            <h2 class="section-title center" data-aos="fade-up">Tech Stack</h2>
            <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fab fa-python"></i>
                        </div>
                        <h5>Python</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="50">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fab fa-java"></i>
                        </div>
                        <h5>Java</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <h5>C++</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="150">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fab fa-js-square"></i>
                        </div>
                        <h5>JavaScript</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fab fa-php"></i>
                        </div>
                        <h5>PHP</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="50">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fab fa-html5"></i>
                        </div>
                        <h5>HTML5</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fab fa-css3-alt"></i>
                        </div>
                        <h5>CSS3</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="150">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fab fa-bootstrap"></i>
                        </div>
                        <h5>Bootstrap</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fas fa-wind"></i>
                        </div>
                        <h5>Tailwind</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="50">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fab fa-react"></i>
                        </div>
                        <h5>React.js</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fab fa-vuejs"></i>
                        </div>
                        <h5>Vue.js</h5>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up" data-aos-duration="600" data-aos-delay="150">
                    <div class="tech-item">
                        <div class="tech-icon">
                            <i class="fab fa-node-js"></i>
                        </div>
                        <h5>Node.js</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title center" data-aos="fade-up">Get In Touch</h2>
            <div class="row">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="800">
                    <p class="lead">I'm always interested in new opportunities and collaborations. Whether you have a project in mind or just want to say hello, feel free to reach out!</p>
                    <div class="contact-info">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fab fa-facebook-f"></i>
                            </div>
                            <div>
                                <h5>Facebook</h5>
                                <p><a href="https://www.facebook.com/kychdiego" style="color: white;">Kyle Cruz Diego</a></p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5>Email</h5>
                                <p>kychdiego@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                    <form class="contact-form">
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Subject">
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" rows="5" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-light">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Kyle Chaena Diego. All Rights Reserved.</p>
            <div class="social-icons">
                <a href="https://www.facebook.com/kychdiego" class="social-icon" target="_blank">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://www.instagram.com/_kychdiego" class="social-icon" target="_blank">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="mailto:kychdiego@gmail.com" class="social-icon">
                    <i class="fas fa-envelope"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.navbar').classList.add('scrolled');
            } else {
                document.querySelector('.navbar').classList.remove('scrolled');
            }
        });
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>