<?php
opcache_invalidate(__FILE__, true);

// Get the source page for customized messages
$source = isset($_GET['source']) ? $_GET['source'] : 'donatie';
$orderId = isset($_GET['orderId']) ? htmlspecialchars($_GET['orderId']) : '';

// Customize content based on source
switch($source) {
    case 'felicitare':
        $title = "E-felicitarea a plecat!";
        $subtitle = "Mulțumim pentru cadoul verde!";
        $message = "E-felicitarea ta a fost trimisă cu succes. Destinatarul va primi un email cu felicitarea și informații despre puieții plantați în numele său.";
        $icon = "gift";
        break;
    case '25arbori':
        $title = "Înregistrare completă!";
        $subtitle = "Mulțumim că alegi să plantezi!";
        $message = "Înregistrarea ta pentru primirea puieților a fost finalizată cu succes. Vei primi un email cu detalii despre următorii pași.";
        $icon = "tree";
        break;
    case 'donatie':
    default:
        $title = "Mulțumim pentru donație!";
        $subtitle = "Contribuția ta contează!";
        $message = "Donația ta a fost procesată cu succes. Împreună facem România mai verde!";
        $icon = "heart";
        break;
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title; ?> - Plantează în România</title>

  <!-- Meta tags -->
  <meta name="description" content="Mulțumim pentru contribuția ta la programul Plantează în România.">
  <meta name="robots" content="noindex, nofollow">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="img/favicon.ico">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/25arbori-style.css">

  <!-- Scripts -->
  <script src="js/global.js" defer></script>

  <style>
    .thank-you-section {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 80px 0;
      background: transparent;
    }

    .thank-you-container {
      max-width: 800px;
      margin: 0 auto;
      padding: 60px 40px;
      text-align: center;
      background: var(--color-white);
      border-radius: 24px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
    }

    .thank-you-icon {
      width: 120px;
      height: 120px;
      margin: 0 auto 40px;
      background: linear-gradient(135deg, var(--color-primary) 0%, #3a9990 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: pulse 2s infinite;
    }

    .thank-you-icon svg {
      width: 60px;
      height: 60px;
      fill: white;
    }

    @keyframes pulse {
      0%, 100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(71, 179, 170, 0.4);
      }
      50% {
        transform: scale(1.05);
        box-shadow: 0 0 0 20px rgba(71, 179, 170, 0);
      }
    }

    .thank-you-title {
      font-size: 48px;
      font-weight: 700;
      color: var(--color-text-dark);
      margin-bottom: 16px;
      line-height: 1.2;
    }

    .thank-you-subtitle {
      font-size: 24px;
      font-weight: 500;
      color: var(--color-primary);
      margin-bottom: 24px;
    }

    .thank-you-message {
      font-size: 18px;
      font-weight: 400;
      color: #666;
      line-height: 1.7;
      margin-bottom: 40px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .thank-you-order {
      display: inline-block;
      background: #f5f5f5;
      padding: 12px 24px;
      border-radius: 8px;
      font-family: var(--font-mono);
      font-size: 14px;
      color: #666;
      margin-bottom: 40px;
    }

    .thank-you-actions {
      display: flex;
      gap: 20px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .thank-you-btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 16px 32px;
      border-radius: 50px;
      font-size: 16px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      cursor: pointer;
      border: none;
    }

    .thank-you-btn-primary {
      background: var(--color-primary);
      color: white;
    }

    .thank-you-btn-primary:hover {
      background: #3a9990;
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(71, 179, 170, 0.3);
    }

    .thank-you-btn-secondary {
      background: transparent;
      color: var(--color-text-dark);
      border: 2px solid var(--color-text-dark);
    }

    .thank-you-btn-secondary:hover {
      background: var(--color-text-dark);
      color: white;
      transform: translateY(-2px);
    }

    .thank-you-social {
      margin-top: 60px;
      padding-top: 40px;
      border-top: 1px solid #eee;
    }

    .thank-you-social-title {
      font-size: 16px;
      font-weight: 500;
      color: #999;
      margin-bottom: 20px;
    }

    .thank-you-social-links {
      display: flex;
      gap: 16px;
      justify-content: center;
    }

    .thank-you-social-links a {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background: #f5f5f5;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .thank-you-social-links a:hover {
      background: var(--color-primary);
    }

    .thank-you-social-links a:hover svg {
      fill: white;
    }

    .thank-you-social-links svg {
      width: 24px;
      height: 24px;
      fill: #666;
      transition: fill 0.3s ease;
    }

    @media (max-width: 768px) {
      .thank-you-container {
        padding: 40px 24px;
        margin: 0 20px;
      }

      .thank-you-title {
        font-size: 32px;
      }

      .thank-you-subtitle {
        font-size: 20px;
      }

      .thank-you-message {
        font-size: 16px;
      }

      .thank-you-icon {
        width: 100px;
        height: 100px;
      }

      .thank-you-icon svg {
        width: 50px;
        height: 50px;
      }

      .thank-you-actions {
        flex-direction: column;
      }

      .thank-you-btn {
        width: 100%;
        justify-content: center;
      }
    }
  </style>
</head>
<body style="background: linear-gradient(180deg, #5CC3AD 0%, #4EBAAA 100%); min-height: 100vh;">

<!-- Thank You Section -->
<section class="thank-you-section">
  <div class="thank-you-container">
    <!-- Logo -->
    <div style="margin-bottom: 30px; display: flex; justify-content: center;">
      <a href="/">
        <img src="img/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png" alt="Plantează în România" style="max-width: 200px; height: auto; filter: brightness(0);">
      </a>
    </div>
    <div class="thank-you-icon">
      <?php if($icon === 'gift'): ?>
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M20 7h-1.5c.3-.5.5-1 .5-1.5 0-1.9-1.6-3.5-3.5-3.5-1.4 0-2.6.8-3.2 2L12 4.5l-.3-.5C11.1 2.8 9.9 2 8.5 2 6.6 2 5 3.6 5 5.5c0 .5.2 1 .5 1.5H4c-1.1 0-2 .9-2 2v3c0 .6.4 1 1 1v7c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-7c.6 0 1-.4 1-1V9c0-1.1-.9-2-2-2zm-8-3l.5.7c.3.4.8.8 1.2 1.1.5.3 1.1.5 1.8.5.8 0 1.5.7 1.5 1.5S16.3 9.3 15.5 9.3H13V4zM8.5 4c.8 0 1.5.7 1.5 1.5 0 .7-.3 1.3-.7 1.8-.4.5-.9.9-1.3 1.1-.5.3-1.1.5-1.8.5-.8 0-1.5-.7-1.5-1.5S7.7 4 8.5 4zM5 20v-7h6v7H5zm14 0h-6v-7h6v7z"/>
      </svg>
      <?php elseif($icon === 'tree'): ?>
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 2L4 12h3v8h10v-8h3L12 2zm0 3.5L16.5 11H15v7h-6v-7H7.5L12 5.5z"/>
      </svg>
      <?php else: ?>
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
      </svg>
      <?php endif; ?>
    </div>

    <h1 class="thank-you-title"><?php echo $title; ?></h1>
    <p class="thank-you-subtitle"><?php echo $subtitle; ?></p>
    <p class="thank-you-message"><?php echo $message; ?></p>

    <?php if($orderId): ?>
    <div class="thank-you-order">
      ID comandă: <?php echo $orderId; ?>
    </div>
    <?php endif; ?>

    <div class="thank-you-actions">
      <a href="/" class="thank-you-btn thank-you-btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
          <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
        </svg>
        Înapoi acasă
      </a>
      <a href="/felicitari/" class="thank-you-btn thank-you-btn-secondary">
        Trimite o felicitare
      </a>
    </div>

    <div class="thank-you-social">
      <p class="thank-you-social-title">Urmărește-ne pe rețelele sociale</p>
      <div class="thank-you-social-links">
        <a href="https://www.facebook.com/planteazainromania" target="_blank" rel="noopener noreferrer" title="Facebook">
          <svg viewBox="0 0 24 24">
            <path d="M18.77 7.46H14.5v-1.9c0-.9.6-1.1 1-1.1h3V.5h-4.33C10.24.5 9.5 3.44 9.5 5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4z"/>
          </svg>
        </a>
        <a href="https://www.instagram.com/planteazainromania/" target="_blank" rel="noopener noreferrer" title="Instagram">
          <svg viewBox="0 0 24 24">
            <path d="M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.43.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.43.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41-.56-.22-.96-.48-1.38-.9-.42-.42-.68-.82-.9-1.38-.16-.43-.36-1.06-.41-2.23-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.43-.16 1.06-.36 2.23-.41 1.27-.06 1.65-.07 4.85-.07M12 0C8.74 0 8.33.01 7.05.07 5.78.13 4.9.33 4.14.63c-.78.3-1.44.7-2.1 1.36-.66.66-1.06 1.32-1.36 2.1-.3.76-.5 1.64-.56 2.91C.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.06 1.27.26 2.15.56 2.91.3.78.7 1.44 1.36 2.1.66.66 1.32 1.06 2.1 1.36.76.3 1.64.5 2.91.56 1.28.06 1.69.07 4.95.07s3.67-.01 4.95-.07c1.27-.06 2.15-.26 2.91-.56.78-.3 1.44-.7 2.1-1.36.66-.66 1.06-1.32 1.36-2.1.3-.76.5-1.64.56-2.91.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.06-1.27-.26-2.15-.56-2.91-.3-.78-.7-1.44-1.36-2.1-.66-.66-1.32-1.06-2.1-1.36-.76-.3-1.64-.5-2.91-.56C15.67.01 15.26 0 12 0zm0 5.84c-3.4 0-6.16 2.76-6.16 6.16S8.6 18.16 12 18.16s6.16-2.76 6.16-6.16S15.4 5.84 12 5.84zm0 10.16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm6.4-11.85c-.8 0-1.44.65-1.44 1.44 0 .8.65 1.44 1.44 1.44.8 0 1.44-.65 1.44-1.44 0-.8-.65-1.44-1.44-1.44z"/>
          </svg>
        </a>
        <a href="https://www.linkedin.com/company/83556038/" target="_blank" rel="noopener noreferrer" title="LinkedIn">
          <svg viewBox="0 0 24 24">
            <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
          </svg>
        </a>
        <a href="https://www.tiktok.com/@planteazainromania" target="_blank" rel="noopener noreferrer" title="TikTok">
          <svg viewBox="0 0 24 24">
            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
          </svg>
        </a>
      </div>
    </div>
  </div>
</section>

</body>
</html>
