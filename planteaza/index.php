<?php
// Disable error display in production
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

opcache_invalidate(__FILE__, true);

//=============================================================== API CRM calls //
$debug = false;
$cupon = 'Mulțumim ca ai ales să plantezi alături de noi!
      <br>Înregistrarea ta a ajuns în baza noastră de date. În perioada 15 martie - 15 aprilie (pentru ediția de primăvară) sau 15 octombrie - 15 noiembrie (pentru ediția de toamnă), puieții vor fi trimiși către tine. Înainte vei primi un mail cu AWB-ul tău și cu instrucțiunile legate de plantat. Iar după te vom informa asupra celorlalte acțiuni pe care va trebui să le faci, pentru ca puieții să devină arbori mari.
      <br>Numai de bine,
      echipa Plantează în România';

if($_SERVER['REMOTE_ADDR'] == '2a02:2f04:920a:800:80b7:9daa:8e99:3462'){
   $debug = true;
}

// Handle donation form submission
if(isset($_POST['doneaza']))
{
  try {
    // Include database connection for donation processing (use include_once to prevent redeclaration)
    include_once(__DIR__ . "/libs/includes.php");
    $connection = new mysqlClass();

    // Include MobilPay classes from Payment_OLD (with PHP 7+ compatibility fix)
    // First, include the base classes
    require_once __DIR__ . '/libs/classes/Mobilpay/Payment_OLD/Request/Abstract.php';
    require_once __DIR__ . '/libs/classes/Mobilpay/Payment_OLD/Invoice.php';
    require_once __DIR__ . '/libs/classes/Mobilpay/Payment_OLD/Address.php';
    require_once __DIR__ . '/libs/classes/Mobilpay/Payment_OLD/Request/Card.php';

    // PHP 7+ Compatibility Fix: Patch the openssl_seal function call
    // The Payment_OLD classes use PHP 5 syntax for openssl_seal (4 params)
    // PHP 7+ requires 5 params (added cipher method)
    // We'll override the encrypt method to fix this issue
    if (!class_exists('Mobilpay_Payment_Request_Card_PHP7')) {
        class Mobilpay_Payment_Request_Card_PHP7 extends Mobilpay_Payment_Request_Card {
            public function encrypt($x509FilePath) {
                $publicKey = openssl_pkey_get_public('file://' . $x509FilePath);
                if ($publicKey === false) {
                    $errorMessage = "Error while loading X509 public key certificate! Reason:";
                    while (($errorString = openssl_error_string())) {
                        $errorMessage .= $errorString . "\n";
                    }
                    throw new Exception($errorMessage, self::ERROR_LOAD_X509_CERTIFICATE);
                }

                // Prepare the XML data
                $this->_prepare();
                $srcData = $this->_xmlDoc->saveXML();
                $publicKeys = array($publicKey);
                $encData = null;
                $envKeys = null;

                // PHP 7+ fix: Add the cipher method parameter (5th parameter)
                $result = openssl_seal($srcData, $encData, $envKeys, $publicKeys, 'RC4');

                if ($result === false) {
                    $errorMessage = "Error while encrypting data! Reason:";
                    while (($errorString = openssl_error_string())) {
                        $errorMessage .= $errorString . "\n";
                    }
                    throw new Exception($errorMessage, self::ERROR_ENCRYPT_DATA);
                }

                // Use reflection to set private properties since we can't access them directly
                $reflection = new ReflectionClass('Mobilpay_Payment_Request_Abstract');
                $outEncDataProp = $reflection->getProperty('outEncData');
                $outEncDataProp->setAccessible(true);
                $outEncDataProp->setValue($this, base64_encode($encData));

                $outEnvKeyProp = $reflection->getProperty('outEnvKey');
                $outEnvKeyProp->setAccessible(true);
                $outEnvKeyProp->setValue($this, base64_encode($envKeys[0]));
            }
        }
    }

    if(empty($_POST['termeni_plata'])){
      echo '<script>alert("Termeni si conditii nebifati")</script>';
    }
    if($_POST['pay_mode'] == 2 && !empty($_POST['termeni_plata']))
  {
    $nume = $_POST['name'];
    $email = $_POST['email'];
    $telefon = $_POST['telefon'];
    $suma = $_POST['suma'];
    $perioada = $_POST['perioada'];
    $params = array();
    $params['type'] = 0;
    $params['suma'] = $suma;
    $params['Nume'] = $nume;
    $params['Email'] = $email;
    $params['Telefon'] = $telefon;
    $params['Recurenta'] = $perioada;
    $plata_id = $connection->insert("plati",$params);
    $paymentUrl = 'https://secure.mobilpay.ro';
    $companyName = 'Planteaza in Romania';
    $x509FilePath = __DIR__ . '/libs/ajax/live.QEEL-RGBV-LTLT-UEQH-3KB5.public.cer';
    try
    {
      $objPmReqCard = new Mobilpay_Payment_Request_Card_PHP7();
      $objPmReqCard->signature = 'QEEL-RGBV-LTLT-UEQH-3KB5';
      $objPmReqCard->orderId = $plata_id;
      $objPmReqCard->confirmUrl = 'https://planteazainromania.ro/libs/ajax/confirm_card.php?donatie=da';
      $objPmReqCard->returnUrl = 'https://planteazainromania.ro/thank-you.php?source=donatie';

      $objPmReqCard->invoice = new Mobilpay_Payment_Invoice();
      $objPmReqCard->invoice->currency = 'RON';
      $objPmReqCard->invoice->amount = $params['suma'];
      $objPmReqCard->invoice->tokenId = 'token_id';
      $companyName = 'PlanteazaInRomania';
      $objPmReqCard->invoice->details = 'Plata online cu cardul - '.$companyName.' - Donatie #'.$plata_id;

      $person = 'person';
      $billingAddress = new Mobilpay_Payment_Address();
      $billingAddress->type = $person;
      $billingAddress->firstName = $params['Nume'];
      $billingAddress->lastName = 'Planteaza';
      $billingAddress->address = 'Test';
      $billingAddress->email = $params['Email'];
      $billingAddress->mobilePhone = $params['Telefon'];
      $objPmReqCard->invoice->setBillingAddress($billingAddress);

      $shippingAddress = new Mobilpay_Payment_Address();
      $shippingAddress->type = 'person';
      $shippingAddress->firstName = $params['Nume'];
      $shippingAddress->lastName = 'Planteaza';
      $shippingAddress->address = 'Test';
      $shippingAddress->email = $params['Email'];
      $shippingAddress->mobilePhone = $params['Telefon'];
      $objPmReqCard->invoice->setShippingAddress($shippingAddress);

      $objPmReqCard->encrypt($x509FilePath);
    }
    catch(Exception $e)
    {
      echo '<pre>'; print_r($e); echo '</pre>';
    }

    $form = '
    <script>
    window.onload = function(){
     document.forms["formular"].submit();
    }
    </script>
     <form name="frmPaymentRedirect" id="formular" method="post" action='.$paymentUrl.'>
    <input type="hidden" name="env_key" value="'.$objPmReqCard->getEnvKey().'"/>
    <input type="hidden" name="data" value="'.$objPmReqCard->getEncData().'"/>
    <p class="p-s">
     Multumim pentru sprijinul acordat!Apasa click pe link-ul de mai jos pentru a finaliza plata!
    </p>
    <p class="p-s">

    </p>
    </form>';

    echo $form;
  }
  else
  {
    if(!empty($_POST['termeni_plata'])){
      $paypal_url = "https://www.paypal.com/cgi-bin/webscr";
      $paypal_id = 'contact@cri.org.ro';
      $total = $_POST['suma']/5; ?>
<script>
  window.onload = function(){
    document.forms["paypal"].submit();
  }
</script>
<?php } ?>
<p style="color:white">
  Va rugam asteptati!!!Veti fi redirectionat in cateva secunde catre Paypal!
</p>
<form action="<?php echo $paypal_url; ?>" method="post" id="paypal" name="frmPayPal1">
  <input type="hidden" name="charset" value="utf-8">
  <input type="hidden" name="business" value="<?php echo $paypal_id; ?>">
  <input type="hidden" name="cmd" value="_xclick">
  <input type="hidden" name="item_name" value="Donatie PlanteazaInRomania">
  <input type="hidden" name="item_number" value="1">
  <input type="hidden" name="amount" value="<?php echo $total; ?>">
  <input type="hidden" name="no_shipping" value="1">
  <input type="hidden" name="currency_code" value="EUR">
  <input type="hidden" name="handling" value="0">
  <input type="hidden" name="cancel_return" value="https://planteazainromania.ro/index.php">
  <input type="hidden" name="return" value="https://planteazainromania.ro/index.php">
</form>
<?php
    }
  } catch (Exception $e) {
    error_log("Donation error: " . $e->getMessage());
    echo '<script>alert("A apărut o eroare. Te rugăm să încerci din nou sau să ne contactezi.");</script>';
  }
}

