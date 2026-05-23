 <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1" />
<title>Professional Signup Form</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
<style>
  /* Reset & base */
  *, *::before, *::after {
    box-sizing: border-box;
  }
  html {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
      Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    font-size: 16px;
    scroll-behavior: smooth;
    background: linear-gradient(135deg, #1e1e2f 0%, #2c2c3e 100%);
    color: #e0e2ea;
    min-height: 100%;
  }
  body, #app {
    margin: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  /* Main content */
  main {
    grid-area: main;
    overflow-y: auto;
    padding: 40px 48px;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* Form card */
  .form-card {
    background: rgba(255 255 255 / 0.08);
    border-radius: 24px;
    padding: 48px 56px;
    max-width: 480px;
    width: 100%;
    box-shadow: 0 8px 24px rgb(101 101 199 / 0.35);
    backdrop-filter: saturate(200%) blur(24px);
    display: flex;
    flex-direction: column;
  }
  .form-card h2 {
    color: #e6e6ff;
    font-weight: 700;
    margin-bottom: 28px;
    font-size: clamp(1.8rem, 3vw, 2.4rem);
    user-select: none;
  }

  /* Form Fields */
  form {
    display: flex;
    flex-direction: column;
  }

  label {
    display: flex;
    font-weight: 600;
    margin-bottom: 6px;
    color: #bfc0d8;
    letter-spacing: 0.01em;
    font-size: 0.95rem;
  }

  .input-group {
    position: relative;
    margin-bottom: 24px;
    display: flex;
    flex-direction: column;
  }

  input {
    appearance: none;
    background-color: rgba(255, 255, 255, 0.06);
    border: 1.5px solid #666a94;
    border-radius: 14px;
    padding: 14px 44px 14px 14px;
    font-size: clamp(1rem, 1.5vw, 1.1rem);
    font-weight: 500;
    color: #070708ff;
    outline-offset: 3px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
  }
  input::placeholder {
    color: #8a8dabcc;
    font-weight: 400;
  }
  input:focus {
    border-color: #747aff;
    box-shadow: 0 0 6px 3px #747aff99;
  }
  input[aria-invalid="true"] {
    border-color: #f87171;
    box-shadow: 0 0 6px 3px #f8717199;
  }

  /* Icons inside inputs */
  .input-icon {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 22px;
    color: #999bd4;
    pointer-events: none;
  }

  /* Field error messages */
  .error-msg {
    color: #f87171;
    font-size: 0.85rem;
    margin-top: 6px;
    font-weight: 600;
  }

  /* Submit button */
  button[type="submit"] {
    background: linear-gradient(135deg, #be2424ff, #d42a2aff);
    border: none;
    border-radius: 14px;
    padding: 16px 0;
    color: #eef1ff;
    font-size: 1.15rem;
    font-weight: 700;
    letter-spacing: 1px;
    cursor: pointer;
    transition: background-color 0.3s ease, box-shadow 0.4s ease, transform 0.3s ease;
    box-shadow: 0 6px 18px rgb(111 112 255 / 0.5);
    user-select: none;
  }
  button[type="submit"]:hover,
  button[type="submit"]:focus {
    background: linear-gradient(135deg, #be2424ff, #ff0000b2);
    box-shadow: 0 9px 32px rgb(111 112 255 / 0.7);
    outline: none;
    transform: translateY(-2px);
  }
  button[type="submit"]:active {
    transform: translateY(0);
    box-shadow: 0 4px 12px rgb(111 112 255 / 0.5);
  }
  button[type="submit"]:disabled {
    background:rgba(175, 32, 32, 1);
    cursor: not-allowed;
    box-shadow: none;
    color: #c41c2aff;
  }

  /* Responsive adjustments */
  @media (max-width: 1023px) {
 
 
    main {
      padding: 32px 32px;
    }
  }
 
    
    
    .form-card {
      padding: 32px 28px;
      
      border-radius: 18px;
      box-shadow: 0 6px 20px rgb(101 101 199 / 0.4);
      margin-top: 24px;
    }
  }

  /* Scrollbar for main */
  main::-webkit-scrollbar {
    width: 8px;
  }
  main::-webkit-scrollbar-thumb {
    background: #50527acc;
    border-radius: 8px;
  }
  #form-title{
    color:grey;
  }
     .form-footer {
            margin-top: 2rem;
            text-align: center;
        }

        .form-footer a {
            color: red;
            text-decoration: none;
            margin: 0 0.5rem;
            font-weight: 500;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }
  

</style>
</head>
<body>
  <?php include 'menu.php';?>



  <main role="main">
    <section  class="form-card" tabindex="-1">
      <h2 id="form-title">Create your account</h2>
      <form id="signup-form" novalidate autocomplete="on" aria-describedby="form-desc" method="post" action="register.php">
        <div id="form-desc" class="sr-only">Signup form with required fields: Full Name, Email, Phone Number, and Password</div>

        <div class="input-group">
          <label for="fullName">Full Name</label>
          <input
            type="text"
            id="fullName"
            name="fullname"
            placeholder="Enter your full name"
            autocomplete="name"
            required
            aria-required="true"
            aria-describedby="fullName-error"
            aria-invalid="false"
            minlength="3"
            maxlength="50"
          />
          <span class="material-icons input-icon" aria-hidden="true">person</span>
          <div id="fullName-error" class="error-msg" aria-live="assertive"></div>
        </div>

        <div class="input-group">
          <label for="email">Email Address</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="name@example.com"
            autocomplete="email"
            required
            aria-required="true"
            aria-describedby="email-error"
            aria-invalid="false"
          />
          <span class="material-icons input-icon" aria-hidden="true">email</span>
          <div id="email-error" class="error-msg" aria-live="assertive"></div>
        </div>

        <div class="input-group">
          <label for="phone">Phone Number</label>
          <input
            type="tel"
            id="phone"
            name="phone"
            placeholder="+1234567890"
            autocomplete="tel"
            pattern="^\+?[1-9]\d{1,14}$"
            required
            aria-required="true"
            aria-describedby="phone-error"
            aria-invalid="false"
          />
          <span class="material-icons input-icon" aria-hidden="true">phone</span>
          <div id="phone-error" class="error-msg" aria-live="assertive"></div>
        </div>

        <div class="input-group">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="At least 8 characters"
            autocomplete="new-password"
            required
            aria-required="true"
            aria-describedby="password-error"
            aria-invalid="false"
            minlength="8"
          />
          <span class="material-icons input-icon" aria-hidden="true">lock</span>
          <div id="password-error" class="error-msg" aria-live="assertive"></div>
        </div>

        <button type="submit" aria-live="polite" aria-label="Submit signup form">Sign Up</button>
        <div class="form-footer">  
        <a href="login.php">Already register? Login here</a>
     </div>
     </form>
    </section>
  </main>

 

  <style>
    /* Screen reader only */
    .sr-only {
      position: absolute !important;
      width: 1px !important;
      height: 1px !important;
      padding: 0 !important;
      margin: -1px !important;
      overflow: hidden !important;
      clip: rect(0, 0, 0, 0) !important;
      white-space: nowrap !important;
      border: 0 !important;
    }
  </style>
</div>
 

<script>
  (() => {
    const form = document.getElementById('signup-form');
    const fields = {
      fullName: {
        input: form.fullName,
        errorElem: document.getElementById('fullName-error'),
        validate() {
          const val = this.input.value.trim();
          if (!val) return 'Full Name is required.';
          if (val.length < 3) return 'Full Name must be at least 3 characters.';
          if (val.length > 50) return 'Full Name must be less than 50 characters.';
          return '';
        }
      },
      email: {
        input: form.email,
        errorElem: document.getElementById('email-error'),
        validate() {
          const val = this.input.value.trim();
          if (!val) return 'Email is required.';
          // Simple Email Regex
          const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          if (!emailRegex.test(val)) return 'Please enter a valid email address.';
          return '';
        }
      },
      phone: {
        input: form.phone,
        errorElem: document.getElementById('phone-error'),
        validate() {
          const val = this.input.value.trim();
          if (!val) return 'Phone number is required.';
          // E.164 pattern with optional +
          const phoneRegex = /^\+?[1-9]\d{1,14}$/;
          if (!phoneRegex.test(val)) return 'Please enter a valid phone number.';
          return '';
        }
      },
      password: {
        input: form.password,
        errorElem: document.getElementById('password-error'),
        validate() {
          const val = this.input.value;
          if (!val) return 'Password is required.';
          if (val.length < 8) return 'Password must be at least 8 characters.';
          return '';
        }
      }
    };

    function validateField(field) {
      const error = field.validate();
      field.errorElem.textContent = error;
      field.input.setAttribute('aria-invalid', !!error);
      return !error;
    }

    Object.values(fields).forEach(field => {
      field.input.addEventListener('input', () => validateField(field));
      field.input.addEventListener('blur', () => validateField(field));
    });

    form.addEventListener('submit', e => {
      e.preventDefault();
      let valid = true;
      for (const key in fields) {
        if (!validateField(fields[key])) {
          valid = false;
        }
      }
      // if (valid) {
      //   // Simulate submission delay and feedback
      //   alert('Signup form submitted successfully.');
      //   form.reset();
      //   Object.values(fields).forEach(field => {
      //     field.errorElem.textContent = '';
      //     field.input.setAttribute('aria-invalid', false);
      //   });
      // } else {
      //   // Focus first invalid field
      //   for (const key in fields) {
      //     if (fields[key].input.getAttribute('aria-invalid') === 'true') {
      //       fields[key].input.focus();
      //       break;
          }
        }
      }
    });
  })();
</script>
</body>
</html>


