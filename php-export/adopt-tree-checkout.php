<?php
/**
 * Adopt Tree Checkout - Page
 * Converted from Jinja2/Flask to PHP
 */
require_once 'config.php';

$page_title = 'Checkout - Adopt a Tree';
$current_user = get_current_user();
$is_authenticated = is_authenticated();
$planting_projects = get_planting_projects(true); // Only future projects
$first_project = !empty($planting_projects) ? array_values($planting_projects)[0] : null;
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
       BASE STYLES
       ============================================ */
    .bg-cream {
      background-color: #FFFDF4;
    }

    .text-dark {
      color: #28282A;
    }

    /* ============================================
       ADOPT HEADER STYLES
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
       ADOPT TREE CHECKOUT - PAGE SPECIFIC STYLES
       ============================================ */

    /* Section 1: Checkout options + Sidebar (2 columns) */
    .checkout-section-1 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      min-height: auto;
    }

    .checkout-left-col {
      padding: 48px 60px 48px 117px;
    }

    .checkout-right-col {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding: 48px 117px 48px 60px;
    }

    /* Section divider */
    .section-divider {
      margin: 0 117px;
      border: none;
      border-top: 1px solid #28282A;
    }

    .section-divider:last-child {
      margin-bottom: 60px;
    }

    /* Section 2: Payment form + Summary (2 columns) */
    .checkout-section-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      padding: 48px 117px;
      gap: 60px;
    }

    /* Step styling */
    .step-title {
      font-size: 20px;
      font-weight: 500;
      color: #28282A;
      margin-bottom: 16px;
      display: flex;
      align-items: flex-start;
      gap: 12px;
    }

    .step-number {
      font-size: 20px;
      font-weight: 500;
      color: #28282A;
      min-width: 24px;
    }

    .step-text {
      flex: 1;
    }

    .step-content {
      margin-left: 36px;
    }

    /* Tree inputs */
    .tree-inputs {
      display: flex;
      gap: 40px;
      margin-bottom: 40px;
    }

    .tree-field {
      flex: 1;
      max-width: 250px;
    }

    .tree-label {
      font-size: 14px;
      color: #666;
      margin-bottom: 8px;
      display: block;
    }

    .tree-input {
      width: 100%;
      padding: 16px 0;
      border: none;
      border-bottom: 1px solid #28282A;
      font-size: 24px;
      font-family: 'Jost', sans-serif;
      background: transparent;
      outline: none;
    }

    /* Frequency buttons */
    .frequency-buttons {
      display: flex;
      flex-direction: row;
      gap: 16px;
      margin-bottom: 40px;
    }

    .frequency-btn {
      width: 288px;
      height: 47px;
      border-radius: 10px;
      border: 1px solid #E5E5E5;
      font-size: 16px;
      font-family: 'Jost', sans-serif;
      background: transparent;
      cursor: pointer;
      transition: all 0.2s;
    }

    .frequency-btn:hover {
      border-color: #28282A;
    }

    .frequency-btn.active {
      background-color: #4D9EFD;
      border-color: #4D9EFD;
      color: white;
    }

    /* Project card */
    .project-card {
      border: 1px solid #28282A;
      border-radius: 10px;
      padding: 24px;
      display: flex;
      gap: 20px;
      max-width: 500px;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .project-card:hover {
      border-color: #4D9EFD;
    }

    .project-card-image {
      width: 200px;
      height: 130px;
      border-radius: 8px;
      object-fit: cover;
    }

    .project-card-info {
      flex: 1;
    }

    .project-card-title {
      font-size: 14px;
      font-weight: 600;
      text-transform: uppercase;
      color: #28282A;
      margin-bottom: 8px;
    }

    .project-card-price {
      font-size: 14px;
      color: #28282A;
    }

    .project-card-price span {
      color: #4D9EFD;
      font-weight: 600;
    }

    .project-card-selected-name {
      font-size: 12px;
      color: #8D9AC1;
      margin-top: 4px;
    }

    /* Sidebar wrapper */
    .checkout-sidebar-wrapper {
      width: 400px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    /* Green sidebar */
    .checkout-sidebar {
      background-color: #31F995;
      border-radius: 0 0 10px 10px;
      padding: 40px;
      padding-top: 60px;
      position: relative;
      overflow: visible;
      height: 500px;
      box-sizing: border-box;
    }

    /* Zigzag top edge */
    .checkout-sidebar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 24px;
      background:
        linear-gradient(135deg, #FFFDF4 50%, transparent 50%) 0 0 / 24px 24px,
        linear-gradient(-135deg, #FFFDF4 50%, transparent 50%) 0 0 / 24px 24px;
      background-position: 0 0;
    }

    .offset-title {
      font-size: 40px;
      font-weight: 500;
      color: #28282A;
      line-height: 1.2;
      margin-bottom: 40px;
    }

    .credit-label {
      font-size: 18px;
      color: #28282A;
      margin-bottom: 8px;
    }

    .credit-price {
      font-size: 48px;
      font-weight: 500;
      color: #28282A;
    }

    .credit-price span {
      font-size: 20px;
      font-weight: 400;
    }

    /* Certificate note */
    .sidebar-note {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 20px;
      background-color: #FFFDF4;
      border: 1px solid #E5E5E5;
      border-radius: 10px;
      font-size: 14px;
      color: #28282A;
    }

    .sidebar-note img {
      width: 24px;
      height: 24px;
      flex-shrink: 0;
      filter: brightness(0);
    }

    /* Account & Payment section */
    .account-section {
      max-width: 600px;
    }

    .form-section-title {
      font-size: 20px;
      font-weight: 600;
      color: #28282A;
      margin-bottom: 24px;
    }

    .account-field {
      margin-bottom: 24px;
    }

    .account-value {
      font-size: 16px;
      color: #28282A;
      padding: 12px 0;
      border-bottom: 1px solid #E5E5E5;
    }

    /* Payment methods */
    .payment-options {
      display: flex;
      flex-direction: column;
      gap: 16px;
      margin-bottom: 32px;
    }

    .payment-option {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 16px;
      border: 1px solid #E5E5E5;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.2s;
    }

    .payment-option:hover {
      border-color: #28282A;
    }

    .payment-option.active {
      border-color: #4D9EFD;
      border-width: 2px;
    }

    .payment-option-icon {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .payment-option-icon img {
      max-width: 100%;
      max-height: 100%;
    }

    .payment-option-details {
      flex: 1;
    }

    .payment-option-title {
      font-size: 14px;
      font-weight: 500;
      color: #28282A;
    }

    .payment-option-logos {
      display: flex;
      gap: 8px;
      margin-top: 4px;
    }

    .payment-option-logos img {
      height: 16px;
    }

    .payment-checkbox {
      width: 24px;
      height: 24px;
      border: 2px solid #E5E5E5;
      border-radius: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .payment-option.active .payment-checkbox {
      background-color: #4D9EFD;
      border-color: #4D9EFD;
    }

    .payment-option.active .payment-checkbox::after {
      content: '';
      width: 8px;
      height: 12px;
      border: solid white;
      border-width: 0 2px 2px 0;
      transform: rotate(45deg);
      margin-bottom: 4px;
    }

    /* Card form fields */
    .card-field {
      margin-bottom: 20px;
    }

    .card-field-label {
      font-size: 14px;
      color: #666;
      margin-bottom: 8px;
      display: block;
    }

    .card-field-input {
      width: 100%;
      padding: 12px 0;
      border: none;
      border-bottom: 1px solid #E5E5E5;
      font-size: 16px;
      font-family: 'Jost', sans-serif;
      background: transparent;
      outline: none;
    }

    .card-field-row {
      display: flex;
      gap: 24px;
    }

    .card-field-row .card-field {
      flex: 1;
    }

    /* Confirm button */
    .confirm-btn {
      width: 100%;
      padding: 18px;
      background-color: #4D9EFD;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 600;
      font-family: 'Jost', sans-serif;
      color: white;
      cursor: pointer;
      transition: all 0.2s;
      margin-top: 20px;
    }

    .confirm-btn:hover {
      background-color: #3d8ee6;
    }

    /* Summary section */
    .summary-title {
      font-size: 20px;
      font-weight: 600;
      color: #28282A;
      margin-bottom: 24px;
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      padding: 12px 0;
      font-size: 16px;
      color: #28282A;
    }

    .summary-row.total {
      font-weight: 600;
      border-top: 1px solid #E5E5E5;
      margin-top: 16px;
      padding-top: 16px;
    }

    .summary-row-label {
      color: #666;
    }

    .summary-row-sub {
      font-size: 14px;
      color: #666;
    }

    /* Discount code */
    .discount-input-wrapper {
      display: flex;
      gap: 12px;
      margin-top: 24px;
      margin-bottom: 16px;
    }

    .discount-input {
      flex: 1;
      padding: 12px 16px;
      border: 1px solid #E5E5E5;
      border-radius: 8px;
      font-size: 16px;
      font-family: 'Jost', sans-serif;
      outline: none;
    }

    .discount-btn {
      width: 201px;
      height: 47px;
      background-color: #4D9EFD;
      color: white;
      border: none;
      border-radius: 100px;
      font-size: 14px;
      font-weight: 500;
      font-family: 'Jost', sans-serif;
      cursor: pointer;
      transition: all 0.2s;
    }

    .discount-btn:hover {
      background-color: #3d8ee6;
    }

    .discount-success {
      display: none;
      align-items: center;
      gap: 12px;
      padding: 16px;
      background-color: #31F995;
      border-radius: 8px;
      font-size: 14px;
      color: #28282A;
    }

    .discount-success.active {
      display: flex;
    }

    .discount-success img {
      width: 24px;
      height: 24px;
    }

    /* Project Selection Modal */
    .project-modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.5);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 1000;
    }

    .project-modal-overlay.active {
      display: flex;
    }

    .project-modal {
      background-color: #FFFDF4;
      border-radius: 20px;
      width: 500px;
      max-width: 90vw;
      max-height: 90vh;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      position: relative;
    }

    .project-modal-image {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .project-modal-content {
      padding: 32px;
    }

    .project-modal-header {
      font-size: 14px;
      font-weight: 600;
      text-transform: uppercase;
      color: #28282A;
      margin-bottom: 16px;
    }

    .project-modal-price {
      font-size: 16px;
      color: #28282A;
      margin-bottom: 24px;
    }

    .project-modal-price span {
      color: #4D9EFD;
      font-weight: 600;
    }

    .project-list {
      display: flex;
      flex-direction: column;
      gap: 0;
    }

    .project-item {
      display: flex;
      align-items: flex-start;
      padding: 16px 0;
      cursor: pointer;
      border-left: 3px solid transparent;
      padding-left: 16px;
      margin-left: -16px;
      transition: all 0.2s ease;
    }

    .project-item:hover {
      background-color: rgba(77, 158, 253, 0.05);
    }

    .project-item.selected {
      border-left-color: #4D9EFD;
      background-color: rgba(77, 158, 253, 0.1);
    }

    .project-item-info {
      flex: 1;
    }

    .project-item-title {
      font-size: 16px;
      font-weight: 500;
      color: #28282A;
      margin-bottom: 4px;
    }

    .project-item-date {
      font-size: 14px;
      color: #8D9AC1;
    }

    .project-item-indicator {
      width: 4px;
      height: 60px;
      background-color: transparent;
      border-radius: 2px;
      margin-left: 16px;
      transition: background-color 0.2s ease;
    }

    .project-item.selected .project-item-indicator {
      background-color: #4D9EFD;
    }

    .project-modal-btn {
      position: absolute;
      bottom: 24px;
      right: 24px;
      width: 50px;
      height: 50px;
      background-color: #4D9EFD;
      border: none;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s ease;
    }

    .project-modal-btn:hover {
      background-color: #3d8ee6;
      transform: scale(1.05);
    }

    .project-modal-btn svg {
      width: 20px;
      height: 20px;
      color: white;
    }

    /* ============================================
       RESPONSIVE STYLES
       ============================================ */

    @media (max-width: 1440px) {
      .checkout-left-col {
        padding: 50px;
      }

      .checkout-right-col {
        padding: 50px;
      }

      .checkout-section-2 {
        padding: 50px;
      }

      .section-divider {
        margin: 0 50px;
      }

      .checkout-sidebar {
        padding: 40px 30px;
        padding-top: 60px;
      }

      .offset-title {
        font-size: 36px;
      }

      .credit-price {
        font-size: 42px;
      }
    }

    @media (max-width: 1024px) {
      .adopt-header-inner {
        margin: 0 40px;
      }

      .checkout-section-1 {
        grid-template-columns: 1fr;
      }

      .checkout-left-col {
        padding: 40px;
      }

      .checkout-right-col {
        padding: 40px;
        order: -1;
      }

      .checkout-sidebar-wrapper {
        width: 100%;
        max-width: 500px;
      }

      .checkout-sidebar {
        height: auto;
        min-height: 300px;
      }

      .checkout-section-2 {
        grid-template-columns: 1fr;
        padding: 40px;
        gap: 40px;
      }

      .section-divider {
        margin: 0 40px;
      }

      .account-section {
        max-width: 100%;
      }

      .frequency-buttons {
        flex-wrap: wrap;
      }

      .frequency-btn {
        width: calc(50% - 8px);
      }

      .project-card {
        max-width: 100%;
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

      .checkout-left-col {
        padding: 20px;
      }

      .checkout-right-col {
        padding: 20px;
      }

      .checkout-section-2 {
        padding: 20px;
      }

      .section-divider {
        margin: 0 20px;
      }

      .offset-title {
        font-size: 28px;
      }

      .credit-price {
        font-size: 36px;
      }

      .tree-inputs {
        flex-direction: column;
        gap: 20px;
      }

      .tree-field {
        max-width: 100%;
      }

      .frequency-buttons {
        flex-direction: column;
      }

      .frequency-btn {
        width: 100%;
      }

      .project-card {
        flex-direction: column;
      }

      .project-card-image {
        width: 100%;
        height: 150px;
      }

      .card-field-row {
        flex-direction: column;
        gap: 0;
      }

      .discount-input-wrapper {
        flex-direction: column;
      }

      .discount-btn {
        width: 100%;
      }

      .step-content {
        margin-left: 0;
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

  <!-- Main Content -->
  <main>

    <!-- SECTION 1: Checkout Options + Green Sidebar -->
    <div class="checkout-section-1">

      <!-- Left Column: Title + Checkout Steps -->
      <div class="checkout-left-col">
        <p style="font-size: 14px; color: rgba(40, 40, 42, 0.6); margin-bottom: 8px;">Adoptă un copac</p>
        <h1 style="font-size: 40px; font-family: 'Geist', sans-serif; font-weight: 500; color: #28282A; margin-bottom: 48px;">Coș</h1>

        <!-- Step 1: Number of trees -->
        <div class="checkout-step" style="margin-bottom: 48px;">
          <div class="step-title">
            <span class="step-number">1.</span>
            <span class="step-text">Alege numărul de copaci</span>
          </div>

          <div class="step-content">
            <div class="tree-inputs">
              <div class="tree-field">
                <span class="tree-label">Număr de arbori</span>
                <input type="number" class="tree-input" value="20" id="tree-count-input" min="1">
              </div>
              <div class="tree-field">
                <span class="tree-label">Suma totală (€)</span>
                <input type="text" class="tree-input" value="100" id="total-input" readonly>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 2: Frequency -->
        <div class="checkout-step" style="margin-bottom: 48px;">
          <div class="step-title">
            <span class="step-number">2.</span>
            <span class="step-text">Alege frecvența plății</span>
          </div>

          <div class="step-content">
            <div class="frequency-buttons">
              <button class="frequency-btn" data-frequency="monthly">Lunar</button>
              <button class="frequency-btn active" data-frequency="one-time">Plată unică</button>
            </div>
          </div>
        </div>

        <!-- Step 3: Project Selection -->
        <div class="checkout-step">
          <div class="step-title">
            <span class="step-number">3.</span>
            <span class="step-text">Selectează proiectul</span>
          </div>

          <div class="step-content">
            <div class="project-card" id="project-card-trigger">
              <img src="<?php echo asset_url('dashboard/carbon_credit_pages/hanna-lazar-Xj_M0rwNkjU-unsplash 1.png'); ?>" alt="Forest Revitalization" class="project-card-image">
              <div class="project-card-info">
                <h3 class="project-card-title">Forest Revitalization</h3>
                <p class="project-card-price">Cost per arbore: <span><?php echo $first_project ? $first_project['price_per_tree'] : 5; ?>€</span></p>
                <p class="project-card-selected-name" id="selected-project-name"><?php echo $first_project ? htmlspecialchars($first_project['name']) : 'Selectează un proiect'; ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Green Sidebar + Certificate -->
      <div class="checkout-right-col">
        <div class="checkout-sidebar-wrapper">
          <!-- Green Sidebar -->
          <div class="checkout-sidebar">
            <h2 class="offset-title">Adoptă<br>20 copaci pentru 100€</h2>

            <div class="credit-info">
              <p class="credit-label">Preț per copac</p>
              <div class="credit-price">5€ <span>/ copac</span></div>
            </div>
          </div>

          <!-- Certificate Note -->
          <div class="sidebar-note">
            <img src="<?php echo asset_url('dashboard/carbon_credit_pages/diploma 2 1.svg'); ?>" alt="Certificate">
            <p>Vei primi un certificat personalizat pentru contribuția ta la reîmpădurirea României.</p>
          </div>
        </div>
      </div>

    </div>

    <!-- Section Divider -->
    <hr class="section-divider">

    <!-- SECTION 2: Account Data + Payment -->
    <div class="checkout-section-2">

      <!-- Left Column: Account Data + Payment -->
      <div class="account-section">
        <h3 class="form-section-title">Date cont</h3>
        <?php if ($is_authenticated && $current_user): ?>
        <div class="account-field">
          <div class="account-value"><?php echo htmlspecialchars($current_user['name'] ?? ''); ?></div>
        </div>
        <div class="account-field">
          <div class="account-value"><?php echo htmlspecialchars($current_user['email'] ?? ''); ?></div>
        </div>
        <?php else: ?>
        <div class="account-field">
          <label class="card-field-label">Nume complet</label>
          <input type="text" class="card-field-input" name="guest_name" placeholder="Introdu numele tău">
        </div>
        <div class="account-field">
          <label class="card-field-label">Email</label>
          <input type="email" class="card-field-input" name="guest_email" placeholder="Introdu adresa de email">
        </div>
        <?php endif; ?>

        <!-- Payment Method -->
        <h3 class="form-section-title" style="margin-top: 32px;">Metodă de plată</h3>
        <div class="payment-options">
          <div class="payment-option active" data-payment="card">
            <div class="payment-option-icon">
              <img src="<?php echo asset_url('dashboard/carbon_credit_pages/card.svg'); ?>" alt="Card">
            </div>
            <div class="payment-option-details">
              <div class="payment-option-title">Card de credit/debit</div>
              <div class="payment-option-logos">
                <img src="<?php echo asset_url('dashboard/carbon_credit_pages/logo-visa-mastercard 5.png'); ?>" alt="Visa Mastercard">
                <img src="<?php echo asset_url('dashboard/carbon_credit_pages/Group 2482.svg'); ?>" alt="Card">
              </div>
            </div>
            <div class="payment-checkbox"></div>
          </div>
          <div class="payment-option" data-payment="paypal">
            <div class="payment-option-icon">
              <img src="<?php echo asset_url('dashboard/carbon_credit_pages/Paypal_2014_logo 4.png'); ?>" alt="PayPal">
            </div>
            <div class="payment-option-details">
              <div class="payment-option-title">PayPal</div>
            </div>
            <div class="payment-checkbox"></div>
          </div>
        </div>

        <!-- Card Details -->
        <div class="card-details" id="card-details">
          <div class="card-field">
            <label class="card-field-label">Nume pe card</label>
            <input type="text" class="card-field-input" placeholder="">
          </div>
          <div class="card-field">
            <label class="card-field-label">Număr card</label>
            <input type="text" class="card-field-input" placeholder="">
          </div>
          <div class="card-field-row">
            <div class="card-field">
              <label class="card-field-label">Data expirării</label>
              <input type="text" class="card-field-input" placeholder="">
            </div>
            <div class="card-field">
              <label class="card-field-label">CVV</label>
              <input type="text" class="card-field-input" placeholder="">
            </div>
          </div>
        </div>

        <button class="confirm-btn">Confirmă plata 100€</button>
      </div>

      <!-- Right Column: Summary -->
      <div class="summary-section">
        <h3 class="summary-title">Sumar comandă</h3>

        <div class="summary-row">
          <div>
            <div>Adopție copaci</div>
            <div class="summary-row-sub">20 x Copaci</div>
          </div>
          <span>100.00€</span>
        </div>

        <div class="summary-row discount-row" style="display: none;">
          <span class="summary-row-label">Reducere</span>
          <span>-10.00€</span>
        </div>

        <div class="summary-row">
          <span class="summary-row-label">Subtotal</span>
          <span>100.00€</span>
        </div>

        <div class="summary-row">
          <span class="summary-row-label">TVA</span>
          <span>0.00€</span>
        </div>

        <div class="summary-row total">
          <span>Total comandă</span>
          <span>100.00€</span>
        </div>

        <!-- Discount Code -->
        <div class="discount-input-wrapper">
          <input type="text" class="discount-input" placeholder="Cod de reducere">
          <button class="discount-btn">Aplică</button>
        </div>

        <div class="discount-success">
          <img src="<?php echo asset_url('dashboard/carbon_credit_pages/promo 1.svg'); ?>" alt="Success">
          Codul de reducere a fost aplicat cu succes!
        </div>
      </div>

    </div>

    <!-- Section Divider after payment section -->
    <hr class="section-divider">

    <!-- Project Selection Modal -->
    <div class="project-modal-overlay" id="project-modal">
      <div class="project-modal">
        <img src="<?php echo asset_url('plants/modal_plants.png'); ?>" alt="Forest Revitalization" class="project-modal-image">

        <div class="project-modal-content">
          <h3 class="project-modal-header">Selectează proiectul</h3>
          <p class="project-modal-price">Cost per arbore: <span><?php echo $first_project ? $first_project['price_per_tree'] : 5; ?>€</span></p>

          <div class="project-list">
            <?php $first = true; foreach ($planting_projects as $project): ?>
            <div class="project-item<?php echo $first ? ' selected' : ''; ?>" data-project="<?php echo htmlspecialchars($project['id']); ?>">
              <div class="project-item-info">
                <h4 class="project-item-title"><?php echo htmlspecialchars($project['name']); ?></h4>
                <p class="project-item-date"><?php echo htmlspecialchars($project['date']); ?></p>
              </div>
              <div class="project-item-indicator"></div>
            </div>
            <?php $first = false; endforeach; ?>
          </div>
        </div>

        <button class="project-modal-btn" id="confirm-project-btn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M12 5l7 7-7 7"/>
          </svg>
        </button>
      </div>
    </div>

  </main>

  <!-- Footer - Include your footer here -->
  <!-- <?php // include 'partials/footer.php'; ?> -->

  <script>
    // Price per tree
    const pricePerTree = 5;

    // Update all price displays
    function updatePrices() {
      const treeCountInput = document.getElementById('tree-count-input');
      const totalInput = document.getElementById('total-input');
      const offsetTitle = document.querySelector('.offset-title');
      const confirmBtn = document.querySelector('.confirm-btn');

      // Summary section elements
      const summarySection = document.querySelector('.summary-section');
      const summaryRows = summarySection ? summarySection.querySelectorAll('.summary-row') : [];

      const treeCount = parseInt(treeCountInput.value) || 0;
      const total = treeCount * pricePerTree;

      // Update total input
      totalInput.value = total;

      // Update sidebar
      if (offsetTitle) {
        offsetTitle.innerHTML = `Adoptă<br>${treeCount} copac${treeCount !== 1 ? 'i' : ''} pentru ${total}€`;
      }

      // Update summary section
      const discountRow = document.querySelector('.discount-row');
      const isDiscountApplied = discountRow && discountRow.style.display !== 'none';
      const discount = isDiscountApplied ? 10 : 0;
      const finalTotal = Math.max(0, total - discount);

      // Get non-discount summary rows
      const nonDiscountRows = Array.from(summaryRows).filter(row => !row.classList.contains('discount-row'));

      if (nonDiscountRows.length >= 4) {
        // First row: Tree adoption amount and count
        const firstRowAmount = nonDiscountRows[0].querySelector('span:last-child');
        const treesText = nonDiscountRows[0].querySelector('.summary-row-sub');
        if (firstRowAmount) firstRowAmount.textContent = `${total.toFixed(2)}€`;
        if (treesText) treesText.textContent = `${treeCount} x Copaci`;

        // Discount row (update if visible)
        if (isDiscountApplied) {
          const discountAmount = discountRow.querySelector('span:last-child');
          if (discountAmount) discountAmount.textContent = `-${discount.toFixed(2)}€`;
        }

        // Subtotal row
        const subtotalAmount = nonDiscountRows[1].querySelector('span:last-child');
        if (subtotalAmount) subtotalAmount.textContent = `${finalTotal.toFixed(2)}€`;

        // Order total row
        const orderTotalAmount = nonDiscountRows[3].querySelector('span:last-child');
        if (orderTotalAmount) orderTotalAmount.textContent = `${finalTotal.toFixed(2)}€`;
      }

      // Update confirm button
      if (confirmBtn) {
        confirmBtn.textContent = `Confirmă plata ${finalTotal}€`;
      }
    }

    // Tree count input change handler
    const treeCountInput = document.getElementById('tree-count-input');
    if (treeCountInput) {
      treeCountInput.addEventListener('input', updatePrices);
      treeCountInput.addEventListener('change', updatePrices);
    }

    // Frequency buttons
    document.querySelectorAll('.frequency-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.frequency-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
      });
    });

    // Payment options
    document.querySelectorAll('.payment-option').forEach(option => {
      option.addEventListener('click', () => {
        document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('active'));
        option.classList.add('active');

        const cardDetails = document.getElementById('card-details');
        if (option.dataset.payment === 'card') {
          cardDetails.style.display = 'block';
        } else {
          cardDetails.style.display = 'none';
        }
      });
    });

    // Discount code apply
    const discountBtn = document.querySelector('.discount-btn');
    const discountInput = document.querySelector('.discount-input');
    const discountSuccess = document.querySelector('.discount-success');
    const discountRow = document.querySelector('.discount-row');

    if (discountBtn && discountInput && discountSuccess && discountRow) {
      discountBtn.addEventListener('click', () => {
        const code = discountInput.value.trim();
        if (code.length > 0) {
          discountRow.style.display = 'flex';
          discountSuccess.classList.add('active');
          updatePrices();
        } else {
          discountRow.style.display = 'none';
          discountSuccess.classList.remove('active');
          updatePrices();
        }
      });
    }

    // Initial price calculation
    updatePrices();

    // ============================================
    // PROJECT SELECTION MODAL
    // ============================================

    const projectCardTrigger = document.getElementById('project-card-trigger');
    const projectModal = document.getElementById('project-modal');
    const confirmProjectBtn = document.getElementById('confirm-project-btn');
    const selectedProjectNameDisplay = document.getElementById('selected-project-name');
    const projectItems = document.querySelectorAll('.project-item');

    // Open modal when clicking project card
    if (projectCardTrigger) {
      projectCardTrigger.addEventListener('click', () => {
        projectModal.classList.add('active');
        document.body.style.overflow = 'hidden';
      });
    }

    // Close modal when clicking outside
    if (projectModal) {
      projectModal.addEventListener('click', (e) => {
        if (e.target === projectModal) {
          projectModal.classList.remove('active');
          document.body.style.overflow = '';
        }
      });
    }

    // Select project item
    projectItems.forEach(item => {
      item.addEventListener('click', () => {
        projectItems.forEach(i => i.classList.remove('selected'));
        item.classList.add('selected');
      });
    });

    // Confirm project selection
    if (confirmProjectBtn) {
      confirmProjectBtn.addEventListener('click', () => {
        const selectedItem = document.querySelector('.project-item.selected');
        if (selectedItem && selectedProjectNameDisplay) {
          const projectTitle = selectedItem.querySelector('.project-item-title').textContent;
          selectedProjectNameDisplay.textContent = projectTitle;
        }
        projectModal.classList.remove('active');
        document.body.style.overflow = '';
      });
    }

    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && projectModal.classList.contains('active')) {
        projectModal.classList.remove('active');
        document.body.style.overflow = '';
      }
    });
  </script>

</body>
</html>
