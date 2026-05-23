<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Responsive Navbar</title>
<style>
  /* Reset some default styles */
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f8;
  }

  /* Navbar container */
  .navbar {
    background-color: #d32f2f; /* deep red */
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 1rem;
    color: white;
    position: sticky;
    top: 0;
    z-index: 100;
    margin-left: 0;
    margin-right: 0;
  }

  .navbar .logo {
    font-weight: 700;
    font-size: 1.5rem;
    letter-spacing: 1px;
    user-select: none;
  }

  /* Navigation links */
  .nav-links {
    display: flex;
    gap: 1.5rem;
  }

  .nav-links a {
    text-decoration: none;
    color: white;
    font-weight: 600;
    padding: 0.5rem 0.75rem;
    border-radius: 4px;
    transition: background-color 0.3s ease;
  }

  .nav-links a:hover,
  .nav-links a:focus {
    background-color: #b71c1c;
    outline: none;
  }

  /* Hamburger menu */
  .menu-toggle {
    display: none;
    flex-direction: column;
    justify-content: space-between;
    width: 26px;
    height: 20px;
    cursor: pointer;
    background: none;
    border: none;
  }

  .menu-toggle span {
    height: 3px;
    background-color: white;
    border-radius: 2px;
  }

  /* Responsive styles */
  @media (max-width: 768px) {
    .nav-links {
      position: fixed;
      top: 56px;
      right: 0;
      background-color: #d32f2f;
      /* height: calc(100vh - 56px); */
      width: 200px;
      flex-direction: column;
      padding-top: 2rem;
      gap: 1rem;
      transform: translateX(100%);
      transition: transform 0.3s ease-in-out;
      box-shadow: -3px 0 8px rgba(0,0,0,0.2);
    }

    .nav-links.active {
      transform: translateX(0);
    }

    .menu-toggle {
      display: flex;
    }
  }
</style>
</head>
<body>

<nav class="navbar" role="navigation" aria-label="main navigation">
  <div class="logo">Blood Donate</div>
  <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="navigation-menu">
    <span></span>
    <span></span>
    <span></span>
  </button>
  <div class="nav-links" id="navigation-menu">
    <a href="index.php"  tabindex="0">Home</a>
    <a href="about.php" tabindex="0">About Us</a>
    <a href="signup.php" tabindex="0">Sign Up</a>
    <a href="login.php" tabindex="0">Login</a>
    <a href="donate.php" tabindex="0">Donate Now</a>
    <a href="request_blood.php" tabindex="0">Need Blood</a>

  </div>
</nav>

<script>
  const menuToggle = document.querySelector('.menu-toggle');
  const navLinks = document.querySelector('.nav-links');

  menuToggle.addEventListener('click', () => {
    const expanded = menuToggle.getAttribute('aria-expanded') === 'true' || false;
    menuToggle.setAttribute('aria-expanded', !expanded);
    navLinks.classList.toggle('active');
  });

  // Close menu when link clicked (on mobile)
  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      if (navLinks.classList.contains('active')) {
        navLinks.classList.remove('active');
        menuToggle.setAttribute('aria-expanded', false);
      }
    });
  });
</script>

</body>
</html>


