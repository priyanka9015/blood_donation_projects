<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | LifeLine Blood Donation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #e63946;
            --secondary: #f1faee;
            --dark: #1d3557;
            --light: #a8dadc;
            --highlight: #457b9d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--secondary);
            color: #333;
            line-height: 1.6;
        }
        
      
      
        
       
        
        .hamburger {
            display: none;
            cursor: pointer;
        }
        
        main {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('pic/') center/cover no-repeat;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 3rem;
            animation: fadeIn 1s ease-in-out;
        }
        
        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .hero-content p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        
        section {
            margin-bottom: 3rem;
            animation: slideUp 0.8s ease-out;
        }
        
        .mission, .team, .stats, .contact {
            padding: 2rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        h2 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            font-size: 2rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100px;
            height: 3px;
            background-color: var(--primary);
        }
        
        p {
            margin-bottom: 1rem;
        }
        
        .team-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .team-card {
            background-color: var(--secondary);
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .team-card:hover {
            transform: translateY(-10px);
        }
        
        .team-img {
            height: 200px;
            overflow: hidden;
        }
        
        .team-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .team-card:hover .team-img img {
            transform: scale(1.1);
        }
        
        .team-info {
            padding: 1.5rem;
            text-align: center;
        }
        
        .team-info h3 {
            color: var(--dark);
            margin-bottom: 0.5rem;
        }
        
        .team-info p {
            color: var(--highlight);
            font-style: italic;
        }
        
        .stat-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .stat-card {
            text-align: center;
            padding: 2rem;
            background-color: var(--light);
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            background-color: var(--highlight);
            color: white;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }
        
        .stat-card:hover .stat-number {
            color: white;
        }
        
        .stat-label {
            font-size: 1.1rem;
        }
        
        .contact-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .contact-card {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .contact-icon {
            background-color: var(--light);
            color: var(--primary);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        
        .contact-details h3 {
            margin-bottom: 0.5rem;
            color: var(--dark);
        }
       
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        @media (max-width: 768px) {
            
            
            .hamburger {
                display: block;
            }
            
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .hero-content p {
                font-size: 1rem;
            }
            
            h2 {
                font-size: 1.5rem;
            }
            
            .stat-cards {
                grid-template-columns: 1fr;
            }
        }
        
        .donate-btn {
            display: inline-block;
            background-color: var(--primary);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 1rem;
            transition: all 0.3s ease;
            border: 2px solid var(--primary);
        }
        
        .donate-btn:hover {
            background-color: transparent;
            color: var(--primary);
        }
        
        .heartbeat {
            animation: heartbeat 1.5s infinite;
        }
        
        @keyframes heartbeat {
            0% {
                transform: scale(1);
            }
            25% {
                transform: scale(1.1);
            }
            50% {
                transform: scale(1);
            }
            75% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }
    </style>
</head>
<body>
  <?php include 'menu.php';?>
 
        
          
            <div class="hamburger">
                <i class="fas fa-bars"></i>
            </div>
      
    
    <main>
        <section class="hero">
            <div class="hero-content">
                <h1>Our Mission to Save Lives</h1>
                <p>Since 1985, LifeLine has been connecting donors with those in need, creating a lifeline for thousands of patients every year.</p>
                <a href="donate.php" class="donate-btn">Donate Now</a>
            </div>
        </section>
        
        <section class="mission">
            <h2>Our Story</h2>
            <p>Founded by Dr. Sarah Collins after she witnessed the critical need for blood during a tragic accident scene, LifeLine Blood Donation has grown from a single mobile unit to the largest independent blood donation organization in the region.</p>
            <p>What started as a passionate response to an immediate need has evolved into a sophisticated network serving over 50 hospitals and clinics across five states.</p>
            <p>We believe every person deserves access to safe, reliable blood products when they need them most.</p>
        </section>
        
        <section class="stats">
            <h2>By The Numbers</h2>
            <div class="stat-cards">
                <div class="stat-card">
                    <div class="stat-number" id="donations-count">0</div>
                    <div class="stat-label">Lives Impacted</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="donors-count">0</div>
                    <div class="stat-label">Registered Donors</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="locations-count">0</div>
                    <div class="stat-label">Collection Centers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="years-count">0</div>
                    <div class="stat-label">Years of Service</div>
                </div>
            </div>
        </section>
        
        <section class="team">
            <h2>Meet Our Leadership</h2>
            <div class="team-cards">
                <div class="team-card">
                    <div class="team-img">
                        <img src="pic/male3.jpg" alt="Dr. Sarah Collins, founder of LifeLine Blood Donation, a middle-aged woman with short brown hair wearing a white coat and smiling confidently">
                    </div>
                    <div class="team-info">
                        <h3>Dr. Sarah Collins</h3>
                        <p>Founder & Chief Medical Officer</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-img">
                        <img src="pic/male2.jpg" alt="Michael Rodriguez, Operations Director of LifeLine Blood Donation, a professional man in his late 30s with dark hair wearing a blue shirt">
                    </div>
                    <div class="team-info">
                        <h3>Michael Rodriguez</h3>
                        <p>Operations Director</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-img">
                        <img src="pic/fedoc.jpg" alt="Jennifer Park, Head Nurse at LifeLine Blood Donation, smiling woman in purple scrubs holding clipboard">
                    </div>
                    <div class="team-info">
                        <h3>Jennifer Park</h3>
                        <p>Head Nurse</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-img">
                        <img src="pic/maledoc.jpg" alt="David Thompson, Community Outreach Coordinator, African American man in his 40s wearing casual business attire">
                    </div>
                    <div class="team-info">
                        <h3>David Thompson</h3>
                        <p>Community Outreach</p>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="contact">
            <h2>Get Involved</h2>
            <p>Whether you want to donate, volunteer, or partner with us, we'd love to hear from you. Join our mission to save lives today.</p>
            <div class="contact-info">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-details">
                        <h3>Visit Us</h3>
                        <p>123 Lifeline Avenue<br>Healthcare District<br>Anytown, ST 12345</p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-details">
                        <h3>Call Us</h3>
                        <p>General Inquiries: (555) 123-4567<br>Donation Scheduling: (555) 765-4321</p>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-details">
                        <h3>Email Us</h3>
                        <p>info@lifelinedonation.org<br>donations@lifelinedonation.org</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
   <?php include 'footer.php'?>
    
    <script>
        // Mobile menu toggle
        const hamburger = document.querySelector('.hamburger');
       
        
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
        
        // Counter animation for stats
        function animateValue(id, start, end, duration) {
            const obj = document.getElementById(id);
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                const value = Math.floor(progress * (end - start) + start);
                obj.innerHTML = value.toLocaleString();
                
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }
        
        // Only animate when stats section is in view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateValue("donations-count", 0, 25000, 2000);
                    animateValue("donors-count", 0, 18000, 2000);
                    animateValue("locations-count", 0, 32, 1000);
                    animateValue("years-count", 0, 38, 1000);
                    observer.unobserve(entry.target);
                }
            });
        }, {threshold: 0.5});
        
        observer.observe(document.querySelector('.stats'));
    </script>
</body>
</html>
