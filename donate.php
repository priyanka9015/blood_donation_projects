<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
<style>

  /* =========================
   DONATION FORM SECTION
/* ========================= */
/* =========================
   RESPONSIVE DONATION FORM
========================= */

#donate {
  padding: 60px 8%;
  background: #f4f6f9;
}

.form-card {
  max-width: 1000px;
  margin: auto;
  background: #fff;
  padding: 40px;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.form-card h1 {
  text-align: center;
  margin-bottom: 15px;
  color: #c40000;
}

.description {
  text-align: center;
  margin-bottom: 30px;
  font-size: 14px;
  color: #666;
}

/* =========================
   AUTO RESPONSIVE GRID
========================= */

.blood-donation-form {
  display: grid;

  /* Automatically adjusts columns */
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));

  gap: 20px;
}

/* Each input wrapper */
.blood-donation-form div {
  display: flex;
  flex-direction: column;
}

/* Full width fields always 100% */
.full-width {
  grid-column: 1 / -1;
}

/* =========================
   INPUT STYLE
========================= */

label {
  margin-bottom: 6px;
  font-weight: 600;
  font-size: 14px;
}

input,
select,
textarea {
  padding: 12px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 14px;
  transition: 0.3s ease;
  width: 100%;
}

input:focus,
select:focus,
textarea:focus {
  border-color: #c40000;
  outline: none;
  box-shadow: 0 0 0 2px rgba(196,0,0,0.1);
}

textarea {
  resize: vertical;
}

/* Button full width */
.submit-btn {
  grid-column: 1 / -1;
  padding: 14px;
  border: none;
  border-radius: 6px;
  background: #c40000;
  color: #fff;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s;
}

.submit-btn:hover {
  background: #a00000;
}


</style>
</head>
<body>
    <?php include 'menu.php';?>
  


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









   
</body>
</html>