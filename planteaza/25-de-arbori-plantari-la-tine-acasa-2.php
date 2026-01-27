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
    $suma = 1;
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
    <title>Planteaza</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script>
    <script src="scripts.js?v=<?= rand(0,100) ?>"></script>
     <script async="false" defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAB059L2JL8m64eojal0swpV4bXJpH_bJU&libraries=places&callback=startFunc&v=weekly"></script>
        <script src="mapcontroller.js"></script>
      <script src="markerclusterer.js"></script> 
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body>
    <header style="margin-bottom: 50px; margin-top: 50px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="logo">
                        <a href="#">
                            <svg width="242" height="53" viewBox="0 0 242 53" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M94.3511 24.5182V5.26172H102.636C107.338 5.26172 109.689 7.16498 109.689 10.9491C109.689 14.7556 107.069 16.6589 101.83 16.6589H99.9041V24.5182H94.3511ZM99.9041 14.89H101.158C103.196 14.89 104.203 13.5241 104.203 10.8371C104.203 8.32932 103.196 7.05302 101.158 7.05302H99.9041V14.89ZM117.145 5.26172V22.5926H125.05V24.5182H111.57V5.26172H117.145ZM134.969 5.26172L140.32 24.5182H134.7L133.558 20.331H127.781L126.55 24.5182H124.378L130.065 5.26172H134.969ZM128.319 18.4054H133.043L130.782 9.89671L128.319 18.4054ZM155.882 5.26172V24.5182H151.606L143.589 12.3597V24.5182H141.709V5.26172H145.246L154.001 18.4278V5.26172H155.882ZM172.586 5.26172V7.20976H167.884V24.5182H161.973V7.20976H157.203V5.26172H172.586ZM186.491 5.26172V7.20976H179.595V13.0315H185.394V14.9571H179.595V22.5926H187.678V24.5182H174.019V5.26172H186.491ZM198.157 5.26172L203.508 24.5182H197.888L196.746 20.331H190.969L189.738 24.5182H187.544L193.253 5.26172H198.157ZM191.507 18.4054H196.231L193.97 9.89671L191.507 18.4054ZM218.891 5.26172V7.03063L209.644 22.5926H218.197V24.5182H203.486V22.5926L212.622 7.20976H204.785V5.26172H218.891ZM229.505 5.26172L234.856 24.5182H229.258L228.116 20.331H222.317L221.086 24.5182H218.914L224.601 5.26172H229.505ZM222.877 18.4054H227.601L225.318 9.89671L222.877 18.4054ZM99.6818 33.3424V52.5989H94.1064V33.3424H99.6818ZM92.4495 31.7974L96.144 28.0804H98.6295L102.212 31.7974H98.3832L96.5918 29.6926L94.3975 31.7974H92.4495ZM117.505 33.3424V52.5989H113.251L105.212 40.4404V52.5989H103.354V33.3424H106.892L115.647 46.5084V33.3424H117.505ZM127.274 52.6864V33.4299H135.536C137.686 33.4299 139.41 33.8777 140.686 34.7958C141.985 35.6914 142.612 36.923 142.612 38.4456C142.612 40.7743 141.246 42.2969 138.469 43.0134C139.902 43.5284 140.82 44.1105 141.223 44.7375C141.649 45.3645 141.94 46.596 142.074 48.3873C142.253 50.5592 142.612 51.9923 143.171 52.6864H137.103C136.723 51.7908 136.544 50.6712 136.544 49.3277L136.499 48.2082L136.476 46.7751C136.476 44.5584 135.581 43.4388 133.789 43.4388H132.849V52.6864H127.274ZM132.849 41.849H133.969C136.073 41.849 137.148 40.7519 137.148 38.5351C137.148 36.3184 136.073 35.2212 133.969 35.2212H132.849V41.849ZM153.337 33.1164C158.957 33.1164 161.756 36.4303 161.756 43.0582C161.756 49.686 158.89 52.9999 153.203 52.9999C147.493 52.9999 144.627 49.5964 144.627 42.8343C144.627 36.3408 147.538 33.1164 153.337 33.1164ZM153.203 34.6391C152.128 34.6391 151.434 35.2212 151.053 36.3856C150.672 37.5499 150.493 39.7666 150.493 43.0582C150.493 46.3497 150.672 48.5664 151.053 49.7308C151.434 50.8727 152.128 51.4549 153.203 51.4549C154.255 51.4549 154.972 50.8727 155.33 49.7308C155.71 48.5664 155.89 46.3497 155.89 43.0582C155.89 39.7666 155.71 37.5499 155.33 36.3856C154.972 35.2212 154.255 34.6391 153.203 34.6391ZM182.087 33.4299V52.6864H176.691V39.2964L172.952 52.6864H169.839L165.988 39.5203V52.6864H164.107V33.4299H169.772L173.064 45.051L176.355 33.4299H182.087ZM194.134 33.4299L199.485 52.6864H193.888L192.746 48.4992H186.946L185.737 52.6864H183.543L189.23 33.4299H194.134ZM187.506 46.5512H192.231L189.947 38.0649L187.506 46.5512ZM187.058 31.8625L190.383 28.1456H192.891L196.821 31.8625H192.992L191.223 29.7801L189.006 31.8625H187.058ZM215.07 33.4299V52.6864H210.793L202.777 40.5056V52.6864H200.896V33.4299H204.434L213.189 46.596V33.4299H215.07ZM223.847 33.4299V52.6864H218.294V33.4299H223.847ZM235.938 33.4299L241.29 52.6864H235.692L234.55 48.4992H228.751L227.519 52.6864H225.347L231.035 33.4299H235.938ZM229.311 46.5512H234.035L231.751 38.0649L229.311 46.5512Z" fill="#1D1D19"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M222.136 0L225.83 3.71695H228.338L231.898 0H228.069L226.301 2.08239L224.084 0H222.136Z" fill="#1D1D19"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M73.0906 40.7095C72.7218 37.64 69.0142 24.5412 67.5196 22.6252L61.9097 40.729L73.0906 40.7095ZM79.7487 45.7535L69.9266 45.8122L69.8683 52.7722L64.9379 52.7917L64.8602 45.7926H55.0381C55.0187 45.4798 66.4325 7.61037 68.2184 5.61621C69.7907 10.9144 79.8263 42.8405 79.7487 45.7535Z" fill="#E31E24"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.5288 22.2988L6.74926 40.4765L18.1338 40.5749L13.1688 23.2628C12.4318 21.8463 13.1106 22.9874 12.5288 22.2988ZM24.7085 45.6702L15.0113 45.6898L14.9531 52.7131L10.1627 52.7917L9.87176 45.7095L0 45.6702C0.678805 41.8733 7.42806 21.5709 9.44508 15.6887L12.8003 5.97032C12.8585 5.89163 12.9555 5.73425 13.0524 5.61621C14.1773 7.30808 15.5155 13.0722 16.2525 15.5707C17.7653 20.6856 24.8636 43.5258 24.7085 45.6702Z" fill="#2B4176"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M39.564 22.778C38.1934 24.6892 34.2358 37.4826 33.6373 40.7005L45.0081 40.681L39.564 22.778ZM51.6685 45.615L41.7841 45.7905L41.7069 52.6357L36.8034 52.7917L36.6875 45.849L26.9577 45.7515C26.8998 45.1469 38.0389 7.80044 40.066 5.61621L51.6685 45.615Z" fill="#FECC00"/>
                            </svg>
                        </a>&nbsp; si <a href="https://leroymerlin.ro" target="_blank"><img src="img/leroy.png"/></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="logo-right">
                        <a href="#">
                            <svg width="102" height="25" viewBox="0 0 102 25" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <rect width="102" height="25" fill="url(#pattern0)"/>
                            <defs>
                            <pattern id="pattern0" patternContentUnits="objectBoundingBox" width="1" height="1">
                            <use xlink:href="#image0_7_343" transform="scale(0.00980392 0.04)"/>
                            </pattern>
                            <image id="image0_7_343" width="102" height="25" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGYAAAAZCAYAAADDq1t2AAAESUlEQVRoge2aT0gjVxzHPzNjojFJg9ht1wW36CK0SE9Ki27Yy3qL9LKmgudN8SjMQnML3tLSwB7D6jmwdXspm1u9SBS2uKciCKJLK6zbtUtIjUajmelhMskk5s+YPzbgfCAkefPmvV9+3/n93vtlRlBVVf3nKMfyepb4lkJOweJ/QBLBNyry+L6dj90SwuG/F+o30VPefLAU6QSG+kV+ne9BXF7PWqJ0EG8+KCyvZxHjW5YonUZ8S0Fs5Zoy2Ce2brAbTE6Blnlyclji9++dPJnqbtWQN5qWCaNHy7djXa0a8kbTMmEmhiWgwXTm7WU77OYg1Mt8lS4R2c1B2M3aDEAPa2E3B2EnkUYNrsB8wMVBWJvnsi12VkLu4nG5p3hoxlnRdn287YD9yra0RJjJYYnZMVsrhqqKHDliIHjEgxftGX8+4CJ0TyUW1OaJpSVCBudH5G686XMGgkcMBM9IuGw1Ha6NB4mXR3y+lL2yPU0LM9gn8st3vYXvCyunzQ5ZkdKIKUOPuLCLFa/WVHL1G9orY+fhHYHU7jlyvkX+U4FbkhaR3l58t1QSr/TflsW/peC501UxwjVRBHY20/gTjf3epheEp/6eku/7SYXJfFrT2djLNTtNDXpYm5bwQMERumOKCHinnUQSxwXHl5LFv1h6VUc+E+EwL9RtAQ8qfxmd/E4lNS7y0AtR44kzzrwozUX3lYQxOnxjL8fsmO2SCMbo0dlPKnz1w3GDJtZCwBey4QFSu2d5R2hXPyjEgnkhZpwcjIv4AnbkOmmlKKpCLGiI/ozKjrFjQuH9dFnCyc9DJkesyZRrWpjZMVtJdDx6dmJ6kvbVNwIeh/bpfVJ3uMinDu19LuxmztDb81F9O6JLaS0CvL1sh13cfZnGb8YUh0RoHHY2z2HcxkLATrSBtUXHtMcqOdesw9u17gCQUUkBI6PVd3QFXGL9PjqJC/7ICHz5RX6BdwiMGI97RT4pO0VLX6c82FTw3OuuvB6a5FpK9YmydNc6FGKLaeKHgENibkZr+zuTP5bfYRVeiyel60EBbftd1ZHvVFII3DVuIG4LeDIKq/q6Y0xfL46JHcLIeOPb+WsR5ufX5+Y6OiRCYUOtUKe20ZFf5QxRk2X1rYqeyoxjVb+CT4ntqiVRNx+w43UoxJeykDghfijg/VpP5XZWRkVSby+qCA1y5IxERmTOhP2VuBZh9pNqeydInPB0Vy1ETXQpzeJu6ZzFzUFloktprXbJi6jVNMVdnBzRahdNZK2mqV2fZPGv5kg5JEINiCNM/JhWzfzt/2SqG3mqWFA9enbC5HBXSVslNvZyV9ooWGj3ZJqKmP1kfUEH+4S6fSwu01SBubGXY2HltObu7LnZ9cWiBNPClDtYr+afv7ZutLWDLslkMttPKvz021l7rbEAtAczRN+oddex0/CNioiP79sZ6rfE6RSG+rVHmATrubLOoPy5sv8AjVetaLMQMZUAAAAASUVORK5CYII="/>
                            </defs>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>   
        </div>
    </header>
    
          <style type="text/css"> 
.modal-title {
     font-size:19px !important;
     font-family:'Inter' !important;
}
 .nrarbori {
     margin-top:20px;
}
 .nrarbori .col-sm-4 {
     font-size: 12px;
     padding-right: 0px;
}
 #utilizator .modal-dialog {
     max-width: 700px;
}
 #utilizator ol {
     margin-left: 0px;
     padding-left: 15px;
     margin-top: 10px;
     font-size: 12px;
     color: #B9B9B9;
     font-family: 'Inter';
}
 #utilizator .pasul_unu .form-group:first-of-type {
     margin-bottom: 25px;
}
 #utilizator .form-group:last-of-type {
     margin:20px 0px;
}
 .cum_functioneaza {
     font-size:16px;
     margin-bottom:10px;
}
 #utilizator .form-group:last-of-type .col-sm-12 {
     padding-right:0px !important;
}
 #utilizator .form-control-plaintext {
     text-indent:10px;
}
.finalizeaza{
     color:white !important;
    
}
 #pasulurmator:hover, .finalizeaza:hover{
     color:white !important;
     background:green !important;
}
 .arbori25_pasul_1 {
}
 .arbori25_pasul_2 {
     display:none;
}
 .pasul_doi {
     display:none;
}
 #pasul1btn {
     font-size: 12px;
     margin: 0px 30px 0px;
     color: #A6CE39;
}

.redborder { border:1px solid red; }

.nrarbori { display:none; }

.specii .col-sm-7 {
    font-size: 12px;
    color: #CCCCCC;
}

.total_puieti_numar { 
  color:#02A87C;
  font-weight:bold;
}

.rosu { color:red; }

.total_puieti {
    text-align: right;
    margin: 20px 40px;
    font-size: 14px;
}

.disabledbtn {
    background: grey !important;
    color: white !important;
}

.disabledbtn:hover, .disabledbtn:focus {
    background: grey !important;
    color: white !important;
}

.pasul_doi p, #gps-label {
  color: #B9B9B9 !important;
  font-size:12px !important;
  margin-top:10px;
}

.pasul_doi .col-sm-3 {
  width:21% !important;
  margin-bottom:7px;
}

.coordonategps {
  padding-left:0px !important;
}

#doneaza textarea { resize:none !important; }

#map_tuts {
    position: relative;
    overflow: hidden;
    opacity: 1;
    min-height: 300px;
}

#gps-label { margin-top:-12px; }

#utilizator select {
  position:relative;
  background: transparent !important;
    z-index: 9999;
}

#utilizator .svg-wrap-input {
  z-index:10;
  right:0px !important;
}


@media only screen and (max-width: 481px) {
  .nrarbori .col-sm-4 {
    display: inline-block;
    vertical-align: top;
    max-width: 33%;
  }
  
  #utilizator .col-sm-6 #inputState {
    margin-bottom:10px;
  }
  
  .pasul_doi .specii .col-sm-6 {
    display: inline-block;
    width: 50%;
  }
  
  .total_puieti { text-align:center !important; font-weight:bold !important; font-size:14px !important; }
  
  .locatiepuieti > div { width:100%; } 
  
  .nume_institutie { display:none; }
}


 </style>
    <section class="banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <section class="steps">
                        <div class="row" style="/*margin-bottom: 20px;*/">
                           <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                              <div class="steps-single-wrap">
                                 <div class="single-step-svg float-start">
                                    <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
<circle opacity="0.1" cx="30" cy="30" r="30" fill="#FFB648"/>
<g clip-path="url(#clip0_0_1)">
<path d="M40 33.5H34.48V32.73C34.48 32.37 34.04 32.19 33.79 32.44L32.28 33.96C32.12 34.12 32.12 34.37 32.28 34.53L33.79 36.05C34.05 36.31 34.48 36.13 34.48 35.76V35H40V33.5ZM39.72 38.21L38.21 36.69C37.95 36.43 37.52 36.61 37.52 36.98V37.75H32V39.25H37.52V40.02C37.52 40.38 37.96 40.56 38.21 40.31L39.72 38.79C39.88 38.63 39.88 38.37 39.72 38.21ZM27.5 23.5C28.6 23.5 29.5 22.6 29.5 21.5C29.5 20.4 28.6 19.5 27.5 19.5C26.4 19.5 25.5 20.4 25.5 21.5C25.5 22.6 26.4 23.5 27.5 23.5ZM23.75 26.9L21.23 39.81C21.11 40.43 21.58 41 22.21 41H22.3C22.77 41 23.18 40.67 23.28 40.21L24.85 33L27 35V40C27 40.55 27.45 41 28 41C28.55 41 29 40.55 29 40V34.28C29 33.75 28.79 33.24 28.41 32.87L26.95 31.4L27.55 28.4C28.62 29.72 30.13 30.63 31.86 30.91C32.46 31.01 33 30.52 33 29.91C33 29.42 32.64 29.01 32.16 28.93C30.67 28.68 29.41 27.78 28.65 26.55L27.7 24.95C27.35 24.35 26.7 24 26 24C25.75 24 25.5 24.05 25.25 24.15L21.24 25.79C20.49 26.1 20 26.83 20 27.64V30C20 30.55 20.45 31 21 31C21.55 31 22 30.55 22 30V27.65L23.75 26.9Z" fill="#FFB648"/>
</g>
<defs>
<clipPath id="clip0_0_1">
<rect width="24" height="24" fill="white" transform="translate(18 18)"/>
</clipPath>
</defs>
</svg>

                                 </div>
                                 <div class="single-step-text float-start">
                                    <h6>840</h6>
                                    <p>pachete de puieți trimise</p>
                                 </div>
                              </div>
                           </div>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                              <div class="steps-single-wrap">
                                 <div class="single-step-svg float-start">
                                    <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
<circle opacity="0.1" cx="30" cy="30" r="30" fill="#A6CE39"/>
<path d="M38.24 29.24C39.3658 28.1142 39.9983 26.5872 39.9983 24.995C39.9983 23.4029 39.3658 21.8759 38.24 20.75C37.1142 19.6242 35.5872 18.9917 33.995 18.9917C32.4028 18.9917 30.8758 19.6242 29.75 20.75L23 27.5V36H31.5L38.24 29.24Z" stroke="#A6CE39" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M34 25L20 39" stroke="#A6CE39" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M35.5 32H27" stroke="#A6CE39" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

                                 </div>
                                 <div class="single-step-text float-start">
                                    <h6>23.000</h6>
                                    <p>puieți plantați prin proiect</p>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="text-start slide-ban-text">
                                <h6>Acțiunile de plantat ajung la tine acasă!</h6>
                                <ul class="ul-class">
                                    <li>
                                        <p>1. te înscrii, completând formularul de mai jos</p>
                                    </li>
                                    <li>
                                        <p>2. noi îți trimitem puieții (<span style="color: #FF0000;">transportul îl plătești tu, 25lei</span>), în avans, odată cu completarea acestui formular, folosind exclusiv cardul.</p>
                                    </li>
                                    <li>
                                        <p>3. faci acțiunea de plantare și ne trimiți poze (îți vom trimite link-ul pe mail)</p>
                                    </li>
                                    <li>
                                        <p>4. pe parcursul anului, va trebui să îi mai vizitezi, pentru anumite operațiuni. Vom reveni cu mail la momentul potrivit. Ne trimiți și de acolo poze, să ne mândrim cu tine. Cu fiecare acțiune câștigi un număr de <span style="color: #A6CE39;">puncte de implicare socială</span>, iar din al șaselea an, ajungi la maturitate cu depozitul de
dioxid de carbon (CO2), din care vei câștiga anual o cantitate a ta.</p>
                                    </li>
                                    <li>
                                        <p>5. Este posibil ca la data plantării, să vină și donatori, pe care noi îi alocăm celor care doresc să planteze. Vom face această potrivire automat și vei primi un mail de informare asupra acestui fapt. În acest fel, construim și comunități, unite de dorința de un mediu mai bun. </p>
                                    </li>
                                    <li>
                                        <p>6. anual ne trimiți poze, că să ne asigurăm că totul merge ok. În anumite cazuri, s-ar putea să ai nevoie de completări, dacă unii puieți nu s-au prins. </p>
                                    </li>
                                    <li>
                                        <p>7. în al șaselea an, puietul este deja mare și considerăm acțiunea una de succes. </p>
                                    </li>
                                </ul>
                                <p>Ce părere ai? Te bagi la o treabă de lungă durată?</p>

