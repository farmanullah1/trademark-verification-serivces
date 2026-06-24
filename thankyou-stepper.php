<?php require_once __DIR__ . '/include/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" />
  <title>Thank You | MarkCrest Law</title>
  <meta name="description"
    content="We specialize in trademark search, trademark monitoring, copyright filing, and management services. TEAS (Trademark Electronic Application System) at USPTO Partner with us to protect your intellectual property.">

  <link rel="icon" type="image/png" href="<?php echo htmlspecialchars(FAVICON_PATH, ENT_QUOTES, 'UTF-8'); ?>">
  <link rel="apple-touch-icon" href="<?php echo htmlspecialchars(FAVICON_PATH, ENT_QUOTES, 'UTF-8'); ?>">
<style>
    * {
      box-sizing: border-box;
      /* outline:1px solid ;*/
    }

    body {
      background: #ffffff;
      background: linear-gradient(to bottom, #ffffff 0%, #e1e8ed 100%);
      filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffffff', endColorstr='#e1e8ed', GradientType=0);
      height: 100%;
      margin: 0;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }

    .wrapper-1 {
      width: 100%;
      height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .wrapper-2 {
      padding: 30px;
      text-align: center;
    }

    h1 {
      font-family: "Kaushan Script", cursive;
      font-size: 4em;
      letter-spacing: 3px;
      color: #f59e0b;
      margin: 0;
      margin-bottom: 20px;
    }

    .wrapper-2 p {
      margin: 17px;
      font-size: 1.5em;
      color: #000000e0;
      font-family: "Source Sans Pro", sans-serif;
      text-align: justify;
    }

    .go-home {
      text-decoration: none;
      color: #fff;
      background: #f59e0b;
      border: none;
      padding: 10px 50px;
      margin: 30px 0;
      border-radius: 30px;
      text-transform: capitalize;
      box-shadow: 0 10px 16px 1px rgba(174, 199, 251, 1);
    }

    .footer-like {
      margin-top: auto;
      background: #d7e6fe;
      padding: 6px;
      text-align: center;
    }

    .footer-like p {
      margin: 0;
      padding: 4px;
      color: #f59e0b;
      font-family: "Source Sans Pro", sans-serif;
      letter-spacing: 1px;
    }

    .footer-like p a {
      text-decoration: none;
      color: #f59e0b;
      font-weight: 600;
    }

    @media (min-width: 360px) {
      h1 {
        font-size: 4.5em;
      }

      .go-home {
        margin-bottom: 20px;
      }

    }

    @media (min-width: 600px) {
      .content {
        max-width: 1000px;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        height: 100vh;
        align-items: center;
      }

      .wrapper-1 {
        height: initial;
        max-width: 620px;
        margin: 0 auto;
        margin-top: 50px;
        box-shadow: 4px 8px 40px 8px rgba(88, 146, 255, 0.2);
      }
    }

    @media screen and (max-width: 768px) {
      .wrapper-2 p {
        margin: 17px;
        font-size: 1.5em;
        color: #000000e0;
        font-family: "Source Sans Pro", sans-serif;
        text-align: justify;
      }
    }
  </style>
 
</head>

<body>
  <div class="content">
    <div class="wrapper-1">
      <div class="wrapper-2">
        <h1>Thank You!</h1>
        <p>
          We greatly appreciate your TradeMark Application submission to MarkCrest Law. Your information has been
          successfully received.
          Our legal team will now carefully review the details you provided and will revert back to you in 24 hours, via
          Email, Phone or Text.
        </p>
        <p>
          Please check your Email Spam Folder incase you <strong> DO NOT FIND OUR EMAIL IN YOUR INBOX</strong>. 
        </p>
        <p id="redirectMessage">
          Thank you for choosing MarkCrest Law. We look forward to helping you protect your brand and achieve your business goals.
          <!-- <span id="countdown" style="color: red;">5</span> seconds. No further action is needed. -->
        </p>
        <a class="go-home" href="./">Go back to homepage</a>
      </div>
    </div>
  </div>



  <!-- <script>
    // Function to start the countdown and redirect
    function startCountdown() {
      var countdown = 5; // Set the initial countdown time
      var countdownDisplay = document.getElementById("countdown");
      var redirectMessage = document.getElementById("redirectMessage");

      var countdownInterval = setInterval(function () {
        countdown--;
        countdownDisplay.innerText = countdown;

        if (countdown <= 0) {
          clearInterval(countdownInterval);
          redirectMessage.style.display = "none"; // Hide the countdown message
          window.location.href = "/"; // Redirect to the homepage
        }
      }, 1000); // Update countdown every second
    }

    // Start the countdown when the page loads
    window.onload = startCountdown;
  </script> -->
<link href="https://fonts.googleapis.com/css?family=Kaushan+Script|Source+Sans+Pro" rel="stylesheet" />

</body>

</html>
