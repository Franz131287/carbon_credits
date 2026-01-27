<?php
opcache_invalidate(__FILE__, true);

$debug = false;
if($_SERVER['REMOTE_ADDR'] == '2a02:2f04:9300:c400:9e0:d0e6:89bc:1bfa'){
  $debug = true;
}
$debug = true;

//=============================================================== call-uri api CRM//

$url = 'https://crm.cri.org.ro/api/get.php';
$ch = curl_init($url);

curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "type=count_actions&pID=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response_count = json_decode(curl_exec($ch), true);
curl_close($ch);

$url = 'https://crm.cri.org.ro/api/get.php';
$ch = curl_init($url);

curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "type=count_voluntari&pID=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response_count_voluntari = json_decode(curl_exec($ch), true);
curl_close($ch);

$url = 'https://crm.cri.org.ro/api/get.php';
$ch = curl_init($url);

curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "type=active_actions_details&pID=1");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response_editions_actions = json_decode(curl_exec($ch), true);
curl_close($ch);

$url = 'https://crm.cri.org.ro/api/get.php';
$ch = curl_init($url);

curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "type=counters");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = json_decode(curl_exec($ch));
curl_close($ch);

//============================================================ final call-uri api CRM //

// Funcție pentru formatare numere mari (422000 → 422k)
function formatNumber($number) {
    if ($number >= 1000000) {
        return round($number / 1000000, 1) . 'M';
    } elseif ($number >= 1000) {
        return round($number / 1000, 1) . 'k';
    }
    return $number;
}

$voluntari = formatNumber($response->volunteers);
$arbori = formatNumber($response->number);
$pachete_trimise = isset($response_count['num']) ? formatNumber($response_count['num']) : '0';
$co = 0.25 * $response->number * 21.77 / 1000;

include("libs/includes.php");
$connection = new mysqlClass();

// Fetch ALL species from ALL editions, grouped by species name
// Sum the available quantities (ramase) for each species
// Only show species with at least 1 available seedling
$sql_puieti = 'SELECT specie, SUM(ramase) as ramase, MAX(id) as id FROM puieti GROUP BY specie HAVING SUM(ramase) >= 1 ORDER BY specie ASC';
$puieti = $connection->fetch_result($sql_puieti);

// Still fetch active edition for potential future use
$sql_editie = 'SELECT * FROM editii where data_start <= "'.date("Y-m-d").'" and data_end > "'.date("Y-m-d").'" and status = 1 ';
$editie = $connection->fetch_one($sql_editie);

// Debug: Check species availability
echo "<!-- DEBUG: Total puieti/species count: " . count($puieti) . " -->";
if(count($puieti) > 0) {
    echo "<!-- DEBUG: First species: " . $puieti[0]['specie'] . " (Available: " . ($puieti[0]['ramase'] ?? 'N/A') . ") -->";
}
if(!empty($editie)) {
    echo "<!-- DEBUG: Active edition found - ID: " . $editie['id'] . ", Name: " . ($editie['denumire'] ?? 'N/A') . " -->";
} else {
    echo "<!-- DEBUG: No active edition found for date: " . date("Y-m-d") . " -->";
}

if(!empty($_GET['email_edit_25'])){
  $detalii = $connection->fetch_one('SELECT * from 50arbori where email=?',array($_GET['email_edit_25']));
}

if(!empty($_GET['email_edit_25']) && !empty($_GET['id_actiune'])){
  $detalii = $connection->fetch_one('SELECT * from 50arbori where email="'.$_GET['email_edit_25'].'" AND id='.intval($_GET['id_actiune']).'');
}

if(!empty($_GET['email_edit_1000'])){
  $detalii = $connection->fetch_one('SELECT * from arbori100 where email=?',array($_GET['email_edit_1000']));
}

