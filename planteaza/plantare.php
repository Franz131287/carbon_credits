<?php
opcache_invalidate(__FILE__, true);

$debug = false;
if($_SERVER['REMOTE_ADDR'] == '2a02:2f04:9300:c400:9e0:d0e6:89bc:1bfa'){
  $debug = true;
}
$debug = true;

include("libs/includes.php");
$connection = new mysqlClass();

// Get planting action details from encrypted ID
if(!empty($_GET['id'])){
    $decrypt_result = base64_decode($_GET['id']);
    $_GET['id'] = $decrypt_result;

    $detalii = $connection->fetch_one('SELECT * from 50arbori where id=?', array($_GET['id']));

    if(!empty($detalii)){
        // Extract coordinates
        $coord = explode(',', $detalii['coordonate']);
        $l1 = $coord[0] ?? '';
        $l2 = $coord[1] ?? '';

        // Get survival rate
        $prindere = $detalii['procent'];
        if(empty($prindere)){
            $prindere = 'N/A';
        }

        // Get images for this planting action
        $imagini = $connection->fetch_result('SELECT * from images where parent= '.$_GET['id'].' and tip <= 1 ORDER BY uploaded_on ASC');
        $imagini_intretinere = $connection->fetch_result('SELECT * from images where parent= '.$_GET['id'].' and tip > 1 ORDER BY uploaded_on ASC');

        // Parse species data
        $puieti = $detalii['specii_comandate'];
        $puieti = json_decode($puieti, true);

        // Build species list with names and quantities
        $specii_list = [];
        $total_puieti = 0;
        $total_co2 = 0;

        if(!empty($puieti)){
            foreach($puieti as $key => $cantitate){
                if($cantitate > 0){
                    $nume = $connection->fetch_row('puieti', $key);
                    if($nume){
                        $specie_nume = ucfirst(strtolower($nume['specie']));
                        $specie_icon = $nume['icon'] ?? 'd8c4b98f4429a54195332241af2451b3ea85ea4f.png';
                        $co2_per_puiet = 21.77; // kg CO2 per year per tree
                        $co2_specie = round(0.25 * $cantitate * $co2_per_puiet, 2);

                        $specii_list[] = [
                            'nume' => $specie_nume,
                            'cantitate' => $cantitate,
                            'co2' => $co2_specie,
                            'icon' => $specie_icon
                        ];

                        $total_puieti += $cantitate;
                        $total_co2 += $co2_specie;
                    }
                }
            }
        }

        // Build species string for display
        $obs = '';
        if(!empty($specii_list)){
            $parts = [];
            foreach($specii_list as $sp){
                $parts[] = $sp['nume'] . ': ' . $sp['cantitate'];
            }
            $obs = implode(', ', $parts);
        } else {
            $obs = 'Nu sunt disponibile detalii despre specii';
        }
    } else {
        // Planting action not found
        die("Acțiunea de plantare nu a fost găsită.");
    }
} else {
    // No ID provided
    die("ID-ul acțiunii de plantare nu a fost furnizat.");
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalii Plantare - <?= htmlspecialchars($detalii['nume']) ?> - <?= htmlspecialchars($detalii['localitate']) ?></title>
  <meta name="description" content="Descoperă-i pe cei care s-au implicat deja cu 25 de arbori">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/25arbori-global.css">
  <link rel="stylesheet" href="css/25arbori-style.css">
  <link rel="stylesheet" href="css/plantare.css">

  <script src="js/25arbori-global.js" defer></script>
  <script src="js/plantare.js" defer></script>
</head>
<body>
<section id="section-hero" class="hero-section planting-hero">
 <div class="hero-background">
    <img src="img/1_1446.svg" alt="Green gradient background">
  </div>

  <div class="container hero-container">
    <header class="site-header navbar">
      <a href="25-de-arbori-plantari-la-tine-acasa.php">
        <img class="logo" src="img/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png" alt="Planteaza in Romania Logo">
      </a>

      <div class="donate-btn-container">
        <a href="https://cri.org.ro/?open_donation=true" class="btn btn-outline">
          DONEAZĂ
          <div class="btn-arrow">
            <img src="img/I1_1135_1_590.svg" class="arrow-circle" alt="">
            <img src="img/arrowDoneaza.svg" class="arrow-icon" alt="arrow icon">
          </div>
        </a>
      </div>
    </header>

    <div class="hero-content planting-content">
      <div class="hero-text-group">
        <h1 class="planting-main-title">Descoperă-i pe cei care s-au implicat deja cu <span class="highlight">25 de arbori</span></h1>

        <p class="hero-description">
          În spatele fiecărui arbore plantat stă un voluntar, o poveste și o alegere de a face bine. Această acțiune de plantare nu este doar despre natură, ci despre oameni care aleg să se implice pentru un viitor mai verde.
        </p>
      </div>

      <div class="profile-header">
        <div class="location-text"><?= htmlspecialchars($detalii['localitate']) ?>, <?= htmlspecialchars($detalii['judet']) ?></div>
        <h2 class="profile-name"><?= htmlspecialchars($detalii['nume']) ?></h2>
      </div>
    </div>
  </div>
</section>

<div class="main-content-wrapper planting-wrapper">
<section id="section-main-content" class="planting-details-section">
  <div class="container">

    <!-- Species Section -->
    <div class="content-block species-section">
      <div class="section-meta">
        <span class="section-tag">[Contribuția_voluntarului]</span>
        <h3 class="section-title">Specii plantate</h3>
      </div>

      <div class="species-grid">
        <?php if(!empty($specii_list)): ?>
          <?php foreach($specii_list as $specie): ?>
            <div class="species-card">
              <div class="card-icon">
                <img src="img/<?= htmlspecialchars($specie['icon']) ?>" alt="<?= htmlspecialchars($specie['nume']) ?>">
              </div>
              <div class="card-info">
                <h4><?= htmlspecialchars($specie['nume']) ?></h4>
                <p class="co2-info">Total CO₂ compensat: <?= $specie['co2'] ?> kg</p>
                <div class="card-footer">
                  <span>Număr de puieți</span>
                  <span class="count"><?= $specie['cantitate'] ?></span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p style="padding: 20px; color: #666;">Nu sunt disponibile informații despre speciile plantate.</p>
        <?php endif; ?>
      </div>
    </div>

    <hr class="divider">

    <!-- Stats Section -->
    <div class="stats-section">
      <div class="stat-item">
        <div class="stat-icon">
          <img src="img/4dc3e94acb2a98e53d60a3ae05594bbe492e6b88.png" alt="Roots">
        </div>
        <div class="stat-text">
          <h4>Rata de prindere</h4>
          <p><?= $prindere != 'N/A' ? $prindere . '%' : 'N/A' ?></p>
        </div>
      </div>
      <div class="stat-item">
        <div class="stat-icon">
          <img src="img/f4941f94d9a09814060beec8202f1687e77c2e74.png" alt="Sun">
        </div>
        <div class="stat-text">
          <h4>Se vor absorbi</h4>
          <p><?= round($total_co2, 0) ?> kg CO₂ anual</p>
        </div>
      </div>
    </div>

    <hr class="divider">

    <!-- Gallery 1 - Planting Action -->
    <div class="content-block gallery-section">
      <div class="section-meta">
        <span class="section-tag">[Galerie_de_imagini]</span>
        <h3 class="section-title">Cum a decurs acțiunea mea de plantare</h3>
        <?php
        $first_image_date = !empty($imagini[0]['uploaded_on']) ? date('d F Y', $imagini[0]['uploaded_on']) : '';
        ?>
        <?php if($first_image_date): ?>
          <p class="date"><?= $first_image_date ?></p>
        <?php endif; ?>
      </div>

      <?php if(!empty($imagini)): ?>
        <div class="gallery-grid">
          <?php if(count($imagini) > 0): ?>
            <div class="gallery-main">
              <img src="/libs/ajax/uploads/<?= htmlspecialchars($imagini[0]['file_name']) ?>" alt="Plantare" onclick="openImageModal(this)" style="cursor: pointer;">
            </div>
          <?php endif; ?>

          <?php if(count($imagini) > 1): ?>
            <div class="gallery-sub">
              <?php for($i = 1; $i < min(5, count($imagini)); $i++): ?>
                <img src="/libs/ajax/uploads/<?= htmlspecialchars($imagini[$i]['file_name']) ?>" alt="Plantare <?= $i ?>" onclick="openImageModal(this)" style="cursor: pointer;">
              <?php endfor; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <p style="text-align: center; padding: 40px; color: #666;">Din păcate nu avem încă imagini de la acțiunea de plantare.</p>
      <?php endif; ?>
    </div>

    <!-- Gallery 2 - Maintenance Actions -->
    <?php if(!empty($imagini_intretinere)): ?>
      <div class="content-block gallery-section">
        <div class="section-meta">
          <h3 class="section-title">Acțiuni de întreținere</h3>
          <?php
          $maintenance_date = !empty($imagini_intretinere[0]['uploaded_on']) ? date('d F Y', $imagini_intretinere[0]['uploaded_on']) : '';
          ?>
          <?php if($maintenance_date): ?>
            <p class="date"><?= $maintenance_date ?></p>
          <?php endif; ?>
        </div>

        <div class="gallery-grid">
          <?php if(count($imagini_intretinere) > 0): ?>
            <div class="gallery-main">
              <img src="/libs/ajax/uploads/<?= htmlspecialchars($imagini_intretinere[0]['file_name']) ?>" alt="Întreținere" onclick="openImageModal(this)" style="cursor: pointer;">
            </div>
          <?php endif; ?>

          <?php if(count($imagini_intretinere) > 1): ?>
            <div class="gallery-sub">
              <?php for($i = 1; $i < min(5, count($imagini_intretinere)); $i++): ?>
                <img src="/libs/ajax/uploads/<?= htmlspecialchars($imagini_intretinere[$i]['file_name']) ?>" alt="Întreținere <?= $i ?>" onclick="openImageModal(this)" style="cursor: pointer;">
              <?php endfor; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

  </div>
</section>

<section id="section-contact" class="contact-section">
  <div class="container">
    <div class="contact-wrapper">
      <div class="contact-text">
        <span class="section-tag">[Implică-te]</span>
        <h2 class="contact-title">Contactează coordonatorul plantării!</h2>
        <p class="contact-description">Lasă-ne detaliile în formularul alăturat, iar noi te vom contacta în cel mai scurt timp.</p>
      </div>

      <div class="contact-form-wrapper">
        <form id="contact_form" class="contact-form">
          <input type="hidden" name="action" value="contact_25">
          <input type="hidden" name="to_email" value="<?= htmlspecialchars($detalii['email'] ?? '') ?>">
          <input type="hidden" name="planting_id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">

          <div class="form-row">
            <div class="input-group">
              <input type="text" name="companie" id="nume" placeholder="Persoană de contact" required>
            </div>
            <div class="input-group">
              <input type="tel" name="telefon" id="telefon" placeholder="Telefon" required>
            </div>
            <div class="input-group">
              <input type="email" name="email" id="email" placeholder="Email" required>
            </div>
          </div>

          <div class="input-group full-width">
            <textarea name="observatii" id="mesaj" placeholder="Mesaj" rows="4"></textarea>
          </div>

          <div class="form-terms">
            <label class="checkbox-label">
              <input type="checkbox" name="checkbox" required>
              <span class="checkmark"></span>
              <span class="text">Sunt de acord cu <a href="#modal-termeni">termenii și condițiile</a> platformei</span>
            </label>
          </div>

          <div class="form-footer">
            <button type="submit" class="btn-submit">
              <span>TRIMITE</span>
              <div class="btn-icon">
                <img src="img/arrowDoneaza.svg" alt="Arrow">
              </div>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<section id="section-partners" class="partners-section">
  <div class="container">
    <div class="partners-content">
      <div class="partners-text">
        <h3>Partenerii programului</h3>
        <p>Colaborăm cu companii și fundații responsabile care se implică activ în protejarea planetei și combaterea schimbărilor climatice.</p>
      </div>
       <div class="separator-line"></div>
      <div class="partners-logos">
        <img src="img/f6a2f59910f11a15fc1c27e65ae4fb6f30e7fdea.png" alt="Leroy Merlin">
        <img src="img/79a56e3a160a71ca2c3cb051f45b21f57e7b8026.png" alt="Generali">
        <img src="img/76b474b575933debfe48e87ab4e4174b7c1f208b.png" alt="Premier Energy">
        <img src="img/0c8d59ed0d3331ebde001b85b8f5c4d5b1f65677.png" alt="Mars">
        <img src="img/04e55da39a35cff0f3ea777170ee41f9fb64253a.png" alt="DHL">
      </div>
    </div>

  </div>
</section>

<footer id="footer" class="footer-section">
  <div class="container">
    <div class="footer-main">
      <!-- Column 1 -->
      <div class="footer-column">
        <span class="column-number">01</span>
        <h4 class="column-title">publicații</h4>
        <div class="publications">
          <a href="#"><img src="img/b76a99d3881631f097905bc8da6d13f07179d8b0.png" alt="Romania Pozitiva"></a>
          <a href="#"><img src="img/78d10d9bee6b7db5943b6a88bba4864cda8953a1.png" alt="Green Report"></a>
          <a href="#"><img src="img/logo-republica.ro-mic 1.png" alt="Republica"></a>
        </div>
      </div>

      <!-- Column 2 -->
      <div class="footer-column">
        <span class="column-number">02</span>
        <h4 class="column-title">contact</h4>
        <a href="mailto:crestemromaniaimpreuna@yahoo.com">contact@planteazainromania.ro</a>
        <a href="tel:+40788419771">+40 788 419 771</a>
      </div>

      <!-- Column 3 -->
      <div class="footer-column">
        <span class="column-number">03</span>
        <h4 class="column-title">social</h4>
        <a href="https://www.facebook.com/planteazainromania" target="_blank" rel="noopener noreferrer">Facebook</a>
        <a href="https://www.instagram.com/planteazainromania/" target="_blank" rel="noopener noreferrer">Instagram</a>
        <a href="https://www.linkedin.com/company/83556038/admin/dashboard/" target="_blank" rel="noopener noreferrer">LinkedIn</a>
        <a href="https://www.tiktok.com/@planteazainromania" target="_blank" rel="noopener noreferrer">TikTok</a>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="legal-links">
        <a href="#modal-desprenoi">Despre noi</a>
        <a href="#modal-termeni">Termeni și condiții</a>
        <a href="#modal-politica">Politica de confidențialitate</a>
        <a href="https://www.ancpi.ro/" target="_blank" rel="noopener noreferrer">ANCPI</a>
      </div>
      <p class="copyright">©2016 - 2025 Toate drepturile <a href="https://cri.org.ro" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: underline;">Creștem România Împreună</a></p>
    </div>
  </div>
</footer>

<!-- Modals Container -->
<div id="modals-container"></div>

<!-- Image Modal -->
<div id="image-modal" class="image-modal" style="display: none;">
  <div class="image-modal-overlay" onclick="closeImageModal()"></div>
  <div class="image-modal-content">
    <button class="image-modal-close" onclick="closeImageModal()">&times;</button>
    <img id="modal-image" src="" alt="Image preview">
  </div>
</div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/global.js"></script>
<script src="js/25arbori-global.js"></script>
<script src="js/plantare.js"></script>
</body>
</html>