// Check for donation status messages
$status_plata = '';
if(!empty($_GET['donatie'])){
  include(__DIR__ . "/libs/includes.php");
  $connection = new mysqlClass();
  $plata = $connection->fetch_one('SELECT * from plati where id=?',array($_GET['orderId']));
  $platit = $plata['confirmat'];
  $status_plata = ($platit == 1 ? 'Mulțumim ca ai ales să plantezi alături de noi!
      <br>Iti multumim pentru donatie!
      <br>Numai de bine,
      echipa Plantează în România' : 'Plata dumneavoastra a fost refuzata');
}

// Get count of actions
$url = 'https://crm.cri.org.ro/api/get.php';
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "type=count_actions&pID=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response_count = json_decode(curl_exec($ch), true);
curl_close($ch);

// Get count of volunteers
$url = 'https://crm.cri.org.ro/api/get.php';
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "type=count_voluntari&pID=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response_count_voluntari = json_decode(curl_exec($ch), true);
curl_close($ch);

// Get active actions details
$url = 'https://crm.cri.org.ro/api/get.php';
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "type=active_actions_details&pID=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response_editions_actions = json_decode(curl_exec($ch), true);
curl_close($ch);

// Get all actions (including past ones) for calendar
$url = 'https://crm.cri.org.ro/api/get.php';
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "type=all_actions_details&pID=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response_all_actions = json_decode(curl_exec($ch), true);
curl_close($ch);

// If API doesn't have all_actions_details, use active_actions for now
if(empty($response_all_actions)) {
    $response_all_actions = $response_editions_actions;
}

if(!empty($_GET['id'])){
 foreach($response_editions_actions as $action){
   if($action['ID'] == $_GET['id']){
     $nume_actiune = ' - ' . $action['Name'];
   }
 }
}

// Get general counters (volunteers, trees, etc.)
$url = 'https://crm.cri.org.ro/api/get.php';
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "type=counters");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = json_decode(curl_exec($ch));
curl_close($ch);

// Format numbers for display
$voluntari = number_format($response->volunteers, 0, ',', '.');
$arbori = number_format($response->number, 0, ',', '.');
$co2 = round(($response->number * 0.25 * 21.77) / 1000, 0); // Calculate CO2 sequestered in tonnes

// Helper function to format large numbers with K+ suffix
function formatNumber($num) {
    if ($num >= 1000) {
        return round($num / 1000, 0) . 'k+';
    }
    return number_format($num, 0, ',', '.');
}

// Helper function to generate calendar for a specific month
function generateCalendar($month, $year, $events) {
    $firstDay = mktime(0, 0, 0, $month, 1, $year);
    $daysInMonth = date('t', $firstDay);
    $dayOfWeek = date('N', $firstDay); // 1 (Monday) to 7 (Sunday)

    $calendar = [];

    // Add empty days before the first day of the month
    for ($i = 1; $i < $dayOfWeek; $i++) {
        $calendar[] = ['day' => '', 'hasEvent' => false, 'events' => []];
    }

    // Add all days of the month
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $currentDate = sprintf('%04d-%02d-%02d', $year, $month, $day);
        $dayEvents = [];

        // Collect all events on this day
        foreach ($events as $event) {
            if (isset($event['Date']) && strpos($event['Date'], $currentDate) === 0) {
                // Number of seedlings is calculated as Number * 15 (same as events list)
                $seedlings_count = isset($event['Number']) ? ($event['Number'] * 15) : 0;
                $dayEvents[] = [
                    'id' => $event['ID'] ?? '',
                    'name' => $event['Name'] ?? '',
                    'location' => $event['LocationSimple'] ?? '',
                    'date' => $event['Date'] ?? '',
                    'seedlings' => $seedlings_count,
                    'points' => $event['Points'] ?? 0,
                    'volunteersNeeded' => isset($event['VolunteersNeeded']) ? intval($event['VolunteersNeeded']) - intval($event['Volunteers'] ?? 0) : 0
                ];
            }
        }

        $calendar[] = [
            'day' => $day,
            'date' => $currentDate,
            'hasEvent' => !empty($dayEvents),
            'events' => $dayEvents,
            'isToday' => ($currentDate === date('Y-m-d'))
        ];
    }

    return $calendar;
}

// Get current month and year (or from query params)
$currentMonth = isset($_GET['month']) ? intval($_GET['month']) : date('n');
$currentYear = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

// If no month specified in URL, find the first month with an event
if (!isset($_GET['month']) && !empty($response_all_actions)) {
    $firstEventDate = null;
    foreach ($response_all_actions as $event) {
        if (isset($event['Date']) && !empty($event['Date'])) {
            $eventDate = strtotime($event['Date']);
            if ($eventDate !== false) {
                if ($firstEventDate === null || $eventDate < $firstEventDate) {
                    $firstEventDate = $eventDate;
                }
            }
        }
    }

    // Set calendar to the month of the first event
    if ($firstEventDate !== null) {
        $currentMonth = intval(date('n', $firstEventDate));
        $currentYear = intval(date('Y', $firstEventDate));
    }
}

// Generate calendar for current month
$calendarDays = generateCalendar($currentMonth, $currentYear, $response_all_actions);

// Month names in Romanian
$monthNames = [
    1 => 'Ianuarie', 2 => 'Februarie', 3 => 'Martie', 4 => 'Aprilie',
    5 => 'Mai', 6 => 'Iunie', 7 => 'Iulie', 8 => 'August',
    9 => 'Septembrie', 10 => 'Octombrie', 11 => 'Noiembrie', 12 => 'Decembrie'
];

// Calculate previous and next month
$prevMonth = $currentMonth - 1;
$prevYear = $currentYear;
if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}

$nextMonth = $currentMonth + 1;
$nextYear = $currentYear;
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}

//============================================================ Database queries //
include("libs/includes.php");
$connection = new mysqlClass();

$sql_editie = 'SELECT * FROM editii where data_start <= "'.date("Y-m-d").'" and data_end > "'.date("Y-m-d").'" and status = 1 ';
$editie = $connection->fetch_one($sql_editie);

// Get gallery images from database (recent images from plantări)
$sql_gallery = 'SELECT i.file_name, i.id, a.nume, a.localitate FROM images i
                JOIN 50arbori a ON i.parent = a.id
                WHERE i.file_name IS NOT NULL AND i.file_name != ""
                ORDER BY i.id DESC
                LIMIT 8';
$gallery_images = $connection->fetch_result($sql_gallery);

if(!empty($debug)){
   $editie = ['id' => 9];
}

if(!empty($editie)){
     $sql_puieti = 'SELECT * FROM puieti where editie='.$editie['id'].'';
     $puieti = $connection->fetch_result($sql_puieti);
}

// Handle edit requests
if(!empty($_GET['email_edit_25'])){
  $detalii = $connection->fetch_one('SELECT * from 50arbori where email=?',array($_GET['email_edit_25']));
}

if(!empty($_GET['email_edit_25']) && !empty($_GET['id_actiune'])){
  $detalii = $connection->fetch_one('SELECT * from 50arbori where email="'.$_GET['email_edit_25'].'" AND id='.intval($_GET['id_actiune']).'');
}

if(!empty($_GET['email_edit_1000'])){
  $detalii = $connection->fetch_one('SELECT * from arbori100 where email=?',array($_GET['email_edit_1000']));
}

