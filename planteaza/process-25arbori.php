<?php
// Process form submission for 25 de arbori
// Separate file to avoid conflicts with donation form

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("libs/includes.php");
$connection = new mysqlClass();

// Check if form was submitted
if(!isset($_POST['action']) || $_POST['action'] != '50_arbori') {
    header('Location: 25-de-arbori-plantari-la-tine-acasa.php?error=invalid_request');
    exit;
}

// Validate checkbox (terms and conditions)
if(empty($_POST['checkbox']) || !is_array($_POST['checkbox'])) {
    header('Location: 25-de-arbori-plantari-la-tine-acasa.php?error=terms_not_accepted');
    exit;
}

// Load Mobilpay classes from Payment_OLD (same as donation form)
require_once __DIR__ . '/libs/classes/Mobilpay/Payment_OLD/Request/Abstract.php';
require_once __DIR__ . '/libs/classes/Mobilpay/Payment_OLD/Invoice.php';
require_once __DIR__ . '/libs/classes/Mobilpay/Payment_OLD/Address.php';
require_once __DIR__ . '/libs/classes/Mobilpay/Payment_OLD/Request/Card.php';

// Fix for PHP7+ openssl_seal - create extended class (same as donation form)
if(!class_exists('Mobilpay_Payment_Request_Card_PHP7')) {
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

// Extract form data
$nume = trim($_POST['nume'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$email = trim($_POST['email'] ?? '');
$judet = $_POST['judet'] ?? '';
$localitate = $_POST['localitate'] ?? '';
$adresa_plantare = trim($_POST['adresa_plantare'] ?? '');
$coordonate = trim($_POST['coordonatexyz'] ?? '');
$tip_persoana = $_POST['tippersoana'] ?? 'Persoana Fizica';
$nume_institutie = trim($_POST['nume_institutie'] ?? '');
$cupon = trim($_POST['cupon'] ?? '');

// Split nume into prenume and nume (first word = prenume, rest = nume)
$nume_parts = explode(' ', $nume, 2);
$prenume = $nume_parts[0] ?? '';
$nume_familia = $nume_parts[1] ?? $nume_parts[0];

// Validate required fields
if(empty($nume) || empty($email) || empty($telefon)) {
    header('Location: 25-de-arbori-plantari-la-tine-acasa.php?error=missing_fields');
    exit;
}

if(empty($coordonate)) {
    header('Location: 25-de-arbori-plantari-la-tine-acasa.php?error=no_location');
    exit;
}

// Get species data
$specii = array();
if(isset($_POST['specie']) && is_array($_POST['specie'])) {
    foreach($_POST['specie'] as $specie_id => $cantitate) {
        if($cantitate > 0) {
            $specii[$specie_id] = intval($cantitate);
        }
    }
}

$total_puieti = array_sum($specii);

// Validate total
if($total_puieti == 0) {
    header('Location: 25-de-arbori-plantari-la-tine-acasa.php?error=no_trees');
    exit;
}

// Get active edition
$sql_editie = 'SELECT * FROM editii where data_start <= "'.date("Y-m-d").'" and data_end > "'.date("Y-m-d").'" and status = 1 ';
$editie = $connection->fetch_one($sql_editie);

// Insert into 50arbori table
$params_arbori = array(
    'nume' => $nume_familia,
    'prenume' => $prenume,
    'telefon' => $telefon,
    'email' => $email,
    'judet' => $judet,
    'localitate' => $localitate,
    'adresa_plantare' => $adresa_plantare,
    'coordonate' => $coordonate,
    'tip_persoana' => $tip_persoana,
    'nume_institutie' => $nume_institutie,
    'cupon' => $cupon,
    'editie' => $editie['id'] ?? 0,
    'nr_copaci' => $total_puieti,
    'specii_comandate' => json_encode($_POST['specie'] ?? array()),
    'data' => date('Y-m-d H:i:s'),
    'platit' => 0
);

$inscriere_id = $connection->insert("50arbori", $params_arbori);

// Update species quantities
foreach($specii as $puiet_id => $cantitate) {
    $puiet_data = $connection->fetch_one('SELECT * FROM puieti WHERE id=?', array($puiet_id));
    if($puiet_data) {
        $ramase = $puiet_data['ramase'] - $cantitate;
        $connection->execute_query('UPDATE puieti SET ramase = ? WHERE id = ?', array($ramase, $puiet_id));
    }
}

// Create payment record
$suma = 25; // Taxa de transport

// Check cupon
if(!empty($cupon)) {
    $cupon_valid = $connection->fetch_one('SELECT * FROM cupoane WHERE cod=? AND activ=1', array($cupon));
    if($cupon_valid) {
        $suma = 0;
    }
}

if($suma > 0) {
    // Create MobilPay payment
    $params_plata = array(
        'type' => '25arbori',
        'suma' => $suma,
        'Nume' => $nume . ' ' . $prenume,
        'Email' => $email,
        'Telefon' => $telefon,
        'id_inscriere' => $inscriere_id,
        'confirmat' => 0,
        'platit' => 0
    );

    $plata_id = $connection->insert("plati", $params_plata);

    // MobilPay setup
    $paymentUrl = 'https://secure.mobilpay.ro';
    $x509FilePath = 'libs/ajax/live.QEEL-RGBV-LTLT-UEQH-3KB5.public.cer';

    try {
        $objPmReqCard = new Mobilpay_Payment_Request_Card_PHP7();
        $objPmReqCard->signature = 'QEEL-RGBV-LTLT-UEQH-3KB5';
        $objPmReqCard->orderId = $plata_id;
        $objPmReqCard->confirmUrl = 'https://planteazainromania.ro/libs/ajax/confirm_card.php?arbori25=da';
        $objPmReqCard->returnUrl = 'https://planteazainromania.ro/thank-you.php?source=25arbori&orderId=' . $inscriere_id;

        $objPmReqCard->invoice = new Mobilpay_Payment_Invoice();
        $objPmReqCard->invoice->currency = 'RON';
        $objPmReqCard->invoice->amount = $suma;
        $objPmReqCard->invoice->details = 'Plata online - Plantează în România - 25 de arbori - Transport #' . $plata_id;

        $billingAddress = new Mobilpay_Payment_Address();
        $billingAddress->type = 'person';
        $billingAddress->firstName = $prenume;
        $billingAddress->lastName = $nume_familia;
        $billingAddress->address = $adresa_plantare;
        $billingAddress->email = $email;
        $billingAddress->mobilePhone = $telefon;
        $objPmReqCard->invoice->setBillingAddress($billingAddress);

        $shippingAddress = new Mobilpay_Payment_Address();
        $shippingAddress->type = 'person';
        $shippingAddress->firstName = $prenume;
        $shippingAddress->lastName = $nume_familia;
        $shippingAddress->address = $adresa_plantare;
        $shippingAddress->email = $email;
        $shippingAddress->mobilePhone = $telefon;
        $objPmReqCard->invoice->setShippingAddress($shippingAddress);

        $objPmReqCard->encrypt($x509FilePath);

        $form = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Redirecționare către plată</title>
        </head>
        <body>
        <script>
        window.onload = function(){
            document.forms["formular"].submit();
        }
        </script>
        <form name="frmPaymentRedirect" id="formular" method="post" action="'.$paymentUrl.'">
            <input type="hidden" name="env_key" value="'.$objPmReqCard->getEnvKey().'"/>
            <input type="hidden" name="data" value="'.$objPmReqCard->getEncData().'"/>
            <p style="text-align: center; margin-top: 50px; font-family: Arial, sans-serif;">
                Mulțumim pentru înregistrare! Vei fi redirecționat către pagina de plată...
            </p>
        </form>
        </body>
        </html>';

        echo $form;
        exit;
    }
    catch(Exception $e) {
        echo '<pre>Error: '; print_r($e); echo '</pre>';
        exit;
    }
} else {
    // Free with cupon - mark as paid
    $connection->execute_query('UPDATE 50arbori SET platit = 1 WHERE id = ?', array($inscriere_id));
    header('Location: 25-de-arbori-plantari-la-tine-acasa.php?id_plata=' . $inscriere_id . '#plata');
    exit;
}
?>
