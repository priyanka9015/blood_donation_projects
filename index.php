
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeDrop - Blood Donation Network</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style type="text/css">
        
        /* Global Styles */
:root {
    --primary: #e63946;
    --primary-dark: #c1121f;
    --secondary: #457b9d;
    --dark: #1d3557;
    --light: #f1faee;
    --gray: #868e96;
    --light-gray: #f8f9fa;
    --white: #ffffff;
    --shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s ease;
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
    font-family: 'Poppins', sans-serif;
    color: var(--dark);
    background-color: var(--white);
    line-height: 1.6;
    overflow-x: hidden;
}

.container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

h1, h2, h3, h4, h5, h6 {
    font-family: 'Montserrat', sans-serif;
    line-height: 1.2;
    margin-bottom: 1rem;
}

p {
    margin-bottom: 1.5rem;
}

a {
    text-decoration: none;
    color: inherit;
    transition: var(--transition);
}

ul {
    list-style: none;
}

img {
    max-width: 100%;
    height: auto;
    display: block;
}

.btn {
    display: inline-block;
    padding: 12px 24px;
    border-radius: 50px;
    font-weight: 600;
    text-align: center;
    transition: var(--transition);
    cursor: pointer;
    border: 2px solid transparent;
}

.btn-primary {
    background-color: var(--primary);
    color: var(--white);
}

.btn-primary:hover {
    background-color: var(--primary-dark);
    transform: translateY(-3px);
    box-shadow: var(--shadow);
}

.btn-secondary {
    background-color: transparent;
    color: var(--primary);
    border-color: var(--primary);
}

.btn-secondary:hover {
    background-color: var(--primary);
    color: var(--white);
    transform: translateY(-3px);
    box-shadow: var(--shadow);
}

.text-primary {
    color: var(--primary);
}


/* Hero Section Styles */
.hero {
    padding: 150px 0 80px;
    background-color: var(--light);
    position: relative;
    overflow: hidden;
}

.hero .container {
    display: flex;
    align-items: center;
    gap: 50px;
}

.hero-content {
    flex: 1;
}

.hero-content h1 {
    font-size: 3.5rem;
    margin-bottom: 20px;
    color: var(--dark);
}

.hero-content h1 span {
    color: var(--primary);
}

.hero-content p {
    font-size: 1.2rem;
    color: var(--gray);
    max-width: 500px;
}

.hero-buttons {
    display: flex;
    gap: 20px;
    margin-top: 30px;
}

.hero-image {
    flex: 1;
}

.hero-image img {
    border-radius: 10px;
    box-shadow: var(--shadow);
}

/* Stats Section Styles */
.stats {
    padding: 80px 0;
    background-color: var(--white);
}

.stats .container {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
}

.stat-box {
    text-align: center;
    padding: 30px;
    border-radius: 10px;
    background-color: var(--light);
    flex: 1;
    min-width: 200px;
    transition: var(--transition);
}

.stat-box:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 10px;
    font-family: 'Montserrat', sans-serif;
}

.stat-label {
    font-size: 1rem;
    color: var(--gray);
    font-weight: 500;
}

/* Blood Needed Section Styles */
.blood-needed {
    padding: 80px 0;
    background-color: var(--light-gray);
}

.blood-needed h2 {
    text-align: center;
    margin-bottom: 50px;
    position: relative;
    padding-bottom: 15px;
}

.blood-needed h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 3px;
    background-color: var(--primary);
    border-radius: 3px;
}

.blood-groups {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

.blood-group {
    text-align: center;
    padding: 20px;
    border-radius: 10px;
    background-color: var(--white);
    min-width: 150px;
    transition: var(--transition);
    cursor: pointer;
}

.blood-group:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow);
}

.blood-drop {
    width: 100px;
    height: 100px;
    margin: 0 auto 15px;
    border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--white);
    transition: var(--transition);
}

.blood-group p {
    font-weight: 600;
    color: var(--dark);
}

/* Blood Type Status Styles */
.critical .blood-drop {
    background-color: #e63946;
}

.urgent .blood-drop {
    background-color: #f8961e;
}