?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <!-- SEO Meta Tags -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Plantează în România | Voluntariat pentru Mediu, Împădurire și Educație Ecologică</title>
  <meta name="description" content="Plantează în România este chemarea la unitate, grijă, educație și acțiune pentru natură. Implică-te în acțiuni de voluntariat, primește puieți gratui, și contribuie la refacerea pădurilor României.">
  <meta name="keywords" content="plantare arbori, voluntariat mediu, împădurire România, puieți gratui, educație ecologică, acțiuni de voluntariat, protecția mediului, refacere păduri, schimbări climatice, ONG mediu">
  <meta name="author" content="Plantează în România - Asociația Copiii Reciclării Inimii">
  <link rel="canonical" href="https://planteazainromania.ro/">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://planteazainromania.ro/">
  <meta property="og:title" content="Plantează în România | Voluntariat pentru Mediu și Împădurire">
  <meta property="og:description" content="Implică-te în acțiuni de voluntariat pentru natură. Primește puieți gratui, participă la plantări de arbori și contribuie la refacerea pădurilor României.">
  <meta property="og:image" content="https://planteazainromania.ro/img/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png">
  <meta property="og:locale" content="ro_RO">
  <meta property="og:site_name" content="Plantează în România">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:url" content="https://planteazainromania.ro/">
  <meta name="twitter:title" content="Plantează în România | Voluntariat pentru Mediu">
  <meta name="twitter:description" content="Implică-te în acțiuni de voluntariat pentru natură. Primește puieți gratui și participă la plantări de arbori.">
  <meta name="twitter:image" content="https://planteazainromania.ro/img/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="img/favicon.ico">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/global.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/planteaza.css">

  <!-- Scripts -->
  <script src="js/global.js" defer></script>

  <!-- Schema.org JSON-LD for NGO -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "NGO",
    "name": "Plantează în România",
    "alternateName": "Asociația Copiii Reciclării Inimii",
    "url": "https://planteazainromania.ro",
    "logo": "https://planteazainromania.ro/img/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png",
    "description": "Plantează în România este chemarea la unitate, grijă, educație și acțiune pentru natură. Program național de împădurire și educație ecologică.",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "str. Ciucaș nr. 54",
      "addressLocality": "Săcele",
      "addressRegion": "Brașov",
      "postalCode": "505600",
      "addressCountry": "RO"
    },
    "contactPoint": {
      "@type": "ContactPoint",
      "contactType": "Customer Service",
      "email": "contact@planteazainromania.ro",
      "availableLanguage": "Romanian"
    },
    "sameAs": [
      "https://www.facebook.com/planteazainromania",
      "https://www.instagram.com/planteazainromania/",
      "https://www.linkedin.com/company/83556038/admin/dashboard/",
      "https://www.tiktok.com/@planteazainromania"
    ],
    "areaServed": {
      "@type": "Country",
      "name": "Romania"
    },
    "knowsAbout": [
      "Refacerea pădurilor",
      "Educație ecologică",
      "Protecția mediului",
      "Voluntariat pentru natură",
      "Împădurire",
      "Combaterea schimbărilor climatice"
    ]
  }
  </script>

  <!-- Schema.org JSON-LD for Organization -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Plantează în România",
    "url": "https://planteazainromania.ro",
    "logo": "https://planteazainromania.ro/img/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png",
    "foundingDate": "2008",
    "founders": [
      {
        "@type": "Organization",
        "name": "Asociația Copiii Reciclării Inimii"
      }
    ],
    "mission": "Chemarea la unitate, grijă, educație și acțiune pentru natură prin programe de împădurire și educație ecologică în România",
    "slogan": "Plantează în România este chemarea la unitate pentru natură"
  }
  </script>
</head>
<body>
<section id="section-hero" class="hero-section planteaza-hero">
 <div class="hero-background">
    <img src="img/1_1446.svg" alt="Green gradient background">
  </div>

  <div class="container hero-container">
    <header class="site-header navbar">
      <img class="logo" src="img/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png" alt="Planteaza in Romania Logo">

      <div class="donate-btn-container">
        <a href="#" class="btn btn-outline" data-toggle="modal" data-target="#doneaza">
          DONEAZĂ
          <div class="btn-arrow">
            <img src="img/I1_1135_1_590.svg" class="arrow-circle" alt="">
            <img src="img/arrowDoneaza.svg" class="arrow-icon" alt="arrow icon">
          </div>
        </a>
      </div>
    </header>
<a href="#section-involvement" class="btn-implica">
          <span class="btn-implica-text">[Implică-te]</span>
          <div class="btn-arrow-implica">
            <img src="img/I1_1135_1_590.svg" class="arrow-circle-implica" alt="">
            <img src="img/arrowDoneaza.svg" class="arrow-icon-implica" alt="arrow icon">
          </div>
        </a>
    <div class="hero-content planteaza-content">
      <div class="hero-text-group">

        <h1 class="planteaza-main-title">
          Plantează în România<br>
          este chemarea la <span class="rotating-headline">
            <span class="rotate-text">unitate</span>
            <span class="rotate-text">acțiune</span>
            <span class="rotate-text">grijă</span>
            <span class="rotate-text">educație</span>
          </span><br>
          pentru natură.
        </h1>

        <p class="hero-description">
          Acțiunea dedicată naturii reprezintă un apel la educație și conștientizare, un simbol al unității care ne adună împreună. Ne implicăm activ în proiecte care vizează soluționarea problemelor de mediu și promovarea educației ecologice.
        </p>


      </div>

      <div class="hero-stats planteaza-stats">
        <div class="stat-item">
          <span class="stat-number">18</span>
          <span class="stat-label">Ediții din 2016</span>
        </div>
        <div class="stat-item">
          <span class="stat-number"><?= formatNumber($response->volunteers) ?></span>
          <span class="stat-label">Voluntari</span>
        </div>
        <div class="stat-item">
          <span class="stat-number"><?= formatNumber($response->number) ?></span>
          <span class="stat-label">Arbori plantați</span>
        </div>
        <div class="stat-item">
          <span class="stat-number"><?= number_format($co2, 0, ',', '.') ?></span>
          <span class="stat-label">Tone de CO₂ sechestrat</span>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="main-content-wrapper planteaza-wrapper">