<!--<p align="center" style ="font-weight: bold; color: black;"><br/><br/>
În parteneriat cu <br/><a href="https://leroymerlin.ro" target="_blank"><img style="text-align: center;" src="img/leroy.png"/></a></p>-->
                            </div>
                        </div>
                    </div>
                  </section>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="map-i" id="map-din" style="height: 560px;
    width: 100%;
    border-radius: 10px; margin-bottom: 20px;">
                             
                    </div>
                    <div class="text-end">
                    <a style="font-family: 'Inter';
                    font-style: normal;
                    font-weight: 400;
                    font-size: 14px;
                    line-height: 17px;
                    /* identical to box height */
                    
                    display: inline-block;
                    align-items: center;
                    
                    color: #A6CE39;">Click aici pentru a vedea #ceamaimarepaduredinromania</a>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

    

    <section class="banner" style="margin-bottom: 13px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                   <!-- <div class="text-center">
                        <span style="margin-right: 20px;">
                        <svg width="296" height="79" viewBox="0 0 296 79" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.863637 38V8.90909H10.2528C12.3172 8.90909 14.0407 9.30682 15.4233 10.1023C16.8153 10.8883 17.8617 11.9583 18.5625 13.3125C19.2727 14.6667 19.6278 16.1913 19.6278 17.8864C19.6278 19.5814 19.2775 21.1108 18.5767 22.4744C17.8759 23.8286 16.8343 24.9034 15.4517 25.6989C14.0691 26.4848 12.3504 26.8778 10.2955 26.8778H2.90909V24.4915H10.2244C11.7491 24.4915 13.0133 24.2074 14.017 23.6392C15.0208 23.0616 15.7689 22.2756 16.2614 21.2812C16.7633 20.2869 17.0142 19.1553 17.0142 17.8864C17.0142 16.6174 16.7633 15.4858 16.2614 14.4915C15.7689 13.4972 15.0161 12.7159 14.0028 12.1477C12.9991 11.5795 11.7254 11.2955 10.1818 11.2955H3.51989V38H0.863637ZM23.0636 38V8.90909H32.4528C34.5172 8.90909 36.2407 9.28314 37.6233 10.0312C39.0153 10.7699 40.0617 11.7973 40.7625 13.1136C41.4727 14.4205 41.8278 15.9214 41.8278 17.6165C41.8278 19.3116 41.4727 20.8078 40.7625 22.1051C40.0617 23.4025 39.0201 24.4157 37.6375 25.1449C36.2549 25.8741 34.5409 26.2386 32.4955 26.2386H24.4983V23.8097H32.4244C33.9396 23.8097 35.1991 23.5587 36.2028 23.0568C37.2161 22.5549 37.9689 21.84 38.4614 20.9119C38.9633 19.9839 39.2142 18.8854 39.2142 17.6165C39.2142 16.3475 38.9633 15.2396 38.4614 14.2926C37.9595 13.3362 37.2019 12.5975 36.1886 12.0767C35.1848 11.5559 33.9159 11.2955 32.3818 11.2955H25.7199V38H23.0636ZM35.8903 24.875L43.0494 38H39.9813L32.8932 24.875H35.8903ZM69.3474 23.4545C69.3474 26.4848 68.8077 29.1222 67.7281 31.3665C66.6486 33.6013 65.1618 35.3343 63.2679 36.5653C61.3834 37.7869 59.2149 38.3977 56.7622 38.3977C54.3096 38.3977 52.1363 37.7869 50.2423 36.5653C48.3579 35.3343 46.8759 33.6013 45.7963 31.3665C44.7262 29.1222 44.1912 26.4848 44.1912 23.4545C44.1912 20.4242 44.7262 17.7917 45.7963 15.5568C46.8759 13.3125 48.3626 11.5795 50.2565 10.358C52.1505 9.12689 54.319 8.51136 56.7622 8.51136C59.2149 8.51136 61.3834 9.12689 63.2679 10.358C65.1618 11.5795 66.6486 13.3125 67.7281 15.5568C68.8077 17.7917 69.3474 20.4242 69.3474 23.4545ZM66.7622 23.4545C66.7622 20.8504 66.3266 18.6203 65.4554 16.7642C64.5842 14.8987 63.3957 13.4735 61.8901 12.4886C60.3844 11.5038 58.6751 11.0114 56.7622 11.0114C54.8588 11.0114 53.1543 11.5038 51.6486 12.4886C50.1429 13.4735 48.9497 14.8939 48.069 16.75C47.1978 18.6061 46.7622 20.8409 46.7622 23.4545C46.7622 26.0587 47.1978 28.2888 48.069 30.1449C48.9402 32.0009 50.1287 33.4261 51.6344 34.4205C53.1401 35.4053 54.8493 35.8977 56.7622 35.8977C58.6751 35.8977 60.3844 35.4053 61.8901 34.4205C63.4052 33.4356 64.5984 32.0152 65.4696 30.1591C66.3408 28.2936 66.7717 26.0587 66.7622 23.4545ZM75.6277 8.90909V38H72.9714V8.90909H75.6277ZM80.5621 38V8.90909H97.4371V11.2955H83.2183V22.2472H96.5422V24.6335H83.2183V35.6136H97.7212V38H80.5621ZM124.296 18H121.626C121.427 17.0057 121.067 16.0871 120.546 15.2443C120.035 14.392 119.391 13.6487 118.614 13.0142C117.838 12.3797 116.957 11.8873 115.972 11.5369C114.987 11.1866 113.922 11.0114 112.776 11.0114C110.939 11.0114 109.263 11.4896 107.748 12.446C106.242 13.4025 105.035 14.8087 104.126 16.6648C103.226 18.5114 102.776 20.7746 102.776 23.4545C102.776 26.1534 103.226 28.4261 104.126 30.2727C105.035 32.1193 106.242 33.5208 107.748 34.4773C109.263 35.4242 110.939 35.8977 112.776 35.8977C113.922 35.8977 114.987 35.7225 115.972 35.3722C116.957 35.0218 117.838 34.5341 118.614 33.9091C119.391 33.2746 120.035 32.5312 120.546 31.679C121.067 30.8267 121.427 29.9034 121.626 28.9091H124.296C124.059 30.2443 123.614 31.4896 122.961 32.6449C122.317 33.7907 121.493 34.7945 120.489 35.6562C119.495 36.518 118.349 37.1903 117.052 37.6733C115.754 38.1562 114.329 38.3977 112.776 38.3977C110.333 38.3977 108.165 37.7869 106.271 36.5653C104.377 35.3343 102.89 33.6013 101.81 31.3665C100.74 29.1316 100.205 26.4943 100.205 23.4545C100.205 20.4148 100.74 17.7775 101.81 15.5426C102.89 13.3078 104.377 11.5795 106.271 10.358C108.165 9.12689 110.333 8.51136 112.776 8.51136C114.329 8.51136 115.754 8.75284 117.052 9.2358C118.349 9.70928 119.495 10.3816 120.489 11.2528C121.493 12.1146 122.317 13.1184 122.961 14.2642C123.614 15.41 124.059 16.6553 124.296 18ZM125.974 11.2955V8.90909H147.068V11.2955H137.849V38H135.193V11.2955H125.974ZM161.354 8.90909V38H158.698V8.90909H161.354ZM163.414 6.40909L160.019 2.30398L156.624 6.40909H154.153V6.22443L158.954 0.5H161.084L165.886 6.22443V6.40909H163.414ZM188.945 8.90909V38H186.36L169.172 13.6392H168.945V38H166.289V8.90909H168.86L186.104 33.2983H186.331V8.90909H188.945Z" fill="#B9B9B9"/>
                                <path d="M0.863637 78V48.9091H10.2528C12.3172 48.9091 14.0407 49.3068 15.4233 50.1023C16.8153 50.8883 17.8617 51.9583 18.5625 53.3125C19.2727 54.6667 19.6278 56.1913 19.6278 57.8864C19.6278 59.5814 19.2775 61.1108 18.5767 62.4744C17.8759 63.8286 16.8343 64.9034 15.4517 65.6989C14.0691 66.4848 12.3504 66.8778 10.2955 66.8778H2.90909V64.4915H10.2244C11.7491 64.4915 13.0133 64.2074 14.017 63.6392C15.0208 63.0616 15.7689 62.2756 16.2614 61.2812C16.7633 60.2869 17.0142 59.1553 17.0142 57.8864C17.0142 56.6174 16.7633 55.4858 16.2614 54.4915C15.7689 53.4972 15.0161 52.7159 14.0028 52.1477C12.9991 51.5795 11.7254 51.2955 10.1818 51.2955H3.51989V78H0.863637ZM20.1375 78H17.3534L27.9358 48.9091H30.7767L41.3591 78H38.575L29.4557 52.3608H29.2568L20.1375 78ZM22.1403 66.8494H36.5722V69.2358H22.1403V66.8494ZM43.5449 78V48.9091H52.9341C54.9985 48.9091 56.722 49.2831 58.1045 50.0312C59.4966 50.7699 60.543 51.7973 61.2438 53.1136C61.954 54.4205 62.3091 55.9214 62.3091 57.6165C62.3091 59.3116 61.954 60.8078 61.2438 62.1051C60.543 63.4025 59.5013 64.4157 58.1188 65.1449C56.7362 65.8741 55.0222 66.2386 52.9767 66.2386H44.9795V63.8097H52.9057C54.4208 63.8097 55.6803 63.5587 56.6841 63.0568C57.6974 62.5549 58.4502 61.84 58.9426 60.9119C59.4445 59.9839 59.6955 58.8854 59.6955 57.6165C59.6955 56.3475 59.4445 55.2396 58.9426 54.2926C58.4407 53.3362 57.6831 52.5975 56.6699 52.0767C55.6661 51.5559 54.3972 51.2955 52.8631 51.2955H46.2011V78H43.5449ZM56.3716 64.875L63.5307 78H60.4625L53.3744 64.875H56.3716ZM64.2179 51.2955V48.9091H85.3116V51.2955H76.0929V78H73.4366V51.2955H64.2179ZM88.4918 78V48.9091H105.367V51.2955H91.148V62.2472H104.472V64.6335H91.148V75.6136H105.651V78H88.4918ZM132.098 48.9091V78H129.513L112.325 53.6392H112.098V78H109.442V48.9091H112.013L129.257 73.2983H129.484V48.9091H132.098ZM137.032 78V48.9091H153.907V51.2955H139.689V62.2472H153.012V64.6335H139.689V75.6136H154.191V78H137.032ZM157.982 78V48.9091H167.372C169.436 48.9091 171.159 49.2831 172.542 50.0312C173.934 50.7699 174.98 51.7973 175.681 53.1136C176.391 54.4205 176.747 55.9214 176.747 57.6165C176.747 59.3116 176.391 60.8078 175.681 62.1051C174.98 63.4025 173.939 64.4157 172.556 65.1449C171.174 65.8741 169.46 66.2386 167.414 66.2386H159.417V63.8097H167.343C168.858 63.8097 170.118 63.5587 171.122 63.0568C172.135 62.5549 172.888 61.84 173.38 60.9119C173.882 59.9839 174.133 58.8854 174.133 57.6165C174.133 56.3475 173.882 55.2396 173.38 54.2926C172.878 53.3362 172.121 52.5975 171.107 52.0767C170.104 51.5559 168.835 51.2955 167.301 51.2955H160.639V78H157.982ZM170.809 64.875L177.968 78H174.9L167.812 64.875H170.809ZM183.073 48.9091V78H180.417V48.9091H183.073ZM188.05 78H185.266L195.848 48.9091H198.689L209.272 78H206.488L197.368 52.3608H197.169L188.05 78ZM190.053 66.8494H204.485V69.2358H190.053V66.8494ZM206.298 51.2955V48.9091H227.391V51.2955H218.173V78H215.516V51.2955H206.298ZM261.806 58H259.135C258.936 57.0057 258.576 56.0871 258.056 55.2443C257.544 54.392 256.9 53.6487 256.124 53.0142C255.347 52.3797 254.467 51.8873 253.482 51.5369C252.497 51.1866 251.431 51.0114 250.286 51.0114C248.449 51.0114 246.772 51.4896 245.257 52.446C243.752 53.4025 242.544 54.8087 241.635 56.6648C240.735 58.5114 240.286 60.7746 240.286 63.4545C240.286 66.1534 240.735 68.4261 241.635 70.2727C242.544 72.1193 243.752 73.5208 245.257 74.4773C246.772 75.4242 248.449 75.8977 250.286 75.8977C251.431 75.8977 252.497 75.7225 253.482 75.3722C254.467 75.0218 255.347 74.5341 256.124 73.9091C256.9 73.2746 257.544 72.5312 258.056 71.679C258.576 70.8267 258.936 69.9034 259.135 68.9091H261.806C261.569 70.2443 261.124 71.4896 260.47 72.6449C259.826 73.7907 259.003 74.7945 257.999 75.6562C257.004 76.518 255.859 77.1903 254.561 77.6733C253.264 78.1562 251.839 78.3977 250.286 78.3977C247.842 78.3977 245.674 77.7869 243.78 76.5653C241.886 75.3343 240.399 73.6013 239.32 71.3665C238.25 69.1316 237.715 66.4943 237.715 63.4545C237.715 60.4148 238.25 57.7775 239.32 55.5426C240.399 53.3078 241.886 51.5795 243.78 50.358C245.674 49.1269 247.842 48.5114 250.286 48.5114C251.839 48.5114 253.264 48.7528 254.561 49.2358C255.859 49.7093 257.004 50.3816 257.999 51.2528C259.003 52.1146 259.826 53.1184 260.47 54.2642C261.124 55.41 261.569 56.6553 261.806 58ZM284.634 48.9091H287.29V68.1705C287.29 70.1496 286.826 71.9205 285.898 73.483C284.97 75.036 283.678 76.2623 282.02 77.1619C280.373 78.0521 278.455 78.4972 276.268 78.4972C274.09 78.4972 272.172 78.0473 270.515 77.1477C268.858 76.2481 267.565 75.0218 266.637 73.4688C265.709 71.9157 265.245 70.1496 265.245 68.1705V48.9091H267.901V67.9858C267.901 69.5294 268.247 70.9072 268.938 72.1193C269.629 73.322 270.6 74.2689 271.85 74.9602C273.109 75.6515 274.582 75.9972 276.268 75.9972C277.953 75.9972 279.426 75.6515 280.685 74.9602C281.945 74.2689 282.915 73.322 283.597 72.1193C284.288 70.9072 284.634 69.5294 284.634 67.9858V48.9091ZM293.702 73.6392C293.143 73.6392 292.66 73.4403 292.253 73.0426C291.855 72.6354 291.657 72.1525 291.657 71.5938C291.657 71.0256 291.855 70.5426 292.253 70.1449C292.66 69.7472 293.143 69.5483 293.702 69.5483C294.27 69.5483 294.753 69.7472 295.151 70.1449C295.549 70.5426 295.747 71.0256 295.747 71.5938C295.747 71.9631 295.653 72.304 295.463 72.6165C295.283 72.929 295.037 73.1799 294.725 73.3693C294.422 73.5492 294.081 73.6392 293.702 73.6392ZM293.702 58.8807C293.143 58.8807 292.66 58.6818 292.253 58.2841C291.855 57.8769 291.657 57.3939 291.657 56.8352C291.657 56.2765 291.855 55.7983 292.253 55.4006C292.66 54.9934 293.143 54.7898 293.702 54.7898C294.27 54.7898 294.753 54.9934 295.151 55.4006C295.549 55.7983 295.747 56.2765 295.747 56.8352C295.747 57.2045 295.653 57.5455 295.463 57.858C295.283 58.1705 295.037 58.4214 294.725 58.6108C294.422 58.7907 294.081 58.8807 293.702 58.8807Z" fill="#A6CE39"/>
                                </svg>
                        </span>
                    <span>
                        <img src="dixon.png" style="width: 100%; max-width: 240px;"/>
                    </span>    
                    </div>-->
                </div>
            </div>
        </div>
    </section>    




    
    <section class="banner" style="margin-bottom: 30px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="text-start slide-ban-text">
                        <h6 style="color: #48DEFF">Completează formularul și urmează instrucțiunile</h6>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-4 col-sm-12 col-12" style="display: flex;">
                    <div class="steps-single-wrap single-block-new single-block-g text-start" style="margin-bottom: 0;padding: 40px 20px;">
                        <div class="single-step-svg float-start">
                            <h6 class="green-b-title text-start"><span>Pasul 1/3</span> - Despre tine</h6>
                            <p>Spune-ne despre tine. Dacă ești asociație, firmă sau persoană fizică. Și completează datele de livrare ale puieților.</p>
                    
                   <form id="50_arbori" method="POST" action="">
                    <input type="hidden" name="action" value="50_arbori">
                      <div class="form-group row">
                              <label for="tippersoana" class="col-lg-5 col-m-5 col-sm-12 col-form-label">Tip Persoana</label>            
                              <div class="col-lg-7 col-m-7 col-sm-12">
                                 <div class="special-input-wrap">
                                    <select id="inputState" name="tippersoana" class="form-control input-normal">
                                       <option value="Persoana Fizica">Persoana Fizica</option>
                                       <option value="Persoana Juridica">Persoana Juridica</option>
                                       <option value="Unitate de Invatamant">Unitate de Invatamant</option>
                                       <option value="Institutie de Stat">Institutie de Stat</option>
                                    </select>
                                    <div class="svg-wrap-input">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"></path>
                                       </svg>
                                    </div>
                                 </div>
                              </div>
                           </div>
                   <div class="form-group row nrarbori">
                              <label for="nrarbori" class="col-sm-5 col-form-label">Am dori</label>            
                              <div class="col-sm-7 row">
                                 <div class="col-sm-4"><input class="form-check-input" name="nrarborixyz" checked value="25" type="radio" id="nrarbori25"><label for="nrarbori25">25 arbori</label></div>
                                 <div class="col-sm-4"><input class="form-check-input" name="nrarborixyz" value="50" type="radio" id="nrarbori50"><label for="nrarbori50">50 arbori</label></div>
                                 <div class="col-sm-4"><input class="form-check-input" name="nrarborixyz" value="100" type="radio" id="nrarbori100"><label for="nrarbori100">100 arbori</label></div>
                              </div>
                           </div>
                           <div class="form-group row nume_institutie" style="display:none;">
                              <label for="numeins" class="col-sm-5 col-form-label">Nume Institutie</label>             
                              <div class="col-sm-7">              <input type="text" name="numeins" class="form-control-plaintext input-normal" id="numeins" value="">             </div>
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Nume, prenume</label>
                              <div class="col-sm-7">
                                 <input type="text" name="nume" class="form-control-plaintext input-normal" id="numepre" value=""/>
                              </div>
                           </div>
                  <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                              <div class="col-sm-7">
                                 <input type="email" name="email" class="form-control-plaintext input-normal" id="adresaemail" value=""  />
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                              <div class="col-sm-7">
                                 <input type="tel" name="telefon" class="form-control-plaintext input-normal" id="telefon" value=""  />
                              </div>
                           </div>
                    <div class="form-group row">
                        <label for="datanasterii" class="col-sm-5 col-form-label">Sunt din</label>  
                        <div class="col-sm-7">
                        <div class="row">
                        <div class="col-sm-6">
                            <div class="special-input-wrap" >
                               <select id="inputState" name="judet" class="form-control input-normal" onchange="make_cities(this.value);">
                                             <option selected>Selecteaza</option>
                                             <option value="0">Selectați județul</option>
                                             <?php
                                                $counties = $connection -> fetch_result('SELECT * from counties');
                                                foreach ($counties as $key => $value) { ?>
                                             <option value="<?php echo $value['id'];?>"><?php echo $value['name'];?></option>
                                             <?php }
                                                ?>
                                          </select>
                                <div class="svg-wrap-input" style="right: 0px;">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"></path>
                                    </svg>
                                </div> 
                            </div>
                        </div>
                    
                        <div class="col-sm-6">
                            <div class="special-input-wrap" >
                               <select id="inputState" name="localitate" class="form-control input-normal">
                                             <option selected>Selecteaza</option>
                                          </select>
                                <div class="svg-wrap-input" style="right: 0px;">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"></path>
                                    </svg>
                                </div> 
                            </div>
                        </div>
                        </div>
                        </div>
                    </div>
                    
                    
                    <div class="form-group row">
                              <label for="adresa" class="col-sm-5 col-form-label">Adresa livrare puieti</label>
                              <div class="col-sm-7">
                                 <input type="text" name="adresa" class="form-control-plaintext input-normal" id="adresa" value=""/>
                              </div>
                           </div>
                        <div class="form-group row">
                              <label for="adresa" class="col-sm-5 col-form-label">Cod special</label>
                              <div class="col-sm-7">
                                 <input type="text" name="cupon" class="form-control-plaintext input-normal" id="cupon" value=""/>
                              </div>
                              <span id="mesaj_cupon" style="color: #A6CE39; display: none;">Cupon aplicat! Cost: 0 lei</span>
                           </div> 
                        </div>
                    </div>
                </div>
                
                
                
                <div class="col-lg-4 col-md-4 col-sm-12 col-12" style="display: flex;">
                    <div class="steps-single-wrap single-block-new single-block-g text-start" style="margin-bottom: 0;padding: 40px 20px;">
                        <div class="single-step-svg float-start">
                            <h6 class="green-b-title text-start"><span>Pasul 2/3</span> - Locul unde îi plantez</h6>
                            <p>Selectează locul de plantare cât mai exact, pentru a putea avea o situație cât mai clară a acțiunilor</p>

                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <div style="height: 300px;">
                                        <div class="map-container">
                                          <div id="map_wrapper_div">
                                             <div id="map_tuts" class="google-map"></div>
                                          </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                    
                            <div class="form-group row">
                               
                                <div class="col-sm-12">
                              <span id="eroare_coordonate_voluntar_propus"></span>
                             <label for="coord-gps" id="gps-label" class="gps-coords-eco-proposal">Coordonate GPS</label>
                          <input type="hidden" name="coordonate" id="coordonatexyz" />
                          <input type="hidden" name="adresa_plantare" id="adresa_plantare" />

                            </div>
                    </div>
                     
                        </div>
                    </div>
                </div>
                
                
                <div class="col-lg-4 col-md-4 col-sm-12 col-12" style="display: flex;">
                    <div class="steps-single-wrap single-block-new single-block-g text-start" style="margin-bottom: 0;padding: 40px 20px;">
                        <div class="single-step-svg float-start">
                            <h6 class="green-b-title text-start"><span>Pasul 3/3</span> - Speciile pe care le vrei în pachet</h6>
                            <p>Selectează din speciile de mai jos, având grijă să nu depășești numărul de 25 de puieți comandați. Dacă îl vei depăși, nu vei putea finaliza comanda.</p>

                            
                    
                            <div class="form-group row">

                              <?php
                              foreach($puieti as $puiet){
                                $steps = $puiet['ramase'] / $puiet['pachet'];
                                                $pachet = $puiet['pachet'];
                                $val = 0;
                              ?>
                                <div class="col-sm-6">
                                    <div class="form-group row">
                                        <label for="datanasterii" class="col-sm-7 col-form-label-2"> <?php echo $puiet['specie']; ?></label>  
                                        <div class="col-sm-5">
                                        
                                            <div class="special-input-wrap">
                                                     <select data-numespecie="<?php echo $specie['nume']; ?>" data-idspecie="<?php echo $specie['id']; ?>" name="specie[<?php echo $puiet['id']; ?>]" id="specie<?php echo $puiet['id']; ?>" class="form-control input-normal specii_puieti" required="">
                                                          <option value="0">0</option>
                                                        <?php for($i = 0; $i < $steps; $i++){ if($i > 4 || $val >= $puiet['ramase']){ break; }     ?> 

                                                          <option value="<?= $val+$pachet?>"><?= $val+$pachet ?></option>; 
                                                    <?php   $val = $val+$pachet; }  ?>
                                                    
                                                       </select>
                                                <div class="svg-wrap-input" style="right: 0px;">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"></path>
                                                    </svg>
                                                </div> 
                                            </div>
                                        
                                        </div>
                                    </div>
                                </div>
                            
                             <?php } ?>
                            </div>
                            
                          
                            
                           <!-- 
                            
                            <div class="form-group row">
                           Efectiv de puieți epuizat. <br/> Avem rugamintea revenirii pe aceasta pagină în următoarele date, pentru înscrieri la viitoarele ediții:<br/> 1 Martie - ediția de primăvară<br/>1 Octombrie - ediția de toamnă<br/><Br/> Vă mulțumim pentru înțelegere și grija pentru mediu!<br/>echipa Plantează în România -->
                                <div class="col-sm-6">
                                    <div class="form-group row">
                                        <h6 class="total-text total_puieti" style="text-align: right;">Total: <span style="color: #02A87C;" id="nrpuietitext" class="total_puieti_numar">0</span>puieți</h6>

                                    
                                    </div>
                                </div>
                            </div>
                            
                            
                            
                      
                            
                            
                          <div class="form-group row">
                              <div class="col-sm-12">                            <input class="form-check-input inlineFormChec" name="checkbox[]" type="checkbox" id="inlineFormCheck1" required>                                                        <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#tandc">termenii și condițiile</a> acestei platforme</span>                             </label>                        </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">                            <input class="form-check-input inlineFormChec" name="checkbox[]" type="checkbox" id="inlineFormCheck2" required>                                                        <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#workshop">termenii și condițiile de participare</a> la proiectul Planteaza in Romania si 25 de arbori</span>                             </label>                        </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">                            <input class="form-check-input inlineFormChec" name="checkbox[]" type="checkbox" id="inlineFormCheck3" required>                                                        <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#contract">contractul de voluntariat</a></span>                             </label>                        </div>
                           </div>
                            
                            <div class="form-group row" style="margin-top: 30px;">
                                <div class="col-sm-12">
                                    <div class="text-end">
                                       <a href="#" class="form-submit finalizeaza disabledbtn" id="finalizeaza">Finalizeaza</a>
                                    </div>
                                </div>
                            </div>
                    
                        </div>
                    </div>
                </div>
                
                </form>  
            </div>
        </div>
    </section>


    
    
    
    
    
    
    
    
  <!--  <section class="common-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                            <h2 class="common-titles" style="color: #02A87C">#ceamaimarepaduredinRomania</h2>
                        </div>
                    </div>
                </div>
            </div>
                    <div class="row">
                        <div class="col-sm">
                            <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/1.jpg" style="background: url('img/1.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/1.jpg" style="background: url('img/1.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/1.jpg" style="background: url('img/1.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                            </a>
                        </div>
                    </div>
                          <div class="row">
                        <div class="col-sm">
                            <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/1.jpg" style="background: url('img/1.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/1.jpg" style="background: url('img/1.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/1.jpg" style="background: url('img/1.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                            </a>
                        </div>
                        <div class="col-sm">
                            <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                            </a>
                        </div>
                    </div>
                
        </div>    
        
    </section> -->
    
    
    
    
    



    
    <section class="common-section has-slider">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="slider-wrap" style="height: 100%; display: table;">
                        <h3 style="display: table-row;">Beneficii - te recompensăm pentru grija ta</h3>
                        <div class="slider-main" style="display: table-cell; vertical-align: middle; padding-top: 20px;">
                            <ul class="slider">
                                <li>
                                    <div class="slider-icon float-start has-ts">
                                        <div class="slider-svg">
                                           <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="18" cy="18" r="18" fill="#48DEFF"/>
                                            <circle cx="18" cy="18" r="18" fill="#48DEFF"/>
                                            <circle cx="25" cy="18" r="7" fill="white"/>
                                           </svg>

                                        </div>
                                        
                                    </div>
                                    <div class="slider-text float-start">
                                        <h5 style="color: #48DEFF;">Puncte de implicare</h5>
                                        <p>Pentru fiecare acțiune  de 
                                            întreținere pe care o faci,
                                            primești 10 puncte. Puncte
                                            pe care le vei putea schimba
                                            pe bilete la evenimente
                                            cultural educative.  </p>
                                    </div>
                                </li>
                                
                                <li>
                                    <div class="slider-icon float-start has-ts">
                                        <div class="slider-svg">
                                           <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="18" cy="18" r="18" fill="#2F49D1"/>
                                            <circle cx="18" cy="18" r="18" fill="#48DEFF"/>
                                            <circle cx="25" cy="18" r="7" fill="white"/>
                                           </svg>
                                        </div>
                                        
                                    </div>
                                    <div class="slider-text float-start">
                                        <h5 style="color: #2F49D1;">Adeverință CO2</h5>
                                        <p>Pentru fiecare acțiune  de 
                                            întreținere pe care o faci,
                                            primești 10 puncte. Puncte
                                            pe care le vei putea schimba
                                            pe bilete la evenimente
                                            cultural educative.  </p>
                                        
                                    </div>
                                </li>
                            </ul>
                            <div class="slider-controller" id="slider_pager">
                                <div class="slide_common_p slider_prev_m"></div>
                                <div class="bx-controls"></div>
                                <div class="slide_common_p slider_next_m"></div>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                    <div class="steps-single-wrap text-middle single-block-new" style="margin-bottom: 0; text-align: center;">
                        <div class="single-step-svg float-start">
                        <p>În loc de un buchet de flori sau 
o cutie cu bomboane, mai bine...
o efelicitare și un arbore donat.
Un cadou ce durează!</p>
                         <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle opacity="0.1" cx="30" cy="30" r="30" fill="#7EAC00"/>
                            <path d="M39.472 35.4813L35.5711 31.0629H37.0667C37.5066 31.0629 37.8958 30.8187 38.0813 30.4252C38.2669 30.0326 38.2058 29.5824 37.9212 29.2509L34.1062 24.8129H35.5169C35.9612 24.8129 36.3616 24.5516 36.5354 24.1483C36.7073 23.7513 36.6262 23.2894 36.3284 22.9725L30.9441 17.2362C30.6497 16.9213 30.1004 16.9213 29.8054 17.2362L24.4207 22.9725C24.1228 23.2894 24.0423 23.7513 24.2136 24.1483C24.3875 24.5516 24.7884 24.8129 25.2327 24.8129H26.6433L22.8279 29.2518C22.5442 29.5829 22.4832 30.0326 22.6682 30.4257C22.8538 30.8187 23.2425 31.0629 23.6829 31.0629H25.1785L21.2776 35.4813C20.9846 35.8129 20.9182 36.267 21.1038 36.6659C21.2869 37.059 21.6897 37.3129 22.1297 37.3129H28.8123V38.5067L27.3333 40.87C27.0735 41.3895 27.4514 42.0009 28.032 42.0009H32.7176C33.2981 42.0009 33.6761 41.3895 33.4163 40.87L31.9373 38.5067V37.3129H38.6199C39.0598 37.3129 39.4627 37.059 39.6458 36.6659C39.8313 36.267 39.7649 35.8129 39.472 35.4813Z" fill="#7EAC00"/>
                            </svg>
                        </div>
                        <div class="single-step-text float-start">
                            <h6>Trimite o felicitare si fa-i cadou un arbore!</h6>
                            <a href="https://felicitari.planteazainromania.ro/" target="_blank">Click aici!</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-12 col-12">
                    <div class="steps-single-wrap text-middle single-block-new" style="margin-bottom: 0; text-align: center;">
                        <div class="single-step-svg">
                        <p>Am plantat, plantăm și vom planta. Dar avem nevoie de tine pentru a ne susține. Iar noi îți trimitem diploma de susținător</p>
                         <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
<circle opacity="0.1" cx="30" cy="30" r="30" fill="#E31E24"/>
<path d="M18.7502 29.9613C18.744 29.0032 19.082 28.0748 19.7025 27.3449C20.323 26.6149 21.1849 26.1319 22.1314 25.9838C22.0883 25.7414 22.064 25.4961 22.0589 25.25C22.0533 24.1271 22.4522 23.0397 23.1826 22.1867C23.913 21.3338 24.926 20.7723 26.0364 20.605C26.0364 20.5825 26.0302 20.5613 26.0302 20.5388C26.0302 20.0174 26.1329 19.5012 26.3324 19.0195C26.5319 18.5378 26.8243 18.1002 27.193 17.7315C27.5616 17.3629 27.9993 17.0705 28.4809 16.871C28.9626 16.6714 29.4788 16.5688 30.0002 16.5688C30.5215 16.5688 31.0378 16.6714 31.5194 16.871C32.0011 17.0705 32.4388 17.3629 32.8074 17.7315C33.1761 18.1002 33.4685 18.5378 33.668 19.0195C33.8675 19.5012 33.9702 20.0174 33.9702 20.5388C33.9702 20.5613 33.9702 20.5825 33.9639 20.605C35.0744 20.7723 36.0874 21.3338 36.8178 22.1867C37.5482 23.0397 37.9471 24.1271 37.9414 25.25C37.9364 25.4961 37.9121 25.7414 37.8689 25.9838C38.8635 26.1469 39.761 26.6764 40.3848 27.468C41.0086 28.2596 41.3136 29.2559 41.2398 30.2611C41.166 31.2662 40.7187 32.2073 39.9859 32.8993C39.2531 33.5912 38.2879 33.9839 37.2802 34H31.2502V39H35.0002C35.3317 39 35.6497 39.1317 35.8841 39.3661C36.1185 39.6005 36.2502 39.9185 36.2502 40.25C36.2502 40.5815 36.1185 40.8995 35.8841 41.1339C35.6497 41.3683 35.3317 41.5 35.0002 41.5H25.0002C24.6687 41.5 24.3507 41.3683 24.1163 41.1339C23.8819 40.8995 23.7502 40.5815 23.7502 40.25C23.7502 39.9185 23.8819 39.6005 24.1163 39.3661C24.3507 39.1317 24.6687 39 25.0002 39H28.7502V34H22.7202C22.1942 33.9961 21.6741 33.8884 21.1897 33.6832C20.7053 33.478 20.2662 33.1793 19.8974 32.8042C19.5286 32.429 19.2375 31.9848 19.0406 31.497C18.8438 31.0091 18.7451 30.4873 18.7502 29.9613Z" fill="#E31E24"/>
</svg>
                        </div>
                        <div class="single-step-text text-center">
                            <h6>Hai la plantat!</h6>
                            <a href="https://planteazainromania.ro" target="_blank">Click aici!</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

    

                
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="footer-menu">
                        <ul>
                            <li>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#desprenoi">Despre proiect</a>
                            </li>
                           
                            <li>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#tandc">Termeni È™i condiÈ›ii</a>
                            </li>
                            <li>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#pandc">Politica de confidenÈ›ialitate</a>
                            </li>
                        </ul>
                    </div>
                    <div class="footer-copyright text-start">
                        <p>2016 - 2022 Toate drepturile Creștem România Împreună</p>
                    </div>
                </div>
                
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="footer-menu text-end">
                        <ul>
                            <li>
                                <p>Vezi și celelalte proiecte ale noastre:</p>
                            </li>
                            <li>
                                <div>
                                    <svg width="61" height="23" viewBox="0 0 61 23" fill="none" xmlns="http://www.w3.org/2000/svg">
<g opacity="0.15">
<path d="M15.9068 14.0116C15.9068 14.441 15.8788 14.8704 15.8228 15.2998H5.43297C5.48898 16.1586 5.72235 16.8027 6.13309 17.2321C6.5625 17.6429 7.10393 17.8482 7.75738 17.8482C8.67221 17.8482 9.32566 17.4375 9.71773 16.616H15.5708C15.3281 17.6989 14.852 18.6697 14.1425 19.5285C13.4517 20.3687 12.5742 21.0315 11.5101 21.5169C10.4459 22.0023 9.26965 22.245 7.98142 22.245C6.43181 22.245 5.05023 21.9183 3.83668 21.2648C2.6418 20.6114 1.69897 19.6779 1.00818 18.4643C0.33606 17.2508 0 15.8225 0 14.1796C0 12.5366 0.33606 11.1177 1.00818 9.92282C1.6803 8.70927 2.6138 7.77577 3.80868 7.12232C5.02223 6.46888 6.41314 6.14215 7.98142 6.14215C9.53103 6.14215 10.9033 6.45954 12.0982 7.09432C13.293 7.7291 14.2265 8.64393 14.8987 9.83881C15.5708 11.015 15.9068 12.4059 15.9068 14.0116ZM10.3058 12.6393C10.3058 11.9672 10.0818 11.4444 9.63372 11.071C9.18564 10.679 8.62554 10.4829 7.95342 10.4829C7.2813 10.4829 6.73053 10.6696 6.30112 11.043C5.87171 11.3978 5.59166 11.9298 5.46097 12.6393H10.3058Z" fill="black"/>
<path d="M15.4306 14.1796C15.4306 12.5553 15.7666 11.1364 16.4387 9.92282C17.1109 8.70927 18.0444 7.77577 19.2392 7.12232C20.4528 6.46888 21.8344 6.14215 23.384 6.14215C25.3817 6.14215 27.062 6.69292 28.4249 7.79445C29.7878 8.8773 30.6653 10.3989 31.0573 12.3593H25.2323C24.8963 11.3324 24.2428 10.819 23.272 10.819C22.5812 10.819 22.0304 11.1084 21.6197 11.6871C21.2276 12.2472 21.0316 13.0781 21.0316 14.1796C21.0316 15.2811 21.2276 16.1213 21.6197 16.7C22.0304 17.2788 22.5812 17.5682 23.272 17.5682C24.2615 17.5682 24.9149 17.0548 25.2323 16.0279H31.0573C30.6653 17.9696 29.7878 19.4912 28.4249 20.5927C27.062 21.6943 25.3817 22.245 23.384 22.245C21.8344 22.245 20.4528 21.9183 19.2392 21.2648C18.0444 20.6114 17.1109 19.6779 16.4387 18.4643C15.7666 17.2508 15.4306 15.8225 15.4306 14.1796Z" fill="black"/>
<path d="M38.8205 22.245C37.2522 22.245 35.8426 21.9183 34.5917 21.2648C33.3595 20.6114 32.3886 19.6779 31.6792 18.4643C30.9697 17.2508 30.615 15.8225 30.615 14.1796C30.615 12.5553 30.9697 11.1364 31.6792 9.92282C32.4073 8.70927 33.3875 7.77577 34.6197 7.12232C35.8706 6.46888 37.2802 6.14215 38.8485 6.14215C40.4167 6.14215 41.817 6.46888 43.0492 7.12232C44.3001 7.77577 45.2803 8.70927 45.9897 9.92282C46.7179 11.1364 47.0819 12.5553 47.0819 14.1796C47.0819 15.8039 46.7179 17.2321 45.9897 18.4643C45.2803 19.6779 44.3001 20.6114 43.0492 21.2648C41.7983 21.9183 40.3887 22.245 38.8205 22.245ZM38.8205 17.4842C39.5859 17.4842 40.2207 17.2041 40.7248 16.644C41.2476 16.0653 41.5089 15.2438 41.5089 14.1796C41.5089 13.1154 41.2476 12.3032 40.7248 11.7431C40.2207 11.183 39.5953 10.903 38.8485 10.903C38.1017 10.903 37.4762 11.183 36.9721 11.7431C36.468 12.3032 36.216 13.1154 36.216 14.1796C36.216 15.2624 36.4587 16.0839 36.9441 16.644C37.4295 17.2041 38.055 17.4842 38.8205 17.4842Z" fill="black"/>
</g>
<path d="M47.3137 13.6171V9.6751L53.6635 0.619141H58.7562V9.52594H60.2904V13.6171H58.7562V15.961H53.9832V13.6171H47.3137ZM54.3667 6.0101L52.0654 9.52594H54.3667V6.0101Z" fill="#A6CE39"/>
</svg>

                                </div>
                            </li>
                            <li>
                                <div>
                                    <svg width="156" height="41" viewBox="0 0 156 41" fill="none" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd" clip-rule="evenodd" d="M18.2275 4.7453C18.2376 4.78729 18.2376 4.82928 18.2376 4.88177V4.87128C18.3085 3.78994 18.1364 2.63511 17.8428 1.62726C17.6605 1.04984 17.3264 0.556417 16.9316 0.0839875C21.8927 3.96841 21.7611 7.66386 19.8576 11.8002C21.7712 7.63237 21.9028 3.91592 16.8404 0C14.4004 10.8239 1.18749 11.3908 0.650879 22.8761C0.650879 31.0334 9.7632 33.931 11.373 40.0411C11.3123 39.7996 11.2617 39.5476 11.211 39.3062C9.4797 35.7577 8.67984 32.4192 8.71022 29.1227C8.71022 29.1017 8.70009 29.0912 8.68997 29.0702C8.68997 29.1332 8.68997 29.2067 8.68997 29.2697C6.92825 27.8629 5.02479 25.6687 5.02479 22.8131C5.02479 14.8658 17.377 10.8239 18.187 5.45919C18.1769 5.52218 18.1668 5.58517 18.1567 5.64816C18.187 5.46969 18.2073 5.29121 18.2174 5.11274C18.2275 5.07075 18.2275 5.02875 18.2376 4.98676L18.2275 5.04975C18.2376 4.94477 18.2376 4.85028 18.2275 4.7453ZM18.5414 14.3304C18.6123 14.2149 18.6831 14.0889 18.754 13.9734C18.6831 14.0994 18.6123 14.2149 18.5414 14.3304Z" fill="#7EAC00"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M18.1973 5.43824C18.2175 5.39624 18.2378 5.35425 18.258 5.30176C18.42 12.6822 8.36608 18.9077 8.69008 29.2697C6.92836 27.8629 5.0249 25.6687 5.0249 22.8132C5.0249 14.8658 17.3974 10.8239 18.1973 5.43824Z" fill="#BCFF78"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M18.2376 4.87133C18.8147 12.3987 8.49754 18.6243 8.68991 29.0702C8.70004 29.0912 8.71016 29.1017 8.71016 29.1227C8.67979 32.4192 9.47965 35.7577 11.211 39.3062C7.08007 19.4642 30.1849 10.446 16.9315 0.0840454C17.3264 0.556475 17.6605 1.0499 17.8427 1.62732C18.1363 2.63517 18.3085 3.78999 18.2376 4.87133ZM18.1566 5.64822C18.1971 5.42775 18.2275 5.20728 18.2376 4.98682C18.2275 5.02881 18.2275 5.0708 18.2173 5.1128C18.2072 5.29127 18.187 5.46975 18.1566 5.64822Z" fill="#A6CE39"/>
<g opacity="0.15">
<path d="M38.9833 23.1256C38.9833 23.5374 38.9566 23.9493 38.9031 24.3611H28.9762C29.0298 25.1848 29.2527 25.8025 29.6452 26.2144C30.0554 26.6083 30.5727 26.8053 31.1971 26.8053C32.0711 26.8053 32.6955 26.4113 33.0701 25.6235H38.6623C38.4304 26.662 37.9755 27.5931 37.2977 28.4168C36.6376 29.2226 35.7993 29.8582 34.7825 30.3238C33.7657 30.7894 32.6419 31.0221 31.4111 31.0221C29.9306 31.0221 28.6106 30.7088 27.4511 30.0821C26.3095 29.4554 25.4087 28.5601 24.7486 27.3962C24.1065 26.2323 23.7854 24.8625 23.7854 23.2867C23.7854 21.711 24.1065 20.3502 24.7486 19.2042C25.3908 18.0403 26.2827 17.145 27.4243 16.5183C28.5838 15.8916 29.9127 15.5782 31.4111 15.5782C32.8917 15.5782 34.2028 15.8826 35.3444 16.4914C36.486 17.1002 37.3779 17.9776 38.0201 19.1236C38.6623 20.2517 38.9833 21.5857 38.9833 23.1256ZM33.632 21.8095C33.632 21.1649 33.4179 20.6635 32.9898 20.3054C32.5617 19.9294 32.0265 19.7414 31.3844 19.7414C30.7422 19.7414 30.216 19.9204 29.8057 20.2785C29.3954 20.6188 29.1279 21.1291 29.003 21.8095H33.632Z" fill="black"/>
<path d="M40.2733 23.2867C40.2733 21.7289 40.5944 20.3681 41.2366 19.2042C41.8787 18.0403 42.7706 17.145 43.9123 16.5183C45.0717 15.8916 46.3917 15.5782 47.8723 15.5782C49.7809 15.5782 51.3864 16.1064 52.6885 17.1629C53.9907 18.2014 54.8291 19.6608 55.2037 21.5409H49.6382C49.3172 20.5561 48.6928 20.0637 47.7653 20.0637C47.1053 20.0637 46.579 20.3412 46.1866 20.8963C45.812 21.4335 45.6247 22.2303 45.6247 23.2867C45.6247 24.3432 45.812 25.149 46.1866 25.7041C46.579 26.2591 47.1053 26.5367 47.7653 26.5367C48.7107 26.5367 49.335 26.0443 49.6382 25.0594H55.2037C54.8291 26.9217 53.9907 28.381 52.6885 29.4375C51.3864 30.4939 49.7809 31.0221 47.8723 31.0221C46.3917 31.0221 45.0717 30.7088 43.9123 30.0821C42.7706 29.4554 41.8787 28.5601 41.2366 27.3962C40.5944 26.2323 40.2733 24.8625 40.2733 23.2867Z" fill="black"/>
<path d="M64.3658 31.0221C62.8675 31.0221 61.5207 30.7088 60.3255 30.0821C59.1482 29.4554 58.2207 28.5601 57.5428 27.3962C56.865 26.2323 56.5261 24.8625 56.5261 23.2867C56.5261 21.7289 56.865 20.3681 57.5428 19.2042C58.2385 18.0403 59.175 17.145 60.3523 16.5183C61.5474 15.8916 62.8942 15.5782 64.3926 15.5782C65.891 15.5782 67.2288 15.8916 68.4061 16.5183C69.6013 17.145 70.5378 18.0403 71.2156 19.2042C71.9113 20.3681 72.2591 21.7289 72.2591 23.2867C72.2591 24.8446 71.9113 26.2144 71.2156 27.3962C70.5378 28.5601 69.6013 29.4554 68.4061 30.0821C67.211 30.7088 65.8642 31.0221 64.3658 31.0221ZM64.3658 26.4561C65.0972 26.4561 65.7037 26.1875 66.1853 25.6503C66.6848 25.0953 66.9345 24.3074 66.9345 23.2867C66.9345 22.2661 66.6848 21.4872 66.1853 20.95C65.7037 20.4128 65.1061 20.1442 64.3926 20.1442C63.6791 20.1442 63.0815 20.4128 62.5999 20.95C62.1183 21.4872 61.8774 22.2661 61.8774 23.2867C61.8774 24.3253 62.1093 25.1132 62.5731 25.6503C63.0369 26.1875 63.6345 26.4561 64.3658 26.4561Z" fill="black"/>
<path d="M76.9347 31.049C76.0071 31.049 75.2579 30.7983 74.6871 30.2969C74.1341 29.7777 73.8577 29.1241 73.8577 28.3362C73.8577 27.5484 74.1341 26.8948 74.6871 26.3755C75.2579 25.8563 76.0071 25.5966 76.9347 25.5966C77.8444 25.5966 78.5758 25.8563 79.1288 26.3755C79.6996 26.8948 79.985 27.5484 79.985 28.3362C79.985 29.1062 79.6996 29.7508 79.1288 30.2701C78.5758 30.7894 77.8444 31.049 76.9347 31.049Z" fill="black"/>
<path d="M91.2973 26.3487V30.8341H89.023C85.1878 30.8341 83.2702 28.9271 83.2702 25.1132V20.1442H81.424V15.7662H83.2702V12.1134H88.5414V15.7662H91.2706V20.1442H88.5414V25.1937C88.5414 25.6056 88.6305 25.901 88.8089 26.0801C89.0051 26.2591 89.3262 26.3487 89.7722 26.3487H91.2973Z" fill="black"/>
<path d="M98.9471 18.4253C99.5357 17.5658 100.249 16.8854 101.088 16.384C101.926 15.8826 102.827 15.6319 103.79 15.6319V21.2455H102.318C101.177 21.2455 100.33 21.4693 99.7766 21.9169C99.2236 22.3646 98.9471 23.1435 98.9471 24.2537V30.8341H93.7027V15.7662H98.9471V18.4253Z" fill="black"/>
<path d="M104.814 23.2867C104.814 21.7289 105.09 20.3681 105.643 19.2042C106.214 18.0403 106.981 17.145 107.945 16.5183C108.926 15.8916 110.014 15.5782 111.209 15.5782C112.243 15.5782 113.135 15.7841 113.885 16.196C114.634 16.6078 115.213 17.1629 115.624 17.8612V15.7662H120.868V30.8341H115.624V28.7391C115.213 29.4375 114.625 29.9925 113.858 30.4044C113.109 30.8162 112.226 31.0221 111.209 31.0221C110.014 31.0221 108.926 30.7088 107.945 30.0821C106.981 29.4554 106.214 28.5601 105.643 27.3962C105.09 26.2144 104.814 24.8446 104.814 23.2867ZM115.624 23.2867C115.624 22.3198 115.356 21.5588 114.821 21.0037C114.304 20.4486 113.662 20.1711 112.895 20.1711C112.11 20.1711 111.459 20.4486 110.941 21.0037C110.424 21.5409 110.165 22.3019 110.165 23.2867C110.165 24.2537 110.424 25.0236 110.941 25.5966C111.459 26.1517 112.11 26.4292 112.895 26.4292C113.662 26.4292 114.304 26.1517 114.821 25.5966C115.356 25.0415 115.624 24.2716 115.624 23.2867Z" fill="black"/>
<path d="M123 23.2867C123 21.7289 123.321 20.3681 123.964 19.2042C124.606 18.0403 125.498 17.145 126.639 16.5183C127.799 15.8916 129.119 15.5782 130.599 15.5782C132.508 15.5782 134.113 16.1064 135.416 17.1629C136.718 18.2014 137.556 19.6608 137.931 21.5409H132.365C132.044 20.5561 131.42 20.0637 130.492 20.0637C129.832 20.0637 129.306 20.3412 128.914 20.8963C128.539 21.4335 128.352 22.2303 128.352 23.2867C128.352 24.3432 128.539 25.149 128.914 25.7041C129.306 26.2591 129.832 26.5367 130.492 26.5367C131.438 26.5367 132.062 26.0443 132.365 25.0594H137.931C137.556 26.9217 136.718 28.381 135.416 29.4375C134.113 30.4939 132.508 31.0221 130.599 31.0221C129.119 31.0221 127.799 30.7088 126.639 30.0821C125.498 29.4554 124.606 28.5601 123.964 27.3962C123.321 26.2323 123 24.8625 123 23.2867Z" fill="black"/>
<path d="M149.501 30.8341L145.354 24.6566V30.8341H140.109V10.9585H145.354V21.6752L149.501 15.7662H155.789L149.876 23.3405L155.896 30.8341H149.501Z" fill="black"/>
</g>
</svg>

                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                
            </div>
        </div>
    </footer>
    
    <!--a href="#" data-bs-toggle="modal" data-bs-target="#utilizator">model1</a>
    
    <a href="#" data-bs-toggle="modal" data-bs-target="#inscriere">inscriere</a>
    
    <a href="#" data-bs-toggle="modal" data-bs-target="#pachete">pachete</a>
    
    <a href="#" data-bs-toggle="modal" data-bs-target="#inscriere2">inscriere2</a>
    
    <a href="#" data-bs-toggle="modal" data-bs-target="#confirmare">Confirmare</a>
    
    <a href="#" data-bs-toggle="modal" data-bs-target="#doneaza">DoneazÄƒ</a>
    
    <a href="#" data-bs-toggle="modal" data-bs-target="#contact">Contact</a>
    
    <a href="#" data-bs-toggle="modal" data-bs-target="#desprenoi">Despre noi</a>
    
    <a href="#" data-bs-toggle="modal" data-bs-target="#imagem">image</a-->
    
    <!--models-->
    <div class="modal fade" id="utilizator" tabindex="-1" aria-labelledby="utilizatorModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">50 de arbori</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	&#206;nchide [x]</button>
          </div>
          <div class="modal-body">       
            <form id="registration-form">
            <div class="container">
                <div class="pop-content">
                
                    <div class="form-group row">
                        <div class="form-info-text">
                            <h6>Cum func?ioneaza:</h6>
                            <ul>
                                <li>
                                    <p>te Ã®nscrii, completÃ¢nd formularul de mai jos</p>
                                </li>
                                <li>
                                    <p>noi Ã®È›i trimitem puieÈ›ii (transportul Ã®l plateÈ™ti tu, Ã®n jur de 20 de lei)</p>
                                </li>
                                <li>
                                    <p>faci acÈ›iunea de plantare È™i ne trimiÈ›i poze (Ã®È›i vom trimite link-ul pe mail)</p>
                                </li>
                                <li>
                                    <p>pe parcursul anului, va trebui sa Ã®i mai vizitezi, pentru anumite operaÈ›iuni. Vom reveni cu mail la momentul potrivit. Ne trimiÈ›i È™i de acolo poze, sÄƒ ne mÃ¢ndrim cu tine</p>
                                </li>
                                <li>
                                    <p>anual ne trimiÈ›i poze, ca sÄƒ ne asigurÄƒm cÄƒ totul merge ok. ÃŽn anumite cazuri, s-ar putea sÄƒ ai nevoie de completÄƒri de puieÈ›i, dacÄƒ unii puieÈ›i nu s-au prins. </p>
                                </li>
                                <li>
                                    <p>Ã®n al È™aptelea an, puietul este deja mare È™i consideram acÈ›iunea una de succes.</p>
                                </li>
                            </ul>
                            <p>Ce parere ai? Te bagi la o treabÄƒ de lungÄƒ duratÄƒ?</p>
                        </div>
                        
                    </div>
                
                    <div class="form-group row">
                        <label for="numepre" class="col-sm-5 col-form-label">Nume, prenume</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control-plaintext input-normal" id="numepre" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                        <div class="col-sm-7">
                            <input type="email" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                        <div class="col-sm-7">
                            <input type="tel" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="datanasterii" class="col-sm-5 col-form-label">Sunt din</label>  
                        <div class="col-sm-7">
                        <div class="row">
                        <div class="col-sm-6">
                            <div class="special-input-wrap">
                                <select id="inputState" class="form-control input-normal">
                                    <option selected>Selecteaza</option>
                                    
                                </select>
                                <div class="svg-wrap-input">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"/>
                                    </svg>
                                </div> 
                            </div>
                        </div>
                    
                        <div class="col-sm-6">
                            <div class="special-input-wrap">
                                <select id="inputState" class="form-control input-normal">
                                    <option selected>Selecteaza</option>
                                
                                </select>
                                <div class="svg-wrap-input">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"/>
                                    </svg>
                                </div> 
                            </div>
                        </div>
                        </div>
                        </div>
                    </div>  
                    
                    <div class="form-group row">
                        <label for="datanasterii" class="col-sm-5 col-form-label">Locul unde Ã®i plantez</label>  
                        <div class="col-sm-7">
                        <div class="row">
                        <div class="col-sm-6">
                            <div class="special-input-wrap">
                                <input type="tel" class="form-control-plaintext input-normal place-cen text-center" id="adresaemail" value="" placeholder="Selecteaza"/>
                                <div class="svg-wrap-input">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M3.50001 11.6667H10.5C10.8208 11.6667 11.0833 11.9292 11.0833 12.25C11.0833 12.5708 10.8208 12.8333 10.5 12.8333H3.50001C3.17917 12.8333 2.91667 12.5708 2.91667 12.25C2.91667 11.9292 3.17917 11.6667 3.50001 11.6667ZM7.00001 4.08332C6.35834 4.08332 5.83334 4.60832 5.83334 5.24999C5.83334 5.89166 6.35834 6.41666 7.00001 6.41666C7.30942 6.41666 7.60617 6.29374 7.82496 6.07495C8.04376 5.85616 8.16667 5.55941 8.16667 5.24999C8.16667 4.94057 8.04376 4.64382 7.82496 4.42503C7.60617 4.20624 7.30942 4.08332 7.00001 4.08332ZM7.00001 1.16666C8.90751 1.16666 11.0833 2.60166 11.0833 5.33749C11.0833 7.07582 9.84084 8.90749 7.35584 10.815C7.14584 10.9783 6.85417 10.9783 6.64417 10.815C4.15917 8.90166 2.91667 7.07582 2.91667 5.33749C2.91667 2.60166 5.09251 1.16666 7.00001 1.16666Z" fill="#A6CE39"/>
                                    </svg>

                                </div> 
                            </div>
                        </div>
                    
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-sm-6">
                                    <input type="tel" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                                </div>
                                <div class="col-sm-6">
                                    <input type="tel" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                                </div>
                            </div>
                        </div>
                        </div>
                        </div>
                    </div>  
                    
                    <div class="form-group row">
                        <label for="datanasterii" class="col-sm-5 col-form-label"></label>  
                        <div class="col-sm-7">
                            <div class="form-info text-start">
                                <p>AtenÈ›ie: completarea acestui cÃ¢mp presupune cÄƒ vei</p>
                                <p>luna de la locul de pornire numarul de persoane specificat</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input class="form-check-input" type="checkbox" id="inlineFormCheck">
                            
                            <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">termenii È™i condiÈ›iile</a></span> acestei platforme
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input class="form-check-input" type="checkbox" id="inlineFormCheck">
                            
                            <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">termenii È™i condiÈ›iile</a></span> de participare la workshop-ul de plantare 
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input class="form-check-input" type="checkbox" id="inlineFormCheck">
                            
                            <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">contractul de voluntariat</a></span> 
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <div class="text-end">
                                <input class="form-submit" type="submit" value="Ma Ã®nscriu"/>
                            </div>
                        </div>
                    </div>
                    
                </div>
                </div>
                </form>
          </div>
        </div>
      </div>
    </div>
    
    
    <div class="modal fade" id="inscriere" tabindex="-1" aria-labelledby="inscriereModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">ÃŽnscriere pentru Movila Miresii, Braila</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	&#206;nchide [x]</button>
          </div>
          <div class="modal-body">       
            <form id="registration-form">
            <div class="container">
                <div class="pop-content">

                
                    <div class="form-group row">
                        <label for="numepre" class="col-sm-5 col-form-label">Nume, prenume</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control-plaintext input-normal" id="numepre" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                        <div class="col-sm-7">
                            <input type="email" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                        <div class="col-sm-7">
                            <input type="tel" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="datanasterii" class="col-sm-5 col-form-label">Sunt din</label>  
                        <div class="col-sm-7">
                        <div class="row">
                        <div class="col-sm-6">
                            <div class="special-input-wrap">
                                <select id="inputState" class="form-control input-normal">
                                    <option selected>Selecteaza</option>
                                    
                                </select>
                                <div class="svg-wrap-input">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"/>
                                    </svg>
                                </div> 
                            </div>
                        </div>
                    
                        <div class="col-sm-6">
                            <div class="special-input-wrap">
                                <select id="inputState" class="form-control input-normal">
                                    <option selected>Selecteaza</option>
                                
                                </select>
                                <div class="svg-wrap-input">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"/>
                                    </svg>
                                </div> 
                            </div>
                        </div>
                        </div>
                        </div>
                    </div>  
                    
                    <div class="form-group row">
                        <label for="datanasterii" class="col-sm-5 col-form-label">Am maÈ™ina È™i</label>  
                        <div class="col-sm-7">
                        <div class="row">
                        <div class="col-sm-4">
                            <div class="special-input-wrap">
                                <input type="tel" class="form-control-plaintext input-normal place-cen text-center" id="adresaemail" value=""/>
                                
                            </div>
                        </div>
                    
                        <div class="col-sm-8">
                            <h6 class="h6-s">locuri libere Ã®n ea</h6>
                        </div>
                        </div>
                        </div>
                    </div>  
                    
                    <div class="form-group row">
                        <label for="datanasterii" class="col-sm-5 col-form-label"></label>  
                        <div class="col-sm-7">
                            <div class="form-info text-start">
                                <p>Aten?ie: completarea acestui cÃ¢mp presupune cÄƒ vei</p>
                                <p>lua de la locul de pornire numarul de persoane specificat</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input class="form-check-input" type="checkbox" id="inlineFormCheck">
                            
                            <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">termenii È™i condiÈ›iile</a></span> acestei platforme
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input class="form-check-input" type="checkbox" id="inlineFormCheck">
                            
                            <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">termenii È™i condiÈ›iile</a></span> de participare la workshop-ul de plantare 
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input class="form-check-input" type="checkbox" id="inlineFormCheck">
                            
                            <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">contractul de voluntariat</a></span> 
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <div class="text-end">
                                <input class="form-submit" type="submit" value="Ma Ã®nscriu"/>
                            </div>
                        </div>
                    </div>
                    
                </div>
                </div>
                </form>
          </div>
        </div>
      </div>
    </div>
    
    
    <div class="modal fade" id="pachete" tabindex="-1" aria-labelledby="pacheteModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Contacteaza coordonator actiune</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	&#206;nchide [x]</button>
          </div>
          <div class="modal-body">       
            <form id="registration-form">
            <div class="container">
                <div class="pop-content">

                    
                    <div class="form-group row">
                        <div class="form-info-text">
                            <p>ÃŽÈ›i mulÈ›umim cÄƒ vrei sa susÈ›ii mediul. ÃŽÈ›i mulÈ›umim pentru ca vrei sa sprijini
                            proiectul nostru. Completeaza formularul de mai jos È™i vom lua legatura cu tine
                            Ã®n cel mai scurt timp pentru detalii.</p>
                        </div>
                        
                    </div>
                    
                    <div class="form-group row">
                        <label for="numepre" class="col-sm-5 col-form-label">Nume companie</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control-plaintext input-normal" id="numepre" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="numepre" class="col-sm-5 col-form-label">Persoana contact</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control-plaintext input-normal" id="numepre" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                        <div class="col-sm-7">
                            <input type="tel" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                        <div class="col-sm-7">
                            <input type="email" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Observa?ii</label>
                        <div class="col-sm-7">
                            <textarea class="input-normal input-textarea"></textarea>
                        </div>
                    </div>
                    
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input class="form-check-input" type="checkbox" id="inlineFormCheck">
                            
                            <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">termenii È™i condiÈ›iile</a></span> acestei platforme
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <div class="text-end">
                                <input class="form-submit" type="submit" value="MÄƒ Ã®nscriu"/>
                            </div>
                        </div>
                    </div>
                    
                </div>
                </div>
                </form>
          </div>
        </div>
      </div>
    </div>
    
    
    <div class="modal fade" id="inscriere2" tabindex="-1" aria-labelledby="inscriere2ModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">ÃŽnscriere magazin online</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	&#206;nchide [x]</button>
          </div>
          <div class="modal-body">       
            <form id="registration-form">
            <div class="container">
                <div class="pop-content">

                    
                    <div class="form-group row">
                        <div class="form-info-text">
                            <p>ÃŽÈ›i mulÈ›umim pentru dorinÈ›a ta de a susÈ›ine mediul. ÃŽÈ›i mulÈ›umim pentru cÄƒ vrei sa sprijini
                                proiectul nostru. CompleteazÄƒ formularul de mai jos È™i vom lua legatura cu tine
                                Ã®n cel mai scurt timp pentru detalii.</p>
                        </div>
                        
                    </div>
                    
                    <div class="form-group row">
                        <label for="numepre" class="col-sm-5 col-form-label">Link magazin</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control-plaintext input-normal" id="numepre" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="numepre" class="col-sm-5 col-form-label">Nume companie</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control-plaintext input-normal" id="numepre" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Persoana contact</label>
                        <div class="col-sm-7">
                            <input type="tel" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                        <div class="col-sm-7">
                            <input type="tel" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                        <div class="col-sm-7">
                            <input type="email" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">ObservaÈ›ii</label>
                        <div class="col-sm-7">
                            <textarea class="input-normal input-textarea"></textarea>
                        </div>
                    </div>
                    
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input class="form-check-input" type="checkbox" id="inlineFormCheck">
                            
                            <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">termenii È™i condiÈ›iile</a></span> acestei platforme
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <div class="text-end">
                                <input class="form-submit" type="submit" value="MÄƒ Ã®nscriu"/>
                            </div>
                        </div>
                    </div>
                    
                </div>
                </div>
                </form>
          </div>
        </div>
      </div>
    </div>
    
    
    <div class="modal fade" id="confirmare" tabindex="-1" aria-labelledby="confirmareModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">ÃŽnscriere magazin online</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	&#206;nchide [x]</button>
          </div>
          <div class="modal-body">       
            <form id="registration-form">
            <div class="container">
                <div class="pop-content">

                    
                    <div class="form-group row">
                        <div class="form-info-text">
                            <p>ÃŽÈ›i mulÈ›umim ca vrei sa susÈ›ii mediul. ÃŽÈ›i mul?umim pentru ca vrei sa sprijini
                                proiectul nostru. Completeaza formularul de mai jos È™i vom lua legatura cu tine
                                Ã®n cel mai scurt timp pentru detalii.</p>
                        </div>
                        
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <div class="text-center">
                                <input class="form-submit" type="submit" value="MÄƒ Ã®nscriu"/>
                            </div>
                        </div>
                    </div>
                    
                </div>
                </div>
                </form>
          </div>
        </div>
      </div>
    </div>
    
    <!--donate-->
    <div class="modal fade" id="doneaza" tabindex="-1" aria-labelledby="doneazaModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">DoneazÄƒ cel puÈ›in un arbore (2EUR) È™i ajutÄƒ la:</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	&#206;nchide [x]</button>
          </div>
          <div class="modal-body">       
            <form id="registration-form" method="POST">
            <div class="container">
                <div class="pop-content">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group row">
                                <div class="form-info-text donate-text">
                                    <h6>Cum funcÈ›ioneazÄƒ:</h6>
                                    <ul>
                                        <li>
                                            <p>dezvoltarea unui proiect ambitios</p>
                                        </li>
                                        <li>
                                            <p>ajuti la organizarea workshop-urilor de plantare</p>
                                        </li>
                                        <li>
                                            <p>ajuÈ›i la creÈ™terea conÈ™tiinÈ›ei legate de un mediu mai curat</p>
                                        </li>
                                     </ul>
                                     <p>PrimeÈ™ti din partea noastrÄƒ:</p>
                                     <ul>   
                                        <li>
                                            <p>diplomÄƒ de donator implicat Ã®n proiect (pe email), Ã®mpreunÄƒ 
cu ID-urile arborilor care urmeazÄƒ sÄƒ fie plantaÈ›i Ã®n numele
tÄƒu, È™i evident locaÈ›ia acestora.</p>
                                        </li>
                                        <li>
                                            <p>mulÈ›umirea noastrÄƒ È™i a societÄƒÈ›ii pentru implicarea ta</p>
                                        </li>
                                        <li>
                                            <p>sentimentul cÄƒ ai pus umÄƒrul la o acÈ›iune care conteazÄƒ</p>
                                        </li>
                                    </ul>
                                    <p style="margin-bottom: 20px;">Pentru virament bancar:</p>
                                    <div class="bank-add">
                                        <h6>AsociaÈ›ia CreÈ™tem RomÃ¢nia ÃŽmpreunÄƒ</h6>
                                        <p>str. CiucaÈ™ nr. 54, SÄƒcele</p>
                                        <p>CIF: 34521305</p>
                                        <p>RO14 BTRL RONC RT05 1252 4901</p>
                                        <p>Transilvania Brasov</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group row">
                                <label for="numepre" class="col-sm-4 col-form-label">Nume, prenume</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control-plaintext input-normal" name="name" id="numepre" value=""/>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="adresaemail" class="col-sm-4 col-form-label">Telefon</label>
                                <div class="col-sm-8">
                                    <input type="tel" class="form-control-plaintext input-normal" name="telefon" id="adresaemail" value=""/>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="adresaemail" class="col-sm-4 col-form-label">Email</label>
                                <div class="col-sm-8">
                                    <input type="email" class="form-control-plaintext input-normal" name="email" id="adresaemail" value=""/>
                                </div>
                            </div>
                            
                             <div class="form-group row">
                                <label for="adresaemail" class="col-sm-4 col-form-label">Vreau sÄƒ donez</label>
                                <div class="col-sm-8">
                                    <div class="radio-wrap">
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <label>
                                                    <input type="radio" name="donate-ammmount"/>
                                                    <span>20 lei</span>
                                                </label>
                                            </div>
                                            <div class="col-sm-3">
                                                <label>
                                                    <input type="radio" name="donate-ammmount"/>
                                                    <span>50 lei</span>
                                                </label>
                                            </div>
                                            <div class="col-sm-3">
                                                <label>
                                                    <input type="radio" name="donate-ammmount"/>
                                                    <span>100 lei</span>
                                                </label>
                                            </div>
                                            <div class="col-sm-3">
                                                <input type="text" class="form-control-plaintext input-normal" name="suma" id="numepre" value="" placeholder="AltÄƒ sumÄƒ"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label for="adresaemail" class="col-sm-4 col-form-label">Metoda de platÄƒ</label>
                                <div class="col-sm-8">
                                    <div class="radio-wrap plat">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <label>
                                                    <input type="radio" name="pay_mode" value="1"/>
                                                    <span class="money text-center" style="background-color: #FFFFFF;">
                                                        <svg width="20" height="25" viewBox="0 0 20 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.58821 23.3168L5.99045 20.6601L5.09442 20.6383H0.815704L3.78926 1.03336C3.79852 0.973994 3.82847 0.918884 3.8722 0.87968C3.91615 0.840476 3.97217 0.81897 4.03077 0.81897H11.2453C13.6406 0.81897 15.2935 1.33714 16.1564 2.36003C16.561 2.83989 16.8186 3.34148 16.9434 3.89325C17.0742 4.47235 17.0763 5.16413 16.9488 6.00803L16.9395 6.06941V6.61021L17.3441 6.84857C17.6847 7.03652 17.9555 7.25159 18.1632 7.49779C18.5092 7.9082 18.7331 8.42973 18.8277 9.04781C18.9255 9.68359 18.8932 10.4403 18.7331 11.297C18.5484 12.2823 18.2501 13.1405 17.847 13.8426C17.4764 14.4896 17.0041 15.0263 16.4433 15.4421C15.908 15.8373 15.272 16.1373 14.5528 16.3292C13.8559 16.5179 13.0613 16.6131 12.1898 16.6131H11.6284C11.227 16.6131 10.8371 16.7634 10.5309 17.0329C10.2239 17.308 10.021 17.6839 9.9587 18.095L9.91626 18.3343L9.20551 23.017L9.17341 23.1889C9.16479 23.2433 9.15014 23.2704 9.1286 23.2888C9.10942 23.3056 9.08185 23.3168 9.05492 23.3168H5.58821Z" fill="#28356A"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M17.7275 6.13184C17.7062 6.27499 17.6814 6.42127 17.6539 6.57159C16.7025 11.6511 13.4473 13.4059 9.29012 13.4059H7.17339C6.66494 13.4059 6.23642 13.7896 6.15736 14.3112L4.76667 23.4838C4.71518 23.8263 4.96897 24.1348 5.30118 24.1348H9.0555C9.49997 24.1348 9.87764 23.799 9.94766 23.3431L9.9845 23.1449L10.6914 18.4805L10.7368 18.2246C10.806 17.7672 11.1845 17.4311 11.629 17.4311H12.1904C15.8278 17.4311 18.6753 15.8957 19.5075 11.4519C19.8551 9.59569 19.6752 8.04567 18.7552 6.95557C18.4769 6.62693 18.1315 6.35407 17.7275 6.13184Z" fill="#298FC2"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7318 5.71927C16.5864 5.67514 16.4365 5.63527 16.2826 5.5992C16.128 5.56403 15.9696 5.53289 15.8065 5.50556C15.2358 5.40967 14.6104 5.3642 13.9405 5.3642H8.28579C8.1464 5.3642 8.01412 5.3969 7.89584 5.45605C7.63494 5.58643 7.44125 5.84316 7.39429 6.15746L6.19125 14.0803L6.15678 14.3112C6.23584 13.7897 6.66436 13.406 7.17281 13.406H9.28955C13.4468 13.406 16.7019 11.6503 17.6533 6.57168C17.6817 6.42136 17.7056 6.27508 17.727 6.13193C17.4863 5.99908 17.2256 5.8855 16.9449 5.78872C16.8755 5.76475 16.804 5.74168 16.7318 5.71927Z" fill="#22284F"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M7.39461 6.15751C7.44158 5.8432 7.63526 5.58647 7.89616 5.45699C8.0153 5.39762 8.14672 5.36491 8.28612 5.36491H13.9409C14.6107 5.36491 15.2361 5.41061 15.8068 5.5065C15.9699 5.5336 16.1283 5.56497 16.283 5.60014C16.4368 5.63598 16.5867 5.67608 16.7322 5.71999C16.8043 5.74239 16.8759 5.76569 16.9459 5.78877C17.2266 5.88554 17.4875 6.00002 17.7282 6.13197C18.0112 4.25488 17.7258 2.97682 16.7498 1.81952C15.6737 0.545273 13.7317 0 11.2465 0H4.03175C3.52416 0 3.09112 0.383752 3.0127 0.906175L0.00769052 20.7128C-0.0515565 21.1046 0.239077 21.4581 0.61912 21.4581H5.0732L7.39461 6.15751Z" fill="#28356A"/>
                                                        </svg>
                                                        <p>PayPal</p>
                                                    </span>
                                                </label>
                                            </div>
                                            <div class="col-sm-6">
                                                <label>
                                                       <input type="radio" name="pay_mode" value="2"/>
                                                    <span class="money text-center" style="background-color: #FFFFFF;">
                                                        <svg width="93" height="25" viewBox="0 0 93 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.8433 19.8519H7.08979L4.2751 8.7311C4.14151 8.21955 3.85784 7.7673 3.44058 7.55416C2.39926 7.01851 1.25179 6.59221 0 6.37721V5.94906H6.04664C6.88116 5.94906 7.50705 6.59221 7.61137 7.33915L9.07179 15.3609L12.8235 5.94906H16.4727L10.8433 19.8519ZM18.559 19.8519H15.0141L17.9331 5.94906H21.478L18.559 19.8519ZM26.0642 9.80056C26.1685 9.05176 26.7944 8.62361 27.5246 8.62361C28.6721 8.51611 29.9221 8.73111 30.9652 9.26491L31.5911 6.27157C30.548 5.84342 29.4005 5.62842 28.3592 5.62842C24.9186 5.62842 22.415 7.55416 22.415 10.2269C22.415 12.2601 24.1884 13.3277 25.4402 13.9708C26.7944 14.6121 27.316 15.0403 27.2117 15.6816C27.2117 16.6435 26.1685 17.0717 25.1272 17.0717C23.8754 17.0717 22.6237 16.751 21.478 16.2154L20.8521 19.2106C22.1039 19.7444 23.4582 19.9594 24.71 19.9594C28.5678 20.065 30.9652 18.1411 30.9652 15.2534C30.9652 11.617 26.0642 11.4038 26.0642 9.80056ZM43.3714 19.8519L40.5568 5.94906H37.5334C36.9075 5.94906 36.2816 6.37721 36.073 7.01851L30.8609 19.8519H34.5101L35.2385 17.8205H39.7222L40.1395 19.8519H43.3714ZM38.055 9.69306L39.0963 14.9328H36.1773L38.055 9.69306Z" fill="#172B85"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M72.3718 21.6323C70.214 23.4621 67.4151 24.5667 64.3566 24.5667C57.5323 24.5667 52 19.0672 52 12.2833C52 5.49944 57.5323 0 64.3566 0C67.4151 0 70.214 1.10458 72.3718 2.93433C74.5295 1.10458 77.3284 0 80.3869 0C87.2113 0 92.7435 5.49944 92.7435 12.2833C92.7435 19.0672 87.2113 24.5667 80.3869 24.5667C77.3284 24.5667 74.5295 23.4621 72.3718 21.6323Z" fill="#ED0006"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M72.3718 21.6324C75.0286 19.3794 76.7133 16.0269 76.7133 12.2833C76.7133 8.53974 75.0286 5.1873 72.3718 2.93431C74.5295 1.10457 77.3284 0 80.3869 0C87.2113 0 92.7435 5.49944 92.7435 12.2833C92.7435 19.0672 87.2113 24.5667 80.3869 24.5667C77.3284 24.5667 74.5295 23.4621 72.3718 21.6324Z" fill="#F9A000"/>
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M72.3718 21.6323C75.0286 19.3793 76.7133 16.0269 76.7133 12.2834C76.7133 8.53979 75.0286 5.18738 72.3718 2.93439C69.715 5.18738 68.0303 8.53979 68.0303 12.2834C68.0303 16.0269 69.715 19.3793 72.3718 21.6323Z" fill="#FF5E00"/>
                                                        </svg>
                                                        <p>Credit Card</p>
                                                    </span>
                                                </label>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label for="adresaemail" class="col-sm-4 col-form-label">ObservaÈ›ii</label>
                                <div class="col-sm-8">
                                    <textarea name="observatii" class="input-normal input-textarea"></textarea>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <div class="col-sm-4 col-12">
                                    
                                </div>
                                <div class="col-sm-8 col-12">
                                    <input class="form-check-input" type="checkbox" id="inlineFormCheck">
                                    
                                    <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">termenii È™i condiÈ›iile</a></span> de participare la workshop-ul de plantare 
                                    </label>
                                </div>
                            </div>
                            
                            
                            
                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <div class="text-end">
                                        <input class="form-submit" type="submit" name="doneaza" value="Ma Ã®nscriu"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                
                    
                    
                </div>
                </div>
                </form>
          </div>
        </div>
      </div>
    </div>
    
    <!--contact-->
    <div class="modal fade" id="contact" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Contact</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	&#206;nchide [x]</button>
          </div>
          <div class="modal-body">       
            <form id="registration-form">
            <div class="container">
                <div class="pop-content">
                
                    <div class="form-group row">
                        <div class="form-info-text donate-text">
                            
                            <div class="bank-add" style="margin-bottom: 20px;">
                                <h6>AsociaÈ›ia CreÈ™tem RomÃ¢nia ÃŽmpreunÄƒ</h6>
                                <p>str. CiucaÈ™ nr. 54, SÄƒcele, jud. BraÈ™ov, RomÃ¢nia</p>
                                <p>Tel: 0788 419 771</p>
                            </div>
                            <div class="bank-add" >                                
                                <p>Pentru a lua legÄƒtura cu noi, te rugÄƒm sÄƒ completezi formularul de mai jos.</p>
                                <p>Vom rÄƒspunde Ã®n maxim 24 de ore. ÃŽÈ›i mulÈ›umim!</p>
                            </div>
                        </div>
                    </div>
                
                    <div class="form-group row">
                        <label for="numepre" class="col-sm-5 col-form-label">Nume companie</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control-plaintext input-normal" id="numepre" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="numepre" class="col-sm-5 col-form-label">Persoana contact</label>
                        <div class="col-sm-7">
                            <input type="text" class="form-control-plaintext input-normal" id="numepre" value=""/>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                        <div class="col-sm-7">
                            <input type="tel" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                        <div class="col-sm-7">
                            <input type="email" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="adresaemail" class="col-sm-5 col-form-label">Mesaj</label>
                        <div class="col-sm-7">
                            <textarea class="input-normal input-textarea"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input class="form-check-input" type="checkbox" id="inlineFormCheck">
                            
                            <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">termenii È™i condiÈ›iile</a></span> acestei platforme
                            </label>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <div class="text-end">
                                <input class="form-submit" type="submit" value="Ma Ã®nscriu"/>
                            </div>
                        </div>
                    </div>
                    
                </div>
                </div>
                </form>
          </div>
        </div>
      </div>
    </div>
    
    
    <!--despre noi-->
    <div class="modal fade" id="desprenoi" tabindex="-1" aria-labelledby="desprenoiModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Despre Noi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	&#206;nchide [x]</button>
          </div>
          <div class="modal-body">       
            <form id="registration-form">
            <div class="container">
                <div class="pop-content">
                
                    <div class="form-group row">
                        <div class="form-info-text donate-text">
                            
                            <div class="bank-add" style="margin-bottom: 20px;">
                                
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse et viverra dui. Nullam non velit et lectus gravida fermentum. In augue libero, ullamcorper sagittis tincidunt at, tincidunt eu felis. Quisque ut elit sed augue interdum finibus. Donec venenatis pretium massa, sed commodo turpis interdum posuere. Fusce sed neque gravida, tincidunt elit sit amet, sodales felis. Sed sit amet diam ac risus volutpat viverra vitae pharetra nisi. Suspendisse lacinia blandit est, vel varius velit vehicula eu. Aenean nec fringilla lectus. Maecenas ornare mauris id porttitor consectetur. Etiam eget sollicitudin ligula. Phasellus at libero at nisl pretium tincidunt. In euismod malesuada dignissim. Duis quis sem sit amet sem consectetur luctus non a urna. Phasellus nulla dui, tristique eget lectus eget, rhoncus volutpat mi.</p>
                            </div>
                            <div class="bank-add" >                                
                                <p>Pellentesque et sapien maximus, tempor mi vel, placerat eros. Duis erat magna, pretium vel ipsum sed, vehicula lacinia lorem. Vestibulum eu pharetra lorem. Maecenas eu sapien justo. Fusce tempor quam quis semper gravida. Etiam in urna quam. Proin sed tristique lacus, eget pharetra quam. Nunc eget metus non sem consequat dignissim nec at tellus. Donec ac sapien fringilla, imperdiet lacus sed, bibendum ex. Sed sed lorem et nibh semper commodo nec id enim. Nulla fermentum felis ac urna tristique ultrices. Phasellus id congue magna, ut commodo felis. Proin in metus sit amet justo dignissim consectetur ut quis dolor. Aliquam sit amet vehicula odio. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas. Sed ut libero at dui tristique volutpat vitae id ante.</p>
                                
                            </div>
                        </div>
                    </div>
                    
                </div>
                </div>
                </form>
          </div>
        </div>
      </div>
    </div>
    
   <div class="modal fade" id="tandc" tabindex="-1" aria-labelledby="tandcModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title">Termeni și condiții</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text donate-text">
                                 <div class="bank-add" style="margin-bottom: 20px; font-size: 12px; color: gray;">
                                    <strong>TERMENI ȘI CONDIȚII PRIVIND ACCESAREA ȘI UTILIZAREA
                                    <br>
                                    <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">WWW.PLANTEAZAINROMANIA.RO</a></strong><br/><br/>
                                    <strong>1. Cine suntem și despre ce e vorba în prezentele Termeni si Conditii</strong><br><br>
                                    1.1. Prezentul document conține termenii și condițiile pentru prestarea de servicii online prin accesarea website-ului nostrum precum și prin implicarea, sub orice formă în proiectele Asociației Creștem Romănia Împreună.<br>
                                    1.2. Următorii termeni vor avea înţelesurile de mai jos, cu excepția cazului în care se prevede expres altfel:<br>
                                    <strong>"Creștem România Împreună" sau "Prestatorul" sau "Asociația"
                                    <br>
                                    </strong>Reprezintă ASOCIATIA CREȘTEM ROMÂNIA ÎMPREUNĂ, cu sediul în Mun. Săcele, str. Ciucaș nr. 54, jud. Brașov, CIF 34521305, și cont bancar deschis la Credit Europe Bank, reprezentată de Mihai Mihu. <br><br>
                                    "Activitate" Reprezintă activitatea oricărui vizitator al website-ului <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">www.plateazainromania.ro</a> precum și a celor care se implică în acțiunile Asociației, fie ca și membri ori ca și simpatizanți.  <br>
                                    "Cont" Reprezintă secțiunea din Platforma "RENAȘTE ROMÂNIA", accesibilă prin utilizarea, cu rol de identificare, a unei adrese de e-mail și a unei parole, care permite Utilizatorului identificarea acțiunilor și evenimentelor Asociației, gradul său de implicare social precum și recompensele/punctajul colectat.  <br>
                                    "Informaţiile Confidenţiale"  Reprezintă orice informație în legătură cu Utilizator sau Prestator, asociaţii şi afiliații acestora sau cu prezentele "Termeni și condiții" și pusă la dispoziția Utilizatorului sau/și vizitatorului în momentul accesării website-ului, în secțiunile specializate. De asemenea, Informațiile Confidențiale înseamnă orice fel de informație cuprinsă în cadrul Contului ce nu este de interes public.  <br>
                                    "Platforma" și "Aplicația"  Reprezintă oricare dintre site-ul web deținut de Asociație, având domeniul <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">www.plateazainromania.ro</a> și Aplicația "Renaște România" (<a href="https://play.google.com/store/apps/details?id=renasteromania.cri.qrcriapp" target="_blank">https://play.google.com/store/apps/details?id=renasteromania.cri.qrcriapp</a> pentru sistemul de operare Android și aplicația pe AppStore pentru sistemul de operare IOS) și utilizând logo-uri aparținând Asociației, prin intermediul căreia Asociația prezintă Serviciile oferite spre prestare, evenimentele pe care le organizează, iar Utilizatorii pot alege Produsele/Evenimentele pe care doresc să le susțină sau să participe. De asemenea, Platforma este folosită pentru procesarea și administrarea Conturilor, informării și procesăriid e plăți pentru donațiile on-line.<br>
                                    "Servicii" și "Evenimente"
                                    Reprezintă orice servicii, evenimente sau acțiuni organizate de asociație la care Utilizatorul poate participa sau susține.<br>
                                    "Specificații"
                                    Reprezintă orice detalii privind caracteristicile Serviciilor așa cum sunt precizate în descrierea disponibilă pe Platformă.<br>
                                    "Tranzacție" și "Comandă"
                                    Reprezintă operaţiunea de plată efectuată de către Utilizator, respectiv încasare de către Prestator, a unei sume de bani, cu titlul de donație sau achiziție de bunuri de pe Platformă ori intermediate de Platformă.
                                    <br>
                                    Utilizator
                                    Reprezintă persoana fizică ce accesează Platforma, chiar fără crearea unui Cont.
                                    <br>
                                    GDPR
                                    Reprezintă REGULAMENTUL (UE) 2016/679 AL PARLAMENTULUI EUROPEAN ȘI AL CONSILIULUI din 27 aprilie 2016 privind protecția persoanelor fizice în ceea ce privește prelucrarea datelor cu caracter personal și privind libera circulație a acestor date și de abrogare a Directivei 95/46/CE (Regulamentul general privind protecția datelor)<br><br>
                                    1.3. Prezentul document stabilește termenii şi condiţiile aplicabile raporturilor ce se nasc între Asociație şi fiecare Utilizator care utilizează Platforma, inclusive prin vizitarea acesteia.<br>
                                    1.4. Titlurile sunt incluse în acest document pentru convenienţă şi nu vor afecta interpretarea acestuia.<br>
                                    1.5. Asociația recomandă lecturarea cu atenţie de către toți Utilziatorii a prezentului document ce conține termenii și condițiile aplicabile prestării online a Serviciilor Asociației.<br>
                                    1.6. Aspectele privind confidențialitatea și prelucrarea datelor cu caracter personal legate de utilizarea, în orice formă, a Platformei sunt guvernate de politica de confidențialitate ("Politica de Confidențialitate"), care completează aceşti Termeni și Condiții. Vă rugăm să parcurgeţi în întregime <a href="https://planteazainromania.ro/#policy_modal">Politica de Confideţialitate</a>.<br>
                                    1.7. Utilizarea Platformei implică acceptarea expresă de către orice Utilizator a acestor termeni şi condiţii şi a Politicii de Confidenţialitate.<br>
                                    1.8. Prestatorul îşi rezervă dreptul să modifice oricând <strong>"Termenii și Condițiile"</strong>, iar forma actualizată a acestora va putea fi accesată de către Utilizatori pe Platformă în secțiunea "Termeni și condiții".<br>
                                    1.9. Acești Termeni şi Condiții aplicabile utilizării Platfomei sunt disponibile Utilizatorului pentru stocare şi reproducere.<br><br>
                                    <strong>2. Platforma - <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">www.plateazainromania.ro</a></strong><a href="https://www.plateazainromania.ro/" title="plateazainromania.ro"></a><br><br>
                                    2.1. Accesul la Platformă este permis oricărui potenţial Utilizator care acţionează cu un scop legitim şi care are intenţia de a susține, sub orice formă proiectele și activitățile Asociației, cu respectarea acestor <strong>"Termeni și Condiții"</strong>.<br>
                                    2.2. Este strict interzisă utilizarea abuzivă a Platformei. Reprezintă utilizare abuzivă orice fel de utilizare a Platformei într-un mod care contravine practicilor comerciale și uzuale corecte, a legislației în vigoare sau în orice alt mod care ar fi de natură să prejudicieze în orice fel Asociația sau afiliații acesteia. <br>
                                    2.3. Asociația îşi rezervă dreptul de a refuza accesul unor Utilziatori la o parte sau la toate funcțiile Platformei și de a restricționa procesarea și/sau livrarea unei cerințe dacă, în opinia rezonabilă a Asociației, există suspiciuni de fraudă din partea Utilizatorului, dacă acesta are un comportament care poate prejudicia interesele Asociației ori ale proiectelor acesteia sau ale afiliaților acesteia sau dacă acesta utilizează în mod abuziv Platforma.<br>
                                    2.4. Prestatorul își rezervă dreptul de refuza prestarea Serviciilor în scopuri ilicite și imorale. În acest sens în cazul în care Prestatorul consideră că solicitarea Serviciilor poate avea un scop imoral sau ilicit acesta va informa Utilizatorul despre refuzul de a accepta donațiile ori alte plăți și va returna contravaloarea acestora (dacă au fost achitate) fără costuri suplimentare.<br>
                                    2.5. Prestatorul va putea refuza prestarea Serviciilor și în cazul în care Utilizatorul abuzează de modul de completare a Serviciilor așa cum este explicat pe website și nu urmează instrucțiunile Prestatorului existente pe website cu privire la trimiterea informațiilor.<br>
                                    2.6. Utilizatorului îi este interzisă multiplicarea sau distribuirea în parte sau în tot a informațiilor confidențiale, pentru a fi folosit în afara scopului pentru care au fost colectate și prelucrate, fără acordul scris prealabil al Prestatorului.<br>
                                    2.7. Prin utilizarea Platformei, Utilizatorul acceptă şi este de acord cu forma de comunicare la distanţă (g., telefonic sau e-mail, dacă a completat aceste informații) prin care Prestatorul își derulează operațiunile.<br>
                                    2.8. Toate informațiile folosite pentru descrierea Serviciilor (inclusiv, dar fără a se limita la, imagini statice ori dinamice, text descriptiv, prezentări grafice ori video) nu impun nicio obligaţie Prestatorului, acestea având exclusiv rol de prezentare şi informare. Prestatorul va depune toate diligenţele rezonabile pentru a asigura corectitudinea informațiilor cu privire la informațiile comunicate, Servicii și Specificațiile acestora prezentate pe Platformă.<br>
                                    2.9. Dacă prețurile sau orice alte detalii în legătură cu Specificațiile Serviciilor au fost afișate eronat pe Platformă, din orice motiv, Prestatorul va informa prin e-mail Utilizatorul care a plasat o Comandă, în cel mai scurt timp în legătură cu o astfel de eroare.<br>
                                    2.10. Asociația poate publica pe Platformă informații despre Servicii și/sau promoții practicate de către acesta sau de către oricare alt terț cu care Asociația are încheiate contracte de parteneriat, într-o anumită perioadă de timp și în limita stocului disponibil.<br>
                                    2.11. Serviciile care fac obiectul prestării în cadrul unei promoţii sau campanii de orice tip se vor supune şi termenilor şi condiţiilor aplicabile respectivei campanii sau promoţii.<br>
                                    2.12. Orice promoții prezentate pe Platformă sunt valabile pe durata menționată.<br>
                                    2.13. Donațiile/plățile se consideră acceptată de către Asociație la momentul efectuării plății prin intermediul mijloacelor electronice de plată ( prin intermediul unui card de credit/debit sau prin intermediul unui transfer bancar, în acest din urmă caz comanda fiind considerată acceptată la momentul confirmării de către Prestator a debitării contului bancar de către Utilizator).<br>
                                    2.14. Pentru motive justificate (inclusiv, dar fără a se limita la suspiciunea de fraudă din partea Utilizatorului, neefectuarea plății sau imposibilitatea tehnică a Platformei de a furniza respectivele Servicii), Prestatorul își rezervă dreptul de a anula Comanda plasată de Utilizator. Într-o astfel de situaţie, Asociația va înştiinţa de îndată Utilizatorul cu privire la modificarea intervenită iar Utilizatorul va putea să accepte ori să refuze modificarea Comenzii (în situația în care modificarea este de ordin temporal sub aspectul livrării Serviciilor). În cazul în care Utilizatorul refuză, Comanda se consideră anulată, iar părţile vor fi repuse în situaţia anterioară emiterii Comenzii (inclusiv rambursarea de către Prestator a oricăror sume încasate, dacă este cazul) și fără ca Prestatorul să aibă vreo răspundere față de Utilizator.<br>
                                    2.15. Comanda este acceptată iar Contractul se consideră încheiat între Prestator și Utilizator, în momentul primirii de către Utilizator de la Prestator, prin intermediul poștei electronice și/sau SMS, a notificării privind efectuarea cu succes a plății Serviciilor. Plata Serviciilor se va putea face exclusiv conform instrucțiunilor afișate pe site, incluzând, dar fără a se limita la plata prin intermediul cardurilor online sau a transferului bancar (inclusive PayPal). Din Contract fac parte atât acești termeni şi condiţii cât şi orice înţelegeri ulterioare intervenite între Utilizator şi Prestator cu privire la o Comandă, indiferent dacă acestea sunt sau nu cuprinse într-un înscris electronic sau pe suport fizic (inclusiv, dar fără a se limita la, orice înțelegere între Asociație și Utilizator cu privire la Produsele/Serviciile/Evenimentele realizate de Asociație conform specificațiilor Utilizatorului).<br>
                                    2.16. Prestatorul pune la dispoziţia Utilizatorului o adresă de e-mail în secţiunea "Contact" din Platformă, pentru identificarea şi corectarea erorilor survenite cu ocazia introducerii datelor. Ca regulă, comunicarea cu Prestatorul se va realiza prin adresele menționate la secțiunea "Contact" din Platformă.<br>
                                    2.17. Prestatorul poate să adere oricând la coduri de conduită privind activitatea de furnizare online a Serviciilor urmând să aducă la cunoştinţa Clienţilor acest fapt şi să asigure posibilitatea Clienților de a consulta efectiv aceste coduri.</p>
                                    <strong><br>
                                    <br>
                                    3. Susținere financiară</strong>
                                    <br>
                                    <br>
                                    3.1. Utilizatorul poate efectua plăți prin intermediul Platformei, prin accesarea secțiunilor special (butonul "Donează" aflat la adresa <a href="https://planteazainromania.ro/#doneaza" title="donez pentru plateazainromania.ro">https://planteazainromania.ro/#doneaza</a>)<br>
                                    3.2. Utilizatorul ce deține un Cont în cadrul site-ului Renaște România, va putea identifica plățile effectuate prin intermediul Contului. Înregistrarea unui Cont se va putea face prin intermediul furnizării unei adrese electronice de e-mail și a unei parole aferente sau prin intermediul logării cu diferite tipuri de rețele sociale (incluzând, dar fără a se limita la Facebook, Linkedin, Google etc.).<br>
                                    3.3. Utilizatorul poate efectua plăți prin modalitățile indicate expres pe Platformă și care pot fi consultate de către Utilizator cel mai târziu la începutul procesului de transfer.<br>
                                    3.4. Prin finalizarea Comenzii, Utilizatorul confirmă că toate datele pe care le-a furnizat sunt corecte, complete și adevărate la data trasnmiterii plății.<br>
                                    3.5. Prin crearea unui Cont şi, după caz, finalizarea Comenzii, Utilizatorul consimte că Prestatorul poate să îl contacteze, prin orice mijloc disponibil, respectiv sistem automatizat de apel fără intervenție umană, fax, e-mail, în orice situație în care este necesară contactarea Utilizatorului.<br>
                                    3.6. Prestatorul poate anula Comanda plasată de către Utilizator, cu notificarea concomitentă sau ulterioară a Utilizatorului, și fără ca o astfel de anulare să atragă vreo răspundere a Asociației față de Utilizator, în următoarele cazuri:
                                    <ol type="a">
                                       <li>neacceptarea Tranzacției de către banca emitentă a cardului Utilizatorului, în cazul plății online;</li>
                                       <li>nvalidarea Tranzacției de către procesatorul de carduri agreat de Asociație, în cazul plății online;</li>
                                       <li>datele furnizate de către Utilizator cu ocazia accesării Platformei sunt incomplete sau incorecte;</li>
                                       <li>Prestatorul consideră în mod rezonabil că prin accesarea Platformei şi plasarea Comenzii Utilizatorul urmărește un scop ilicit sau poate cauza orice fel de prejudicii Asociației sau afiliaților acestuia;</li>
                                       <li>oricare dintre termenii şi condiţiile din prezentul document nu au fost respectate întocmai.</li>
                                    </ol>
                                    <strong>4. Tipuri de plăți. Produse. Servicii</strong><br>
                                    <br>
                                    4.1. Prin accesarea Platformei, Utilizatorul va putea susține financiar evenimentele/acțiunile și/sau activitățile Asociației, prin efectuarea de donații sau achiziționarea de produse proprii ale Asociației ori ale partenerilor acesteia.<br>
                                    4.2. Valoarea donației este stabilită de fiecare Utilizator. Pentru anumite evenimente/acțiuni, Asociația poate stabili valoarea minima a unei donații.<br>
                                    4.3. Dacă este cazul, Prestatorul va emite Utilizatorului documente justificative pentru plățile efectuate, obligația Utilizatorului fiind să furnizeze toate informațiile necesare conform legislației în vigoare pentru emiterea acestora de catre Prestator.<br>
                                    4.4. Conform legislației în vigoare din România, pentru plățile pentru care Prestatorul va accepta plata cu cardul bancar, acesta nu va solicita costuri suplimentare.<br>
                                    4.5. În cazul plăților online, Prestatorul nu este și nu poate fi ţinut responsabil pentru niciun alt cost suportat de Utilizator în plus față de preţul Serviciului achiziţionat incluzând, dar fără a se limita la, comisioane de transfer ori de conversie valutară aplicate de către banca emitentă a cardului Utilizatorului, în cazul în care moneda de emitere a cardului diferă de moneda în care se efectuează vânzarea.
                                    <strong><br>
                                    <br>
                                    5. Proprietatea intelectuală</strong>
                                    <br>
                                    <br>
                                    5.1. Denumirile comerciale, mărcile, drepturile de autor şi orice alte alte drepturi de proprietate intelectuală înregistrate sau în curs de înregistrare referitoare la Serviciile deținute sau utilizate de Asociație sunt și vor rămâne proprietatea exclusivă a Asociației Creștem România Împreună, sau după caz, a licenţiatorilor acesteia. Utilizatorul nu va avea niciun drept și nicio pretenţie cu privire la acestea.<br>
                                    5.2. Utilizatorul nu va acţiona în niciun fel care ar putea aduce atingere drepturilor prevăzute în art. 5.1 de mai sus. Utilizatorul se obligă să nu folosească în activitatea sa niciun semn sau denumire similară sau identică cu mărcile, denumirile comerciale ale Asociației etc., fie ca parte dintr-o denumire fie în orice alt mod., fără acordul prealabil al Asociației.<br>
                                    5.3. Toate informațiile disponibile pe Platformă (inclusiv, dar fără a se limita la, imagini, text, logo-uri, simboluri) care pot fi vizualizate sau accesate în orice mod prin utilizarea unui echipament electronic, conținutul e-mailurilor trimise Utilizatorului de către Prestator, orice informaţie comunicată Utilizatorului (inclusiv, dar fără a se limita la, date referitoare la Prestator, activitatea acestuia etc.) prin orice mijloc de către un reprezentant al Prestatorului sunt și rămân proprietatea exclusivă a Asociației. Utilizatorul poate copia, transfera și/sau utiliza astfel de date numai în scopuri personale sau în afara unei activități desfășurate cu titlu profesional și numai în cazul în care nu intră în conflict cu acești "Termeni și condiții".<br>
                                    5.4. Prestatorul va deține în mod exclusiv toate drepturile de proprietate intelectuală (inclusiv, dar fără a se limita la, drepturi de autor, drepturi asupra mărcilor, drepturi de design industrial) asupra tuturor elementelor prezente în cadrul Platoformei, a evenimentelor și acțiunilor organizate de Asociație precum și toate drepturile (inclusiv dar fără a se limita la dreptul de a folosi, modifica, dezvălui sau publica) asupra ideilor, conceptelor, know-how-ul, metodelor, soluțiilor, tehnicilor, proceselor și aptitudinile și adaptările serviciilor/acțiunilor și evenimentelor emise de Asociație, pe toată durata desfășurării activității sale.<br>
                                    5.5. Utilizatorul ia la cunoștință și acceptă că prin utilizarea Platformei, susținerea acțiunilor și evenimentelor Asociației, nu are loc niciun transfer al niciunui drept de proprietate intelectuală sau industrială cu privire la ideile, denumirile, design-ul, mărcile, conceptele, know-how-ul, metodele, soluțiile, tehnicile, scripturi-le, codurile, procesele, aptitudinile și adaptările conținute de platforme sau aferente Serviciilor.<br>
                                    5.6. Utilizatorului nu îi este permisă copierea, distribuirea, publicarea, transferul către terțe părți, modificarea si/sau altfel alterarea, utilizarea, legarea la, expunerea, includerea oricărui conținut în orice alt context decât cel original intenționat de Asociație, includerea oricărui conținut în afara celor editabile emise de Asociație, îndepărtarea însemnelor care semnifică dreptul de autor al Asociației, precum și participarea la transferul, vânzarea, distribuția unor materiale realizate prin reproducerea, modificarea sau afișarea Serviciilor, decât cu acordul scris expres al Asociației, oricare din acestea din urmă rezervându-și dreptul de a recupera orice fel de prejudiciu cauzat (direct, indirect, prezent și viitor).
                                    <strong><br>
                                    <br>
                                    6. Sesizări și reclamații</strong>
                                    <br>
                                    <br>
                                    6.1. Pentru sesizări sau reclamații legate de Serviciile, plățile ori alte evenimente/sesizări, Utilizatorul are la dispoziție formularul de contact disponibil pe Platformă.<br>
                                    6.2. Pentru sesizările privind Regulamentul general privind protecția datelor vă rugăm să ne contactați prin email pe adresa: <a href="mailto:emil.mailat@golegal.ro">emil.mailat@golegal.ro</a>.<br>
                                    6.3. Sesizările recepţionate vor fi soluționate în general în termen de 30 (treizeci) de zile calendaristice de la primirea lor.
                                    <br>
                                    <br>
                                    <strong>7. Publicitate</strong><br>
                                    <br>
                                    7.1. Utilizatorul îşi poate exprima consimţământul pentru a primi comunicări comerciale prin poşta electronică, permiţând Prestatorului și colaboratorilor săi să efectueze astfel de comunicări.<br>
                                    7.2. Utilizatorul poate oricând să revoce consimţământul privind astfel de comunicări comerciale prin:
                                    <ol type="a">
                                       <li>transmiterea unei solicitări în scris Asociației la adresa de e-mail din secţiunea "Contact" din Platformă; în acest caz, revocarea va produce efecte în cel mult 48 (patruzeci și opt) de ore de la inițierea procedurii;</li>
                                       <li>renunțarea la primirea Newslettere-lor, în orice moment, prin accesarea link-ului dedicat care se regăsește în cuprinsul oricărui Newsletter;</li>
                                       <li>bifarea optiunii de retragere a consimţământului în secţiunea dedicată de pe Platformă.</li>
                                    </ol>
                                    7.3. Newslettere-le Asociației sunt transmise prin intermediul partenerilor specializați și agreați de aceasta.<br>
                                    7.4. Renunțarea Utilziatorului la primirea Newslettere-lor nu implică renunțarea la acceptul dat pentru restul "Termenilor și condițiilor" privind accesarea și utilizarea platformelor Asociației.
                                    <strong><br>
                                    <br>
                                    8. Promovarea evenimentelor, acțiunilor și activiăților Asociației</strong>
                                    <br>
                                    <br>
                                    8.1. Toate activitățile asociației, independente sau alături de alți parteneri, sunt promovate prin intermediul Platformelor proprii precum și preponderant pe rețelele de socializare.<br>
                                    8.2. Acestea sunt considerate evenimente publice, cu acces liber pentru toate persoanele ce respectă prevederile legislative și care au un comportament civilizat.<br>
                                    8.3. Pe toată durata desfășurării acestor tip de acțiuni se vor efectua poze și filmări video ce vor fi promovate pe Platformele Asociației, partenerilor acesteia precum și pe rețelele de socializare, doar în scopul în care au fost colectate.<br>
                                    8.4. Informarea privind acest tip de prelucrare a datelor se consider efectuată în momentul înscrierii la eveniment.<br>
                                    8.5. Pentru fiecare eveniment, Asociația va emite regulile privind condițiile de fotografiere și înregistrare video a persoanelor prezente.
                                    <strong><br>
                                    <br>
                                    9. Prelucrarea datelor cu caracter personal</strong>
                                    <br>
                                    <br>
                                    9.1. Prin utilizarea Platformei, Utilizatorul întelege şi acceptă să transmită Asociației date cu caracter personal, aceste date urmând să facă obiectul prelucrării în conformitate cu şi pentru scopurile prevăzute în <strong><a href="https://planteazainromania.ro/#policy_modal">"Nota de informare"</a></strong>, care completează aceşti "Termeni și Condiții".<br>
                                    9.2. Prin accesarea website-ului <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">www.plateazainromania.ro</a> se colectează date si prin intermediul cookie-urilor. Mai multe detalii privind modul de colectare, stocare precum și posibilitățile de adminsitrare a acestora pot fi accesate prin "Politica de cookie".
                                    <br>
                                    <br>
                                    <strong>10. Confidențialitate</strong><br>
                                    <br>
                                    10.1. Atât Prestatorul cât și Utilizator se obligă și garantează să păstreze confidențialitatea Informațiilor Confidențiale, să prevină divulgarea acestora terților și să nu le folosească în alte scopuri decât cele avute în vedere prin prezentul Contract, cu excepția celor autorizate în prealabil în scris de către Prestator/Utilizator și sub rezerva termenilor și condițiilor impuse de aceasta.<br>
                                    10.2. Informațiile Confidențiale pot fi puse la comunicate fie în scris, în formă lizibilă vizual sau electronic, inclusiv prin fax sau prin alte forme electronice de transmitere sau oral, și pot fi marcate ca fiind confidențiale sau nu.<br>
                                    10.3. Următoarele informații nu sunt considerate ca fiind Informații Confidențiale:
                                    <ol type="i">
                                       <li>sunt sau au devenit publice (inclusiv, fără limitare la orice informații prezentate oricărei agenții guvernamentale și disponibile publicului) altfel decât în urma unei dezvăluiri de către Prestator cu încălcarea prezentei secțiunii;</li>
                                       <li>sunt puse la dispoziția Prestatorului pe baze neconfidențiale dintr-o sursă diferită de Utilizator, despre care Prestatorul consideră că nu îi este interzis să dezvăluie astfel de informații către Prestator;</li>
                                       <li>sunt cunoscute de Prestator înainte de a fi primite de la Utilizator fără nicio obligație de confidențialitate;</li>
                                       <li>sunt dezvoltate de Prestator independent de Informațiile Confidențiale dezvăluite de Utilizator.</li>
                                    </ol>
                                    10.4. Utilizatorul nu va dezvălui niciunui terț Informațiile Confidențiale primite de la Prestator, cu excepția informațiilor publice (de ex. Diploma de participare la evenimentele Asociației) și doar în condițiile arătate prin prezentele "Termeni și condiții" și cu excepția cazului în care este obligat conform legislației în vigoare. În cazul în care Utilizator va dezvălui Informațiile Confidențiale unei alte persoane (publice sau private) decât cele necesare pentru ducerea la îndeplinire a Serviciului contractat ori a unei obligații legale, Prestatorul își rezervă dreptul de a se îndrepta împotriva Utilizatorului pentru acoperirea oricăror prejudicii ar putea rezulta din această dezvăluire. 
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade" id="workshop" tabindex="-1" aria-labelledby="tandcModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title">Termeni și condiții workshop plantare</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text donate-text">
                                 <div class="bank-add" style="margin-bottom: 20px; font-size: 12px; color:gray;">
                                    <strong>1. PENTRU ACȚIUNE</strong><br/><br/>
                                    <ul>
                                       <li>Este important să fii îmbrăcat adecvat. Acest lucru înseamnă că ești echipat cu pantaloni lungi, bocanci, tricou cu mânecă lungă și hanorac, dacă vremea este răcoroasă. În pădure temperatura este mai scăzută, ia aminte!</li>
                                       <li>În mod obligatoriu trebuie să ai în dotare un rucsac. În el vei pune cele ce urmează a fi enumerate: hrană pentru o zi, mănuși de lucru, lucruri personale de care ai nevoie. (lista se continuă mai jos)</li>
                                       <li>Este de preferat să ai un tricou de schimb, poate și o căciulă sau șapcă, în funcție de vremea de afară</li>
                                       <li>Ia cu tine și o pelerină de ploaie, în caz că se scutură norii peste noi</li>
                                       <li>Pune și un bidon de apă de minim 1.5 litri și două-trei sandwich-uri, așa cum spuneam (din păcate anul acesta nu vom putea furniza apă și hrană voluntarilor)</li>
                                       <li>Un baton de ciocolată sau glucoză, fructe uscate sau proaspete, vor face minuni în scurta pauză pe care o vei avea</li>
                                       <li>Un pachet de șervețele este mai mult decât indicat ;)</li>
                                       <li>Mănușile protectoare sunt extrem de binevenite pentru cei care vor folosi fie sapa de munte sau lopata, și chiar pentru cei ce plantează puieții efectiv</li>
                                       <li>Dacă ai o sapă, o lopată sau un hârleț, ia-le cu tine. Nu știm câte vor fi și este mai bine să avem în plus decât în minus</li>
                                       <li>NU UITA SĂ IEI CU TINE multă voie bună și dorință de a face un lucru bun alături de prieteni. Împreună înverzim România!</li>
                                    </ul>
                                    <strong>2. SĂNĂTATE</strong><br/><br/>
                                    <ul>
                                       <li>Dacă ai probleme de sănătate (probleme cardiace sau altele care pot afecta capacitatea ta de muncă și rezistența la efort) este bine să te menajezi. Cel mai important este faptul că ți-ai dorit să fii alături de noi.</li>
                                       <li>Dacă în timpul acțiunii identifici o problemă de sănătate (sau de oboseală) la tine sau la colegul tău, oprește-te din muncă și adresează-te imediat șefului de pluton</li>
                                    </ul>
                                    <strong>3. COPII</strong><br/><br/>
                                    <ul>
                                       <li>Data fiind situatia actuala, nu putem accepta copii la workshop-urile din aceasta editie</li>
                                       <li>Exceptie face situatia in care, familia este in imposibilitate de a lasa copiii pe durata desfasurarii workshop-ului</li>
                                       <li>In aceste conditii, nu ne putem asuma nici o responsabilitate față de copiii ce vor participa la această acțiune. Întreaga responsabilitate aparține exclusiv părinților sau însoțitorilor acestora.</li>
                                       <li>Este important ca pe toată durata acțiunii copiii să stea în imediata vecinătate a părinților, aparținătorilor sau însoțitorilor</li>
                                       <li>Părinții vor prezenta și explica pe toată perioada acțiunii copiilor fiecare etapă a procesului de plantare, respectiv se vor implica activ în a identifica elemente din cadrul naturii ce vor fi prezentate copiilor. În fond și la urma urmei acesta este motivul pentru care ați venit cu cei mici, așa-i? </li>
                                    </ul>
                                    <strong>4. IMPORTANT!</strong><br/>
                                    Odată înscris pe platforma online, vei primi un QR code unic. Cu el te vei prezenta la acțiune la coordonatorul de acțiune. Acesta îți va scana QR code-ul, iar platforma îți va genera automat un număr de puncte de implicare socială, respectiv diploma de participare.
                                    <strong>5. Condiții de participare COVID - 19!</strong><br/><br/>
                                    <ol style="list-style-type: lower-alpha;">
                                       <li>Accesul la acțiune se va face exclusiv în baza înregistrării în prealabil pe site-ul planteazainromania.ro</li>
                                       <li>nu vom restrictiona accesul la acest eveniment niciunei persoane, intelegand prin acest lucru, faptul ca daca aveti simptome de orice tip, va vom ruga insistent sa stati acasa</li>
                                       <li>Pornim de                                        la premisa ca fiecare este                                        responsabil pentru propria                                        sanatate si pentru propriile                                        alegeri, cat si ca va face tot ce                                        crede ca este necesar pentru a-si                                        proteja colegii.</li>
                                       <li>Daca consideri ca ai nevoie, poti                                        sa iti aduci <strong>orice produs de                                          dezinfectie doresti </strong>pentru                                        a te dezinfecta pe <strong>maini </strong>sau                                        pentru a dezinfecta <strong>echipamentele </strong>folosite</li>
                                    </ol>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
               </div>
            </div>
            </form>
         </div>
      </div>
      </div>
      </div>
      <div class="modal fade" id="contract" tabindex="-1" aria-labelledby="tandcModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title">Contract</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text donate-text">
                                 <div class="bank-add" style="margin-bottom: 20px;">
                                    <div style="font-size: 12px; color:#B9B9B9;">
                                       <strong>Contract de VOLUNTARIAT conform legii 78/2014 privind reglementarea activităţii de voluntariat din România, încheiat valabil</strong><br/><br/>
                                       <strong>A. PARTILE CONTRACTANTE:</strong><br/><br/>
                                       Asociatia Creștem România Împreună, cu sediul în Săcele, str. Ciucaș nr. 54, jud. Brașov, CIF 34521305, si cont bancar deschis la Credit Europe Bank, reprezentata de Mihai Mihu, în calitate de președinte, numită în continuare Organizație gazdă sau ASOCIAȚIA, si VOLUNTARUL.<br/><br/>
                                       <strong>B. OBIECTUL CONTRACTULUI:</strong><br/><br/>
                                       Obiectul prezentului contract il constituie desfasurarea de catre voluntar a activitatilor prevazute in fisa postului, anexata, fara a obtine o contraprestatie materiala.<br/>
                                       <strong><br/>
                                       C. DREPTURILE SI OBLIGATIILE VOLUNTARULUI:</strong><br/><br/>
                                       <strong>Drepturi:</strong><br/>
                                       <ul>
                                          <li>de a fi tratat ca si coleg cu drepturi egale de catre intreg staful beneficiarului voluntariatului;</li>
                                          <li>de a participa activ la elaboarea si derularea programelor in considerarea carora se incheie prezentul contract;</li>
                                          <li>de a i se asigura un loc unde sa-si desfasoare activitatea si accesul la echipamentul si consumabilele necesare derularii activitatii;</li>
                                          <li>de a i se asigura de catre beneficiarul voluntariatului, protectia muncii, in functie de natura si de caracteristicile activitatii pe care o desfasoara;</li>
                                          <li>de a i se elibera de catre beneficiarul voluntariatului, certificatul nominal care atesta calitatea de voluntar;</li>
                                          <li>de a i se rambursa cheltuielile efectuate in timpul si in legatura cu activitatile desfasurate de voluntar si care fac obiectul prezentului contract, prestabilite de catre beneficiarul voluntariatului, conform procedurii interne a Asociației;</li>
                                          <li>de a beneficia de titluri onorifice, decoratii, premii, in conditiile legii;</li>
                                          <li>de a beneficia de dreptul la confidenţialitate şi protecţia datelor personale;</li>
                                       </ul>
                                       <strong>Obligatii:</strong><br/>
                                       <ul>
                                          <li>sa indeplineasca la timp sarcinile primite din partea beneficiarului voluntariatului;</li>
                                          <li>sa anunte din timp orice schimbare survenita in derularea programului (inclusiv intârzieri, absente, etc.);</li>
                                          <li>sa prezinte supervizorului rapoartele de activitate;</li>
                                          <li>sa pastreze confidentialitatea informatiilor la care are acces in cadrul activitatilor de voluntariat, inclusiv dupa incetarea activitatii;</li>
                                          <li>sa cunoasca misiunea si activitatile beneficiarului voluntariatului;</li>
                                          <li>sa ocroteasca bunurile pe care le foloseste in cadrul activitatii de voluntariat;</li>
                                          <li>sa aiba un comportament adecvat;</li>
                                          <li>sa cunoasca si sa respecte procedurile, politicile si regulamentele interne ale beneficiarului voluntariatului.</li>
                                       </ul>
                                       <br/>
                                       <strong>D. DREPTURILE SI OBLIGATIILE BENEFICIARULUI VOLUNTARIATULUI SI/SAU ALE ASOCIATIEI:</strong><br/><br/>
                                       <strong>Drepturi:</strong><br/>
                                       <ul>
                                          <li>de a exclude voluntarul din programele si proiectele in care desfasoara activitati de voluntariat, daca acesta nu respecta prevederile prezentului contract;</li>
                                          <li>de a detine toate drepturile asupra materialelor, rapoartelor, informatiilor, documentatiei si a altor materiale scrise, create, colectate sau/si produse de voluntar in perioada desfasurarii activitatilor care fac obiectul prezentului contract de voluntariat;</li>
                                          <li>de a verifica si a superviza activitatea voluntarului;</li>
                                          <li>de a cere voluntarului rapoarte de activitate;</li>
                                          <li>de a cere informatii si recomandari despre voluntar, altor persoane.</li>
                                       </ul>
                                       <strong>Obligatii:</strong><br/>
                                       <ul>
                                          <li>sa-l trateze pe voluntar ca si coleg cu drepturi egale;</li>
                                          <li>sa asigure voluntarului un loc unde sa-si desfasoare activitatea si accesul la echipamentul si consumabilele necesare derularii activitatii;</li>
                                          <li>sa asigure conditii legale de protectie a muncii in functie de natura si caracteristicile activitatilor desfasurate de voluntar;</li>
                                          <li>sa asigure voluntarul, in conditiile prevazute de lege, impotriva riscurilor de accident si de boala ce decurg din natura activitatilor desfasurate; in lipsa asigurarii, costul prestatiilor medicale se suporta integral de catre beneficiarul voluntariatului;</li>
                                          <li>sa ramburseze voluntarului cheltuielile efectuate de acesta in timpul si in legatura cu activitatile ce fac obiectul prezentului contract de voluntariat, prestabilite;</li>
                                          <li>sa elibereze voluntarului certificatul nominal care atesta calitatea de voluntar.</li>
                                       </ul>
                                       <br/>
                                       <strong>E. DURATA CONTRACTULUI:</strong><br/><br/>
                                       Prezentul contract se incheie pentru o perioada de 12 (doisprezece luni) , cu posibilitatea innoirii sale automate, daca nici una dintre parti nu solicita incetarea acestuia.<br>
                                       Programul si durata timpului de lucru sunt stabilite prin fisa postului, anexata.<br/><br/>
                                       <strong>F. RASPUNDEREA CONTRACTUALA:</strong><br/><br/>
                                       Neexecutarea sau executarea necorespunzatoare a obligatiilor asumate prin prezentul contract atrage raspunderea partii in culpa, fiind supusa regulilor prevazute de Codul Civil.<br/><br/>
                                       <strong>G. MODIFICAREA, COMPLETAREA, RENEGOCIEREA CONTRACTULUI:</strong><br/><br/>
                                       Modificarea sau completarea prezentului contract poate fi facuta prin acordul partilor, prin act aditional.<br>
                                       Daca pe parcursul executarii prezentului contract intervine, independent de vointa partilor, o situatie de natura sa ingreuneze executarea obligatiilor ce revin voluntarului, contractul va fi renegociat.<br>
                                       Renegocierea contractului de voluntariat se va face la cererea scrisa a uneia dintre parti, formulata in termen de 15 zile de la data la care a intervenit respectiva situatie.<br/><br/>
                                       <strong>H. INCETAREA CONTRACTULUI:</strong><br/><br/>
                                       Prezentului contract inceteaza in urmatoarele situatii:<br/>
                                       <ul>
                                          <li>la expirarea termenului pentru care este incheiat;</li>
                                          <li>prin acordul partilor;</li>
                                          <li>denuntarea unilaterala din initiativa uneia dintre parti, cu un preaviz de 15 zile, fara obligatia prezentarii motivelor;</li>
                                          <li>daca situatia descrisa in art.7 alin. (2) face imposibila executarea in continuare a contractului, acesta este reziliat de plin drept.</li>
                                       </ul>
                                       <br/>
                                       <strong>J. LITIGII:</strong><br/><br/>
                                       Litigiile izvorâte din incheierea, modificarea, executarea sau incetarea prezentului contract sunt de competenta instantelor judecatoresti, daca partile contractante nu le rezolva pe cale amiabila.<br>
                                       Prezentul contract s-a incheiat in doua exemplare, fiecare având aceeasi valoare juridica.<br/><br/>
                                       BENEFICIAR AL VOLUNTARIATULUI,             VOLUNTAR,
                                       FIŞA VOLUNTARULUI<br/><br/>
                                       Denumirea postului: VOLUNTAR PLANTEAZĂ ÎN ROMÂNIA / ASOCIAȚIA CREȘTEM ROMÂNIA ÎMPREUNĂ<br/><br/>
                                       Programul de voluntariat: participare la workshop-urile de plantare și/sau ecologizare Plantează în România<br/><br/>
                                       <strong> DESCRIEREA POSTULUI:</strong><br/>
                                       <strong>Scopul:</strong><br/>
                                       Participarea la workshop-urile de plantare si/sau ecologizare<br/>
                                       Responsabilități (se vor enumera în funcție de numărul total de sarcini presupus de post) plantarea unui numar de minim 5 puieti in ziua actiunii<br/><br/>
                                       <strong>RELAŢII DE SUBORDONARE ÎN CADRUL ACTIVITĂȚII DE VOLUNTARIAT</strong><br/>
                                       Se subordonează direct: coordonatorului de actiune sau judetean/al municipiului Bucuresti/Ilfov<br/><br/>
                                       <strong>CONDIŢII DE DESFĂȘURARE A ACTIVITĂȚII DE VOLUNTARIAT</strong><br/>
                                       <strong>Programul/orarul:</strong> stabilit in functie de actiunea de voluntariat aleasa<br/>
                                       <strong>Locul de desfăşurare:</strong> pe teren, in zonele alocate<br/><br/>
                                       <strong>SPECIFICAREA POSTULUI</strong><br/>
                                       <strong>Cunoştinţe şi abilităţi necesare:</strong><br/>
                                       <ul>
                                          <li>proactivitate</li>
                                          <li>dinamism</li>
                                          <li>spirit de echipa</li>
                                       </ul>
                                       <strong>CONDIȚII DE PARTICIPARE</strong><br/>
                                       descrise pe pagina proiectului Plantează în România
                                       <strong><br>
                                       <br>
                                       DECLARAȚIE DE RENUNȚARE</strong><br/>
                                       Eu, Voluntarul declar că doresc să lucrez ca voluntar pentru Asociația Creștem România Împreună şi să mă angajez în activităţile ce ţin de natura activităţii de voluntariat. Înţeleg că activităţile s-ar putea să includă, fără a se limita la activități de plantare sau ecologizare, construcţia şi reabilitarea spațiilor care deservesc diverse comunități, sesiuni de training, organizarea de evenimente (tabere, conferinte, teambuilding), evenimente ce însumează toate proiectele asociației.<br/>
                                       Consimt în mod liber, voluntar şi fără a fi constrâns, să semnez această Declaraţie în următoarele condiţii:
                                       <ul>
                                          <li>
                                             <strong>Renunţare.</strong> Voluntarul declară că renunţă la orice pretenţie împotriva Asociației şi succesorilor acestuia în legătură cu orice dispută, controversă sau pretenţie, materială sau nu, care ar putea rezulta din sau în legătură cu Activităţile efectuate.<br>
                                             Voluntarul înţelege şi recunoaşte că această Declaraţie eliberează Asociația Creștem România Împreună de orice pretenţie pe care o poate avea faţă de Asociația Creștem România Împreună cu privire la orice vătămări corporale, personale, boală, moarte sau daune aduse proprietăţii care pot sa apară în urma Activităţilor efectuate. Voluntarul înţelege şi este de acord că Asociația Creștem România Împreună  nu îşi asumă nici o responsabilitate sau obligaţie de a asigura asistenţa financiară sau alt tip de asistenţă Voluntarului, incluzând, dar fără a se limita la, asigurare medicală, de sănătate sau invaliditate, suportarea cheltuielilor de spitalizare sau recuperare, în caz de rănire sau boală.
                                          </li>
                                          <li><strong>Tratamentul medical.</strong> Voluntarul, prin prezenta, eliberează Asociația Creștem România Împreună de la orice revendicare de orice fel care apare sau ar putea să apară în viitor din cauza acordării primului ajutor, tratament sau serviciu medical în legătură cu activităţile efectuate de Voluntar cu Asociația Creștem România Împreună sau în legătură cu decizia oricărui reprezentant sau agent al Asociația Creștem România Împreună de exercitare a puterii de a consimte cu privire la tratamentul medical sau dentar în măsura în care această putere poate fi acordată şi autorizată.</li>
                                          <li><strong>Asumarea riscului.</strong> Voluntarul înţelege că Activităţile pot să includă sarcini ce pot fi periculoase, luând în calcul vârsta, experienţa şi cunoştinţele în domeniu.<br>
                                             Voluntarul, prin aceasta, îşi asumă în mod expres şi irevocabil riscul de rănire sau vătămare în cadrul activităţilor efectuate şi eliberează Asociația Creștem România Împreună de orice răspundere în caz de vătămare corporală, boală, deces sau distrugere a proprietăţii cauzate de efectuarea activităţilor.
                                          </li>
                                          <li><strong>Asigurare.</strong> Voluntarul înţelege, cu excepţia cazului în care s-a convenit altfel în scris de către Asociația Creștem România Împreună, că Asociația Creștem România Împreună nu suportă asigurarea de sănătate, medicală sau de invaliditate pentru nici un Voluntar.<br>
                                             Este recomandabil ca fiecare Voluntar să aibă propria asigurare medicală sau de sănătate.
                                          </li>
                                          <li><strong>Acord cu privire la folosirea imaginii.</strong> Prin aceasta, Voluntarul este de acord ca Asociația Creștem România Împreună să folosească materiale foto, video şi/sau audio realizate de către Asociația Creștem România Împreună sau de partenerii săi pe parcursul activităţilor efectuate de Voluntar în cadrul proiectelor. Prin prezenta, Asociația Creștem România Împreună declară şi garantează că aceste materiale foto, video şi/sau audio vor fi folosite doar în scopul realizării activităţii Asociația Creștem România Împreună şi nu vor fi comercializate sau transferate unor terţe părţi fără acordul expres, exprimat în scris al Voluntarului.<br>
                                             De asemenea, Asociația Creștem România Împreună declară şi garantează că va utiliza materiale foto, video sau audio cu respectarea legislaţiei în vigoare.
                                          </li>
                                       </ul>
                                       <br/>
                                       Voluntarul este de acord, în mod expres, că această Declaraţie va fi guvernată de şi va fi interpretată în conformitate cu legislaţia româneasca. Voluntarul este de acord ca în cazul în care una din clauzele sau prevederile acestei Declaraţii va fi considerată invalidă de instanţa competentă, nevalabilitatea clauzei sau prevederii respective nu va afecta celelalte prevederi ale Declaraţii, acestea continuând a fi aplicabile.<br/><br/>
                                       <strong><em>*Dacă ai orice fel de neclarități în legătură cu prevederile contractului de voluntariat și/sau a condițiilor de participare, te rugăm sa transmiți un e-mail cu solicitarea ta către departamentul nostru juridic: <a href="mailto:contact@cri.org.ro">contact@cri.org.ro</a></em></strong>
                                    </div>
                                 </div>
                                 <div class="bank-add" >
                                    <!-- aici mai poate intra text-->                               
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade" id="pandc" tabindex="-1" aria-labelledby="pandcModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title">Politica de confidențialitate</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text donate-text">
                                 <div class="bank-add" style="margin-bottom: 20px; font-size: 12px; color:gray;">
                                    <strong>NOTĂ DE INFORMARE<br>CU PRIVIRE LA PRELUCRAREA DATELOR CU CARACTER PERSONAL</strong>
                                    <strong><br>
                                    <br>
                                    Asociatia Creștem România Împreună, cu sediul în Mun. Săcele, str. Ciucaș nr. 54, jud. Brașov, CIF 34521305, si cont bancar deschis la Credit Europe Bank, reprezentata de Mihai Mihu, în calitate de președinte, email <a href="mailto:contact@cri.org.ro">contact@cri.org.ro</a></strong> vă informează prin prezenta despre prelucrarea datelor dumneavoastră personale de către <strong>Asociatia Creștem România Împreună</strong> și drepturile pe care le aveți în conformitate cu REGULAMENTUL (UE) 2016/679 al Parlamentului European și al Consiliului din 27 aprilie 2016 (denumit în continuare GDPR) și legislația națională privind protecția și securitatea datelor personale, în vigoare.<br/><Br/>
                                    Ne propunem să protejăm datele dumneavoastră și să fim transparenți cu privire la categoriile de date prelucrate. <strong>Asociatia Creștem România Împreună</strong> înțelege obligațiile care îi revin față de dumneavoastră ca persoană vizată și dorește să vă ajute să înțelegeți cum și de ce prelucrăm datele dumneavoastră.<br/><br/>
                                    Această notă de informare are scopul de a vă explica modul în care are loc prelucrarea datelor dumneavoastră cu caracter personal și modul în care ne asigurăm că aceste date sunt prelucrate responsabil și în conformitate cu legislația privind protecția datelor cu caracter personal care este aplicabilă.<br/><br/>
                                    Deoarece legislația în acest domeniu se schimbă rapid și noi vom revizui această notificare în acord cu noile reglementări.
                                    <br/><br/>
                                    CINE SUNTEM<br/>
                                    <strong>Asociația "Creștem România Împreună"</strong> a apărut ca o necesitate în viață societății românești având ca principal scop  promovarea și susținerea drepturilor și intereselor sociale, culturale, economice și profesionale ale românilor aflați în România sau în afara țării.  Credem în România și în capacitatea noastră de a deveni mai buni. Pentru că valorile în care credem sunt <strong>Integritatea, Responsabilitatea și Implicarea socială</strong>, echipa noastră își propune să restabilească o stare de normalitate în comunitățile în care activează, prin proiectele pe care și le propune.
                                    <br/><br/>Ne implicăm în schimbarea României prin următoarele proiecte:
                                    <ul>
                                       <li>Plantează în România</li>
                                       <li>Vene vii</li>
                                       <li>Cucuieții maraton</li>
                                       <li>Ora verde</li>
                                       <li>Adoptă un țăran</li>
                                       <li>Mall țărănesc</li>
                                       <li>Agapa cu meșteșug</li>
                                       <li>Iromânia.eu</li>
                                       <li>Renaște România</li>
                                       <li>Aproapele meu</li>
                                    </ul>
                                    În funcție de fiecare proiect, suntem nevoiți să prelucrăm datele dumneavoastră cu caracter personal, necesare desfășurării activității.
                                    <br/><br/>
                                    CE DATE CU CARACTER PERSONAL PRELUCRĂM<br/><br/>
                                    Pentru desfășurarea serviciilor asociației, pentru respectarea prevederilor legale dar și pentru organizarea eficientă a  activității noastre, prelucrăm următoarele categorii de date cu caracter personal:<br/>
                                    <strong>Detalii personale și date de contact</strong>, cum ar ﬁ: nume; prenume, adresă de domiciliu / reşedinţă; număr de telefon mobil/ﬁx; adresă de email, user name rețele socializare.<br/>
                                    <strong>Detalii de plată</strong>, cum ar ﬁ: adresă de facturare; numărul contului bancar sau al cardului bancar/ cod IBAN; numele şi prenumele titularului contului bancar sau al cardului bancar (poate ﬁ altul decât dumneavoastră dacă altcineva a efectuat plata unei facturi  sau  donații în numele și pentru dumneavoastră); data de la care cardul bancar este valabil; data expirării cardului bancar; date financiare specifice în funcție de modul de plată (PayPal, Revolut, transfer bancar etc.).<br/>
                                    <strong>Detalii profesionale</strong>, cum ar ﬁ: angajator; poziţie; studii.<br/>
                                    <strong>Opinii şi viziuni (pot include date sensibile)</strong>, cum ar ﬁ: orice opinii şi viziuni pe care ni le transmiteţi sau orice opinii şi viziuni pe care le postaţi public despre noi pe reţelele de socializare (social media) sau pe care le faceţi cunoscute pe alte canale publice.<br/>
                                    <strong>Date referitoare la achiziții și interacțiunea cu noi</strong>, cum ar ﬁ: evidențe ale interacţiunilor dumneavoastră cu noi; detalii referitoare la istoricul achiziţiilor dumneavoastră de la noi.
                                    <br/><br/>
                                    SURSA DATELOR CU CARACTER PERSONAL<br/><br/>
                                    În principal, informațiile pe care le procesăm provin direct de la dumneavoastră în momentul în care accesați unul din site-urile noastre, deveniți membru sau simpatizant, sub orice formă a activității noastre. Vom solicita doar informațiile strict necesare asigurării cadrului legal obligatoriu în astfel de situații, precum și informații ce țin de proiectele noastre, organizarea și desfășurarea activității.<br/><br/>
                                    Există cazuri când informațiile provin de la partenerii noștri. În acest caz, ne rezumăm la prelucrarea datelor de contact și datelor personale strict necesare desfășurării activității, pentru a vă facilita accesul în cele mai bune condiții la serviciile și proiectele <strong>Asociației Creștem România Împreună</strong>.<br/><br/>
                                    Indiferent de sursa de unde provin datele cu caracter personal, ele vor fi procesate cu maximă confidențialitate și cu asigurarea securității acestora.
                                    <br/><br/>
                                    TEMEIURILE PE BAZA CĂRORA PRELUCRĂM DATELE DUMNEAVOASTRĂ<br/><br/>
                                    Datele cu caracter personal prelucrate le catalogăm în date sensibile și alte date.<br/><br/>
                                    <strong>Datele cu caracter personal sensibile sunt cele referitoare la datele cu caracter medical (stare de sanitate, afecțiuni etc.).</strong><br/><br/>
                                    <strong>Asociația Creștem România Împreună</strong> nu prelucrează în general date cu caracter personal sensibile, cu excepția proiectelor specifice (de ex. <strong><a href="https://www.venevii.ro/" title="Vene vii" target="_blank">Vene vii</a></strong>) sau a altor proiecte speciale, în care prelucrarea datelor este strict necesară desfășurării acestora.<br/><br/>
                                    În cazul în care suntem nevoiți să efectuăm această prelucrare, vom avea grijă să informăm în prealabil persoanele vizate și, în cazul în care prelucrarea nu se desfășoară în baza unui interes public, vital sau legal, să obținem în prealabil consimțământul expres pentru această prelucrare.<br/><br/>
                                    <strong>Temeiurile pentru care prelucrăm datele dumneavoastră cu caracter personal (altele decât datele sensibile)</strong><br/><br/>
                                    Prelucrăm datele dumneavoastră cu caracter personal, altele decât datele sensibile, prin prisma obligațiilor legale (de ex. datele personale necesare încheierea contractelor de voluntariat, redirecționarea cotei de 2% din impozit etc.), în baza interesului nostru legitim (de ex. organizarea membrilor și susținătorilor asociației într-un sistem de evidență pentru un contact facil) precum și în baza unui consimțământ expres al dumnevoastră (de ex. v-ati exprimat interesul în a participa la unul din evenimente, motiv pentru care veți primi informații specifice privind organizarea acestuia).<br/><br/>
                                    Putem prelucra datele dumneavoastră pentru îndeplinirea obligaţiilor noastre de arhivare, a obligaţiilor de a comunica unor autorităţi publice, la cerere, anumite informaţii sau a altor obligaţii legale.
                                    <br/><br/>
                                    SCOPURILE PENTRU CARE PRELUCRĂM DATE CU CARACTER PERSONAL REFERITOARE LA DVS.<br/><br/>
                                    Prelucrarea datelor cu carcater personal se realizează în următoarele scopuri:<br/>
                                    <strong>a) Desfășurarea activităților pentru care a fost înființată asociația, conform statului și a actului constitutiv.</strong><br/>
                                    Scopul <strong>Asociația Creștem România Împreună</strong> în principal constă în  promovarea și susținerea drepturilor și intereselor sociale, culturale, economice și profesionale ale românilor aflați în România sau în afara țării. Pentru realizarea acestuia am creat și susținut evenimente și proiecte ce necesită date cu caracter personal specifice. Pentru mai multe detalii privind scopul prelucrării precum și în ce mod prelucrăm aceste date, în funcție de eveniment/proiect, vă rugăm să accesați link-urile de mai jos:<br/>
                                    <ul>
                                       <li><a href="https://www.planteazainromania.ro/" title="Plantează în România" target="_blank">Plantează în România</a></li>
                                       <li><a href="https://www.venevii.ro/" title="Vene vii" target="_blank">Vene vii</a></li>
                                       <li><a href="https://cri.org.ro/c/cucuietii-maraton" title="Cucuieții maraton" target="_blank">Cucuieții maraton</a></li>
                                       <li><a href="https://cri.org.ro/c/ora-verde" title="Ora verde" target="_blank">Ora verde</a></li>
                                       <li><a href="https://www.adoptauntaran.ro/" title="Adoptă un țăran" target="_blank">Adoptă un țăran</a></li>
                                       <li><a href="https://www.malltaranesc.ro/" title="Mall țărănesc" target="_blank">Mall țărănesc</a></li>
                                       <li><a href="https://cri.org.ro/c/agapa-cu-mestesug" title="Agapa cu meșteșug" target="_blank">Agapa cu meșteșug</a></li>
                                       <li><a href="https://cri.org.ro/c/iromaniaeu" title="Iromânia.eu" target="_blank">Iromânia.eu</a></li>
                                       <li><a href="https://cri.org.ro/c/renaste-romania" title="Renaște România" target="_blank">Renaște România</a></li>
                                       <li><a href="https://cri.org.ro/c/aproapele-meu" title="Aproapele meu" target="_blank">Aproapele meu</a></li>
                                    </ul>
                                    <strong>b) Comunicări de marketing</strong><br/>
                                    Comunicarea cu dumneavoastră prin orice mijloace (de exemplu, email, telefon mobil sau ﬁx, mesaje telefonice (SMS-uri), poştă, mesaje transmise pe platformele de socializare sau în persoană) noutăţi privind activitățile  disponibile, abonare la newsletter sau furnizarea alte informaţii care v-ar putea interesa. <br/><br/>
                                    <strong>c) Îndeplinirea obligaţiilor noastre legale</strong><br/>
                                    Îndeplinirea obligaţiilor noastre legale cu privire la arhivare, contabilitate, securitate, ţinerea evidenţelor și a altor obligații pe care legislația ni le impune.<br/><br/>
                                    <strong>d) Gestiunea ﬁnanciară</strong><br/>
                                    Eliberarea bonurilor, a facturilor şi a chitanţelor către dumneavoastră; primirea plăţilor de la dumneavoastră inclusiv înregistrarea plăților efectuate de altă persoană în numele dumneavoastră; recuperarea debitelor (inclusiv prin intermediul companiilor specializate în recuperarea de creanţe); transmiterea de notiﬁcări și corespondență comercială, elaborarea de rapoarte ﬁnanciare/ operaţionale, a rapoartelor de activitate şi emiterea situaţiilor ﬁnanciare/ cu privire la contracte.<br/><br/>
                                    <strong>e) Soluţionarea disputelor</strong><br/>
                                    Formularea de cereri şi de apărări înaintea autorităţilor publice şi a altor entităţi care soluţionează dispute ce vă privesc direct sau în care sunteți parte.<br/><br/>
                                    <strong>f) Customer care</strong><br/>
                                    Realizarea de sondaje şi adresarea de întrebări cu scopul de a obţine opinia dumneavoastră cu privire la serviciile noastre având scopul de a îmbunătății produsele, campaniile și serviciile noastre - identiﬁcarea potenţialelor probleme cu privire la serviciile noastre existente în vederea îmbunătățirii acestora (inclusiv prin realizarea de audituri); testarea îmbunătăţirilor realizate asupra serviciilor noastre sau a noilor noastre servicii; soluţionarea sesizărilor dumneavoastră.<br/><br/>
                                    <strong>g) Imagini foto/video</strong><br/>
                                    Acestea sunt realizate în cadrul evenimentelor asociației,  precum și pozele/filmările realizate de participanți, promovate pe rețelele sociale, website-uri sau alte platforme de promovare, <strong>cu scopul de a promova activitatea asociației</strong>.<br/><br/>
                                    <strong>Evenimentele noastre sunt evenimente publice, iar utilizarea acestor imagini (foto/video) sunt necesare promovării, in spiritul caracterului non-profit al asociației.</strong> <br/><br/>
                                    CUI VOM DIVULGA DATELE DUMNEAVOASTRĂ<br/><br/>
                                    Ca regulă, nu divulgăm datele dumneavoastră către alte companii, organizaţii sau persoane din orice ţară (inclusiv România).<br/>
                                    În cazul în care suntem nevoiți să divulgăm aceste date, categoriile identificate de destinatari sunt:<br/>
                                    <strong>Angajatorul dumneavoastră</strong> – în cazul unei convenții încheiate între noi și acesta, iar dumneavoastră sunteți beneficiarul serviciilor ori persoana desemntă pentru desfășurarea acesteia (de ex. alături de angajatorul dumneavoastră putem organiza un workshop specific de plantare a copacilor, la care participanții sunt doar angajații companiei).<br/>
                                    <strong>Autorități publice din orice domeniu</strong> – în acord cu legislația aplicabilă.<br/>
                                    <strong>Colaboratori – operatori asociați</strong> -  în vederea desfășurării unui contract comercial în care sunteți parte ori premergător acestuia (de ex. un partener comercial poate oferi reduceri la produsele sale participanților la un anumit eveniment organizat de Asociație).<br/>
                                    <strong>Colaboratori – operatori asociați</strong> -  în vederea desfășurării unui proiect comun alături de o altă asociație/ONG.<br/>
                                    <strong>Contabili, auditori, avocați și alți consultanți profesionali externi ai noștri</strong>, din România sau din străinătate – aceștia vor ﬁ obligați printr-o lege sau prin contractul încheiat cu noi să păstreze conﬁdențialitatea datelor dumneavoastră.<br/>
                                    <strong>Persoane ﬁzice sau juridice care acționează ca persoane împuternicite pentru noi, în diverse domenii</strong> (de exemplu, servicii de plată, servicii de arhivare sau distrugere de documente etc.) de oriunde din lume, pe care îi vom obliga însă să respecte cerințele legislației care vă protejează drepturile – aceștia prestează anumite servicii pentru noi.<br/>
                                    <strong>Orice persoană, agenție sau instanță relevantă din România sau din alt stat</strong> – în măsura necesară pentru constatarea, exercitarea sau apărarea unui drept al nostru  în instanță.<br/>
                                    <strong>Partenerii noștri</strong>, cu care ne aﬂăm în relații contractuale – furnizori de servicii de marketing, SEO, design, etc.<br/><br/>
                                    Atunci când folosim o persoană ﬁzică sau juridică drept persoană împuternicită pentru prelucrarea datelor dumneavoastră cu caracter personal, ne vom asigura că aceasta a încheiat un act scris cu noi prin care își asumă, printre alte obligații pe care legislația protecției datelor cu caracter personal le prevede, obligațiile de a (i) prelucra datele cu caracter personal numai potrivit instrucțiunilor noastre scrise pe care i le-am furnizat în prealabil și de a (ii) implementa efectiv măsuri pentru protejarea conﬁdențialității și asigurarea securității datelor cu caracter personal. Ne vom asigura, de asemenea, că actul scris dintre noi și persoana împuternicită prevede pentru aceasta cel puțin toate celelalte obligații pe care le prevede legislația aplicabilă cu privire la protecția datelor cu caracter personal.
                                    <br/><br/>
                                    CUI ȘI ÎN CE CONDIȚII VOM TRANSFERA DATELE DVS. CĂTRE O ȚARĂ TERȚĂ SAU ORGANIZAȚIE INTERNAȚIONALĂ<br/><br/>
                                    În acest moment nu transferăm și nu intenționăm să transferăm datele dumneavoastră cu caracter personal sau o parte dintre aceastea către alte companii, organizaţii sau persoane din state terţe sau către organizaţii internaţionale.<br/>
                                    Dacă va ﬁ necesar să transferăm datele dumneavoastră către vreuna dintre destinațiile de mai sus, vă vom transmite în prealabil o nouă notă de informare cu privire la aceasta.
                                    <br/><br/>
                                    CÂT TIMP VOM STOCA DATELE DUMNEAVOASTRĂ<br/><br/>
                                    Vom stoca datele dumneavoastră pentru o perioadă cuprinsa intre 6 luni si 11 ani (în cazul documentelor contabile). Pentru stocarea datelor dumneavoastră (în format electronic), folosim serverele proprii sau ale altor companii specializate în arhivarea electronică.<br/>
                                    Cu excepția datelor pentru care legea impune un anumit termen de stocare (de ex. documentele contabile), datele cu caracter personal vor fi șterse din evidențele noastre în termende  3 ani de la data încetării colaborării. <br/>
                                    Datele cu caracter sensibil vor fi șterse sau anonimizate în termen de 30 de zile de la data încetării colaborării, sau de la momentul solicitării expres a acestui lucru (în cazul în care nu sunt prelucrate în baza unui temei legal iar7 legea impune un termen specific de păstrare).
                                    <br/><br/>
                                    SECURITATEA DATELOR DUMNEAVOASTRĂ<br/><br/>
                                    În vederea asigurării securității datelor cu caracater personal, în special referitoare la prelucrarea, stocarea,  accesul neautorizat şi de modiﬁcarea, divulgarea sau distrugerea neautorizata ale acestora am implementat următoarele măsuri tehnice și organizatorice:<br/>
                                    <strong>Politici dedicate.</strong> Adoptăm și ne revizuim practicile și politicile de prelucrare a datelor clienților noștri și ale altor persoane, inclusiv măsurile ﬁzice și electronice de securitate, pentru a ne proteja sistemele de acces neautorizat și alte posibile amenințări la securitatea acestora. Veriﬁcăm constant modul în care aplicăm propriile politici de protecţie a datelor cu caracter personal şi în care respectăm legislaţia protecţiei datelor.<br/>
                                    <strong>Minimizarea datelor.</strong> Ne-am asigurat că datele dumneavoastră cu caracter personal pe care le prelucrăm sunt limitate la cele care sunt necesare, adecvate și relevante pentru scopurile declarate în această notă.<br/>
                                    <strong>Restrângerea accesului la date.</strong> Restrângem cu strictețe accesul la datele cu caracter personal pe care le prelucrăm la angajații, colaboratorii și alte persoane strict determinate care au voie să le acceseze pentru a le putea prelucra pentru noi. Toate aceste companii și persoane ﬁzice sunt supuse unor obligații stricte de conﬁdențialitate și nu vom ezita să îi tragem la răspundere și să încetăm colaborarea cu ei în cazul în care nu tratează protecția datelor dumneavoastră și ale altor persoane cu maximă seriozitate.<br/>
                                    <strong>Asigurarea exactității datelor dumneavoastră.</strong> Este posibil ca din când în când să vă rugăm să conﬁrmaţi exactitatea și/sau actualitatea datelor cu caracter personal cu privire la datele dumneavoastră pe care le prelucrăm.<br/>
                                    <strong>Instruirea personalului.</strong> Ne instruim și testășm constant angajații și colaboratorii cu privire la legislația și cele mai bune practici în domeniul prelucrării datelor cu caracter personal.<br/>
                                    <strong>Anonimizarea datelor.</strong> Acolo unde este posibil și adecvat activității noastre, anonimizăm / pseudoanonimizam datele cu caracter personal pe care le prelucrăm, astfel încât să nu mai putem identiﬁca persoanele la care acestea se referă.<br/>
                                    <strong>Controlul furnizorilor noştri de servicii.</strong> Introducem în contractele cu cei care prelucrează pentru noi (persoane împuternicite) sau împreună cu noi (alţi operatori – operatori asociaţi) clauze pentru asigurarea protecţiei datelor  pe care le prelucrăm; această protecţie merge cel puţin până la minimul impus de legislaţie.<br><br/>
                                    <strong>Deși luăm toate măsurile rezonabile pentru a asigura securitatea datelor dumneavostră, nu putem garanta lipsa oricărei încălcări de securitate sau imposibilitatea  de  penetrare  a  sistemelor de  securitate. În cazul nefericit și puțin probabil în care o astfel de încălcare va surveni, vom urma procedurile legale pentru limitarea efectelor și informarea persoanelor vizate.</strong>
                                    <br/><br/>
                                    CARE SUNT DREPTURILE DUMNEAVOASTRĂ ȘI CUM LE PUTEȚI EXERCITA<br/><br/>
                                    Tratăm drepturile pe care le aveţi în legătură cu prelucrarea pe care o realizăm asupra datelor referitoare la dumneavoastră cu maximă seriozitate. Vom continua să luăm toate măsurile rezonabile pentru a ne asigura că acestea sunt respectate. 
                                    <hr>
                                    <br/>Aveți posibilitatea, în condițiile prevăzute de către GDPR, să exercitați următoarele drepturi:<br/>
                                    <div class="row justify-content-md-center mb-5">
                                       <div class="col-md-4 col-xs-4"><strong>Dreptul de a fi informat</strong></div>
                                       <div class="col-md-8 col-xs-8">Prezenta notificare de protecție a datelor furnizează informațiile pe care aveți dreptul să le primiți.</div>
                                       <div class="col-md-11 col-xs-11 border-top my-3 "></div>
                                       <div class="col-md-4 col-xs-4"><strong>Dreptul de acces la date</strong></div>
                                       <div class="col-md-8 col-xs-8">Vă rugăm să ne contactați daca doriți o confirmare că datele dumneavoastră sunt prelucrate și dacă doriți să vedeți cum gestionate.<br>
                                          Aveți dreptul să va exercitați acest drept oricând iar răspunsul este furnizat în termen de o lună de la data înregistrării cererii, cu excepția cazului în care cererea este nefondată, excesivă sau există indicii conform cărora va fi necesară o perioadă mai mare de timp pentru rezolvarea solicitării.<br>
                                          În cazul în care solicitările dumneavoastră devin excesive și au o frecvență ridicată, ne rezervăm dreptul de a putea solicita un tarif pentru emiterea informațiilor. Aveți dreptul de a efectua cereri privind modul de prelucrare a datelor dumneavoastră cu caracter personal, gratuit, cel puțin o dată pe an.
                                       </div>
                                       <div class="col-md-11 col-xs-11 border-top my-3 "></div>
                                       <div class="col-md-4 col-xs-4"><strong>Dreptul de rectificare</strong></div>
                                       <div class="col-md-8 col-xs-8">Vă rugăm să ne informați cu privire la orice dată pe care ați dori să o rectificăm și vom răspunde în termen de cel mult o lună de la data solicitării.<br>
                                          Vom transmite modificările oricăror terțe părți care trebuie să le schimbe și vă vom informa că acest lucru a fost făcut.
                                       </div>
                                       <div class="col-md-11 col-xs-11 border-top my-3 "></div>
                                       <div class="col-md-4 col-xs-4"><strong>Dreptul de ștergere</strong></div>
                                       <div class="col-md-8 col-xs-8">Puteți să vă exercitați dreptul de a șterge datele dvs. personale într-un număr de situații (de exemplu, dacă datele nu mai sunt necesare în raport cu scopul pentru care a fost creat sau vă retrageți consimțământul).<br>
                                          Unde este posibil se vor respecta toate aceste cereri, deși unele detalii fac parte din dosarele permanente ale cabinetului nostru,  care nu pot fi în mod rezonabil eliminate, conform legii.
                                       </div>
                                       <div class="col-md-11 col-xs-11 border-top my-3 "></div>
                                       <div class="col-md-4 col-xs-4"><strong>Dreptul la restricționarea prelucrării</strong></div>
                                       <div class="col-md-8 col-xs-8">Puteți să ne spuneți că putem păstra datele dvs., dar trebuie să oprim prelucrarea. Acest lucru se poate cere atunci când doriți să verificați corectitudinea datelor sau scopul procesării acestora, și doar în limitele impuse de lege.</div>
                                       <div class="col-md-11 col-xs-11 border-top my-3 "></div>
                                       <div class="col-md-4 col-xs-4"><strong>Dreptul la portabilitatea datelor</strong></div>
                                       <div class="col-md-8 col-xs-8">Datele dvs. se află înregistrate atât în format fizic cât și electronic, în baze de date prelucrate manual. Noi vom face tot ce se poate pentru a furniza informații într-un format portabil, în funcție și de posibilitățile societății.</div>
                                       <div class="col-md-11 col-xs-11 border-top my-3 "></div>
                                       <div class="col-md-4 col-xs-4"><strong>Dreptul de opoziție</strong></div>
                                       <div class="col-md-8 col-xs-8">Dacă putem, vom opri procesarea datelor dvs. dacă vă opuneți procesării bazate pe un interes legitim sau dacă în situația dumneavoastră personală apar situații care vă determină să vă exercitați acest drept (inclusiv profilarea).<br>
                                          Vom opri procesarea datelor dvs. dacă vă opuneți procesării în scopuri de cercetare și statistici.
                                       </div>
                                       <div class="col-md-11 col-xs-11 border-top my-3 "></div>
                                       <div class="col-md-4 col-xs-4"><strong>Dreptul de a nu face obiectul unei decizii bazate exclusiv pe prelucrare automată, inclusiv crearea
                                          de profiluri.
                                          </strong>
                                       </div>
                                       <div class="col-md-8 col-xs-8">Nu practicăm luarea deciziilor bazate pe prelucrarea automată a datelor, inclusiv crearea de profiluri.</div>
                                       <div class="col-md-11 col-xs-11 border-top my-3 "></div>
                                    </div>
                                    CE SE POATE ÎNTÂMPLA DACĂ NU NE FURNIZAȚI DATELE<br/><br/>
                                    În general, nu aveți o obligație de a ne furniza datele dumneavoastră cu caracter personal pe care le-am menţionat în acest document. Cu toate acestea, dacă nu ne oferiți datele menționate în această notă de informare nu va ﬁ posibil să deveniți membrii, simpatizanți sau participanți în cadrul evenimentelor/proiectelor noastre.<br/>
                                    În cazul în care furnizarea datelor este o obligație legală (de ex. pentru încheierea unui contract de voluntariat, redirecționarea cotei de 2% din impozit etc.) nefurnizarea datelor duce la imposibilitatea desfășurării activității.
                                    <br/><br/>
                                    INEXISTENȚA UNUI PROCES DECIZIONAL AUTOMATIZAT<br/><br/>
                                    Respectul nostru pentru datele dumneavoastră include faptul că le acordăm atenția umană necesară, prin intermediul personalului nostru. În condiţiile actuale, în calitate de utilizator al serviiilor noastre, nu veți face obiectul unei decizii din partea  noastră bazată exclusiv pe prelucrarea automată a datelor dumneavoastră (inclusiv crearea de proﬁluri) care să producă efecte juridice cu privire la dumneavoastră sau care să vă afecteze într-un mod similar într-o măsură semniﬁcativă.<br/><br/>>
                                    CÂND SE APLICĂ ACEASTĂ NOTĂ DE INFORMARE<br/><br/>
                                    Această notă de informare se aplică în legătură cu serviciile pe care vi le prestăm şi produsele pe care le achiziţionaţi de la noi.<br/>
                                    Această notă nu se aplică în legătură cu servicii sau produse oferite de alte companii sau persoane ﬁzice, inclusiv cele prestate de partenerii noștrii, postate pe website-urile noastre sau despre care vă informăm în alt mod.
                                    <br/><br/>
                                    MODIFICĂRILE ACESTEI NOTE DE INFORMARE<br/><br/>
                                    Este posibil să modiﬁcăm această notă din când în când. În astfel de cazuri, vă vom informa în avans şi nu vom reduce drepturile pe care le aveți cu privire la datele dumneavoastră prin modiﬁcările pe care le-am putea aduce acestei note.<br/>
                                    De asemenea, vom păstra toate versiunile anterioare ale acestei note într-o arhivă ce poate fi pusă la dispoziția dumneavoastră, la cerere, pe care să o puteți consulta.<br/>
                                    Pentru exercitarea drepturilor dvs. Referitoare la prelcurarea datelor cu caracter personal, ori dacă doriți mai multe informații privind modul în care prelucrăm aceste date, vă rugăm să ne contactați la adresa <strong>SC Asociatia Creștem România Împreună cu sediul in Mun. Săcele, str. Ciucaș nr. 54, jud. Brașov, email <a href="mailto:contact@cri.org.ro">contact@cri.org.ro</a></strong> sau pe Responsabilul cu Protectia Datelor, dl. Emil Mailat – la tel. 0729 22 77 00, mail: <a href="mailto:emil.mailat@golegal.ro">emil.mailat@golegal.ro</a>.<br/>
                                    De asemenea, e bine să știți că la nivelul României funcționează Autoritatea Națională pentru Supravegherea Prelucrării Datelor cu Caracter Personal ("ANSPDCP") și că aveți dreptul să depuneți o plângere atunci când considerați că v-au fost încălcate drepturile, accesând site-ul web: <a href="https://www.dataprotection.ro/" target="_blank">www.dataprotection.ro</a>.
                                    <br/><br/>
                                    <em>Asociatia Creștem România Împreună</em> 
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
    
    <style>
