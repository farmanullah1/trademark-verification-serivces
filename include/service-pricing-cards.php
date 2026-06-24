<?php
if (!defined('WEBSITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
?>
<div class="row g-4 justify-content-center service-pricing-row">

    <!-- Card 1: Additional Classification -->
    <div class="col-lg-6 d-flex">
        <div class="svc-card reveal">
            <div class="svc-card__header">
                <div class="svc-card__icon-wrap">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <p class="svc-card__label">Additional Classification / Amendment</p>
                <div class="svc-card__price-row">
                    <span class="svc-card__price">$549</span>
                    <span class="svc-card__price-unit">per class</span>
                </div>
                <p class="svc-card__price-note">$350 USPTO fee + $199 service/prep fee per class</p>
            </div>
            <div class="svc-card__body">
                <p class="svc-card__desc">We review the existing application, identify the additional class, prepare classification wording, and provide filing-support assistance where the amendment is procedurally available.</p>
                <ul class="svc-feature-list">
                    <li><i class="fa-solid fa-circle-check"></i> Classification review for one additional class</li>
                    <li><i class="fa-solid fa-circle-check"></i> Preparation of amendment materials where available</li>
                    <li><i class="fa-solid fa-circle-check"></i> USPTO fee disclosed separately from service fee</li>
                </ul>
            </div>
            <div class="svc-card__footer">
                <a href="additional-trademark-classification" class="btn theme-btn svc-card__btn text-white">
                    Add Classification <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Card 2: Trademark Refiling (Popular) -->
    <div class="col-lg-6 d-flex">
        <div class="svc-card svc-card--featured reveal reveal-delay-1">
            <div class="svc-card__badge"><i class="fa-solid fa-star me-1"></i> Most Popular</div>
            <div class="svc-card__header">
                <div class="svc-card__icon-wrap">
                    <i class="fa-solid fa-rotate-right"></i>
                </div>
                <p class="svc-card__label">Trademark Refiling</p>
                <div class="svc-card__price-row">
                    <span class="svc-card__price">$99</span>
                    <span class="svc-card__price-unit">service fee</span>
                </div>
                <p class="svc-card__price-note">+ $350 USPTO filing fee per class &middot; One-class total: <strong>$449</strong></p>
            </div>
            <div class="svc-card__body">
                <p class="svc-card__desc">We help prepare a corrected or new trademark filing when refiling is required, including classification review and filing-support preparation.</p>
                <ul class="svc-feature-list">
                    <li><i class="fa-solid fa-circle-check"></i> Classification review and refiling preparation</li>
                    <li><i class="fa-solid fa-circle-check"></i> Support when a new application is required</li>
                    <li><i class="fa-solid fa-circle-check"></i> No guaranteed USPTO approval</li>
                </ul>
            </div>
            <div class="svc-card__footer">
                <a href="trademark-refiling" class="btn theme-btn svc-card__btn text-white">
                    Start Refiling <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

</div>