<!-- Involvement Section -->
<section id="section-involvement" class="involvement-section">

  <div class="container">
    <span class="donation-tag">[Metode_de_<span>participare</span>]</span>
    <div class="involvement-header">
      <div class="header-left">
        <h2 class="section-title">Cum te poți implica</h2>
        <p class="section-subtitle">Descoperă cum poți contribui concret la un mediu mai verde, prin acțiuni simple și cu impact.</p>
      </div>
    </div>

    <div class="tabs">
      <button class="tab-btn" data-tab="fizica">Persoană fizică</button>
      <button class="tab-btn active" data-tab="companie">Companie</button>
    </div>
    <div class="tab-line"></div>

    <!-- Tab Content: Persoană fizică -->
    <div class="tab-content" id="tab-fizica">
      <div class="cards-grid">
      <!-- Card 1 -->
      <div class="card">
        <div class="card-icon">
          <img src="img/fd3359c45823915d08993343c96325f358d6e3da.png" alt="25 de arbori">
        </div>
        <h3>25 de arbori</h3>
        <p>Ai un teren pe care vrei să-l vezi plin de viață? Spune-ne unde, iar noi îți trimitem gratuit 25 de puieți! Tu aduni prietenii, noi îți oferim copacii.</p>
        <a href="https://planteazainromania.ro/25-de-arbori-plantari-la-tine-acasa.php" class="btn btn-outline-dark btn-sm">
          Află mai multe
          <div class="btn-arrow-dark">
            <img src="img/I1_1135_1_590.svg" class="arrow-circle-dark" alt="">
            <img src="img/Group 28.svg" class="arrow-icon-dark" alt="">
          </div>
        </a>
      </div>

      <!-- Card 2 -->
      <div class="card">
        <div class="card-icon">
          <img src="img/570c6059165debbbc183e5b5373ff69c024ca9a6.png" alt="E-felicitări">
        </div>
        <h3>E-felicitări</h3>
        <p>În loc de flori care se ofilesc, dăruiește un cadou care crește: trimite o felicitare digitală și plantează un arbore în numele cuiva drag.</p>
        <a href="https://felicitari.planteazainromania.ro" target="_blank" class="btn btn-outline-dark btn-sm">
          Află mai multe
          <div class="btn-arrow-dark">
            <img src="img/I1_1135_1_590.svg" class="arrow-circle-dark" alt="">
            <img src="img/Group 28.svg" class="arrow-icon-dark" alt="">
          </div>
        </a>
      </div>

      <!-- Card 3 -->
      <div class="card">
        <div class="card-icon">
          <img src="img/6e8f2782a3d3bce32f78704467bd41990f3dd6f2.png" alt="Acțiuni de voluntariat">
        </div>
        <h3>Acțiuni de voluntariat</h3>
        <p>Alătură-te comunității noastre și simte bucuria de a contribui direct la un viitor sustenabil.</p>
        <a href="#" onclick="openFormModal('formulare/inscriere-voluntar.php'); return false;" class="btn btn-outline-dark btn-sm">
          Înscrie-te
          <div class="btn-arrow-dark">
            <img src="img/I1_1135_1_590.svg" class="arrow-circle-dark" alt="">
            <img src="img/Group 28.svg" class="arrow-icon-dark" alt="">
          </div>
        </a>
      </div>
      </div>
    </div>

    <!-- Tab Content: Companie -->
    <div class="tab-content active" id="tab-companie">
      <div class="cards-grid">
        <!-- Card 1: Pachete CSR / Voluntariat -->
        <div class="card">
          <div class="card-icon">
            <img src="img/voluntariat.png" alt="Pachete CSR / Voluntariat">
          </div>
          <h3>Pachete CSR / Voluntariat</h3>
          <p>Vrei să contribui la protejarea mediului și să-ți implici activ echipa? Descoperă soluții simple, eficiente și sustenabile pentru tine și angajații tăi!</p>
          <a href="#" onclick="openFormModal('formulare/formular-contact.php?type=companie'); return false;" class="btn btn-outline-dark btn-sm">
            Află mai multe
            <div class="btn-arrow-dark">
              <img src="img/I1_1135_1_590.svg" class="arrow-circle-dark" alt="">
              <img src="img/Group 28.svg" class="arrow-icon-dark" alt="">
            </div>
          </a>
        </div>

        <!-- Card 2: Magazine ecommerce -->
        <div class="card">
          <div class="card-icon">
            <img src="img/magazin.png" alt="Magazine ecommerce">
          </div>
          <h3>Magazine ecommerce</h3>
          <p>Ai un magazin online și vrei să protejezi mediul? Descoperă cea mai ușoară și inteligentă cale de a face afaceri sustenabile și cu impact pozitiv!</p>
          <a href="#" onclick="openFormModal('formulare/inscriere-magazin.php'); return false;" class="btn btn-outline-dark btn-sm">
            Înscrie-te
            <div class="btn-arrow-dark">
              <img src="img/I1_1135_1_590.svg" class="arrow-circle-dark" alt="">
              <img src="img/Group 28.svg" class="arrow-icon-dark" alt="">
            </div>
          </a>
        </div>

        <!-- Card 3: Credite de carbon -->
        <div class="card">
          <div class="card-icon">
            <img src="img/credite.png" alt="Credite de carbon">
          </div>
          <h3>Credite de carbon</h3>
          <p>În curând!</p>
          <a href="#" class="btn btn-outline-dark btn-sm">
            Înscrie-te
            <div class="btn-arrow-dark">
              <img src="img/I1_1135_1_590.svg" class="arrow-circle-dark" alt="">
              <img src="img/Group 28.svg" class="arrow-icon-dark" alt="">
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Events Section -->
<section id="section-events" class="events-section">
  <div class="container">
    <span class="section-tag">[Evenimente_în_<span>derulare</span>]</span>

    <div class="events-header">
      <h2 class="section-title">Implicarea civică este<br>o stare de spirit</h2>
      <p class="events-desc">Este normalitate, fiind acel sentiment de putință și dorință, de multe ori nemanifestat, prin care nutrim gânduri bune pentru aproapele nostru.</p>
    </div>

    <div class="events-table-wrapper">
      <div class="events-table-header">
        <div class="th-date" style="background-image: url('img/header_data.png');">Dată</div>
        <div class="th-activity" style="background-image: url('img/header_search.png');">
          <img src="img/search.png" alt="Caută" class="search-icon">
          Tipul și locația activității
          <div class="filter-dropdown-wrapper">
            <img src="img/filtru.png" alt="Filtrează" class="filter-icon" onclick="toggleFilterDropdown(event)">
            <div class="filter-dropdown" id="events-filter-dropdown">
              <label class="filter-option">
                <input type="checkbox" value="plantare" checked onchange="filterEvents()">
                <span class="checkbox-custom"></span>
                Acțiune de plantare
              </label>
              <label class="filter-option">
                <input type="checkbox" value="intretinere" checked onchange="filterEvents()">
                <span class="checkbox-custom"></span>
                Acțiune de întreținere
              </label>
            </div>
          </div>
        </div>
        <div class="th-volunteers" style="background-image: url('img/header_fonduri.png');">Voluntari de recrutat</div>
      </div>
      <table class="events-table">
        <tbody>
          <?php
          if(!empty($response_editions_actions)) {
            foreach($response_editions_actions as $action) {
              // Parse date
              $date = new DateTime($action['Date']);
              $day = $date->format('j');
              $month_names_ro = ['ianuarie', 'februarie', 'martie', 'aprilie', 'mai', 'iunie', 'iulie', 'august', 'septembrie', 'octombrie', 'noiembrie', 'decembrie'];
              $month_name = $month_names_ro[$date->format('n') - 1];

              // Calculate volunteers needed and seedlings count
              $volunteers_needed = isset($action['needed']) && $action['needed'] > 0 ? $action['needed'] : 0;
              $seedlings_count = isset($action['Number']) ? ($action['Number'] * 15) : 0;

              // Determine action type based on name
              $action_name_lower = mb_strtolower($action['Name']);
              $action_type = 'plantare'; // default
              if (strpos($action_name_lower, 'întreținere') !== false || strpos($action_name_lower, 'intretinere') !== false || strpos($action_name_lower, 'îngrijire') !== false) {
                $action_type = 'intretinere';
              }

              // Prepare event data for modal
              $eventData = [
                'id' => $action['ID'],
                'name' => $action['Name'],
                'location' => $action['LocationSimple'] ?? '',
                'date' => $action['Date'],
                'seedlings' => $seedlings_count,
                'points' => $action['Points'] ?? 0,
                'volunteersNeeded' => $volunteers_needed
              ];
              $eventJson = htmlspecialchars(json_encode($eventData), ENT_QUOTES, 'UTF-8');
          ?>
          <tr class="event-row" data-event='<?= $eventJson ?>' data-type="<?= $action_type ?>" onclick="showEventModal(this)">
            <td class="col-date"><?= $day ?> <?= $month_name ?></td>
            <td class="col-activity">
              <a href="#" onclick="event.preventDefault();">
                <?= htmlspecialchars($action['Name']) ?>
                <span class="arrow-link">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M7 17L17 7M17 7H7M17 7V17"/>
                  </svg>
                </span>
              </a>
            </td>
            <td class="col-volunteers"><?= $volunteers_needed ?></td>
          </tr>
          <?php
              // Schema.org Event structured data
          ?>
          <script type="application/ld+json">
          {
            "@context": "https://schema.org",
            "@type": "Event",
            "name": <?= json_encode($action['Name']) ?>,
            "startDate": <?= json_encode($action['Date']) ?>,
            "eventStatus": "https://schema.org/EventScheduled",
            "eventAttendanceMode": "https://schema.org/OfflineEventAttendanceMode",
            "location": {
              "@type": "Place",
              "name": <?= json_encode($action['LocationSimple'] ?? '') ?>,
              "address": {
                "@type": "PostalAddress",
                "addressLocality": <?= json_encode($action['LocationSimple'] ?? '') ?>,
                "addressCountry": "RO"
              }
            },
            "image": "https://planteazainromania.ro/img/logo.svg",
            "description": "Eveniment de plantare de copaci organizat de Asociația Creștem România Împreună. Plantăm <?= $seedlings_count ?> puieți și avem nevoie de <?= $volunteers_needed ?> voluntari.",
            "offers": {
              "@type": "Offer",
              "url": "https://planteazainromania.ro/formulare/inscriere-voluntar.php?action_id=<?= $action['ID'] ?>",
              "price": "0",
              "priceCurrency": "RON",
              "availability": "https://schema.org/InStock",
              "validFrom": <?= json_encode(date('c')) ?>
            },
            "performer": {
              "@type": "Organization",
              "name": "Asociația Creștem România Împreună",
              "url": "https://cri.org.ro"
            },
            "organizer": {
              "@type": "Organization",
              "name": "Asociația Creștem România Împreună",
              "url": "https://cri.org.ro",
              "logo": "https://planteazainromania.ro/img/logo.svg"
            }
          }
          </script>
          <?php
            }
          } else {
          ?>
          <tr>
            <td colspan="3" style="text-align: center; padding: 40px; color: #666;">Nu există evenimente active momentan.</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Event Details Modal -->
<div id="event-details-modal" class="event-modal" style="display: none;">
  <div class="event-modal-overlay" onclick="closeEventModal()"></div>
  <div class="event-modal-content">
    <button class="event-modal-close" onclick="closeEventModal()">&times;</button>
    <div class="event-modal-points">
      <div class="star-icon">
        <img src="img/Ellipse 277.svg" class="star-bg" alt="">
        <img src="img/Star 1.svg" class="star" alt="">
      </div>
      <span id="modal-event-points">10 puncte</span>
    </div>
    <div class="event-modal-body">
      <div class="event-modal-left">
        <span class="event-modal-date" id="modal-event-date">iun 07</span>
        <h3 class="event-modal-location" id="modal-event-location">Igris, Timiș</h3>
        <span class="event-modal-type" id="modal-event-type">Acțiune de întreținere</span>
        <span class="event-modal-seedlings" id="modal-event-seedlings">4860 puieți</span>
      </div>
      <div class="event-modal-right">
        <div class="event-modal-volunteers">
          <span>Mai avem nevoie de:</span>
          <strong id="modal-event-volunteers">161 voluntari</strong>
        </div>
        <a href="#" id="modal-event-signup" class="btn btn-outline-dark btn-sm" onclick="closeEventModal(); return true;">
          Înscrie-te
          <div class="btn-arrow-dark">
            <img src="img/I1_1135_1_590.svg" class="arrow-circle-dark" alt="">
            <img src="img/Group 28.svg" class="arrow-icon-dark" alt="">
          </div>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Gallery Section -->
<section id="section-gallery" class="gallery-section">
  <div class="container">
    <span class="section-tag">[Galerie_de_<span>imagini</span>]</span>
    <h2 class="section-title">Așa arată momentele de<br>neuitat din edițiile trecute</h2>
    <p class="gallery-desc">Edițiile anterioare ale proiectului „Plantează în România" au adus împreună mii de voluntari din toată țara.</p>

    <div class="gallery-grid">
      <?php
      // Get all images from poze_slider folder
      $slider_images = glob('img/poze_slider/*.{jpg,jpeg,png,JPG,JPEG,PNG}', GLOB_BRACE);

      // Shuffle to get random order
      shuffle($slider_images);

      // Take only first 5 images
      $selected_images = array_slice($slider_images, 0, 5);

      // First image is large
      $first = true;
      foreach($selected_images as $img_path) {
        $item_class = $first ? 'gallery-item large' : 'gallery-item';
        $first = false;
        $alt_text = basename($img_path, '.' . pathinfo($img_path, PATHINFO_EXTENSION));
      ?>
        <div class="<?= $item_class ?>">
          <img src="<?= htmlspecialchars($img_path) ?>" alt="<?= htmlspecialchars($alt_text) ?>" loading="lazy">
        </div>
      <?php
      }
      ?>
    </div>
  </div>
</section>

<!-- Team Section -->
<section id="section-team" class="team-section">
  <div class="container">
    <div class="team-header">
      <div class="team-header-left">
        <span class="section-tag">[Mereu_<span>alături</span>]</span>
        <h2 class="section-title">Descoperă persoanele<br>din spatele proiectelor</h2>
      </div>
      <div class="team-header-right">
        <p class="team-desc">Echipa noastră de coordonare gestionează și implementează proiectele Plantează în România la nivel național, asigurând organizarea, logistica și colaborarea cu partenerii locali.</p>
      </div>
    </div>

    <div class="team-slider-wrapper">
      <button class="team-nav-btn team-prev" onclick="slideTeam(-1)">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M15 18l-6-6 6-6"/>
        </svg>
      </button>

      <div class="team-slider-container">
        <div class="team-slider" id="team-slider">
        <?php
        // Team members data - can be replaced with API call later
        $team_members = [
          [
            'name' => 'Cosmin',
            'role' => 'coordonator regional',
            'description' => 'Sunt implicat activ în proiecte de ecologizare și plantare în toată țara și coordonez echipe locale de voluntari. Mă ocup de organizarea logistică a evenimentelor, de comunicarea cu partenerii locali și de mobilizarea comunităților pentru acțiuni de mediu. Cred cu tărie că fiecare copac plantat este un pas spre un viitor mai verde și că împreună putem face o diferență reală pentru planeta noastră.',
            'image' => 'img/cosmin.png',
            'social' => ['email' => '#', 'instagram' => '#', 'linkedin' => '#']
          ],
          [
            'name' => 'Gabriela',
            'role' => 'coordonator proiecte',
            'description' => 'Coordonez proiecte de plantare și campanii de conștientizare ecologică și colaborez cu școli, ONG-uri și voluntari din diferite comunități. Mă implic direct în organizarea acțiunilor și îmi place să fiu prezentă pe teren, alături de oameni. Cred că schimbarea începe cu pași mici și că educația și implicarea comunității sunt esențiale pentru a construi, în timp, un viitor mai verde și mai sănătos pentru toți.',
            'image' => 'img/gabriela.png',
            'social' => ['email' => '#']
          ],
          [
            'name' => 'Albert',
            'role' => 'organizator evenimente de plantare',
            'description' => 'Sunt motivat de dorința de a lăsa generațiilor viitoare un mediu mai curat și mai sănătos. Planific și coordonez proiecte de împădurire, asigurându-mă că fiecare eveniment decurge fără probleme. Lucrez îndeaproape cu voluntarii și partenerii locali pentru a identifica zonele care au cea mai mare nevoie de reîmpădurire și pentru a transforma fiecare acțiune într-o experiență memorabilă pentru toți participanții.',
            'image' => 'img/albert.png',
            'social' => ['email' => '#', 'linkedin' => '#']
          ]
        ];

        $index = 0;
        foreach($team_members as $member) {
          $isActive = ($index === 1); // Gabriela (index 1) is active by default
        ?>
        <div class="team-card<?= $isActive ? ' active' : '' ?>">
          <div class="team-card-image">
            <img src="<?= htmlspecialchars($member['image']) ?>" alt="<?= htmlspecialchars($member['name']) ?>">
          </div>
          <div class="team-card-content">
            <h3 class="team-member-name"><?= htmlspecialchars($member['name']) ?></h3>
            <span class="team-member-role"><?= htmlspecialchars($member['role']) ?></span>
            <p class="team-member-desc"><?= htmlspecialchars($member['description']) ?></p>
            <div class="team-card-footer">
              <div class="team-social">
                <?php if(isset($member['social']['email'])) { ?>
                  <a href="<?= $member['social']['email'] ?>" class="social-icon"><img src="img/gmail.svg" alt="Email"></a>
                <?php } ?>
                <?php if(isset($member['social']['instagram'])) { ?>
                  <a href="<?= $member['social']['instagram'] ?>" class="social-icon"><img src="img/instagram-icon.svg" alt="Instagram"></a>
                <?php } ?>
                <?php if(isset($member['social']['linkedin'])) { ?>
                  <a href="<?= $member['social']['linkedin'] ?>" class="social-icon"><img src="img/linkedin.svg" alt="LinkedIn"></a>
                <?php } ?>
              </div>
              <button class="team-arrow-link" onclick="toggleTeamCard(this)">
                <img src="img/sageata_negru.svg" class="arrow-black" alt="">
                <img src="img/sageata_verde.svg" class="arrow-green" alt="">
              </button>
            </div>
          </div>
        </div>
        <?php $index++; } ?>
        </div>
      </div>

      <button class="team-nav-btn team-next" onclick="slideTeam(1)">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 18l6-6-6-6"/>
        </svg>
      </button>
    </div>
  </div>
</section>

<!-- Donation Section -->
<section id="section-donation" class="donation-section">
  <div class="container">
    <span class="donation-tag">[Donează_un_<span>arbore</span>]</span>

    <!-- First Row: Title + Benefits (left) | Description (right) -->
    <div class="donation-header-row">
      <div class="donation-header-left">
        <h2 class="section-title">Donează pentru un<br>viitor sustenabil</h2>
        <div class="donation-benefit">
          <div class="benefit-bar"></div>
          <p class="benefit-text">Primești din partea noastră o diplomă de donator implicat în proiect (transmisă pe email), alături de ID-urile arborilor plantați în numele tău și detalii despre locația exactă în care aceștia vor prinde rădăcini.</p>
        </div>
      </div>
      <div class="donation-header-right">
        <p class="donation-description">Cu doar 5 EUR, contribui direct la dezvoltarea unor proiecte sustenabile care promovează educația de mediu, implică comunitatea și creează o societate mai bună.</p>
      </div>
    </div>

    <!-- Second Row: Card Form (left) | Bank Transfer (right) -->
    <div class="donation-layout">
      <div class="donation-left">
        <div class="payment-titles-row">
          <h3 class="payment-section-title">Card</h3>
        </div>
        <div class="line-div"></div>

        <form class="donation-form" method="POST" action="">
          <input type="hidden" name="perioada" id="perioada_input" value="2">
          <input type="hidden" name="pay_mode" id="pay_mode_input" value="2">
          <input type="hidden" name="shipping_type" value="person">
          <input type="hidden" name="shipping_first_name" value="">
          <input type="hidden" name="shipping_last_name" value="">
          <input type="hidden" name="shipping_address" value="">
          <input type="hidden" name="shipping_email" value="">
          <input type="hidden" name="shipping_mobile_phone" value="">

          <div class="form-row-dual">
            <div class="form-group">
              <input type="text" name="name" placeholder="Nume, prenume" class="form-input" required>
            </div>
            <div class="form-group">
              <label class="form-label-inline">Alege frecvența donației</label>
            </div>
          </div>

          <div class="form-row-dual">
            <div class="form-group">
              <input type="tel" name="telefon" placeholder="Telefon" class="form-input" required>
            </div>
            <div class="form-group">
              <div class="freq-toggle">
                <button type="button" class="freq-btn active" data-perioada="2">Unică</button>
                <button type="button" class="freq-btn" data-perioada="1">Lunară</button>
              </div>
            </div>
          </div>

          <div class="form-row-dual">
            <div class="form-group">
              <input type="email" name="email" placeholder="Email" class="form-input" required>
            </div>
            <div class="form-group">
              <label class="form-label-inline">Suma</label>
            </div>
          </div>

          <div class="form-row-dual">
            <div class="form-group">
              <input type="text" name="mesaj" placeholder="Mesaj" class="form-input">
            </div>
            <div class="form-group amount-group-inline">
              <div class="amount-input-wrapper">
                <input type="number" name="suma" class="amount-input" value="" required>
                <select class="currency-select" name="currency">
                  <option value="RON">RON</option>
                  <option value="EUR">EUR</option>
                  <option value="USD">USD</option>
                </select>
              </div>
            </div>
          </div>

          <label class="form-label-block">Metoda de plată</label>
          <div class="payment-methods-row">
            <label class="payment-option">
              <input type="radio" name="payment" value="1" data-pay-mode="1">
              <img src="img/f0d1f49c975175d1919327378d3bd64aa63d6188.png" alt="PayPal">
            </label>
            <label class="payment-option">
              <input type="radio" name="payment" value="2" data-pay-mode="2" checked>
              <img src="img/d22d97255e9e9a779215109002afde76f6f0ce13.png" alt="Visa Mastercard">
            </label>
          </div>

          <label class="checkbox-label">
            <input type="checkbox" name="termeni_plata" value="1" required>
            <span>Sunt de acord cu <a href="#modal-termeni">termenii și condițiile</a> acestui site</span>
          </label>

          <div class="form-footer-row">
            <button class="btn btn-primary main-button main-button-lite-bg-form" type="submit" name="doneaza">
              <span>DONEAZĂ</span>
              <div>
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12.4453 11.8965L12.4453 1.1377L1.68653 1.1377" stroke="#F5F5F5" stroke-width="2"/>
                  <rect x="11.2324" y="1" width="1.91248" height="15.8845" transform="rotate(45 11.2324 1)" fill="#F5F5F5"/>
                </svg>
              </div>
            </button>
          </div>
        </form>
      </div>

      <div class="donation-right">
        <div class="payment-titles-row">
          <h3 class="payment-section-title">Virament bancar</h3>
        </div>
        <div class="line-div"></div>

        <div class="bank-details">
          <p><strong>Detalii cont bancar:</strong></p>
          <p>Asociația Creștem România Împreună</p>
          <p>CIF: 34521305</p>
          <p>RO14 BTRL RONC RT05 1252 4901</p>
          <p>str. Ciucaș nr. 54, Săcele Transilvania Brașov</p>
        </div>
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
        <img src="img/a7a2b0c7ab160065932ab57831c96b1c85cba583.png" alt="Bimbo">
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

<!-- Modals placeholder -->
<div id="modals-container"></div>

</div>

<script>
// Tab functionality
document.addEventListener('DOMContentLoaded', function() {
  const tabButtons = document.querySelectorAll('.tab-btn');
  const tabContents = document.querySelectorAll('.tab-content');
  const tabLine = document.querySelector('.tab-line');

  function moveTabLine(button) {
    const buttonRect = button.getBoundingClientRect();
    const tabsRect = button.parentElement.getBoundingClientRect();
    const leftPosition = buttonRect.left - tabsRect.left;
    const buttonWidth = buttonRect.width;

    tabLine.style.width = buttonWidth + 'px';
    tabLine.style.transform = `translateX(${leftPosition}px)`;
  }

  // Initialize line position on page load
  const activeButton = document.querySelector('.tab-btn.active');
  if (activeButton) {
    moveTabLine(activeButton);
  }

  tabButtons.forEach(button => {
    button.addEventListener('click', function() {
      const targetTab = this.getAttribute('data-tab');

      // Remove active class from all buttons and contents
      tabButtons.forEach(btn => btn.classList.remove('active'));
      tabContents.forEach(content => content.classList.remove('active'));

      // Add active class to clicked button and corresponding content
      this.classList.add('active');
      document.getElementById('tab-' + targetTab).classList.add('active');

      // Move the line under the active button
      moveTabLine(this);
    });
  });

  // Frequency toggle functionality
  const freqButtons = document.querySelectorAll('.freq-btn');
  freqButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      e.preventDefault();
      const parent = this.parentElement;
      parent.querySelectorAll('.freq-btn').forEach(btn => btn.classList.remove('active'));
      this.classList.add('active');

      // Update hidden input for perioada
      const perioada = this.getAttribute('data-perioada');
      const perioadaInput = document.getElementById('perioada_input');
      if (perioadaInput && perioada) {
        perioadaInput.value = perioada;
      }
    });
  });

  // Payment method selection functionality
  const paymentRadios = document.querySelectorAll('input[name="payment"]');
  paymentRadios.forEach(radio => {
    radio.addEventListener('change', function() {
      const payMode = this.getAttribute('data-pay-mode');
      const payModeInput = document.getElementById('pay_mode_input');
      if (payModeInput && payMode) {
        payModeInput.value = payMode;
      }
    });
  });

  // Auto-populate shipping address from billing
  const donationForm = document.querySelector('.donation-form');
  if (donationForm) {
    donationForm.addEventListener('submit', function(e) {
      // Populate shipping fields with billing data before submit
      const name = document.querySelector('input[name="name"]').value;
      const email = document.querySelector('input[name="email"]').value;
      const telefon = document.querySelector('input[name="telefon"]').value;

      document.querySelector('input[name="shipping_first_name"]').value = name;
      document.querySelector('input[name="shipping_email"]').value = email;
      document.querySelector('input[name="shipping_mobile_phone"]').value = telefon;
    });
  }
});
</script>

