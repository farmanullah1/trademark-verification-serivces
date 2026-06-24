<?php
require_once __DIR__ . '/include/config.php';
$page_title = 'Contact Us | ' . WEBSITE_NAME;
$current_page = 'contact-us';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/include/head.php'; ?>
</head>
<body>
<?php include __DIR__ . '/include/header.php'; ?>

<section class="page-hero">
    <div class="container">
        <h1>Contact Us</h1>
        <p class="sub_text"><?php echo RESPONSE_TIME; ?></p>
    </div>
</section>

<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="get_in_touch shadow-lg rounded">
                    <h3>Get in Touch</h3>
                    <p>Complete the form with your trademark details and requested service. We will respond as soon as possible during business hours.</p>
                    <ul class="contact_list">
                        <li>
                            <div class="icon"><i class="fa-solid fa-building"></i></div>
                            <span><strong><?php echo LEGAL_ENTITY_NAME; ?></strong></span>
                        </li>
                        <li class="mt-3">
                            <div class="icon"><i class="fa-solid fa-phone"></i></div>
                            <a href="<?php echo PHONE_HREF; ?>"><?php echo PHONE; ?></a>
                        </li>
                        <li class="mt-3">
                            <div class="icon"><i class="fa-solid fa-envelope"></i></div>
                            <a href="<?php echo EMAIL_HREF; ?>"><?php echo EMAIL; ?></a>
                        </li>
                        <li class="mt-3">
                            <div class="icon"><i class="fa-solid fa-location-dot"></i></div>
                            <span><?php echo ADDRESS; ?></span>
                        </li>
                        <li class="mt-3">
                            <div class="icon"><i class="fa-solid fa-clock"></i></div>
                            <span><?php echo BUSINESS_HOURS; ?></span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="shadow-lg contact_form">
                    <form id="contact_us">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="floatingName" placeholder="Name" required>
                            <label for="floatingName">Full Name *</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="floatingEmail" placeholder="name@example.com" required>
                            <label for="floatingEmail">Email Address *</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="tel" class="form-control" id="floatingPhone" placeholder="Phone" required>
                            <label for="floatingPhone">Phone *</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="floatingSerial" placeholder="Serial number">
                            <label for="floatingSerial">Trademark Serial / Application Number</label>
                        </div>
                        <div class="mb-3">
                            <label for="floatingService" class="form-label">Requested Service *</label>
                            <select class="form-select" id="floatingService" required>
                                <option value="">Select a service...</option>
                                <option value="Additional Trademark Classification / Amendment">Additional Trademark Classification / Amendment ($549/class)</option>
                                <option value="Trademark Refiling">Trademark Refiling ($99 + USPTO fees)</option>
                                <option value="General Inquiry">General Inquiry</option>
                            </select>
                        </div>
                        <div class="form-floating mb-3">
                            <textarea class="form-control" placeholder="Message" id="floatingTextarea2" style="height: 120px"></textarea>
                            <label for="floatingTextarea2">Message</label>
                        </div>
                        <div class="form_btn">
                            <button type="submit" class="btn theme-btn btn-lg contact_submit">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
<?php include __DIR__ . '/include/popup-form.php'; ?>
<?php include __DIR__ . '/include/scripts.php'; ?>
</body>
</html>