/*
.full_modal-dialog {
  width: 98% !important;
  height: 92% !important;
  min-width: 98% !important;
  min-height: 92% !important;
  max-width: 98% !important;
  max-height: 92% !important;
  padding: 0 !important;
}
*/
.full_modal-dialog {
  width: 100% !important;
  height: 100% !important;
  min-width: 100% !important;
  min-height: 100% !important;
  max-width: 100% !important;
  max-height: 100% !important;
  padding: 0 !important;
  
  margin: 0 auto !important;
}
/*
.full_modal-content {
  height: 99% !important;
  min-height: 99% !important;
  max-height: 99% !important;
}
*/
.full_modal-content {
  height: 100% !important;
  min-height: 100% !important;
  max-height: 100% !important;
}
@media(max-width: 767px){
  #harta .modal-body{
    padding: 0rem !important;
  }
}
</style>
             <div class="modal fade" id="harta" tabindex="-1" aria-labelledby="imagemModalLabel" aria-hidden="true">
         <div class="modal-dialog full_modal-dialog">
            <div class="modal-content full_modal-content" style="padding-bottom: 10px;">
               <div class="modal-header">
                  <h5 class="modal-title">Confirmare</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container-fluid">
                        <div class="pop-content">
                              <div class="map-i" id="map-din2" style="">
                             
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>


    <div class="modal fade" id="imagem" tabindex="-1" aria-labelledby="imagemModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content" style="padding-bottom: 10px;">
          <div class="modal-header">
            <!--h5 class="modal-title">Despre Noi</h5-->
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	&#206;nchide [x]</button>
          </div>
          <div class="modal-body">       
            <form id="registration-form">
            <div class="container">
                <div class="pop-content">       
                    <img id="pop_img" src="img/1.jpg" style="width: 100%; height:auto;"/>
                </div>
             </div>
                </form>
          </div>
        </div>
      </div>
    </div>
    
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    
    <script src="plugins/chart.min.js"></script>
    <!-- Dropzone JS -->
    <script src="plugins/dropzone/dropzone.js"></script>
    <!-- Icons library -->
    <script src="plugins/feather.min.js"></script>
    <!-- Quill library -->
    <script src="plugins/quill.js"></script>
    <script src="script.js"></script>
    <script src="charts-scripts.js"></script>
    <style>
    .single-block-new p{
        font-family: 'Inter';
font-style: normal;
font-weight: 500;
font-size: 14px;
line-height: 17px;
display: flex;
align-items: center;

/* Label */

color: #B9B9B9;
    }
    .single-block-new h6{
        font-family: 'Inter';
font-style: normal;
font-weight: 600;
font-size: 16px;
line-height: 19px;
align-items: center;
text-align: center;

color: #171717;
    }
    .single-block-new a{
        font-family: 'Inter';
font-style: normal;
font-weight: 400;
font-size: 14px;
line-height: 17px;
/* identical to box height */

align-items: center;

color: #A6CE39;
    }
    .slide-ban-text p{
        font-family: 'Inter';
    font-style: normal;
    font-weight: 400;
    font-size: 14px;
    line-height: 17px;
    align-items: center;
    color: #B9B9B9;
    /*opacity: 0.5;*/
    }
    .ul-class{
        padding: 0;
        margin: 0;
    }
    .ul-class li{
        list-style: none;
    }
    .green-b-title{
        font-family: 'Inter';
        font-style: normal;
        font-weight: 500;
        font-size: 12px;
        letter-spacing: -0.3px;
        color: #171717;
    }
    .green-b-title span{
        color: #02A87C;
    }
    .single-block-g{
        background: rgba(75, 222, 151, 0.1);
        box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }
    .col-form-label-2{
        font-family: 'Inter';
        font-style: normal;
        font-weight: 500;
        font-size: 12px;
        line-height: 100%;
        letter-spacing: -0.3px;
        color: #CCCCCC;
    }
    .total-text{
        font-family: 'Inter';
        font-style: normal;
        font-weight: 400;
        font-size: 12px;
        line-height: 140%;
        letter-spacing: -0.3px;
        color: #B9B9B9;
    }
    </style>
    <script>
      jQuery(document).ready(function($) {
    startFunc();
});
</script>


      <script type="text/javascript">
      
      function validateEmail(email) {
         var regex = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
          if(!regex.test(email)) {
          return false;
          } else {
          return true;
        }
        }
      
      var limitanrpuieti = 25;
      
      jQuery(document).ready(function() {
      
      jQuery("#cupon").on('change', function() {
        var cupon = jQuery("#cupon").val();
      $.ajax({
      type: "GET",
      url: "backend/check-cupon.php?cupon="+cupon,
      async: false,
      success : function(text){
        response = text;
      }
    });
        if(response == 1){
          $('#mesaj_cupon').show();
        }
      });   



      jQuery("#inputState").on('change', function() {
      
        if(jQuery("#inputState").val() != "Persoana Fizica") { jQuery(".nume_institutie").show(); } else { jQuery(".nume_institutie").hide(); }
        if (jQuery(this).val() == 'Unitate de Invatamant' || jQuery(this).val() == 'Institutie de Stat'){
          jQuery('.nrarbori').css({display:'flex'});
          limitanrpuieti = 100;
        } else {
          jQuery('.nrarbori').css({display:'none'});
          limitanrpuieti = 25;
        }
      });   
      
      jQuery(".specii_puieti").on('change', function() {
        var number = 0;
        var id_specie = '';
        
        jQuery('.specii_puieti').each(function() {
          number += parseInt(jQuery(this).val());
          if(parseInt(jQuery(this).val()) > 0) {
            if(id_specie.length > 2 && parseInt(jQuery(this).val()) > 2) { id_specie += ","; }
            
            id_specie += jQuery(this).attr('data-idspecie') + "=" + jQuery(this).val();
            
          }
        });
        
        //parseInt(jQuery('#specie1').val()) + parseInt(jQuery('#specie2').val()) + parseInt(jQuery('#specie3').val()) + parseInt(jQuery('#specie4').val()) + parseInt(jQuery('#specie5').val());
        
        
        if(number > limitanrpuieti) { jQuery('#nrpuietitext').addClass('rosu'); jQuery('#finalizeaza').addClass('disabledbtn');} else { jQuery('#nrpuietitext').removeClass('rosu'); jQuery('#finalizeaza').removeClass('disabledbtn'); }
          if(number === 0) { jQuery('#finalizeaza').addClass('disabledbtn'); }
        jQuery('#nrpuietitext').html(number); 
        jQuery('#specii_comandate').val(id_specie);
      });   
      
      jQuery('input[name=nrarborixyz]').on('change', function() {
        jQuery('input[name=nrarborixyz]:checked').removeAttr('checked');
        jQuery(this).attr('checked');
      });
      
          var emptyerror = "Necesar";

        var emailerror = "Email Invalid";

        var telefonerror = "Numar invalid - doar cifre, va rugam";
        
        jQuery("#adresaemail").focusout(function() {
        
        if(!validateEmail(jQuery("#adresaemail").val())) { 
          jQuery("#adresaemail").addClass('redborder');
          jQuery("#adresaemail").attr('placeholder', emailerror);
        }
        
       });
      
        jQuery("#telefon").focusout(function() {
        
        if($.isNumeric(jQuery("#telefon").val())) {
        
        } else {
          jQuery("#telefon").addClass("redborder");
          jQuery("#telefon").attr("placeholder", telefonerror);
        } 
        
       });
       
        jQuery('#pasulurmator').on( "click", function(e) {
        
          e.preventDefault();   
        
          if(jQuery("#inputState").val() != "Persoana Fizica") {
            required = ["numeins", "numepre", "adresaemail", "telefon", "adresa",'inlineFormCheck1', 'inlineFormCheck2', 'inlineFormCheck3'];          
          } else {
            required = ["numepre", "adresaemail", "telefon", "adresa",'inlineFormCheck1', 'inlineFormCheck2', 'inlineFormCheck3'];
          }
          
          if(jQuery("#inputState").val() == "Unitate de Invatamant" || jQuery("#inputState").val() == "Institutie de Stat") {
            limitanrpuieti = parseInt(jQuery('input[name=nrarborixyz]:checked').val());
            var number = parseInt(jQuery('#specie1').val()) + parseInt(jQuery('#specie2').val()) + parseInt(jQuery('#specie3').val()) + parseInt(jQuery('#specie4').val()) + parseInt(jQuery('#specie5').val());
          
            if(number > limitanrpuieti && number > 0) { jQuery('#nrpuietitext').addClass('rosu'); jQuery('#finalizeaza').addClass('disabledbtn');} else { jQuery('#nrpuietitext').removeClass('rosu'); jQuery('#finalizeaza').removeClass('disabledbtn'); }
          }
          


          
        
          //Validate required fields

          for (i=0;i<required.length;i++) {

            var input = jQuery('#'+required[i]);

            if ((input.val() == "") || (input.val() == emptyerror)) {

              input.addClass("redborder");

              input.val(emptyerror);

            } else {

              input.removeClass("redborder");

            }

          }

        

        jQuery(".inlineFormCheck").on('change', function() {
            if(!$('#inlineFormCheck1').is(':checked') && !$('#inlineFormCheck2').is(':checked')  && !$('#inlineFormCheck3').is(':checked') ) {
           jQuery('#finalizeaza').addClass('disabledbtn');
        } else {
            jQuery('#finalizeaza').removeClass('disabledbtn');
        }
        });  

      if(!validateEmail(jQuery("#adresaemail").val())) { 
          jQuery("#adresaemail").addClass('redborder');
          jQuery("#adresaemail").attr('placeholder', emailerror);
        } else {
          jQuery("#adresaemail").removeClass('redborder');
        }
        
        if(!$.isNumeric(jQuery("#telefon").val())) {
          jQuery("#telefon").addClass("redborder");
          jQuery("#telefon").attr("placeholder", telefonerror);
          return false;
        } else {
          jQuery("#telefon").removeClass('redborder');
        }
          


        if (jQuery(":input").hasClass("redborder")) {
          return false;
        } else {          
            jQuery('.pasul_unu, .arbori25_pasul_1').hide();
            jQuery('.pasul_doi, .arbori25_pasul_2').show();
        }});
        
        jQuery('#pasul1btn').on( "click", function(e) {
          e.preventDefault();
          jQuery('.pasul_unu, .arbori25_pasul_1').show();
          jQuery('.pasul_doi, .arbori25_pasul_2').hide();
        }); 

        jQuery('#finalizeaza').on( "click", function(e) {
          e.preventDefault();
          if(jQuery(this).hasClass('disabledbtn')) { return false; }
          jQuery("#coordonatexyz").val(jQuery('#gps-label').attr('data-exact-location-coord'));
          jQuery("#adresa_plantare").val(jQuery('#gps-label').attr('data-exact-location'));
           if(!$('#inlineFormCheck1').is(':checked') || !$('#inlineFormCheck2').is(':checked')  || !$('#inlineFormCheck3').is(':checked') || $('#coordonatexyz').val().length == 0 ) {
            alert('Toate conditiile sunt obligatorii');
            return false;
           }
          jQuery("#50_arbori").submit();
        });       
        
      jQuery(":input").focus(function(){    

         if (jQuery(this).hasClass("redborder") ) {

          jQuery(this).val("");

          jQuery(this).removeClass("redborder");

         }

      });   


        
    });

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

     <script type="text/javascript">
         $(document).ready(function(){
            var url = window.location.href;

           if(url.indexOf('#harta') != -1) {
         // alert("ok");
          $('#harta').modal('show');
         }
         
         });


             if($(window).width() < 767){
                setTimeout(function(){
                //console.log($(window).height());
                    $("#map-din2").css("min-height", $(window).height()-60);
                }, 1000);
            } else {
                setTimeout(function(){
                //console.log($(window).height());
                    $("#map-din2").css("min-height", $(window).height()-90);
                }, 1000);
            }
      </script>
  </body>
</html>