<script>
// Modal functionality for donation form
document.addEventListener('DOMContentLoaded', function() {
  // Get modal element
  const modal = document.getElementById('doneaza');

  if (!modal) return;

  // Get all buttons that should open the modal
  const openButtons = document.querySelectorAll('[data-toggle="modal"][data-target="#doneaza"]');

  // Get close button
  const closeButton = modal.querySelector('[data-dismiss="modal"]');

  // Open modal function
  function openModal() {
    modal.classList.add('show');
    modal.style.display = 'block';
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');

    // Add backdrop
    const backdrop = document.createElement('div');
    backdrop.className = 'modal-backdrop fade show';
    backdrop.id = 'modal-backdrop-doneaza';
    document.body.appendChild(backdrop);

    // Close on backdrop click
    backdrop.addEventListener('click', closeModal);
  }

  // Close modal function
  function closeModal() {
    modal.classList.remove('show');
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');

    // Remove backdrop
    const backdrop = document.getElementById('modal-backdrop-doneaza');
    if (backdrop) {
      backdrop.remove();
    }
  }

  // Add click listeners to open buttons
  openButtons.forEach(function(button) {
    button.addEventListener('click', function(e) {
      e.preventDefault();
      openModal();
    });
  });

  // Add click listener to close button
  if (closeButton) {
    closeButton.addEventListener('click', function(e) {
      e.preventDefault();
      closeModal();
    });
  }

  // Close on ESC key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modal.classList.contains('show')) {
      closeModal();
    }
  });
});
</script>