if(empty($_GET['donatie'])){
  $plata = $connection->fetch_one('SELECT * from 50arbori where id=?',array($_GET['id_plata']));
  $platit = $plata['platit'];
  $status_plata = ($platit == 1 ? 'Mulțumim ca ai ales să plantezi alături de noi!
      <br>Înregistrarea ta a ajuns în baza noastră de date. În perioada 15 martie - 15 aprilie (pentru ediția de primăvară) sau 15 octombrie - 15 noiembrie (pentru ediția de toamnă), puieții vor fi trimiși către tine. Înainte vei primi un mail cu AWB-ul tău și cu instrucțiunile legate de plantat. Iar după te vom informa asupra celorlalte acțiuni pe care va trebui să le faci, pentru ca puieții să devină arbori mari.
      <br>Numai de bine,
      echipa Plantează în România' : 'Plata dumneavoastra a fost refuzata');
}

if(!empty($_GET['donatie'])){
  $plata = $connection->fetch_one('SELECT * from plati where id=?',array($_GET['orderId']));
  $platit = $plata['confirmat'];
  $status_plata = ($platit == 1 ? 'Mulțumim ca ai ales să plantezi alături de noi!
      <br>Iti multumim pentru donatie!
      <br>Numai de bine,
      echipa Plantează în România' : 'Plata dumneavoastra a fost refuzata');
}

require_once 'Mobilpay/Payment/Request/Abstract.php';
require_once 'Mobilpay/Payment/Request/Card.php';
require_once 'Mobilpay/Payment/Invoice.php';
require_once 'Mobilpay/Payment/Address.php';

if(isset($_POST['doneaza']))
{
  if(empty($_POST['termeni_plata'])){
    echo '<script>alert("Termeni si conditii nebifati")</script>';
  }
  if($_POST['pay_mode'] == 2 && !empty($_POST['termeni_plata']))
  {

    $nume = $_POST['name'];
    $email = $_POST['email'];
    $telefon = $_POST['telefon'];
    $suma = $_POST['suma'];
    $perioada = 2;
    $params = array();
    $params['type'] = 0;
    $params['suma'] = $suma;
    $params['Nume'] = $nume;
    $params['Email'] = $email;
    $params['Telefon'] = $telefon;
    $params['Recurenta'] = $perioada;
    $plata_id =   $connection -> insert("plati",$params);
    $paymentUrl = 'https://secure.mobilpay.ro';
    $companyName = 'Planteaza in Romania';
    $x509FilePath   = 'libs/ajax/live.QEEL-RGBV-LTLT-UEQH-3KB5.public.cer';
    try
    {
    $objPmReqCard             = new Mobilpay_Payment_Request_Card();
    $objPmReqCard->signature      = 'QEEL-RGBV-LTLT-UEQH-3KB5';
    $objPmReqCard->orderId        = $plata_id;
   $objPmReqCard->confirmUrl      = 'https://planteazainromania.ro/libs/ajax/confirm_card.php?donatie=da';
    $objPmReqCard->returnUrl      = 'https://planteazainromania.ro/25-de-arbori-plantari-la-tine-acasa.php?donatie=1#plata';

    $objPmReqCard->invoice = new Mobilpay_Payment_Invoice();
    $objPmReqCard->invoice->currency  = 'RON';
    $objPmReqCard->invoice->amount    = $params['suma'];
    $objPmReqCard->invoice->tokenId = 'token_id';
    $companyName = 'PlanteazaInRomania';
    $objPmReqCard->invoice->details   = 'Plata online cu cardul - '.$companyName.' - Donatie #'.$plata_id;

    $person = 'person';

    $billingAddress         = new Mobilpay_Payment_Address();
    $billingAddress->type     =  $person;
    $billingAddress->firstName    =   $params['Nume'];
    $billingAddress->lastName   =   'Planteaza';
    $billingAddress->address    =   'Test';
    $billingAddress->email      =   $params['Email'];
    $billingAddress->mobilePhone    =  $params['Telefon'];
    $objPmReqCard->invoice->setBillingAddress($billingAddress);

    $shippingAddress        = new Mobilpay_Payment_Address();
    $shippingAddress->type      =   'test';
    $shippingAddress->firstName   = 'test';
    $shippingAddress->lastName    = 'test';
    $shippingAddress->address   =   'test';
    $shippingAddress->email     =   'merlalucian99@gmail.com';
    $shippingAddress->mobilePhone   = '0764672602';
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
    <input type="hidden" name="cipher" value="'.$objPmReqCard->getCipher().'"/>
    <input type="hidden" name="iv" value="'.$objPmReqCard->getIv().'"/>
    <p class="p-s">
     Multumim pentru sprijinul acordat!Apasa click pe link-ul de mai jos pentru a finaliza plata!
    </p>
    <p class="p-s">

    </p>
    </form>';


  echo $form;

  }
  else
  { if(!empty($_POST['termeni_plata'])){

        $paypal_url = "https://www.paypal.com/cgi-bin/webscr";

      $paypal_id = 'contact@cri.org.ro';
        $total =$_POST['suma']/5; ?>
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
  <input type="hidden" class="orderID" name="item_name" value="1">
  1
  <input type="hidden" class="orderID" name="item_number" value="1">
  <input type="hidden" name="credits" value="510">
  <input type="hidden" name="userid" value="1">
  <input type="hidden" name="amount" value="<?php echo $total?>">
  <input type="hidden" name="cpp_header_image" value="<?php echo site_url;?>img/logo_mic.png">
  <input type="hidden" name="no_shipping" value="1">
  <input type="hidden" name="currency_code" value="EUR" />
  <input type="hidden" name="handling" value="0">
  <input type="hidden" name="cancel_return" value="">
  <input type="hidden" name="return" value="<?php echo site_url;?>?&orderId=<?php echo $_POST['plata_id']?>">
  <input type="image"  style="display: none;"src="https://www.sandbox.paypal.com/en_US/i/btn/btn_buynowCC_LG.gif" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!">
  <img alt="" border="0" src="https://www.sandbox.paypal.com/en_US/i/scr/pixel.gif" width="1" height="1">
  <input name="notify_url" value="<?php echo site_url;?>libs/ajax/confirm_paypal.php?plata_id=<?php echo $_POST['plata_id'];?>" type="hidden">
</form>
<?php }
}

$colors =  ['#FFB648', '#F26464','#2F49D1'];

if (isset($_POST['action']) && $_POST['action'] == '50_arbori' && !empty($_POST['coordonate']))
{

   $judet = $connection->fetch_one('SELECT * from counties where id=?',array($_POST['judet']));
   $oras = $connection->fetch_one('SELECT * from cities where id=?',array($_POST['localitate']));
   $to="mihai.mihu@cri.org.ro";
   $subject = "Comanda noua";

 $detalii_comanda = "";


 $continut = '<html lang="ro">
          <body>
           <div style="border:1px solid #cacaca;width:500px;margin:50px auto 0 auto;padding:20px;text-align:center;">
            <a href="https://www.planteazainromania.ro">
            <svg width="242" height="53" viewBox="0 0 242 53" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path fill-rule="evenodd" clip-rule="evenodd" d="M94.3511 24.5182V5.26172H102.636C107.338 5.26172 109.689 7.16498 109.689 10.9491C109.689 14.7556 107.069 16.6589 101.83 16.6589H99.9041V24.5182H94.3511ZM99.9041 14.89H101.158C103.196 14.89 104.203 13.5241 104.203 10.8371C104.203 8.32932 103.196 7.05302 101.158 7.05302H99.9041V14.89ZM117.145 5.26172V22.5926H125.05V24.5182H111.57V5.26172H117.145ZM134.969 5.26172L140.32 24.5182H134.7L133.558 20.331H127.781L126.55 24.5182H124.378L130.065 5.26172H134.969ZM128.319 18.4054H133.043L130.782 9.89671L128.319 18.4054ZM155.882 5.26172V24.5182H151.606L143.589 12.3597V24.5182H141.709V5.26172H145.246L154.001 18.4278V5.26172H155.882ZM172.586 5.26172V7.20976H167.884V24.5182H161.973V7.20976H157.203V5.26172H172.586ZM186.491 5.26172V7.20976H179.595V13.0315H185.394V14.9571H179.595V22.5926H187.678V24.5182H174.019V5.26172H186.491ZM198.157 5.26172L203.508 24.5182H197.888L196.746 20.331H190.969L189.738 24.5182H187.544L193.253 5.26172H198.157ZM191.507 18.4054H196.231L193.97 9.89671L191.507 18.4054ZM218.891 5.26172V7.03063L209.644 22.5926H218.197V24.5182H203.486V22.5926L212.622 7.20976H204.785V5.26172H218.891ZM229.505 5.26172L234.856 24.5182H229.258L228.116 20.331H222.317L221.086 24.5182H218.914L224.601 5.26172H229.505ZM222.877 18.4054H227.601L225.318 9.89671L222.877 18.4054ZM99.6818 33.3424V52.5989H94.1064V33.3424H99.6818ZM92.4495 31.7974L96.144 28.0804H98.6295L102.212 31.7974H98.3832L96.5918 29.6926L94.3975 31.7974H92.4495ZM117.505 33.3424V52.5989H113.251L105.212 40.4404V52.5989H103.354V33.3424H106.892L115.647 46.5084V33.3424H117.505ZM127.274 52.6864V33.4299H135.536C137.686 33.4299 139.41 33.8777 140.686 34.7958C141.985 35.6914 142.612 36.923 142.612 38.4456C142.612 40.7743 141.246 42.2969 138.469 43.0134C139.902 43.5284 140.82 44.1105 141.223 44.7375C141.649 45.3645 141.94 46.596 142.074 48.3873C142.253 50.5592 142.612 51.9923 143.171 52.6864H137.103C136.723 51.7908 136.544 50.6712 136.544 49.3277L136.499 48.2082L136.476 46.7751C136.476 44.5584 135.581 43.4388 133.789 43.4388H132.849V52.6864H127.274ZM132.849 41.849H133.969C136.073 41.849 137.148 40.7519 137.148 38.5351C137.148 36.3184 136.073 35.2212 133.969 35.2212H132.849V41.849ZM153.337 33.1164C158.957 33.1164 161.756 36.4303 161.756 43.0582C161.756 49.686 158.89 52.9999 153.203 52.9999C147.493 52.9999 144.627 49.5964 144.627 42.8343C144.627 36.3408 147.538 33.1164 153.337 33.1164ZM153.203 34.6391C152.128 34.6391 151.434 35.2212 151.053 36.3856C150.672 37.5499 150.493 39.7666 150.493 43.0582C150.493 46.3497 150.672 48.5664 151.053 49.7308C151.434 50.8727 152.128 51.4549 153.203 51.4549C154.255 51.4549 154.972 50.8727 155.33 49.7308C155.71 48.5664 155.89 46.3497 155.89 43.0582C155.89 39.7666 155.71 37.5499 155.33 36.3856C154.972 35.2212 154.255 34.6391 153.203 34.6391ZM182.087 33.4299V52.6864H176.691V39.2964L172.952 52.6864H169.839L165.988 39.5203V52.6864H164.107V33.4299H169.772L173.064 45.051L176.355 33.4299H182.087ZM194.134 33.4299L199.485 52.6864H193.888L192.746 48.4992H186.946L185.737 52.6864H183.543L189.23 33.4299H194.134ZM187.506 46.5512H192.231L189.947 38.0649L187.506 46.5512ZM187.058 31.8625L190.383 28.1456H192.891L196.821 31.8625H192.992L191.223 29.7801L189.006 31.8625H187.058ZM215.07 33.4299V52.6864H210.793L202.777 40.5056V52.6864H200.896V33.4299H204.434L213.189 46.596V33.4299H215.07ZM223.847 33.4299V52.6864H218.294V33.4299H223.847ZM235.938 33.4299L241.29 52.6864H235.692L234.55 48.4992H228.751L227.519 52.6864H225.347L231.035 33.4299H235.938ZM229.311 46.5512H234.035L231.751 38.0649L229.311 46.5512Z" fill="#1D1D19"></path>
                           <path fill-rule="evenodd" clip-rule="evenodd" d="M222.136 0L225.83 3.71695H228.338L231.898 0H228.069L226.301 2.08239L224.084 0H222.136Z" fill="#1D1D19"></path>
                           <path fill-rule="evenodd" clip-rule="evenodd" d="M73.0906 40.7095C72.7218 37.64 69.0142 24.5412 67.5196 22.6252L61.9097 40.729L73.0906 40.7095ZM79.7487 45.7535L69.9266 45.8122L69.8683 52.7722L64.9379 52.7917L64.8602 45.7926H55.0381C55.0187 45.4798 66.4325 7.61037 68.2184 5.61621C69.7907 10.9144 79.8263 42.8405 79.7487 45.7535Z" fill="#E31E24"></path>
                           <path fill-rule="evenodd" clip-rule="evenodd" d="M12.5288 22.2988L6.74926 40.4765L18.1338 40.5749L13.1688 23.2628C12.4318 21.8463 13.1106 22.9874 12.5288 22.2988ZM24.7085 45.6702L15.0113 45.6898L14.9531 52.7131L10.1627 52.7917L9.87176 45.7095L0 45.6702C0.678805 41.8733 7.42806 21.5709 9.44508 15.6887L12.8003 5.97032C12.8585 5.89163 12.9555 5.73425 13.0524 5.61621C14.1773 7.30808 15.5155 13.0722 16.2525 15.5707C17.7653 20.6856 24.8636 43.5258 24.7085 45.6702Z" fill="#2B4176"></path>
                           <path fill-rule="evenodd" clip-rule="evenodd" d="M39.564 22.778C38.1934 24.6892 34.2358 37.4826 33.6373 40.7005L45.0081 40.681L39.564 22.778ZM51.6685 45.615L41.7841 45.7905L41.7069 52.6357L36.8034 52.7917L36.6875 45.849L26.9577 45.7515C26.8998 45.1469 38.0389 7.80044 40.066 5.61621L51.6685 45.615Z" fill="#FECC00"></path>
                           </svg>
            </a>
            <table cellpadding="10" style="width: 500px; margin: 20px 0px 0px; border:1px solid #cacaca;" rules="all">
             <tbody>
                <tr>
                 <td style="background: #eee;"><strong>Nume:</strong> </td>
                 <td>'.$_POST['nume'].'</td>
                </tr>
                <tr>
                 <td style="background: #eee;"><strong>Tip Persoana:</strong> </td>
                 <td>'.$_POST['tippersoana'].'</td>
                </tr>
                <tr>
                 <td style="background: #eee;"><strong>Nume Institutie:</strong> </td>
                 <td>'.$_POST['numeins'].'</td>
                </tr>
                <tr>
                 <td style="background: #eee;"><strong>Adresa:</strong> </td>
                 <td>'.$_POST['adresa'].', '.$judet['name'].', '.$oras['name'].'</td>
                </tr>
                <tr>
                 <td style="background: #eee;"><strong>Email:</strong> </td>
                 <td>'.$_POST['email'].'</td>
                </tr>
                <tr>
                 <td style="background: #eee;"><strong>Telefon:</strong> </td>
                 <td>'.$_POST['telefon'].'</td>
                </tr>
                <tr>
                 <td style="background: #eee;"><strong>Adresa Livrare:</strong> </td>
                 <td>'.$_POST['adresa'].'</td>
                </tr>
                <tr>
                 <td style="background: #eee;"><strong>Coordonate loc plantare:</strong> </td>
                 <td>'.$_POST['coordonate'].'</td>
                </tr>
                <tr>
                 <td style="background: #eee;"><strong>Nr Puieti Comandati:</strong> </td>
                 <td>'.$_POST['nrarborixyz'].'</td>
                </tr>
                <tr>
                 <td style="text-align:center;background:#eee;" colspan="2"><strong>Detalii Comanda</strong></td>
                </tr>
                <tr>
                 <td colspan="2">'.$detalii_comanda.'</td>
                </tr>
             </tbody>
            </table>
           </div>
          </body>
       </html>';


   $headers = 'From:'.$_POST["email"]. "\r\n";
   $headers .= "Content-type: text/html; charset=\"UTF-8\"; format=flowed \r\n";
   $headers .= "Mime-Version: 1.0 \r\n";
   $headers .= "Content-Transfer-Encoding: quoted-printable \r\n";

     $insert = [
   'specii_comandate' => json_encode($_POST['specie']),
   'adresa_plantare' => $_POST['adresa_plantare'],
   'nume' => $_POST['nume'],
   'nume_institutie' => $_POST['numeins'],
   'nr_arbori' => $_POST['nrarborixyz'],
   'tip_persoana' => $_POST['tippersoana'],
   'email' => $_POST['email'],
   'telefon' => $_POST['telefon'],
   'judet' => $judet['name'],
   'localitate' => $oras['name'],
   'coordonate' => $_POST['coordonate'],
       'adresa'     => $_POST['adresa'],
       'editie'     => $editie['id']
 ];




$rezultat_sql = $connection->insert('50arbori', $insert);
   $cupon = $_POST['cupon'];
   $id_cupon = '';
   $found = false;
   $first = $connection->fetch_result("SELECT * FROM cupoane where cupon = '$cupon' and activ = 1");

   if(!empty($first[0])){
     $first = $first[0];

     $id_cupon = $first['id'];
     $second = $connection->fetch_result("SELECT count(*) as nr FROM 50arbori where cupon = $id_cupon");
     $second = $second[0];

     if(!empty($second)){
       if($first['utilizari'] > $second['nr']){
       $found = true;
       $params['id']=$rezultat_sql;
       $params['cupon']=$id_cupon;
       $connection->update('50arbori',$params);
       $sql_editie = 'SELECT * FROM editii where data_start <= "'.date("Y-m-d").'" and data_end > "'.date("Y-m-d").'" and status = 1 ';
       $editie = $connection->fetch_one($sql_editie);
       $sql_arbori = 'SELECT * FROM 50arbori where id = '.$rezultat_sql.'';

           $arbori = $connection->fetch_one($sql_arbori);
           $specii = $arbori['specii_comandate'];
           $specii = json_decode($specii, true);
          ///////////////////////////////////trimitere email////////////////////////////////////////

           $obs = '';
           $puieti_email = $specii;

           require_once 'PHPMailer/class.phpmailer.php';
           require_once 'PHPMailer/class.smtp.php';

           $to = $arbori['email'];
           $subject = "Plantează în România - confirmare 25 de arbori ";
           foreach($puieti_email as $key => $puiet){
             $nume = $connection->fetch_row('puieti', $key);
             $specie = $nume['specie'];

               $obs .= ''.$specie.':'.$puieti_email[$key] . '<br>';

           }
           $continut = 'Dragă '.$arbori['nume'].',<br>
           Am primit solicitarea ta, cu numărul '.$rezultat_sql.'.<br>
           Comanda ta conține: <br>'.$obs.'<br>
           Cu 2 zile înainte de livrare, vei primi un nou mail din partea noastră, conținând AWB-ul aferent comenzii tale.<br>
           Mulțumim mult,<br>
           echipa Plantează în România';
           $mailer = new PHPMailer();
           $mailer->CharSet = 'utf-8';
           $mailer->IsSMTP();
           $mailer->SMTPOptions = array(
             'ssl' => array(
               'verify_peer' => false,
               'verify_peer_name' => false,
               'allow_self_signed' => true
             )
           );
           $mailer->Host       = 'planteazainromania.ro';
           $mailer->SMTPAuth   = true;
           $mailer->SMTPSecure = 'tls';
           $mailer->Port       = 26;
           $mailer->Username   = 'no-reply@planteazainromania.ro';

           $mailer->Password   = 'Par0la132##';
           $mailer->SetFrom('no-reply@planteazainromania.ro', 'Planteaza in Romania');



           $mailer->addAddress($to);
           $mailer->Subject = htmlspecialchars($subject);
           $mailer->MsgHTML($continut);
           try {
             if(!$mailer->Send()){
               echo "Mailer Error: " . $mailer->ErrorInfo;
               die;
             }


           } catch (Exception $ex) {
             print_r($ex);
             die;
           }


          //////////////////////////////////sfarsit trimitere email ////////////////////////
           $sql_puieti = 'SELECT * FROM puieti where editie='.$editie['id'].' AND ramase > 0';
           $puieti = $connection->fetch_result($sql_puieti);
           foreach($puieti as $puiet){
             $ramase = $puiet['ramase'] - $specii[$puiet['id']];
             $sql = 'UPDATE puieti SET ramase = "'.$ramase.'" where id="'.$puiet['id'].'"';
             $connection->execute_query($sql);

           }
       }
     }
   }
   else{
     $cupon = '';
   }


 echo "Comanda a fost inregistrata, multumim!";
 if(!empty($found)){
   echo '<script>window.location.replace("https://planteazainromania.ro/25-de-arbori-plantari-la-tine-acasa.php#cupon");</script>';
 }
}

// Obținere județe și orașe pentru formular
$sql_judete = 'SELECT * FROM counties ORDER BY name ASC';
$judete = $connection->fetch_result($sql_judete);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- SEO Meta Tags -->
  <title>25 de arbori | Puieți Gratuit - Plantează în România</title>
  <meta name="description" content="Primește GRATUIT 25 de puieți pentru plantare! Contribuie la împădurirea României. Înscrie-te acum în programul 25 de arbori.">
  <meta name="keywords" content="plantare arbori, 25 de arbori, împădurire România, puieți gratuit, mediu, CO2, captare carbon, arbori autohtoni, refacere paduri">
  <meta name="author" content="Asociația Creștem România Împreună">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://planteazainromania.ro/25-de-arbori-plantari-la-tine-acasa.php">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://planteazainromania.ro/25-de-arbori-plantari-la-tine-acasa.php">
  <meta property="og:title" content="25 de arbori | Puieți Gratuit - Plantează în România">
  <meta property="og:description" content="Primește GRATUIT 25 de puieți pentru plantare! Contribuie la împădurirea României. Înscrie-te acum.">
  <meta property="og:image" content="https://planteazainromania.ro/25arbori_new/images/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png">
  <meta property="og:locale" content="ro_RO">
  <meta property="og:site_name" content="Plantează în România">

  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image">
  <meta property="twitter:url" content="https://planteazainromania.ro/25-de-arbori-plantari-la-tine-acasa.php">
  <meta property="twitter:title" content="25 de arbori | Puieți Gratuit">
  <meta property="twitter:description" content="Primește GRATUIT 25 de puieți pentru plantare! Contribuie la împădurirea României.">
  <meta property="twitter:image" content="https://planteazainromania.ro/25arbori_new/images/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="img/favicon.ico">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="25arbori_new/global.css">
  <link rel="stylesheet" href="25arbori_new/style.css">

  <!-- Schema.org JSON-LD Microdata -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "NGO",
    "name": "Plantează în România - 25 de arbori",
    "alternateName": "Asociația Creștem România Împreună",
    "url": "https://planteazainromania.ro/25-de-arbori-plantari-la-tine-acasa.php",
    "logo": "https://planteazainromania.ro/25arbori_new/images/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png",
    "description": "Proiect de împădu rire care oferă 25 de puieți gratuit pentru plantare, contribuind la protejarea mediului și combaterea schimbărilor climatice.",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Săcele",
      "addressRegion": "Brașov",
      "postalCode": "505600",
      "streetAddress": "str. Ciucaș nr. 54",
      "addressCountry": "RO"
    },
    "contactPoint": {
      "@type": "ContactPoint",
      "email": "contact@planteazainromania.ro",
      "contactType": "Customer Service",
      "availableLanguage": "Romanian"
    },
    "sameAs": [
      "https://www.facebook.com/planteazainromania",
      "https://www.instagram.com/planteazainromania"
    ]
  }
  </script>

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Program 25 de arbori",
    "description": "Primești 25 de puieți gratuit pentru plantare. Contribuie la împădurirea României și combaterea schimbărilor climatice.",
    "brand": {
      "@type": "Organization",
      "name": "Plantează în România"
    },
    "offers": {
      "@type": "Offer",
      "price": "25",
      "priceCurrency": "RON",
      "availability": "https://schema.org/InStock",
      "description": "Cost transport: 25 RON pentru 25 de puieți"
    },
    "image": "https://planteazainromania.ro/25arbori_new/images/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png"
  }
  </script>

  <script src="25arbori_new/global.js" defer></script>
</head>
<body>
<section id="section-hero" class="hero-section">
 <div class="hero-background">
    <img src="25arbori_new/images/1_1446.svg" alt="Green gradient background">
  </div>

  <div class="container hero-container">
    <header class="site-header navbar">
      <img class="logo" src="25arbori_new/images/67d1018743752e09a6494a05b46a9e65aa2cbfdc.png" alt="Planteaza in Romania Logo">

      <div class="donate-btn-container">
        <a href="https://cri.org.ro/?open_donation=true" class="btn btn-outline">
          DONEAZĂ
          <div class="btn-arrow">
            <img src="25arbori_new/images/I1_1135_1_590.svg" class="arrow-circle" alt="">
            <img src="25arbori_new/images/arrowDoneaza.svg" class="arrow-icon" alt="arrow icon">
          </div>
        </a>
      </div>
    </header>

    <div class="hero-content">
      <div class="hero-text-group">
        <div class="tag-pill">

          <span>[Înscrie-te]</span>
         <div class="btn-arrow">
           <a href="#form-25arbori">
            <img src="25arbori_new/images/I1_1135_1_590.svg" class="arrow-circle" alt="">
            <img src="25arbori_new/images/arrowDoneaza.svg" class="arrow-icon" alt="arrow icon">
          </div>
          </a>
        </div>

        <h1>Plantează acum și fii parte din programul <span class="highlight">25 de arbori</span></h1>

        <p class="hero-description">
          Proiectul „25 de arbori" al inițiativei „Plantează în România" oferă posibilitatea persoanelor fizice, instituțiilor și companiilor să primească gratuit 25 de puieți pentru plantare în locația aleasă, contribuind astfel la împădu rirea și protejarea mediului înconjurător. Participanții sunt încurajați să monitorizeze și să întrețină arborii plantați, primind puncte de implicare socială și certificate de captare a CO₂, care pot fi valorificate în diverse beneficii.
        </p>
      </div>

      <div class="hero-stats">
        <div class="stat-item">
          <span class="stat-label">Pachete de puieți trimise</span>
          <span class="stat-number"><?php echo $pachete_trimise; ?></span>

        </div>
        <div class="stat-item">
          <span class="stat-label">Puieți plantați prin proiect</span>
          <span class="stat-number"><?php echo $arbori; ?></span>

        </div>
      </div>
    </div>
  </div>
</section>

<div class="main-content-wrapper">
<section id="section-map" class="map-section">
  <div class="container">
    <div class="map-header section-header">
      <div class="map-title-group">
        <div class="section-tag pre-title">[Locațiile_<span class="highlight">plantărilor</span>]</div> 
        <h2>Harta plantărilor din programul „25 de Arbori"</h2>
      </div>
      <p class="map-description section-description">
        Descoperă locațiile din toată țara unde natura prinde rădăcini, cu ajutorul oamenilor ca tine. Fiecare copac marcat pe hartă spune povestea unei acțiuni reale de împădu rire.
      </p>
    </div>

  <div class="map-visualization">
    <div class="map-i" id="map-din" style="height: 560px; width: 100%; border-radius: 10px; margin-bottom: 20px;"></div>
  </div>
  </div>
</section>
<section id="section-steps" class="steps-section">
  <div class="container">
    <div class="steps-header section-header">
      <div>
        <div class="section-tag pre-title">[Cum_<span class="highlight">funcționează</span>]</div>
      </div>
    </div>

    <div class="steps-grid">
    <div class="steps-grid-title">
      <h3>Care sunt pașii</h3>
    </div>

    <div class="step-card">
      <div class="step-number">1</div>
      <div class="step-icon-wrapper">
        <img src="25arbori_new/images/7f42d72b90fee2ba3cf11754abbf2797b72934b5.png" alt="Register Icon" class="step-icon">
      </div>
      <p class="step-desc">Completează formularul de mai jos și rezervă-ți locul în program!</p>
    </div>

    <div class="step-card">
      <div class="step-number">2</div>
      <div class="step-icon-wrapper">
        <img src="25arbori_new/images/0b795fbec281f0e7ad6f53247fd96a1d7aafe0fa.png" alt="Delivery Icon" class="step-icon">
      </div>
      <p class="step-desc">Îți trimitem 25 de arbori, iar tu achiți doar costul transportului (25 lei), online, prin card.</p>
    </div>

    <div class="step-card">
      <div class="step-number">3</div>
      <div class="step-icon-wrapper">
        <img src="25arbori_new/images/aefa08b97dd7c412208275cf6b85facae6f89f51.png" alt="Plant Icon" class="step-icon">
      </div>
      <p class="step-desc">Realizează acțiunea de plantare și trimite-ne câteva poze prin linkul pe care îl vei primi pe e-mail.</p>
    </div>

    <div class="step-card">
      <div class="step-number">4</div>
      <div class="step-icon-wrapper">
        <img src="25arbori_new/images/000193b983767e3bd4a25c8c55d3b0ffa4639a0c.png" alt="Community Icon" class="step-icon">
      </div>
      <p class="step-desc">La plantare, e posibil să te alăturăm cu un donator sau alt participant. Vei primi un e-mail cu detaliile.</p>
    </div>

    <div class="step-card">
      <div class="step-number">5</div>
      <div class="step-icon-wrapper">
        <img src="25arbori_new/images/bde78188a1538225a6de0e87e7ca51446c034903.png" alt="Care Icon" class="step-icon">
      </div>
      <p class="step-desc">Pe parcursul anului, vei primi notificări despre momentele importante pentru îngrijire.</p>
    </div>

    <div class="step-card">
      <div class="step-number">6</div>
      <div class="step-icon-wrapper">
        <img src="25arbori_new/images/cabc07b6ce32a34fabb5d2980348bc8c1c0d4c16.png" alt="Photo Icon" class="step-icon">
      </div>
      <p class="step-desc">Ne trimiți fotografii în fiecare an. Dacă unii puieți nu s-au prins, te vom ghida pentru completări.</p>
    </div>

    <div class="step-card">
      <div class="step-number">7</div>
      <div class="step-icon-wrapper">
        <img src="25arbori_new/images/5024d2cd038df3e4a325492b5ff62b4384576a36.png" alt="Certificate Icon" class="step-icon">
      </div>
      <p class="step-desc">Considerăm acțiunea completă și poți începe să beneficiezi de certificatul tău anual de captare CO₂.</p>
    </div>
    </div>
  </div>
</section>
<section id="section-benefits" class="benefits-section">
  <div class="container">
    <div class="benefits-header section-header">
      <div>
        <div class="section-tag pre-title">[Beneficii]</div>
        <h3>Grija ta prinde rădăcini și recunoaștere</h3>
      </div>
      <p class="benefits-intro section-description">Fiecare gest de îngrijire contează. Îl transformăm în puncte, recunoaștere oficială și impact real asupra mediului.</p>
    </div>

  <div class="benefits-grid">
    <div class="benefit-card">
      <img src="25arbori_new/images/354c57997ba1ab552c9f2f24c7b41c65fbc9dc80.png" alt="Points Icon" class="benefit-icon">
      <div class="benefit-content">
        <h4>Puncte de implicare</h4>
        <p>Pentru fiecare acțiune de întreținere realizată primești 10 puncte. Acestea pot fi transformate în bilete la evenimente culturale, educative sau alte recompense care susțin implicarea civică.</p>
      </div>
    </div>

    <div class="benefit-card">
      <img src="25arbori_new/images/91ec42480b9b3ede69097c5d41cb936ec35c651b.png" alt="Diploma Icon" class="benefit-icon">
      <div class="benefit-content">
        <h4>Adeverință de captare CO₂</h4>
        <p>După șase ani de îngrijire, vei primi o adeverință oficială care atestă contribuția ta la captarea dioxidului de carbon, cu beneficii reale pentru mediu și recunoaștere în comunitate.</p>
      </div>
    </div>
  </div>
  </div>
</section>
<section id="section-form" class="form-section">
  <div class="container">
    <div class="form-header section-header">
      <div>
        <div class="section-tag pre-title">[Înscrie-te]</div>
        <h3>Completează formularul și urmează instrucțiunile</h3>
      </div>
      <p class="form-intro section-description">Înscrie-te în program și primește puieții direct la tine acasă. Urmează pașii simpli pentru plantare, îngrijire și monitorizare, contribuind activ la un viitor mai verde.</p>
    </div>

    <form id="form-25arbori" method="POST" action="">
      <input type="hidden" name="action" value="50_arbori">
      <input type="hidden" name="coordonate" id="coordonatexyz" value="">
      <input type="hidden" name="adresa_plantare" id="adresa_plantare" value="">
      <input type="hidden" name="nrarborixyz" value="25">

  <div class="form-grid">
    <div class="steps-1-2-wrapper">
      <div class="step-titles-row">
        <h4 class="step-title"><span class="step-number-text">Pasul 1/4</span> - Despre tine</h4>
        <h4 class="step-title"><span class="step-number-text">Pasul 2/4</span> - Selectează locația de plantare</h4>
      </div>
      <div class="steps-1-2-container">
        <div class="form-step step-1">
          <div class="input-group">
          <label>Tip de persoană</label>
          <div class="radio-group">
            <label class="radio-label"><input type="radio" name="tippersoana" value="Persoana Fizica" checked> Fizică</label>
            <label class="radio-label"><input type="radio" name="tippersoana" value="Persoana Juridica"> Juridică</label>
            <label class="radio-label"><input type="radio" name="tippersoana" value="Unitate de Invatamant"> Unitate de învățământ</label>
            <label class="radio-label"><input type="radio" name="tippersoana" value="Institutie de Stat"> Instituție de stat</label>
          </div>
        </div>

        <div class="input-field nume_institutie" style="display:none;">
          <label>Nume instituție</label>
          <input type="text" class="line-input" name="numeins" id="numeins">
        </div>

        <div class="input-field">
          <label>Nume, prenume</label>
          <input type="text" class="line-input" name="nume" id="numepre" required>
        </div>
        <div class="input-field">
          <label>Email</label>
          <input type="email" class="line-input" name="email" id="adresaemail" required>
        </div>
        <div class="input-field">
          <label>Telefon</label>
          <input type="tel" class="line-input" name="telefon" id="telefon" required>
        </div>
        <div class="input-field">
          <label>Cod special</label>
          <input type="text" class="line-input" name="cupon" id="cupon">
          <span id="mesaj_cupon" style="display:none; color: green;">Cupon valid! Cost: 0 lei</span>
        </div>

        <div class="address-row">
          <div class="select-field">
            <label>Județ</label>
            <select name="judet" id="judet-select" class="select-box-input" required onchange="make_cities(this.value);">
              <option value="">Alege</option>
              <?php foreach($judete as $judet_item): ?>
              <option value="<?php echo $judet_item['id']; ?>"><?php echo $judet_item['name']; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="select-field">
            <label>Localitate</label>
            <select name="localitate" id="localitate-select" class="select-box-input" required>
              <option value="">Alege</option>
            </select>
          </div>
        </div>

        <div class="input-field">
          <label>Adresă livrare puieți</label>
          <input type="text" class="line-input" name="adresa" id="adresa" required>
        </div>
      </div>

        <div class="form-step step-2">
          <div class="map-placeholder">
            <div id="map_tuts" class="google-map" style="width: 100%; height: 400px;"></div>
            <label for="coord-gps" id="gps-label" class="gps-coords-eco-proposal" data-exact-location-coord="" data-exact-location="">Coordonate GPS</label>
          </div>
        </div>
      </div>
    </div>

    <div class="step-3-wrapper">
      <h4 class="step-title"><span class="step-number-text">Pasul 3/4</span> - Selectează speciile dorite (max. 25)</h4>
      <div class="form-step step-3">
        <div class="species-grid">
        <?php if(!empty($puieti)): ?>
          <?php foreach($puieti as $puiet): ?>
        <div class="species-card">
          <img src="25arbori_new/images/d8c4b98f4429a54195332241af2451b3ea85ea4f.png" alt="<?php echo $puiet['specie']; ?>" class="species-icon">
          <div class="species-info">
            <h5><?php echo $puiet['specie']; ?></h5>
            <p>Disponibili: <?php echo $puiet['ramase']; ?> puieți</p>
            <div class="counter">
              <span>Număr de puieți</span>
              <div class="counter-controls">
                <button type="button" class="counter-btn" data-action="decrease" data-id="<?php echo $puiet['id']; ?>">-</button>
                <span class="counter-value" id="counter-<?php echo $puiet['id']; ?>">0</span>
                <button type="button" class="counter-btn" data-action="increase" data-id="<?php echo $puiet['id']; ?>">+</button>
                <input type="hidden" name="specie[<?php echo $puiet['id']; ?>]" id="specie-<?php echo $puiet['id']; ?>" value="0" class="specii_puieti" data-max="<?php echo $puiet['ramase']; ?>">
              </div>
            </div>
          </div>
        </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div style="text-align: center; padding: 40px; color: #666; font-size: 16px;">
            <p><strong>Nu există specii disponibile momentan.</strong></p>
            <p>Vă rugăm să reveniți mai târziu sau contactați-ne pentru detalii.</p>
          </div>
        <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="step-4-wrapper">
      <h4 class="step-title"><span class="step-number-text">Pasul 4/4</span> - Plantează!</h4>
      <div class="form-step step-4">
        <div class="summary-card">
        <div class="summary-row">
          <span>Numărul de puieți</span>
          <span id="total-puieti-display">0</span>
        </div>
        <div class="summary-row total">
          <span>Total cost transport</span>
          <span id="cost-total">25 lei</span>
        </div>

        <button type="submit" class="plant-btn" id="btn-plantează">PLANTEAZĂ</button>

        <div class="terms">
          <label><input type="checkbox" name="checkbox[]" id="inlineFormCheck1" required> Sunt de acord cu termenii și condițiile platformei</label>
          <label><input type="checkbox" name="checkbox[]" id="inlineFormCheck2" required> Sunt de acord cu termenii și condițiile de participare</label>
          <label><input type="checkbox" name="checkbox[]" id="inlineFormCheck3" required> Sunt de acord cu contractul de voluntariat</label>
        </div>
        </div>
      </div>
    </div>
  </div>
    </form>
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
        <img src="25arbori_new/images/f6a2f59910f11a15fc1c27e65ae4fb6f30e7fdea.png" alt="Leroy Merlin">
        <img src="25arbori_new/images/79a56e3a160a71ca2c3cb051f45b21f57e7b8026.png" alt="Generali">
        <img src="25arbori_new/images/76b474b575933debfe48e87ab4e4174b7c1f208b.png" alt="Premier Energy">
        <img src="25arbori_new/images/0c8d59ed0d3331ebde001b85b8f5c4d5b1f65677.png" alt="Mars">
        <img src="25arbori_new/images/04e55da39a35cff0f3ea777170ee41f9fb64253a.png" alt="DHL">
      </div>
    </div>

  </div>
</section>
<footer id="footer" class="footer-section">
  <div class="container">
    <div class="footer-main">
      <div class="footer-column">
        <span class="column-number">01</span>
        <h4 class="column-title">publicații</h4>
        <div class="publications">
          <a href="#"><img src="25arbori_new/images/b76a99d3881631f097905bc8da6d13f07179d8b0.png" alt="Romania Pozitiva"></a>
          <a href="#"><img src="25arbori_new/images/78d10d9bee6b7db5943b6a88bba4864cda8953a1.png" alt="Green Report"></a>
          <a href="#"><img src="25arbori_new/images/1_1288.svg" alt="Republica"></a>
        </div>
      </div>

      <div class="footer-column">
        <span class="column-number">02</span>
        <h4 class="column-title">contact</h4>
        <a href="mailto:crestemromaniaimpreuna@yahoo.com">crestemromaniaimpreuna@yahoo.com</a>
        <a href="tel:+40788419771">+40 788 419 771</a>
      </div>

      <div class="footer-column">
        <span class="column-number">03</span>
        <h4 class="column-title">social</h4>
        <a href="https://www.instagram.com/planteazainromania/">Instagram</a>
        <a href="https://www.facebook.com/planteazainromania/?locale=ro_RO">Facebook</a>
        <a href="https://www.linkedin.com/company/planteaz%C4%83-%C3%AEn-rom%C3%A2nia/posts">LinkedIn</a>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="legal-links">
        <a href="#" onclick="openModal('desprenoi'); return false;">Despre noi</a>
        <a href="#" onclick="openModal('termeni'); return false;">Termeni și condiții</a>
        <a href="#" onclick="openModal('politica'); return false;">Politica de confidențialitate</a>
      </div>
      <p class="copyright">©2016 - 2025 Toate drepturile Creștem România Împreună</p>
    </div>
  </div>
</footer>

<div id="modals-container"></div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="25arbori_new/form-handler.js"></script>
<script src="25arbori_new/map-interactive.js"></script>
<script src="https://unpkg.com/@googlemaps/markerclusterer/dist/index.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAB059L2JL8m64eojal0swpV4bXJpH_bJU&libraries=places&callback=initMap" async defer></script>
<script>
// Modal functions
function openModal(modalId) {
  const modal = document.getElementById('modal-' + modalId);
  if (modal) {
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
  }
}

function closeModal(modalId) {
  const modal = document.getElementById('modal-' + modalId);
  if (modal) {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
  }
}

// Close modal when clicking outside the modal content
window.onclick = function(event) {
  if (event.target.classList.contains('legal-modal')) {
    event.target.style.display = 'none';
    document.body.style.overflow = 'auto';
  }
}

// Load modals content
document.addEventListener('DOMContentLoaded', function() {
  fetch('25arbori_new/modals.html')
    .then(response => response.text())
    .then(html => {
      const container = document.getElementById('modals-container');
      if (container) {
        container.innerHTML = html;
      }
    })
    .catch(error => console.error('Error loading modals:', error));
});

// Smooth scroll for anchor links
document.addEventListener('DOMContentLoaded', function() {
  // Handle all anchor links with href starting with #
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');

      // Skip if it's just # or if it has onclick (modal links)
      if (href === '#' || this.hasAttribute('onclick')) {
        return;
      }

      e.preventDefault();

      const targetId = href.substring(1);
      const targetElement = document.getElementById(targetId);

      if (targetElement) {
        targetElement.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
});
</script>
</body>
</html>