.needed .blood-drop {
    background-color: #43aa8b;
}

.stable .blood-drop {
    background-color: #457b9d;
}

/* How It Works Section Styles */
.how-it-works {
    padding: 80px 0;
}

.how-it-works h2 {
    text-align: center;
    margin-bottom: 50px;
    position: relative;
    padding-bottom: 15px;
}

.how-it-works h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 3px;
    background-color: var(--primary);
    border-radius: 3px;
}

.steps {
    display: flex;
    justify-content: space-between;
    gap: 20px;
}

/* Responsive Styles */
@media (max-width: 992px) {
    .hero .container {
        flex-direction: column;
        text-align: center;
    }

    .hero-content {
        text-align: center;
    }

    .hero-content p {
        max-width: 100%;
    }

    .hero-buttons {
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .stat-box {
        min-width: 150px;
    }

    nav ul {
        display: none;
    }

    .auth-buttons {
        display: none;
    }

    .mobile-menu {
        display: block;
    }
}

@media (max-width: 576px) {
    .hero-content h1 {
        font-size: 2.5rem;
    }

    .stat-box {
        min-width: 100%;
    }

    .hero-buttons {
        flex-direction: column;
        gap: 10px;
    }

    .btn {
        width: 100%;
    }
}
.team{
     padding: 2rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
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
        .about{
            color: var(--dark);

        }
        

    </style>
</head>
<body>
    <?php include 'menu.php';?>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Donate Blood, <span>Save Lives</span></h1>
                <p>Every drop counts. Join our community of donors and help save lives in your community.</p>
                <div class="hero-buttons">
                    <a href="donate.php" class="btn btn-primary">Donate Now</a>
                    <a href="donor.php" class="btn btn-secondary">Find Donors</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="pic/bd.jpeg" alt="Diverse group of happy people standing together with hospital staff, holding hands in unity to represent blood donation community">
            </div>
        </div>
    </section>

   
        <div class="container">
           <a href="about.php" class="about"><h1>About us</h1></a>
           <section class="team">
            <h2>Meet Our Leadership</h2>
            <a href="about.php"><div class="team-cards">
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
                        <img src="pic/male2.jpg" alt="Dr. Michael , Operations Director of LifeLine Blood Donation, a professional man in his late 30s with dark hair wearing a blue shirt">
                    </div>
                    <div class="team-info">
                        <h3>Michael Rodriguez</h3>
                        <p>Operations Director</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-img">
                        <img src="pic/fedoc.jpg" alt=" Jennifer Park, Head Nurse at LifeLine Blood Donation, smiling woman in purple scrubs holding clipboard">
                    </div>
                    <div class="team-info">
                        <h3>Jennifer Park</h3>
                        <p>Head Nurse</p>
                    </div>
                </div>
                <div class="team-card">
                    <div class="team-img">
                        <img src="pic/maledoc.jpg" alt=" David Thompson, Community Outreach Coordinator, African American man in his 40s wearing casual business attire">
                    </div>
                    <div class="team-info">
                        <h3>David Thompson</h3>
                        <p>Community Outreach</p>
                    </div>
                </div>
            </div></a>
        </section>
        </div>


    <section class="blood-needed">
        <div class="container">
            <h2>Blood Groups Needed Urgently</h2>
     <a href="request_blood.php">        <div class="blood-groups">
                <div class="blood-group critical" data-group="O-">
                    <div class="blood-drop">
                        <span>O-</span>
                    </div>
                    <p>Critical Need</p>
                </div>
                <div class="blood-group urgent" data-group="B-">
                    <div class="blood-drop">
                        <span>B-</span>
                    </div>
                    <p>Urgent Need</p>
                </div>
                <div class="blood-group needed" data-group="A-">
                    <div class="blood-drop">
                        <span>A-</span>
                    </div>
                    <p>Needed</p>
                </div>
                <div class="blood-group stable" data-group="AB-">
                    <div class="blood-drop">
                        <span>AB-</span>
                    </div>
                    <p>Stable</p>
                </div>
            </div></a>
        </div>
    </section>

     <?php include 'footer.php'?>

</body>
</html>
   