<!-- Modal Donație -->
<div class="modal fade" id="doneaza" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="section-title">[Donează_un_<span>arbore</span>]</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="5.50098" y="0.00976562" width="28.8302" height="7.77959" rx="2" transform="rotate(45 5.50098 0.00976562)" fill="#F84141"/>
            <rect x="26.0941" y="5.50098" width="28.8302" height="7.77959" rx="2" transform="rotate(135 26.0941 5.50098)" fill="#F84141"/>
          </svg>
        </button>
      </div>

      <div class="modal-body">
        <div class="donation-header-row">
          <div class="donation-header-left">
            <h4 class="section-sub-title">Donează pentru un<br>viitor sustenabil</h4>
            <p class="section-sub-title-r border-strip" style="padding-top: 0;">Primești din partea noastră o diplomă de donator implicat în proiect (transmisă pe email), alături de ID-urile arborilor plantați în numele tău și detalii despre locația exactă în care aceștia vor prinde rădăcini.</p>
          </div>
          <div class="donation-header-right">
            <p class="section-sub-title-r">Cu doar 5 EUR, contribui direct la dezvoltarea unor proiecte sustenabile care promovează educația de mediu, implică comunitatea și creează o societate mai bună.</p>
          </div>
        </div>

        <div class="donation-layout">
          <div class="donation-left">
            <h6 class="section-mini-title">Card</h6>

            <form class="donation-form" method="POST" action="">
              <input type="hidden" name="perioada" id="perioada_input_modal" value="2">
              <input type="hidden" name="pay_mode" id="pay_mode_input_modal" value="2">
              <input type="hidden" name="shipping_type" value="person">
              <input type="hidden" name="shipping_first_name" value="">
              <input type="hidden" name="shipping_last_name" value="">
              <input type="hidden" name="shipping_address" value="">
              <input type="hidden" name="shipping_email" value="">
              <input type="hidden" name="shipping_mobile_phone" value="">

              <div class="form-row-dual">
                <div class="form-group mb-4">
                  <input type="text" name="name" placeholder="Nume, prenume" class="form-input" required>
                </div>
                <div class="form-group mb-4">
                  <p class="section-sub-title-r" style="padding-top: 0; padding-bottom: 7px;">Alege frecvența donației</p>
                  <div class="freq-toggle">
                    <input type="radio" id="one-time-modal" name="perioada" value="2" checked>
                    <label for="one-time-modal">Unică</label>
                    <input type="radio" id="monthly-modal" name="perioada" value="1">
                    <label for="monthly-modal">Lunară</label>
                    <span class="slider"></span>
                  </div>
                </div>
              </div>

              <div class="form-row-dual">
                <div class="form-group mb-4">
                  <input type="tel" name="telefon" placeholder="Telefon" class="form-input" required>
                </div>
                <div class="form-group mb-4">
                  <p class="section-sub-title-r" style="padding-top: 0; padding-bottom: 7px;">Suma</p>
                  <div class="amount-input-wrapper">
                    <input type="number" name="suma" class="amount-input" placeholder="Suma" value="" required>
                    <select class="currency-select lite-bg-select" name="currency">
                      <option value="RON">RON</option>
                      <option value="EUR">EUR</option>
                      <option value="USD">USD</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="form-row-dual">
                <div class="form-group mb-4">
                  <input type="email" name="email" placeholder="Email" class="form-input" required>
                </div>
                <div class="form-group mb-4">
                  <p class="section-sub-title-r" style="padding-top: 7px;">Metoda de plată</p>
                </div>
              </div>

              <div class="form-row-dual">
                <div class="form-group mb-4">
                  <input type="text" name="mesaj" placeholder="Mesaj" class="form-input">
                </div>
                <div class="form-group mb-4"></div>
              </div>
              <div class="payment-methods-row">
                <label class="payment-option">
                  <input type="radio" name="payment" value="1" data-pay-mode="1">
                  <img src="img/f0d1f49c975175d1919327378d3bd64aa63d6188.png" alt="PayPal">
                </label>
                <label class="payment-option">
                  <input type="radio" name="payment" value="2" data-pay-mode="2" checked>
                  <img src="img/d22d97255e9e9a779215109002afde76f6f0ce13.png" alt="Visa Mastercard">
                </label>
              </div>

              <label class="checkbox-label">
                <input type="checkbox" name="termeni_plata" value="1" required>
                <span>Sunt de acord cu <a href="#modal-termeni">termenii și condițiile</a> acestui site</span>
              </label>

              <div class="form-footer-row">
                <button class="btn btn-primary main-button main-button-lite-bg-form" type="submit" name="doneaza">
                  <span>DONEAZĂ</span>
                  <div>
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M12.4453 11.8965L12.4453 1.1377L1.68653 1.1377" stroke="#F5F5F5" stroke-width="2"/>
                      <rect x="11.2324" y="1" width="1.91248" height="15.8845" transform="rotate(45 11.2324 1)" fill="#F5F5F5"/>
                    </svg>
                  </div>
                </button>
              </div>
            </form>
          </div>

          <div class="donation-right">
            <h6 class="section-mini-title">Virament bancar</h6>

            <div class="bank-details">
              <p><strong>Detalii cont bancar:</strong></p>
              <p>Asociația Creștem România Împreună</p>
              <p>CIF: 34521305</p>
              <p>RO14 BTRL RONC RT05 1252 4901</p>
              <p>str. Ciucaș nr. 54, Săcele Transilvania Brașov</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
