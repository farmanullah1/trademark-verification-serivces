<?php
require_once __DIR__ . '/include/config.php';
$page_title = WEBSITE_NAME . ' | Trademark Classification & Refiling Support';
$current_page = 'home';
?>
<!DOCTYPE html>
<html lang="en">

<head>
<?php include __DIR__ . '/include/head.php'; ?>
</head>

<body>

<?php include __DIR__ . '/include/header.php'; ?>

<section class="p-0">
    <div class="hero_section">
        <div class="container">
        <div class="row">
                <!-- Left Column: Content -->
                <div class="col-lg-7 text-center text-lg-start">
                    <span class="section-badge wow fadeInUp" data-wow-duration="0.6s">
                        <i class="fa-solid fa-file-circle-check"></i> INDEPENDENT FILING SUPPORT
                    </span>
                    <div class="d-flex align-items-center justify-content-center justify-content-lg-start gap-4 mb-4 flex-wrap flex-sm-nowrap">
                        <h1 class="wow fadeInUp mb-0 text-center text-lg-start" data-wow-duration="0.8s" style="line-height: 1.2;">
                            Independent trademark<br>
                            <span class="blue_text">classification and refiling<br>support</span>
                        </h1>
                        <div class="hero-graphic wow fadeInRight d-none d-sm-block" data-wow-duration="0.8s" style="flex-shrink: 0;">
                            <svg width="180" height="162" viewBox="0 0 200 180" xmlns="http://www.w3.org/2000/svg">
                                <!-- Rotating arrow top right -->
                                <g stroke="rgba(255,255,255,0.6)" stroke-width="1.5" fill="none" stroke-linecap="round">
                                    <path d="M 122 28 A 55 55 0 0 1 162 68" />
                                    <path d="M 156 68 L 162 68 L 162 62" stroke-width="2" />
                                </g>
                                <!-- Rotating arrow bottom left -->
                                <g stroke="rgba(255,255,255,0.6)" stroke-width="1.5" fill="none" stroke-linecap="round">
                                    <path d="M 98 135 A 55 55 0 0 1 58 95" />
                                    <path d="M 64 95 L 58 95 L 58 101" stroke-width="2" />
                                </g>
                                <!-- White Shield (Back) -->
                                <path d="M 130 45 C 145 45, 155 50, 160 55 C 160 95, 150 125, 130 140 C 110 125, 100 95, 100 55 C 105 50, 115 45, 130 45 Z" stroke="rgba(255,255,255,0.7)" stroke-width="2" fill="none" opacity="0.8" />
                                <g stroke="#ffffff" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round" opacity="0.8">
                                    <path d="M 130 115 L 130 80" />
                                    <path d="M 120 90 L 130 80 L 140 90" />
                                </g>
                                <!-- Green Shield (Front) -->
                                <path d="M 85 25 C 100 25, 110 30, 115 35 C 115 75, 105 105, 85 120 C 65 105, 55 75, 55 35 C 60 30, 70 25, 85 25 Z" stroke="#10b981" stroke-width="2.5" fill="#131926" />
                                <g stroke="#10b981" stroke-width="2" fill="none" stroke-linejoin="round">
                                    <!-- Book 1 (top) -->
                                    <path d="M 72 55 L 98 55 C 100 55, 100 62, 98 62 L 72 62 C 70 62, 70 55, 72 55 Z" />
                                    <path d="M 74 58 L 96 58" />
                                    <!-- Book 2 (middle) -->
                                    <path d="M 72 67 L 98 67 C 100 67, 100 74, 98 74 L 72 74 C 70 74, 70 67, 72 67 Z" />
                                    <path d="M 74 70 L 96 70" />
                                    <!-- Book 3 (bottom) -->
                                    <path d="M 72 79 L 98 79 C 100 79, 100 86, 98 86 L 72 86 C 70 86, 70 79, 72 79 Z" />
                                    <path d="M 74 82 L 96 82" />
                                </g>
                            </svg>
                        </div>
                    </div>
                    <p class="sub_heading wow fadeInUp text-center text-lg-start mb-0" data-wow-duration="1s" style="color: rgba(255,255,255,0.85);">
                        Support for applicants who need to correct or expand trademark classifications, amend an existing application where available, or refile when a new filing is required.
                        <br><br>
                        Trademark refiling support starts at $99 service fee plus USPTO filing fees.
                    </p>
                    <div class="hero-disclaimer-box wow fadeInUp" data-wow-duration="1.2s">
                        <ul class="disclaimer-list m-0">
                            <li>MarkCrest Law is an independent private service provider. We are not the United States Patent and Trademark Office (USPTO), not a government agency, and not affiliated with or endorsed by the USPTO.</li>
                            <li>Government fees paid for trademark filings are separate from our service/preparation fees. Trademark registration, amendment acceptance, and application outcomes are determined by the USPTO and are not guaranteed.</li>
                        </ul>
                    </div>
                </div>

                <!-- Right Column: Card -->
                <div class="col-lg-5">
                    <div class="hero-search-card wow fadeInRight" data-wow-duration="1s">
                        <h3 class="search-card-title text-center text-white mb-4" style="font-size: 1.5rem; font-weight: 700; letter-spacing: -0.01em;">
                            Start Your Free Trademark Search
                        </h3>
                        <div class="search-bar-nested">
                            <form action="" id="trademark_search" class="m-0">
                                <div class="search-input-wrapper position-relative">
                                    <i class="fa-solid fa-magnifying-glass search-icon-left text-muted"></i>
                                    <input type="text" class="form-control nested-srch srch" name="trademark_search_input" id="trademark_search_input" placeholder="Search USPTO trademark records (free)...">
                                    <button type="submit" class="btn nested-srch-btn srch-btn">
                                        <i class="fa-solid fa-magnifying-glass me-1"></i> Search
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="search-data table-responsive mt-3" style="display: none;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Trademark</th>
                                    <th>Owner</th>
                                    <th>Serial No</th>
                                    <th>Filing Date</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Disclaimer box -->
            <div class="row mt-5">
                <div class="col-12">
                    
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pricing-services-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge reveal">Our Services</span>
            <h2 class="reveal reveal-delay-1">Trademark Classification and Refiling Support</h2>
            <p class="sub_text reveal reveal-delay-2 mx-auto" style="max-width: 720px;">
                Independent support for applicants who need to correct or expand trademark classifications, amend an existing application where available, or refile a trademark application when a new filing is required.
            </p>
        </div>
        <?php include __DIR__ . '/include/service-pricing-cards.php'; ?>
    </div>
