<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>iQueue DLSP - Privacy Policy</title>
  <link rel="icon" type="image/jpeg" href="favicon.php" />
  <link rel="stylesheet" href="assets/css/landing.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body.privacy-page{
      margin:0;
      min-height:100vh;
      font-family:"Crimson Text", serif;
      font-size:16px;
      background: url('assets/images/university-entrance.png') center/cover no-repeat, #0b2b22;
    }
    .privacy-shell{
      max-width:720px;
      margin:40px auto 32px;
      background:#f6edd4;
      border-radius:32px;
      box-shadow:0 26px 60px rgba(0,0,0,0.6);
      border:1px solid rgba(0,0,0,0.2);
      padding:22px 32px 24px;
    }
    .privacy-wrapper{ position:relative; }
    .privacy-back{
      position:absolute;
      left:22px;
      top:18px;
      width:32px;
      height:32px;
      border-radius:50%;
      border:none;
      background:#e0f0e4;
      display:flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      box-shadow:0 4px 10px rgba(0,0,0,0.25);
    }
    .privacy-header{
      display:flex;
      align-items:center;
      gap:10px;
      justify-content:center;
      margin-bottom:10px;
    }
    .privacy-header-logo{
      width:40px;
      height:40px;
      border-radius:50%;
      background:url('assets/images/441281302_977585947490493_7271137553168216114_n.jpg') center/cover no-repeat;
      box-shadow:0 4px 12px rgba(0,0,0,0.25);
    }
    .privacy-header-text h1{
      margin:0;
      font-family:"Playfair Display","Times New Roman",serif;
      font-size:22px;
      color:#ffffff;
    }
    .privacy-header-text p{
      margin:2px 0 0;
      font-size:13px;
      color:#ffffff;
    }
    .privacy-title-row{
      display:flex;
      align-items:center;
      justify-content:center;
      margin:6px 0 10px;
      font-family:"Playfair Display","Times New Roman",serif;
      color:#0A3C2E;
      font-weight:700;
    }
    .privacy-title-row h2{
      margin:0;
      font-size:18px;
    }
    .privacy-content{
      max-height:480px;
      overflow-y:auto;
      font-family:"Crimson Text", serif;
      font-size:16px;
      color:#1f332d;
      line-height:1.5;
    }
    .privacy-content h3{
      margin:10px 0 4px;
      font-size:16px;
      color:#0A3C2E;
    }
    .privacy-content p{
      margin:4px 0;
      text-align:justify;
    }
    @media (max-width:768px){
      .privacy-shell{ margin:24px 12px; padding:18px 18px 20px; }
    }
  </style>
</head>
<body class="privacy-page">
  <main class="privacy-shell">
    <div class="privacy-wrapper">
      <button class="privacy-back" onclick="history.back()" aria-label="Back">&#8592;</button>
      <div class="privacy-header">
        <div class="privacy-header-logo"></div>
        <div class="privacy-header-text">
          <h1>iQueue DLSP</h1>
          <p>Dalubhasaan ng Lungsod ng San Pablo Queuing System</p>
        </div>
      </div>
      <div class="privacy-title-row">
        <h2>Privacy Policy</h2>
      </div>
    </div>

    <section class="privacy-content">
      <p>This Privacy Policy explains how Dalubhasaan ng Lungsod ng San Pablo University Registrar collects, uses, discloses, and protects your personal information when you use the Registrar Queuing System. We are committed to safeguarding your privacy in compliance with applicable laws, such as the Data Privacy Act of 2012 (Republic Act No. 10173) and other relevant data protection regulations.</p>

      <h3>1. Information We Collect</h3>
      <p>- Personal Information: Name, email, student ID, password, and other details provided during registration or queuing.</p>
      <p>- Usage Data: IP address, browser type, device information, queue interactions, and timestamps.</p>
      <p>- Automatically Collected Data: Cookies, log files, and analytics tools to improve system performance.</p>

      <p>We collect this data to manage queues, process requests, and enhance user experience.</p>

      <h3>2. How We Use Your Information</h3>
      <p>- To operate and maintain the System, including assigning queue positions and sending notifications.</p>
      <p>- To communicate with you about your requests, updates, or system changes.</p>
      <p>- To comply with legal obligations, such as record-keeping for educational or governmental purposes.</p>
      <p>- To analyze usage trends and improve the System (data is anonymized where possible).</p>

      <p>We do not sell your personal information to third parties.</p>

      <h3>3. Information Sharing and Disclosure</h3>
      <p>- With Service Providers: We may share data with trusted third-party vendors (e.g., cloud hosting providers) who assist in operating the System, bound by confidentiality agreements.</p>
      <p>- Legal Requirements: We may disclose information if required by law, court order, or to protect our rights and safety.</p>

      <h3>4. Data Security</h3>
      <p>- We implement industry-standard security measures, including authentication and access controls, to protect your data.</p>
      <p>- However, no system is 100% secure; we cannot guarantee absolute protection against breaches.</p>

      <h3>5. Data Retention</h3>
      <p>- We retain your information only as long as necessary for the purposes outlined or as required by law (e.g., academic records may be kept indefinitely).</p>
      <p>- You may request deletion of your account data, subject to legal or operational constraints.</p>

      <h3>6. Your Rights</h3>
      <p>- Access and Correction: Request a copy of your data.</p>
      <p>- Deletion: Ask for data deletion, except where retention is legally required.</p>

      <h3>7. Children's Privacy</h3>
      <p>- The System is not intended for children under 13. We do not knowingly collect data from minors without consent.</p>

      <h3>8. Changes to This Policy</h3>
      <p>- We may update this Policy periodically. We will notify you of significant changes via email or system alerts.</p>

      <p>For questions or concerns, contact [plsp.edu.ph].</p>
    </section>
  </main>
</body>
</html>