/* Modal Styles */
.modal .modal-header {
  border-bottom: 0;
  position: relative;
  padding-top: 5px;
  margin-bottom: 0;
}

.modal .close {
  border: none;
  background: transparent;
  position: absolute;
  right: 0;
  top: 10px;
  z-index: 9;
  cursor: pointer;
  padding: 0;
  transition: transform 0.2s ease;
}

.modal .close:hover {
  transform: scale(1.1);
}

.modal-content {
  background-color: #F2F2F2;
  border-radius: 20px;
  box-shadow: 0 10px 60px rgba(0, 0, 0, 0.2);
  border: none;
  padding: 50px 60px;
}

.modal-body {
  padding: 0;
  max-height: 85vh;
  overflow-y: auto;
}

.modal-dialog.modal-xl {
  max-width: 1200px;
  margin: 30px auto;
}

/* Section Titles */
.modal .section-title {
  color: #28282A;
  font-family: "Geist Mono", monospace;
  font-size: 16px;
  font-style: normal;
  font-weight: 500;
  line-height: normal;
  margin-bottom: 20px;
}

.modal .section-title span {
  color: #4DB8A2;
}

.modal .section-sub-title {
  color: #28282A;
  font-family: Geist, sans-serif;
  font-size: clamp(36px, 5.2vw, 60px);
  font-style: normal;
  font-weight: 600;
  line-height: normal;
  margin-bottom: 15px;
}

.modal .section-sub-title-r {
  color: #28282A;
  font-family: Geist, sans-serif;
  font-size: 18px;
  font-style: normal;
  font-weight: 300;
  line-height: normal;
  padding-top: 20px;
}

