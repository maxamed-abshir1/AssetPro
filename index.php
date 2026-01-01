<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AssetPro | Asset Management System</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --primary: #4361ee;
        --primary-light: #4895ef;
        --secondary: #3a0ca3;
        --dark: #2b2d42;
        --light: #f8f9fa;
        --gray: #8d99ae;
        --gray-light: #edf2f4;
        --success: #4cc9f0;
        --transition: all 0.3s ease;
        --shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        --border-radius: 10px;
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
        font-family: "Inter", sans-serif;
        line-height: 1.6;
        color: var(--dark);
        background-color: var(--light);
        overflow-x: hidden;
      }

      .container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
      }

      section {
        padding: 80px 0;
      }

      h1,
      h2,
      h3,
      h4 {
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 1rem;
      }

      h1 {
        font-size: 3.5rem;
      }

      h2 {
        font-size: 2.5rem;
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
      }

      h2::after {
        content: "";
        position: absolute;
        width: 70px;
        height: 4px;
        background: var(--primary);
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        border-radius: 2px;
      }

      h3 {
        font-size: 1.5rem;
      }

      p {
        margin-bottom: 1.5rem;
        color: var(--gray);
        font-size: 1.1rem;
      }

      a {
        text-decoration: none;
        color: inherit;
      }

      ul {
        list-style: none;
      }

      .btn {
        display: inline-block;
        padding: 14px 32px;
        background-color: var(--primary);
        color: white;
        border-radius: var(--border-radius);
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: var(--transition);
        font-size: 1rem;
      }

      .btn:hover {
        background-color: var(--secondary);
        transform: translateY(-3px);
        box-shadow: var(--shadow);
      }

      .btn-secondary {
        background-color: transparent;
        border: 2px solid var(--primary);
        color: var(--primary);
      }

      .btn-secondary:hover {
        background-color: var(--primary);
        color: white;
      }

      .section-title {
        text-align: center;
        margin-bottom: 3.5rem;
      }

      /* Navbar */
      .navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        background-color: white;
        box-shadow: var(--shadow);
        z-index: 1000;
        padding: 20px 40px;
        transition: var(--transition);
      }

      .navbar-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      .logo {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary);
        display: flex;
        align-items: center;
      }

      .logo span {
        color: var(--secondary);
      }

      .logo i {
        margin-right: 8px;
        font-size: 2rem;
        color: var(--dark);
      }

      .nav-links {
        display: flex;
        align-items: center;
        gap: 30px;
      }

      .nav-links a {
        font-weight: 500;
        transition: var(--transition);
      }

      .nav-links a:hover {
        color: var(--primary);
      }

      .hamburger {
        display: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: var(--dark);
      }

      /* Hero Section */
      .hero {
        height: 100vh;
        padding-top: 150px;
        background: linear-gradient(
          135deg,
          rgba(67, 97, 238, 0.05) 0%,
          rgba(58, 12, 163, 0.05) 100%
        );
        overflow: hidden;
      }

      .hero-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
      }

      .hero-content h1 {
        font-size: 3.2rem;
        margin-bottom: 1.5rem;
      }

      .hero-content p {
        font-size: 1.2rem;
        margin-bottom: 2.5rem;
      }

      .hero-buttons {
        display: flex;
        gap: 20px;
      }

      .hero-image {
        margin-bottom: -70px;
        margin-left: 150px;
        height: 400px;
        width: 350px;
      }

      .hero-image img {
        width: 100%;
        height: 100%;
        animation: float 5s ease-in-out infinite;
      }

      @keyframes float {
        0%,
        100% {
          transform: translateY(0);
        }

        50% {
          transform: translateY(-20px);
        }
      }

      /* About Section */
      .about {
        background-color: white;
      }

      .about-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
      }

      .about-image img {
        width: 70%;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
      }

      .about-content h2 {
        text-align: left;
      }

      .about-content h2::after {
        left: 0;
        transform: translateX(0);
      }

      .stats {
        display: flex;
        gap: 30px;
        margin-top: 30px;
      }

      .stat-item {
        text-align: center;
      }

      .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary);
        display: block;
      }

      .stat-label {
        color: var(--gray);
        font-size: 0.9rem;
      }

      /* Features Section */
      .features {
        background-color: var(--gray-light);
      }

      .features-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
      }

      .feature-card {
        background-color: white;
        padding: 40px 30px;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        transition: var(--transition);
        text-align: center;
      }

      .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
      }

      .feature-icon {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 20px;
        background-color: rgba(67, 97, 238, 0.1);
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 auto 20px;
      }

      /* Testimonials Section */
      .testimonials {
        background-color: white;
      }

      .testimonials-container {
        max-width: 900px;
        margin: 0 auto;
      }

      .testimonial-slider {
        position: relative;
        overflow: hidden;
      }

      .testimonial-track {
        display: flex;
        transition: transform 0.5s ease;
      }

      .testimonial-slide {
        min-width: 100%;
        padding: 30px;
      }

      .testimonial-card {
        background-color: var(--gray-light);
        padding: 40px;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        text-align: center;
        position: relative;
      }

      .testimonial-card::before {
        content: '"';
        position: absolute;
        top: 20px;
        left: 30px;
        font-size: 5rem;
        color: var(--primary-light);
        opacity: 0.2;
        font-family: serif;
      }

      .client-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto 20px;
        border: 3px solid var(--primary-light);
      }

      .client-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      .client-info h4 {
        margin-bottom: 5px;
      }

      .client-role {
        color: var(--primary);
        font-weight: 500;
        margin-bottom: 20px;
      }

      .slider-controls {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 40px;
      }

      .slider-btn {
        background-color: var(--gray-light);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
      }

      .slider-btn:hover {
        background-color: var(--primary);
        color: white;
      }

      /* Footer */
      footer {
        background-color: var(--dark);
        color: white;
        padding: 70px 0 30px;
      }

      .footer-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-bottom: 50px;
      }

      .footer-logo {
        font-size: 1.8rem;
        font-weight: 700;
        color: white;
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
      }

      .footer-logo span {
        color: var(--primary-light);
      }

      .footer-about {
        margin-top: -10px;
      }

      .footer-links h3 {
        font-size: 1.3rem;
        margin-bottom: 25px;
        color: white;
      }

      .footer-links ul li {
        margin-bottom: 12px;
      }

      .footer-links a {
        color: var(--gray);
        transition: var(--transition);
      }

      .footer-links a:hover {
        color: var(--primary-light);
        padding-left: 5px;
      }

      .social-links {
        display: flex;
        gap: 15px;
        margin-top: 20px;
      }

      .social-links a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transition: var(--transition);
      }

      .social-links a:hover {
        background-color: var(--primary);
        transform: translateY(-3px);
      }

      .copyright {
        text-align: center;
        padding-top: 30px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--gray);
        font-size: 0.9rem;
      }

      /* Responsive Styles */
      @media (max-width: 992px) {
        h1 {
          font-size: 2.8rem;
        }

        h2 {
          font-size: 2.2rem;
        }

        .hero-container,
        .about-container {
          grid-template-columns: 1fr;
          gap: 40px;
        }

        .hero-content h1 {
          font-size: 2.8rem;
        }

        .about-content h2 {
          text-align: center;
        }

        .about-content h2::after {
          left: 50%;
          transform: translateX(-50%);
        }
      }

      @media (max-width: 768px) {
        section {
          padding: 60px 0;
        }

        h1 {
          font-size: 2.4rem;
        }

        h2 {
          font-size: 2rem;
        }

        .nav-links {
          position: fixed;
          top: 80px;
          left: 0;
          width: 100%;
          background-color: white;
          flex-direction: column;
          align-items: center;
          padding: 30px 0;
          box-shadow: var(--shadow);
          transform: translateY(-100%);
          opacity: 0;
          visibility: hidden;
          transition: var(--transition);
          z-index: 999;
        }

        .nav-links.active {
          transform: translateY(0);
          opacity: 1;
          visibility: visible;
        }

        .hamburger {
          display: block;
        }

        .hero-buttons {
          flex-direction: column;
          align-items: flex-start;
        }

        .stats {
          flex-direction: column;
          gap: 20px;
        }
      }

      @media (max-width: 576px) {
        .hero-content h1 {
          font-size: 2.2rem;
        }

        .hero {
          padding-top: 120px;
        }

        .feature-card {
          padding: 30px 20px;
        }

        .testimonial-card {
          padding: 30px 20px;
        }
      }
    </style>
  </head>

  <body>
    <!-- Navbar -->
    <nav class="navbar">
      <div class="navbar-container">
        <a href="#" class="logo">
          <i class="fas fa-boxes"></i>Asset<span>Pro</span>
        </a>

        <ul class="nav-links">
          <li><a href="#home">Home</a></li>
          <li><a href="#about">About System</a></li>
          <li><a href="#features">Features</a></li>
          <li><a href="#testimonials">Testimonials</a></li>
          <li><a href="#contact">Contact</a></li>
          <li><a href="loging.php" class="btn">Get Started</a></li>
        </ul>

        <div class="hamburger" id="hamburger">
          <i class="fas fa-bars"></i>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
      <div class="container hero-container">
        <div class="hero-content">
          <h1>Smart Asset Management System</h1>
          <p>
            AssetPro is a modern asset management system designed to help
            organizations track, manage, and monitor assets efficiently in real
            time.
          </p>
          <div class="hero-buttons">
            <a href="loging.php" class="btn">Get Started</a>
            <a href="#features" class="btn btn-secondary">Learn More</a>
          </div>
        </div>
        <div class="hero-image">
          <img src="img/hero.png" alt="Tech Dashboard Illustration" />
        </div>
      </div>
    </section>

    <!-- About Us Section -->
    <section class="about" id="about">
      <div class="container about-container">
        <div class="about-image">
          <img src="img/about.png" alt="Our Team" />
        </div>
        <div class="about-content">
          <h2>About AssetPro</h2>
          <p>
            AssetPro is built to simplify asset tracking, reduce losses, and
            improve accountability within institutions, companies, and
            universities.
          </p>
          <p>
            The system allows administrators to register assets, assign them to
            departments, track usage, and generate reports for better
            decision-making.
          </p>
          <div class="stats">
            <div class="stat-item">
              <span class="stat-number">1,200+</span>
              <span class="stat-label">Registered Assets</span>
            </div>
            <div class="stat-item">
              <span class="stat-number">99%</span>
              <span class="stat-label">Asset Tracking Accuracy</span>
            </div>
            <div class="stat-item">
              <span class="stat-number">50+</span>
              <span class="stat-label">Team Experts</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
      <div class="container">
        <h2>System Features</h2>
        <div class="features-container">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-database"></i>
            </div>
            <h3>Asset Registration</h3>
            <p>
              Register and store all asset details including images, value, and
              location.
            </p>
          </div>

          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-search"></i>
            </div>
            <h3>Quick Search</h3>
            <p>Easily search assets by name, category, location, or status.</p>
          </div>

          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-sync"></i>
            </div>
            <h3>Real-Time Updates</h3>
            <p>
              Track asset changes and movements instantly across the system.
            </p>
          </div>

          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-chart-pie"></i>
            </div>
            <h3>Reports & Analytics</h3>
            <p>
              Generate clear reports for audits, planning, and asset evaluation.
            </p>
          </div>

          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-mobile-alt"></i>
            </div>
            <h3>Mobile Responsive</h3>
            <p>
              Access your data and manage operations from any device with our
              fully responsive design.
            </p>
          </div>

          <div class="feature-card">
            <div class="feature-icon">
              <i class="fas fa-cogs"></i>
            </div>
            <h3>Easy Integration</h3>
            <p>
              Seamlessly integrate with your existing tools and workflows
              through our extensive API library.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials" id="testimonials">
      <div class="container">
        <h2>User Feedback</h2>
        <div class="testimonials-container">
          <div class="testimonial-slider">
            <div class="testimonial-track" id="testimonialTrack">
              <!-- Testimonial 1 -->
              <div class="testimonial-slide">
                <div class="testimonial-card">
                  <div class="client-avatar">
                    <img
                      src="https://randomuser.me/api/portraits/women/45.jpg"
                      alt="Amina Hassan"
                    />
                  </div>
                  <div class="client-info">
                    <h4>Amina Hassan</h4>
                    <p class="client-role">
                      Asset Officer, University Administration
                    </p>
                    <p>
                      "This asset management system has completely improved how
                      we track and control our assets. We reduced asset loss,
                      improved accountability, and saved a lot of time during
                      audits."
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <div class="slider-controls">
              <div class="slider-btn" id="prevBtn">
                <i class="fas fa-chevron-left"></i>
              </div>
              <div class="slider-btn" id="nextBtn">
                <i class="fas fa-chevron-right"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
      <div class="container">
        <div class="footer-container">
          <div class="footer-about">
            <a href="#" class="footer-logo">
              <i class="fas fa-boxes"></i>Asset<span>Pro</span>
            </a>
            <p>
              AssetPro is a reliable asset management system that helps
              organizations track, manage, and protect their assets efficiently.
              Secure, scalable, and designed for modern institutions..
            </p>
            <div class="social-links">
              <a href="#"><i class="fab fa-facebook-f"></i></a>
              <a href="#"><i class="fab fa-twitter"></i></a>
              <a href="#"><i class="fab fa-linkedin-in"></i></a>
              <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
          </div>

          <div class="footer-links">
            <h3>Quick Links</h3>
            <ul>
              <li><a href="#home">Home</a></li>
              <li><a href="#about">About System</a></li>
              <li><a href="#features">Features</a></li>
              <li><a href="#testimonials">Feedback</a></li>
              <li><a href="#contact">Support</a></li>
            </ul>
          </div>

          <div class="footer-links">
            <h3>Legal</h3>
            <ul>
              <li><a href="#">Privacy Policy</a></li>
              <li><a href="#">Terms of Service</a></li>
              <li><a href="#">Cookie Policy</a></li>
              <li><a href="#">GDPR Compliance</a></li>
            </ul>
          </div>

          <div class="footer-links">
            <h3>Contact Info</h3>
            <ul>
              <li>
                <i class="fas fa-map-marker-alt"></i> 123 Tech Street, San
                Francisco, CA
              </li>
              <li><i class="fas fa-phone"></i>(+252)907092469</li>
              <li><i class="fas fa-envelope"></i>maxamedabshir270@gmail.com</li>
            </ul>
          </div>
        </div>

        <div class="copyright">
          <p>
            &copy; 2025 AssetPro. All rights reserved. |
            <i class="fas fa-heart" style="color: #e63946"></i>
            Designed for efficient and secure asset management
          </p>
        </div>
      </div>
    </footer>

    <script>
      // Mobile hamburger menu toggle
      const hamburger = document.getElementById("hamburger");
      const navLinks = document.querySelector(".nav-links");

      hamburger.addEventListener("click", () => {
        navLinks.classList.toggle("active");
        hamburger.innerHTML = navLinks.classList.contains("active")
          ? '<i class="fas fa-times"></i>'
          : '<i class="fas fa-bars"></i>';
      });

      // Close mobile menu when clicking on a link
      document.querySelectorAll(".nav-links a").forEach((link) => {
        link.addEventListener("click", () => {
          navLinks.classList.remove("active");
          hamburger.innerHTML = '<i class="fas fa-bars"></i>';
        });
      });

      // Testimonial slider functionality
      const track = document.getElementById("testimonialTrack");
      const slides = document.querySelectorAll(".testimonial-slide");
      const nextBtn = document.getElementById("nextBtn");
      const prevBtn = document.getElementById("prevBtn");

      let currentSlide = 0;
      const totalSlides = slides.length;

      // Set initial position
      updateSliderPosition();

      // Next button event
      nextBtn.addEventListener("click", () => {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateSliderPosition();
      });

      // Previous button event
      prevBtn.addEventListener("click", () => {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        updateSliderPosition();
      });

      // Function to update slider position
      function updateSliderPosition() {
        track.style.transform = `translateX(-${currentSlide * 100}%)`;
      }

      // Auto-advance slider every 5 seconds
      setInterval(() => {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateSliderPosition();
      }, 5000);

      // Navbar scroll effect
      window.addEventListener("scroll", () => {
        const navbar = document.querySelector(".navbar");
        if (window.scrollY > 50) {
          navbar.style.padding = "20px 18px";
          navbar.style.boxShadow = "0 5px 15px rgba(0, 0, 0, 0.1)";
        } else {
          navbar.style.padding = "20px 18px";
          navbar.style.boxShadow = "0 5px 15px rgba(0, 0, 0, 0.08)";
        }
      });

      // Smooth scroll for anchor links
      document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
          e.preventDefault();

          const targetId = this.getAttribute("href");
          if (targetId === "#") return;

          const targetElement = document.querySelector(targetId);
          if (targetElement) {
            window.scrollTo({
              top: targetElement.offsetTop - 80,
              behavior: "smooth",
            });
          }
        });
      });
    </script>
  </body>
</html>
