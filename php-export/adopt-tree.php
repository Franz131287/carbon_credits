<?php
/**
 * Adopt Tree - Main Page
 * Converted from Jinja2/Flask to PHP
 */
require_once 'config.php';

$page_title = t('adopt_tree.page_title');
$current_user = get_current_user();
$is_authenticated = is_authenticated();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($page_title); ?> - Creștem România Împreună</title>

  <!-- CSS Files - Adjust paths as needed -->
  <link href="<?php echo css_url('output.css'); ?>" rel="stylesheet">
  <link href="<?php echo css_url('common.css'); ?>" rel="stylesheet">
  <link href="<?php echo css_url('responsive.css'); ?>" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* ============================================
       BASE ADOPT HEADER STYLES
       ============================================ */
    .adopt-header {
      width: 100%;
      background-color: #FFFDF4;
    }

    .adopt-header-inner {
      margin: 0 117px;
      padding: 20px 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      min-height: 52px;
    }

    .adopt-header-logo img {
      height: 40px;
      width: auto;
      object-fit: contain;
    }

    .adopt-header-actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .adopt-header-btn {
      font-family: 'Geist', sans-serif;
      font-weight: 600;
      font-size: 14px;
      text-transform: uppercase;
      padding: 12px 24px;
      border-radius: 100px;
      transition: all 0.2s ease;
      text-decoration: none;
    }

    .adopt-header-btn-outline {
      color: #28282A;
      border: 1px solid #28282A;
      background: transparent;
    }

    .adopt-header-btn-outline:hover {
      background: #28282A;
      color: white;
    }

    .adopt-header-btn-primary {
      color: white;
      background: #4D9EFD;
      border: 1px solid #4D9EFD;
    }

    .adopt-header-btn-primary:hover {
      background: #3d8ee6;
    }

    /* ============================================
       ADOPT TREE - PAGE SPECIFIC STYLES
       ============================================ */

    .bg-cream {
      background-color: #FFFDF4;
    }

    .text-dark {
      color: #28282A;
    }

    .bg-brand-blue {
      background-color: #4D9EFD;
    }

    .line-div {
      width: 100%;
      height: 1px;
      background-color: #28282A;
    }

    .line-div-light {
      width: 100%;
      height: 1px;
      border-top: 1px solid #8D9AC1;
    }

    /* Hero Banner */
    .hero-banner-container {
      position: relative;
      overflow: hidden;
      background: #47B3AA;
    }

    .hero-blob {
      position: absolute;
      width: 500px;
      height: 500px;
      border-radius: 50%;
      filter: blur(80px);
      pointer-events: none;
      top: 50%;
      transform: translateY(-50%);
      animation: blobMove 12s ease-in-out infinite, blobColor 12s ease-in-out infinite;
    }

    @keyframes blobMove {
      0%, 100% { left: 70%; width: 480px; height: 480px; }
      25% { left: 40%; width: 520px; height: 520px; }
      50% { left: 5%; width: 450px; height: 450px; }
      75% { left: 40%; width: 500px; height: 500px; }
    }

    @keyframes blobColor {
      0%, 100% { background: #3FF1B9; }
      25% { background: #46B0AE; }
      50% { background: #37BFCA; }
      75% { background: #4AC599; }
    }

    /* Main wrapper containing hero + about with continuous green sidebar */
    .adopt-hero-about-wrapper {
      position: relative;
    }

    /* Green sidebar */
    .adopt-green-sidebar {
      position: absolute;
      right: 0;
      top: -40px;
      width: 464px;
      height: 553px;
      background-color: #31F995;
      border-radius: 10px 10px 0 0;
      z-index: 0;
    }

    /* Hero banner wrapper */
    .hero-banner-wrapper {
      position: relative;
      width: calc(100% - 45px - 16px);
      z-index: 2;
    }

    .hero-banner-wrapper .hero-banner-container {
      height: 320px;
    }

    /* About Section Layout */
    .about-section {
      max-width: 649px;
    }

    /* Stats grid */
    .stats-grid {
      position: absolute;
      right: 0;
      top: 0;
      display: grid;
      grid-template-columns: auto 464px;
      grid-template-rows: auto auto;
      gap: 48px 60px;
    }

    .stat-item-inline {
      white-space: nowrap;
      padding-left: 20px;
    }

    .stat-on-green {
      position: relative;
      z-index: 1;
      padding-left: 20px;
    }

    .stat-label {
      font-size: 24px;
      font-weight: 500;
      color: #28282A;
      margin-bottom: 12px;
    }

    .stat-value {
      font-size: 50px;
      font-weight: 500;
      font-family: 'Geist', sans-serif;
      color: #28282A;
    }

    .stat-unit {
      font-size: 24px;
      font-family: 'Geist', sans-serif;
      color: #28282A;
      margin-left: 8px;
    }

    .adopt-cta-link {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      font-size: 50px;
      font-weight: 500;
      font-family: 'Geist', sans-serif;
      color: #28282A;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .adopt-cta-link:hover {
      color: #4D9EFD;
    }

    /* Community Section - Feature columns */
    .community-column {
      cursor: pointer;
    }

    .community-column .progress-bar {
      height: 2px;
      background-color: rgba(141, 154, 193, 0.5);
      position: relative;
      overflow: hidden;
      margin-bottom: 32px;
    }

    .community-column .progress-bar::after {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 0%;
      background-color: #4D9EFD;
      transition: width 1.5s ease-out;
    }

    .community-column .column-title,
    .community-column .column-text {
      color: #8D9AC1;
      transition: color 0.5s ease;
    }

    .community-column.active .progress-bar::after {
      width: 100%;
    }

    .community-column.active .column-title,
    .community-column.active .column-text {
      color: #28282A;
    }

    .community-column:hover .progress-bar::after {
      width: 100%;
    }

    .community-column:hover .column-title,
    .community-column:hover .column-text {
      color: #28282A;
    }

    /* Steps Section - Cards with gradient corners */
    .step-card {
      border: 1px solid #28282A;
      border-radius: 20px;
      overflow: hidden;
      position: relative;
    }

    .step-card-header {
      display: flex;
      height: 185px;
    }

    .step-card-icon {
      width: 192px;
      background-color: #fffdf4;
      border-radius: 20px 0 0 0;
      display: flex;
      align-items: center;
      justify-content: center;
      border-right: 1px solid #28282A;
    }

    .step-card-icon img {
      width: 100px;
      height: 100px;
    }

    .step-card-gradient {
      flex: 1;
      border-radius: 0 20px 0 0;
      position: relative;
    }

    .step-card-gradient.green {
      background: linear-gradient(112.23deg, #1ece76, #40bdae);
    }

    .step-card-gradient.orange {
      background: linear-gradient(137.85deg, #db6e3c, #eadb3a);
    }

    .step-card-gradient.purple {
      background: linear-gradient(169.15deg, #7a5af0, #57b3ec);
    }

    .step-card-number {
      position: absolute;
      bottom: 20px;
      right: 20px;
      font-size: 40px;
      font-weight: 700;
      color: rgba(255, 255, 255, 0.5);
    }

    .step-card-content {
      padding: 24px;
      border-top: 1px solid #28282A;
    }

    .step-card-title {
      font-size: 24px;
      font-weight: 500;
      color: #28282A;
      margin-bottom: 16px;
    }

    .step-card-text {
      font-size: 20px;
      color: #28282A;
      text-align: justify;
      line-height: 1.6;
    }

    /* SDG Section */
    .sdg-columns-container {
      display: flex;
      gap: 32px;
      height: 700px;
      align-items: flex-end;
    }

    .sdg-column {
      cursor: pointer;
      flex: 1;
      height: 100%;
      display: flex;
      flex-direction: row;
      padding-right: 40px;
    }

    .sdg-column .sdg-number {
      color: #8D9AC1;
      transition: color 0.5s ease;
    }

    .sdg-column .sdg-column-title {
      color: #8D9AC1;
      font-weight: 500;
      transition: color 0.5s ease;
    }

    .sdg-column .sdg-column-text {
      color: #8D9AC1;
      display: none;
      transition: color 0.5s ease;
    }

    .sdg-column.active .sdg-number {
      color: var(--active-color, #41b2ac);
    }

    .sdg-column.active .sdg-column-title,
    .sdg-column.active .sdg-column-text {
      color: #28282A;
    }

    .sdg-column.active .sdg-column-text {
      display: block;
    }

    .sdg-progress-bar {
      position: relative;
      overflow: hidden;
      align-self: stretch;
    }

    .sdg-progress-bar::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 0%;
      background-color: var(--bar-color, #41b2ac);
      transition: height 1.5s ease-out;
    }

    .sdg-column.active .sdg-progress-bar::after {
      height: 100%;
    }

    .sdg-visual-wrapper {
      margin-top: auto;
      padding-top: 40px;
      display: flex;
      justify-content: flex-start;
      overflow: hidden;
      max-height: 500px;
    }

    .sdg-icon-simple {
      width: 236px;
      height: 236px;
      object-fit: contain;
      transition: width 0.5s ease-out, height 0.5s ease-out;
      flex-shrink: 0;
    }

    .sdg-column.active .sdg-icon-simple {
      width: 422px;
      height: 422px;
    }

    /* SDG Column colors */
    .sdg-column[data-color="#41b2ac"] .sdg-progress-bar::after { background-color: #41b2ac; }
    .sdg-column[data-color="#41b2ac"].active .sdg-number { color: #41b2ac; }

    .sdg-column[data-color="#db6e3c"] .sdg-progress-bar::after { background-color: #db6e3c; }
    .sdg-column[data-color="#db6e3c"].active .sdg-number { color: #db6e3c; }

    .sdg-column[data-color="#7a5af0"] .sdg-progress-bar::after { background-color: #7a5af0; }
    .sdg-column[data-color="#7a5af0"].active .sdg-number { color: #7a5af0; }

    /* FAQ Section */
    .faq-question-row {
      border-top: 1px solid #28282A;
      padding: 24px 0;
      cursor: pointer;
    }

    .faq-question-row:last-child {
      border-bottom: 1px solid #28282A;
    }

    .faq-question-row span {
      font-size: 24px;
      font-weight: 300;
      color: #28282A;
      transition: color 0.3s ease;
    }

    .faq-question-row:hover span {
      color: #4D9EFD;
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .adopt-header-inner {
        margin: 0 40px;
      }
    }

    @media (max-width: 767px) {
      .adopt-header-inner {
        margin: 0 20px;
      }

      .adopt-header-btn {
        font-size: 12px;
        padding: 10px 16px;
      }
    }
  </style>
</head>
<body class="bg-cream">

  <!-- Simplified Header for Adopt Pages -->
  <header class="adopt-header">
    <div class="adopt-header-inner">
      <!-- Logo -->
      <div class="adopt-header-logo">
        <a href="<?php echo BASE_URL; ?>">
          <img src="<?php echo asset_url('plants/logo.png'); ?>" alt="Logo">
        </a>
      </div>

      <!-- Auth Buttons -->
      <div class="adopt-header-actions">
        <?php if ($is_authenticated): ?>
          <a href="logout.php" class="adopt-header-btn adopt-header-btn-outline"><?php echo t('nav.logout'); ?></a>
        <?php else: ?>
          <a href="login.php" class="adopt-header-btn adopt-header-btn-outline">Conectează-te</a>
          <a href="login.php#register" class="adopt-header-btn adopt-header-btn-primary">Creează un cont</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- Hero Text Section -->
  <section class="bg-cream" style="padding-top: 80px; padding-bottom: 32px;">
    <div style="margin: 0 117px;">
      <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <!-- Left: Headline -->
        <div style="width: 698px;">
          <h1 style="font-size: 70px; font-weight: 500; color: #28282A; margin-bottom: 32px; font-family: 'Jost', sans-serif; line-height: 136%;">
            <?php echo t('adopt_tree.hero_title_1'); ?> <?php echo t('adopt_tree.hero_title_2'); ?>
            <span style="color: #0A8992;"><?php echo t('adopt_tree.hero_title_3'); ?></span>
          </h1>
        </div>

        <!-- Right: Description & CTA -->
        <div style="width: 581px; padding-top: 16px;">
          <p style="color: #28282A; font-size: 20px; font-weight: normal; margin-bottom: 32px; text-align: justify; font-family: 'Jost', sans-serif;">
            <?php echo t('adopt_tree.hero_description'); ?>
          </p>
          <a href="adopt-tree-checkout.php" style="background-color: #4D9EFD; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 600; border-radius: 100px; display: inline-flex; align-items: center; justify-content: center; gap: 12px; text-transform: uppercase; width: 242px; height: 52px; text-decoration: none;">
            <?php echo t('adopt_tree.cta_adopt'); ?>
            <span style="background: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
              <img src="<?php echo asset_url('Group 2292.svg'); ?>" alt="Arrow" style="width: 12px; height: 12px;">
            </span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Hero Banner + About Section with Green Sidebar -->
  <div class="adopt-hero-about-wrapper bg-cream">
    <div style="margin: 0 117px; position: relative;">
      <!-- Green sidebar -->
      <div class="adopt-green-sidebar"></div>

      <!-- Hero Banner -->
      <div class="hero-banner-wrapper" style="padding-top: 40px;">
        <div style="width: 100%; height: 320px; border-radius: 10px; overflow: hidden; position: relative;" class="hero-banner-container">
          <div class="hero-blob"></div>
        </div>
      </div>

      <!-- Spacer -->
      <div style="height: 48px;"></div>

      <!-- Divider under hero -->
      <div class="line-div" style="margin-bottom: 48px;"></div>

      <!-- About Section with Stats -->
      <div style="display: flex; position: relative; padding-bottom: 32px;">
        <!-- Left: About Text -->
        <div class="about-section">
          <span style="font-size: 24px; font-weight: 500; color: #28282A; display: block; margin-bottom: 32px;"><?php echo t('adopt_tree.about_label'); ?></span>
          <p style="font-size: 20px; color: #28282A; line-height: 1.6; text-align: justify; margin-bottom: 24px;">
            <?php echo t('adopt_tree.about_p1'); ?>
          </p>
          <p style="font-size: 20px; color: #28282A; line-height: 1.6; text-align: justify;">
            <?php echo t('adopt_tree.about_p2'); ?>
          </p>
        </div>

        <!-- Right: Stats Grid (2x2) -->
        <div class="stats-grid">
          <!-- Row 1, Col 1: Trees planted -->
          <div class="stat-item-inline">
            <p class="stat-label"><?php echo t('adopt_tree.trees_planted_label'); ?></p>
            <div>
              <span class="stat-value">21.560</span>
              <span class="stat-unit"><?php echo t('adopt_tree.trees_unit'); ?></span>
            </div>
          </div>

          <!-- Row 1, Col 2: Adopt CTA (green) -->
          <div class="stat-on-green">
            <a href="adopt-tree-checkout.php" class="adopt-cta-link">
              <?php echo t('adopt_tree.adopt_now_cta'); ?>
              <svg width="24" height="24" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 13L13 1M13 1H3M13 1V11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
          </div>

          <!-- Row 2, Col 1: CO2 absorbed -->
          <div class="stat-item-inline">
            <p class="stat-label"><?php echo t('adopt_tree.co2_label'); ?></p>
            <div>
              <span class="stat-value">~21</span>
              <span class="stat-unit">kg</span>
            </div>
          </div>

          <!-- Row 2, Col 2: Oxygen produced -->
          <div class="stat-item-inline">
            <p class="stat-label"><?php echo t('adopt_tree.oxygen_label'); ?></p>
            <div>
              <span class="stat-value">~118</span>
              <span class="stat-unit">kg</span>
            </div>
          </div>
        </div>
      </div>

      <div class="line-div" style="width: 865px; margin-top: 24px; margin-left: auto;"></div>
    </div>
  </div>

  <!-- Community Section -->
  <section class="bg-cream" style="padding: 64px 0;">
    <div style="margin: 0 117px;">
      <span style="font-size: 20px; color: #28282A; display: block; margin-bottom: 12px;"><?php echo t('adopt_tree.community_label'); ?></span>
      <h2 style="font-size: 36px; font-weight: 500; color: #28282A; font-family: 'Geist', sans-serif; margin-bottom: 48px;"><?php echo t('adopt_tree.community_title'); ?></h2>

      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 32px;" class="community-columns-container">
        <!-- Column 1 - Active -->
        <div class="community-column active">
          <div class="progress-bar"></div>
          <h3 style="font-size: 24px; font-weight: 500; margin-bottom: 16px;" class="column-title"><?php echo t('adopt_tree.benefit_1_title'); ?></h3>
          <p style="font-size: 20px; line-height: 1.6; text-align: justify;" class="column-text">
            <?php echo t('adopt_tree.benefit_1_desc'); ?>
          </p>
        </div>

        <!-- Column 2 -->
        <div class="community-column">
          <div class="progress-bar"></div>
          <h3 style="font-size: 24px; font-weight: 500; margin-bottom: 16px;" class="column-title"><?php echo t('adopt_tree.benefit_2_title'); ?></h3>
          <p style="font-size: 20px; line-height: 1.6; text-align: justify;" class="column-text">
            <?php echo t('adopt_tree.benefit_2_desc'); ?>
          </p>
        </div>

        <!-- Column 3 -->
        <div class="community-column">
          <div class="progress-bar"></div>
          <h3 style="font-size: 24px; font-weight: 500; margin-bottom: 16px;" class="column-title"><?php echo t('adopt_tree.benefit_3_title'); ?></h3>
          <p style="font-size: 20px; line-height: 1.6; text-align: justify;" class="column-text">
            <?php echo t('adopt_tree.benefit_3_desc'); ?>
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Steps Section -->
  <section class="bg-cream" style="padding: 64px 0;">
    <div style="margin: 0 117px;">
      <span style="font-size: 20px; color: #28282A; display: block; margin-bottom: 12px;"><?php echo t('adopt_tree.steps_label'); ?></span>
      <h2 style="font-size: 36px; font-weight: 500; color: #28282A; font-family: 'Geist', sans-serif; margin-bottom: 24px;"><?php echo t('adopt_tree.steps_title'); ?></h2>

      <a href="adopt-tree-checkout.php" style="background-color: #4D9EFD; color: white; font-size: 14px; font-family: 'Geist', sans-serif; font-weight: 600; border-radius: 100px; display: inline-flex; align-items: center; justify-content: center; gap: 12px; text-transform: uppercase; width: 242px; height: 52px; text-decoration: none; margin-bottom: 48px;">
        <?php echo t('adopt_tree.cta_adopt'); ?>
        <span style="background: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
          <img src="<?php echo asset_url('Group 2292.svg'); ?>" alt="Arrow" style="width: 12px; height: 12px;">
        </span>
      </a>

      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
        <!-- Step 1 -->
        <div class="step-card">
          <div class="step-card-header">
            <div class="step-card-icon">
              <img src="<?php echo asset_url('plants/planting (7) 1.svg'); ?>" alt="Location">
            </div>
            <div class="step-card-gradient green">
              <span class="step-card-number">01</span>
            </div>
          </div>
          <div class="step-card-content">
            <h4 class="step-card-title"><?php echo t('adopt_tree.step_1_title'); ?></h4>
            <p class="step-card-text"><?php echo t('adopt_tree.step_1_desc'); ?></p>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="step-card">
          <div class="step-card-header">
            <div class="step-card-icon">
              <img src="<?php echo asset_url('plants/bill 1.svg'); ?>" alt="Payment">
            </div>
            <div class="step-card-gradient orange">
              <span class="step-card-number">02</span>
            </div>
          </div>
          <div class="step-card-content">
            <h4 class="step-card-title"><?php echo t('adopt_tree.step_2_title'); ?></h4>
            <p class="step-card-text"><?php echo t('adopt_tree.step_2_desc'); ?></p>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="step-card">
          <div class="step-card-header">
            <div class="step-card-icon">
              <img src="<?php echo asset_url('plants/diploma 2 7.svg'); ?>" alt="Certificate">
            </div>
            <div class="step-card-gradient purple">
              <span class="step-card-number">03</span>
            </div>
          </div>
          <div class="step-card-content">
            <h4 class="step-card-title"><?php echo t('adopt_tree.step_3_title'); ?></h4>
            <p class="step-card-text"><?php echo t('adopt_tree.step_3_desc'); ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SDG Section -->
  <section class="bg-cream" style="padding: 64px 0;">
    <div style="margin: 0 117px;">
      <div style="display: flex; gap: 64px;">
        <!-- Left: SDG Info -->
        <div style="width: 504px;">
          <span style="font-size: 20px; color: #28282A; display: block; margin-bottom: 12px;"><?php echo t('adopt_tree.sdg_label'); ?></span>
          <h2 style="font-size: 36px; font-weight: 500; color: #28282A; font-family: 'Geist', sans-serif; margin-bottom: 24px;"><?php echo t('adopt_tree.sdg_title'); ?></h2>
          <div class="line-div-light" style="width: 250px; margin-bottom: 24px;"></div>
          <p style="font-size: 20px; color: #28282A; line-height: 1.6; text-align: justify;">
            <?php echo t('adopt_tree.sdg_description'); ?>
          </p>
        </div>

        <!-- Right: SDG Columns -->
        <div style="flex: 1;" class="sdg-columns-container">
          <!-- Column 1 - SDG 11 (Teal) -->
          <div class="sdg-column active" data-color="#41b2ac" data-sdg="11" style="display: flex;">
            <div style="width: 2px; background-color: rgba(141, 154, 193, 0.5); margin-right: 24px;" class="sdg-progress-bar"></div>
            <div style="flex: 1; display: flex; flex-direction: column;">
              <span style="font-size: 24px; font-weight: 500; margin-bottom: 8px; display: block;" class="sdg-number">01</span>
              <h3 style="font-size: 24px; margin-bottom: 16px;" class="sdg-column-title"><?php echo t('adopt_tree.sdg_11_title'); ?></h3>
              <p style="font-size: 20px; line-height: 1.6; margin-bottom: 32px; max-width: 350px;" class="sdg-column-text"><?php echo t('adopt_tree.sdg_11_desc'); ?></p>
              <div class="sdg-visual-wrapper">
                <img src="<?php echo asset_url('plants/E_PRINT_11.png'); ?>" alt="SDG 11" class="sdg-icon-simple">
              </div>
            </div>
          </div>

          <!-- Column 2 - SDG 13 (Orange) -->
          <div class="sdg-column" data-color="#db6e3c" data-sdg="13" style="display: flex;">
            <div style="width: 2px; background-color: rgba(141, 154, 193, 0.5); margin-right: 24px;" class="sdg-progress-bar"></div>
            <div style="flex: 1; display: flex; flex-direction: column;">
              <span style="font-size: 24px; font-weight: 500; margin-bottom: 8px; display: block;" class="sdg-number">02</span>
              <h3 style="font-size: 24px; margin-bottom: 16px;" class="sdg-column-title"><?php echo t('adopt_tree.sdg_13_title'); ?></h3>
              <div class="sdg-visual-wrapper">
                <img src="<?php echo asset_url('plants/E_PRINT_13.png'); ?>" alt="SDG 13" class="sdg-icon-simple">
              </div>
            </div>
          </div>

          <!-- Column 3 - SDG 15 (Purple) -->
          <div class="sdg-column" data-color="#7a5af0" data-sdg="15" style="display: flex;">
            <div style="width: 2px; background-color: rgba(141, 154, 193, 0.5); margin-right: 24px;" class="sdg-progress-bar"></div>
            <div style="flex: 1; display: flex; flex-direction: column;">
              <span style="font-size: 24px; font-weight: 500; margin-bottom: 8px; display: block;" class="sdg-number">03</span>
              <h3 style="font-size: 24px; margin-bottom: 16px;" class="sdg-column-title"><?php echo t('adopt_tree.sdg_15_title'); ?></h3>
              <div class="sdg-visual-wrapper">
                <img src="<?php echo asset_url('plants/E_PRINT_15.png'); ?>" alt="SDG 15" class="sdg-icon-simple">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section class="bg-cream" style="padding: 64px 0;">
    <div style="margin: 0 57px;">
      <div class="line-div"></div>
    </div>

    <div style="margin: 0 117px; padding-top: 64px;">
      <div style="display: flex; gap: 64px;">
        <!-- Left: FAQ Info -->
        <div style="width: 500px;">
          <span style="font-size: 20px; color: #28282A; display: block; margin-bottom: 12px;"><?php echo t('adopt_tree.faq_label'); ?></span>
          <h2 style="font-size: 36px; font-weight: 500; color: #28282A; font-family: 'Geist', sans-serif; margin-bottom: 24px;"><?php echo t('adopt_tree.faq_title'); ?></h2>
          <div class="line-div-light" style="width: 250px; margin-bottom: 24px;"></div>
          <p style="font-size: 20px; color: #28282A; line-height: 1.6; text-align: justify;">
            <?php echo t('adopt_tree.faq_description'); ?>
          </p>
        </div>

        <!-- Right: FAQ Questions -->
        <div style="flex: 1;">
          <div class="faq-question-row">
            <span><?php echo t('adopt_tree.faq_q1'); ?></span>
          </div>
          <div class="faq-question-row">
            <span><?php echo t('adopt_tree.faq_q2'); ?></span>
          </div>
          <div class="faq-question-row">
            <span><?php echo t('adopt_tree.faq_q3'); ?></span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer - Include your footer here -->
  <!-- <?php // include 'partials/footer.php'; ?> -->

  <script>
    // SDG Column functionality
    document.querySelectorAll('.sdg-column').forEach(column => {
      column.addEventListener('click', () => {
        document.querySelectorAll('.sdg-column').forEach(c => {
          c.classList.remove('active');
        });
        column.classList.add('active');
      });
    });

    // Community column hover effects
    document.querySelectorAll('.community-column').forEach(column => {
      column.addEventListener('mouseenter', () => {
        document.querySelectorAll('.community-column').forEach(c => {
          c.classList.remove('active');
        });
        column.classList.add('active');
      });
    });
  </script>

</body>
</html>