.modal .section-mini-title {
  color: #28282A;
  font-family: Geist, sans-serif;
  font-size: 18px;
  font-style: normal;
  font-weight: 500;
  line-height: normal;
  border-bottom: 2px solid #4DB8A2;
  display: inline-block;
  padding-bottom: 5px;
  margin-bottom: 20px;
}

/* Border Strip */
.modal .border-strip {
  position: relative;
  padding-left: 20px;
  padding-right: 40%;
}

.modal .border-strip:before {
  content: "";
  position: absolute;
  left: 0;
  top: 0;
  background: #4DB8A2;
  width: 11px;
  height: 100%;
}

/* Modal donation layout */
.modal .donation-header-row {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 40px;
  margin-bottom: 45px;
}

.modal .donation-layout {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 60px;
}

.modal .payment-titles-row {
  margin-bottom: 15px;
}

.modal .line-div {
  width: 100%;
  height: 2px;
  background-color: #4DB8A2;
  margin-bottom: 30px;
}

/* Modal form styles */
.modal .donation-form .form-row-dual {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 15px;
}

.modal .form-group {
  display: flex;
  flex-direction: column;
}

.modal .form-input {
  padding: 0;
  border: none;
  border-bottom: 1px solid #28282A;
  background: transparent;
  font-size: 15px;
  color: #28282A;
  font-family: 'Geist', sans-serif;
  outline: none;
  transition: border-color 0.3s ease;
  height: 40px;
}

.modal .form-input:focus {
  border-bottom-color: #4DB8A2;
}

.modal .form-input::placeholder {
  color: #28282A;
  opacity: 1;
}

.modal .form-label-inline {
  font-size: 15px;
  color: #28282A;
  margin-bottom: 8px;
  font-weight: 400;
}

.modal .freq-toggle {
  position: relative;
  display: inline-flex;
  border: 1px solid #28282A;
  border-radius: 999px;
  overflow: hidden;
  background: #f4f4f4;
  width: 100%;
  height: 34px;
  font-family: 'Geist', sans-serif;
  margin-top: -3px;
}

.modal .freq-toggle input {
  display: none;
}

.modal .freq-toggle label {
  flex: 1;
  text-align: center;
  line-height: 25px;
  z-index: 2;
  cursor: pointer;
  font-weight: 500;
  color: #28282A;
  font-size: 14px;
}

.modal .freq-toggle .slider {
  position: absolute;
  top: 0;
  left: 0;
  width: 50%;
  height: 100%;
  background: #45b8a7;
  border-radius: 999px;
  transition: left 0.3s ease;
  z-index: 1;
}

.modal .freq-toggle input:checked + label {
  color: white;
}

.modal .freq-toggle input:first-of-type:checked ~ .slider {
  left: 0%;
}

.modal .freq-toggle input:last-of-type:checked ~ .slider {
  left: 50%;
}

.modal .amount-group-inline {
  display: flex;
  align-items: flex-end;
}

.modal .amount-input-wrapper {
  display: flex;
  align-items: center;
  gap: 10px;
  border-bottom: 1px solid #28282A;
  flex: 1;
  padding-bottom: 5px;
}

.modal .amount-input {
  flex: 1;
  border: none;
  background: transparent;
  font-size: 15px;
  color: #28282A;
  font-family: 'Geist', sans-serif;
  outline: none;
  padding: 0;
}

.modal .currency-select {
  border: none;
  background: transparent;
  font-size: 15px;
  color: #28282A;
  font-family: 'Geist', sans-serif;
  outline: none;
  cursor: pointer;
  padding: 0;
}

.modal .form-label-block {
  font-size: 15px;
  color: #28282A;
  margin-bottom: 15px;
  margin-top: 10px;
  display: block;
  font-weight: 400;
}

.modal .payment-methods-row {
  display: flex;
  gap: 20px;
  margin-bottom: 30px;
}

.modal .payment-option {
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 0;
}

.modal .payment-option input[type="radio"] {
  width: 17px;
  height: 17px;
  border: 0.687px solid #28282A;
  cursor: pointer;
  margin: 0;
  flex-shrink: 0;
}

.modal .payment-option input[type="radio"]:checked {
  background: #4DB8A2;
  border-color: #4DB8A2;
}

.modal .payment-option input[type="radio"]:focus {
  box-shadow: none;
  outline: none;
}

.modal .payment-option img {
  height: 30px;
  width: auto;
}

.modal .form-footer-row {
  margin-bottom: 20px;
}

.modal .main-button {
  
  border-radius: 30px;
  border: 1px solid #28282A;
  background-color: transparent;
  padding: 5px 5px 5px 24px;
  display: inline-flex;
  align-items: center;
  justify-content: space-between;
  cursor: pointer;
  transition: all 0.3s;
}

.modal .main-button span {
  color: rgba(40, 40, 42, 1);
  margin-right: 10px;
  font-family: Geist, sans-serif;
  font-size: 16px;
  font-style: normal;
  font-weight: 500;
  line-height: normal;
}

.modal .main-button div {
  background-color: rgba(77, 184, 162, 1);
  width: 33px;
  height: 33px;
  border-radius: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.8s ease;
  flex-shrink: 0;
}

.modal .main-button div svg path {
  stroke: #ffffff;
}

.modal .main-button div svg rect {
  fill: #ffffff;
}

.modal .main-button:hover {
  background-color: #28282A;
}

.modal .main-button:hover span {
  color: #ffffff;
}

.modal .main-button:hover div {
  background-color: #ffffff;
}

.modal .main-button:hover div svg path {
  stroke: #28282A;
}

.modal .main-button:hover div svg rect {
  fill: #28282A;
}

.modal .checkbox-label {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  font-size: 13px;
  color: #28282A;
  cursor: pointer;
}

.modal .checkbox-label input[type="checkbox"] {
  margin-top: 3px;
  cursor: pointer;
}

.modal .checkbox-label a {
  color: #4DB8A2;
  text-decoration: underline;
}

/* Bank details section */
.modal .donation-right {
  display: flex;
  flex-direction: column;
}

.modal .bank-details {
  
  padding: 25px;
  border-radius: 12px;
  margin-top: 0;
  flex: 1;
}

.modal .bank-details p {
  margin: 8px 0;
  font-size: 15px;
  color: #28282A;
  line-height: 1.6;
}

.modal .bank-details p:first-child {
  margin-top: 0;
}

.modal .bank-details p:last-child {
  margin-bottom: 0;
}

.modal .bank-details strong {
  font-weight: 600;
}

/* Mobile responsive */
@media (max-width: 768px) {
  .modal-dialog.modal-xl {
    max-width: 95%;
    margin: 10px auto;
  }

  .modal-header {
    padding: 25px 25px 15px;
  }

  .modal-body {
    padding: 20px 25px 30px;
  }

  .modal .donation-header-row {
    grid-template-columns: 1fr;
    gap: 25px;
  }

  .modal .donation-header-left h2 {
    font-size: 32px;
  }

  .modal .donation-layout {
    grid-template-columns: 1fr;
    gap: 40px;
  }

  .modal .donation-form .form-row-dual {
    grid-template-columns: 1fr;
    
  }

  .modal .payment-methods-row {
    flex-direction: column;
  }

  .modal .payment-option {
    width: 100%;
  }
}
</style>

<!-- Calendar Events Modal -->
<div id="calendar-events-modal" class="calendar-modal" style="display: none;">
  <div class="calendar-modal-overlay" onclick="closeCalendarModal()"></div>
  <div class="calendar-modal-content">
    <div class="calendar-modal-header">
      <h3 id="calendar-modal-title">Evenimente</h3>
      <button class="calendar-modal-close" onclick="closeCalendarModal()">&times;</button>
    </div>
    <div class="calendar-modal-body" id="calendar-modal-events">
      <!-- Events will be inserted here dynamically -->
    </div>
  </div>
</div>

<!-- Form Modal (iframe-based) -->
<div id="form-modal" class="form-modal" style="display: none;">
  <div class="form-modal-overlay" onclick="closeFormModal()"></div>
  <div class="form-modal-content">
    <button class="form-modal-close" onclick="closeFormModal()">&times;</button>
    <div class="form-modal-body">
      <iframe id="form-modal-iframe" src="" frameborder="0"></iframe>
    </div>
  </div>
</div>

</body>
</html>