</section>

<section class="process-section">
    <div class="container">
        <div class="row g-5 align-items-stretch">
            <div class="col-lg-7">
                <div class="pe-lg-4">
                    <span class="section-badge reveal"><i class="fa-solid fa-gears me-1"></i> Workflow</span>
                    <h2 class="reveal reveal-delay-1 mb-4">Our Streamlined <span class="blue_text">Process</span></h2>
                    
                    <div class="process-grid">
                        <!-- Step 1 -->
                        <div class="process-card reveal">
                            <div class="process-card__number">01</div>
                            <div class="process-card__content">
                                <h5>Review</h5>
                                <p>You provide your trademark serial or application number along with your service details.</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="process-card reveal">
                            <div class="process-card__number">02</div>
                            <div class="process-card__content">
                                <h5>Classification Assessment</h5>
                                <p>We perform an in-depth review of classification wording and evaluate procedural options.</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="process-card reveal">
                            <div class="process-card__number">03</div>
                            <div class="process-card__content">
                                <h5>Authorization</h5>
                                <p>You confirm the requested service scope and authorize preparation work to begin.</p>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="process-card reveal">
                            <div class="process-card__number">04</div>
                            <div class="process-card__content">
                                <h5>Preparation</h5>
                                <p>We meticulously prepare all necessary amendment or refiling materials for your final review.</p>
                            </div>
                        </div>

                        <!-- Step 5 -->
                        <div class="process-card reveal">
                            <div class="process-card__number">05</div>
                            <div class="process-card__content">
                                <h5>Filing Support</h5>
                                <p>We assist with all required filing-support steps that you authorize on your behalf.</p>
                            </div>
                        </div>

                        <!-- Step 6 -->
                        <div class="process-card reveal">
                            <div class="process-card__number">06</div>
                            <div class="process-card__content">
                                <h5>Delivery</h5>
                                <p>You receive all finished prepared materials and submission confirmations instantly by email.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-3 rounded bg-light border-start border-success border-3">
                        <p class="mb-0 text-muted-small" style="font-size: 0.85rem; line-height: 1.5;">
                            <i class="fa-solid fa-circle-info text-success me-1"></i> Federal registration may provide legal benefits, but registration and amendment outcomes are determined by the USPTO and are not guaranteed.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-flex">
                <div class="info-card-upgraded w-100 reveal reveal-delay-2">
                    <div class="info-card-upgraded__header">
                        <div class="info-card-upgraded__icon"><i class="fa-solid fa-list-check"></i></div>
                        <h4>What you will need</h4>
                        <p>Have these ready before we begin preparation:</p>
                    </div>
                    <div class="info-card-upgraded__body">
                        <ul class="need-list">
                            <li>
                                <div class="need-list__check"><i class="fa-solid fa-check"></i></div>
                                <span>Trademark serial or application number</span>
                            </li>
                            <li>
                                <div class="need-list__check"><i class="fa-solid fa-check"></i></div>
                                <span>Applicant name and contact information</span>
                            </li>
                            <li>
                                <div class="need-list__check"><i class="fa-solid fa-check"></i></div>
                                <span>Detailed description of goods or services</span>
                            </li>
                            <li>
                                <div class="need-list__check"><i class="fa-solid fa-check"></i></div>
                                <span>Authorization to proceed with selected services</span>
                            </li>
                        </ul>
                    </div>
                    <div class="info-card-upgraded__footer text-center">
                        <a href="contact-us" class="btn theme-btn w-100 py-3">Contact Us to Get Started <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="faq">
    <div class="container">
        <div class="faq_sec">
            <div class="row">
                <div class="col-12 my-3 text-center">
                    <span class="section-badge reveal">FAQ</span>
                    <h3 class="heading reveal reveal-delay-1">Frequently Asked Questions</h3>
                </div>
                <div class="col-12">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    What services do you offer?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="faqOne" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    We provide two services: (1) Additional Trademark Classification / Amendment support at $549 per class ($350 USPTO filing fee + $199 service/preparation fee), and (2) Trademark Refiling support at $99 service fee plus $350 USPTO filing fee per class (one-class total $449).
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Are you the USPTO or a government agency?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="faqTwo" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    No. <?php echo SITE_DISCLAIMER; ?>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Do you guarantee trademark registration or approval?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="faqThree" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    No. We do not guarantee registration, approval, examination outcomes, refusal avoidance, or deadline acceptance. All outcomes are determined by the USPTO. You are responsible for providing truthful information and reviewing materials before submission.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    What is the difference between your service fee and USPTO fees?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="faqFour" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    USPTO filing fees are government fees paid for trademark filings. Our service/preparation fees cover document preparation, classification review, and filing-support assistance. These fees are disclosed separately on each service page and at checkout.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="similar_search_content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2>Need help with <span class="blue_text">classification or refiling</span>?</h2>
                    <p class="sub_text mb-0">Contact us with your trademark serial number and requested service. <?php echo RESPONSE_TIME; ?></p>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <a href="contact-us" class="btn btn-lg theme-btn">Contact Us</a>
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
