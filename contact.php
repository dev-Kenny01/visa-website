<?php
// Contact Form Handler
$message_sent = false;
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $name = isset($_POST['name']) ? trim(htmlspecialchars($_POST['name'])) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim(htmlspecialchars($_POST['phone'])) : '';
    $service = isset($_POST['service']) ? trim(htmlspecialchars($_POST['service'])) : '';
    $file_path = '';

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    // Require name, phone, service
    elseif (empty($name) || empty($phone) || empty($service)) {
        $error = "Please fill in all required fields.";
    }
    // Handle file upload
    elseif (isset($_FILES['passport']) && $_FILES['passport']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (!in_array($_FILES['passport']['type'], $allowed_types)) {
            $error = "Only JPG, PNG, or PDF files are allowed for passport upload.";
        } elseif ($_FILES['passport']['size'] > $max_size) {
            $error = "File must be under 5MB.";
        } else {
            // Create uploads folder if not exists
            if (!is_dir('uploads')) {
                mkdir('uploads', 0755, true);
            }

            $file_name = uniqid() . '_' . basename($_FILES['passport']['name']);
            $file_path = 'uploads/' . $file_name;

            if (move_uploaded_file($_FILES['passport']['tmp_name'], $file_path)) {
                // Proceed to send email
            } else {
                $error = "Failed to upload passport document.";
            }
        }
    } else {
        $error = "Please upload your passport copy.";
    }

    // If no errors, send email
    if (empty($error)) {
        $to = "vizahelpdesk@outlook.com"; // ✅ UPDATED EMAIL
        $subject = "New Visa/Job Application from Website";
        $body = "
            New application received:\n\n
            Name: $name\n
            Email: $email\n
            Phone: $phone\n
            Service: $service\n
        ";

        // Email headers
        $headers = "From: $email" . "\r\n";
        $headers .= "Reply-To: $email" . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        // Handle attachment
        if (!empty($file_path)) {
            $boundary = md5(time());
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";

            $message = "--$boundary\r\n";
            $message .= "Content-Type: text/plain; charset=UTF-8\r\n";
            $message .= "Content-Transfer-Encoding: 7bit\r\n\n";
            $message .= $body . "\r\n";

            // Read file
            $file_content = chunk_split(base64_encode(file_get_contents($file_path)));
            $message .= "--$boundary\r\n";
            $message .= "Content-Type: " . $_FILES['passport']['type'] . "; name=\"" . basename($file_path) . "\"\r\n";
            $message .= "Content-Transfer-Encoding: base64\r\n";
            $message .= "Content-Disposition: attachment\r\n\n";
            $message .= $file_content . "\r\n";
            $message .= "--$boundary--";

            $mail_sent = mail($to, $subject, $message, $headers);
        } else {
            $mail_sent = mail($to, $subject, $body, $headers);
        }

        if ($mail_sent) {
            $message_sent = true;
            // Optional: delete file after sending if you don't want to store it
            // unlink($file_path);
        } else {
            $error = "Failed to send your application. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us – Visa Solutions Worldwide</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.6;
      color: #333;
      background-color: #f9f9f9;
    }

    a {
      text-decoration: none;
    }

    .header-content {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 1.5rem;
      max-width: 1200px;
      margin: 0 auto;
    }

    header {
      background: #d32f2f;
      color: white;
      padding: 1rem 0;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 1.4rem;
      font-weight: 700;
    }

    .logo img {
      height: 40px;
      content: url('imgs/logo.png');
    }

    .nav-menu {
      display: flex;
      list-style: none;
      gap: 1.6rem;
    }

    .nav-menu a {
      color: white;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .nav-menu a:hover {
      opacity: 0.85;
    }

    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
    }

    .hamburger div {
      width: 25px;
      height: 3px;
      background: white;
      margin: 3px;
    }

    main {
      padding: 2rem 0;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1.5rem;
    }

    .page-header {
      text-align: center;
      margin-bottom: 2.5rem;
    }

    .page-header h1 {
      color: #d32f2f;
      font-size: 2.2rem;
      margin-bottom: 0.5rem;
    }

    /* ===== Hero Section ===== */
    .hero {
      height: 400px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('imgs/contact.png') no-repeat center center;
      background-size: cover;
      padding: 2rem 1rem;
      margin-bottom: 2rem;
    }

    .hero h1 {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }

    .hero p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: 0 auto;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
    }

    .hero-hint {
      font-size: 0.95rem;
      margin-top: 0.8rem;
      color: rgba(248, 243, 243, 0.95); /* ✅ Updated to clean white */
      text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
    }

    /* ===== Contact Form ===== */
    .contact-section {
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      max-width: 700px;
      margin: 0 auto;
    }

    .form-group {
      margin-bottom: 1.2rem;
    }

    label {
      display: block;
      margin-bottom: 0.4rem;
      font-weight: 600;
      color: #444;
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 0.8rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-family: inherit;
      font-size: 1rem;
    }

    button {
      background: #d32f2f;
      color: white;
      padding: 0.9rem 1.8rem;
      border: none;
      border-radius: 6px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
    }

    button:hover {
      background: #b71c1c;
    }

    .alert {
      padding: 1rem;
      margin-bottom: 1.5rem;
      border-radius: 6px;
    }

    .alert-success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .alert-error {
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .required {
      color: #d32f2f;
    }

    footer {
      background: #fafafa;
      padding: 1.8rem 0;
      text-align: center;
      border-top: 1px solid #eee;
      margin-top: 3rem;
      color: #666;
    }

    .footer-button {
      display: inline-block;
      background: #d32f2f;
      color: white;
      padding: 0.6rem 1.2rem;
      border-radius: 6px;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.2s;
    }

    .footer-button:hover {
      background: #b71c1c;
    }

    /* ===== Mobile Hamburger ===== */
    @media (max-width: 767px) {
      .nav-menu {
        display: none !important;
      }

      .nav-menu.active {
        display: flex !important;
        flex-direction: column;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #d32f2f;
        padding: 1rem 0;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        list-style: none;
        gap: 0;
      }

      .nav-menu.active li {
        text-align: left;
        padding-left: 1.5rem;
      }

      .nav-menu.active a {
        padding: 0.8rem 0;
      }

      .hamburger {
        display: flex;
      }

      .header-content {
        justify-content: space-between;
      }

      .hero h1 {
        font-size: 2rem;
      }

      .hero p {
        font-size: 1rem;
      }

      .hero-hint {
        font-size: 0.9rem;
      }

      .contact-section {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="header-content">
      <div class="logo">
        <img src="imgs/logo.png" alt="Visa Solutions Logo">
        <span>Visa Solutions</span>
      </div>
      <div class="hamburger" id="hamburger">
        <div></div>
        <div></div>
        <div></div>
      </div>
      <ul class="nav-menu" id="nav-menu">
        <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="visa-services.html"><i class="fas fa-passport"></i> Visa Services</a></li>
        <li><a href="jobs.html"><i class="fas fa-briefcase"></i> Job Offers</a></li>
        <li><a href="success-stories.html"><i class="fas fa-star"></i> Success Stories</a></li>
        <li><a href="about.html"><i class="fas fa-info-circle"></i> About Us</a></li>
        <li><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
      </ul>
    </div>
  </header>

  <main>
    <div class="container">
      <section class="hero">
        <div>
          <h1>Contact Us</h1>
          <p>Apply for your visa or job offer – we’re here to help!</p>
          <p class="hero-hint">✅ You'll receive a confirmation email shortly after submission.</p>
        </div>
      </section>

      <section class="contact-section">
        <?php if ($message_sent): ?>
          <div class="alert alert-success">
            <h3 style="margin-top:0;">Submission Successful!</h3>
            <p>Please check your email for confirmation.</p>
            <p>Our team will reach out shortly to guide you step-by-step through the next process.</p>
            <p><strong>Remember to keep an eye on your inbox and spam folder.</strong></p>
          </div>
        <?php elseif (!empty($error)): ?>
          <div class="alert alert-error">
            <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
          </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label for="name">Full Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
          </div>

          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
          </div>

          <div class="form-group">
            <label for="phone">Phone Number <span class="required">*</span></label>
            <input type="text" id="phone" name="phone" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
          </div>

          <div class="form-group">
            <label for="service">Visa Type or Job Title <span class="required">*</span></label>
            <select id="service" name="service" required>
              <option value="">-- Select --</option>
              <!-- Visa Types -->
              <option value="Permanent Residency" <?php echo (isset($_POST['service']) && $_POST['service'] == 'Permanent Residency') ? 'selected' : ''; ?>>Permanent Residency</option>
              <option value="Student Visa" <?php echo (isset($_POST['service']) && $_POST['service'] == 'Student Visa') ? 'selected' : ''; ?>>Student Visa</option>
              <option value="Work Visa" <?php echo (isset($_POST['service']) && $_POST['service'] == 'Work Visa') ? 'selected' : ''; ?>>Work Visa</option>
              <option value="Tourist Visa" <?php echo (isset($_POST['service']) && $_POST['service'] == 'Tourist Visa') ? 'selected' : ''; ?>>Tourist / Visitor Visa</option>
              <option value="Family Visa" <?php echo (isset($_POST['service']) && $_POST['service'] == 'Family Visa') ? 'selected' : ''; ?>>Family Visa</option>
              <!-- Divider -->
              <option disabled>────────────</option>
              <!-- Job Titles -->
              <option value="Site Engineer">Site Engineer</option>
              <option value="TIG Welder">TIG Welder</option>
              <option value="Mechanical Engineer">Mechanical Engineer</option>
              <option value="Software Developer">Software Developer</option>
              <option value="AC Technician">AC Technician</option>
              <option value="HVAC Technician">HVAC Technician</option>
              <option value="Other Job Offer">Other Job Offer</option>
            </select>
          </div>

          <div class="form-group">
            <label for="passport">Upload Passport Copy <span class="required">*</span></label>
            <input type="file" id="passport" name="passport" accept=".jpg,.jpeg,.png,.pdf" required>
            <small style="color: #666;">Accepted: JPG, PNG, PDF (Max 5MB)</small>
          </div>

          <button type="submit">Submit Application</button>
        </form>
      </section>
    </div>
  </main>

  <footer>
    <div class="container">
      <!-- ✅ Updated Footer -->
      <a href="mailto:vizahelpdesk@outlook.com" class="footer-button">
        <i class="fas fa-envelope"></i> Contact Us for Inquiries
      </a>
      <p style="margin-top: 1rem;">&copy; 2025 Visa Solutions Worldwide. All rights reserved.</p>
    </div>
  </footer>

  <script>
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('nav-menu');
    hamburger.addEventListener('click', () => {
      navMenu.classList.toggle('active');
    });
  </script>

</body>
</html>