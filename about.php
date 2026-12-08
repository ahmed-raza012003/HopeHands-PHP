<?php
session_start();
ob_start();
ob_clean();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>HopeHands - About Us</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'includes/header.php'; ?>

  <div id="main">

    <div class="section">
      <h2>About HopeHands</h2>
      <p>
        HopeHands is a community-driven charitable initiative founded with a single purpose:
        to bring hope and relief to those who need it most. We focus on two core areas &mdash;
        medical assistance for poor patients and food support for needy families.
      </p>
    </div>

    <hr>

    <div class="section">
      <h2>Why Was HopeHands Created?</h2>
      <p>
        Every day, thousands of people across our country face a painful choice &mdash; buy food or buy medicine.
        Poor patients are turned away from hospitals because they cannot pay. Children sleep hungry
        because their families cannot afford groceries.
      </p>
      <p>
        HopeHands was created because we believe this should not happen. We believe that
        every human being deserves access to basic healthcare and food, regardless of their
        financial situation. By connecting generous donors with people in genuine need,
        we can together make a meaningful difference.
      </p>
    </div>

    <hr>

    <div class="section">
      <h2>Our Mission</h2>
      <p>
        Our mission is to provide financial support to poor patients who cannot afford medical
        treatment and to ensure that needy families have access to food and basic necessities.
        We aim to collect and distribute donations in a transparent and responsible way so that
        every rupee donated reaches the people who truly need it.
      </p>
    </div>

    <hr>

    <div class="section">
      <h2>Our Vision</h2>
      <p>
        We envision a community where no one suffers from a lack of medical care or hunger.
        A community where people look out for one another and where generosity is a shared value.
        HopeHands strives to be a bridge between those who can give and those who need help.
      </p>
    </div>

    <hr>

    <div class="section">
      <h2>Our Goals</h2>
      <ul>
        <li>Raise funds to cover hospital fees, medicines, and surgeries for poor patients.</li>
        <li>Provide monthly food packages to at least 100 needy families in our community.</li>
        <li>Build trust with donors by keeping campaigns transparent and clearly labelled.</li>
        <li>Expand our reach to help patients and families in rural and underserved areas.</li>
        <li>Encourage a culture of giving by raising awareness about the struggles of those in need.</li>
      </ul>
    </div>

    <hr>

    <div class="section">
      <h2>How Do Donations Help?</h2>
      <p>Every donation made through HopeHands is used directly to support our campaigns.</p>
      <table border="1" cellpadding="8" cellspacing="0">
        <tr>
          <th>Donation Amount (PKR)</th>
          <th>What It Can Help With</th>
        </tr>
        <tr>
          <td>500</td>
          <td>Provides basic medicines for one patient for a week.</td>
        </tr>
        <tr>
          <td>1,000</td>
          <td>Covers a doctor consultation fee for a poor patient.</td>
        </tr>
        <tr>
          <td>2,500</td>
          <td>Provides a monthly food ration package for one family.</td>
        </tr>
        <tr>
          <td>5,000</td>
          <td>Covers lab tests and medicines for one month for a patient.</td>
        </tr>
        <tr>
          <td>10,000</td>
          <td>Supports a small surgical procedure or hospital admission cost.</td>
        </tr>
      </table>
      <p>No donation is too small. Even the smallest contribution adds up and helps us reach our campaign goals faster.</p>
    </div>

    <hr>

    <div class="section">
      <p>
        <a href="index.php">Back to Home Page</a> &nbsp;&nbsp;
        <a href="donate.php">Donate Now &rarr;</a>
      </p>
    </div>

  </div>

  <hr>
<?php require 'includes/footer.php'; ?>
</body>
</html>
