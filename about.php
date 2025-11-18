<?php
session_start();
include 'navibar.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - KVD Watches</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f4f6f9; font-family: Arial, sans-serif; }
    .about-section {
      background: #fff;
      padding: 60px 20px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      margin-top: 40px;
    }
    .about-section h1 {
      font-size: 2.5rem;
      font-weight: bold;
      color: #222;
    }
    .about-section p {
      font-size: 1.1rem;
      color: #555;
      line-height: 1.7;
    }
    .mission-box {
      background: #f8f9fa;
      border-radius: 10px;
      padding: 25px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      margin-top: 30px;
    }
    .mission-box h3 {
      color: #198754;
    }
  </style>
</head>
<body>

<div class="container about-section">
  <h1 class="text-center mb-4">About KVD Watches ⌚</h1>
  <p>
    Welcome to <strong>KVD Watches</strong>, your trusted destination for premium luxury watches. 
    We believe that a watch is not just a timepiece, but a statement of elegance, style, and success.
  </p>
  <p>
    Since our inception, we have been passionate about bringing you the finest collection of 
    international and Indian watch brands, ensuring authenticity, style, and top-class service.
  </p>

  <div class="row text-center mt-5">
    <div class="col-md-4 mission-box">
      <h3>Our Mission</h3>
      <p>To deliver luxury and style to every wrist with authentic, world-class timepieces.</p>
    </div>
    <div class="col-md-4 mission-box">
      <h3>Our Vision</h3>
      <p>To be India’s most trusted luxury watch destination, offering excellence in every tick.</p>
    </div>
    <div class="col-md-4 mission-box">
      <h3>Our Values</h3>
      <p>Authenticity, Integrity, Customer-first service, and a Passion for craftsmanship.</p>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
