<?php 
   //echo '<pre>'; print_r($_POST); echo '</pre>';
   opcache_invalidate(__FILE__, true);
    //ini_set('display_errors', 1);
    //ini_set('display_startup_errors', 1);
    //error_reporting(E_ALL);
   //=============================================================== call-uri api CRM//
  
   $debug = false;
    if($_SERVER['REMOTE_ADDR'] == '2a02:2f04:9300:c400:9e0:d0e6:89bc:1bfa'){
      $debug = true;
    } 
    $debug = true;
    #echo '<pre>'; print_r($_POST); echo '</pre>'; die;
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
   //echo '<pre>'; print_r($response_count_voluntari); echo '</pre>';
   
   
   $url = 'https://crm.cri.org.ro/api/get.php';
   $ch = curl_init($url);
   
   curl_setopt($ch, CURLOPT_POST, 1);
   curl_setopt($ch, CURLOPT_POSTFIELDS, "type=active_actions_details&pID=1");
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   
   $response_editions_actions = json_decode(curl_exec($ch), true);
   //echo '<pre>'; print_r($response_editions_actions); echo '</pre>';
   curl_close($ch);
   
   
   $url = 'https://crm.cri.org.ro/api/get.php';
   $ch = curl_init($url);
   
   curl_setopt($ch, CURLOPT_POST, 1);
   curl_setopt($ch, CURLOPT_POSTFIELDS, "type=counters");
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   
   $response = json_decode(curl_exec($ch));
   curl_close($ch);
   //echo '<pre>'; print_r($response->stats[0]->count); echo '</pre>';
   //============================================================ final call-uri api CRM //
   
   $voluntari = number_format($response->volunteers, 0, ',', '.');
   $arbori = number_format($response->number, 0, ',', '.');
   $co = 0.25*$arbori*21.77/1000;
   //$co =  number_format($response->volunteers, 0, ',', '.');
   
   include("libs/includes.php");
   $connection = new mysqlClass();
   
   $sql_editie = 'SELECT * FROM editii where data_start <= "'.date("Y-m-d").'" and data_end > "'.date("Y-m-d").'" and status = 1 ';
   $editie = $connection->fetch_one($sql_editie);
     
   if(!empty($editie)){
        $sql_puieti = 'SELECT * FROM puieti where editie='.$editie['id'].'';
        $puieti = $connection->fetch_result($sql_puieti);
    }

   if(!empty($_GET['email_edit_25'])){
     $detalii = $connection->fetch_one('SELECT * from 50arbori where email=?',array($_GET['email_edit_25']));
    // echo '<pre>'; print_r($detalii); echo '</pre>';
   }
   
   if(!empty($_GET['email_edit_25']) && !empty($_GET['id_actiune'])){
    // echo 'SELECT * from 50arbori where email="'.$_GET['email_edit_25'].'"&id='.$_GET['id_actiune'].'';
     $detalii = $connection->fetch_one('SELECT * from 50arbori where email="'.$_GET['email_edit_25'].'" AND id='.intval($_GET['id_actiune']).'');
    // echo '<pre>'; print_r($detalii); echo '</pre>';
   }
   
   if(!empty($_GET['email_edit_1000'])){
     $detalii = $connection->fetch_one('SELECT * from arbori100 where email=?',array($_GET['email_edit_1000']));
     //echo '<pre>'; print_r($data); echo '</pre>';
   }
   if(empty($_GET['donatie'])){
     $plata = $connection->fetch_one('SELECT * from 50arbori where id=?',array($_GET['id_plata']));
     $platit = $plata['platit'];
   //echo '<pre>'; print_r($plata); echo '</pre>';
     $status_plata = ($platit == 1 ? 'Mulțumim ca ai ales să plantezi alături de noi!
         <br>Înregistrarea ta a ajuns în baza noastră de date. În perioada 15 martie - 15 aprilie (pentru ediția de primăvară) sau 15 octombrie - 15 noiembrie (pentru ediția de toamnă), puieții vor fi trimiși către tine. Înainte vei primi un mail cu AWB-ul tău și cu instrucțiunile legate de plantat. Iar după te vom informa asupra celorlalte acțiuni pe care va trebui să le faci, pentru ca puieții să devină arbori mari.
         <br>Numai de bine,
         echipa Plantează în România' : 'Plata dumneavoastra a fost refuzata');
 }
   if(!empty($_GET['donatie'])){
     $plata = $connection->fetch_one('SELECT * from plati where id=?',array($_GET['orderId']));
     $platit = $plata['confirmat'];
   //echo '<pre>'; print_r($plata); echo '</pre>';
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
       echo '<script>alert("Termeni si conditii nebifati")</script>'; //header("Refresh:0");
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
   // this is the path on your server to the public certificate. You may download this from Admin -> Conturi de comerciant -> Detalii -> Setari securitate
     $x509FilePath   = 'libs/ajax/live.QEEL-RGBV-LTLT-UEQH-3KB5.public.cer';
     try
     {
     $objPmReqCard             = new Mobilpay_Payment_Request_Card();
     #merchant account signature - generated by mobilpay.ro for every merchant account
     #semnatura contului de comerciant - mergi pe www.mobilpay.ro Admin -> Conturi de comerciant -> Detalii -> Setari securitate
     $objPmReqCard->signature      = 'QEEL-RGBV-LTLT-UEQH-3KB5';
     #you should assign here the transaction ID registered by your application for this commercial operation
     #order_id should be unique for a merchant account
     $objPmReqCard->orderId        = $plata_id;
     #below is where mobilPay will send the payment result. This URL will always be called first; mandatory
    $objPmReqCard->confirmUrl      = 'https://planteazainromania.ro/libs/ajax/confirm_card.php?donatie=da'; 
     #below is where mobilPay redirects the client once the payment process is finished. Not to be mistaken for a "successURL" nor "cancelURL"; mandatory
     $objPmReqCard->returnUrl      = 'https://planteazainromania.ro/index.php?donatie=1#plata'; 
     
     #detalii cu privire la plata: moneda, suma, descrierea
     #payment details: currency, amount, description
     $objPmReqCard->invoice = new Mobilpay_Payment_Invoice();
     #payment currency in ISO Code format; permitted values are RON, EUR, USD, MDL; please note that unless you have mobilPay permission to 
     #process a currency different from RON, a currency exchange will occur from your currency to RON, using the official BNR exchange rate from that moment
     #and the customer will be presented with the payment amount in a dual currency in the payment page, i.e N.NN RON (e.ee EUR)
     $objPmReqCard->invoice->currency  = 'RON';
     $objPmReqCard->invoice->amount    = $params['suma'];
     #available installments number; if this parameter is present, only its value(s) will be available
     //$objPmReqCard->invoice->installments= '2,3';
     #selected installments number; its value should be within the available installments defined above
     //$objPmReqCard->invoice->selectedInstallments= '3';
           //platile ulterioare vor contine in request si informatiile despre token. Prima plata nu va contine linia de mai jos.
     $objPmReqCard->invoice->tokenId = 'token_id';
     $companyName = 'PlanteazaInRomania';
     $objPmReqCard->invoice->details   = 'Plata online cu cardul - '.$companyName.' - Donatie #'.$plata_id;
     
     #detalii cu privire la adresa posesorului cardului
     #details on the cardholder address (optional)
     $person = 'person';
   
     $billingAddress         = new Mobilpay_Payment_Address();
     $billingAddress->type     =  $person; //should be "person"
     $billingAddress->firstName    =   $params['Nume'];
     $billingAddress->lastName   =   'Planteaza';
     $billingAddress->address    =   'Test';
     $billingAddress->email      =   $params['Email'];
     $billingAddress->mobilePhone    =  $params['Telefon'];
     $objPmReqCard->invoice->setBillingAddress($billingAddress);
     
     #detalii cu privire la adresa de livrare
     #details on the shipping address
     $shippingAddress        = new Mobilpay_Payment_Address();
     $shippingAddress->type      =   'test';
     $shippingAddress->firstName   = 'test';
     $shippingAddress->lastName    = 'test';
     $shippingAddress->address   =   'test';
     $shippingAddress->email     =   'merlalucian99@gmail.com';
     $shippingAddress->mobilePhone   = '0764672602';
     $objPmReqCard->invoice->setShippingAddress($shippingAddress);
   
     #uncomment the line below in order to see the content of the request
     //echo "<pre>";print_r($objPmReqCard);echo "</pre>";
     $objPmReqCard->encrypt($x509FilePath);
   
     
     }
     catch(Exception $e)
       {
           echo '<pre>'; print_r($e); echo '</pre>';
       }
   
/*      <input type="hidden" name="env_key" value="<?php echo $objPmReqCard->getEnvKey();?>"/>
  <input type="hidden" name="data" value="<?php echo $objPmReqCard->getEncData();?>"/>
  <input type="hidden" name="cipher" value="<?php echo $objPmReqCard->getCipher();?>" /> 
  <input type="hidden" name="iv" value="<?php echo $objPmReqCard->getIv();?>" /> */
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
   
         $paypal_url = "https://www.paypal.com/cgi-bin/webscr"; // LIVE Paypal API URL
   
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
    //$to="gabi@mdav.ro";
    // $to = 'merlalucian99@gmail.com';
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
                  <td>'.$POST['nume'].'</td>
                 </tr>
                 <tr>
                  <td style="background: #eee;"><strong>Tip Persoana:</strong> </td>
                  <td>'.$POST['nume'].'</td>
                 </tr>
                 <tr>
                  <td style="background: #eee;"><strong>Nume Institutie:</strong> </td>
                  <td>'.$POST['numeins'].'</td>
                 </tr>
                 <tr>
                  <td style="background: #eee;"><strong>Adresa:</strong> </td>
                  <td>'.$POST['localitate'].', '.$POST['judet'].'</td>
                 </tr>
                 <tr>
                  <td style="background: #eee;"><strong>Email:</strong> </td>
                  <td>'.$POST['email'].'</td>
                 </tr>
                 <tr>
                  <td style="background: #eee;"><strong>Telefon:</strong> </td>
                  <td>'.$POST['telefon'].'</td>
                 </tr>
                 <tr>
                  <td style="background: #eee;"><strong>Adresa Livrare:</strong> </td>
                  <td>'.$POST['adresa'].'</td>
                 </tr>
                 <tr>
                  <td style="background: #eee;"><strong>Coordonate loc plantare:</strong> </td>
                  <td>'.$POST['coordonate'].'</td>
                 </tr>
                 <tr>
                  <td style="background: #eee;"><strong>Nr Puieti Comandati:</strong> </td>
                  <td>'.$POST['nrarborixyz'].'</td>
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
  
    // if (mail($to, $subject, $continut, $headers)) {
    //   $error= "Mesajul a fost expediat cu succes";
    //   $status = 'ok';
    // }
    // else{
    //   $error= "Eroare, mesajul nu a putut fi expediat";
    //   $status = 'error';
    // } 
  
    //}
      $insert = [
    'specii_comandate' => json_encode($_POST['specie']), 
    'adresa_plantare' => $_POST['adresa_plantare'], 
    'nume' => $_POST['nume'], 
    'nume_institutie' => $_POST['numeins'], 
    'nr_arbori' => $_POST['nrarborixyz'], 
    'tip_persoana' => $_POST['tippersoana'], 
    'nume' => $_POST['nume'], 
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
            $puieti = $specii;
      
            require_once 'PHPMailer/class.phpmailer.php';
            require_once 'PHPMailer/class.smtp.php';
        //if ($error=="") {

            $to = $arbori['email'];
        //$to="gabi@mdav.ro";
       // $to = 'merlalucian99@gmail.com';
            $subject = "Plantează în România - confirmare 25 de arbori ";
            foreach($puieti as $key => $puiet){
              $nume = $connection->fetch_row('puieti', $key);
              $specie = $nume['specie'];
              
                $obs .= ''.$specie.':'.$puieti[$key] . '<br>';
              
        //$total += $puieti[$key];
            }
            $continut = 'Dragă '.$arbori['nume'].',<br>
            Am primit solicitarea ta, cu numărul '.$objPmReq->orderId.'.<br>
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
    //$mailer->SMTPDebug = 2;
            $mailer->Host       = 'planteazainromania.ro';
            $mailer->SMTPAuth   = true;
            $mailer->SMTPSecure = 'tls';
            $mailer->Port       = 26;
            $mailer->Username   = 'no-reply@planteazainromania.ro';

            $mailer->Password   = 'Par0la132##';
            //$mailer->SetFrom(Config::$EmailFrom, Config::$EmailFromName);
            $mailer->SetFrom('no-reply@planteazainromania.ro', 'Planteaza in Romania');



            $mailer->addAddress($to);
            $mailer->Subject = htmlspecialchars($subject);
            $mailer->MsgHTML($continut);
          //print_r($mailer->Send());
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
              //echo $sql;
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
    echo '<script>window.location.replace("https://planteazainromania.ro#cupon");</script>';
  }
  // foreach($puieti as $puiet){
  //       $ramase = $puiet['ramase'] - $_POST['specie'][$puiet['id']];
  //       $sql = 'UPDATE puieti SET ramase = "'.$ramase.'" where id="'.$puiet['id'].'"';
  //       //echo $sql;
  //       $connection->execute_query($sql);

  //   }

  //die();
  
    
    $toReturn['status']=$status;
    $toReturn['mesaj']=$error;
    $nume = $_POST['nume'];
    $email = $_POST['email'];
    $telefon = $_POST['telefon'];
    $suma = 25;
    //$suma = 1;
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
   // this is the path on your server to the public certificate. You may download this from Admin -> Conturi de comerciant -> Detalii -> Setari securitate
     $x509FilePath   = 'libs/ajax/live.QEEL-RGBV-LTLT-UEQH-3KB5.public.cer';
    try
    {
    $objPmReqCard             = new Mobilpay_Payment_Request_Card();
    #merchant account signature - generated by mobilpay.ro for every merchant account
    #semnatura contului de comerciant - mergi pe www.mobilpay.ro Admin -> Conturi de comerciant -> Detalii -> Setari securitate
    $objPmReqCard->signature      = 'QEEL-RGBV-LTLT-UEQH-3KB5';
    #you should assign here the transaction ID registered by your application for this commercial operation
    #order_id should be unique for a merchant account
    $objPmReqCard->orderId        = $rezultat_sql;
    #below is where mobilPay will send the payment result. This URL will always be called first; mandatory
   $objPmReqCard->confirmUrl      = 'https://planteazainromania.ro/libs/ajax/confirm_card-new.php?arbori=da'; 
    #below is where mobilPay redirects the client once the payment process is finished. Not to be mistaken for a "successURL" nor "cancelURL"; mandatory
    $objPmReqCard->returnUrl      = 'https://planteazainromania.ro/index.php?id_plata='.$rezultat_sql.'#plata'; 
    
    #detalii cu privire la plata: moneda, suma, descrierea
    #payment details: currency, amount, description
    $objPmReqCard->invoice = new Mobilpay_Payment_Invoice();
    #payment currency in ISO Code format; permitted values are RON, EUR, USD, MDL; please note that unless you have mobilPay permission to 
    #process a currency different from RON, a currency exchange will occur from your currency to RON, using the official BNR exchange rate from that moment
    #and the customer will be presented with the payment amount in a dual currency in the payment page, i.e N.NN RON (e.ee EUR)
    $objPmReqCard->invoice->currency  = 'RON';
    $objPmReqCard->invoice->amount    = $params['suma'];
    #available installments number; if this parameter is present, only its value(s) will be available
    //$objPmReqCard->invoice->installments= '2,3';
    #selected installments number; its value should be within the available installments defined above
    //$objPmReqCard->invoice->selectedInstallments= '3';
          //platile ulterioare vor contine in request si informatiile despre token. Prima plata nu va contine linia de mai jos.
    $objPmReqCard->invoice->tokenId = 'token_id';
    $companyName = 'PlanteazaInRomania';
    $objPmReqCard->invoice->details   = 'Plata online cu cardul - '.$companyName.' - Donatie #'.$plata_id;
    
    #detalii cu privire la adresa posesorului cardului
    #details on the cardholder address (optional)
    $person = 'person';
   
    $billingAddress         = new Mobilpay_Payment_Address();
    $billingAddress->type     =  $person; //should be "person"
    $billingAddress->firstName    =   $params['Nume'];
    $billingAddress->lastName   =   'Planteaza';
    $billingAddress->address    =   'Test';
    $billingAddress->email      =   $params['Email'];
    $billingAddress->mobilePhone    =  $params['Telefon'];
    $objPmReqCard->invoice->setBillingAddress($billingAddress);
    
    #detalii cu privire la adresa de livrare
    #details on the shipping address
    $shippingAddress        = new Mobilpay_Payment_Address();
    $shippingAddress->type      =   $_POST['shipping_type'];
    $shippingAddress->firstName   = $_POST['shipping_first_name'];
    $shippingAddress->lastName    = $_POST['shipping_last_name'];
    $shippingAddress->address   =   $_POST['shipping_address'];
    $shippingAddress->email     =   $_POST['shipping_email'];
    $shippingAddress->mobilePhone   = $_POST['shipping_mobile_phone'];
    $objPmReqCard->invoice->setShippingAddress($shippingAddress);
   
    #uncomment the line below in order to see the content of the request
    //echo "<pre>";print_r($objPmReqCard);echo "</pre>";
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
     
    </p>
    <p class="p-s">
     
    </p>
    </form>';      
   
   
   echo $form;
   
   
    //echo json_encode($toReturn);
   }
   
   
   
                  ?>


<!doctype html>
<html lang="RO-ro">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="content-language" content="RO-ro">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Ecotrack New</title>
    <link rel="icon" type="image/x-icon" href="img/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@100..900&family=Geist:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flexslider@2.7.2/flexslider.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bxslider/4.2.15/jquery.bxslider.css" rel="stylesheet">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script async="false" defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAB059L2JL8m64eojal0swpV4bXJpH_bJU&libraries=places&callback=startFunc&v=weekly"></script>
    
    <script src="mapcontroller.js"></script>
    <script src="markerclusterer.js"></script> 
    <link rel="stylesheet" href="style-new.css">
    
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body>
    <header style="position: absolute;top: 0;left: 0;right: 0;margin: auto;padding: 35px 0;z-index: 9;">
        <div class="container" >
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                    <div class="text-start main-logo">
                        <a href="/" class="d-flex align-items-left mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none"> 
                           <img src="img/logo-c.svg"/>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                    <div class="text-end">
                        <button class="btn btn-primary align-items-end main-button doneaza-button"><span>DONEAZ&#258;</span> 
                           <div><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.4453 11.8965L12.4453 1.1377L1.68653 1.1377" stroke="#4DB8A2" stroke-width="2"/>
                                <rect x="11.2324" y="1.0857" width="1.79129" height="15.7633" transform="rotate(45 11.2324 1.0857)" fill="#4DB8A2" stroke="#4DB8A2" stroke-width="0.121193"/>
                                </svg>
                           </div>     
                       </button>
                    </div>
                </div>   
            </div>
        </div>
    </header>  
    
    <div class="main-hero" style="">
        <div class="container">
            <div class="row" style="margin-bottom: 30px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="text-start">
                        <a href="#inscrie_te_s" class="btn btn-primary main-button scroll-to" style="margin-bottom: 30px;"><span>[&Icirc;nscrie-te]</span> 
                           <div><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.4453 11.8965L12.4453 1.1377L1.68653 1.1377" stroke="#4DB8A2" stroke-width="2"/>
                                <rect x="11.2324" y="1.0857" width="1.79129" height="15.7633" transform="rotate(45 11.2324 1.0857)" fill="#4DB8A2" stroke="#4DB8A2" stroke-width="0.121193"/>
                                </svg>
                           </div>     
                       </a>
                       <h1 class="hero-title" style="margin-bottom: 30px;">Plantează acum și fii parte din programul <span style="background: linear-gradient(90deg, #07675C 0%, #078C7D 25.48%, #31B8A2 60.1%);
background-clip: text;
-webkit-background-clip: text;
-webkit-text-fill-color: transparent;
font-family: Geist;
font-style: normal;
font-weight: 700;
line-height: normal;">25 de arbori</span></h1>
                       <p class="common-p" style="width: 75%;">Proiectul „25 de arbori” al inițiativei „Plantează în România” oferă posibilitatea persoanelor fizice, instituțiilor și companiilor să primească gratuit 25 de puieți pentru plantare în locația aleasă, contribuind astfel la împădurirea și protejarea mediului înconjurător. Participanții sunt încurajați să monitorizeze și să întrețină arborii plantați, primind puncte de implicare socială și certificate de captare a CO₂, care pot fi valorificate în diverse beneficii.</p>
                    </div>
                </div>
            </div>
            <div class="without-curve-borders-content">
                <div class="row">
                    <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                        <div class="text-start">
                            <p class="common-p">Pachete de puieți trimise</p>
                            <h3 class="common-h3">840</h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                        <div class="text-start">
                            <p class="common-p">Puieți plantați prin proiect</p>
                            <h3 class="common-h3">23k+</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
    <div class="curve-borders">
        <div class="container">
            <div class="curve-borders-content">
                <div class="row">
                    <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                        <div class="text-start">
                            <p class="common-p">Pachete de puieți trimise</p>
                            <h3 class="common-h3">840</h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                        <div class="text-start">
                            <p class="common-p">Puieți plantați prin proiect</p>
                            <h3 class="common-h3">23k+</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <section style="padding-bottom: 100px;">
        <div class="container-2">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <h6 class="section-title">[Locațiile_<span>plantărilor</span>]</h6>
                </div>
            </div>
            
            <div class="row" style="margin-bottom: 35px;">
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <h4 class="section-sub-title">Harta plantărilor din programul „25 de Arbori”</h4>
                    
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                    <p class="section-sub-title-r">Descoperă locațiile din toată țara unde natura prinde rădăcini, cu ajutorul oamenilor ca tine. Fiecare copac marcat pe hartă spune povestea unei acțiuni reale de împădurire.</p>
                </div>
            </div>
            
            
            
            <div class="map-i" id="map-din" style="height: 560px; width: 100%; border-radius: 10px; margin-bottom: 20px; position: relative; overflow: hidden;">
            
                
                
            </div>
            
            
     
        </div>
    </section>
    
    
    
    
    <section style="padding-bottom: 100px;">
        <div class="container-2">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <h6 class="section-title">[Cum_<span>funcționează</span>]</h6>
                </div>
            </div>
            <div class="row pas-25-mb" style="margin-bottom: 80px;">
                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                    <h4 class="section-sub-title">Care sunt pașii</h4>
                </div>
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <div class="pas-wrap">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                <div class="pas-single-step text-center">
                                    <h6 class="pas-single-step-number">1</h6>
                                    <div class="pas-single-step-svg">
                                        <img src="img/registration.svg"/>
                                    </div>
                                    <p class="pas-single-step-content">Completeaz&#259; formularul de mai jos &#537;i rezerv&#259;-&#539;i locul &icirc;n program!</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                <div class="pas-single-step text-center">
                                    <h6 class="pas-single-step-number">2</h6>
                                    <div class="pas-single-step-svg">
                                        <img src="img/tarc.svg"/>
                                    </div>
                                    <p class="pas-single-step-content">Îți trimitem 25 de arbori, iar tu achiți doar costul transportului (25 lei), online, prin card.</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                                <div class="pas-single-step text-center">
                                    <h6 class="pas-single-step-number">3</h6>
                                    <div class="pas-single-step-svg">
                                        <img src="img/planting.svg"/>
                                    </div>
                                    <p class="pas-single-step-content">Realizează acțiunea de plantare și trimite-ne câteva poze prin linkul pe care îl vei primi pe e-mail.</p>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="pas-wrap">
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                                <div class="pas-single-step text-center">
                                    <h6 class="pas-single-step-number">4</h6>
                                    <div class="pas-single-step-svg">
                                        <img src="img/supp.svg"/>
                                    </div>
                                    <p class="pas-single-step-content">La plantare, e posibil să te alăturăm cu un donator sau alt participant. Vei primi un e-mail cu detaliile. Așa se nasc legături și comunități verzi.</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                                <div class="pas-single-step text-center">
                                    <h6 class="pas-single-step-number">5</h6>
                                    <div class="pas-single-step-svg">
                                        <img src="img/save.svg"/>
                                    </div>
                                    <p class="pas-single-step-content">Pe parcursul anului, vei primi notificări despre momentele importante pentru îngrijire.
Ne trimiți imagini și aduni puncte de implicare socială.</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                                <div class="pas-single-step text-center">
                                    <h6 class="pas-single-step-number">6</h6>
                                    <div class="pas-single-step-svg">
                                        <img src="img/photo.svg"/>
                                    </div>
                                    <p class="pas-single-step-content">Ne trimiți fotografii în fiecare an. Dacă unii puieți nu s-au prins, te vom ghida pentru completări.</p>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                                <div class="pas-single-step text-center">
                                    <h6 class="pas-single-step-number">7</h6>
                                    <div class="pas-single-step-svg">
                                        <img src="img/photosynthasis.svg"/>
                                    </div>
                                    <p class="pas-single-step-content">Considerăm acțiunea completă și poți începe să beneficiezi de certificatul tău anual de captare CO₂.</p>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>

        </div>
    </section>
    
    
    
    
    <section style="padding-bottom: 100px;">
        <div class="container-2">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <h6 class="section-title">[<span>Beneficii</span>]</h6>
                </div>
            </div>
            
            <div class="row" style="margin-bottom: 35px;">
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <h4 class="section-sub-title">Grija ta prinde rădăcini și recunoaștere</h4>
                    
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                    <p class="section-sub-title-r">Fiecare gest de îngrijire contează. Îl transformăm în puncte, recunoaștere oficială și impact real asupra mediului.</p>
                </div>
            </div>
            
            <div class="row" style="margin-bottom: 35px;">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    
                    <div class="svg-l-c-r-step">
                    
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                                <div class="svg-l-c-r-step-svg">
                                    <div class="svg-l-c-r-step-svg-inner">
                                        <img src="img/vol.svg"/>
                                    </div> 
                                </div>
                            </div>
                            
                            <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                                <div class="svg-l-c-r-step-content">
                                    <h6>Puncte de implicare</h6>
                                    <p>Pentru fiecare ac&#539;iune de &icirc;ntre&#539;inere realizat&#259; prime&#537;ti 10 puncte. Acestea pot fi transformate &icirc;n bilete la evenimente culturale, educative sau alte recompense care sus&#539;in implicarea civic&#259;.</p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                </div>
                
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    
                    <div class="svg-l-c-r-step">
                    
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                                <div class="svg-l-c-r-step-svg">
                                    <div class="svg-l-c-r-step-svg-inner">
                                        <img src="img/dip.svg"/>
                                    </div> 
                                </div>
                            </div>
                            
                            <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                                <div class="svg-l-c-r-step-content">
                                    <h6>Adeverință de captare CO₂</h6>
                                    <p>După șase ani de îngrijire, vei primi o adeverință oficială care atestă contribuția ta la captarea dioxidului de carbon, cu beneficii reale pentru mediu și recunoaștere în comunitate.</p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>

        </div>
    </section>
    


    <form class="form-lite-bg">
    <section id="inscrie_te_s" style="padding-bottom: 100px;overflow: hidden;">
        <div class="container-2">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <h6 class="section-title">[Înscrie-<span>te</span>]</h6>
                </div>
            </div>
            
            <div class="row" style="margin-bottom: 35px;">
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <h4 class="section-sub-title">Completează formularul și urmează instrucțiunile</h4>
                    
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                    <p class="section-sub-title-r">Înscrie-te în program și primește puieții direct la tine acasă. Urmează pașii simpli pentru plantare, îngrijire și monitorizare, contribuind activ la un viitor mai verde.</p>
                </div>
            </div>
            
            
            
            <div class="row" >
                <div class="col-lg-5 col-md-5 col-sm-12 col-12">
                    <h5 class="form-step-title"><span>Pasul 1/4</span> - Despre tine</h5>
                    
                    <div class="pas-line"></div>
                    
                    <div class="form-bg-lite-wrap" style="padding-top: 30px;">
                    
                        <div class="mb-2">
                          <label class="lite-label" style="margin-bottom: 22px;">Tip de persoană</label>
                          <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                <div class="mb-2">
                                    <div class="form-check">
                                      <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault1">
                                      <label class="form-check-label form-custom-label" for="flexCheckDefault1" style="font-size: 18px;">
                                        Fizică
                                      </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                <div class="mb-2">
                                    <div class="form-check">
                                      <input class="form-check-input  append-check" type="checkbox" value="" id="flexCheckDefault2"  data-append='<div class="mb-4">
                                          <input type="text" class="text-field" id="" placeholder="Nume companie*">
                                        </div>
                                        <div class="mb-4">
                                          <input type="text" class="text-field" id="" placeholder="Link magazin*">
                                        </div>'>
                                      <label class="form-check-label form-custom-label" for="flexCheckDefault2" style="font-size: 18px;">
                                        Unitate de învățământ
                                      </label>
                                    </div>
                                </div>
                            </div>
                          </div>
                     
                          <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                <div class="mb-2">
                                    <div class="form-check">
                                      <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault3">
                                      <label class="form-check-label form-custom-label" for="flexCheckDefault3" style="font-size: 18px;">
                                        Juridică
                                      </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                                <div class="mb-2">
                                    <div class="form-check">
                                      <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault4">
                                      <label class="form-check-label form-custom-label" for="flexCheckDefault4" style="font-size: 18px;">
                                        Instituție de stat
                                      </label>
                                    </div>
                                </div>
                            </div>
                          </div>
                        </div>    
                          
                        <div class="mb-5">
                                   <div class="">
                                <div id="footer_form_appends">
                                
                                </div>
                                
                             
                        </div>
                        </div>
                        <div class="mb-5">
                          <input type="text" class="text-field" id="" placeholder="Nume, prenume">
                        </div>
                        <div class="mb-5">
                          <input type="text" class="text-field" id="" placeholder="Telefon">
                        </div>
                        <div class="mb-5">
                          <input type="email" class="text-field" id="" placeholder="Email">
                        </div>
                        <div class="mb-5">
                          <input type="text" class="text-field" id="" placeholder="Cod special">
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="mb-5">
                                  <select class="select-field lite-bg-select" name="judet" style="border: 1px solid rgba(40, 40, 42, 1);color: #28282A;padding: 3px 11px;
    background-position: 96% 10px !important;"  onchange="make_cities(this.value);">
                                    <option>Județ</option>
                                     <?php
                                                $counties = $connection -> fetch_result('SELECT * from counties');
                                                foreach ($counties as $key => $value) { ?>
                                             <option value="<?php echo $value['id'];?>"><?php echo $value['name'];?></option>
                                     <?php }
                                        ?>
                                  </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="mb-5" >
                                  <select class="select-field lite-bg-select" name="localitate" style="border: 1px solid rgba(40, 40, 42, 1);color: #28282A;padding: 3px 11px;
    background-position: 96% 10px !important;">
                                    <option>Localitate</option>
                                    
                                  </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-0" style="padding-bottom: 30px;">
                          <input type="text" class="text-field" id="" placeholder="Adresă livrare puieți">
                        </div>
                        
                        
                    </div>
                    
                    
                    
                    
                </div>
                
                <div class="col-lg-7 col-md-7 col-sm-12 col-12">
                    <h5 class="form-step-title"><span>Pasul 2/4</span> - Selectează locația de plantare</h5>
                    
                    <div class="pas-line"></div>
                    
                    <div class="side-map-wrap">
                        <div class="map-i" id="map_tuts" style="height: 600px; width: 100%; border-radius: 10px; position: relative; overflow: hidden;">
                        </div>
                    </div>
                    
                    
                                                 <label for="coord-gps" id="gps-label" class="gps-coords-eco-proposal">Coordonate GPS</label>
                          <input type="hidden" name="coordonate" id="coordonatexyz" />
                          <input type="hidden" name="adresa_plantare" id="adresa_plantare" />
                
                </div>
                
                
                
            </div>

        </div>
        
        <div class="pas-line-2"></div>
        
    </section>
    
    
    
    
    <section class="radio-slider-section" style="padding-bottom: 100px;overflow: hidden;">
        <div class="container-2">
            
            
            <div class="row" style="margin-bottom: 35px;">
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <h5 class="form-step-title"><span>Pasul 3/4</span> - Selectează speciile dorite (max. 25)</h5>
                    
                    <ul class="radio-slider">
                        <li>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="info-step" style="margin-bottom: 20px;">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                <div class="info-step-svg">
                                                    <img src="img/acorn.svg">
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-8">
                                                <div class="info-step-content">
                                                    <h4>Stejar</h4>
                                                    <p>Total CO₂ compensat: 12 kg</p>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                                        <div class="info-step-content">
                                                            <p style="margin-bottom: 0;margin-top: 5px;">Număr de puieți</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-sm-5 col-5">
                                                        <div class="info-step-content">
                                                            <div class="qut-wrap">
                                                                <a href="#" class="qut-button qut-min">-</a>
                                                                <input type="number" value="0"/>
                                                                <a href="#" class="qut-button qut-max">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="info-step" style="margin-bottom: 20px;">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                <div class="info-step-svg">
                                                    <img src="img/beech.svg">
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-8">
                                                <div class="info-step-content">
                                                    <h4>Fag</h4>
                                                    <p>Total CO₂ compensat: 14 kg</p>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                                        <div class="info-step-content">
                                                            <p style="margin-bottom: 0;margin-top: 5px;">Număr de puieți</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-sm-5 col-5">
                                                        <div class="info-step-content">
                                                            <div class="qut-wrap">
                                                                <a href="#" class="qut-button qut-min">-</a>
                                                                <input type="number" value="0"/>
                                                                <a href="#" class="qut-button qut-max">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="info-step" style="margin-bottom: 20px;">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                <div class="info-step-svg">
                                                    <img src="img/birch-tree.svg">
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-8">
                                                <div class="info-step-content">
                                                    <h4>Mesteac&#259;n</h4>
                                                    <p>Total CO₂ compensat: 10 kg</p>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                                        <div class="info-step-content">
                                                            <p style="margin-bottom: 0;margin-top: 5px;">Număr de puieți</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-sm-5 col-5">
                                                        <div class="info-step-content">
                                                            <div class="qut-wrap">
                                                                <a href="#" class="qut-button qut-min">-</a>
                                                                <input type="number" value="0"/>
                                                                <a href="#" class="qut-button qut-max">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="info-step" style="margin-bottom: 20px;">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                <div class="info-step-svg">
                                                    <img src="img/pine-cone.svg">
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-8">
                                                <div class="info-step-content">
                                                    <h4>Pin</h4>
                                                    <p>Total CO₂ compensat: 22 kg</p>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                                        <div class="info-step-content">
                                                            <p style="margin-bottom: 0;margin-top: 5px;">Număr de puieți</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-sm-5 col-5">
                                                        <div class="info-step-content">
                                                            <div class="qut-wrap">
                                                                <a href="#" class="qut-button qut-min">-</a>
                                                                <input type="number" value="0"/>
                                                                <a href="#" class="qut-button qut-max">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        
                                                <li>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="info-step" style="margin-bottom: 20px;">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                <div class="info-step-svg">
                                                    <img src="img/acorn.svg">
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-8">
                                                <div class="info-step-content">
                                                    <h4>Stejar</h4>
                                                    <p>Total CO₂ compensat: 12 kg</p>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                                        <div class="info-step-content">
                                                            <p style="margin-bottom: 0;margin-top: 5px;">Număr de puieți</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-sm-5 col-5">
                                                        <div class="info-step-content">
                                                            <div class="qut-wrap">
                                                                <a href="#" class="qut-button qut-min">-</a>
                                                                <input type="number" value="0"/>
                                                                <a href="#" class="qut-button qut-max">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="info-step" style="margin-bottom: 20px;">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                <div class="info-step-svg">
                                                    <img src="img/beech.svg">
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-8">
                                                <div class="info-step-content">
                                                    <h4>Fag</h4>
                                                    <p>Total CO₂ compensat: 14 kg</p>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                                        <div class="info-step-content">
                                                            <p style="margin-bottom: 0;margin-top: 5px;">Număr de puieți</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-sm-5 col-5">
                                                        <div class="info-step-content">
                                                            <div class="qut-wrap">
                                                                <a href="#" class="qut-button qut-min">-</a>
                                                                <input type="number" value="0"/>
                                                                <a href="#" class="qut-button qut-max">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="info-step" style="margin-bottom: 20px;">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                <div class="info-step-svg">
                                                    <img src="img/birch-tree.svg">
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-8">
                                                <div class="info-step-content">
                                                    <h4>Mesteac&#259;n</h4>
                                                    <p>Total CO₂ compensat: 10 kg</p>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                                        <div class="info-step-content">
                                                            <p style="margin-bottom: 0;margin-top: 5px;">Număr de puieți</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-sm-5 col-5">
                                                        <div class="info-step-content">
                                                            <div class="qut-wrap">
                                                                <a href="#" class="qut-button qut-min">-</a>
                                                                <input type="number" value="0"/>
                                                                <a href="#" class="qut-button qut-max">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="info-step" style="margin-bottom: 20px;">
                                        <div class="row">
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                                                <div class="info-step-svg">
                                                    <img src="img/pine-cone.svg">
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-8">
                                                <div class="info-step-content">
                                                    <h4>Pin</h4>
                                                    <p>Total CO₂ compensat: 22 kg</p>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                                                        <div class="info-step-content">
                                                            <p style="margin-bottom: 0;margin-top: 5px;">Număr de puieți</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-5 col-md-5 col-sm-5 col-5">
                                                        <div class="info-step-content">
                                                            <div class="qut-wrap">
                                                                <a href="#" class="qut-button qut-min">-</a>
                                                                <input type="number" value="0"/>
                                                                <a href="#" class="qut-button qut-max">+</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                            
                        </li>
                        
                    </ul>
                    
                    
                    
                </div>
                
                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                    <h5 class="form-step-title"><span>Pasul 4/4</span> - Plantează!</h5>

                    <div class="form-coll">
                        <table style="width: 100%;">
                            <tbody>
                                <tr>
                                    <th>
                                        <p class="text-start">Specii</p>
                                    </th>
                                    <td>
                                        <p class="text-end">Stejar</p>
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        <p class="text-start">Numărul de puieți</p>
                                    </th>
                                    <td>
                                        <p class="text-end">25</p>
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        <p class="text-start">Total CO₂ compensat</p>
                                    </th>
                                    <td>
                                        <p class="text-end">320kg</p>
                                    </td>
                                </tr>
                                <tr>
                                    <th>
                                        <p class="text-start">Total</p>
                                    </th>
                                    <td>
                                        <p class="text-end">25 lei</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <button class="btn form-sub-button">PLANTEAZĂ</button>
                        
                        <ul class="form-ul-2">
                            <li>
                                <div class="form-check">
                                  <label class="form-check-label form-custom-label" for="flexCheckDefault5">  
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault5">
                                    Sunt de acord cu&nbsp;<a href="#" class="inner-a-link-2" data-id="tsc">termenii și condițiile&nbsp;</a>platformei
                                  </label>
                                </div>
                            </li>
                            <li>
                                <div class="form-check">
                                  <label class="form-check-label form-custom-label" for="flexCheckDefault6">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault6">
                                    Sunt de acord cu&nbsp;<a href="#" class="inner-a-link-2" data-id="tscp">termenii și condițiile&nbsp;</a>de participare
                                  </label>
                                </div>
                            </li>
                            <li>
                                <div class="form-check">
                                  <label class="form-check-label form-custom-label" for="flexCheckDefault7">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault7">
                                    Sunt de acord cu&nbsp;<a href="#" class="inner-a-link-2" data-id="cdv">contractul de voluntariat</a> platformei
                                  </label>
                                </div>
                            </li>
                        </ul>
                        
                    </div>
                    
                    
                
                </div>
                
                
                
            </div>
            
        </div>
        
        
        
    </section>
    </form>
    
    

    
    <section style="padding-bottom: 100px;">
        <div class="container-2">
            <div class="row">
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <h4 class="section-sub-title">Partenerii programului</h4>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                    <p class="section-sub-title-r">Colabor&#259;m cu companii &#537;i funda&#539;ii responsabile care se implic&#259; activ &icirc;n protejarea planetei &#537;i combaterea schimb&#259;rilor climatice.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="spon-wrap">
                        <ul class="inline-ul">
                            <li>
                                <a>
                                    <img src="img/sons6.png"/>
                                </a>
                            </li>
                            <li>
                                <a>
                                    <img src="img/sons2.png"/>
                                </a>
                            </li>
                            <li>
                                <a>
                                    <img src="img/sons3.png"/>
                                </a>
                            </li>
                            <li>
                                <a>
                                    <img src="img/sons4.png"/>
                                </a>
                            </li>
                            <li>
                                <a>
                                    <img src="img/sons5.png"/>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <footer id="footer">
        <!--div class="container-2">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <h6 class="section-title-footer">[Implic&#259;-<span>te</span>]</h6>
                    
                </div>
            </div>
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-12 col-12">
                    <h4 class="section-sub-title-footer" style="margin-bottom: 80px;">Cultiv&#259; sprijinul reciproc!</h4>
                    <div>
                        <p class="common-p-footer">Al&#259;tur&#259;-te echipei noastre &#537;i contribuie la proiectele care transform&#259; comunit&#259;&#539;i. Fie c&#259; e&#537;ti voluntar, sus&#539;in&#259;tor sau partener, &icirc;mpreun&#259; putem face o diferen&#539;&#259; real&#259; &icirc;n via&#539;a celor din jur &#537;i &icirc;n protejarea mediului. Fii parte din schimbare &#537;i ajut&#259;-ne s&#259; construim un viitor mai bun pentru to&#539;i.</p>
                        <p class="common-p-footer">Las&#259;-ne detaliile &icirc;n formularul al&#259;turat, iar noi te vom contacta &icirc;n cel mai scurt timp.</p>
                    </div>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-12 col-12">
                    <div class="parti-form">
                    <form>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                    <ul class="form-ul">
                                        <li style="margin-right: 30px;">
                                            <p class="tip-label">Tip</p>
                                        </li>
                                        <li>
                                            <div class="form-check">
                                              <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                              <label class="form-check-label" for="flexCheckDefault">
                                                Contact
                                              </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="form-check">
                                              <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                              <label class="form-check-label" for="flexCheckDefault">
                                                Voluntar
                                              </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="form-check">
                                              <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                              <label class="form-check-label" for="flexCheckDefault">
                                                Companie
                                              </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="form-check">
                                              <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                              <label class="form-check-label" for="flexCheckDefault">
                                                Magazin online
                                              </label>
                                            </div>
                                        </li>
                                    </ul>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="mb-4">
                                  <input type="text" class="text-field" id="" placeholder="Persoana de contact">
                                </div>
                                <div class="mb-4">
                                  <input type="text" class="text-field" id="" placeholder="Telefon">
                                </div>
                                <div class="mb-4">
                                  <input type="email" class="text-field" id="" placeholder="Email">
                                </div>
                                <div class="mb-4">
                                  <textarea class="textarea-field" id="" placeholder="Mesaj (ex. Vin cu ma&#537;ina &#537;i am un loc liber &icirc;n cazul &icirc;n care cineva nu are transport. Voi fi &icirc;nso&#539;it de doi copii.)"></textarea>
                                </div>
                                
                                <div class="mb-4">
                                    <button class="btn btn-primary main-button" style="margin-bottom: 30px;"><span>PARTICIP&#258;</span> 
                                       <div><svg width="14" height="14" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M13.2559 12.5996L13.2559 1.84082L2.49708 1.84082" stroke="#28282A" stroke-width="2"/>
                                            <rect x="12.043" y="1.78882" width="1.79129" height="15.7633" transform="rotate(45 12.043 1.78882)" fill="#28282A" stroke="#28282A" stroke-width="0.121193"/>
                                            </svg>
                                       </div>     
                                   </button>
                               </div>
                               
                               <div class="mb-4">
                                    <ul class="form-ul">
                                        <li>
                                            <div class="form-check">
                                              <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                              <label class="form-check-label" for="flexCheckDefault">
                                                Sunt de acord cu&#160;<a href="#" class="inner-a-link">termenii &#537;i condi&#539;iile&#160;</a>platformei
                                              </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="form-check">
                                              <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                              <label class="form-check-label" for="flexCheckDefault">
                                                Sunt de acord cu&#160;<a href="#" class="inner-a-link">termenii &#537;i condi&#539;iile&#160;</a>de participare
                                              </label>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="form-check">
                                              <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                              <label class="form-check-label" for="flexCheckDefault">
                                                Sunt de acord cu&#160;<a href="#" class="inner-a-link">contractul de voluntariat</a> platformei
                                              </label>
                                            </div>
                                        </li>
                                    </ul>
                               </div>
                                
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="mb-4">
                                  <input type="text" class="text-field" id="" placeholder="Nume companie*">
                                </div>
                                <div class="mb-4">
                                  <input type="text" class="text-field" id="" placeholder="Link magazin*">
                                </div>
                                <div class="mb-4" style="margin-top: 25px;float: left;width: 100%;">
                                  <select class="select-field">
                                    <option>Selecteaz&#259; proiectul</option>
                                  </select>
                                </div>
                            </div>
                        </div>
                       </form>
                       </div> 
                    </div>
                    
                    
                    
                </div>
            
        </div-->
        <div class="container-3" style="margin-top: 60px;">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="footer-wrap">
                        <div class="row">
                            <div class="col-lg-5 col-md-5 col-sm-12 col-12">
                                <div class="footer-box-l">
                                    <h6 class="footer-box-number">01</h6>
                                    <h4 class="footer-box-title" style="margin-bottom: 30px;">publica&#539;ii</h4>
                                    <div class="row" style="margin-bottom: 30px;">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                            <a href="https://www.romaniapozitiva.ro/" target="_blank"><img src="img/ro-potri.png" style="width: 100%;max-width: 160px;"/></a>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                            <a href="https://green-report.ro/" target="_blank"><img src="img/green-pro.png" style="width: 100%;max-width: 88px;"/></a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                            <a href="https://republica.ro/" target="_blank"><img src="img/republica.png" style="width: 100%;max-width: 167px;"/></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7 col-md-7 col-sm-12 col-12">
                                <div class="row" style="height: 100%;">
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                        <div class="footer-box-m">
                                            <h6 class="footer-box-number">02</h6>
                                            <h4 class="footer-box-title" style="margin-bottom: 30px;">contact</h4>
                                            <ul class="common-ul">
                                                <li>
                                                    <a href="mailto:crestemromaniaimpreuna@yahoo.com" class="footer-links">crestemromaniaimpreuna@yahoo.com</a>
                                                </li>
                                                <li>
                                                    <a href="tel:+40788419771" class="footer-links">+40 788 419 771</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                        <div class="footer-box-r">
                                            <h6 class="footer-box-number">03</h6>
                                            <h4 class="footer-box-title" style="margin-bottom: 30px;">social</h4>
                                            <ul class="common-ul">
                                                <li>
                                                    <a href="https://#" class="footer-links">Instagram</a>
                                                </li>
                                                <li>
                                                    <a href="https://#" class="footer-links">Facebook</a>
                                                </li>
                                                <li>
                                                    <a href="https://#" class="footer-links">LinkedIn</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <ul class="footer-ul">
                        <li>
                            <a href="https://#" class="footer-menu" data-id="desprenoi">Despre noi</a>
                        </li>
                        <li>
                            <a href="https://#" class="footer-menu" data-id="tsc">Termeni &#537;i condi&#539;ii</a>
                        </li>
                        <li>
                            <a href="https://#" class="footer-menu" data-id="pdc">Politica de confiden&#539;ialitate</a>
                        </li>
                    </ul>
                    <div class="copyright">
                        <p>&copy;2016 - 2025 Toate drepturile Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;</p>
                    </div>
                </div>
            </div>
            
        </div>
    </footer>    
    
    
    
    
        <div class="modal fade" id="doneaza" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" style="padding: 50px 60px;">
          <div class="modal-header" style="position: relative;">
            <h6 class="section-title" style="padding-top:5px;margin-bottom: 0;">[Doneaza_un_<span>arbore</span>]</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="5.50098" y="0.00976562" width="28.8302" height="7.77959" rx="2" transform="rotate(45 5.50098 0.00976562)" fill="#F84141"/>
                <rect x="26.0941" y="5.50098" width="28.8302" height="7.77959" rx="2" transform="rotate(135 26.0941 5.50098)" fill="#F84141"/>
                </svg>
                </button>
          </div>
            
         
          <div class="modal-body">
            
  
            	<div class="container-2">
            		
            		<div class="row">
            			<div class="col-lg-8 col-md-8 col-sm-12 col-12" style="margin-bottom: 45px;">
            				<h4 class="section-sub-title">Doneaz&#259; pentru un<br>viitor sustenabil</h4>
            				<p class="section-sub-title-r border-strip" style="padding-top: 0;">Prime&#537;ti din partea noastr&#259; o diplom&#259; de donator implicat &icirc;n proiect (transmis&#259; pe email), al&#259;turi de ID-urile arborilor planta&#539;i &icirc;n numele t&#259;u &#537;i detalii despre loca&#539;ia exact&#259; &icirc;n care ace&#537;tia vor prinde r&#259;d&#259;cini.</p>
            			</div>
            			<div class="col-lg-4 col-md-4 col-sm-12 col-12" style="margin-bottom: 45px;">
            				<p class="section-sub-title-r">Cu doar 2 EUR, contribui direct la dezvoltarea unui proiect sustenabil care promoveaz&#259; &icirc;mp&#259;durirea, organizeaz&#259; workshopuri educative de plantare &#537;i &icirc;ncurajeaz&#259; implicarea activ&#259; &icirc;n protejarea mediului &icirc;nconjur&#259;tor.</p>
            			</div>
            		</div>
            		
            		
            		<div class="row">
            			<div class="col-lg-8 col-md-8 col-sm-12 col-12">
            				<h6 class="section-mini-title">Card</h6>
            				<form class="form-lite-bg">
            				<div class="row">
            					<div class="col-lg-6 col-md-6 col-sm-12 col-12">
            						<div class="form-bg-lite-wrap form-wrap-space">
            							<div class="mb-4">
            							  <input type="text" class="text-field" id="" placeholder="Nume, prenume">
            							</div>
            							<div class="mb-4">
            							  <input type="text" class="text-field" id="" placeholder="Telefon">
            							</div>
            							<div class="mb-4">
            							  <input type="email" class="text-field" id="" placeholder="Email">
            							</div>
            							<div class="mb-4">
            							  <textarea class="textarea-field" id="" placeholder="| Mesaj" style="height: 130px;"></textarea>
            							</div>
            							
            						   
            						</div>
            					</div>
            					<div class="col-lg-6 col-md-6 col-sm-12 col-12">
            						<div class="form-bg-lite-wrap form-wrap-space">
            						<p class="section-sub-title-r" style="padding-top: 0;padding-bottom: 7px;">Alege frecven&#539;a dona&#539;iei</p>
            						<div class="mb-4">
            							<div class="toggle-switch">
            							  <input type="radio" id="one-time" name="plan" checked>
            							  <label for="one-time">Unic&#259;</label>
            							  <input type="radio" id="monthly" name="plan">
            							  <label for="monthly">Lunar&#259;</label>
            							  <span class="slider"></span>
            							</div>
            						</div>
            						
            						<div class="row">
            							<div class="col-lg-6 col-md-6 col-sm-12 col-12">
            								<div class="mb-4">
            								  <input type="text" class="text-field" id="" placeholder="Suma">
            								</div>
            							</div>
            							<div class="col-lg-6 col-md-6 col-sm-12 col-12">
            								<div class="mb-4" style="margin-top: -6px;">
            								  <select class="select-field lite-bg-select" style="border: 1px solid rgba(40, 40, 42, 1);color: #28282A; background-position: 86% 10px !important; padding: 4px 11px;">
            									<option>RON</option>
            									<option>USD</option>
            									<option>EUR</option>
            								  </select>
            								</div>
            							</div>
            						</div>
            						
            						<div class="mb-4">
            						  <p class="section-sub-title-r" style="padding-top: 7px;">Metoda de plat&#259;</p>
            						</div>
            						
            						<div class="row">
            							<div class="col-lg-6 col-md-6 col-sm-6 col-6">
            								<div class="mb-4">
            									
            									
            									<div class="form-check">
            									  <input class="form-check-input" type="radio" name="payment_method" value="pp" id="flexRadioDefault100" style="margin-top: 14px;">
            									  <label class="form-check-label" for="flexRadioDefault100">
            										<span>
            											<img src="img/pp.svg" style="width: 100%;height: 50px;"/>
            										</span>
            									  </label>
            									</div>
            									
            								</div>
            							</div>
            							<div class="col-lg-6 col-md-6 col-sm-6 col-6">
            								<div class="mb-4">
            									
            									
            									<div class="form-check">
            									  <input class="form-check-input" type="radio" name="payment_method" value="CC" id="flexRadioDefault200" style="margin-top: 14px;">
            									  <label class="form-check-label" for="flexRadioDefault200">
            										<span>
            											<img src="img/cc.svg" style="width: 100%;height: 50px;"/>
            										</span>
            									  </label>
            									</div>
            									
            									
            								</div>
            							</div>
            						</div>
            						
            						</div>
            					</div>
            				</div>
            				
            				<div class="row">
            					<div class="col-lg-12 col-md-12 col-sm-12 col-12">
            						<div class="mb-4">
            							<ul class="form-ul">
            								<li>
            									<div class="form-check">
            									  <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault300">
            									  <label class="form-check-label" for="flexCheckDefault300">
            										Sunt de acord cu&#160;<a href="#" class="inner-a-link" style="color: #28282A;" data-id="tsc">termenii &#537;i condi&#539;iile&#160;</a>platformei
            									  </label>
            									</div>
            								</li>
            								
            							</ul>
            					   </div>
            						<div class="mb-1">
            							<button class="btn btn-primary main-button main-button-lite-bg-form" style="margin-bottom: 30px;"><span>DONEAZ&#258;</span> 
            							   <div><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            								<path d="M12.4453 11.8965L12.4453 1.1377L1.68653 1.1377" stroke="#F5F5F5" stroke-width="2"/>
            								<rect x="11.2324" y="1" width="1.91248" height="15.8845" transform="rotate(45 11.2324 1)" fill="#F5F5F5"/>
            								</svg>
            							   </div>     
            						   </button>
            					   </div>
            					</div>
            				</div>
            				
            				</form>
            
            				
            				
            			</div>
            			<div class="col-lg-4 col-md-4 col-sm-12 col-12">
            				<h6 class="section-mini-title">Virament bancar</h6>
            				<div class="form-bg-lite-wrap">
            					<div class="mb-4">
            					  <p class="section-sub-title-r" style="padding-top: 0;">Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;</p>
            					</div>
            					<div class="mb-5">
            					  <p class="section-sub-title-r" style="padding-top: 0;line-height: 33px;">
            						str. Ciuca&#537; nr. 54, S&#259;cele<br />
            						CIF: 34521305<br />
            						RO14 BTRL RONC RT05 1252 4901<br />
            						Transilvania Bra&#537;ov
            					  </p>
            					</div>
            				</div>
            			</div>
            		</div>
            		
            		
            	</div>

            
            
          </div>
        </div>
      </div>  
    </div>
    
    
    
    
    <div class="modal fade modal-common" id="exampleModal_desprenoi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="padding: 50px 60px;">
          <div class="modal-header" style="position: relative;">
            <h6 class="section-title" style="padding-top:5px;margin-bottom: 0;">[Despre_<span>Noi</span>]</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="5.50098" y="0.00976562" width="28.8302" height="7.77959" rx="2" transform="rotate(45 5.50098 0.00976562)" fill="#F84141"/>
                <rect x="26.0941" y="5.50098" width="28.8302" height="7.77959" rx="2" transform="rotate(135 26.0941 5.50098)" fill="#F84141"/>
                </svg>
                </button>
          </div>
          
            
         
          <div class="modal-body">
            
            <h4 class="section-sub-title">Asocia&#539;ia &#8222;Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;&rdquo;</h4>
            <p class="pop-text" style="margin-bottom: 40px;">Asocia&#539;ia s-a n&#259;scut din nevoia real&#259; de a reda speran&#539;a, implic&acirc;nd oameni din toate domeniile &icirc;n construirea unei Rom&acirc;nii durabile, unite de valori precum integritatea, responsabilitatea &#537;i solidaritatea. Prin proiecte care inspir&#259;, educ&#259; &#537;i transform&#259;, readucem normalitatea acolo unde a fost uitat&#259; &#537;i aprindem &icirc;n comunit&#259;&#539;i dorin&#539;a de a deveni mai bune.</p>
            
            <div style="display: flex;justify-content: space-between;">
                <button type="button" class="btn btn-primary main-button main-button-lite-bg main-button-3 inscrie-button" ><span>Afl&#259; mai multe</span> 
                   <div style="background-color: rgba(40, 40, 42, 1);"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.4453 11.8965L12.4453 1.1377L1.68653 1.1377" stroke="#F5F5F5" stroke-width="2"></path>
                    <rect x="11.2324" y="1" width="1.91248" height="15.8845" transform="rotate(45 11.2324 1)" fill="#F5F5F5"></rect>
                    </svg>
                   </div>     
                </button>
                <button type="button" class="btn btn-primary all-green-button" >
                   Descoper&#259; celelalte proiecte pe care le derul&#259;m  
                </button>
                
            </div>
            <div class="spon-wrap pop-spon">
                <ul class="inline-ul">
                    <li style="padding-top: 35px;">
                        <a>
                            <img src="img/ecol.svg">
                        </a>
                    </li>
                    <li style="padding-top: 25px;">
                        <a>
                            <img src="img/ecotrack.png" style="width: 170px;">
                        </a>
                    </li>
                    <li>
                        <a>
                            <img src="img/malt.png" style="width: 170px;">
                        </a>
                    </li>
                    
                </ul>
            </div>
            
    
          </div>
          
        </div>
      </div>
    </div>
    
    
    
    
    <div class="modal fade modal-common" id="exampleModal_tsc" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="padding: 50px 60px;">
          <div class="modal-header" style="position: relative;">
            <h6 class="section-title" style="padding-top:5px;margin-bottom: 0;">[Termeni_&#537;i_<span>condi&#539;ii</span>]</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="5.50098" y="0.00976562" width="28.8302" height="7.77959" rx="2" transform="rotate(45 5.50098 0.00976562)" fill="#F84141"/>
                <rect x="26.0941" y="5.50098" width="28.8302" height="7.77959" rx="2" transform="rotate(135 26.0941 5.50098)" fill="#F84141"/>
                </svg>
                </button>
          </div>
         
          <div class="modal-body">
            
            <h4 class="section-sub-title">TERMENI &#536;I CONDI&#538;II PRIVIND ACCESAREA &#536;I UTILIZAREA</h4>
            
            
            <div class="bank-add" style="margin-bottom: 20px; font-size: 12px; color: gray;">
 <strong>
 <br>
 <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">WWW.PLANTEAZAINROMANIA.RO</a></strong><br><br>
 <strong>1. Cine suntem &#537;i despre ce e vorba &icirc;n prezentele Termeni si Conditii</strong><br><br>
 1.1. Prezentul document con&#539;ine termenii &#537;i condi&#539;iile pentru prestarea de servicii online prin accesarea website-ului nostrum precum &#537;i prin implicarea, sub orice form&#259; &icirc;n proiectele Asocia&#539;iei Cre&#537;tem Rom&#259;nia &Icirc;mpreun&#259;.<br>
 1.2. Urm&#259;torii termeni vor avea &icirc;n&#355;elesurile de mai jos, cu excep&#539;ia cazului &icirc;n care se prevede expres altfel:<br>
 <strong>"Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;" sau "Prestatorul" sau "Asocia&#539;ia"
 <br>
 </strong>Reprezint&#259; ASOCIATIA CRE&#536;TEM ROM&Acirc;NIA &Icirc;MPREUN&#258;, cu sediul &icirc;n Mun. S&#259;cele, str. Ciuca&#537; nr. 54, jud. Bra&#537;ov, CIF 34521305, &#537;i cont bancar deschis la Credit Europe Bank, reprezentat&#259; de Mihai Mihu. <br><br>
 "Activitate" Reprezint&#259; activitatea oric&#259;rui vizitator al website-ului <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">www.plateazainromania.ro</a> precum &#537;i a celor care se implic&#259; &icirc;n ac&#539;iunile Asocia&#539;iei, fie ca &#537;i membri ori ca &#537;i simpatizan&#539;i. <br>
 "Cont" Reprezint&#259; sec&#539;iunea din Platforma "RENA&#536;TE ROM&Acirc;NIA", accesibil&#259; prin utilizarea, cu rol de identificare, a unei adrese de e-mail &#537;i a unei parole, care permite Utilizatorului identificarea ac&#539;iunilor &#537;i evenimentelor Asocia&#539;iei, gradul s&#259;u de implicare social precum &#537;i recompensele/punctajul colectat. <br>
 "Informa&#355;iile Confiden&#355;iale" Reprezint&#259; orice informa&#539;ie &icirc;n leg&#259;tur&#259; cu Utilizator sau Prestator, asocia&#355;ii &#351;i afilia&#539;ii acestora sau cu prezentele "Termeni &#537;i condi&#539;ii" &#537;i pus&#259; la dispozi&#539;ia Utilizatorului sau/&#537;i vizitatorului &icirc;n momentul acces&#259;rii website-ului, &icirc;n sec&#539;iunile specializate. De asemenea, Informa&#539;iile Confiden&#539;iale &icirc;nseamn&#259; orice fel de informa&#539;ie cuprins&#259; &icirc;n cadrul Contului ce nu este de interes public. <br>
 "Platforma" &#537;i "Aplica&#539;ia" Reprezint&#259; oricare dintre site-ul web de&#539;inut de Asocia&#539;ie, av&acirc;nd domeniul <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">www.plateazainromania.ro</a> &#537;i Aplica&#539;ia "Rena&#537;te Rom&acirc;nia" (<a href="https://play.google.com/store/apps/details?id=renasteromania.cri.qrcriapp" target="_blank">https://play.google.com/store/apps/details?id=renasteromania.cri.qrcriapp</a> pentru sistemul de operare Android &#537;i aplica&#539;ia pe AppStore pentru sistemul de operare IOS) &#537;i utiliz&acirc;nd logo-uri apar&#539;in&acirc;nd Asocia&#539;iei, prin intermediul c&#259;reia Asocia&#539;ia prezint&#259; Serviciile oferite spre prestare, evenimentele pe care le organizeaz&#259;, iar Utilizatorii pot alege Produsele/Evenimentele pe care doresc s&#259; le sus&#539;in&#259; sau s&#259; participe. De asemenea, Platforma este folosit&#259; pentru procesarea &#537;i administrarea Conturilor, inform&#259;rii &#537;i proces&#259;riid e pl&#259;&#539;i pentru dona&#539;iile on-line.<br>
 "Servicii" &#537;i "Evenimente"
 Reprezint&#259; orice servicii, evenimente sau ac&#539;iuni organizate de asocia&#539;ie la care Utilizatorul poate participa sau sus&#539;ine.<br>
 "Specifica&#539;ii"
 Reprezint&#259; orice detalii privind caracteristicile Serviciilor a&#537;a cum sunt precizate &icirc;n descrierea disponibil&#259; pe Platform&#259;.<br>
 "Tranzac&#539;ie" &#537;i "Comand&#259;"
 Reprezint&#259; opera&#355;iunea de plat&#259; efectuat&#259; de c&#259;tre Utilizator, respectiv &icirc;ncasare de c&#259;tre Prestator, a unei sume de bani, cu titlul de dona&#539;ie sau achizi&#539;ie de bunuri de pe Platform&#259; ori intermediate de Platform&#259;.
 <br>
 Utilizator
 Reprezint&#259; persoana fizic&#259; ce acceseaz&#259; Platforma, chiar f&#259;r&#259; crearea unui Cont.
 <br>
 GDPR
 Reprezint&#259; REGULAMENTUL (UE) 2016/679 AL PARLAMENTULUI EUROPEAN &#536;I AL CONSILIULUI din 27 aprilie 2016 privind protec&#539;ia persoanelor fizice &icirc;n ceea ce prive&#537;te prelucrarea datelor cu caracter personal &#537;i privind libera circula&#539;ie a acestor date &#537;i de abrogare a Directivei 95/46/CE (Regulamentul general privind protec&#539;ia datelor)<br><br>
 1.3. Prezentul document stabile&#537;te termenii &#351;i condi&#355;iile aplicabile raporturilor ce se nasc &icirc;ntre Asocia&#539;ie &#351;i fiecare Utilizator care utilizeaz&#259; Platforma, inclusive prin vizitarea acesteia.<br>
 1.4. Titlurile sunt incluse &icirc;n acest document pentru convenien&#355;&#259; &#351;i nu vor afecta interpretarea acestuia.<br>
 1.5. Asocia&#539;ia recomand&#259; lecturarea cu aten&#355;ie de c&#259;tre to&#539;i Utilziatorii a prezentului document ce con&#539;ine termenii &#537;i condi&#539;iile aplicabile prest&#259;rii online a Serviciilor Asocia&#539;iei.<br>
 1.6. Aspectele privind confiden&#539;ialitatea &#537;i prelucrarea datelor cu caracter personal legate de utilizarea, &icirc;n orice form&#259;, a Platformei sunt guvernate de politica de confiden&#539;ialitate ("Politica de Confiden&#539;ialitate"), care completeaz&#259; ace&#351;ti Termeni &#537;i Condi&#539;ii. V&#259; rug&#259;m s&#259; parcurge&#355;i &icirc;n &icirc;ntregime <a href="https://planteazainromania.ro/#policy_modal">Politica de Confide&#355;ialitate</a>.<br>
 1.7. Utilizarea Platformei implic&#259; acceptarea expres&#259; de c&#259;tre orice Utilizator a acestor termeni &#351;i condi&#355;ii &#351;i a Politicii de Confiden&#355;ialitate.<br>
 1.8. Prestatorul &icirc;&#351;i rezerv&#259; dreptul s&#259; modifice oric&acirc;nd <strong>"Termenii &#537;i Condi&#539;iile"</strong>, iar forma actualizat&#259; a acestora va putea fi accesat&#259; de c&#259;tre Utilizatori pe Platform&#259; &icirc;n sec&#539;iunea "Termeni &#537;i condi&#539;ii".<br>
 1.9. Ace&#537;ti Termeni &#351;i Condi&#539;ii aplicabile utiliz&#259;rii Platfomei sunt disponibile Utilizatorului pentru stocare &#351;i reproducere.<br><br>
 <strong>2. Platforma - <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">www.plateazainromania.ro</a></strong><a href="https://www.plateazainromania.ro/" title="plateazainromania.ro"></a><br><br>
 2.1. Accesul la Platform&#259; este permis oric&#259;rui poten&#355;ial Utilizator care ac&#355;ioneaz&#259; cu un scop legitim &#351;i care are inten&#355;ia de a sus&#539;ine, sub orice form&#259; proiectele &#537;i activit&#259;&#539;ile Asocia&#539;iei, cu respectarea acestor <strong>"Termeni &#537;i Condi&#539;ii"</strong>.<br>
 2.2. Este strict interzis&#259; utilizarea abuziv&#259; a Platformei. Reprezint&#259; utilizare abuziv&#259; orice fel de utilizare a Platformei &icirc;ntr-un mod care contravine practicilor comerciale &#537;i uzuale corecte, a legisla&#539;iei &icirc;n vigoare sau &icirc;n orice alt mod care ar fi de natur&#259; s&#259; prejudicieze &icirc;n orice fel Asocia&#539;ia sau afilia&#539;ii acesteia. <br>
 2.3. Asocia&#539;ia &icirc;&#351;i rezerv&#259; dreptul de a refuza accesul unor Utilziatori la o parte sau la toate func&#539;iile Platformei &#537;i de a restric&#539;iona procesarea &#537;i/sau livrarea unei cerin&#539;e dac&#259;, &icirc;n opinia rezonabil&#259; a Asocia&#539;iei, exist&#259; suspiciuni de fraud&#259; din partea Utilizatorului, dac&#259; acesta are un comportament care poate prejudicia interesele Asocia&#539;iei ori ale proiectelor acesteia sau ale afilia&#539;ilor acesteia sau dac&#259; acesta utilizeaz&#259; &icirc;n mod abuziv Platforma.<br>
 2.4. Prestatorul &icirc;&#537;i rezerv&#259; dreptul de refuza prestarea Serviciilor &icirc;n scopuri ilicite &#537;i imorale. &Icirc;n acest sens &icirc;n cazul &icirc;n care Prestatorul consider&#259; c&#259; solicitarea Serviciilor poate avea un scop imoral sau ilicit acesta va informa Utilizatorul despre refuzul de a accepta dona&#539;iile ori alte pl&#259;&#539;i &#537;i va returna contravaloarea acestora (dac&#259; au fost achitate) f&#259;r&#259; costuri suplimentare.<br>
 2.5. Prestatorul va putea refuza prestarea Serviciilor &#537;i &icirc;n cazul &icirc;n care Utilizatorul abuzeaz&#259; de modul de completare a Serviciilor a&#537;a cum este explicat pe website &#537;i nu urmeaz&#259; instruc&#539;iunile Prestatorului existente pe website cu privire la trimiterea informa&#539;iilor.<br>
 2.6. Utilizatorului &icirc;i este interzis&#259; multiplicarea sau distribuirea &icirc;n parte sau &icirc;n tot a informa&#539;iilor confiden&#539;iale, pentru a fi folosit &icirc;n afara scopului pentru care au fost colectate &#537;i prelucrate, f&#259;r&#259; acordul scris prealabil al Prestatorului.<br>
 2.7. Prin utilizarea Platformei, Utilizatorul accept&#259; &#351;i este de acord cu forma de comunicare la distan&#355;&#259; (g., telefonic sau e-mail, dac&#259; a completat aceste informa&#539;ii) prin care Prestatorul &icirc;&#537;i deruleaz&#259; opera&#539;iunile.<br>
 2.8. Toate informa&#539;iile folosite pentru descrierea Serviciilor (inclusiv, dar f&#259;r&#259; a se limita la, imagini statice ori dinamice, text descriptiv, prezent&#259;ri grafice ori video) nu impun nicio obliga&#355;ie Prestatorului, acestea av&acirc;nd exclusiv rol de prezentare &#351;i informare. Prestatorul va depune toate diligen&#355;ele rezonabile pentru a asigura corectitudinea informa&#539;iilor cu privire la informa&#539;iile comunicate, Servicii &#537;i Specifica&#539;iile acestora prezentate pe Platform&#259;.<br>
 2.9. Dac&#259; pre&#539;urile sau orice alte detalii &icirc;n leg&#259;tur&#259; cu Specifica&#539;iile Serviciilor au fost afi&#537;ate eronat pe Platform&#259;, din orice motiv, Prestatorul va informa prin e-mail Utilizatorul care a plasat o Comand&#259;, &icirc;n cel mai scurt timp &icirc;n leg&#259;tur&#259; cu o astfel de eroare.<br>
 2.10. Asocia&#539;ia poate publica pe Platform&#259; informa&#539;ii despre Servicii &#537;i/sau promo&#539;ii practicate de c&#259;tre acesta sau de c&#259;tre oricare alt ter&#539; cu care Asocia&#539;ia are &icirc;ncheiate contracte de parteneriat, &icirc;ntr-o anumit&#259; perioad&#259; de timp &#537;i &icirc;n limita stocului disponibil.<br>
 2.11. Serviciile care fac obiectul prest&#259;rii &icirc;n cadrul unei promo&#355;ii sau campanii de orice tip se vor supune &#351;i termenilor &#351;i condi&#355;iilor aplicabile respectivei campanii sau promo&#355;ii.<br>
 2.12. Orice promo&#539;ii prezentate pe Platform&#259; sunt valabile pe durata men&#539;ionat&#259;.<br>
 2.13. Dona&#539;iile/pl&#259;&#539;ile se consider&#259; acceptat&#259; de c&#259;tre Asocia&#539;ie la momentul efectu&#259;rii pl&#259;&#539;ii prin intermediul mijloacelor electronice de plat&#259; ( prin intermediul unui card de credit/debit sau prin intermediul unui transfer bancar, &icirc;n acest din urm&#259; caz comanda fiind considerat&#259; acceptat&#259; la momentul confirm&#259;rii de c&#259;tre Prestator a debit&#259;rii contului bancar de c&#259;tre Utilizator).<br>
 2.14. Pentru motive justificate (inclusiv, dar f&#259;r&#259; a se limita la suspiciunea de fraud&#259; din partea Utilizatorului, neefectuarea pl&#259;&#539;ii sau imposibilitatea tehnic&#259; a Platformei de a furniza respectivele Servicii), Prestatorul &icirc;&#537;i rezerv&#259; dreptul de a anula Comanda plasat&#259; de Utilizator. &Icirc;ntr-o astfel de situa&#355;ie, Asocia&#539;ia va &icirc;n&#351;tiin&#355;a de &icirc;ndat&#259; Utilizatorul cu privire la modificarea intervenit&#259; iar Utilizatorul va putea s&#259; accepte ori s&#259; refuze modificarea Comenzii (&icirc;n situa&#539;ia &icirc;n care modificarea este de ordin temporal sub aspectul livr&#259;rii Serviciilor). &Icirc;n cazul &icirc;n care Utilizatorul refuz&#259;, Comanda se consider&#259; anulat&#259;, iar p&#259;r&#355;ile vor fi repuse &icirc;n situa&#355;ia anterioar&#259; emiterii Comenzii (inclusiv rambursarea de c&#259;tre Prestator a oric&#259;ror sume &icirc;ncasate, dac&#259; este cazul) &#537;i f&#259;r&#259; ca Prestatorul s&#259; aib&#259; vreo r&#259;spundere fa&#539;&#259; de Utilizator.<br>
 2.15. Comanda este acceptat&#259; iar Contractul se consider&#259; &icirc;ncheiat &icirc;ntre Prestator &#537;i Utilizator, &icirc;n momentul primirii de c&#259;tre Utilizator de la Prestator, prin intermediul po&#537;tei electronice &#537;i/sau SMS, a notific&#259;rii privind efectuarea cu succes a pl&#259;&#539;ii Serviciilor. Plata Serviciilor se va putea face exclusiv conform instruc&#539;iunilor afi&#537;ate pe site, incluz&acirc;nd, dar f&#259;r&#259; a se limita la plata prin intermediul cardurilor online sau a transferului bancar (inclusive PayPal). Din Contract fac parte at&acirc;t ace&#537;ti termeni &#351;i condi&#355;ii c&acirc;t &#351;i orice &icirc;n&#355;elegeri ulterioare intervenite &icirc;ntre Utilizator &#351;i Prestator cu privire la o Comand&#259;, indiferent dac&#259; acestea sunt sau nu cuprinse &icirc;ntr-un &icirc;nscris electronic sau pe suport fizic (inclusiv, dar f&#259;r&#259; a se limita la, orice &icirc;n&#539;elegere &icirc;ntre Asocia&#539;ie &#537;i Utilizator cu privire la Produsele/Serviciile/Evenimentele realizate de Asocia&#539;ie conform specifica&#539;iilor Utilizatorului).<br>
 2.16. Prestatorul pune la dispozi&#355;ia Utilizatorului o adres&#259; de e-mail &icirc;n sec&#355;iunea "Contact" din Platform&#259;, pentru identificarea &#351;i corectarea erorilor survenite cu ocazia introducerii datelor. Ca regul&#259;, comunicarea cu Prestatorul se va realiza prin adresele men&#539;ionate la sec&#539;iunea "Contact" din Platform&#259;.<br>
 2.17. Prestatorul poate s&#259; adere oric&acirc;nd la coduri de conduit&#259; privind activitatea de furnizare online a Serviciilor urm&acirc;nd s&#259; aduc&#259; la cuno&#351;tin&#355;a Clien&#355;ilor acest fapt &#351;i s&#259; asigure posibilitatea Clien&#539;ilor de a consulta efectiv aceste coduri.<p></p>
 <strong><br>
 <br>
 3. Sus&#539;inere financiar&#259;</strong>
 <br>
 <br>
 3.1. Utilizatorul poate efectua pl&#259;&#539;i prin intermediul Platformei, prin accesarea sec&#539;iunilor special (butonul "Doneaz&#259;" aflat la adresa <a href="https://planteazainromania.ro/#doneaza" title="donez pentru plateazainromania.ro">https://planteazainromania.ro/#doneaza</a>)<br>
 3.2. Utilizatorul ce de&#539;ine un Cont &icirc;n cadrul site-ului Rena&#537;te Rom&acirc;nia, va putea identifica pl&#259;&#539;ile effectuate prin intermediul Contului. &Icirc;nregistrarea unui Cont se va putea face prin intermediul furniz&#259;rii unei adrese electronice de e-mail &#537;i a unei parole aferente sau prin intermediul log&#259;rii cu diferite tipuri de re&#539;ele sociale (incluz&acirc;nd, dar f&#259;r&#259; a se limita la Facebook, Linkedin, Google etc.).<br>
 3.3. Utilizatorul poate efectua pl&#259;&#539;i prin modalit&#259;&#539;ile indicate expres pe Platform&#259; &#537;i care pot fi consultate de c&#259;tre Utilizator cel mai t&acirc;rziu la &icirc;nceputul procesului de transfer.<br>
 3.4. Prin finalizarea Comenzii, Utilizatorul confirm&#259; c&#259; toate datele pe care le-a furnizat sunt corecte, complete &#537;i adev&#259;rate la data trasnmiterii pl&#259;&#539;ii.<br>
 3.5. Prin crearea unui Cont &#351;i, dup&#259; caz, finalizarea Comenzii, Utilizatorul consimte c&#259; Prestatorul poate s&#259; &icirc;l contacteze, prin orice mijloc disponibil, respectiv sistem automatizat de apel f&#259;r&#259; interven&#539;ie uman&#259;, fax, e-mail, &icirc;n orice situa&#539;ie &icirc;n care este necesar&#259; contactarea Utilizatorului.<br>
 3.6. Prestatorul poate anula Comanda plasat&#259; de c&#259;tre Utilizator, cu notificarea concomitent&#259; sau ulterioar&#259; a Utilizatorului, &#537;i f&#259;r&#259; ca o astfel de anulare s&#259; atrag&#259; vreo r&#259;spundere a Asocia&#539;iei fa&#539;&#259; de Utilizator, &icirc;n urm&#259;toarele cazuri:
 <ol type="a">
 <li>neacceptarea Tranzac&#539;iei de c&#259;tre banca emitent&#259; a cardului Utilizatorului, &icirc;n cazul pl&#259;&#539;ii online;</li>
 <li>nvalidarea Tranzac&#539;iei de c&#259;tre procesatorul de carduri agreat de Asocia&#539;ie, &icirc;n cazul pl&#259;&#539;ii online;</li>
 <li>datele furnizate de c&#259;tre Utilizator cu ocazia acces&#259;rii Platformei sunt incomplete sau incorecte;</li>
 <li>Prestatorul consider&#259; &icirc;n mod rezonabil c&#259; prin accesarea Platformei &#351;i plasarea Comenzii Utilizatorul urm&#259;re&#537;te un scop ilicit sau poate cauza orice fel de prejudicii Asocia&#539;iei sau afilia&#539;ilor acestuia;</li>
 <li>oricare dintre termenii &#351;i condi&#355;iile din prezentul document nu au fost respectate &icirc;ntocmai.</li>
 </ol>
 <strong>4. Tipuri de pl&#259;&#539;i. Produse. Servicii</strong><br>
 <br>
 4.1. Prin accesarea Platformei, Utilizatorul va putea sus&#539;ine financiar evenimentele/ac&#539;iunile &#537;i/sau activit&#259;&#539;ile Asocia&#539;iei, prin efectuarea de dona&#539;ii sau achizi&#539;ionarea de produse proprii ale Asocia&#539;iei ori ale partenerilor acesteia.<br>
 4.2. Valoarea dona&#539;iei este stabilit&#259; de fiecare Utilizator. Pentru anumite evenimente/ac&#539;iuni, Asocia&#539;ia poate stabili valoarea minima a unei dona&#539;ii.<br>
 4.3. Dac&#259; este cazul, Prestatorul va emite Utilizatorului documente justificative pentru pl&#259;&#539;ile efectuate, obliga&#539;ia Utilizatorului fiind s&#259; furnizeze toate informa&#539;iile necesare conform legisla&#539;iei &icirc;n vigoare pentru emiterea acestora de catre Prestator.<br>
 4.4. Conform legisla&#539;iei &icirc;n vigoare din Rom&acirc;nia, pentru pl&#259;&#539;ile pentru care Prestatorul va accepta plata cu cardul bancar, acesta nu va solicita costuri suplimentare.<br>
 4.5. &Icirc;n cazul pl&#259;&#539;ilor online, Prestatorul nu este &#537;i nu poate fi &#355;inut responsabil pentru niciun alt cost suportat de Utilizator &icirc;n plus fa&#539;&#259; de pre&#355;ul Serviciului achizi&#355;ionat incluz&acirc;nd, dar f&#259;r&#259; a se limita la, comisioane de transfer ori de conversie valutar&#259; aplicate de c&#259;tre banca emitent&#259; a cardului Utilizatorului, &icirc;n cazul &icirc;n care moneda de emitere a cardului difer&#259; de moneda &icirc;n care se efectueaz&#259; v&acirc;nzarea.
 <strong><br>
 <br>
 5. Proprietatea intelectual&#259;</strong>
 <br>
 <br>
 5.1. Denumirile comerciale, m&#259;rcile, drepturile de autor &#351;i orice alte alte drepturi de proprietate intelectual&#259; &icirc;nregistrate sau &icirc;n curs de &icirc;nregistrare referitoare la Serviciile de&#539;inute sau utilizate de Asocia&#539;ie sunt &#537;i vor r&#259;m&acirc;ne proprietatea exclusiv&#259; a Asocia&#539;iei Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;, sau dup&#259; caz, a licen&#355;iatorilor acesteia. Utilizatorul nu va avea niciun drept &#537;i nicio preten&#355;ie cu privire la acestea.<br>
 5.2. Utilizatorul nu va ac&#355;iona &icirc;n niciun fel care ar putea aduce atingere drepturilor prev&#259;zute &icirc;n art. 5.1 de mai sus. Utilizatorul se oblig&#259; s&#259; nu foloseasc&#259; &icirc;n activitatea sa niciun semn sau denumire similar&#259; sau identic&#259; cu m&#259;rcile, denumirile comerciale ale Asocia&#539;iei etc., fie ca parte dintr-o denumire fie &icirc;n orice alt mod., f&#259;r&#259; acordul prealabil al Asocia&#539;iei.<br>
 5.3. Toate informa&#539;iile disponibile pe Platform&#259; (inclusiv, dar f&#259;r&#259; a se limita la, imagini, text, logo-uri, simboluri) care pot fi vizualizate sau accesate &icirc;n orice mod prin utilizarea unui echipament electronic, con&#539;inutul e-mailurilor trimise Utilizatorului de c&#259;tre Prestator, orice informa&#355;ie comunicat&#259; Utilizatorului (inclusiv, dar f&#259;r&#259; a se limita la, date referitoare la Prestator, activitatea acestuia etc.) prin orice mijloc de c&#259;tre un reprezentant al Prestatorului sunt &#537;i r&#259;m&acirc;n proprietatea exclusiv&#259; a Asocia&#539;iei. Utilizatorul poate copia, transfera &#537;i/sau utiliza astfel de date numai &icirc;n scopuri personale sau &icirc;n afara unei activit&#259;&#539;i desf&#259;&#537;urate cu titlu profesional &#537;i numai &icirc;n cazul &icirc;n care nu intr&#259; &icirc;n conflict cu ace&#537;ti "Termeni &#537;i condi&#539;ii".<br>
 5.4. Prestatorul va de&#539;ine &icirc;n mod exclusiv toate drepturile de proprietate intelectual&#259; (inclusiv, dar f&#259;r&#259; a se limita la, drepturi de autor, drepturi asupra m&#259;rcilor, drepturi de design industrial) asupra tuturor elementelor prezente &icirc;n cadrul Platoformei, a evenimentelor &#537;i ac&#539;iunilor organizate de Asocia&#539;ie precum &#537;i toate drepturile (inclusiv dar f&#259;r&#259; a se limita la dreptul de a folosi, modifica, dezv&#259;lui sau publica) asupra ideilor, conceptelor, know-how-ul, metodelor, solu&#539;iilor, tehnicilor, proceselor &#537;i aptitudinile &#537;i adapt&#259;rile serviciilor/ac&#539;iunilor &#537;i evenimentelor emise de Asocia&#539;ie, pe toat&#259; durata desf&#259;&#537;ur&#259;rii activit&#259;&#539;ii sale.<br>
 5.5. Utilizatorul ia la cuno&#537;tin&#539;&#259; &#537;i accept&#259; c&#259; prin utilizarea Platformei, sus&#539;inerea ac&#539;iunilor &#537;i evenimentelor Asocia&#539;iei, nu are loc niciun transfer al niciunui drept de proprietate intelectual&#259; sau industrial&#259; cu privire la ideile, denumirile, design-ul, m&#259;rcile, conceptele, know-how-ul, metodele, solu&#539;iile, tehnicile, scripturi-le, codurile, procesele, aptitudinile &#537;i adapt&#259;rile con&#539;inute de platforme sau aferente Serviciilor.<br>
 5.6. Utilizatorului nu &icirc;i este permis&#259; copierea, distribuirea, publicarea, transferul c&#259;tre ter&#539;e p&#259;r&#539;i, modificarea si/sau altfel alterarea, utilizarea, legarea la, expunerea, includerea oric&#259;rui con&#539;inut &icirc;n orice alt context dec&acirc;t cel original inten&#539;ionat de Asocia&#539;ie, includerea oric&#259;rui con&#539;inut &icirc;n afara celor editabile emise de Asocia&#539;ie, &icirc;ndep&#259;rtarea &icirc;nsemnelor care semnific&#259; dreptul de autor al Asocia&#539;iei, precum &#537;i participarea la transferul, v&acirc;nzarea, distribu&#539;ia unor materiale realizate prin reproducerea, modificarea sau afi&#537;area Serviciilor, dec&acirc;t cu acordul scris expres al Asocia&#539;iei, oricare din acestea din urm&#259; rezerv&acirc;ndu-&#537;i dreptul de a recupera orice fel de prejudiciu cauzat (direct, indirect, prezent &#537;i viitor).
 <strong><br>
 <br>
 6. Sesiz&#259;ri &#537;i reclama&#539;ii</strong>
 <br>
 <br>
 6.1. Pentru sesiz&#259;ri sau reclama&#539;ii legate de Serviciile, pl&#259;&#539;ile ori alte evenimente/sesiz&#259;ri, Utilizatorul are la dispozi&#539;ie formularul de contact disponibil pe Platform&#259;.<br>
 6.2. Pentru sesiz&#259;rile privind Regulamentul general privind protec&#539;ia datelor v&#259; rug&#259;m s&#259; ne contacta&#539;i prin email pe adresa: <a href="mailto:emil.mailat@golegal.ro">emil.mailat@golegal.ro</a>.<br>
 6.3. Sesiz&#259;rile recep&#355;ionate vor fi solu&#539;ionate &icirc;n general &icirc;n termen de 30 (treizeci) de zile calendaristice de la primirea lor.
 <br>
 <br>
 <strong>7. Publicitate</strong><br>
 <br>
 7.1. Utilizatorul &icirc;&#351;i poate exprima consim&#355;&#259;m&acirc;ntul pentru a primi comunic&#259;ri comerciale prin po&#351;ta electronic&#259;, permi&#355;&acirc;nd Prestatorului &#537;i colaboratorilor s&#259;i s&#259; efectueze astfel de comunic&#259;ri.<br>
 7.2. Utilizatorul poate oric&acirc;nd s&#259; revoce consim&#355;&#259;m&acirc;ntul privind astfel de comunic&#259;ri comerciale prin:
 <ol type="a">
 <li>transmiterea unei solicit&#259;ri &icirc;n scris Asocia&#539;iei la adresa de e-mail din sec&#355;iunea "Contact" din Platform&#259;; &icirc;n acest caz, revocarea va produce efecte &icirc;n cel mult 48 (patruzeci &#537;i opt) de ore de la ini&#539;ierea procedurii;</li>
 <li>renun&#539;area la primirea Newslettere-lor, &icirc;n orice moment, prin accesarea link-ului dedicat care se reg&#259;se&#537;te &icirc;n cuprinsul oric&#259;rui Newsletter;</li>
 <li>bifarea optiunii de retragere a consim&#355;&#259;m&acirc;ntului &icirc;n sec&#355;iunea dedicat&#259; de pe Platform&#259;.</li>
 </ol>
 7.3. Newslettere-le Asocia&#539;iei sunt transmise prin intermediul partenerilor specializa&#539;i &#537;i agrea&#539;i de aceasta.<br>
 7.4. Renun&#539;area Utilziatorului la primirea Newslettere-lor nu implic&#259; renun&#539;area la acceptul dat pentru restul "Termenilor &#537;i condi&#539;iilor" privind accesarea &#537;i utilizarea platformelor Asocia&#539;iei.
 <strong><br>
 <br>
 8. Promovarea evenimentelor, ac&#539;iunilor &#537;i activi&#259;&#539;ilor Asocia&#539;iei</strong>
 <br>
 <br>
 8.1. Toate activit&#259;&#539;ile asocia&#539;iei, independente sau al&#259;turi de al&#539;i parteneri, sunt promovate prin intermediul Platformelor proprii precum &#537;i preponderant pe re&#539;elele de socializare.<br>
 8.2. Acestea sunt considerate evenimente publice, cu acces liber pentru toate persoanele ce respect&#259; prevederile legislative &#537;i care au un comportament civilizat.<br>
 8.3. Pe toat&#259; durata desf&#259;&#537;ur&#259;rii acestor tip de ac&#539;iuni se vor efectua poze &#537;i film&#259;ri video ce vor fi promovate pe Platformele Asocia&#539;iei, partenerilor acesteia precum &#537;i pe re&#539;elele de socializare, doar &icirc;n scopul &icirc;n care au fost colectate.<br>
 8.4. Informarea privind acest tip de prelucrare a datelor se consider efectuat&#259; &icirc;n momentul &icirc;nscrierii la eveniment.<br>
 8.5. Pentru fiecare eveniment, Asocia&#539;ia va emite regulile privind condi&#539;iile de fotografiere &#537;i &icirc;nregistrare video a persoanelor prezente.
 <strong><br>
 <br>
 9. Prelucrarea datelor cu caracter personal</strong>
 <br>
 <br>
 9.1. Prin utilizarea Platformei, Utilizatorul &icirc;ntelege &#351;i accept&#259; s&#259; transmit&#259; Asocia&#539;iei date cu caracter personal, aceste date urm&acirc;nd s&#259; fac&#259; obiectul prelucr&#259;rii &icirc;n conformitate cu &#351;i pentru scopurile prev&#259;zute &icirc;n <strong><a href="https://planteazainromania.ro/#policy_modal">"Nota de informare"</a></strong>, care completeaz&#259; ace&#351;ti "Termeni &#537;i Condi&#539;ii".<br>
 9.2. Prin accesarea website-ului <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">www.plateazainromania.ro</a> se colecteaz&#259; date si prin intermediul cookie-urilor. Mai multe detalii privind modul de colectare, stocare precum &#537;i posibilit&#259;&#539;ile de adminsitrare a acestora pot fi accesate prin "Politica de cookie".
 <br>
 <br>
 <strong>10. Confiden&#539;ialitate</strong><br>
 <br>
 10.1. At&acirc;t Prestatorul c&acirc;t &#537;i Utilizator se oblig&#259; &#537;i garanteaz&#259; s&#259; p&#259;streze confiden&#539;ialitatea Informa&#539;iilor Confiden&#539;iale, s&#259; previn&#259; divulgarea acestora ter&#539;ilor &#537;i s&#259; nu le foloseasc&#259; &icirc;n alte scopuri dec&acirc;t cele avute &icirc;n vedere prin prezentul Contract, cu excep&#539;ia celor autorizate &icirc;n prealabil &icirc;n scris de c&#259;tre Prestator/Utilizator &#537;i sub rezerva termenilor &#537;i condi&#539;iilor impuse de aceasta.<br>
 10.2. Informa&#539;iile Confiden&#539;iale pot fi puse la comunicate fie &icirc;n scris, &icirc;n form&#259; lizibil&#259; vizual sau electronic, inclusiv prin fax sau prin alte forme electronice de transmitere sau oral, &#537;i pot fi marcate ca fiind confiden&#539;iale sau nu.<br>
 10.3. Urm&#259;toarele informa&#539;ii nu sunt considerate ca fiind Informa&#539;ii Confiden&#539;iale:
 <ol type="i">
 <li>sunt sau au devenit publice (inclusiv, f&#259;r&#259; limitare la orice informa&#539;ii prezentate oric&#259;rei agen&#539;ii guvernamentale &#537;i disponibile publicului) altfel dec&acirc;t &icirc;n urma unei dezv&#259;luiri de c&#259;tre Prestator cu &icirc;nc&#259;lcarea prezentei sec&#539;iunii;</li>
 <li>sunt puse la dispozi&#539;ia Prestatorului pe baze neconfiden&#539;iale dintr-o surs&#259; diferit&#259; de Utilizator, despre care Prestatorul consider&#259; c&#259; nu &icirc;i este interzis s&#259; dezv&#259;luie astfel de informa&#539;ii c&#259;tre Prestator;</li>
 <li>sunt cunoscute de Prestator &icirc;nainte de a fi primite de la Utilizator f&#259;r&#259; nicio obliga&#539;ie de confiden&#539;ialitate;</li>
 <li>sunt dezvoltate de Prestator independent de Informa&#539;iile Confiden&#539;iale dezv&#259;luite de Utilizator.</li>
 </ol>
 10.4. Utilizatorul nu va dezv&#259;lui niciunui ter&#539; Informa&#539;iile Confiden&#539;iale primite de la Prestator, cu excep&#539;ia informa&#539;iilor publice (de ex. Diploma de participare la evenimentele Asocia&#539;iei) &#537;i doar &icirc;n condi&#539;iile ar&#259;tate prin prezentele "Termeni &#537;i condi&#539;ii" &#537;i cu excep&#539;ia cazului &icirc;n care este obligat conform legisla&#539;iei &icirc;n vigoare. &Icirc;n cazul &icirc;n care Utilizator va dezv&#259;lui Informa&#539;iile Confiden&#539;iale unei alte persoane (publice sau private) dec&acirc;t cele necesare pentru ducerea la &icirc;ndeplinire a Serviciului contractat ori a unei obliga&#539;ii legale, Prestatorul &icirc;&#537;i rezerv&#259; dreptul de a se &icirc;ndrepta &icirc;mpotriva Utilizatorului pentru acoperirea oric&#259;ror prejudicii ar putea rezulta din aceast&#259; dezv&#259;luire. 
 </div>
            
            
            
            
    
          </div>
          
        </div>
      </div>
    </div>
    
    
    
    
    
    <div class="modal fade modal-common" id="exampleModal_pdc" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="padding: 50px 60px;">
          <div class="modal-header" style="position: relative;">
            <h6 class="section-title" style="padding-top:5px;margin-bottom: 0;">[Politica_de_<span>confiden&#539;ialitate</span>]</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="5.50098" y="0.00976562" width="28.8302" height="7.77959" rx="2" transform="rotate(45 5.50098 0.00976562)" fill="#F84141"/>
                <rect x="26.0941" y="5.50098" width="28.8302" height="7.77959" rx="2" transform="rotate(135 26.0941 5.50098)" fill="#F84141"/>
                </svg>
                </button>
          </div>
         
          <div class="modal-body">
            
            <h4 class="section-sub-title">Politica de confiden&#539;ialitate</h4>
            
            
            <div class="bank-add" style="margin-bottom: 20px; font-size: 12px; color:gray;">
 <strong>NOT&#258; DE INFORMARE<br>CU PRIVIRE LA PRELUCRAREA DATELOR CU CARACTER PERSONAL</strong>
 <strong><br>
 <br>
 Asociatia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;, cu sediul &icirc;n Mun. S&#259;cele, str. Ciuca&#537; nr. 54, jud. Bra&#537;ov, CIF 34521305, si cont bancar deschis la Credit Europe Bank, reprezentata de Mihai Mihu, &icirc;n calitate de pre&#537;edinte, email <a href="mailto:contact@cri.org.ro">contact@cri.org.ro</a></strong> v&#259; informeaz&#259; prin prezenta despre prelucrarea datelor dumneavoastr&#259; personale de c&#259;tre <strong>Asociatia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;</strong> &#537;i drepturile pe care le ave&#539;i &icirc;n conformitate cu REGULAMENTUL (UE) 2016/679 al Parlamentului European &#537;i al Consiliului din 27 aprilie 2016 (denumit &icirc;n continuare GDPR) &#537;i legisla&#539;ia na&#539;ional&#259; privind protec&#539;ia &#537;i securitatea datelor personale, &icirc;n vigoare.<br><br>
 Ne propunem s&#259; protej&#259;m datele dumneavoastr&#259; &#537;i s&#259; fim transparen&#539;i cu privire la categoriile de date prelucrate. <strong>Asociatia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;</strong> &icirc;n&#539;elege obliga&#539;iile care &icirc;i revin fa&#539;&#259; de dumneavoastr&#259; ca persoan&#259; vizat&#259; &#537;i dore&#537;te s&#259; v&#259; ajute s&#259; &icirc;n&#539;elege&#539;i cum &#537;i de ce prelucr&#259;m datele dumneavoastr&#259;.<br><br>
 Aceast&#259; not&#259; de informare are scopul de a v&#259; explica modul &icirc;n care are loc prelucrarea datelor dumneavoastr&#259; cu caracter personal &#537;i modul &icirc;n care ne asigur&#259;m c&#259; aceste date sunt prelucrate responsabil &#537;i &icirc;n conformitate cu legisla&#539;ia privind protec&#539;ia datelor cu caracter personal care este aplicabil&#259;.<br><br>
 Deoarece legisla&#539;ia &icirc;n acest domeniu se schimb&#259; rapid &#537;i noi vom revizui aceast&#259; notificare &icirc;n acord cu noile reglement&#259;ri.
 <br><br>
 CINE SUNTEM<br>
 <strong>Asocia&#539;ia "Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;"</strong> a ap&#259;rut ca o necesitate &icirc;n via&#539;&#259; societ&#259;&#539;ii rom&acirc;ne&#537;ti av&acirc;nd ca principal scop promovarea &#537;i sus&#539;inerea drepturilor &#537;i intereselor sociale, culturale, economice &#537;i profesionale ale rom&acirc;nilor afla&#539;i &icirc;n Rom&acirc;nia sau &icirc;n afara &#539;&#259;rii. Credem &icirc;n Rom&acirc;nia &#537;i &icirc;n capacitatea noastr&#259; de a deveni mai buni. Pentru c&#259; valorile &icirc;n care credem sunt <strong>Integritatea, Responsabilitatea &#537;i Implicarea social&#259;</strong>, echipa noastr&#259; &icirc;&#537;i propune s&#259; restabileasc&#259; o stare de normalitate &icirc;n comunit&#259;&#539;ile &icirc;n care activeaz&#259;, prin proiectele pe care &#537;i le propune.
 <br><br>Ne implic&#259;m &icirc;n schimbarea Rom&acirc;niei prin urm&#259;toarele proiecte:
 <ul>
 <li>Planteaz&#259; &icirc;n Rom&acirc;nia</li>
 <li>Vene vii</li>
 <li>Cucuie&#539;ii maraton</li>
 <li>Ora verde</li>
 <li>Adopt&#259; un &#539;&#259;ran</li>
 <li>Mall &#539;&#259;r&#259;nesc</li>
 <li>Agapa cu me&#537;te&#537;ug</li>
 <li>Irom&acirc;nia.eu</li>
 <li>Rena&#537;te Rom&acirc;nia</li>
 <li>Aproapele meu</li>
 </ul>
 &Icirc;n func&#539;ie de fiecare proiect, suntem nevoi&#539;i s&#259; prelucr&#259;m datele dumneavoastr&#259; cu caracter personal, necesare desf&#259;&#537;ur&#259;rii activit&#259;&#539;ii.
 <br><br>
 CE DATE CU CARACTER PERSONAL PRELUCR&#258;M<br><br>
 Pentru desf&#259;&#537;urarea serviciilor asocia&#539;iei, pentru respectarea prevederilor legale dar &#537;i pentru organizarea eficient&#259; a activit&#259;&#539;ii noastre, prelucr&#259;m urm&#259;toarele categorii de date cu caracter personal:<br>
 <strong>Detalii personale &#537;i date de contact</strong>, cum ar &#64257;: nume; prenume, adres&#259; de domiciliu / re&#351;edin&#355;&#259;; num&#259;r de telefon mobil/&#64257;x; adres&#259; de email, user name re&#539;ele socializare.<br>
 <strong>Detalii de plat&#259;</strong>, cum ar &#64257;: adres&#259; de facturare; num&#259;rul contului bancar sau al cardului bancar/ cod IBAN; numele &#351;i prenumele titularului contului bancar sau al cardului bancar (poate &#64257; altul dec&acirc;t dumneavoastr&#259; dac&#259; altcineva a efectuat plata unei facturi sau dona&#539;ii &icirc;n numele &#537;i pentru dumneavoastr&#259;); data de la care cardul bancar este valabil; data expir&#259;rii cardului bancar; date financiare specifice &icirc;n func&#539;ie de modul de plat&#259; (PayPal, Revolut, transfer bancar etc.).<br>
 <strong>Detalii profesionale</strong>, cum ar &#64257;: angajator; pozi&#355;ie; studii.<br>
 <strong>Opinii &#351;i viziuni (pot include date sensibile)</strong>, cum ar &#64257;: orice opinii &#351;i viziuni pe care ni le transmite&#355;i sau orice opinii &#351;i viziuni pe care le posta&#355;i public despre noi pe re&#355;elele de socializare (social media) sau pe care le face&#355;i cunoscute pe alte canale publice.<br>
 <strong>Date referitoare la achizi&#539;ii &#537;i interac&#539;iunea cu noi</strong>, cum ar &#64257;: eviden&#539;e ale interac&#355;iunilor dumneavoastr&#259; cu noi; detalii referitoare la istoricul achizi&#355;iilor dumneavoastr&#259; de la noi.
 <br><br>
 SURSA DATELOR CU CARACTER PERSONAL<br><br>
 &Icirc;n principal, informa&#539;iile pe care le proces&#259;m provin direct de la dumneavoastr&#259; &icirc;n momentul &icirc;n care accesa&#539;i unul din site-urile noastre, deveni&#539;i membru sau simpatizant, sub orice form&#259; a activit&#259;&#539;ii noastre. Vom solicita doar informa&#539;iile strict necesare asigur&#259;rii cadrului legal obligatoriu &icirc;n astfel de situa&#539;ii, precum &#537;i informa&#539;ii ce &#539;in de proiectele noastre, organizarea &#537;i desf&#259;&#537;urarea activit&#259;&#539;ii.<br><br>
 Exist&#259; cazuri c&acirc;nd informa&#539;iile provin de la partenerii no&#537;tri. &Icirc;n acest caz, ne rezum&#259;m la prelucrarea datelor de contact &#537;i datelor personale strict necesare desf&#259;&#537;ur&#259;rii activit&#259;&#539;ii, pentru a v&#259; facilita accesul &icirc;n cele mai bune condi&#539;ii la serviciile &#537;i proiectele <strong>Asocia&#539;iei Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;</strong>.<br><br>
 Indiferent de sursa de unde provin datele cu caracter personal, ele vor fi procesate cu maxim&#259; confiden&#539;ialitate &#537;i cu asigurarea securit&#259;&#539;ii acestora.
 <br><br>
 TEMEIURILE PE BAZA C&#258;RORA PRELUCR&#258;M DATELE DUMNEAVOASTR&#258;<br><br>
 Datele cu caracter personal prelucrate le catalog&#259;m &icirc;n date sensibile &#537;i alte date.<br><br>
 <strong>Datele cu caracter personal sensibile sunt cele referitoare la datele cu caracter medical (stare de sanitate, afec&#539;iuni etc.).</strong><br><br>
 <strong>Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;</strong> nu prelucreaz&#259; &icirc;n general date cu caracter personal sensibile, cu excep&#539;ia proiectelor specifice (de ex. <strong><a href="https://www.venevii.ro/" title="Vene vii" target="_blank">Vene vii</a></strong>) sau a altor proiecte speciale, &icirc;n care prelucrarea datelor este strict necesar&#259; desf&#259;&#537;ur&#259;rii acestora.<br><br>
 &Icirc;n cazul &icirc;n care suntem nevoi&#539;i s&#259; efectu&#259;m aceast&#259; prelucrare, vom avea grij&#259; s&#259; inform&#259;m &icirc;n prealabil persoanele vizate &#537;i, &icirc;n cazul &icirc;n care prelucrarea nu se desf&#259;&#537;oar&#259; &icirc;n baza unui interes public, vital sau legal, s&#259; ob&#539;inem &icirc;n prealabil consim&#539;&#259;m&acirc;ntul expres pentru aceast&#259; prelucrare.<br><br>
 <strong>Temeiurile pentru care prelucr&#259;m datele dumneavoastr&#259; cu caracter personal (altele dec&acirc;t datele sensibile)</strong><br><br>
 Prelucr&#259;m datele dumneavoastr&#259; cu caracter personal, altele dec&acirc;t datele sensibile, prin prisma obliga&#539;iilor legale (de ex. datele personale necesare &icirc;ncheierea contractelor de voluntariat, redirec&#539;ionarea cotei de 2% din impozit etc.), &icirc;n baza interesului nostru legitim (de ex. organizarea membrilor &#537;i sus&#539;in&#259;torilor asocia&#539;iei &icirc;ntr-un sistem de eviden&#539;&#259; pentru un contact facil) precum &#537;i &icirc;n baza unui consim&#539;&#259;m&acirc;nt expres al dumnevoastr&#259; (de ex. v-ati exprimat interesul &icirc;n a participa la unul din evenimente, motiv pentru care ve&#539;i primi informa&#539;ii specifice privind organizarea acestuia).<br><br>
 Putem prelucra datele dumneavoastr&#259; pentru &icirc;ndeplinirea obliga&#355;iilor noastre de arhivare, a obliga&#355;iilor de a comunica unor autorit&#259;&#355;i publice, la cerere, anumite informa&#355;ii sau a altor obliga&#355;ii legale.
 <br><br>
 SCOPURILE PENTRU CARE PRELUCR&#258;M DATE CU CARACTER PERSONAL REFERITOARE LA DVS.<br><br>
 Prelucrarea datelor cu carcater personal se realizeaz&#259; &icirc;n urm&#259;toarele scopuri:<br>
 <strong>a) Desf&#259;&#537;urarea activit&#259;&#539;ilor pentru care a fost &icirc;nfiin&#539;at&#259; asocia&#539;ia, conform statului &#537;i a actului constitutiv.</strong><br>
 Scopul <strong>Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;</strong> &icirc;n principal const&#259; &icirc;n promovarea &#537;i sus&#539;inerea drepturilor &#537;i intereselor sociale, culturale, economice &#537;i profesionale ale rom&acirc;nilor afla&#539;i &icirc;n Rom&acirc;nia sau &icirc;n afara &#539;&#259;rii. Pentru realizarea acestuia am creat &#537;i sus&#539;inut evenimente &#537;i proiecte ce necesit&#259; date cu caracter personal specifice. Pentru mai multe detalii privind scopul prelucr&#259;rii precum &#537;i &icirc;n ce mod prelucr&#259;m aceste date, &icirc;n func&#539;ie de eveniment/proiect, v&#259; rug&#259;m s&#259; accesa&#539;i link-urile de mai jos:<br>
 <ul>
 <li><a href="https://www.planteazainromania.ro/" title="Planteaz&#259; &icirc;n Rom&acirc;nia" target="_blank">Planteaz&#259; &icirc;n Rom&acirc;nia</a></li>
 <li><a href="https://www.venevii.ro/" title="Vene vii" target="_blank">Vene vii</a></li>
 <li><a href="https://cri.org.ro/c/cucuietii-maraton" title="Cucuie&#539;ii maraton" target="_blank">Cucuie&#539;ii maraton</a></li>
 <li><a href="https://cri.org.ro/c/ora-verde" title="Ora verde" target="_blank">Ora verde</a></li>
 <li><a href="https://www.adoptauntaran.ro/" title="Adopt&#259; un &#539;&#259;ran" target="_blank">Adopt&#259; un &#539;&#259;ran</a></li>
 <li><a href="https://www.malltaranesc.ro/" title="Mall &#539;&#259;r&#259;nesc" target="_blank">Mall &#539;&#259;r&#259;nesc</a></li>
 <li><a href="https://cri.org.ro/c/agapa-cu-mestesug" title="Agapa cu me&#537;te&#537;ug" target="_blank">Agapa cu me&#537;te&#537;ug</a></li>
 <li><a href="https://cri.org.ro/c/iromaniaeu" title="Irom&acirc;nia.eu" target="_blank">Irom&acirc;nia.eu</a></li>
 <li><a href="https://cri.org.ro/c/renaste-romania" title="Rena&#537;te Rom&acirc;nia" target="_blank">Rena&#537;te Rom&acirc;nia</a></li>
 <li><a href="https://cri.org.ro/c/aproapele-meu" title="Aproapele meu" target="_blank">Aproapele meu</a></li>
 </ul>
 <strong>b) Comunic&#259;ri de marketing</strong><br>
 Comunicarea cu dumneavoastr&#259; prin orice mijloace (de exemplu, email, telefon mobil sau &#64257;x, mesaje telefonice (SMS-uri), po&#351;t&#259;, mesaje transmise pe platformele de socializare sau &icirc;n persoan&#259;) nout&#259;&#355;i privind activit&#259;&#539;ile disponibile, abonare la newsletter sau furnizarea alte informa&#355;ii care v-ar putea interesa. <br><br>
 <strong>c) &Icirc;ndeplinirea obliga&#355;iilor noastre legale</strong><br>
 &Icirc;ndeplinirea obliga&#355;iilor noastre legale cu privire la arhivare, contabilitate, securitate, &#355;inerea eviden&#355;elor &#537;i a altor obliga&#539;ii pe care legisla&#539;ia ni le impune.<br><br>
 <strong>d) Gestiunea &#64257;nanciar&#259;</strong><br>
 Eliberarea bonurilor, a facturilor &#351;i a chitan&#355;elor c&#259;tre dumneavoastr&#259;; primirea pl&#259;&#355;ilor de la dumneavoastr&#259; inclusiv &icirc;nregistrarea pl&#259;&#539;ilor efectuate de alt&#259; persoan&#259; &icirc;n numele dumneavoastr&#259;; recuperarea debitelor (inclusiv prin intermediul companiilor specializate &icirc;n recuperarea de crean&#355;e); transmiterea de noti&#64257;c&#259;ri &#537;i coresponden&#539;&#259; comercial&#259;, elaborarea de rapoarte &#64257;nanciare/ opera&#355;ionale, a rapoartelor de activitate &#351;i emiterea situa&#355;iilor &#64257;nanciare/ cu privire la contracte.<br><br>
 <strong>e) Solu&#355;ionarea disputelor</strong><br>
 Formularea de cereri &#351;i de ap&#259;r&#259;ri &icirc;naintea autorit&#259;&#355;ilor publice &#351;i a altor entit&#259;&#355;i care solu&#355;ioneaz&#259; dispute ce v&#259; privesc direct sau &icirc;n care sunte&#539;i parte.<br><br>
 <strong>f) Customer care</strong><br>
 Realizarea de sondaje &#351;i adresarea de &icirc;ntreb&#259;ri cu scopul de a ob&#355;ine opinia dumneavoastr&#259; cu privire la serviciile noastre av&acirc;nd scopul de a &icirc;mbun&#259;t&#259;&#539;ii produsele, campaniile &#537;i serviciile noastre - identi&#64257;carea poten&#355;ialelor probleme cu privire la serviciile noastre existente &icirc;n vederea &icirc;mbun&#259;t&#259;&#539;irii acestora (inclusiv prin realizarea de audituri); testarea &icirc;mbun&#259;t&#259;&#355;irilor realizate asupra serviciilor noastre sau a noilor noastre servicii; solu&#355;ionarea sesiz&#259;rilor dumneavoastr&#259;.<br><br>
 <strong>g) Imagini foto/video</strong><br>
 Acestea sunt realizate &icirc;n cadrul evenimentelor asocia&#539;iei, precum &#537;i pozele/film&#259;rile realizate de participan&#539;i, promovate pe re&#539;elele sociale, website-uri sau alte platforme de promovare, <strong>cu scopul de a promova activitatea asocia&#539;iei</strong>.<br><br>
 <strong>Evenimentele noastre sunt evenimente publice, iar utilizarea acestor imagini (foto/video) sunt necesare promov&#259;rii, in spiritul caracterului non-profit al asocia&#539;iei.</strong> <br><br>
 CUI VOM DIVULGA DATELE DUMNEAVOASTR&#258;<br><br>
 Ca regul&#259;, nu divulg&#259;m datele dumneavoastr&#259; c&#259;tre alte companii, organiza&#355;ii sau persoane din orice &#355;ar&#259; (inclusiv Rom&acirc;nia).<br>
 &Icirc;n cazul &icirc;n care suntem nevoi&#539;i s&#259; divulg&#259;m aceste date, categoriile identificate de destinatari sunt:<br>
 <strong>Angajatorul dumneavoastr&#259;</strong> &ndash; &icirc;n cazul unei conven&#539;ii &icirc;ncheiate &icirc;ntre noi &#537;i acesta, iar dumneavoastr&#259; sunte&#539;i beneficiarul serviciilor ori persoana desemnt&#259; pentru desf&#259;&#537;urarea acesteia (de ex. al&#259;turi de angajatorul dumneavoastr&#259; putem organiza un workshop specific de plantare a copacilor, la care participan&#539;ii sunt doar angaja&#539;ii companiei).<br>
 <strong>Autorit&#259;&#539;i publice din orice domeniu</strong> &ndash; &icirc;n acord cu legisla&#539;ia aplicabil&#259;.<br>
 <strong>Colaboratori &ndash; operatori asocia&#539;i</strong> - &icirc;n vederea desf&#259;&#537;ur&#259;rii unui contract comercial &icirc;n care sunte&#539;i parte ori premerg&#259;tor acestuia (de ex. un partener comercial poate oferi reduceri la produsele sale participan&#539;ilor la un anumit eveniment organizat de Asocia&#539;ie).<br>
 <strong>Colaboratori &ndash; operatori asocia&#539;i</strong> - &icirc;n vederea desf&#259;&#537;ur&#259;rii unui proiect comun al&#259;turi de o alt&#259; asocia&#539;ie/ONG.<br>
 <strong>Contabili, auditori, avoca&#539;i &#537;i al&#539;i consultan&#539;i profesionali externi ai no&#537;tri</strong>, din Rom&acirc;nia sau din str&#259;in&#259;tate &ndash; ace&#537;tia vor &#64257; obliga&#539;i printr-o lege sau prin contractul &icirc;ncheiat cu noi s&#259; p&#259;streze con&#64257;den&#539;ialitatea datelor dumneavoastr&#259;.<br>
 <strong>Persoane &#64257;zice sau juridice care ac&#539;ioneaz&#259; ca persoane &icirc;mputernicite pentru noi, &icirc;n diverse domenii</strong> (de exemplu, servicii de plat&#259;, servicii de arhivare sau distrugere de documente etc.) de oriunde din lume, pe care &icirc;i vom obliga &icirc;ns&#259; s&#259; respecte cerin&#539;ele legisla&#539;iei care v&#259; protejeaz&#259; drepturile &ndash; ace&#537;tia presteaz&#259; anumite servicii pentru noi.<br>
 <strong>Orice persoan&#259;, agen&#539;ie sau instan&#539;&#259; relevant&#259; din Rom&acirc;nia sau din alt stat</strong> &ndash; &icirc;n m&#259;sura necesar&#259; pentru constatarea, exercitarea sau ap&#259;rarea unui drept al nostru &icirc;n instan&#539;&#259;.<br>
 <strong>Partenerii no&#537;tri</strong>, cu care ne a&#64258;&#259;m &icirc;n rela&#539;ii contractuale &ndash; furnizori de servicii de marketing, SEO, design, etc.<br><br>
 Atunci c&acirc;nd folosim o persoan&#259; &#64257;zic&#259; sau juridic&#259; drept persoan&#259; &icirc;mputernicit&#259; pentru prelucrarea datelor dumneavoastr&#259; cu caracter personal, ne vom asigura c&#259; aceasta a &icirc;ncheiat un act scris cu noi prin care &icirc;&#537;i asum&#259;, printre alte obliga&#539;ii pe care legisla&#539;ia protec&#539;iei datelor cu caracter personal le prevede, obliga&#539;iile de a (i) prelucra datele cu caracter personal numai potrivit instruc&#539;iunilor noastre scrise pe care i le-am furnizat &icirc;n prealabil &#537;i de a (ii) implementa efectiv m&#259;suri pentru protejarea con&#64257;den&#539;ialit&#259;&#539;ii &#537;i asigurarea securit&#259;&#539;ii datelor cu caracter personal. Ne vom asigura, de asemenea, c&#259; actul scris dintre noi &#537;i persoana &icirc;mputernicit&#259; prevede pentru aceasta cel pu&#539;in toate celelalte obliga&#539;ii pe care le prevede legisla&#539;ia aplicabil&#259; cu privire la protec&#539;ia datelor cu caracter personal.
 <br><br>
 CUI &#536;I &Icirc;N CE CONDI&#538;II VOM TRANSFERA DATELE DVS. C&#258;TRE O &#538;AR&#258; TER&#538;&#258; SAU ORGANIZA&#538;IE INTERNA&#538;IONAL&#258;<br><br>
 &Icirc;n acest moment nu transfer&#259;m &#537;i nu inten&#539;ion&#259;m s&#259; transfer&#259;m datele dumneavoastr&#259; cu caracter personal sau o parte dintre aceastea c&#259;tre alte companii, organiza&#355;ii sau persoane din state ter&#355;e sau c&#259;tre organiza&#355;ii interna&#355;ionale.<br>
 Dac&#259; va &#64257; necesar s&#259; transfer&#259;m datele dumneavoastr&#259; c&#259;tre vreuna dintre destina&#539;iile de mai sus, v&#259; vom transmite &icirc;n prealabil o nou&#259; not&#259; de informare cu privire la aceasta.
 <br><br>
 C&Acirc;T TIMP VOM STOCA DATELE DUMNEAVOASTR&#258;<br><br>
 Vom stoca datele dumneavoastr&#259; pentru o perioad&#259; cuprinsa intre 6 luni si 11 ani (&icirc;n cazul documentelor contabile). Pentru stocarea datelor dumneavoastr&#259; (&icirc;n format electronic), folosim serverele proprii sau ale altor companii specializate &icirc;n arhivarea electronic&#259;.<br>
 Cu excep&#539;ia datelor pentru care legea impune un anumit termen de stocare (de ex. documentele contabile), datele cu caracter personal vor fi &#537;terse din eviden&#539;ele noastre &icirc;n termende 3 ani de la data &icirc;ncet&#259;rii colabor&#259;rii. <br>
 Datele cu caracter sensibil vor fi &#537;terse sau anonimizate &icirc;n termen de 30 de zile de la data &icirc;ncet&#259;rii colabor&#259;rii, sau de la momentul solicit&#259;rii expres a acestui lucru (&icirc;n cazul &icirc;n care nu sunt prelucrate &icirc;n baza unui temei legal iar7 legea impune un termen specific de p&#259;strare).
 <br><br>
 SECURITATEA DATELOR DUMNEAVOASTR&#258;<br><br>
 &Icirc;n vederea asigur&#259;rii securit&#259;&#539;ii datelor cu caracater personal, &icirc;n special referitoare la prelucrarea, stocarea, accesul neautorizat &#351;i de modi&#64257;carea, divulgarea sau distrugerea neautorizata ale acestora am implementat urm&#259;toarele m&#259;suri tehnice &#537;i organizatorice:<br>
 <strong>Politici dedicate.</strong> Adopt&#259;m &#537;i ne revizuim practicile &#537;i politicile de prelucrare a datelor clien&#539;ilor no&#537;tri &#537;i ale altor persoane, inclusiv m&#259;surile &#64257;zice &#537;i electronice de securitate, pentru a ne proteja sistemele de acces neautorizat &#537;i alte posibile amenin&#539;&#259;ri la securitatea acestora. Veri&#64257;c&#259;m constant modul &icirc;n care aplic&#259;m propriile politici de protec&#355;ie a datelor cu caracter personal &#351;i &icirc;n care respect&#259;m legisla&#355;ia protec&#355;iei datelor.<br>
 <strong>Minimizarea datelor.</strong> Ne-am asigurat c&#259; datele dumneavoastr&#259; cu caracter personal pe care le prelucr&#259;m sunt limitate la cele care sunt necesare, adecvate &#537;i relevante pentru scopurile declarate &icirc;n aceast&#259; not&#259;.<br>
 <strong>Restr&acirc;ngerea accesului la date.</strong> Restr&acirc;ngem cu stricte&#539;e accesul la datele cu caracter personal pe care le prelucr&#259;m la angaja&#539;ii, colaboratorii &#537;i alte persoane strict determinate care au voie s&#259; le acceseze pentru a le putea prelucra pentru noi. Toate aceste companii &#537;i persoane &#64257;zice sunt supuse unor obliga&#539;ii stricte de con&#64257;den&#539;ialitate &#537;i nu vom ezita s&#259; &icirc;i tragem la r&#259;spundere &#537;i s&#259; &icirc;ncet&#259;m colaborarea cu ei &icirc;n cazul &icirc;n care nu trateaz&#259; protec&#539;ia datelor dumneavoastr&#259; &#537;i ale altor persoane cu maxim&#259; seriozitate.<br>
 <strong>Asigurarea exactit&#259;&#539;ii datelor dumneavoastr&#259;.</strong> Este posibil ca din c&acirc;nd &icirc;n c&acirc;nd s&#259; v&#259; rug&#259;m s&#259; con&#64257;rma&#355;i exactitatea &#537;i/sau actualitatea datelor cu caracter personal cu privire la datele dumneavoastr&#259; pe care le prelucr&#259;m.<br>
 <strong>Instruirea personalului.</strong> Ne instruim &#537;i test&#259;&#537;m constant angaja&#539;ii &#537;i colaboratorii cu privire la legisla&#539;ia &#537;i cele mai bune practici &icirc;n domeniul prelucr&#259;rii datelor cu caracter personal.<br>
 <strong>Anonimizarea datelor.</strong> Acolo unde este posibil &#537;i adecvat activit&#259;&#539;ii noastre, anonimiz&#259;m / pseudoanonimizam datele cu caracter personal pe care le prelucr&#259;m, astfel &icirc;nc&acirc;t s&#259; nu mai putem identi&#64257;ca persoanele la care acestea se refer&#259;.<br>
 <strong>Controlul furnizorilor no&#351;tri de servicii.</strong> Introducem &icirc;n contractele cu cei care prelucreaz&#259; pentru noi (persoane &icirc;mputernicite) sau &icirc;mpreun&#259; cu noi (al&#355;i operatori &ndash; operatori asocia&#355;i) clauze pentru asigurarea protec&#355;iei datelor pe care le prelucr&#259;m; aceast&#259; protec&#355;ie merge cel pu&#355;in p&acirc;n&#259; la minimul impus de legisla&#355;ie.<br><br>
 <strong>De&#537;i lu&#259;m toate m&#259;surile rezonabile pentru a asigura securitatea datelor dumneavostr&#259;, nu putem garanta lipsa oric&#259;rei &icirc;nc&#259;lc&#259;ri de securitate sau imposibilitatea de penetrare a sistemelor de securitate. &Icirc;n cazul nefericit &#537;i pu&#539;in probabil &icirc;n care o astfel de &icirc;nc&#259;lcare va surveni, vom urma procedurile legale pentru limitarea efectelor &#537;i informarea persoanelor vizate.</strong>
 <br><br>
 CARE SUNT DREPTURILE DUMNEAVOASTR&#258; &#536;I CUM LE PUTE&#538;I EXERCITA<br><br>
 Trat&#259;m drepturile pe care le ave&#355;i &icirc;n leg&#259;tur&#259; cu prelucrarea pe care o realiz&#259;m asupra datelor referitoare la dumneavoastr&#259; cu maxim&#259; seriozitate. Vom continua s&#259; lu&#259;m toate m&#259;surile rezonabile pentru a ne asigura c&#259; acestea sunt respectate. 
 <hr>
 <br>Ave&#539;i posibilitatea, &icirc;n condi&#539;iile prev&#259;zute de c&#259;tre GDPR, s&#259; exercita&#539;i urm&#259;toarele drepturi:<br>
 <div class="row justify-content-md-center mb-5">
 <div class="col-md-4 col-xs-4"><strong>Dreptul de a fi informat</strong></div>
 <div class="col-md-8 col-xs-8">Prezenta notificare de protec&#539;ie a datelor furnizeaz&#259; informa&#539;iile pe care ave&#539;i dreptul s&#259; le primi&#539;i.</div>
 <div class="col-md-11 col-xs-11 border-top my-3 "></div>
 <div class="col-md-4 col-xs-4"><strong>Dreptul de acces la date</strong></div>
 <div class="col-md-8 col-xs-8">V&#259; rug&#259;m s&#259; ne contacta&#539;i daca dori&#539;i o confirmare c&#259; datele dumneavoastr&#259; sunt prelucrate &#537;i dac&#259; dori&#539;i s&#259; vede&#539;i cum gestionate.<br>
 Ave&#539;i dreptul s&#259; va exercita&#539;i acest drept oric&acirc;nd iar r&#259;spunsul este furnizat &icirc;n termen de o lun&#259; de la data &icirc;nregistr&#259;rii cererii, cu excep&#539;ia cazului &icirc;n care cererea este nefondat&#259;, excesiv&#259; sau exist&#259; indicii conform c&#259;rora va fi necesar&#259; o perioad&#259; mai mare de timp pentru rezolvarea solicit&#259;rii.<br>
 &Icirc;n cazul &icirc;n care solicit&#259;rile dumneavoastr&#259; devin excesive &#537;i au o frecven&#539;&#259; ridicat&#259;, ne rezerv&#259;m dreptul de a putea solicita un tarif pentru emiterea informa&#539;iilor. Ave&#539;i dreptul de a efectua cereri privind modul de prelucrare a datelor dumneavoastr&#259; cu caracter personal, gratuit, cel pu&#539;in o dat&#259; pe an.
 </div>
 <div class="col-md-11 col-xs-11 border-top my-3 "></div>
 <div class="col-md-4 col-xs-4"><strong>Dreptul de rectificare</strong></div>
 <div class="col-md-8 col-xs-8">V&#259; rug&#259;m s&#259; ne informa&#539;i cu privire la orice dat&#259; pe care a&#539;i dori s&#259; o rectific&#259;m &#537;i vom r&#259;spunde &icirc;n termen de cel mult o lun&#259; de la data solicit&#259;rii.<br>
 Vom transmite modific&#259;rile oric&#259;ror ter&#539;e p&#259;r&#539;i care trebuie s&#259; le schimbe &#537;i v&#259; vom informa c&#259; acest lucru a fost f&#259;cut.
 </div>
 <div class="col-md-11 col-xs-11 border-top my-3 "></div>
 <div class="col-md-4 col-xs-4"><strong>Dreptul de &#537;tergere</strong></div>
 <div class="col-md-8 col-xs-8">Pute&#539;i s&#259; v&#259; exercita&#539;i dreptul de a &#537;terge datele dvs. personale &icirc;ntr-un num&#259;r de situa&#539;ii (de exemplu, dac&#259; datele nu mai sunt necesare &icirc;n raport cu scopul pentru care a fost creat sau v&#259; retrage&#539;i consim&#539;&#259;m&acirc;ntul).<br>
 Unde este posibil se vor respecta toate aceste cereri, de&#537;i unele detalii fac parte din dosarele permanente ale cabinetului nostru, care nu pot fi &icirc;n mod rezonabil eliminate, conform legii.
 </div>
 <div class="col-md-11 col-xs-11 border-top my-3 "></div>
 <div class="col-md-4 col-xs-4"><strong>Dreptul la restric&#539;ionarea prelucr&#259;rii</strong></div>
 <div class="col-md-8 col-xs-8">Pute&#539;i s&#259; ne spune&#539;i c&#259; putem p&#259;stra datele dvs., dar trebuie s&#259; oprim prelucrarea. Acest lucru se poate cere atunci c&acirc;nd dori&#539;i s&#259; verifica&#539;i corectitudinea datelor sau scopul proces&#259;rii acestora, &#537;i doar &icirc;n limitele impuse de lege.</div>
 <div class="col-md-11 col-xs-11 border-top my-3 "></div>
 <div class="col-md-4 col-xs-4"><strong>Dreptul la portabilitatea datelor</strong></div>
 <div class="col-md-8 col-xs-8">Datele dvs. se afl&#259; &icirc;nregistrate at&acirc;t &icirc;n format fizic c&acirc;t &#537;i electronic, &icirc;n baze de date prelucrate manual. Noi vom face tot ce se poate pentru a furniza informa&#539;ii &icirc;ntr-un format portabil, &icirc;n func&#539;ie &#537;i de posibilit&#259;&#539;ile societ&#259;&#539;ii.</div>
 <div class="col-md-11 col-xs-11 border-top my-3 "></div>
 <div class="col-md-4 col-xs-4"><strong>Dreptul de opozi&#539;ie</strong></div>
 <div class="col-md-8 col-xs-8">Dac&#259; putem, vom opri procesarea datelor dvs. dac&#259; v&#259; opune&#539;i proces&#259;rii bazate pe un interes legitim sau dac&#259; &icirc;n situa&#539;ia dumneavoastr&#259; personal&#259; apar situa&#539;ii care v&#259; determin&#259; s&#259; v&#259; exercita&#539;i acest drept (inclusiv profilarea).<br>
 Vom opri procesarea datelor dvs. dac&#259; v&#259; opune&#539;i proces&#259;rii &icirc;n scopuri de cercetare &#537;i statistici.
 </div>
 <div class="col-md-11 col-xs-11 border-top my-3 "></div>
 <div class="col-md-4 col-xs-4"><strong>Dreptul de a nu face obiectul unei decizii bazate exclusiv pe prelucrare automat&#259;, inclusiv crearea
 de profiluri.
 </strong>
 </div>
 <div class="col-md-8 col-xs-8">Nu practic&#259;m luarea deciziilor bazate pe prelucrarea automat&#259; a datelor, inclusiv crearea de profiluri.</div>
 <div class="col-md-11 col-xs-11 border-top my-3 "></div>
 </div>
 CE SE POATE &Icirc;NT&Acirc;MPLA DAC&#258; NU NE FURNIZA&#538;I DATELE<br><br>
 &Icirc;n general, nu ave&#539;i o obliga&#539;ie de a ne furniza datele dumneavoastr&#259; cu caracter personal pe care le-am men&#355;ionat &icirc;n acest document. Cu toate acestea, dac&#259; nu ne oferi&#539;i datele men&#539;ionate &icirc;n aceast&#259; not&#259; de informare nu va &#64257; posibil s&#259; deveni&#539;i membrii, simpatizan&#539;i sau participan&#539;i &icirc;n cadrul evenimentelor/proiectelor noastre.<br>
 &Icirc;n cazul &icirc;n care furnizarea datelor este o obliga&#539;ie legal&#259; (de ex. pentru &icirc;ncheierea unui contract de voluntariat, redirec&#539;ionarea cotei de 2% din impozit etc.) nefurnizarea datelor duce la imposibilitatea desf&#259;&#537;ur&#259;rii activit&#259;&#539;ii.
 <br><br>
 INEXISTEN&#538;A UNUI PROCES DECIZIONAL AUTOMATIZAT<br><br>
 Respectul nostru pentru datele dumneavoastr&#259; include faptul c&#259; le acord&#259;m aten&#539;ia uman&#259; necesar&#259;, prin intermediul personalului nostru. &Icirc;n condi&#355;iile actuale, &icirc;n calitate de utilizator al serviiilor noastre, nu ve&#539;i face obiectul unei decizii din partea noastr&#259; bazat&#259; exclusiv pe prelucrarea automat&#259; a datelor dumneavoastr&#259; (inclusiv crearea de pro&#64257;luri) care s&#259; produc&#259; efecte juridice cu privire la dumneavoastr&#259; sau care s&#259; v&#259; afecteze &icirc;ntr-un mod similar &icirc;ntr-o m&#259;sur&#259; semni&#64257;cativ&#259;.<br><br>&amp;gt;
 C&Acirc;ND SE APLIC&#258; ACEAST&#258; NOT&#258; DE INFORMARE<br><br>
 Aceast&#259; not&#259; de informare se aplic&#259; &icirc;n leg&#259;tur&#259; cu serviciile pe care vi le prest&#259;m &#351;i produsele pe care le achizi&#355;iona&#355;i de la noi.<br>
 Aceast&#259; not&#259; nu se aplic&#259; &icirc;n leg&#259;tur&#259; cu servicii sau produse oferite de alte companii sau persoane &#64257;zice, inclusiv cele prestate de partenerii no&#537;trii, postate pe website-urile noastre sau despre care v&#259; inform&#259;m &icirc;n alt mod.
 <br><br>
 MODIFIC&#258;RILE ACESTEI NOTE DE INFORMARE<br><br>
 Este posibil s&#259; modi&#64257;c&#259;m aceast&#259; not&#259; din c&acirc;nd &icirc;n c&acirc;nd. &Icirc;n astfel de cazuri, v&#259; vom informa &icirc;n avans &#351;i nu vom reduce drepturile pe care le ave&#539;i cu privire la datele dumneavoastr&#259; prin modi&#64257;c&#259;rile pe care le-am putea aduce acestei note.<br>
 De asemenea, vom p&#259;stra toate versiunile anterioare ale acestei note &icirc;ntr-o arhiv&#259; ce poate fi pus&#259; la dispozi&#539;ia dumneavoastr&#259;, la cerere, pe care s&#259; o pute&#539;i consulta.<br>
 Pentru exercitarea drepturilor dvs. Referitoare la prelcurarea datelor cu caracter personal, ori dac&#259; dori&#539;i mai multe informa&#539;ii privind modul &icirc;n care prelucr&#259;m aceste date, v&#259; rug&#259;m s&#259; ne contacta&#539;i la adresa <strong>SC Asociatia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; cu sediul in Mun. S&#259;cele, str. Ciuca&#537; nr. 54, jud. Bra&#537;ov, email <a href="mailto:contact@cri.org.ro">contact@cri.org.ro</a></strong> sau pe Responsabilul cu Protectia Datelor, dl. Emil Mailat &ndash; la tel. 0729 22 77 00, mail: <a href="mailto:emil.mailat@golegal.ro">emil.mailat@golegal.ro</a>.<br>
 De asemenea, e bine s&#259; &#537;ti&#539;i c&#259; la nivelul Rom&acirc;niei func&#539;ioneaz&#259; Autoritatea Na&#539;ional&#259; pentru Supravegherea Prelucr&#259;rii Datelor cu Caracter Personal ("ANSPDCP") &#537;i c&#259; ave&#539;i dreptul s&#259; depune&#539;i o pl&acirc;ngere atunci c&acirc;nd considera&#539;i c&#259; v-au fost &icirc;nc&#259;lcate drepturile, acces&acirc;nd site-ul web: <a href="https://www.dataprotection.ro/" target="_blank">www.dataprotection.ro</a>.
 <br><br>
 <em>Asociatia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;</em> 
 </div>
            
            
            
    
          </div>
          
        </div>
      </div>
    </div>
    
    
    
    
    <div class="modal fade modal-common" id="exampleModal_tscp" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="padding: 6%;">
          
            <div class="custom-pop-close text-end">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="5.50098" y="0.00976562" width="28.8302" height="7.77959" rx="2" transform="rotate(45 5.50098 0.00976562)" fill="#F84141"/>
                <rect x="26.0941" y="5.50098" width="28.8302" height="7.77959" rx="2" transform="rotate(135 26.0941 5.50098)" fill="#F84141"/>
                </svg>
                </button>
            </div>
         
          <div class="modal-body">
            <h6 class="section-title" style="padding-top: 5px;">[Termeni_&#537;i_condi&#539;ii_<span>workshop_plantare</span>]</h6>
            <h4 class="section-sub-title">Termeni &#537;i condi&#539;ii workshop plantare</h4>
            
            
            <div class="bank-add" style="margin-bottom: 20px; font-size: 12px; color:gray;">
 <strong>1. PENTRU AC&#538;IUNE</strong><br><br>
 <ul>
 <li>Este important s&#259; fii &icirc;mbr&#259;cat adecvat. Acest lucru &icirc;nseamn&#259; c&#259; e&#537;ti echipat cu pantaloni lungi, bocanci, tricou cu m&acirc;nec&#259; lung&#259; &#537;i hanorac, dac&#259; vremea este r&#259;coroas&#259;. &Icirc;n p&#259;dure temperatura este mai sc&#259;zut&#259;, ia aminte!</li>
 <li>&Icirc;n mod obligatoriu trebuie s&#259; ai &icirc;n dotare un rucsac. &Icirc;n el vei pune cele ce urmeaz&#259; a fi enumerate: hran&#259; pentru o zi, m&#259;nu&#537;i de lucru, lucruri personale de care ai nevoie. (lista se continu&#259; mai jos)</li>
 <li>Este de preferat s&#259; ai un tricou de schimb, poate &#537;i o c&#259;ciul&#259; sau &#537;apc&#259;, &icirc;n func&#539;ie de vremea de afar&#259;</li>
 <li>Ia cu tine &#537;i o pelerin&#259; de ploaie, &icirc;n caz c&#259; se scutur&#259; norii peste noi</li>
 <li>Pune &#537;i un bidon de ap&#259; de minim 1.5 litri &#537;i dou&#259;-trei sandwich-uri, a&#537;a cum spuneam (din p&#259;cate anul acesta nu vom putea furniza ap&#259; &#537;i hran&#259; voluntarilor)</li>
 <li>Un baton de ciocolat&#259; sau glucoz&#259;, fructe uscate sau proaspete, vor face minuni &icirc;n scurta pauz&#259; pe care o vei avea</li>
 <li>Un pachet de &#537;erve&#539;ele este mai mult dec&acirc;t indicat ;)</li>
 <li>M&#259;nu&#537;ile protectoare sunt extrem de binevenite pentru cei care vor folosi fie sapa de munte sau lopata, &#537;i chiar pentru cei ce planteaz&#259; puie&#539;ii efectiv</li>
 <li>Dac&#259; ai o sap&#259;, o lopat&#259; sau un h&acirc;rle&#539;, ia-le cu tine. Nu &#537;tim c&acirc;te vor fi &#537;i este mai bine s&#259; avem &icirc;n plus dec&acirc;t &icirc;n minus</li>
 <li>NU UITA S&#258; IEI CU TINE mult&#259; voie bun&#259; &#537;i dorin&#539;&#259; de a face un lucru bun al&#259;turi de prieteni. &Icirc;mpreun&#259; &icirc;nverzim Rom&acirc;nia!</li>
 </ul>
 <strong>2. S&#258;N&#258;TATE</strong><br><br>
 <ul>
 <li>Dac&#259; ai probleme de s&#259;n&#259;tate (probleme cardiace sau altele care pot afecta capacitatea ta de munc&#259; &#537;i rezisten&#539;a la efort) este bine s&#259; te menajezi. Cel mai important este faptul c&#259; &#539;i-ai dorit s&#259; fii al&#259;turi de noi.</li>
 <li>Dac&#259; &icirc;n timpul ac&#539;iunii identifici o problem&#259; de s&#259;n&#259;tate (sau de oboseal&#259;) la tine sau la colegul t&#259;u, opre&#537;te-te din munc&#259; &#537;i adreseaz&#259;-te imediat &#537;efului de pluton</li>
 </ul>
 <strong>3. COPII</strong><br><br>
 <ul>
 <li>Data fiind situatia actuala, nu putem accepta copii la workshop-urile din aceasta editie</li>
 <li>Exceptie face situatia in care, familia este in imposibilitate de a lasa copiii pe durata desfasurarii workshop-ului</li>
 <li>In aceste conditii, nu ne putem asuma nici o responsabilitate fa&#539;&#259; de copiii ce vor participa la aceast&#259; ac&#539;iune. &Icirc;ntreaga responsabilitate apar&#539;ine exclusiv p&#259;rin&#539;ilor sau &icirc;nso&#539;itorilor acestora.</li>
 <li>Este important ca pe toat&#259; durata ac&#539;iunii copiii s&#259; stea &icirc;n imediata vecin&#259;tate a p&#259;rin&#539;ilor, apar&#539;in&#259;torilor sau &icirc;nso&#539;itorilor</li>
 <li>P&#259;rin&#539;ii vor prezenta &#537;i explica pe toat&#259; perioada ac&#539;iunii copiilor fiecare etap&#259; a procesului de plantare, respectiv se vor implica activ &icirc;n a identifica elemente din cadrul naturii ce vor fi prezentate copiilor. &Icirc;n fond &#537;i la urma urmei acesta este motivul pentru care a&#539;i venit cu cei mici, a&#537;a-i? </li>
 </ul>
 <strong>4. IMPORTANT!</strong><br>
 Odat&#259; &icirc;nscris pe platforma online, vei primi un QR code unic. Cu el te vei prezenta la ac&#539;iune la coordonatorul de ac&#539;iune. Acesta &icirc;&#539;i va scana QR code-ul, iar platforma &icirc;&#539;i va genera automat un num&#259;r de puncte de implicare social&#259;, respectiv diploma de participare.<br><br>
 <strong>5. PUBLICITATE SI UTILIZARE MARC&#258; PLANTEAZ&#258; &Icirc;N ROM&Acirc;NIA</strong><br>
 Voluntarii vor veni imbracati nepurtand marca angajatorului. Orice prezenta a vreunui insemn al angajatorului va fi considerat incalcare a drepturilor de autor ale organizatorului / asocia&#539;iei si va permite chemarea in judecata a angajatorului, pentru solicitarea de daune interes. Se vor lua in considerare orice material prezent pe site-ul organiza&#539;iei sau pe paginile de social media ale acestuia sau orice alt material public, precum si identificarea la fata locului a unui astfel de insemn.
<br> Exceptie fac voluntarii ce sunt membrii ai organizatiilor cu care Organizatorul are parteneriat. 
<br><br><br>

<strong>5. Condi&#539;ii de participare COVID - 19!</strong><br><br><br>
 <ol style="list-style-type: lower-alpha;">
 <li>Accesul la ac&#539;iune se va face exclusiv &icirc;n baza &icirc;nregistr&#259;rii &icirc;n prealabil pe site-ul planteazainromania.ro</li>
 <li>nu vom restrictiona accesul la acest eveniment niciunei persoane, intelegand prin acest lucru, faptul ca daca aveti simptome de orice tip, va vom ruga insistent sa stati acasa</li>
 <li>Pornim de la premisa ca fiecare este responsabil pentru propria sanatate si pentru propriile alegeri, cat si ca va face tot ce crede ca este necesar pentru a-si proteja colegii.</li>
 <li>Daca consideri ca ai nevoie, poti sa iti aduci <strong>orice produs de dezinfectie doresti </strong>pentru a te dezinfecta pe <strong>maini </strong>sau pentru a dezinfecta <strong>echipamentele </strong>folosite</li>
 </ol>
 </div>
            
            
            
    
          </div>
          
        </div>
      </div>
    </div>
    
    
    
    
    <div class="modal fade modal-common" id="exampleModal_cdv" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="padding: 6%;">
          
            <div class="custom-pop-close text-end">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <svg width="27" height="26" viewBox="0 0 27 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="5.50098" y="0.00976562" width="28.8302" height="7.77959" rx="2" transform="rotate(45 5.50098 0.00976562)" fill="#F84141"/>
                <rect x="26.0941" y="5.50098" width="28.8302" height="7.77959" rx="2" transform="rotate(135 26.0941 5.50098)" fill="#F84141"/>
                </svg>
                </button>
            </div>
         
          <div class="modal-body">
            <h6 class="section-title" style="padding-top: 5px;">[contractul_<span>de_voluntariat</span>]</h6>
            <h4 class="section-sub-title">Contract</h4>
            
            
            <div class="bank-add" style="margin-bottom: 20px;">
 <div style="font-size: 12px; color:#B9B9B9;">
 <strong>Contract de VOLUNTARIAT conform legii 78/2014 privind reglementarea activit&#259;&#355;ii de voluntariat din Rom&acirc;nia, &icirc;ncheiat valabil</strong><br><br>
 <strong>A. PARTILE CONTRACTANTE:</strong><br><br>
 Asociatia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;, cu sediul &icirc;n S&#259;cele, str. Ciuca&#537; nr. 54, jud. Bra&#537;ov, CIF 34521305, si cont bancar deschis la Credit Europe Bank, reprezentata de Mihai Mihu, &icirc;n calitate de pre&#537;edinte, numit&#259; &icirc;n continuare Organiza&#539;ie gazd&#259; sau ASOCIA&#538;IA, si VOLUNTARUL.<br><br>
 <strong>B. OBIECTUL CONTRACTULUI:</strong><br><br>
 Obiectul prezentului contract il constituie desfasurarea de catre voluntar a activitatilor prevazute in fisa postului, anexata, fara a obtine o contraprestatie materiala.<br>
 <strong><br>
 C. DREPTURILE SI OBLIGATIILE VOLUNTARULUI:</strong><br><br>
 <strong>Drepturi:</strong><br>
 <ul>
 <li>de a fi tratat ca si coleg cu drepturi egale de catre intreg staful beneficiarului voluntariatului;</li>
 <li>de a participa activ la elaboarea si derularea programelor in considerarea carora se incheie prezentul contract;</li>
 <li>de a i se asigura un loc unde sa-si desfasoare activitatea si accesul la echipamentul si consumabilele necesare derularii activitatii;</li>
 <li>de a i se asigura de catre beneficiarul voluntariatului, protectia muncii, in functie de natura si de caracteristicile activitatii pe care o desfasoara;</li>
 <li>de a i se elibera de catre beneficiarul voluntariatului, certificatul nominal care atesta calitatea de voluntar;</li>
 <li>de a i se rambursa cheltuielile efectuate in timpul si in legatura cu activitatile desfasurate de voluntar si care fac obiectul prezentului contract, prestabilite de catre beneficiarul voluntariatului, conform procedurii interne a Asocia&#539;iei;</li>
 <li>de a beneficia de titluri onorifice, decoratii, premii, in conditiile legii;</li>
 <li>de a beneficia de dreptul la confiden&#355;ialitate &#351;i protec&#355;ia datelor personale;</li>
 </ul>
 <strong>Obligatii:</strong><br>
 <ul>
 <li>sa indeplineasca la timp sarcinile primite din partea beneficiarului voluntariatului;</li>
 <li>sa anunte din timp orice schimbare survenita in derularea programului (inclusiv int&acirc;rzieri, absente, etc.);</li>
 <li>sa prezinte supervizorului rapoartele de activitate;</li>
 <li>sa pastreze confidentialitatea informatiilor la care are acces in cadrul activitatilor de voluntariat, inclusiv dupa incetarea activitatii;</li>
 <li>sa cunoasca misiunea si activitatile beneficiarului voluntariatului;</li>
 <li>sa ocroteasca bunurile pe care le foloseste in cadrul activitatii de voluntariat;</li>
 <li>sa aiba un comportament adecvat;</li>
 <li>sa cunoasca si sa respecte procedurile, politicile si regulamentele interne ale beneficiarului voluntariatului.</li>
 </ul>
 <br>
 <strong>D. DREPTURILE SI OBLIGATIILE BENEFICIARULUI VOLUNTARIATULUI SI/SAU ALE ASOCIATIEI:</strong><br><br>
 <strong>Drepturi:</strong><br>
 <ul>
 <li>de a exclude voluntarul din programele si proiectele in care desfasoara activitati de voluntariat, daca acesta nu respecta prevederile prezentului contract;</li>
 <li>de a detine toate drepturile asupra materialelor, rapoartelor, informatiilor, documentatiei si a altor materiale scrise, create, colectate sau/si produse de voluntar in perioada desfasurarii activitatilor care fac obiectul prezentului contract de voluntariat;</li>
 <li>de a verifica si a superviza activitatea voluntarului;</li>
 <li>de a cere voluntarului rapoarte de activitate;</li>
 <li>de a cere informatii si recomandari despre voluntar, altor persoane.</li>
 </ul>
 <strong>Obligatii:</strong><br>
 <ul>
 <li>sa-l trateze pe voluntar ca si coleg cu drepturi egale;</li>
 <li>sa asigure voluntarului un loc unde sa-si desfasoare activitatea si accesul la echipamentul si consumabilele necesare derularii activitatii;</li>
 <li>sa asigure conditii legale de protectie a muncii in functie de natura si caracteristicile activitatilor desfasurate de voluntar;</li>
 <li>sa asigure voluntarul, in conditiile prevazute de lege, impotriva riscurilor de accident si de boala ce decurg din natura activitatilor desfasurate; in lipsa asigurarii, costul prestatiilor medicale se suporta integral de catre beneficiarul voluntariatului;</li>
 <li>sa ramburseze voluntarului cheltuielile efectuate de acesta in timpul si in legatura cu activitatile ce fac obiectul prezentului contract de voluntariat, prestabilite;</li>
 <li>sa elibereze voluntarului certificatul nominal care atesta calitatea de voluntar.</li>
 </ul>
 <br>
 <strong>E. DURATA CONTRACTULUI:</strong><br><br>
 Prezentul contract se incheie pentru o perioada de o zi, perioada de desfasurare a evenimentului la care voluntarul a ales sa se inregistreze.<br>
 Programul si durata timpului de lucru sunt stabilite prin fisa postului, anexata.<br><br>
 <strong>F. RASPUNDEREA CONTRACTUALA:</strong><br><br>
 Neexecutarea sau executarea necorespunzatoare a obligatiilor asumate prin prezentul contract atrage raspunderea partii in culpa, fiind supusa regulilor prevazute de Codul Civil.<br><br>
 <strong>G. MODIFICAREA, COMPLETAREA, RENEGOCIEREA CONTRACTULUI:</strong><br><br>
 Modificarea sau completarea prezentului contract poate fi facuta prin acordul partilor, prin act aditional.<br>
 Daca pe parcursul executarii prezentului contract intervine, independent de vointa partilor, o situatie de natura sa ingreuneze executarea obligatiilor ce revin voluntarului, contractul va fi renegociat.<br>
 Renegocierea contractului de voluntariat se va face la cererea scrisa a uneia dintre parti, formulata in termen de 15 zile de la data la care a intervenit respectiva situatie.<br><br>
 <strong>H. INCETAREA CONTRACTULUI:</strong><br><br>
 Prezentului contract inceteaza in urmatoarele situatii:<br>
 <ul>
 <li>la expirarea termenului pentru care este incheiat;</li>
 <li>prin acordul partilor;</li>
 <li>denuntarea unilaterala din initiativa uneia dintre parti, cu un preaviz de 15 zile, fara obligatia prezentarii motivelor;</li>
 <li>daca situatia descrisa in art.7 alin. (2) face imposibila executarea in continuare a contractului, acesta este reziliat de plin drept.</li>
 </ul>
 <br>
 <strong>J. LITIGII:</strong><br><br>
 Litigiile izvor&acirc;te din incheierea, modificarea, executarea sau incetarea prezentului contract sunt de competenta instantelor judecatoresti, daca partile contractante nu le rezolva pe cale amiabila.<br>
 Prezentul contract s-a incheiat in doua exemplare, fiecare av&acirc;nd aceeasi valoare juridica.<br><br>
 BENEFICIAR AL VOLUNTARIATULUI, VOLUNTAR,
 FI&#350;A VOLUNTARULUI<br><br>
 Denumirea postului: VOLUNTAR PLANTEAZ&#258; &Icirc;N ROM&Acirc;NIA / ASOCIA&#538;IA CRE&#536;TEM ROM&Acirc;NIA &Icirc;MPREUN&#258;<br><br>
 Programul de voluntariat: participare la workshop-urile de plantare &#537;i/sau ecologizare Planteaz&#259; &icirc;n Rom&acirc;nia<br><br>
 <strong> DESCRIEREA POSTULUI:</strong><br>
 <strong>Scopul:</strong><br>
 Participarea la workshop-urile de plantare si/sau ecologizare<br>
 Responsabilit&#259;&#539;i (se vor enumera &icirc;n func&#539;ie de num&#259;rul total de sarcini presupus de post) plantarea unui numar de minim 5 puieti in ziua actiunii, fara limitare la numar maxim.<br><br>
 <strong>RELA&#354;II DE SUBORDONARE &Icirc;N CADRUL ACTIVIT&#258;&#538;II DE VOLUNTARIAT</strong><br>
 Se subordoneaz&#259; direct: coordonatorului de actiune sau judetean/al municipiului <br><br>
 <strong>CONDI&#354;II DE DESF&#258;&#536;URARE A ACTIVIT&#258;&#538;II DE VOLUNTARIAT</strong><br>
 <strong>Programul/orarul:</strong> 08:00 - 16:00<br>
 <strong>Locul de desf&#259;&#351;urare:</strong> pe teren, in zonele alocate edi&#539;iei<br><br>
 <strong>SPECIFICAREA POSTULUI</strong><br>
 <strong>Cuno&#351;tin&#355;e &#351;i abilit&#259;&#355;i necesare:</strong><br>
 <ul>
 <li>proactivitate</li>
 <li>dinamism</li>
 <li>spirit de echipa</li>
 </ul>
 <strong>CONDI&#538;II DE PARTICIPARE</strong><br>
 descrise pe pagina proiectului Planteaz&#259; &icirc;n Rom&acirc;nia
 <strong><br>
 <br>
 DECLARA&#538;IE DE RENUN&#538;ARE</strong><br>
 Eu, Voluntarul declar c&#259; doresc s&#259; lucrez ca voluntar pentru Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; &#351;i s&#259; m&#259; angajez &icirc;n activit&#259;&#355;ile ce &#355;in de natura activit&#259;&#355;ii de voluntariat. &Icirc;n&#355;eleg c&#259; activit&#259;&#355;ile s-ar putea s&#259; includ&#259;, f&#259;r&#259; a se limita la activit&#259;&#539;i de plantare sau ecologizare, construc&#355;ia &#351;i reabilitarea spa&#539;iilor care deservesc diverse comunit&#259;&#539;i, sesiuni de training, organizarea de evenimente (tabere, conferinte, teambuilding), evenimente ce &icirc;nsumeaz&#259; toate proiectele asocia&#539;iei.<br>
 Consimt &icirc;n mod liber, voluntar &#351;i f&#259;r&#259; a fi constr&acirc;ns, s&#259; semnez aceast&#259; Declara&#355;ie &icirc;n urm&#259;toarele condi&#355;ii:
 <ul>
 <li>
 <strong>Renun&#355;are.</strong> Voluntarul declar&#259; c&#259; renun&#355;&#259; la orice preten&#355;ie &icirc;mpotriva Asocia&#539;iei &#351;i succesorilor acestuia &icirc;n leg&#259;tur&#259; cu orice disput&#259;, controvers&#259; sau preten&#355;ie, material&#259; sau nu, care ar putea rezulta din sau &icirc;n leg&#259;tur&#259; cu Activit&#259;&#355;ile efectuate.<br>
 Voluntarul &icirc;n&#355;elege &#351;i recunoa&#351;te c&#259; aceast&#259; Declara&#355;ie elibereaz&#259; Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; de orice preten&#355;ie pe care o poate avea fa&#355;&#259; de Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; cu privire la orice v&#259;t&#259;m&#259;ri corporale, personale, boal&#259;, moarte sau daune aduse propriet&#259;&#355;ii care pot sa apar&#259; &icirc;n urma Activit&#259;&#355;ilor efectuate. Voluntarul &icirc;n&#355;elege &#351;i este de acord c&#259; Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; nu &icirc;&#351;i asum&#259; nici o responsabilitate sau obliga&#355;ie de a asigura asisten&#355;a financiar&#259; sau alt tip de asisten&#355;&#259; Voluntarului, incluz&acirc;nd, dar f&#259;r&#259; a se limita la, asigurare medical&#259;, de s&#259;n&#259;tate sau invaliditate, suportarea cheltuielilor de spitalizare sau recuperare, &icirc;n caz de r&#259;nire sau boal&#259;.
 </li>
 <li><strong>Tratamentul medical.</strong> Voluntarul, prin prezenta, elibereaz&#259; Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; de la orice revendicare de orice fel care apare sau ar putea s&#259; apar&#259; &icirc;n viitor din cauza acord&#259;rii primului ajutor, tratament sau serviciu medical &icirc;n leg&#259;tur&#259; cu activit&#259;&#355;ile efectuate de Voluntar cu Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; sau &icirc;n leg&#259;tur&#259; cu decizia oric&#259;rui reprezentant sau agent al Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; de exercitare a puterii de a consimte cu privire la tratamentul medical sau dentar &icirc;n m&#259;sura &icirc;n care aceast&#259; putere poate fi acordat&#259; &#351;i autorizat&#259;.</li>
 <li><strong>Asumarea riscului.</strong> Voluntarul &icirc;n&#355;elege c&#259; Activit&#259;&#355;ile pot s&#259; includ&#259; sarcini ce pot fi periculoase, lu&acirc;nd &icirc;n calcul v&acirc;rsta, experien&#355;a &#351;i cuno&#351;tin&#355;ele &icirc;n domeniu.<br>
 Voluntarul, prin aceasta, &icirc;&#351;i asum&#259; &icirc;n mod expres &#351;i irevocabil riscul de r&#259;nire sau v&#259;t&#259;mare &icirc;n cadrul activit&#259;&#355;ilor efectuate &#351;i elibereaz&#259; Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; de orice r&#259;spundere &icirc;n caz de v&#259;t&#259;mare corporal&#259;, boal&#259;, deces sau distrugere a propriet&#259;&#355;ii cauzate de efectuarea activit&#259;&#355;ilor.
 </li>
 <li><strong>Asigurare.</strong> Voluntarul &icirc;n&#355;elege, cu excep&#355;ia cazului &icirc;n care s-a convenit altfel &icirc;n scris de c&#259;tre Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259;, c&#259; Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; nu suport&#259; asigurarea de s&#259;n&#259;tate, medical&#259; sau de invaliditate pentru nici un Voluntar.<br>
 Este recomandabil ca fiecare Voluntar s&#259; aib&#259; propria asigurare medical&#259; sau de s&#259;n&#259;tate.
 </li>
 <li><strong>Acord cu privire la folosirea imaginii.</strong> Prin aceasta, Voluntarul este de acord ca Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; s&#259; foloseasc&#259; materiale foto, video &#351;i/sau audio realizate de c&#259;tre Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; sau de partenerii s&#259;i pe parcursul activit&#259;&#355;ilor efectuate de Voluntar &icirc;n cadrul proiectelor. Prin prezenta, Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; declar&#259; &#351;i garanteaz&#259; c&#259; aceste materiale foto, video &#351;i/sau audio vor fi folosite doar &icirc;n scopul realiz&#259;rii activit&#259;&#355;ii Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; &#351;i nu vor fi comercializate sau transferate unor ter&#355;e p&#259;r&#355;i f&#259;r&#259; acordul expres, exprimat &icirc;n scris al Voluntarului.<br>
 De asemenea, Asocia&#539;ia Cre&#537;tem Rom&acirc;nia &Icirc;mpreun&#259; declar&#259; &#351;i garanteaz&#259; c&#259; va utiliza materiale foto, video sau audio cu respectarea legisla&#355;iei &icirc;n vigoare.
 </li>
 </ul>
 <br>
 Voluntarul este de acord, &icirc;n mod expres, c&#259; aceast&#259; Declara&#355;ie va fi guvernat&#259; de &#351;i va fi interpretat&#259; &icirc;n conformitate cu legisla&#355;ia rom&acirc;neasca. Voluntarul este de acord ca &icirc;n cazul &icirc;n care una din clauzele sau prevederile acestei Declara&#355;ii va fi considerat&#259; invalid&#259; de instan&#355;a competent&#259;, nevalabilitatea clauzei sau prevederii respective nu va afecta celelalte prevederi ale Declara&#355;ii, acestea continu&acirc;nd a fi aplicabile.<br><br>
 <strong><em>*Dac&#259; ai orice fel de neclarit&#259;&#539;i &icirc;n leg&#259;tur&#259; cu prevederile contractului de voluntariat &#537;i/sau a condi&#539;iilor de participare, te rug&#259;m sa transmi&#539;i un e-mail cu solicitarea ta c&#259;tre departamentul nostru juridic: <a href="mailto:contact@cri.org.ro">contact@cri.org.ro</a></em></strong>
 </div>
 </div>
            
            
            
    
          </div>
          
        </div>
      </div>
    </div>
    
    
    
    <div class="progress-wrap">
        <span class="pro-arr">
            <svg fill="#4DB8A2" height="20px" width="20px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
            	 viewBox="0 0 512 512" enable-background="new 0 0 512 512" xml:space="preserve">
            <polygon points="247.5,0 34.2,213.3 34.2,341.3 204.8,170.7 204.8,512 290.2,512 290.2,170.7 460.8,341.3 460.8,213.3 "/>
            </svg>
        </span>
		<svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
			<path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
		</svg>
	</div>   
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/flexslider@2.7.2/jquery.flexslider.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bxslider/4.2.15/jquery.bxslider.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="js/script.js"></script>
     <script src="scripts.js"></script>
        <script>
      jQuery(document).ready(function($) {
    startFunc();
});
</script>
    <script>
    (function($) { 
    "use strict";
	$(document).ready(function(){"use strict";
    		
    		var progressPath = document.querySelector('.progress-wrap path');
    		var pathLength = progressPath.getTotalLength();
    		progressPath.style.transition = progressPath.style.WebkitTransition = 'none';
    		progressPath.style.strokeDasharray = pathLength + ' ' + pathLength;
    		progressPath.style.strokeDashoffset = pathLength;
    		progressPath.getBoundingClientRect();
    		progressPath.style.transition = progressPath.style.WebkitTransition = 'stroke-dashoffset 10ms linear';		
    		var updateProgress = function () {
    			var scroll = $(window).scrollTop();
    			var height = $(document).height() - $(window).height();
    			var progress = pathLength - (scroll * pathLength / height);
    			progressPath.style.strokeDashoffset = progress;
    		}
    		updateProgress();
    		$(window).scroll(updateProgress);	
    		var offset = 50;
    		var duration = 550;
    		jQuery(window).on('scroll', function() {
    			if (jQuery(this).scrollTop() > offset) {
    				jQuery('.progress-wrap').addClass('active-progress');
    			} else {
    				jQuery('.progress-wrap').removeClass('active-progress');
    			}
    		});				
    		jQuery('.progress-wrap').on('click', function(event) {
    			event.preventDefault();
    			jQuery('html, body').animate({scrollTop: 0}, duration);
    			return false;
    		})
    		
    		
    	});
    	
    })(jQuery); 

      var map_data;
  var map;
  var infoWindow;

  function fetch_data(){
    var response = '';
    $.ajax({
      type: "GET",
      url: "map-data.php",
      async: false,
      success : function(text){
        response = text;
      }
    });
    
    return response;

  }
  function startFunc(){
    initMap2();
    initMap();
    initMap3();
  }

   function initMap2(){
    map2 = new google.maps.Map(document.getElementById("map-din"), {
      center: new google.maps.LatLng(45.784611, 24.377160),
      zoom: 7,
      mapTypeId: google.maps.MapTypeId.ROADMAP
    });
      map_function();
  }

     function initMap3(){
    map3 = new google.maps.Map(document.getElementById("map-din2"), {
      center: new google.maps.LatLng(45.784611, 24.377160),
      zoom: 7,
      mapTypeId: google.maps.MapTypeId.ROADMAP
    });
      map_function2();
  }


  map_data = jQuery.parseJSON(fetch_data());

   function map_function(){
      var markersList = [];
    infoWindow = new google.maps.InfoWindow();
    //Adding Markers
    for(var i=0;  i<map_data.length; i++){
      var data = map_data[i];
      latLng = new google.maps.LatLng(data.lat, data.lon);

      var marker = new google.maps.Marker({
        position: latLng,
        map: map2,
        title: data.name,
        icon: data.icon
      });
       markersList.push(marker);
      (function (marker, data) {
        google.maps.event.addListener(marker, "click", function (e) {
          //Wrap the content inside an HTML DIV in order to set height and width of InfoWindow.
          infoWindow.setContent("<div class = ''>" + data.text + "</div>");
          infoWindow.open(map2, marker);

        });
      })(marker, data);

    }
     // Add a marker clusterer to manage the markers.
    var markerCluster = new MarkerClusterer(map2, markersList);

  }

  function map_function2(){
      var markersList = [];
    infoWindow = new google.maps.InfoWindow();
    //Adding Markers
    for(var i=0;  i<map_data.length; i++){
      var data = map_data[i];
      latLng = new google.maps.LatLng(data.lat, data.lon);

      var marker = new google.maps.Marker({
        position: latLng,
        map: map3,
        title: data.name,
        icon: data.icon
      });
       markersList.push(marker);
      (function (marker, data) {
        google.maps.event.addListener(marker, "click", function (e) {
          //Wrap the content inside an HTML DIV in order to set height and width of InfoWindow.
          infoWindow.setContent("<div class = ''>" + data.text + "</div>");
          infoWindow.open(map3, marker);

        });
      })(marker, data);

    }
     // Add a marker clusterer to manage the markers.
    var markerCluster = new MarkerClusterer(map3, markersList);

  }

  </script>
    </script>
  </body>
</html>