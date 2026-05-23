<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />

    <link rel="stylesheet" href="donatestyle.css">

    
</head>
<body>
  <?php include 'menu.php';?>
<main>
  <section class="hero" id="home">
    <div class="hero-content">
      <h2>Donate Blood, Save Lives</h2>
      <p>Your one donation can save up to three lives. Join the movement and become a hero today!</p>
      <button class="btn-cta" id="learnMoreBtn">Learn More</button>
    </div>
    <div class="hero-img">
      <img src="pic/Blood main.png" alt="Blood donation" />
    </div>
  </section>

  <section class="info" id="why-donate">
    <h3>Why Donate Blood?</h3>
    <div class="info-content">
      <div class="info-card">
        <img src="pic/heart icon.png" alt="Heart icon" />
        <p>Blood donation helps patients needing surgeries, cancer treatment, trauma care, and chronic illnesses.</p>
      </div>
      <div class="info-card">
        <img src="pic/community.png" alt="Community icon" />
        <p>It creates a healthy community bond and ensures safe blood availability for those in need.</p>
      </div>
      <div class="info-card">
        <img src="pic/help.png" alt="Help icon" />
        <p>It's a simple, safe act that can literally save lives and is easy to do at donation centers.</p>
      </div>
    </div>
  </section>

  <section class="info" id="how-to-donate">
    <h3>How to Donate Blood</h3>
    <div class="info-content">
      <div class="info-card">
        <img src="https://img.icons8.com/ios-filled/64/000000/checklist.png" alt="Checklist icon" />
        <p>Ensure you are eligible: Healthy, 17-65 years old, weigh at least 110 lbs.</p>
      </div>
      <div class="info-card">
        <img src="https://img.icons8.com/ios-filled/64/000000/appointment-reminders.png" alt="Appointment icon" />
        <p>Schedule an appointment at your local blood donation center.</p>
      </div>
      <div class="info-card">
        <img src="pic/blood-donation.png" alt="Donation icon" />
        <p>On donation day, stay hydrated, bring ID, and follow staff instructions for a safe donation.</p>
      </div>
    </div>
  </section>

  <section class="info" id="benefits">
    <h3>Benefits of Donating Blood</h3>
    <div class="info-content">
      <div class="info-card">
        <img src="https://img.icons8.com/ios-filled/64/000000/heart-health.png" alt="Heart health icon" />
        <p>Helps reduce risk of heart disease by improving blood flow and oxygen levels.</p>
      </div>
      <div class="info-card">
        <img src="pic/community2.png" alt="Community icon" />
        <p>Promotes a sense of community and saves lives together with countless donors worldwide.</p>
      </div>
      <div class="info-card">
        <img src="pic/checked.png" alt="Check mark icon" />
        <p>Free health check-up before donation helps to monitor your health regularly.</p>
      </div>
    </div>
  </section>

  <section class="gallery" id="gallery">
    <h3>Blood Donation Gallery</h3>
    <div class="gallery-grid">
      
      <div class="gallery-item">
        <img src="pic/blood bg.jpg" alt="Close-up of blood bag" />
      </div>
      <div class="gallery-item">
        <img src="https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?auto=format&fit=crop&w=600&q=80" alt="Blood donation hand" />
      </div>
      <div class="gallery-item">
        <img src="pic/th.jpg" alt="Medical professional preparing for donation" />
      </div>
    </div>
  </section>

</main>
    <section id="donate">
      
  <div class="app" role="main">
    <main class="content-area" tabindex="-1">
      <div class="form-card" role="form" aria-labelledby="form-title" aria-describedby="form-desc">
        <h1 id="form-title">Blood Donation Form</h1>
        <p id="form-desc" class="description">Please fill out the form below to register as a blood donor. All fields marked with <abbr title="required">*</abbr> are mandatory.</p>
        <form id="donationForm" class="blood-donation-form" novalidate  method="post" action="donor.php">
          <div>
            <label for="fullName">Full Name <abbr title="required">*</abbr></label>
            <input type="text" id="fullName" name="fullName" placeholder="John Doe" required aria-required="true" autocomplete="name" aria-describedby="fullNameError" />
            <div id="fullNameError" class="error-message" aria-live="polite"></div>
          </div>

          <div>
            <label for="email">Email Address <abbr title="required">*</abbr></label>
            <input type="email" id="email" name="email" placeholder="john@example.com" required aria-required="true" autocomplete="email" aria-describedby="emailError" />
            <div id="emailError" class="error-message" aria-live="polite"></div>
          </div>

          <div>
            <label for="phone">Phone Number <abbr title="required">*</abbr></label>
            <input type="tel" id="phone" name="phone" placeholder="+1 234 567 8900" required aria-required="true" autocomplete="tel" pattern="^\+?[0-9\s\-]{7,15}$" aria-describedby="phoneError" />
            <div id="phoneError" class="error-message" aria-live="polite"></div>
          </div>

          <div>
            <label for="blood_type">Blood Type <abbr title="required">*</abbr></label>
            <select id="blood_type" name="blood_type" required aria-required="true" aria-describedby="blood_typeError">
              <option value="" disabled selected>Select your blood type</option>
              <option value="A+">A+</option>
              <option value="A-">A-</option>
              <option value="B+">B+</option>
              <option value="B-">B-</option>
              <option value="AB+">AB+</option>
              <option value="AB-">AB-</option>
              <option value="O+">O+</option>
              <option value="O-">O-</option>
            </select>
            <div id="blood_typeError" class="error-message" aria-live="polite"></div>
          </div>

          <div>
            <label for="donationDate">Date of Last Donation</label>
            <input type="date" id="donationDate" name="lastDonation" max="" aria-describedby="donationDateError" />
            <div id="donationDateError" class="error-message" aria-live="polite"></div>
          </div>

          <div class="full-width">
            <label for="location">Donation Location <abbr title="required">*</abbr></label>
            <input type="text" id="location" name="location" placeholder="City, Hospital, or Blood Drive" required aria-required="true" autocomplete="off" aria-describedby="locationError" />
            <div id="locationError" class="error-message" aria-live="polite"></div>
          </div>

          <div class="full-width">
            <label for="notes">Additional Notes</label>
            <textarea id="notes" name="notes" placeholder="Any health considerations or comments" rows="4" aria-describedby="notesError"></textarea>
            <div id="notesError" class="error-message" aria-live="polite"></div>
          </div>

          <button type="submit" class="submit-btn" aria-live="polite" aria-busy="false" aria-label="Submit blood donation form">
            <span class="material-icons" aria-hidden="true">send</span> Submit
          </button>
        </form>
      </div>
    </main>
  </div>

  <div id="toast-container" role="alert" aria-live="assertive" aria-atomic="true"></div>
      <?php include 'footer.php'?>

</body>
</html>