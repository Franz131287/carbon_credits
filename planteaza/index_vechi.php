<?php

   //echo '<pre>'; print_r($_POST); echo '</pre>';
   opcache_invalidate(__FILE__, true);
   // ini_set('display_errors', 1);
   // ini_set('display_startup_errors', 1);
   // error_reporting(E_ALL);
   //=============================================================== call-uri api CRM//
  #print_r($_SERVER);
   $debug = false;
   $cupon = 'Mulțumim ca ai ales să plantezi alături de noi!
         <br>Înregistrarea ta a ajuns în baza noastră de date. În perioada 15 martie - 15 aprilie (pentru ediția de primăvară) sau 15 octombrie - 15 noiembrie (pentru ediția de toamnă), puieții vor fi trimiși către tine. Înainte vei primi un mail cu AWB-ul tău și cu instrucțiunile legate de plantat. Iar după te vom informa asupra celorlalte acțiuni pe care va trebui să le faci, pentru ca puieții să devină arbori mari.
         <br>Numai de bine,
         echipa Plantează în România';
    if($_SERVER['REMOTE_ADDR'] == '2a02:2f04:920a:800:80b7:9daa:8e99:3462'){
      $debug = true;
    } 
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
   if(!empty($_GET['id'])){
    foreach($response_editions_actions as $action){
      if($action['ID'] == $_GET['id']){
        $nume_actiune = ' - ' . $action['Name'];
      }
    }
   }
   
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
     if(!empty($debug)){
      $editie = ['id' => 9];
     }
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
   $mesaj_prindere = 'Nu am putut identifica actiunea ta.Pentru detalii ne poti contacta pe contact@PlanteazaInRomania.ro';
   if(!empty($_GET['procent_prindere'])){
       $detalii = $connection->fetch_one('SELECT * from 50arbori where email="'.$_GET['email'].'" AND id='.intval($_GET['id_actiune']).'');
       if(!empty($detalii)){
          #echo '<pre>'; print_r($_GET); echo '</pre>';
          $mail = trim($_GET['email']);
          $id_acttiune = intval($_GET['id_actiune']);
          $procent = $_GET['procent_prindere'];
          $mesaj_prindere = 'Multumim!<br/><br/>
Am actualizat valoarea selectata de tine in baza de date!<br/>
In perioada urmatoare vom reveni catre tine cu un email in care te vom ruga sa incarci cateva poze cu situatia actuala a puietilor. Evident, vei fi recompensat cu puncte de implicare sociala si vei fi mai aproape de activarea depozitului de CO2.<br/><Br/><br/>
Multumim tare mult pentru implicarea ta,<br/>
echipa Plantează în România';
          $sql = 'UPDATE 50arbori SET procent = "'.$procent.'" where id="'.$id_acttiune.'"';
          $connection->execute_query($sql);
          $ch = curl_init('https://www.crm.cri.org.ro/androiddev/5sd58dh8we5/user_email/' . $mail . ''); // such as http://example.com/example.xml
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
          curl_setopt($ch, CURLOPT_HEADER, 0);
          $data = curl_exec($ch);
          curl_close($ch);
          $data = json_decode($data);
         
          if (empty($data)) {
           # echo 'nu are cont';
            $userData = $connection->fetch_row('50arbori', $id_acttiune);
                #$judet = $connection->fetch_one('SELECT * from counties where name=?', array($userData['judet']));
                #$oras = $connection->fetch_one('SELECT * from cities where name=?', array($userData['localitate']));
            $params = ['phone' => $userData['telefon'], 'email' => 'merlalucian99@gmail.com', 'name' => $userData['nume'], 'pass' => 'PIR123', 'county' => '', 'city' => '', 'gender' => 'N'];
            $url = 'https://www.crm.cri.org.ro/androiddev/5sd58dh8we5/register';

            // use key 'http' even if you send the request to https://...        
            $options = array(
              'http' => array(
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($params)
              )
            );
            $context = stream_context_create($options);
            $result = file_get_contents($url, false, $context);
            #var_dump($result);
            if ($result === FALSE) { /* Handle error */
            }
            $ch = curl_init('https://www.crm.cri.org.ro/androiddev/5sd58dh8we5/user_email/' . $mail . ''); // such as http://example.com/example.xml
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            $data = curl_exec($ch);
            curl_close($ch);
            $data = json_decode($data);

            $data = $data[0];

            $params = ['email' => $data->email, 'userID' => $data->id, 'points' => 2, 'action' => 1, 'idAction' => 1, 'project' => 1, 'comment' => 'Incarcare procent pentru ' . $id_acttiune . ''];
            $url = 'https://www.crm.cri.org.ro/androiddev/5sd58dh8we5/add_points_to_user';
            $data = $params;
            $options = array(
              'http' => array(
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
              )
            );
            $context = stream_context_create($options);
            $result = file_get_contents($url, false, $context);
            if ($result === FALSE) { /* Handle error */
            }

          }
          else {

             $data = $data[0];
            $params = ['email' => $data->email, 'userID' => $data->id, 'points' => '2', 'action' => 1, 'idAction' => 1, 'project' => 1, 'comment' => 'Incarcare procent pentru ' . $id_acttiune . ''];
            $url = 'https://www.crm.cri.org.ro/androiddev/5sd58dh8we5/add_points_to_user';
            $data = $params;
            $options = array(
              'http' => array(
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
              )
            );
            $context = stream_context_create($options);
            $result = file_get_contents($url, false, $context);
            if ($result === FALSE) { /* Handle error */
            }
          }
       }
       else{
        $mesaj_prindere = 'Nu am putut identifica actiunea ta.Pentru detalii ne poti contacta pe contact@PlanteazaInRomania.ro';
       }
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
   require_once 'libs/classes/Mobilpay/Payment_OLD/Request/Abstract.php';
   require_once 'libs/classes/Mobilpay/Payment_OLD/Request/Card.php';
   require_once 'libs/classes/Mobilpay/Payment_OLD/Invoice.php';
   require_once 'libs/classes/Mobilpay/Payment_OLD/Address.php';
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
    //$to="mihai.mihu@cri.org.ro";
    //$to="gabi@mdav.ro";
    // $to = 'merlalucian99@gmail.com';
  //$to = "andropetre@gmail.com";
    $subject = "Comanda noua";
  
  $detalii_comanda = "";
  
  
  $continut = '<html>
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
  
    if (mail($to, $subject, $continut, $headers)) {
      $error= "Mesajul a fost expediat cu succes";
      $status = 'ok';
    }
    else{
      $error= "Eroare, mesajul nu a putut fi expediat";
      $status = 'error';
    } 
  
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
  

  
    #die('CHECK HERE!');


  
  // codul printeaza 
  
    $rezultat_sql = $connection->insert('50arbori', $insert);

  echo "Comanda a fost inregistrata, multumim!";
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
    $suma =25;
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
     $x509FilePath   = '/home/cri/planteazainromania.ro/libs/ajax/live.QEEL-RGBV-LTLT-UEQH-3KB5.public.cer';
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
   $objPmReqCard->confirmUrl      = 'https://planteazainromania.ro/libs/ajax/confirm_card.php?arbori=da'; 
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
      <title>Planteaza în România - acțiuni de voluntariat</title>
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
      <!-- Bootstrap -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
      <link rel="stylesheet" href="styles.css">
      <link rel="stylesheet" href="leaflet-locationpicker.css">
      <link rel="stylesheet" href="https://unpkg.com/leaflet@1.1.0/dist/leaflet.css" />
      <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
        <style>
      .google-map * {
        transition: none !important;
      }
    </style>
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
           if(!$('#inlineFormCheck1').is(':checked') || !$('#inlineFormCheck2').is(':checked')  || !$('#inlineFormCheck3').is(':checked') ) {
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
    </script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script>
      <script src="scripts.js?v=<?= rand(0,100) ?>"></script>
      <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
      <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
      <![endif]-->
      <!-- for Facebook -->
      <meta property="og:site_name" content="Plantează în România"/>
      <meta property="og:title" content="Plantează în România - Proiect de plantări cu voluntari" />
      <meta property="og:image" content="https://planteazainromania.ro/img/og2023-iarna.png" />
      <meta property="og:url" content="https://planteazainromania.ro/" />
      <meta property="og:description" content="Plantează în România este acțiunea dedicată naturii, îndemnul la educație adresat oamenilor și expresia implicării sociale!" />
      <!-- Global site tag (gtag.js) - Google Analytics -->
      <script async src="https://www.googletagmanager.com/gtag/js?id=UA-72923210-1"></script>
      <script>
         window.dataLayer = window.dataLayer || [];
         function gtag(){dataLayer.push(arguments);}
         gtag('js', new Date());
         
         gtag('config', 'UA-72923210-1');
      </script>
   </head>
   <body>
      <header style="margin-bottom: 50px; margin-top: 50px; position: absolute; width: 100%;">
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
                     </a>
                  </div>
               </div>
               <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v5.0&appId=233488045550418&autoLogAppEvents=1"></script>
               <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <div class="logo logo-right">
                     <!-- begin svg -->
                     <a href="https://www.facebook.com/planteazainromania" target="_blank">
                        <svg id="fb" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 68.63 68.63" style="height: 28px; margin-top: -16px;" height="28">
                           <path d="M73.19,267.1H71.84A6,6,0,0,0,71,267a33.25,33.25,0,0,1-12.67-3,34.29,34.29,0,0,1-19.6-36.86,32.82,32.82,0,0,1,8.47-17.4c8.76-9.3,19.57-12.84,32.11-10.52a32.75,32.75,0,0,1,20,12.21,33.25,33.25,0,0,1,7.29,17.78c.1,1,.19,1.94.29,2.92v1.34c-.05.3-.11.61-.15.91-.2,1.75-.25,3.53-.62,5.24a33.89,33.89,0,0,1-16.73,23A32.37,32.37,0,0,1,74.1,267,9.09,9.09,0,0,0,73.19,267.1Zm8.86-41h-.82c-1.81,0-3.63,0-5.44,0-.51,0-.71-.11-.69-.67,0-1.29,0-2.59,0-3.89a1.83,1.83,0,0,1,2.06-2.06h4.3c.39,0,.62-.07.62-.55q0-3.39,0-6.77c0-.41-.16-.56-.56-.56-2.74,0-5.5-.05-8.23.17a7.72,7.72,0,0,0-6.63,4.56,11.71,11.71,0,0,0-1,4.87c0,1.41,0,2.82,0,4.23,0,.54-.17.69-.69.67-1.05,0-2.1,0-3.15,0-.43,0-.6.14-.6.58,0,2.3,0,4.61,0,6.91,0,.47.21.56.61.55,1,0,2,0,3,0,.67,0,.81.21.81.84,0,6.88,0,13.77,0,20.66,0,1,0,1,1,1h7.52c1,0,1,0,1-.94,0-7,0-13.91,0-20.87,0-.54.13-.74.71-.73,1.58,0,3.17,0,4.76,0,.49,0,.73-.09.73-.65a17.8,17.8,0,0,1,.19-1.79C81.67,229.88,81.85,228.06,82.05,226.11Z" transform="translate(-38.24 -198.47)" style="fill:#4080ff"/>
                           <path d="M82.05,226.11c-.2,1.95-.38,3.77-.56,5.59a17.8,17.8,0,0,0-.19,1.79c0,.56-.24.66-.73.65-1.59,0-3.18,0-4.76,0-.58,0-.71.19-.71.73,0,7,0,13.91,0,20.87,0,.94,0,.94-1,.94H66.63c-1,0-1,0-1-1,0-6.89,0-13.78,0-20.66,0-.63-.14-.88-.81-.84-1,.06-2,0-3,0-.4,0-.61-.08-.61-.55,0-2.3,0-4.61,0-6.91,0-.44.17-.58.6-.58,1.05,0,2.1,0,3.15,0,.52,0,.7-.13.69-.67,0-1.41,0-2.82,0-4.23a11.71,11.71,0,0,1,1-4.87,7.72,7.72,0,0,1,6.63-4.56c2.73-.22,5.49-.12,8.23-.17.4,0,.56.15.56.56q0,3.38,0,6.77c0,.48-.23.55-.62.55h-4.3a1.83,1.83,0,0,0-2.06,2.06c0,1.3,0,2.6,0,3.89,0,.56.18.68.69.67,1.81,0,3.63,0,5.44,0Z" transform="translate(-38.24 -198.47)" style="fill:#ffffff"/>
                        </svg>
                     </a>
                     <!--a href="https://www.instagram.com/planteazainromania/" target="_blank">
                        <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 71.63 71.57" style="height: 28px; margin-top: -16px;" height="28"><path d="M225,92h3.92l1.65.19a35,35,0,0,1,15.91,5.64,35.37,35.37,0,0,1,15.9,24.81c.17,1.07.28,2.16.41,3.24v3.92c-.06.55-.13,1.1-.19,1.65a33.81,33.81,0,0,1-5.76,16.08c-8.68,12.35-20.62,17.65-35.58,15.62a33.49,33.49,0,0,1-20.6-11,35.07,35.07,0,0,1-9.32-27.91,34,34,0,0,1,6.75-17.52,35.26,35.26,0,0,1,23.66-14.26C222.81,92.28,223.9,92.17,225,92Zm2,14.39v0c-3.45,0-6.9,0-10.35,0a12.27,12.27,0,0,0-2.71.26,10.82,10.82,0,0,0-8.55,10.76q0,10.53,0,21.06a11.78,11.78,0,0,0,.23,2.29,10.9,10.9,0,0,0,11,8.77q10.32,0,20.63,0a12.87,12.87,0,0,0,2.84-.31,10.83,10.83,0,0,0,8.42-10.73q0-10.53,0-21.06a14.4,14.4,0,0,0-.13-1.74,10.8,10.8,0,0,0-10.21-9.26C234.44,106.36,230.71,106.42,227,106.42Z" transform="translate(-191.15 -92.03)" style="fill:#da1c51"/><path d="M227,106.42c3.73,0,7.46-.06,11.19,0a10.8,10.8,0,0,1,10.21,9.26,14.4,14.4,0,0,1,.13,1.74q0,10.53,0,21.06a10.83,10.83,0,0,1-8.42,10.73,12.87,12.87,0,0,1-2.84.31q-10.32,0-20.63,0a10.9,10.9,0,0,1-11-8.77,11.78,11.78,0,0,1-.23-2.29q0-10.53,0-21.06a10.82,10.82,0,0,1,8.55-10.76,12.27,12.27,0,0,1,2.71-.26c3.45,0,6.9,0,10.35,0ZM243.73,128h0c0-3.38,0-6.76,0-10.14a8.35,8.35,0,0,0-.18-1.94,6.17,6.17,0,0,0-6.4-4.77q-10.24,0-20.49,0a7.41,7.41,0,0,0-1.94.23,6,6,0,0,0-4.64,6.12q-.06,10.48,0,21a6.1,6.1,0,0,0,6.5,6.34q10.32,0,20.64,0c.28,0,.56,0,.83,0a6,6,0,0,0,5.61-5.69C243.81,135.38,243.73,131.67,243.73,128Z" transform="translate(-191.15 -92.03)" style="fill:#fff"/><path d="M243.73,128c0,3.71.08,7.42,0,11.12a6,6,0,0,1-5.61,5.69c-.27,0-.55,0-.83,0q-10.32,0-20.64,0a6.1,6.1,0,0,1-6.5-6.34q-.08-10.48,0-21a6,6,0,0,1,4.64-6.12,7.41,7.41,0,0,1,1.94-.23q10.25,0,20.49,0a6.17,6.17,0,0,1,6.4,4.77,8.35,8.35,0,0,1,.18,1.94c0,3.38,0,6.76,0,10.14Zm-16.81-11.12a11.12,11.12,0,1,0,11.12,11A11.12,11.12,0,0,0,226.92,116.84Zm14.12-.3a2.65,2.65,0,1,0-2.64,2.64A2.68,2.68,0,0,0,241,116.54Z" transform="translate(-191.15 -92.03)" style="fill:#da1c51"/><path d="M226.92,116.84A11.12,11.12,0,1,1,215.84,128,11.13,11.13,0,0,1,226.92,116.84Zm.05,17.49a6.37,6.37,0,1,0-.09-12.74,6.37,6.37,0,0,0,.09,12.74Z" transform="translate(-191.15 -92.03)" style="fill:#fff"/><path d="M241,116.54a2.65,2.65,0,1,1-2.61-2.66A2.68,2.68,0,0,1,241,116.54Z" transform="translate(-191.15 -92.03)" style="fill:#fff"/><path d="M227,134.33a6.37,6.37,0,0,1-.09-12.74,6.37,6.37,0,1,1,.09,12.74Z" transform="translate(-191.15 -92.03)" style="fill:#da1c51"/></svg>
                        </a-->
                     <!--end svg--> 
                     <div class="fb-like" data-href="https://www.facebook.com/planteazainromania/" data-layout="button_count" data-action="like" data-show-faces="false" data-share="false" ></div>
                  </div>
               </div>
            </div>
         </div>
      </header>
      <section class="banner" style="margin-bottom: 30px;padding-top: 50px;">
         <div class="container">
            <div class="row">
               <div class="col-lg-5 col-md-5 col-sm-5 col-12">
                  <div class="left-banner-text-2">
                     <div class="text-start banner-svg" style="margin-bottom: 10px; margin-top:-28px;">
                        <svg viewBox="0 0 590 194" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M59.1041 18.4545H54.8327V81.2496H54.4194L9.43288 18.4545H5.19602V89H9.50178V26.2738H9.91513L54.9016 89H59.1041V18.4545ZM128.784 53.7273C128.784 31.9229 116.521 17.4901 98.954 17.4901C81.3176 17.4901 69.0893 31.9229 69.0893 53.7273C69.0893 75.4972 81.3176 89.9645 98.954 89.9645C116.521 89.9645 128.784 75.5316 128.784 53.7273ZM124.582 53.7273C124.582 73.3271 113.904 85.831 98.954 85.831C83.8666 85.831 73.3261 73.2582 73.3261 53.7273C73.3261 34.0241 84.0044 21.6236 98.954 21.6236C113.904 21.6236 124.547 34.1275 124.582 53.7273ZM143.127 18.4545H138.821V89H143.127V18.4545ZM177.246 89H181.552V60.8576H199.016C212.381 60.8576 220.476 51.8327 220.476 39.6733C220.476 27.445 212.381 18.4545 198.981 18.4545H177.246V89ZM181.552 56.8619V22.4503H198.878C209.763 22.4503 216.204 29.6495 216.204 39.6733C216.204 49.6626 209.763 56.8619 198.913 56.8619H181.552ZM230.228 89H268.98V85.0043H234.534V18.4545H230.228V89ZM279.732 89L287.792 66.4379H318.449L326.51 89H331.056L305.601 18.4545H300.641L275.185 89H279.732ZM289.205 62.4421L302.948 24.0004H303.293L317.037 62.4421H289.205ZM391.333 18.4545H387.062V81.2496H386.648L341.662 18.4545H337.425V89H341.731V26.2738H342.144L387.13 89H391.333V18.4545ZM400.216 22.4503H422.778V89H427.084V22.4503H449.646V18.4545H400.216V22.4503ZM447.584 89L455.644 66.4379H486.301L494.361 89H498.908L473.453 18.4545H468.492L443.037 89H447.584ZM457.056 62.4421L470.8 24.0004H471.145L484.889 62.4421H457.056ZM476.897 0.818179C476.897 4.43501 474.968 6.84623 470.972 6.84623C466.977 6.84623 465.082 4.43501 465.082 0.818179H461.086C461.086 6.53622 464.875 10.2908 470.972 10.2908C477.138 10.2908 480.893 6.53622 480.893 0.818179H476.897ZM505.276 18.4545V89H509.41V28.685H509.823L535.348 89H539.413L564.937 28.685H565.35V89H569.484V18.4545H564.799L537.621 82.7997H537.139L509.961 18.4545H505.276ZM585.523 89.4478C587.555 89.4478 589.243 87.7944 589.243 85.7276C589.243 83.6953 587.555 82.0075 585.523 82.0075C583.456 82.0075 581.803 83.6953 581.803 85.7276C581.803 87.7944 583.456 89.4478 585.523 89.4478Z" fill="#B9B9B9"/>
                           <path d="M0.511364 125.45H23.0735V192H27.3793V125.45H49.9414V121.455H0.511364V125.45ZM106.618 121.455V167.922C106.618 180.082 97.6622 189.003 84.8828 189.003C72.1033 189.003 63.1473 180.082 63.1473 167.922V121.455H58.8416V168.163C58.8071 182.493 69.7265 193.137 84.8828 193.137C100.073 193.137 110.924 182.527 110.924 168.163V121.455H106.618ZM198.744 143.5C196.712 131.961 187.067 120.49 171.291 120.49C153.689 120.49 141.426 134.854 141.426 156.727C141.426 178.6 153.689 192.964 171.291 192.964C187.067 192.964 196.712 181.391 198.744 169.955H194.335C192.51 179.565 184.002 188.831 171.291 188.831C157.375 188.831 145.663 177.636 145.663 156.727C145.663 136.025 157.375 124.624 171.291 124.624C184.002 124.624 192.51 133.993 194.335 143.5H198.744ZM208.506 192H248.601V188.004H212.811V158.691H245.673V154.695H212.811V125.45H247.774V121.455H208.506V192ZM279.327 192H283.633V158.691H315.427V154.695H283.633V125.45H318.699V121.455H279.327V192ZM317.842 192L325.903 169.438H356.56L364.62 192H369.167L343.711 121.455H338.751L313.295 192H317.842ZM327.315 165.442L341.059 127H341.403L355.147 165.442H327.315ZM425.956 143.5C423.923 131.961 414.278 120.49 398.502 120.49C380.9 120.49 368.637 134.854 368.637 156.727C368.637 178.6 380.9 192.964 398.502 192.964C414.278 192.964 423.923 181.391 425.956 169.955H421.546C419.721 179.565 411.213 188.831 398.502 188.831C384.586 188.831 372.874 177.636 372.874 156.727C372.874 136.025 384.586 124.624 398.502 124.624C411.213 124.624 419.721 133.993 421.546 143.5H425.956ZM440.023 121.455H435.717V192H440.023V121.455ZM462.882 171.436H467.119V168.06C467.153 161.515 469.117 158.346 475.524 153.903C482.551 149.08 485.513 144.602 485.513 138.161C485.513 127.965 477.694 120.49 466.912 120.49C456.165 120.49 447.932 128.103 447.76 139.091H452.135C452.307 130.135 458.783 124.348 466.912 124.348C475.007 124.348 481.311 129.963 481.311 138.023C481.311 143.19 478.762 146.876 472.768 150.975C465.776 155.694 462.917 159.483 462.882 168.06V171.436ZM465.087 192.448C467.119 192.448 468.807 190.794 468.807 188.728C468.807 186.695 467.119 185.007 465.087 185.007C463.02 185.007 461.366 186.695 461.366 188.728C461.366 190.794 463.02 192.448 465.087 192.448Z" fill="#A6CE39"/>
                        </svg>
                     </div>
                  </div>
               </div>
               <div class="col-lg-7 col-md-7 col-sm-7 col-12">
                  <div class="text-start">
                     <video width="320" height="240" autoplay muted loop>
                        <source src="img/Copy-of-Untitled.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                     </video>
                  </div>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12 col-12">
               </div>
            </div>
         </div>
      </section>
      <section class="banner2" style="margin-bottom: 30px;padding-top: 50px;position: absolute;width: 100%;top: 0;padding-top: 160px;">
         <div class="container">
            <div class="row">
               <div class="col-lg-7 col-md-7 col-sm-7 col-7">
                  <div class="text-start banner-svg" style="margin-bottom: 10px; margin-top:-28px;">
                     <svg viewBox="0 0 590 194" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M59.1041 18.4545H54.8327V81.2496H54.4194L9.43288 18.4545H5.19602V89H9.50178V26.2738H9.91513L54.9016 89H59.1041V18.4545ZM128.784 53.7273C128.784 31.9229 116.521 17.4901 98.954 17.4901C81.3176 17.4901 69.0893 31.9229 69.0893 53.7273C69.0893 75.4972 81.3176 89.9645 98.954 89.9645C116.521 89.9645 128.784 75.5316 128.784 53.7273ZM124.582 53.7273C124.582 73.3271 113.904 85.831 98.954 85.831C83.8666 85.831 73.3261 73.2582 73.3261 53.7273C73.3261 34.0241 84.0044 21.6236 98.954 21.6236C113.904 21.6236 124.547 34.1275 124.582 53.7273ZM143.127 18.4545H138.821V89H143.127V18.4545ZM177.246 89H181.552V60.8576H199.016C212.381 60.8576 220.476 51.8327 220.476 39.6733C220.476 27.445 212.381 18.4545 198.981 18.4545H177.246V89ZM181.552 56.8619V22.4503H198.878C209.763 22.4503 216.204 29.6495 216.204 39.6733C216.204 49.6626 209.763 56.8619 198.913 56.8619H181.552ZM230.228 89H268.98V85.0043H234.534V18.4545H230.228V89ZM279.732 89L287.792 66.4379H318.449L326.51 89H331.056L305.601 18.4545H300.641L275.185 89H279.732ZM289.205 62.4421L302.948 24.0004H303.293L317.037 62.4421H289.205ZM391.333 18.4545H387.062V81.2496H386.648L341.662 18.4545H337.425V89H341.731V26.2738H342.144L387.13 89H391.333V18.4545ZM400.216 22.4503H422.778V89H427.084V22.4503H449.646V18.4545H400.216V22.4503ZM447.584 89L455.644 66.4379H486.301L494.361 89H498.908L473.453 18.4545H468.492L443.037 89H447.584ZM457.056 62.4421L470.8 24.0004H471.145L484.889 62.4421H457.056ZM476.897 0.818179C476.897 4.43501 474.968 6.84623 470.972 6.84623C466.977 6.84623 465.082 4.43501 465.082 0.818179H461.086C461.086 6.53622 464.875 10.2908 470.972 10.2908C477.138 10.2908 480.893 6.53622 480.893 0.818179H476.897ZM505.276 18.4545V89H509.41V28.685H509.823L535.348 89H539.413L564.937 28.685H565.35V89H569.484V18.4545H564.799L537.621 82.7997H537.139L509.961 18.4545H505.276ZM585.523 89.4478C587.555 89.4478 589.243 87.7944 589.243 85.7276C589.243 83.6953 587.555 82.0075 585.523 82.0075C583.456 82.0075 581.803 83.6953 581.803 85.7276C581.803 87.7944 583.456 89.4478 585.523 89.4478Z" fill="#B9B9B9"/>
                        <path d="M0.511364 125.45H23.0735V192H27.3793V125.45H49.9414V121.455H0.511364V125.45ZM106.618 121.455V167.922C106.618 180.082 97.6622 189.003 84.8828 189.003C72.1033 189.003 63.1473 180.082 63.1473 167.922V121.455H58.8416V168.163C58.8071 182.493 69.7265 193.137 84.8828 193.137C100.073 193.137 110.924 182.527 110.924 168.163V121.455H106.618ZM198.744 143.5C196.712 131.961 187.067 120.49 171.291 120.49C153.689 120.49 141.426 134.854 141.426 156.727C141.426 178.6 153.689 192.964 171.291 192.964C187.067 192.964 196.712 181.391 198.744 169.955H194.335C192.51 179.565 184.002 188.831 171.291 188.831C157.375 188.831 145.663 177.636 145.663 156.727C145.663 136.025 157.375 124.624 171.291 124.624C184.002 124.624 192.51 133.993 194.335 143.5H198.744ZM208.506 192H248.601V188.004H212.811V158.691H245.673V154.695H212.811V125.45H247.774V121.455H208.506V192ZM279.327 192H283.633V158.691H315.427V154.695H283.633V125.45H318.699V121.455H279.327V192ZM317.842 192L325.903 169.438H356.56L364.62 192H369.167L343.711 121.455H338.751L313.295 192H317.842ZM327.315 165.442L341.059 127H341.403L355.147 165.442H327.315ZM425.956 143.5C423.923 131.961 414.278 120.49 398.502 120.49C380.9 120.49 368.637 134.854 368.637 156.727C368.637 178.6 380.9 192.964 398.502 192.964C414.278 192.964 423.923 181.391 425.956 169.955H421.546C419.721 179.565 411.213 188.831 398.502 188.831C384.586 188.831 372.874 177.636 372.874 156.727C372.874 136.025 384.586 124.624 398.502 124.624C411.213 124.624 419.721 133.993 421.546 143.5H425.956ZM440.023 121.455H435.717V192H440.023V121.455ZM462.882 171.436H467.119V168.06C467.153 161.515 469.117 158.346 475.524 153.903C482.551 149.08 485.513 144.602 485.513 138.161C485.513 127.965 477.694 120.49 466.912 120.49C456.165 120.49 447.932 128.103 447.76 139.091H452.135C452.307 130.135 458.783 124.348 466.912 124.348C475.007 124.348 481.311 129.963 481.311 138.023C481.311 143.19 478.762 146.876 472.768 150.975C465.776 155.694 462.917 159.483 462.882 168.06V171.436ZM465.087 192.448C467.119 192.448 468.807 190.794 468.807 188.728C468.807 186.695 467.119 185.007 465.087 185.007C463.02 185.007 461.366 186.695 461.366 188.728C461.366 190.794 463.02 192.448 465.087 192.448Z" fill="#A6CE39"/>
                     </svg>
                  </div>
               </div>
               <div class="col-lg-5 col-md-5 col-sm-5 col-5">
               </div>
            </div>
         </div>
      </section>
      <!--section class="banner" style="margin-bottom: 30px;">
         <div class="container">
             <div class="row">
                 <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                     <video width="320" height="240" autoplay muted loop>
                       <source src="img/Copy-of-Untitled.mp4" type="video/mp4">
                     Your browser does not support the video tag.
                     </video>
                 </div>
             </div>
         </div>
         </section-->
      <style>
         video {
         height: 100%;
         width: 100%;
         object-fit: fill; // use "cover" to avoid distortion
         position: absolute;
         }
         .left-banner-text-2{
         display: none;
         }
         .left-banner-text-2{
         padding-top: 65px;
         }
         @media(max-width:767px){
         header{
         position: relative !important;
         margin-bottom: 0 !important;
         }
         .banner2{
         display: none;
         }
         .left-banner-text-2{
         display: block;
         }
         .banner{
         padding-top: 0 !important;
         }
         }    .inchidere_text_gri { font-size:14px !important; color:grey !important; }
      </style>
      <section class="steps">
         <div class="container">
            <div class="row">
               <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                  <div class="steps-single-wrap">
                     <div class="single-step-svg float-start">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <circle opacity="0.1" cx="30" cy="30" r="30" fill="#2F49D1"/>
                           <path d="M36 38V28" stroke="#2F49D1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                           <path d="M30 38V22" stroke="#2F49D1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                           <path d="M24 38V32" stroke="#2F49D1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                     </div>
                     <div class="single-step-text float-start">
                        <h6><?= $response->editions ?></h6>
                        <p>Ediții din 2016</p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                  <div class="steps-single-wrap">
                     <div class="single-step-svg float-start">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <circle opacity="0.1" cx="30" cy="30" r="30" fill="#FFB648"/>
                           <path d="M40 33.5H34.48V32.73C34.48 32.37 34.04 32.19 33.79 32.44L32.28 33.96C32.12 34.12 32.12 34.37 32.28 34.53L33.79 36.05C34.05 36.31 34.48 36.13 34.48 35.76V35H40V33.5ZM39.72 38.21L38.21 36.69C37.95 36.43 37.52 36.61 37.52 36.98V37.75H32V39.25H37.52V40.02C37.52 40.38 37.96 40.56 38.21 40.31L39.72 38.79C39.88 38.63 39.88 38.37 39.72 38.21V38.21ZM27.5 23.5C28.6 23.5 29.5 22.6 29.5 21.5C29.5 20.4 28.6 19.5 27.5 19.5C26.4 19.5 25.5 20.4 25.5 21.5C25.5 22.6 26.4 23.5 27.5 23.5ZM23.75 26.9L21.23 39.81C21.11 40.43 21.58 41 22.21 41H22.3C22.77 41 23.18 40.67 23.28 40.21L24.85 33L27 35V40C27 40.55 27.45 41 28 41C28.55 41 29 40.55 29 40V34.28C29 33.75 28.79 33.24 28.41 32.87L26.95 31.4L27.55 28.4C28.62 29.72 30.13 30.63 31.86 30.91C32.46 31.01 33 30.52 33 29.91C33 29.42 32.64 29.01 32.16 28.93C30.67 28.68 29.41 27.78 28.65 26.55L27.7 24.95C27.35 24.35 26.7 24 26 24C25.75 24 25.5 24.05 25.25 24.15L21.24 25.79C20.49 26.1 20 26.83 20 27.64V30C20 30.55 20.45 31 21 31C21.55 31 22 30.55 22 30V27.65L23.75 26.9Z" fill="#FFB648"/>
                        </svg>
                     </div>
                     <div class="single-step-text float-start">
                        <h6><?= $voluntari ?></h6>
                        <p>Voluntari implicați</p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-3 col-md-3 col-sm-6 col-6">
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
                        <h6><?= $arbori ?></h6>
                        <p>Arbori plantați</p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-3 col-md-3 col-sm-6 col-6">
                  <div class="steps-single-wrap">
                     <div class="single-step-svg float-start">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <circle opacity="0.1" cx="30" cy="30" r="30" fill="#4BDE97"/>
                           <path d="M37.35 27.04C36.67 23.59 33.64 21 30 21C27.11 21 24.61 22.64 23.36 25.04C20.35 25.36 18 27.9 18 31C18 34.31 20.69 37 24 37H37C39.76 37 42 34.76 42 32C42 29.36 39.95 27.22 37.35 27.04ZM37 35H24.17C22.08 35 20.22 33.47 20.02 31.39C19.79 29.01 21.66 27 24 27C25.92 27 27.53 28.36 27.91 30.17C28.01 30.65 28.41 31 28.89 31C29.5 31 30 30.45 29.88 29.85C29.45 27.61 27.77 25.82 25.59 25.22C26.69 23.76 28.48 22.85 30.48 23.02C33.36 23.27 35.49 25.84 35.49 28.73V29H36.86C38.31 29 39.65 29.97 39.93 31.4C40.32 33.31 38.85 35 37 35Z" fill="#4BDE97"/>
                        </svg>
                     </div>
                     <div class="single-step-text float-start">
                        <h6><?= substr($co, 0, 5);   ?>t </h6>
                        <p>CO2 sechestrat</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <?php
         $first = false;
         $last = false;
         
          
          ?>
      <section class="common-section has-slider">
         <div class="container">
            <div class="row">
          
               <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                    <div class="alert alert-success" id="" style="" role="alert">
                              Dacă reprezentați o companie și doriți să participați alături de noi la o acțiune de plantat, <a href="#" data-bs-toggle="modal" data-bs-target="#pachete">click aici</a>
                           </div>
                  <h2 class="common-titles">Următoarele acțiuni</h2>
                  <div class="slider-wrap">
                     <div class="slider-main">
                        <ul class="row col-lg-12">
                           <?php foreach($response_editions_actions as $action){ 
                              $i++; if($i >2) { $i = 0;} ?>
                           <li class="col-lg-6" style="margin-top:20px;">
                              <div class="slider-text float-start">
                                 <a style="cursor: pointer;" <?php if($action['needed'] > 0){ ?> onclick="openModal(<?= $action['ID'] ?>); <?php } ?>">
                                    <h5 style="color: <?= $colors[$i] ?>;">
                                       <div class="slider-icon float-start">
                                          <div class="slider-svg">
                                             <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="18" cy="18" r="18" fill="<?= $colors[$i] ?>"/>
                                                <path opacity="0.4" d="M18.9763 9.11361L21.2028 13.5879C21.3668 13.9121 21.6799 14.1372 22.041 14.1872L27.042 14.9156C27.3341 14.9566 27.5992 15.1107 27.7782 15.3458C27.9552 15.5779 28.0312 15.8721 27.9882 16.1612C27.9532 16.4013 27.8402 16.6234 27.6672 16.7935L24.0434 20.3063C23.7783 20.5514 23.6583 20.9146 23.7223 21.2698L24.6145 26.2083C24.7095 26.8046 24.3144 27.3669 23.7223 27.48C23.4783 27.519 23.2282 27.478 23.0082 27.3659L18.5472 25.0417C18.2161 24.8746 17.8251 24.8746 17.494 25.0417L13.033 27.3659C12.4849 27.657 11.8058 27.4589 11.5007 26.9187C11.3877 26.7036 11.3477 26.4584 11.3847 26.2193L12.2769 21.2798C12.3409 20.9256 12.2199 20.5604 11.9558 20.3153L8.33202 16.8045C7.90092 16.3883 7.88792 15.703 8.30301 15.2717C8.31201 15.2627 8.32201 15.2527 8.33202 15.2427C8.50405 15.0676 8.7301 14.9566 8.97415 14.9276L13.9752 14.1982C14.3353 14.1472 14.6484 13.9241 14.8134 13.5979L16.9599 9.11361C17.1509 8.72942 17.547 8.4903 17.9771 8.5003H18.1111C18.4842 8.54533 18.8093 8.77644 18.9763 9.11361Z" fill="white" fill-opacity="0.5"/>
                                                <path d="M17.992 24.9171C17.7983 24.9231 17.6096 24.9752 17.4399 25.0682L13.0007 27.3871C12.4576 27.6464 11.8076 27.4452 11.503 26.9258C11.3902 26.7136 11.3493 26.4704 11.3872 26.2322L12.2738 21.3032C12.3338 20.9449 12.2139 20.5806 11.9533 20.3284L8.32794 16.8185C7.8976 16.3971 7.88961 15.7056 8.31096 15.2742C8.31695 15.2682 8.32195 15.2632 8.32794 15.2582C8.49967 15.0881 8.72133 14.976 8.95996 14.9409L13.9652 14.2043C14.3277 14.1583 14.6422 13.9321 14.8019 13.6038L16.9776 9.06312C17.1843 8.69682 17.5806 8.47864 18 8.50166C17.992 8.7989 17.992 24.715 17.992 24.9171Z" fill="white" fill-opacity="0.5"/>
                                             </svg>
                                          </div>
                                          <div class="slider-icon-text">
                                             <h6><?= $action['Points'] ?></h6>
                                             <p>puncte</p>
                                          </div>
                                       </div>
                                       <?= $action['Name'] ?>
                                    </h5>
                                 </a>
                                 <p>Când: <?= date("d-m-Y", strtotime($action['Date'])) ?></p>
                                 <p><?php echo $action['Number'] * 15; ?> puieți</p>
                                 <?php if($action['needed'] < 0) { $action['needed'] = 0; } ?>
                                 <p>
                                    Mai trebuie: <?= $action['needed'] ?> voluntari
                                    <?php if($action['needed'] > 0){ ?>
                                    <br>  
                                    <a style="cursor: pointer; color: #A6CE39;;" onclick="openModal(<?= $action['ID'] ?>);">
                                       Inscrie-te acum 
                                       <svg width="12" height="9" viewBox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M4.25 7.125L1.8 4.5L0.983337 5.375L4.25 8.875L11.25 1.375L10.4333 0.5L4.25 7.125Z" fill="#A6CE39"/>
                                       </svg>
                                    </a>
                                    <?php } ?>
                                 </p>
                              </div>
                              <!--  <div class="slider-link text-end">
                                 <a style="cursor: pointer; color: #4BDE97;" onclick="openModal(<?= $action['ID'] ?>);">înscriere <svg width="12" height="9" viewBox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M4.25 7.125L1.8 4.5L0.983337 5.375L4.25 8.875L11.25 1.375L10.4333 0.5L4.25 7.125Z" fill="#4BDE97"/>
                                 </svg>
                                 </a>
                                 </div> -->
                           </li>
                           <?php } ?>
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
                  <!--div class="slider-right"-->
                  <!--div class="" >
                     <article class="customers-wrapper">
                       <canvas id="customersChart" aria-label="Customers statistics" role="img">
                       </canvas-->
                  <!--              <p class="customers__title">New Customers <span>+958</span></p>
                     <p class="customers__date">28 Daily Avg.</p>
                     <picture><source srcset="./img/svg/customers.svg" type="image/webp"><img src="./img/svg/customers.svg" alt=""></picture> -->
                  <!--/article>
                     </div-->
                  <div class="slider-wrap" style="text-align: center;">
                     <!--<p style="padding-top: 12px;">În loc de un buchet de flori sau o cutie cu bomboane, mai bine...</p>-->
                     <div class="text-center" style="margin-bottom: 5px; margin-top: 5px;">
                        <a href="https://felicitari.planteazainromania.ro" target="_blank">
                           <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <circle opacity="0.1" cx="30" cy="30" r="30" fill="#7EAC00"/>
                              <path d="M39.472 35.4813L35.5711 31.0629H37.0667C37.5066 31.0629 37.8958 30.8187 38.0813 30.4252C38.2669 30.0326 38.2058 29.5824 37.9212 29.2509L34.1062 24.8129H35.5169C35.9612 24.8129 36.3616 24.5516 36.5354 24.1483C36.7073 23.7513 36.6262 23.2894 36.3284 22.9725L30.9441 17.2362C30.6497 16.9213 30.1004 16.9213 29.8054 17.2362L24.4207 22.9725C24.1228 23.2894 24.0423 23.7513 24.2136 24.1483C24.3875 24.5516 24.7884 24.8129 25.2327 24.8129H26.6433L22.8279 29.2518C22.5442 29.5829 22.4832 30.0326 22.6682 30.4257C22.8538 30.8187 23.2425 31.0629 23.6829 31.0629H25.1785L21.2776 35.4813C20.9846 35.8129 20.9182 36.267 21.1038 36.6659C21.2869 37.059 21.6897 37.3129 22.1297 37.3129H28.8123V38.5067L27.3333 40.87C27.0735 41.3895 27.4514 42.0009 28.032 42.0009H32.7176C33.2981 42.0009 33.6761 41.3895 33.4163 40.87L31.9373 38.5067V37.3129H38.6199C39.0598 37.3129 39.4627 37.059 39.6458 36.6659C39.8313 36.267 39.7649 35.8129 39.472 35.4813Z" fill="#7EAC00"/>
                           </svg>
                        </a>
                     </div>
					  <p style="padding-top: 12px;">În loc de un buchet de flori sau o cutie cu bomboane, mai bine...</p>
                     <!--<h5>De ce un buchet de flori sau alt cadou? Trimite o felicitare și fă-i cadou un arbore!</h5>-->
                     <a href="https://felicitari.planteazainromania.ro" target="_blank" style="font-family: 'Inter';
                        font-style: normal;
                        font-weight: 400;
                        font-size: 14px;
                        line-height: 17px;
                        align-items: center;
                        color: #A6CE39;">Click aici!</a>
                  </div><br/><br/>
				   <!--<h2 class="common-titles" style="text-align: center;">Parteneri principali</h5>
				   <a href="https://www.ppdglobal.com/" target="_blank"><img src="img/johnnie.png"/></a>
				   <a href="https://genpact.com" target="_blank"><img src="img/genpact.png"/></a>-->
               </div>
            </div>
         </div>
      </section>
      <section class="common-section">
         <div class="container">
            <div class="row">
               <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                  <div class="row">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <h2 class="common-titles">Ne susțin</h2>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <div class="single-sponcer">
                           <div class="single-sponcer-in">
                              <a href="https://generali.ro" target="_blank"><img src="img/generali.png"/></a>
                           </div>
                        </div>
                     </div>
                  
                     <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <div class="single-sponcer">
                           <div class="single-sponcer-in">
                              <a href="https://www.mars.com" target="_blank"><img src="img/mars.png"/></a>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <div class="single-sponcer">
                           <div class="single-sponcer-in">
							   <a href="https://dhl.ro/" target="_blank"><img src="img/dhl.png"/></a>
                           </div>
                        </div>
                     </div>
                  
                     <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <div class="single-sponcer">
                           <div class="single-sponcer-in">
                              <a href="https://velpitar.ro/" target="_blank"><img src="img/bimbo.png"/></a>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <div class="single-sponcer">
                           <div class="single-sponcer-in">
							  <a href="https://premierenergy.ro/" target="_blank"><img src="img/premier.png"/></a>
                           </div>
                        </div>
                     </div>
					 <div class="col-lg-6 col-md-6 col-sm-6 col-6">
                        <div class="single-sponcer">
                           <div class="single-sponcer-in">
                              <a href="https://tramar.ro" target="_blank"><img src="img/tramar.png"/></a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                  <div class="row">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <h2 class="common-titles">Cam așa a fost la alte ediții</h2>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/1.jpg" style="background: url('img/1.jpg');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/2.jpg" style="background: url('img/2.jpg');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  data-bs-target="#imagem" class="single-gal single-img" data-src="img/3.jpg" style="background: url('img/3.jpg');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/4.jpg" style="background: url('img/4.jpg');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/5.jpg" style="background: url('img/5.jpg');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);" class="single-gal single-img" data-src="img/6.jpg" style="background: url('img/6.jpg');"> 
                        </a>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);" href="#" data-bs-toggle="modal" data-bs-target="#imagem" class="single-gal single-img" data-src="img/7.jpg" style="background: url('img/7.jpg');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/8.jpg" style="background: url('img/8.jpg');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/9.jpg" style="background: url('img/9.jpg');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/10.jpg" style="background: url('img/10.jpg');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/11.jpg" style="background: url('img/11.jpg');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/12.jpg" style="background: url('img/12.jpg');"> 
                        </a>
                     </div>
                  </div>
				   <div class="row">
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);" href="#" data-bs-toggle="modal" data-bs-target="#imagem" class="single-gal single-img" data-src="img/13.png" style="background: url('img/13.png');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/14.png" style="background: url('img/14.png');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/15.png" style="background: url('img/15.png');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/16.png" style="background: url('img/16.png');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/17.png" style="background: url('img/17.png');"> 
                        </a>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-4 col-6">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="img/18.png" style="background: url('img/18.png');"> 
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <section class="common-section not-slider">
         <div class="container">
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <div class="slider-wrap">
                     <h3>Cum te poți implica (persoane fizice)</h3>
                     <div class="slider-main">
                        <ul class="row">
                           <li class="col-lg-4 col-md-4 col-sm-4 col-12">
                              <div class="slider-icon float-start no-ts">
                                 <div class="slider-svg">
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <circle cx="18" cy="18" r="18" fill="#FFB648"/>
                                       <path d="M21.64 15.02C22.19 13.55 23.07 12.24 24.2 11.19C24.58 10.83 24.24 10.19 23.74 10.34C20.42 11.32 17.99 14.39 18 18.03C18.95 16.75 20.2 15.72 21.64 15.02ZM17.42 12.85C16.82 11.29 15.79 9.94004 14.46 8.98004C14.04 8.68004 13.5 9.17004 13.74 9.63004C14.54 11.15 15 12.88 15 14.71C15 14.92 14.97 15.12 14.96 15.32C15.39 15.56 15.79 15.84 16.18 16.14C16.39 14.96 16.83 13.85 17.42 12.85ZM18 24H9C8.45 24 8 23.55 8 23C8 22.45 8.45 22 9 22H13.75C13.18 19.81 11.71 17.98 9.75 16.94C9.59 16.86 9.49 16.69 9.49 16.5C9.49 16.23 9.71 16.01 9.98 16C9.99 16 10 16 10 16C14.42 16 18 19.58 18 24ZM26.26 16.94C24.3 17.98 22.82 19.81 22.26 22H27C27.55 22 28 22.45 28 23C28 23.55 27.55 24 27 24H22H20C20 23.32 19.93 22.65 19.8 22C19.65 21.28 19.42 20.58 19.13 19.93C20.52 17.58 23.07 16 26 16C26.01 16 26.02 16 26.02 16C26.29 16 26.51 16.23 26.51 16.5C26.52 16.69 26.41 16.85 26.26 16.94Z" fill="white"/>
                                    </svg>
                                 </div>
                                 <div class="slider-icon-text">
                                 </div>
                              </div>
                              <div class=" float-start">
                                 <h5 style="color: #FFB648;">
<!-- <a href="#" data-bs-toggle="modal" data-bs-target="#utilizator">25 de arbori</a>-->
<a href="https://planteazainromania.ro/25-de-arbori-plantari-la-tine-acasa.php">25 de arbori</a>
</h5>
                                 <p>Știi tu un teren unde vrei
                                    să plantezi? Noi îți trimitem
                                    arborii, tu cu prietenii tăi
                                    vă ocupați de acțiune
                                 </p>
                              </div>
                              <div class="slider-link text-end">
                                 <!--<a href="#" data-bs-toggle="modal" data-bs-target="#utilizator">
                                    detalii 
                                    <svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M2.13672 5.49219H3.1875V3.375H5.30469V2.32422H3.1875V0.210937H2.13672V2.32422H0.0234375V3.375H2.13672V5.49219Z" fill="#4BDE97"/>
                                    </svg>
                                 </a>-->
<a href="https://planteazainromania.ro/25-de-arbori-plantari-la-tine-acasa.php">
                                    detalii 
                                    <svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M2.13672 5.49219H3.1875V3.375H5.30469V2.32422H3.1875V0.210937H2.13672V2.32422H0.0234375V3.375H2.13672V5.49219Z" fill="#4BDE97"/>
                                    </svg>
                                 </a>
                              </div>
                           </li>
                           <li class="col-lg-4 col-md-4 col-sm-4 col-12">
                              <div class="slider-icon float-start no-ts">
                                 <div class="slider-svg">
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <circle cx="18" cy="18" r="18" fill="#FFB648"/>
                                       <path d="M21.64 15.02C22.19 13.55 23.07 12.24 24.2 11.19C24.58 10.83 24.24 10.19 23.74 10.34C20.42 11.32 17.99 14.39 18 18.03C18.95 16.75 20.2 15.72 21.64 15.02ZM17.42 12.85C16.82 11.29 15.79 9.94004 14.46 8.98004C14.04 8.68004 13.5 9.17004 13.74 9.63004C14.54 11.15 15 12.88 15 14.71C15 14.92 14.97 15.12 14.96 15.32C15.39 15.56 15.79 15.84 16.18 16.14C16.39 14.96 16.83 13.85 17.42 12.85ZM18 24H9C8.45 24 8 23.55 8 23C8 22.45 8.45 22 9 22H13.75C13.18 19.81 11.71 17.98 9.75 16.94C9.59 16.86 9.49 16.69 9.49 16.5C9.49 16.23 9.71 16.01 9.98 16C9.99 16 10 16 10 16C14.42 16 18 19.58 18 24ZM26.26 16.94C24.3 17.98 22.82 19.81 22.26 22H27C27.55 22 28 22.45 28 23C28 23.55 27.55 24 27 24H22H20C20 23.32 19.93 22.65 19.8 22C19.65 21.28 19.42 20.58 19.13 19.93C20.52 17.58 23.07 16 26 16C26.01 16 26.02 16 26.02 16C26.29 16 26.51 16.23 26.51 16.5C26.52 16.69 26.41 16.85 26.26 16.94Z" fill="white"/>
                                    </svg>
                                 </div>
                                 <div class="slider-icon-text">
                                 </div>
                              </div>
                              <div class="float-start">
                                 <h5 style="color: #FFB648;"><a href="https://felicitari.planteazainromania.ro">E-felicitari</a></h5>
                                 <p>De ce un buchet de flori sau altceva? Mai bine, trimite o felicitare și fă cadou un arbore!<br/><br/>
                                 </p>
                              </div>
                              <div class="slider-link text-end">
                                 <a href="https://felicitari.planteazainromania.ro">E-felicitari
                                    detalii </a>
                                    <svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M2.13672 5.49219H3.1875V3.375H5.30469V2.32422H3.1875V0.210937H2.13672V2.32422H0.0234375V3.375H2.13672V5.49219Z" fill="#4BDE97"/>
                                    </svg>
                                 </a>
                              </div>
                           </li>
                           <li class="col-lg-4 col-md-4 col-sm-4 col-12">
                              <div class="slider-icon float-start has-ts">
                                 <div class="slider-svg">
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <circle cx="18" cy="18" r="18" fill="#F26464"/>
                                       <path d="M22 10C22 8.89 22.89 8 24 8C25.11 8 26 8.89 26 10C26 11.11 25.11 12 24 12C22.89 12 22 11.11 22 10ZM26 27V22H27.11C27.79 22 28.27 21.33 28.06 20.68L25.96 14.37C25.68 13.55 24.92 13 24.06 13H23.94C23.08 13 22.31 13.55 22.04 14.37L21.18 16.95C22.26 17.55 23 18.68 23 20V28H25C25.55 28 26 27.55 26 27ZM18.5 17.5C19.33 17.5 20 16.83 20 16C20 15.17 19.33 14.5 18.5 14.5C17.67 14.5 17 15.17 17 16C17 16.83 17.67 17.5 18.5 17.5ZM11.5 12C12.61 12 13.5 11.11 13.5 10C13.5 8.89 12.61 8 11.5 8C10.39 8 9.5 8.89 9.5 10C9.5 11.11 10.39 12 11.5 12ZM13.5 27V21H14C14.55 21 15 20.55 15 20V15C15 13.9 14.1 13 13 13H10C8.9 13 8 13.9 8 15V20C8 20.55 8.45 21 9 21H9.5V27C9.5 27.55 9.95 28 10.5 28H12.5C13.05 28 13.5 27.55 13.5 27ZM16 20V23C16 23.55 16.45 24 17 24V27C17 27.55 17.45 28 18 28H19C19.55 28 20 27.55 20 27V24C20.55 24 21 23.55 21 23V20C21 19.18 20.32 18.5 19.5 18.5H17.5C16.68 18.5 16 19.18 16 20Z" fill="white"/>
                                    </svg>
                                 </div>
                              </div>
                              <div class="float-start">
                                 <h5 style="color: #F26464;"><a href="#" data-bs-toggle="modal" data-bs-target="#inscriere">Acțiuni de voluntariat</a></h5>
                                 <p>Te invităm alături de noi
                                    la acțiunile pe care le 
                                    organizăm de 2 ori pe an.
                                    Lista o ai mai sus, inscrie-te acum
                                 </p>
                              </div>
                              <div class="slider-link text-end">
                                 <a href="#" data-bs-toggle="modal" data-bs-target="#inscriere">
                                    detalii 
                                    <svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M2.13672 5.49219H3.1875V3.375H5.30469V2.32422H3.1875V0.210937H2.13672V2.32422H0.0234375V3.375H2.13672V5.49219Z" fill="#4BDE97"/>
                                    </svg>
                                 </a>
                              </div>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <div class="slider-wrap">
                     <h3>Cum te poți implica (companii)</h3>
                     <div class="slider-main">
                        <ul class="row">
                           <li class="col-lg-6 col-md-6 col-sm-6 col-12">
                              <div class="slider-icon float-start no-ts">
                                 <div class="slider-svg">
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <circle cx="18" cy="18" r="18" fill="#48DEFF"/>
                                       <path d="M28 15H23.21L18.82 8.43005C18.42 7.84005 17.55 7.84005 17.16 8.43005L12.77 15H8C7.45 15 7 15.45 7 16C7 16.09 7.01 16.18 7.04 16.27L9.58 25.5401C9.81 26.3801 10.58 27 11.5 27H24.5C25.42 27 26.19 26.3801 26.43 25.5401L28.97 16.27L29 16C29 15.45 28.55 15 28 15ZM17.99 10.79L20.8 15H15.18L17.99 10.79ZM18 23C16.9 23 16 22.1 16 21C16 19.9 16.9 19 18 19C19.1 19 20 19.9 20 21C20 22.1 19.1 23 18 23Z" fill="white"/>
                                    </svg>
                                 </div>
                                 <div class="slider-icon-text">
                                 </div>
                              </div>
                              <div class=" float-start">
                                 <h5 style="color: #48DEFF;"><a href="#" data-bs-toggle="modal" data-bs-target="#inscriere2">Magazine ecommerce</a></h5>
                                 <p>Ai un eshop și vrei să 
                                    salvezi mediul? Acesta este
                                    modalitatea cea mai simplă
                                    pentru tine
                                 </p>
                              </div>
                              <div class="slider-link text-end">
                                 <a href="#" data-bs-toggle="modal" data-bs-target="#inscriere2">
                                    detalii 
                                    <svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M2.13672 5.49219H3.1875V3.375H5.30469V2.32422H3.1875V0.210937H2.13672V2.32422H0.0234375V3.375H2.13672V5.49219Z" fill="#4BDE97"/>
                                    </svg>
                                 </a>
                              </div>
                           </li>
                           <li class="col-lg-6 col-md-6 col-sm-6 col-12">
                              <div class="slider-icon float-start has-ts">
                                 <div class="slider-svg">
                                    <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <circle cx="18" cy="18" r="18" fill="#2F49D1"/>
                                       <path d="M21.0375 14.5L19.2 8.44995C18.8375 7.26245 17.1625 7.26245 16.8125 8.44995L14.9625 14.5H9.40001C8.18751 14.5 7.68751 16.0625 8.67501 16.7625L13.225 20.0124L11.4375 25.775C11.075 26.9375 12.425 27.875 13.3875 27.1374L18 23.6374L22.6125 27.15C23.575 27.8874 24.925 26.9499 24.5625 25.7875L22.775 20.025L27.325 16.775C28.3125 16.0625 27.8125 14.5125 26.6 14.5125H21.0375V14.5Z" fill="white"/>
                                    </svg>
                                 </div>
                              </div>
                              <div class=" float-start">
                                 <h5 style="color: #2F49D1;"><a href="#" data-bs-toggle="modal" data-bs-target="#pachete">Pachete companii</a></h5>
                                 <p>Cauți modalități de a salva 
                                    mediul? Cauți moduri de
                                    implicare pentru pentru tine
                                    și angajații tăi? 
                                 </p>
                              </div>
                              <div class="slider-link text-end">
                                 <a href="#" data-bs-toggle="modal" data-bs-target="#pachete">
                                    detalii 
                                    <svg width="6" height="6" viewBox="0 0 6 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M2.13672 5.49219H3.1875V3.375H5.30469V2.32422H3.1875V0.210937H2.13672V2.32422H0.0234375V3.375H2.13672V5.49219Z" fill="#4BDE97"/>
                                    </svg>
                                 </a>
                              </div>
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <section class="common-section">
         <div class="container">
            <div class="row">
               <div class="col-lg-5 col-md-5 col-sm-12 col-12" style="display: flex;flex-wrap: wrap;">
                  <div class="slider-wrap">
                     <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                           <h2 class="common-titles">Au scris despre noi</h2>
                        </div>
                     </div>
                     <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                           <div class="single-sponcer" style="background:#FFFFFF; height: auto;">
                              <div class="single-sponcer-in">
                                 <img src="/img/green-report.png" style="width: 100%; height: auto;"/>
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-8 col-8">
                           <div class="single-sponcer" style="background:#FFFFFF; height: auto;">
                              <div class="single-sponcer-in">
                                 <img src="/img/romania-positiva.png" style="width: 100%; height: auto;"/>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                           <div class="single-sponcer" style="background:#FFFFFF; height: auto;">
                              <div class="single-sponcer-in">
                              </div>
                           </div>
                        </div>
                        <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                           <div class="single-sponcer text-start" style="background:#FFFFFF; height: auto;">
                              <div class="single-sponcer-in" >
                                 <svg width="173" height="27" viewBox="0 0 173 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_502_1413)">
                                       <path d="M26.9774 25.6787C33.9227 26.1383 39.8922 20.9106 40.3514 13.9596C40.8105 7.00849 35.5873 1.03402 28.642 0.574448C28.068 0.517001 27.494 0.517001 26.92 0.574448H12.2833C5.33808 1.03402 0.114789 7.06594 0.57398 13.9596C1.03317 20.2787 6.02687 25.2766 12.2833 25.6787H26.9774ZM26.9774 26.2532H12.2833C5.05109 25.7936 -0.459199 19.5319 0.0573904 12.2361C0.459182 5.68721 5.68247 0.459555 12.2833 -1.9921e-05H26.9774C34.2097 -0.459594 40.4661 4.99785 40.9827 12.2361C41.4993 19.4744 35.9316 25.7936 28.6994 26.2532C28.1254 26.3106 27.5514 26.3106 26.9774 26.2532Z" fill="#02A87C"/>
                                       <path d="M23.4761 17.751C24.0501 17.5213 24.6241 17.1766 25.1407 16.8319C28.355 14.4191 29.0438 9.88083 26.633 6.60636C25.2555 4.76806 23.0743 3.67657 20.721 3.67657H15.3255L11.2502 8.50211V22.3468H16.9326V17.751L21.5245 22.3468H28.068L23.4761 17.751ZM20.721 12.6383H16.9326V9.30636H20.721C21.6393 9.30636 22.3855 10.0532 22.3855 10.9723C22.4429 11.834 21.6967 12.5808 20.8358 12.6383H20.721Z" fill="#02A87C"/>
                                       <path d="M11.3076 8.50211L15.3255 3.67657L17.5066 8.50211" fill="#039E75"/>
                                       <path d="M57.6858 14.4192H55.9638V20.3362H58.3172V22.5766H49.8221V20.3362H50.8553C51.2571 20.2787 51.6015 19.934 51.6589 19.4745V6.72128C51.6015 6.26171 51.2571 5.91703 50.8553 5.85958H49.8221V3.56171H58.0876C62.8517 3.56171 65.7216 5.28511 65.7216 8.90426C65.7216 11.4319 64.1718 12.6383 61.3593 13.2128V13.3277C63.4831 13.7298 64.4588 14.5915 65.2624 17.6936L65.779 19.6468C65.8938 20.1638 66.2382 20.3362 66.4678 20.3362H67.3862V22.5766H61.9333L61.0149 17.4064C60.7279 15.1085 59.9817 14.4192 57.6858 14.4192ZM55.9638 6.03192V12.2936H57.9728C60.7853 12.2936 61.3593 10.9723 61.3593 9.13405C61.3593 7.29575 60.7853 6.03192 57.9728 6.03192H55.9638ZM81.0471 16.2H71.4041C71.5763 19.0149 72.8391 20.3362 75.135 20.3362C76.3978 20.4511 77.6032 19.8192 78.2919 18.7851H80.5879V21.3702C79.3825 22.117 77.8328 22.8064 74.7906 22.8064C69.8543 22.8064 67.3288 19.9915 67.3288 15.5106C67.3288 11.0298 70.1987 8.1 74.561 8.1C78.9233 8.1 81.1045 10.283 81.1045 15.1085C81.1045 15.5681 81.0471 16.0851 81.0471 16.2ZM74.561 10.4553C72.8965 10.4553 71.7485 11.4894 71.4615 13.9596H77.0866C76.9718 11.4319 76.1682 10.4553 74.561 10.4553ZM81.6785 27V24.8745H82.6543C82.9987 24.817 83.2857 24.5298 83.2857 24.1851V11.4319C83.2857 11.1447 82.9413 10.6851 82.6543 10.6851H81.5637V8.27234H86.4426C86.9018 8.27234 87.1888 8.61702 87.2462 9.9383C88.3941 8.73192 90.0013 8.1 91.6659 8.1C94.3636 8.1 97.0614 10.0532 97.0614 15.1085C97.0614 20.1638 93.9044 22.2894 90.8623 22.2894C89.5995 22.3468 88.3367 22.0021 87.3036 21.3128V24.8745H89.1403V27H81.6785ZM89.7143 10.9149C88.9107 10.9723 88.0498 11.1447 87.3036 11.4319V19.417C87.9924 19.8766 88.8533 20.1064 89.6569 20.0489C91.2641 20.0489 92.986 19.3021 92.986 15.5106C92.986 11.7192 91.4363 10.9149 89.7143 10.9149ZM102.916 22.8064C100.907 22.8064 99.0703 22.0021 99.0703 19.2447V11.3745C99.0129 11.0298 98.7259 10.7426 98.3815 10.6851H97.4632V8.27234H103.088V17.9809C103.088 19.5319 103.834 19.9915 105.097 19.9915C106.13 19.934 107.164 19.7043 108.082 19.3021V10.6851H106.245V8.27234H112.1V19.5894C112.157 19.934 112.444 20.2787 112.789 20.3362H113.707V22.5766H108.943C108.484 22.5766 108.254 22.2319 108.139 20.7957C106.762 22.1745 104.868 22.8638 102.916 22.8064ZM122.891 22.8064C120.71 22.8064 119.504 22.117 118.586 21.1979C118.184 21.8872 117.61 22.5766 117.266 22.5766H115.027V6.60639C114.97 6.26171 114.683 5.91703 114.338 5.85958H113.305V3.56171H118.356C118.816 3.56171 119.045 3.84894 119.045 4.48086V10.2255C120.193 8.84681 121.858 8.1 123.637 8.1C126.335 8.1 129.09 9.88085 129.09 15.2234C129.09 20.566 125.933 22.8064 122.891 22.8064ZM121.685 10.9149C120.767 10.9723 119.906 11.2021 119.045 11.5468V19.7043C119.791 20.2787 120.71 20.5085 121.628 20.5085C123.293 20.5085 125.015 19.5894 125.015 15.5681C125.015 11.5468 123.465 10.9149 121.685 10.9149ZM129.549 22.5766H137.126V20.3362H135.978C135.633 20.2787 135.346 19.9915 135.346 19.6468V4.48086C135.346 3.84894 135.117 3.56171 134.658 3.56171H129.492V5.85958H130.64C130.984 5.91703 131.271 6.26171 131.328 6.60639V19.6468C131.271 19.9915 130.984 20.2787 130.64 20.3362H129.549V22.5766ZM137.642 22.5766H145.047V20.3362H144.014C143.669 20.2787 143.382 19.9915 143.325 19.6468V9.82341C143.325 8.73192 143.153 8.27234 142.693 8.27234H137.528V10.6851H138.675C138.962 10.6851 139.307 11.1447 139.307 11.4319V19.6468C139.249 19.9915 139.02 20.2787 138.675 20.3362H137.642V22.5766ZM141.316 7.18085C142.464 7.3532 143.554 6.60639 143.784 5.45745C143.956 4.30851 143.21 3.21703 142.062 2.98724C141.832 2.92979 141.603 2.92979 141.373 2.98724C140.225 2.92979 139.249 3.90639 139.192 5.05532V5.11277C139.135 6.26171 140.11 7.2383 141.316 7.18085ZM152.968 22.7489C154.747 22.8064 156.469 22.4043 158.076 21.6V18.7851H156.125C155.436 19.8192 154.231 20.3936 153.025 20.2787C150.729 20.2787 149.581 18.9 149.581 15.5106C149.581 12.1213 150.901 10.6277 153.083 10.6277C155.264 10.6277 155.092 11.0872 155.608 12.0638H158.019V8.78937C156.469 8.27234 154.805 8.04256 153.14 8.1C148.491 8.1 145.506 10.8575 145.506 15.5106C145.506 20.1638 147.974 22.8064 152.968 22.8064V22.7489ZM163.587 22.7489C160.889 22.7489 158.937 21.2553 158.937 18.4404C158.937 15.6255 161.348 14.0745 164.62 14.0745C165.596 14.0745 166.571 14.1894 167.547 14.4192V12.9255C167.547 11.4894 166.801 10.8 165.079 10.8C163.816 10.7426 162.668 11.2021 161.75 12.0638H159.913V9.19149C161.807 8.38724 163.816 8.04256 165.883 8.1C169.613 8.1 171.565 9.24894 171.565 12.5234V19.6468C171.565 19.9915 171.909 20.3362 172.254 20.3362H173V22.2319C172.254 22.634 171.45 22.8064 170.589 22.7489C168.925 22.7489 168.064 22.117 167.719 20.9681C166.686 22.2894 165.309 22.7489 163.587 22.7489ZM165.022 20.3936C165.94 20.3936 166.858 20.0489 167.547 19.417V16.3723C166.858 16.2575 166.17 16.2 165.481 16.2C163.816 16.2 162.84 16.8319 162.84 18.2681C162.84 19.7043 163.701 20.3936 165.022 20.3936Z" fill="#02A87C"/>
                                    </g>
                                    <defs>
                                       <clipPath id="clip0_502_1413">
                                          <rect width="173" height="27" fill="white"/>
                                       </clipPath>
                                    </defs>
                                 </svg>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-7 col-md-7 col-sm-12 col-12">
                  <div class="row">
                     <div class="col-lg-7 col-md-7 col-sm-12 col-12" style="display: flex;flex-wrap: wrap;">
                        <div class="slider-wrap">
                           <h2 class="common-titles">Despre Plantează în România, pe scurt</h2>
                           <p><a href="#" style="color: #A6CE39;">Plantează în România</a> este acțiunea dedicată naturii, îndemnul la educație adresat oamenilor, expresia unității și este un simbol ne ne adună împreună. Ne implicăm în proiecte ce au ca scop rezolvarea unor probleme 
                              ale mediului și creșterea gradului de educație de mediu. 
                              Vrem să ducem mai departe scânteia unui împreună la nivel comunitar.
                           </p>
                        </div>
                     </div>
                     <div class="col-lg-5 col-md-5 col-sm-12 col-12">
                        <div class="slider-wrap">
                           <p>Am plantat, plantăm și vom planta.
                              Dar avem nevoie de tine pentru a
                              ne susține. Iar noi îți trimitem 
                              diploma de susținător
                           </p>
                           <div class="donation text-center">
                              <div class="donation-svg" style="margin-top: 20px; margin-right: 0; margin-bottom: 10px;">
                                 <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle opacity="0.1" cx="30" cy="30" r="30" fill="#E31E24"/>
                                    <path d="M41.49 18.985C37.53 16.285 32.64 17.545 30 20.635C27.36 17.545 22.47 16.27 18.51 18.985C16.41 20.425 15.09 22.855 15 25.42C14.79 31.24 19.95 35.905 27.825 43.06L27.975 43.195C29.115 44.23 30.87 44.23 32.01 43.18L32.175 43.03C40.05 35.89 45.195 31.225 45 25.405C44.91 22.855 43.59 20.425 41.49 18.985V18.985ZM30.15 40.825L30 40.975L29.85 40.825C22.71 34.36 18 30.085 18 25.75C18 22.75 20.25 20.5 23.25 20.5C25.56 20.5 27.81 21.985 28.605 24.04H31.41C32.19 21.985 34.44 20.5 36.75 20.5C39.75 20.5 42 22.75 42 25.75C42 30.085 37.29 34.36 30.15 40.825Z" fill="#E31E24"/>
                                 </svg>
                              </div>
                              <h2 class="common-titles" style="margin-bottom: 0;">Donează acum!</h2>
                              <a href="#" data-bs-toggle="modal" data-bs-target="#doneaza" class="donation-text" style="font-family: 'Inter';
                                 font-style: normal;
                                 font-weight: 400;
                                 font-size: 14px;
                                 line-height: 17px;
                                 align-items: center;
                                 color: #A6CE39;">
                              Click aici!
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!--section class="common-section">
         <div class="container">
             <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                 <div class="donation text-center">
                     <div class="donation-in">
                         <div class="donation-svg float-start">
                             <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                             <circle opacity="0.1" cx="30" cy="30" r="30" fill="#E31E24"/>
                             <path d="M41.49 18.985C37.53 16.285 32.64 17.545 30 20.635C27.36 17.545 22.47 16.27 18.51 18.985C16.41 20.425 15.09 22.855 15 25.42C14.79 31.24 19.95 35.905 27.825 43.06L27.975 43.195C29.115 44.23 30.87 44.23 32.01 43.18L32.175 43.03C40.05 35.89 45.195 31.225 45 25.405C44.91 22.855 43.59 20.425 41.49 18.985V18.985ZM30.15 40.825L30 40.975L29.85 40.825C22.71 34.36 18 30.085 18 25.75C18 22.75 20.25 20.5 23.25 20.5C25.56 20.5 27.81 21.985 28.605 24.04H31.41C32.19 21.985 34.44 20.5 36.75 20.5C39.75 20.5 42 22.75 42 25.75C42 30.085 37.29 34.36 30.15 40.825Z" fill="#E31E24"/>
                             </svg>
                         </div>
                         <a href="#" data-bs-toggle="modal" data-bs-target="#doneaza" class="donation-text float-start">
                             <p>iar daca nu ți se potrivește</p>
                             <p>nici o propunere, atunci</p>
                             <h6>Donează</h6>
                         </a>
                     </div>
                 </div>
             </div>
         </div>
         </section-->
      <footer>
         <div class="container">
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <div class="footer-menu">
                     <ul>
                        <li>
                           <a href="#" data-bs-toggle="modal" data-bs-target="#desprenoi">Despre noi</a>
                        </li>
                        <li>
                           <a href="#" data-bs-toggle="modal" data-bs-target="#contact">Contact</a>
                        </li>
                        <li>
                           <a href="#" data-bs-toggle="modal" data-bs-target="#tandc">Termeni și condiții</a>
                        </li>
                        <li>
                           <a href="#" data-bs-toggle="modal" data-bs-target="#pandc">Politica de confidențialitate</a>
                        </li>
                     </ul>
                  </div>
                  <div class="footer-copyright text-start">
                     <p>2016 - 2022 Toate drepturile Creștem România Împreună</p>
                  </div>
               </div>
               <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <div class="row">
                     <div class="col-lg-5 col-md-5 col-sm-12 col-12">
                        <p style="font-family: 'Inter';
                           font-style: normal;
                           font-weight: 500;
                           font-size: 12px;
                           line-height: 140%;
                           /* identical to box height, or 17px */
                           letter-spacing: -0.3px;
                           color: #B9B9B9;" class="text-end">Vezi și celelalte proiecte ale noastre:</p>
                     </div>
                     <div class="col-lg-7 col-md-7 col-sm-12 col-12">
                        <div class="row">
                           <div class="col-lg-4 col-md-4 col-sm-12 col-12">
                              <div class="text-end" style="padding-top: 10px;">
                                <a href="https://eco4.ro" target="_blank"> <svg width="61" height="23" viewBox="0 0 61 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g opacity="0.15">
                                       <path d="M15.9068 14.0116C15.9068 14.441 15.8788 14.8704 15.8228 15.2998H5.43297C5.48898 16.1586 5.72235 16.8027 6.13309 17.2321C6.5625 17.6429 7.10393 17.8482 7.75738 17.8482C8.67221 17.8482 9.32566 17.4375 9.71773 16.616H15.5708C15.3281 17.6989 14.852 18.6697 14.1425 19.5285C13.4517 20.3687 12.5742 21.0315 11.5101 21.5169C10.4459 22.0023 9.26965 22.245 7.98142 22.245C6.43181 22.245 5.05023 21.9183 3.83668 21.2648C2.6418 20.6114 1.69897 19.6779 1.00818 18.4643C0.33606 17.2508 0 15.8225 0 14.1796C0 12.5366 0.33606 11.1177 1.00818 9.92282C1.6803 8.70927 2.6138 7.77577 3.80868 7.12232C5.02223 6.46888 6.41314 6.14215 7.98142 6.14215C9.53103 6.14215 10.9033 6.45954 12.0982 7.09432C13.293 7.7291 14.2265 8.64393 14.8987 9.83881C15.5708 11.015 15.9068 12.4059 15.9068 14.0116ZM10.3058 12.6393C10.3058 11.9672 10.0818 11.4444 9.63372 11.071C9.18564 10.679 8.62554 10.4829 7.95342 10.4829C7.2813 10.4829 6.73053 10.6696 6.30112 11.043C5.87171 11.3978 5.59166 11.9298 5.46097 12.6393H10.3058Z" fill="black"/>
                                       <path d="M15.4306 14.1796C15.4306 12.5553 15.7666 11.1364 16.4387 9.92282C17.1109 8.70927 18.0444 7.77577 19.2392 7.12232C20.4528 6.46888 21.8344 6.14215 23.384 6.14215C25.3817 6.14215 27.062 6.69292 28.4249 7.79445C29.7878 8.8773 30.6653 10.3989 31.0573 12.3593H25.2323C24.8963 11.3324 24.2428 10.819 23.272 10.819C22.5812 10.819 22.0304 11.1084 21.6197 11.6871C21.2276 12.2472 21.0316 13.0781 21.0316 14.1796C21.0316 15.2811 21.2276 16.1213 21.6197 16.7C22.0304 17.2788 22.5812 17.5682 23.272 17.5682C24.2615 17.5682 24.9149 17.0548 25.2323 16.0279H31.0573C30.6653 17.9696 29.7878 19.4912 28.4249 20.5927C27.062 21.6943 25.3817 22.245 23.384 22.245C21.8344 22.245 20.4528 21.9183 19.2392 21.2648C18.0444 20.6114 17.1109 19.6779 16.4387 18.4643C15.7666 17.2508 15.4306 15.8225 15.4306 14.1796Z" fill="black"/>
                                       <path d="M38.8205 22.245C37.2522 22.245 35.8426 21.9183 34.5917 21.2648C33.3595 20.6114 32.3886 19.6779 31.6792 18.4643C30.9697 17.2508 30.615 15.8225 30.615 14.1796C30.615 12.5553 30.9697 11.1364 31.6792 9.92282C32.4073 8.70927 33.3875 7.77577 34.6197 7.12232C35.8706 6.46888 37.2802 6.14215 38.8485 6.14215C40.4167 6.14215 41.817 6.46888 43.0492 7.12232C44.3001 7.77577 45.2803 8.70927 45.9897 9.92282C46.7179 11.1364 47.0819 12.5553 47.0819 14.1796C47.0819 15.8039 46.7179 17.2321 45.9897 18.4643C45.2803 19.6779 44.3001 20.6114 43.0492 21.2648C41.7983 21.9183 40.3887 22.245 38.8205 22.245ZM38.8205 17.4842C39.5859 17.4842 40.2207 17.2041 40.7248 16.644C41.2476 16.0653 41.5089 15.2438 41.5089 14.1796C41.5089 13.1154 41.2476 12.3032 40.7248 11.7431C40.2207 11.183 39.5953 10.903 38.8485 10.903C38.1017 10.903 37.4762 11.183 36.9721 11.7431C36.468 12.3032 36.216 13.1154 36.216 14.1796C36.216 15.2624 36.4587 16.0839 36.9441 16.644C37.4295 17.2041 38.055 17.4842 38.8205 17.4842Z" fill="black"/>
                                    </g>
                                    <path d="M47.3138 13.6171V9.6751L53.6636 0.619141H58.7563V9.52594H60.2905V13.6171H58.7563V15.961H53.9833V13.6171H47.3138ZM54.3668 6.0101L52.0655 9.52594H54.3668V6.0101Z" fill="#A6CE39"/>
                                 </svg></a>
                              </div>
                           </div>
                           <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                              <div class="text-end">
<a href="https://ecotrack.ro" target="_blank">                                 
<svg width="156" height="41" viewBox="0 0 156 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M18.2276 4.7453C18.2378 4.78729 18.2378 4.82928 18.2378 4.88177V4.87128C18.3086 3.78994 18.1365 2.63511 17.8429 1.62726C17.6607 1.04984 17.3265 0.556417 16.9317 0.0839875C21.8928 3.96841 21.7612 7.66386 19.8577 11.8002C21.7713 7.63237 21.9029 3.91592 16.8405 0C14.4005 10.8239 1.18762 11.3908 0.651001 22.8761C0.651001 31.0334 9.76332 33.931 11.3732 40.0411C11.3124 39.7996 11.2618 39.5476 11.2112 39.3062C9.47982 35.7577 8.67996 32.4192 8.71034 29.1227C8.71034 29.1017 8.70021 29.0912 8.69009 29.0702C8.69009 29.1332 8.69009 29.2067 8.69009 29.2697C6.92837 27.8629 5.02491 25.6687 5.02491 22.8131C5.02491 14.8658 17.3772 10.8239 18.1871 5.45919C18.177 5.52218 18.1669 5.58517 18.1568 5.64816C18.1871 5.46969 18.2074 5.29121 18.2175 5.11274C18.2276 5.07075 18.2276 5.02875 18.2378 4.98676L18.2276 5.04975C18.2378 4.94477 18.2378 4.85028 18.2276 4.7453ZM18.5415 14.3304C18.6124 14.2149 18.6833 14.0889 18.7541 13.9734C18.6833 14.0994 18.6124 14.2149 18.5415 14.3304Z" fill="#7EAC00"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M18.1973 5.43824C18.2175 5.39624 18.2378 5.35425 18.258 5.30176C18.42 12.6822 8.36609 18.9077 8.69008 29.2697C6.92836 27.8629 5.0249 25.6687 5.0249 22.8132C5.0249 14.8658 17.3974 10.8239 18.1973 5.43824Z" fill="#BCFF78"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M18.2377 4.87133C18.8149 12.3987 8.49769 18.6243 8.69007 29.0702C8.70019 29.0912 8.71032 29.1017 8.71032 29.1227C8.67994 32.4192 9.4798 35.7577 11.2111 39.3062C7.08022 19.4642 30.185 10.446 16.9317 0.0840454C17.3265 0.556475 17.6606 1.0499 17.8429 1.62732C18.1365 2.63517 18.3086 3.78999 18.2377 4.87133ZM18.1568 5.64822C18.1973 5.42775 18.2276 5.20728 18.2377 4.98682C18.2276 5.02881 18.2276 5.07081 18.2175 5.1128C18.2074 5.29127 18.1871 5.46975 18.1568 5.64822Z" fill="#A6CE39"/>
                                    <g opacity="0.15">
                                       <path d="M38.9835 23.1256C38.9835 23.5375 38.9567 23.9493 38.9032 24.3611H28.9764C29.0299 25.1848 29.2529 25.8026 29.6453 26.2144C30.0556 26.6083 30.5729 26.8053 31.1972 26.8053C32.0713 26.8053 32.6956 26.4114 33.0702 25.6235H38.6624C38.4305 26.6621 37.9756 27.5932 37.2978 28.4168C36.6378 29.2226 35.7994 29.8583 34.7827 30.3238C33.7659 30.7894 32.6421 31.0222 31.4113 31.0222C29.9307 31.0222 28.6107 30.7088 27.4513 30.0821C26.3096 29.4554 25.4088 28.5601 24.7488 27.3962C24.1066 26.2323 23.7856 24.8625 23.7856 23.2868C23.7856 21.711 24.1066 20.3502 24.7488 19.2042C25.391 18.0403 26.2829 17.145 27.4245 16.5183C28.584 15.8916 29.9129 15.5782 31.4113 15.5782C32.8918 15.5782 34.2029 15.8826 35.3445 16.4914C36.4862 17.1003 37.3781 17.9776 38.0202 19.1236C38.6624 20.2517 38.9835 21.5857 38.9835 23.1256ZM33.6321 21.8095C33.6321 21.1649 33.418 20.6635 32.9899 20.3054C32.5618 19.9294 32.0267 19.7414 31.3845 19.7414C30.7424 19.7414 30.2161 19.9204 29.8059 20.2786C29.3956 20.6188 29.128 21.1291 29.0032 21.8095H33.6321Z" fill="black"/>
                                       <path d="M40.2735 23.2868C40.2735 21.729 40.5946 20.3681 41.2367 19.2042C41.8789 18.0403 42.7708 17.145 43.9124 16.5183C45.0719 15.8916 46.3919 15.5782 47.8724 15.5782C49.7811 15.5782 51.3865 16.1065 52.6887 17.1629C53.9909 18.2015 54.8292 19.6608 55.2038 21.5409H49.6384C49.3173 20.5561 48.693 20.0637 47.7654 20.0637C47.1054 20.0637 46.5792 20.3412 46.1868 20.8963C45.8122 21.4335 45.6249 22.2303 45.6249 23.2868C45.6249 24.3432 45.8122 25.149 46.1868 25.7041C46.5792 26.2592 47.1054 26.5367 47.7654 26.5367C48.7108 26.5367 49.3351 26.0443 49.6384 25.0595H55.2038C54.8292 26.9217 53.9909 28.381 52.6887 29.4375C51.3865 30.4939 49.7811 31.0222 47.8724 31.0222C46.3919 31.0222 45.0719 30.7088 43.9124 30.0821C42.7708 29.4554 41.8789 28.5601 41.2367 27.3962C40.5946 26.2323 40.2735 24.8625 40.2735 23.2868Z" fill="black"/>
                                       <path d="M64.366 31.0222C62.8676 31.0222 61.5208 30.7088 60.3257 30.0821C59.1484 29.4554 58.2208 28.5601 57.543 27.3962C56.8651 26.2323 56.5262 24.8625 56.5262 23.2868C56.5262 21.729 56.8651 20.3681 57.543 19.2042C58.2387 18.0403 59.1752 17.145 60.3525 16.5183C61.5476 15.8916 62.8944 15.5782 64.3927 15.5782C65.8911 15.5782 67.229 15.8916 68.4063 16.5183C69.6014 17.145 70.5379 18.0403 71.2158 19.2042C71.9114 20.3681 72.2593 21.729 72.2593 23.2868C72.2593 24.8446 71.9114 26.2144 71.2158 27.3962C70.5379 28.5601 69.6014 29.4554 68.4063 30.0821C67.2111 30.7088 65.8644 31.0222 64.366 31.0222ZM64.366 26.4561C65.0974 26.4561 65.7038 26.1875 66.1855 25.6504C66.6849 25.0953 66.9347 24.3074 66.9347 23.2868C66.9347 22.2661 66.6849 21.4872 66.1855 20.95C65.7038 20.4129 65.1063 20.1443 64.3927 20.1443C63.6792 20.1443 63.0817 20.4129 62.6 20.95C62.1184 21.4872 61.8776 22.2661 61.8776 23.2868C61.8776 24.3253 62.1095 25.1132 62.5733 25.6504C63.0371 26.1875 63.6346 26.4561 64.366 26.4561Z" fill="black"/>
                                       <path d="M76.9349 31.049C76.0073 31.049 75.2581 30.7983 74.6873 30.297C74.1343 29.7777 73.8578 29.1241 73.8578 28.3363C73.8578 27.5484 74.1343 26.8948 74.6873 26.3756C75.2581 25.8563 76.0073 25.5967 76.9349 25.5967C77.8446 25.5967 78.5759 25.8563 79.1289 26.3756C79.6997 26.8948 79.9851 27.5484 79.9851 28.3363C79.9851 29.1062 79.6997 29.7508 79.1289 30.2701C78.5759 30.7894 77.8446 31.049 76.9349 31.049Z" fill="black"/>
                                       <path d="M91.2975 26.3487V30.8342H89.0231C85.188 30.8342 83.2704 28.9272 83.2704 25.1132V20.1443H81.4242V15.7663H83.2704V12.1134H88.5415V15.7663H91.2707V20.1443H88.5415V25.1938C88.5415 25.6056 88.6307 25.9011 88.8091 26.0801C89.0053 26.2592 89.3264 26.3487 89.7723 26.3487H91.2975Z" fill="black"/>
                                       <path d="M98.9472 18.4253C99.5359 17.5658 100.249 16.8854 101.088 16.384C101.926 15.8826 102.827 15.632 103.79 15.632V21.2455H102.319C101.177 21.2455 100.33 21.4693 99.7767 21.917C99.2237 22.3646 98.9472 23.1435 98.9472 24.2537V30.8342H93.7029V15.7663H98.9472V18.4253Z" fill="black"/>
                                       <path d="M104.814 23.2868C104.814 21.729 105.091 20.3681 105.644 19.2042C106.214 18.0403 106.981 17.145 107.945 16.5183C108.926 15.8916 110.014 15.5782 111.209 15.5782C112.244 15.5782 113.136 15.7842 113.885 16.196C114.634 16.6078 115.214 17.1629 115.624 17.8613V15.7663H120.868V30.8342H115.624V28.7392C115.214 29.4375 114.625 29.9926 113.858 30.4044C113.109 30.8162 112.226 31.0222 111.209 31.0222C110.014 31.0222 108.926 30.7088 107.945 30.0821C106.981 29.4554 106.214 28.5601 105.644 27.3962C105.091 26.2144 104.814 24.8446 104.814 23.2868ZM115.624 23.2868C115.624 22.3199 115.356 21.5588 114.821 21.0038C114.304 20.4487 113.662 20.1711 112.895 20.1711C112.11 20.1711 111.459 20.4487 110.941 21.0038C110.424 21.5409 110.165 22.3019 110.165 23.2868C110.165 24.2537 110.424 25.0237 110.941 25.5967C111.459 26.1517 112.11 26.4293 112.895 26.4293C113.662 26.4293 114.304 26.1517 114.821 25.5967C115.356 25.0416 115.624 24.2716 115.624 23.2868Z" fill="black"/>
                                       <path d="M123 23.2868C123 21.729 123.322 20.3681 123.964 19.2042C124.606 18.0403 125.498 17.145 126.639 16.5183C127.799 15.8916 129.119 15.5782 130.599 15.5782C132.508 15.5782 134.114 16.1065 135.416 17.1629C136.718 18.2015 137.556 19.6608 137.931 21.5409H132.365C132.044 20.5561 131.42 20.0637 130.492 20.0637C129.832 20.0637 129.306 20.3412 128.914 20.8963C128.539 21.4335 128.352 22.2303 128.352 23.2868C128.352 24.3432 128.539 25.149 128.914 25.7041C129.306 26.2592 129.832 26.5367 130.492 26.5367C131.438 26.5367 132.062 26.0443 132.365 25.0595H137.931C137.556 26.9217 136.718 28.381 135.416 29.4375C134.114 30.4939 132.508 31.0222 130.599 31.0222C129.119 31.0222 127.799 30.7088 126.639 30.0821C125.498 29.4554 124.606 28.5601 123.964 27.3962C123.322 26.2323 123 24.8625 123 23.2868Z" fill="black"/>
                                       <path d="M149.501 30.8342L145.354 24.6566V30.8342H140.109V10.9585H145.354V21.6752L149.501 15.7663H155.789L149.876 23.3405L155.896 30.8342H149.501Z" fill="black"/>
                                    </g>
                                 </svg></a>
                              </div>
                           </div>
                        </div>
                     </div>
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
         
         <a href="#" data-bs-toggle="modal" data-bs-target="#doneaza">Donează</a>
         
         <a href="#" data-bs-toggle="modal" data-bs-target="#contact">Contact</a>
         
         <a href="#" data-bs-toggle="modal" data-bs-target="#desprenoi">Despre noi</a>
         
         <a href="#" data-bs-toggle="modal" data-bs-target="#imagem">image</a-->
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
#map-din {
    position: relative;
    overflow: hidden;
    opacity: 1;
    min-height: 400px;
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
      <!--models-->
    

      <div class="modal fade" id="utilizator" tabindex="-1" aria-labelledby="utilizatorModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title arbori25_pasul_1">25 de arbori - Pasul 1/2</h5>
                  <h5 class="modal-title arbori25_pasul_2">25 de arbori - Pasul 2/2</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="50_arbori" method="POST" action="">
          <input type="hidden" name="action" value="50_arbori">
                     <div class="container pasul_unu">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text">
                                 <strong class="cum_functioneaza">Cum funcționează:</strong>              
                                 <ol>
                                    <li>te înscrii, completând formularul de mai jos</li>
                                    <li>noi îți trimitem puieții (<span style="color:red; font-weight:bold;">transportul il platesti tu, 25lei</span>), în avans, odată cu completarea acestui formular, folosind exclusiv cardul.</li>
                                    <li>faci acțiunea de plantare și ne trimiți poze (îți vom trimite link-ul pe mail)</li>
                                    <li>pe parcursul anului, va trebui să îi mai vizitezi, pentru anumite operațiuni.<br />             Vom reveni cu mail la momentul potrivit. Ne trimiți și de acolo poze, <br />să ne mândrim cu tine. Cu fiecare acțiune câștigi un număr de <a href="#">puncte de implicare socială</a>, iar din al șaselea an, ajungi la maturitate cu depozitul de dioxid de carbon (CO2), din care vei câștiga anual o cantitate a ta.</li>
                                    <li>Este posibil ca la data plantării, să vină și donatori, pe care noi îi alocăm celor care doresc să planteze. Vom face această potrivire automat și vei primi un mail de informare asupra acestui fapt. În acest fel, construim și comunități,unite de dorința de un mediu mai bun. </li>
                                    <li>anual ne trimiți poze, că să ne asigurăm că totul merge ok. În anumite cazuri,
s-ar putea să ai nevoie de completări, dacă unii puieți nu s-au prins. </li>
                                    <li>în al șaselea an, puietul este deja mare și considerăm acțiunea una de succes.</li>
                                 </ol>
                                 <p>Ce părere ai? Te bagi la o treabă de lungă durată?</p>
                              </div>
                           </div>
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
                                       <div class="special-input-wrap">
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
                                          <div class="svg-wrap-input">
                                             <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"/>
                                             </svg>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <select id="inputState" name="localitate" class="form-control input-normal">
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
                              <label for="adresa" class="col-sm-5 col-form-label">Adresa livrare puieti</label>
                              <div class="col-sm-7">
                                 <input type="text" name="adresa" class="form-control-plaintext input-normal" id="adresa" value=""/>
                              </div>
                           </div>
                           <?php if(!empty($editie)){ ?>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-end">               <a href="#" class="form-submit" id="pasulurmator">Pasul Urmator</a>             </div>
                              </div>
                           </div>
                            <?php } else{ ?>
                                 <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-end">                             <a href="#" class="form-submit" id="" disabled>Fond puieti epuizat! Editie inchisa!</a>                         </div>
                              </div>
                           </div>
                            <?php } ?>
                        </div>
                     </div>
                     <div class="container pasul_doi">
                        <div class="pop-content">
            
            
            <div class="form-group row specii">
               <label for="specii" class="col-sm-5 col-form-label">Speciile pe care le
               vreau în pachet</label>
               <div class="col-sm-7">
                <p>Selectează din speciile de mai jos, având grijă să nu depășești numărul de 25 de puieți comandați. Dacă îl vei depăși, nu vei putea finaliza comanda.</p>
                
                
              <?php
              foreach($puieti as $puiet){
                $steps = $puiet['ramase'] / $puiet['pachet'];
                                $pachet = $puiet['pachet'];
                $val = 0;
              ?>
              
                <div class="row">
                 <div class="col-sm-6">
                   <?php echo $puiet['specie']; ?>
                 </div>
                 <div class="col-sm-3">
                  <div class="special-input-wrap">
                     <select data-numespecie="<?php echo $specie['nume']; ?>" data-idspecie="<?php echo $specie['id']; ?>" name="specie[<?php echo $puiet['id']; ?>]" id="specie<?php echo $puiet['id']; ?>" class="form-control input-normal specii_puieti" required="">
                        <option value="0">0</option>
                      <?php for($i = 0; $i < $steps; $i++){ if($i > 4 || $val >= $puiet['ramase']){ break; }     ?> 

                        <option value="<?= $val+$pachet?>"><?= $val+$pachet ?></option>; 
                  <?php   $val = $val+$pachet; }  ?>
                  
                     </select>
                     <div class="svg-wrap-input">
                      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                       <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"></path>
                      </svg>
                     </div>
                  </div>
                 </div>
                 <div class="col-sm-3">
                  puieti
                 </div>
                </div>              
                
              <?php }  ?>
                  <input type="hidden" name="specii_comandate" id="specii_comandate" value="" />
                
                <p class="total_puieti">Total: <span class="total_puieti_numar" id="nrpuietitext">0</span></p>
              </div>
            </div>
                           <div class="row form-group locatiepuieti">
                              <div class="col-5">    <label class="col-form-label form-modal-label">Locul unde ii plantez</label>                                </div>
                              <div class="col-7">
                <p>Selectează locul de plantare cât mai exact, pentru a putea avea o situație cât mai clară a acțiunilor</p>
                                 <div class="row">
                                    <div class="col-12">
                                       <div class="map-container">
                                          <div id="map_wrapper_div">
                                             <div id="map_tuts" class="google-map"></div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                 <div class="row form-group">
                              <div class="col-12">
                                 <div class="form-info text-start">
                                    <div class="row">
                                       <div class="col-12 coordonategps">
                      <span id="eroare_coordonate_voluntar_propus"></span>
                      <label for="coord-gps" id="gps-label" class="gps-coords-eco-proposal">Coordonate GPS</label>
                      <input type="hidden" name="coordonate" id="coordonatexyz" />
                      <input type="hidden" name="adresa_plantare" id="adresa_plantare" />
                      
                    </div>
                                    </div>
                                 </div>
                              </div>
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
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-end">               <a href="#pasul1" id="pasul1btn">< Inapoi</a>  <a href="#" class="form-submit finalizeaza disabledbtn" id="finalizeaza">Finalizeaza</a>             </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <!-- edit 25 arbori -->
      <div class="modal fade" id="edit_1000" tabindex="-1" aria-labelledby="utilizatorModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title">1000 de arbori</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="edit_1000_form" method="POST" action="">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text">
                                 <h6>Cum funcționează:</h6>
                                 <ul>
                                    <li>
                                       <p>te înscrii, completând formularul de mai jos</p>
                                    </li>
                                    <li>
                                       <p>noi îți trimitem puieții (transportul îl platești tu, în jur de 20 de lei)</p>
                                    </li>
                                    <li>
                                       <p>faci acțiunea de plantare și ne trimiți poze (îți vom trimite link-ul pe mail)</p>
                                    </li>
                                    <li>
                                       <p>pe parcursul anului, va trebui sa îi mai vizitezi, pentru anumite operațiuni. Vom reveni cu mail la momentul potrivit. Ne trimiți și de acolo poze, să ne mândrim cu tine</p>
                                    </li>
                                    <li>
                                       <p>anual ne trimiți poze, ca să ne asigurăm că totul merge ok. În anumite cazuri, s-ar putea să ai nevoie de completări de puieți, dacă unii puieți nu s-au prins. </p>
                                    </li>
                                    <li>
                                       <p>în al cincelea an, puietul este deja mare și consideram acțiunea una de succes.</p>
                                    </li>
                                 </ul>
                                 <p>Ce parere ai? Te bagi la o treabă de lungă durată? Facem cea mai mare pădure din România? Împreună!</p>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Nume, prenume</label>
                              <div class="col-sm-7">
                                 <input type="text" name="nume" class="form-control-plaintext input-normal" id="numepre" value="<?= $detalii['nume'] ?>" disabled/>
                                 <input type="hidden" name="action" value="1000_edit">
                                 <input type="hidden" name="email" value="<?= $_GET['email_edit_1000'] ?>">
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                              <div class="col-sm-7">
                                 <input type="email" name="email1" class="form-control-plaintext input-normal" id="adresaemail" value="<?= $detalii['email'] ?>" disabled/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                              <div class="col-sm-7">
                                 <input type="tel" name="telefon" class="form-control-plaintext input-normal" id="adresaemail" value="<?= $detalii['telefon'] ?>" disabled/>
                              </div>
                           </div>
                           <div class="form-group row" style="">
                              <label for="datanasterii" class="col-sm-5 col-form-label">Sunt din</label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <select id="inputState" name="judet" class="form-control input-normal" onchange="make_cities(this.value);" disabled>
                                             <option selected><?= $detalii['judet'] ?></option>
                                             <option value="0">Selectați județul</option>
                                             <?php
                                                $counties = $connection -> fetch_result('SELECT * from counties');
                                                foreach ($counties as $key => $value) { ?>
                                             <option value="<?php echo $value['id'];?>"><?php echo $value['name'];?></option>
                                             <?php }
                                                ?>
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
                                          <select id="inputState" name="localitate" class="form-control input-normal" disabled>
                                             <option selected><?= $data['localitate'] ?></option>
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
                              <label for="adresa" class="col-sm-5 col-form-label">Adresa</label>
                              <div class="col-sm-7">
                                 <input type="text" name="adresa" class="form-control-plaintext input-normal" id="adresa" value=""/>
                              </div>
                           </div>
                           <div class="form-group row" style="display:none;">
                              <label for="datanasterii" class="col-sm-5 col-form-label">Locul unde îi plantez</label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <input type="text" name="coordonate" id="coordonate" onclick="showHarta();"  class="form-control input-normal" value="44.4267674,26.10253839"></input>
                                       </div>
                                    </div>
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <label class="form-check-label" for="coordonate"><span style="color:#A6CE39;"><a onclick="showHarta();" >Click aici si selecteaza locatia exacta</a></span> 
                                          </label>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div id="fixedMapCont" style="visibility: hidden;">
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox[]" type="checkbox" id="inlineFormCheck">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#tandc">termenii și condițiil</a> acestei platforme</span> 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox[]" type="checkbox" id="inlineFormCheck">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#workshop">termenii și condițiile</a> de participare la workshop-ul de plantare</span> 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox[]" type="checkbox" id="inlineFormCheck">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#contract">contractul de voluntariat</a></span> 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-end">
                                    <button class="form-submit" id="1000_edit" type="button">Ma inscriu</button>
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
      <!--  1000 edit -->
      <div class="modal fade" id="edit_25" tabindex="-1" aria-labelledby="utilizatorModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title">25 de arbori</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="edit_25_form" method="POST" action="">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text">
                                 <h6>Cum funcționează:</h6>
                                 <ul>
                                    <li>
                                       <p>te înscrii, completând formularul de mai jos</p>
                                    </li>
                                    <li>
                                       <p>noi îți trimitem puieții (transportul îl platești tu, în jur de 20 de lei)</p>
                                    </li>
                                    <li>
                                       <p>faci acțiunea de plantare și ne trimiți poze (îți vom trimite link-ul pe mail)</p>
                                    </li>
                                    <li>
                                       <p>pe parcursul anului, va trebui sa îi mai vizitezi, pentru anumite operațiuni. Vom reveni cu mail la momentul potrivit. Ne trimiți și de acolo poze, să ne mândrim cu tine</p>
                                    </li>
                                    <li>
                                       <p>anual ne trimiți poze, ca să ne asigurăm că totul merge ok. În anumite cazuri, s-ar putea să ai nevoie de completări de puieți, dacă unii puieți nu s-au prins. </p>
                                    </li>
                                    <li>
                                       <p>în al cincelea an, puietul este deja mare și consideram acțiunea una de succes.</p>
                                    </li>
                                 </ul>
                                 <p>Ce parere ai? Te bagi la o treabă de lungă durată? Facem cea mai mare pădure din România? Împreună!</p>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Nume, prenume</label>
                              <div class="col-sm-7">
                                 <input type="text" name="nume" class="form-control-plaintext input-normal" id="numepre" value="<?= $detalii['nume'] ?>" disabled/>
                                 <input type="hidden" name="action" value="50_edit">
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                              <div class="col-sm-7">
                                 <input type="email" name="email1" class="form-control-plaintext input-normal" id="adresaemail" value="<?= $detalii['email'] ?>" disabled/>
                                 <input type="hidden" name="email" class="form-control-plaintext input-normal" id="adresaemail" value="<?= $detalii['email'] ?>"/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                              <div class="col-sm-7">
                                 <input type="tel" name="telefon" class="form-control-plaintext input-normal" id="adresaemail" value="<?= $detalii['telefon'] ?>" disabled/>
                              </div>
                           </div>
                           <div class="form-group row" style="">
                              <label for="datanasterii" class="col-sm-5 col-form-label">Sunt din</label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <select id="inputState" name="judet" class="form-control input-normal" onchange="make_cities(this.value);" disabled>
                                             <option value="0"><?= $detalii['judet'] ?></option>
                                             <?php
                                                $counties = $connection -> fetch_result('SELECT * from counties');
                                                foreach ($counties as $key => $value) { ?>
                                             <option value="<?php echo $value['id'];?>"><?php echo $value['name'];?></option>
                                             <?php }
                                                ?>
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
                                          <select id="inputState" name="localitate" class="form-control input-normal" disabled>
                                             <option selected><?= $detalii['localitate'] ?></option>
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
                              <label for="adresa" class="col-sm-5 col-form-label">Adresa</label>
                              <div class="col-sm-7">
                                 <input type="text" name="adresa" class="form-control-plaintext input-normal" id="adresa" value=""/>
                              </div>
                           </div>
                           <div class="form-group row" style="display:none;">
                              <label for="datanasterii" class="col-sm-5 col-form-label">Locul unde îi plantez</label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <input type="text" name="coordonate" id="coordonate" onclick="showHarta();"  class="form-control input-normal" value="44.4267674,26.10253839"></input>
                                       </div>
                                    </div>
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <label class="form-check-label" for="coordonate"><span style="color:#A6CE39;"><a onclick="showHarta();" >Click aici si selecteaza locatia exacta</a></span> 
                                          </label>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div id="fixedMapCont" style="visibility: hidden;">
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox[]" type="checkbox" id="check1">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#tandc">termenii și condițiil</a> acestei platforme</span> 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox[]" type="checkbox" id="check2">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#workshop">termenii și condițiile</a> de participare la workshop-ul de plantare</span> 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox[]" type="checkbox" id="check3">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#contract">contractul de voluntariat</a></span> 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <!--
                                 <div class="col-sm-12">
                                     <div class="text-end">
                                       <button class="form-submit" id="50_edit" type="button">Ma inscriu</button>
                                 
                                     </div>
                                 </div>
                                 -->
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade" id="imagini_25" tabindex="-1" aria-labelledby="utilizatorModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title">25 de arbori</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="imagini_25_form" method="POST" action="">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text">
                                 <p>  Te salutam cu mult drag, <br>
                                    dacă vezi această fereastră, înseamnă că puieții au ajuns la tine, iar tu deja i-ai plantat. Este minunat, pentru că acum este momentul să știe toată lumea că ești iubitor de natură, că te vrei să facem împreună CEA MAI MARE PĂDURE DIN ROMÂNIA.<br>
                                    Dar treaba de abia acum începe, pentru că de acum înainte, noua ta familie, are nevoie de tine pentru a se dezvolta. <br> 
                                    Îți vom trimite de 2-3 ori pe an, invitația de a face lucrări de întreținere / de îngrijire a puieților. În principal vor fi trei tipuri de activități: de săpare în jurul acestora, de tăiere a vegetației din jurul acestora, respectiv de udare a puieților.<br>
                                    Fiecare astfel de acțiune aduce cu sine un număr de puncte de implicare socială, despre care o să-ți povestim mai multe într-un newsletter specializat. Și odată cu punctele, ești mai aproape de activa o cantitate de dioxid de carbon, pe care o vei avea anual la dispoziție, începând cu anul VI. Orice lipsă a documentării acestor acțiuni poate duce la pierderea cantității de CO2. Dar nu credem că va fi cazul. <br>
                                    Încă un lucru: începând cu primăvara viitoare, vom lansa o hartă în care vom prezenta toate acțiunile acestea de plantare. Așa vei putea vedea unde am ajuns, unde am plantat, unde avem voluntari ca noi, care vor un mediu mai bun, mai verde<br>
                                    Iar acum, îți mulțumim încă o dată și te felicităm tare mult pentru decizia de a te implica în această cauză care ne privește pe toți.<br>
                                    Cu muuuuuult drag,<br>
                                    echipa Plantează în România
                                 </p>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Nume, prenume</label>
                              <div class="col-sm-7">
                                 <input type="text" name="nume" class="form-control-plaintext input-normal" id="numepre" value="<?= $detalii['nume'] ?>" disabled/>
                                 <input type="hidden" name="action" value="50_imagini">
                                 <input type="hidden" name="id" value="<?= $detalii['id'] ?>">
                                 <input type="hidden" name="id_notificare" value="<?= $_GET['id_notificare'] ?>">
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                              <div class="col-sm-7">
                                 <input type="email" name="email1" class="form-control-plaintext input-normal" id="adresaemail" value="<?= $detalii['email'] ?>" disabled/>
                                 <input type="hidden" name="email" class="form-control-plaintext input-normal" id="adresaemail" value="<?= $detalii['email'] ?>"/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                              <div class="col-sm-7">
                                 <input type="tel" name="telefon" class="form-control-plaintext input-normal" id="adresaemail" value="<?= $detalii['telefon'] ?>" disabled/>
                              </div>
                           </div>
                           <div class="form-group row" style="">
                              <label for="datanasterii" class="col-sm-5 col-form-label">Sunt din</label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <select id="inputState" name="judet" class="form-control input-normal" onchange="make_cities(this.value);" disabled>
                                             <option value="0"><?= $detalii['judet'] ?></option>
                                             <?php
                                                $counties = $connection -> fetch_result('SELECT * from counties');
                                                foreach ($counties as $key => $value) { ?>
                                             <option value="<?php echo $value['id'];?>"><?php echo $value['name'];?></option>
                                             <?php }
                                                ?>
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
                                          <select id="inputState" name="localitate" class="form-control input-normal" disabled>
                                             <option selected><?= $detalii['localitate'] ?></option>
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
                              <label for="adresa" class="col-sm-5 col-form-label">Adresa</label>
                              <div class="col-sm-7">
                                 <input type="text" name="adresa" class="form-control-plaintext input-normal" id="adresa" value="<?= $detalii['adresa'] ?>" disabled/>
                              </div>
                           </div>
                           <div class="form-group row" style="display:none;">
                              <label for="datanasterii" class="col-sm-5 col-form-label">Locul unde îi plantez</label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <input type="text" name="coordonate" id="coordonate" onclick="showHarta();"  class="form-control input-normal" value="44.4267674,26.10253839"></input>
                                       </div>
                                    </div>
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <label class="form-check-label" for="coordonate"><span style="color:#A6CE39;"><a onclick="showHarta();" >Click aici si selecteaza locatia exacta</a></span> 
                                          </label>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div id="fixedMapCont" style="visibility: hidden;">
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Poze de la locatie de dupa plantare</label>
                              <div class="col-sm-7">
                                 <input type="file" name="locatie[]" id="fileToUpload">
                                 <input type="file" name="locatie[]" id="fileToUpload">
                                 <input type="file" name="locatie[]" id="fileToUpload">
                                 <input type="file" name="locatie[]" id="fileToUpload">
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-end">
                                    <button class="form-submit" id="50_imagini" type="button">Incarca</button>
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
      <!-- 100 arbori -->
      <div class="modal fade" id="puieti" tabindex="-1" aria-labelledby="utilizatorModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title">1000 de arbori</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="1000_arbori" enctype="multipart/form-data">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text">
                                 <h6>Cum funcționează:</h6>
                                 <ul>
                                    <li>
                                       <p>te înscrii, completând formularul de mai jos</p>
                                    </li>
                                    <li>
                                       <p>noi îți trimitem puieții (transportul îl platești tu, în jur de 20 de lei)</p>
                                    </li>
                                    <li>
                                       <p>faci acțiunea de plantare și ne trimiți poze (îți vom trimite link-ul pe mail)</p>
                                    </li>
                                    <li>
                                       <p>pe parcursul anului, va trebui sa îi mai vizitezi, pentru anumite operațiuni. Vom reveni cu mail la momentul potrivit. Ne trimiți și de acolo poze, să ne mândrim cu tine</p>
                                    </li>
                                    <li>
                                       <p>anual ne trimiți poze, ca să ne asigurăm că totul merge ok. În anumite cazuri, s-ar putea să ai nevoie de completări de puieți, dacă unii puieți nu s-au prins. </p>
                                    </li>
                                    <li>
                                       <p>în al șaptelea an, puietul este deja mare și consideram acțiunea una de succes.</p>
                                    </li>
                                 </ul>
                                 <p>Ce parere ai? Te bagi la o treabă de lungă durată?</p>
                              </div>
                           </div>
                           <div class="alert alert-success" id="1000-alert" style="display: none;" role="alert">
                              Te-ai inscris cu succes!
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Nume, prenume</label>
                              <div class="col-sm-7">
                                 <input type="text" name="nume" class="form-control-plaintext input-normal" id="numepre" value=""/>
                                 <input type="hidden" name="action" value="1000_arbori">
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                              <div class="col-sm-7">
                                 <input type="email" name="email" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                              <div class="col-sm-7">
                                 <input type="tel" name="telefon" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="datanasterii" class="col-sm-5 col-form-label">Sunt din</label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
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
                                          <div class="svg-wrap-input">
                                             <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"/>
                                             </svg>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <select id="inputState" name="localitate" class="form-control input-normal">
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
                              <label for="adresa" class="col-sm-5 col-form-label">Adresa</label>
                              <div class="col-sm-7">
                                 <input type="text" name="adresa" class="form-control-plaintext input-normal" id="adresa" value=""/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Terenul apartine</label>
                              <div class="col-sm-7">
                                 <div class="special-input-wrap">
                                    <select id="inputState" name="teren" class="form-control input-normal">
                                       <option selected>Selecteaza</option>
                                       <option value="statului">Statului</option>
                                       <option value="privat">Teren privat</option>
                                    </select>
                                    <div class="svg-wrap-input">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"/>
                                       </svg>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Scopul plantarii</label>
                              <div class="col-sm-7">
                                 <div class="special-input-wrap">
                                    <select id="inputState" name="scopul" class="form-control input-normal">
                                       <option selected>Selecteaza</option>
                                       <option value="perdea">Perdea forestiera</option>
                                       <option value="imprejmuire">Imprejmuire teren</option>
                                       <option value="alunecare">Alunecare teren</option>
                                    </select>
                                    <div class="svg-wrap-input">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"/>
                                       </svg>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Suprafata teren</label>
                              <div class="col-sm-7">
                                 <input type="number" name="suprafata" class="form-control-plaintext input-normal" id="adresaemail" value=""/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Ataseaza CF</label>
                              <div class="col-sm-7">
                                 <input type="file" name="fileToUpload" id="fileToUpload">
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Poze de la locatie</label>
                              <div class="col-sm-7">
                                 <input type="file" name="locatie[]" id="fileToUpload" multiple>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="datanasterii" class="col-sm-5 col-form-label">Locul unde îi plantez</label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <input type="text" name="coordonate" id="coordonate1" onclick="showHarta1();"  class="form-control input-normal" value="44.4267674,26.10253839"></input>
                                       </div>
                                    </div>
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <label class="form-check-label" for="coordonate"><span style="color:#A6CE39;"><a onclick="showHarta1();" >Click aici si selecteaza locatia exacta</a></span> 
                                          </label>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div id="fixedMapCont1" style="visibility: hidden;">
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12" style="margin-top:20px;">
                                 <input class="form-check-input" name="checkbox[]" type="checkbox" id="inlineFormCheck">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#tandc">termenii și condițiil</a> acestei platforme</span> 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox[]" type="checkbox" id="inlineFormCheck">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#workshop">termenii și condițiile</a> de participare la workshop-ul de plantare</span> 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox[]" type="checkbox" id="inlineFormCheck">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#contract">contractul de voluntariat</a></span> 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-end">
                                    <button class="form-submit" id="1000_send" type="button">Ma inscriu</button>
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
                  <h5 class="modal-title">Înscriere voluntar <?= $nume_actiune ?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="voluntar_add">
                     <div class="container">
                        <div class="pop-content">
                           <div class="alert alert-success" id="voluntar-alert" style="display: none;" role="alert">
                              Te-ai inscris cu succes!
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Nume, prenume</label>
                              <div class="col-sm-7">
                                 <input type="text" class="form-control-plaintext input-normal" name="name" id="numepre" value="" required/>
                                 <input type="hidden" name="type" value="v" />
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                              <div class="col-sm-7">
                                 <input type="email" class="form-control-plaintext input-normal" name="email" id="adresaemail" value="" required/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                              <div class="col-sm-7">
                                 <input type="tel" class="form-control-plaintext input-normal" name="telefon" id="adresaemail" value="" required/>
                              </div>
                           </div>
                           <!--
                           <div class="form-group row">
                              <label for="datanasterii" class="col-sm-5 col-form-label">Sunt din</label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-6">
                                       <div class="special-input-wrap">
                                          <select id="inputState" name="judet" class="form-control input-normal" required onchange="make_cities(this.value);">
                                             <option selected>Selecteaza</option>
                                             <option value="0">Selectați județul</option>
                                             <?php
                                                $counties = $connection -> fetch_result('SELECT * from counties');
                                                foreach ($counties as $key => $value) { ?>
                                             <option value="<?php echo $value['id'];?>"><?php echo $value['name'];?></option>
                                             <?php }
                                                ?>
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
                                          <select id="inputState" name="localitate" required class="form-control input-normal">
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
                           -->
                           <div class="form-group row">
                              <label for="santiere" class="col-sm-5 col-form-label">Particip la</label>
                              <div class="col-sm-7">
                                 <div class="special-input-wrap">
                                    <select id="santiere" name="santier" class="form-control input-normal" required>
                                       <option selected>Selecteaza</option>
                                       <?php foreach($response_editions_actions as $action){ if($action['needed'] > 0){ ?>
                                       <option value="<?= $action['ID'] ?>" <?php  if($_GET['id'] == $action['ID']) { echo 'selected'; } ?>><?= $action['Name'] ?></option>

                                       <?php } } ?>
                                    </select>
                                    <div class="svg-wrap-input">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M16.59 8.59L12 13.17L7.41 8.59L6 10L12 16L18 10L16.59 8.59Z" fill="#A6CE39"/>
                                       </svg>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="datanasterii" class="col-sm-5 col-form-label">Am mașina și</label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-4">
                                       <div class="special-input-wrap">
                                          <input type="tel" class="form-control-plaintext input-normal place-cen text-center" id="adresaemail" name="locuri_disponibile" value="" required/>
                                       </div>
                                    </div>
                                    <div class="col-sm-8">
                                       <h6 class="h6-s">locuri libere în ea</h6>
                                    </div>
                                 </div>
                              </div>
                           </div>
                             <div class="form-group row">
                              <label for="datanasterii" class="col-sm-5 col-form-label"> Mai vin cu </label>  
                              <div class="col-sm-7">
                                 <div class="row">
                                    <div class="col-sm-4">
                                       <div class="special-input-wrap">
                                          <input type="tel" class="form-control-plaintext input-normal place-cen text-center" id="adresaemail" name="persoane" value=""/>
                                       </div>
                                    </div>
                                    <div class="col-sm-8">
                                       <h6 class="h6-s">persoane</h6>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="datanasterii" class="col-sm-5 col-form-label"></label>  
                              <div class="col-sm-7">
                                 <div class="form-info text-start">
                                    <p>Aten?ie: completarea acestui câmp presupune că vei</p>
                                    <p>lua de la locul de pornire numarul de persoane specificat</p>
                                 </div>
                              </div>
                           </div>
                           <div class="form-group row" >
                              <div class="col-sm-6 col-5 col-lg-5">
                                 <label for="datanasterii" class="col-form-label">Nu am transport</label> 
                              </div>
                              <div class="col-sm-6 col-7 col-lg-7">
                                 <input class="form-check-input"  style="margin-top: 8px;" name="transport" value="1" type="checkbox" id="transport" >
                              </div>
                           </div>
                           <div class="form-group row">
                            <label for="datanasterii" class="col-sm-5 col-form-label">Vin cu copii &nbsp;<a href="javascript:void(0);" class="add_button" title="Add field" style="text-align:right; color:#A6CE39">(Adauga camp)</a></label>  
                            <div class="col-sm-7">
                              <div class="row">
                                <div class="col-sm-12">
                                  <div class="copiiZona">

                                    <input type="text" class="form-control-plaintext input-normal text-center"  id="adresaemail" name="copii[]" value="" placeholder="Nume copil" />


                                 </div>
                               </div>


                             </div>
                           </div>
                         </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox" type="checkbox" id="inlineFormCheck" required>
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#tandc">termenii și condițiile</a></span> acestei platforme
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox" type="checkbox" id="inlineFormCheck" required>
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#workshop">termenii și condițiile</a></span> de participare la workshop-ul de plantare 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox" type="checkbox" id="inlineFormCheck" required>
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#contract">contractul de voluntariat</a></span> 
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-end">
                                    <button class="form-submit" id="inscriere_voluntar" type="button">Ma inscriu</button> 
                                   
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
                  <h5 class="modal-title">Pachete companii</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="pachete_frm">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text">
                                 <p>Îți mulțumim că vrei sa susții mediul. Îți mulțumim pentru ca vrei sa sprijini
                                    proiectul nostru. Completeaza formularul de mai jos și vom lua legatura cu tine
                                    în cel mai scurt timp pentru detalii.
                                 </p>
                              </div>
                              <div class="alert alert-success" id="pachete-alert" style="display: none;" role="alert">
                                 Te-ai inscris cu succes!
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Nume companie</label>
                              <div class="col-sm-7">
                                 <input type="text" name="companie" class="form-control-plaintext input-normal" id="numepre" value="" required />
                                 <input type="hidden" name="action" value="pachete">
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Persoana contact</label>
                              <div class="col-sm-7">
                                 <input type="text" name="contact" class="form-control-plaintext input-normal" id="numepre" value="" required/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                              <div class="col-sm-7">
                                 <input type="tel" name="telefon" class="form-control-plaintext input-normal" id="adresaemail" value="" required/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                              <div class="col-sm-7">
                                 <input type="email" name="email" class="form-control-plaintext input-normal" id="adresaemail" value="" required/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Observa?ii</label>
                              <div class="col-sm-7">
                                 <textarea name="observatii" class="input-normal input-textarea"></textarea>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox" type="checkbox" id="inlineFormCheck">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#tandc">termenii și condițiile</a></span> acestei platforme
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-end">
                                    <button class="form-submit" id="pachete_btn" type="button">Ma inscriu</button>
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
                  <h5 class="modal-title">Înscriere magazin onlinea</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="magazin_online">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text">
                                 <p>Îți mulțumim pentru dorința ta de a susține mediul. Îți mulțumim pentru că vrei sa sprijini
                                    proiectul nostru. Completează formularul de mai jos și vom lua legatura cu tine
                                    în cel mai scurt timp pentru detalii.
                                 </p>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Link magazin</label>
                              <div class="col-sm-7">
                                 <input type="text" name="linkMagazin" class="form-control-plaintext input-normal" id="numepre" value="" required />
                                 <input type="hidden" name="action" value="magazin_new">
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Nume companie</label>
                              <div class="col-sm-7">
                                 <input type="text" name="nume" class="form-control-plaintext input-normal" id="numepre" value="" required />
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Persoana contact</label>
                              <div class="col-sm-7">
                                 <input type="tel" name="persoana_contact" class="form-control-plaintext input-normal" id="adresaemail" value="" required/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Telefon</label>
                              <div class="col-sm-7">
                                 <input type="tel" name="telefon" class="form-control-plaintext input-normal" id="adresaemail" value="" required/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail" class="col-sm-5 col-form-label">Email</label>
                              <div class="col-sm-7">
                                 <input type="email" name="email" class="form-control-plaintext input-normal" id="adresaemail" value="" required/>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="adresaemail"  class="col-sm-5 col-form-label">Observații</label>
                              <div class="col-sm-7">
                                 <textarea name="observatii" class="input-normal input-textarea"></textarea>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <input class="form-check-input" name="checkbox" type="checkbox" id="inlineFormCheck">
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#tandc">termenii și condițiile</a></span> acestei platforme
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-end">
                                    <button class="form-submit" id="magazin" type="button">Ma inscriu</button>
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
                  <h5 class="modal-title">Înscriere magazin online</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text">
                                 <p>Îți mulțumim ca vrei sa susții mediul. Îți mul?umim pentru ca vrei sa sprijini
                                    proiectul nostru. Completeaza formularul de mai jos și vom lua legatura cu tine
                                    în cel mai scurt timp pentru detalii.
                                 </p>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-center">
                                    <input class="form-submit" type="submit" value="Mă înscriu"/>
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
                  <h5 class="modal-title">Donează cel puțin un arbore (2EUR) și ajută la:</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form" action="" method="POST">
                     <div class="container">
                        <div class="pop-content">
                           <div class="row">
                              <div class="col-sm-6">
                                 <div class="form-group row">
                                    <div class="form-info-text donate-text">

                                       <ul>
                                          <li>
                                             <p>dezvoltarea unui proiect ambitios</p>
                                          </li>
                                          <li>
                                             <p>ajuti la organizarea workshop-urilor de plantare</p>
                                          </li>
                                          <li>
                                             <p>ajuți la creșterea conștiinței legate de un mediu mai curat</p>
                                          </li>
                                       </ul>
                                       <p style="margin-bottom:20px;">Primești din partea noastră:</p>
                                       <ul>
                                          <li>
                                             <p>diplomă de donator implicat în proiect (pe email), împreună 
                                                cu ID-urile arborilor care urmează să fie plantați în numele
                                                tău, și evident locația acestora.
                                             </p>
                                          </li>
                                          <li>
                                             <p>mulțumirea noastră și a societății pentru implicarea ta</p>
                                          </li>
                                          <li>
                                             <p>sentimentul că ai pus umărul la o acțiune care contează</p>
                                          </li>
                                       </ul>
                                       <p style="margin-bottom: 20px;">Pentru virament bancar:</p>
                                       <div class="bank-add">
                                          <h6>Asociația Creștem România Împreună</h6>
                                          <p>str. Ciucaș nr. 54, Săcele</p>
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
                                    <label for="adresaemail" class="col-sm-4 col-form-label">Vreau să donez</label>
                                    <div class="col-sm-8">
                                       <div class="radio-wrap">
                                          <div class="row">
                                             <div class="col-sm-3">
                                                <label>
                                                <input type="radio" id="20" name="donate-ammmount"/>
                                                <span>20 lei</span>
                                                </label>
                                             </div>
                                             <div class="col-sm-3">
                                                <label>
                                                <input type="radio" id="50" name="donate-ammmount"/>
                                                <span>50 lei</span>
                                                </label>
                                             </div>
                                             <div class="col-sm-3">
                                                <label>
                                                <input type="radio" id="100" name="donate-ammmount"/>
                                                <span>100 lei</span>
                                                </label>
                                             </div>
                                             <div class="col-sm-3">
                                                <input type="text" class="form-control-plaintext input-normal" name="suma" id="suma" value="" placeholder="Altă sumă"/>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label for="adresaemail" class="col-sm-4 col-form-label">Metoda de plată</label>
                                    <div class="col-sm-8">
                                       <div class="radio-wrap plat">
                                          <div class="row">
                                             <div class="col-sm-6" style="display:none;">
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
                                    <label for="adresaemail" class="col-sm-4 col-form-label">Observații</label>
                                    <div class="col-sm-8">
                                       <textarea name="observatii" class="input-normal input-textarea"></textarea>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <div class="col-sm-4 col-12">
                                    </div>
                                    <div class="col-sm-8 col-12">
                                       <input class="form-check-input" type="checkbox" name="termeni_plata" value="1" id="inlineFormCheck">
                                       <label class="form-check-label" for="">Sunt de acord cu <span><a href="#" data-bs-toggle="modal" data-bs-target="#tandc">termenii și condițiile</a></span> acestui site
                                       </label>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <div class="col-sm-12">
                                       <div class="text-end">
                                          <input class="form-submit" type="submit" name="doneaza" value="Ma înscriu"/>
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
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text donate-text">
                                 <div class="bank-add" style="margin-bottom: 20px;">
                                    <h6>Asociația Creștem România Împreună</h6>
                                    <p>str. Ciucaș nr. 54, Săcele, jud. Brașov, România</p>
                                    <p>Tel: 0788 419 771</p>
                                 </div>
                                 <div class="bank-add" >
                                    <p>Pentru a lua legătura cu noi, te rugăm să completezi formularul de mai jos.</p>
                                    <p>Vom răspunde în maxim 24 de ore. Îți mulțumim!</p>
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
                                 <label class="form-check-label" for="">Sunt de acord cu <span><a href="#">termenii și condițiile</a></span> acestei platforme
                                 </label>
                              </div>
                           </div>
                           <div class="form-group row">
                              <div class="col-sm-12">
                                 <div class="text-end">
                                    <input class="form-submit" type="submit" value="Ma înscriu"/>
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
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text donate-text">
                                 <div class="bank-add" style="margin-bottom: 20px; font-size: 14px; color:gray;">
                                    Implicarea civică este o stare de spirit. Este normalitate, fiind acel sentiment de putință și dorință, de multe ori nemanifestat, prin care nutrim gânduri bune pentru aproapele nostru.
                                    Chiar dacă ea apare ca o manifestare în principal venită din partea elitelor, aceasta mișcare de voluntariat este
                                    una capabilă de a difuza, în același mod în care sângele
                                    ajunge la toate mădularele corpului, către alții, un mai bine,
                                    material și spiritual.<br/><Br/>
                                    Și pentru că modul de manifestare al actului de voluntariat
                                    este unul divers, acesta nu face decât să creeze un
                                    tot unitar din elemente eterogene. Cultura, societatea,
                                    politicul și nu în cele din urmă mediul de afaceri trebuie să
                                    aibă ca scop devenirea și redevenirea noastră individuală,
                                    orientată către un bine comunitar. <br/><br/>Normal, acest lucru înseamnă multă educație, și înseamnă să ne asumăm schimbarea noastră, dar și acelor de lângă noi. Prin fapte!<br/>
                                    Hai să creștem România împreună! <br/><Br/>
                                    <div style="text-align: center;">vezi mai multe dintre proiectele noastre pe: <a href="https://cri.org.ro" target="_blank"> https://cri.org.ro</a></div>
                                    <br/><br/>
                                    Asociația „Creștem România împreună” a
                                    apărut ca o necesitate în viață societății
                                    românești având ca principal scop promovarea
                                    și susținerea drepturilor și intereselor culturale,
                                    sociale, economice și profesionale ale
                                    românilor aflați în România sau în afara țării, protejarea
                                    și conservarea mediului înconjurător din România pentru
                                    asigurarea unui viitor sustenabil.<br/><Br/>
                                    În cadrul obiectivelor specifice amintim:
                                    <ol>
                                       <li>Crearea unor exemple de acțiuni și proiecte care
                                          să adune împreună comunitatea
                                       </li>
                                       <li>Creșterea gradului de implicare socială și a
                                          conștientizării importanței acesteia
                                       </li>
                                       <li>Crearea unor comunități implicate în problematica
                                          mediului și a dezvoltării durabile
                                       </li>
                                    </ol>
                                    Credem în România și în capacitatea noastră de a
                                    deveni mai buni. Pentru că valorile în care credem sunt
                                    Integritatea, Responsabilitatea și Implicarea socială, echipa
                                    noastră își propune să restabilească o stare de normalitate
                                    în comunitățile în care activează, prin proiectele pe care și
                                    le propune.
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
                                    <strong>1. Cine suntem și despre ce e vorba în prezentele Termeni și Condiții</strong><br><br>
                                    1.1. Prezentul document conține termenii și condițiile pentru prestarea de servicii online prin accesarea website-ului nostrum precum și prin implicarea, sub orice formă în proiectele Asociației Creștem Romănia Împreună.<br>
                                    1.2. Următorii termeni vor avea înţelesurile de mai jos, cu excepția cazului în care se prevede expres altfel:<br>
                                    <strong>"Creștem România Împreună" sau "Prestatorul" sau "Asociația"
                                    <br>
                                    </strong>Reprezintă ASOCIATIA CREȘTEM ROMÂNIA ÎMPREUNĂ, cu sediul în Mun. Săcele, str. Ciucaș nr. 54, jud. Brașov, CIF 34521305, și cont bancar deschis la Credit Europe Bank, reprezentată de Mihai Mihu. <br><br>
                                    "Activitate" Reprezintă activitatea oricărui vizitator al website-ului <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">www.plateazainromania.ro</a> precum și a celor care se implică în acțiunile Asociației, fie ca și membri ori ca și simpatizanți.  <br>
                                    "Cont" Reprezintă secțiunea din Platforma "RENAȘTE ROMÂNIA", accesibilă prin utilizarea, cu rol de identificare, a unei adrese de e-mail și a unei parole, care permite Utilizatorului identificarea acțiunilor și evenimentelor Asociației, gradul său de implicare social precum și recompensele/punctajul colectat.  <br>
                                    "Informaţiile Confidenţiale"  Reprezintă orice informație în legătură cu Utilizator sau Prestator, asociaţii şi afiliații acestora sau cu prezentele "Termeni și condiții" și pusă la dispoziția Utilizatorului sau/și vizitatorului în momentul accesării website-ului, în secțiunile specializate. De asemenea, Informațiile Confidențiale înseamnă orice fel de informație cuprinsă în cadrul Contului ce nu este de interes public.  <br>
                                    "Platforma" și "Aplicația"  Reprezintă oricare dintre site-ul web deținut de Asociație, având domeniul <a href="https://www.plateazainromania.ro/" title="plateazainromania.ro">www.plateazainromania.ro</a> și Aplicația "ecoTrack" (<a href="https://install.ecotrack.ro" target="_blank">https://play.google.com/store/apps/details?id=renasteromania.cri.qrcriapp</a> pentru sistemul de operare Android și aplicația pe AppStore pentru sistemul de operare IOS) și utilizând logo-uri aparținând Asociației, prin intermediul căreia Asociația prezintă Serviciile oferite spre prestare, evenimentele pe care le organizează, iar Utilizatorii pot alege Produsele/Evenimentele pe care doresc să le susțină sau să participe. De asemenea, Platforma este folosită pentru procesarea și administrarea Conturilor, informării și procesăriid e plăți pentru donațiile on-line.<br>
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
                                    <strong>2. Platforma - <a href="https://www.planteazainromania.ro/" title="planteazainromania.ro">www.planteazainromania.ro</a></strong><a href="https://www.planteazainromania.ro/" title="planteazainromania.ro"></a><br><br>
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
                                    Odată înscris pe platforma online, vei primi un QR code unic. Cu el te vei prezenta la acțiune la coordonatorul de acțiune. Acesta îți va scana QR code-ul, iar platforma îți va genera automat un număr de puncte de implicare socială, respectiv diploma de participare.<br/><Br/>
                                    <strong>5. PUBLICITATE SI UTILIZARE MARCĂ PLANTEAZĂ ÎN ROMÂNIA</strong><br/>
                                    Voluntarii vor veni imbracati nepurtand marca angajatorului. Orice prezenta a vreunui insemn al angajatorului va fi considerat incalcare a drepturilor de autor ale organizatorului / asociației si va permite chemarea in judecata a angajatorului, pentru solicitarea de daune interes. Se vor lua in considerare orice material prezent pe site-ul organizației sau pe paginile de social media ale acestuia sau orice alt material public, precum si identificarea la fata locului a unui astfel de insemn.
<br/> Exceptie fac voluntarii ce sunt membrii ai organizatiilor cu care Organizatorul are parteneriat. 
<br/><Br/><br/>

<strong>5. Condiții de participare COVID - 19!</strong><br/><br/><br/>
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
                                       Prezentul contract se incheie pentru o perioada de o zi, perioada de desfasurare a evenimentului la care voluntarul a ales sa se inregistreze.<br>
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
                                       Responsabilități (se vor enumera în funcție de numărul total de sarcini presupus de post) plantarea unui numar de minim 5 puieti in ziua actiunii, fara limitare la numar maxim.<br/><br/>
                                       <strong>RELAŢII DE SUBORDONARE ÎN CADRUL ACTIVITĂȚII DE VOLUNTARIAT</strong><br/>
                                       Se subordonează direct: coordonatorului de actiune sau judetean/al municipiului <br/><br/>
                                       <strong>CONDIŢII DE DESFĂȘURARE A ACTIVITĂȚII DE VOLUNTARIAT</strong><br/>
                                       <strong>Programul/orarul:</strong> 08:00 - 16:00<br/>
                                       <strong>Locul de desfăşurare:</strong> pe teren, in zonele alocate ediției<br/><br/>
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
      <div class="modal fade" id="imagem" tabindex="-1" aria-labelledby="imagemModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content" style="padding-bottom: 10px;">
               <div class="modal-header">
                  <!--h5 class="modal-title">Despre Noi</h5-->
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">       
                           <img id="pop_img" src="img/12.jpg" style="width: 100%; height:auto;"/>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade" id="thankyou" tabindex="-1" aria-labelledby="imagemModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content" style="padding-bottom: 10px;">
               <div class="modal-header">
                  <h5 class="modal-title">Confirmare</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <p>Felicitări! Formularul a fost trimis către noi. Vom reveni cu amănunte în cel mai scurt timp, în principal pe email. Iar dacă există urgențe, suntem de găsit și telefonic la numărul 0788 419 771 sau pe mail la contact@planteazainromania.ro Vă mulțumim!</p>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <div class="modal fade" id="thankyou_edit" tabindex="-1" aria-labelledby="imagemModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content" style="padding-bottom: 10px;">
               <div class="modal-header">
                  <h5 class="modal-title">Confirmare</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <p>Imaginile au fost incarcate cu succes!<br>
                              te felicităm pentru implicarea ta și urmează să primești din partea noastră mail-uri de 2-3 ori pe an cu acțiunile de îngrijire a puieților. <br>
                              echipa Plantează în România
                           </p>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>

          <div class="modal fade" id="procent" tabindex="-1" aria-labelledby="imagemModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content" style="padding-bottom: 10px;">
               <div class="modal-header">
                  <h5 class="modal-title">Confirmare</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <p><?= $mesaj_prindere ?></p>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>

      <div class="modal fade" id="plata" tabindex="-1" aria-labelledby="imagemModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content" style="padding-bottom: 10px;">
               <div class="modal-header">
                  <h5 class="modal-title">Confirmare</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <p><?= $status_plata ?></p>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>

      <div class="modal fade" id="cupon" tabindex="-1" aria-labelledby="imagemModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content" style="padding-bottom: 10px;">
               <div class="modal-header">
                  <h5 class="modal-title">Confirmare</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="registration-form">
                     <div class="container">
                        <div class="pop-content">
                           <p><?= $cupon ?></p>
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
                              <div class="map-i" id="map-din" style="">
                             
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <p>
         <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
         <!-- Include all compiled plugins (below), or include individual files as needed -->
         <script src="plugins/chart.min.js"></script>
         <!-- Dropzone JS -->
         <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.js"></script>
         <!-- Icons library -->
         <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.1/feather.min.js"></script>

         <!-- Quill library -->
         <script src="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.js"></script>
         <script src="script.js"></script>
         <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js?v=<?= rand(0,100) ?>"></script>
         <script src="https://cdn.jsdelivr.net/npm/leaflet-locationpicker@0.3.4/src/leaflet-locationpicker.min.js?v=<?= rand(0,100) ?>"></script>
         <script>
            if($(window).width() < 767){
                setTimeout(function(){
                //console.log($(window).height());
                    $("#map-din").css("min-height", $(window).height()-60);
                }, 1000);
            } else {
                setTimeout(function(){
                //console.log($(window).height());
                    $("#map-din").css("min-height", $(window).height()-90);
                }, 1000);
            }
      
            $('#coordonate').leafletLocationPicker({
            
                 mapContainer: "#fixedMapCont", // 534x 130
                 height: 340,
                 width: 540,
                //layer:'OSM',
                  locationMarker:true,
               
            
            
            
            
            
            
            
            
            });
            
            $('#coordonate1').leafletLocationPicker({
            
                 mapContainer: "#fixedMapCont1", // 534x 130
                 height: 340,
                 width: 540,
                //layer:'OSM',
                  locationMarker:true,
               
            
            
            
            
            
            
            
            
            });
            
            
            
            
                
         </script>
      </p>
      <p>&nbsp; </p>
      <script>
         "use strict";
         
         function _createForOfIteratorHelper(o, allowArrayLike) { var it; if (typeof Symbol === "undefined" || o[Symbol.iterator] == null) { if (Array.isArray(o) || (it = _unsupportedIterableToArray(o)) || allowArrayLike && o && typeof o.length === "number") { if (it) o = it; var i = 0; var F = function F() {}; return { s: F, n: function n() { if (i >= o.length) return { done: true }; return { done: false, value: o[i++] }; }, e: function e(_e) { throw _e; }, f: F }; } throw new TypeError("Invalid attempt to iterate non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); } var normalCompletion = true, didErr = false, err; return { s: function s() { it = o[Symbol.iterator](); }, n: function n() { var step = it.next(); normalCompletion = step.done; return step; }, e: function e(_e2) { didErr = true; err = _e2; }, f: function f() { try { if (!normalCompletion && it["return"] != null) it["return"](); } finally { if (didErr) throw err; } } }; }
         
         function _unsupportedIterableToArray(o, minLen) { if (!o) return; if (typeof o === "string") return _arrayLikeToArray(o, minLen); var n = Object.prototype.toString.call(o).slice(8, -1); if (n === "Object" && o.constructor) n = o.constructor.name; if (n === "Map" || n === "Set") return Array.from(o); if (n === "Arguments" || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(n)) return _arrayLikeToArray(o, minLen); }
         
         function _arrayLikeToArray(arr, len) { if (len == null || len > arr.length) len = arr.length; for (var i = 0, arr2 = new Array(len); i < len; i++) { arr2[i] = arr[i]; } return arr2; }
         
         document.addEventListener('DOMContentLoaded', function () {
         'use strict';
         /* function testWebP(callback) {
         var webP = new Image();
         webP.onload = webP.onerror = function () {
         callback(webP.height == 2);
         };
         webP.src = "data:image/webp;base64,UklGRjoAAABXRUJQVlA4IC4AAACyAgCdASoCAAIALmk0mk0iIiIiIgBoSygABc6WWgAA/veff/0PP8bA//LwYAAA";
         }
         testWebP(function (support) {
         if (support == true) {
         document.querySelector('body').classList.add('webp');
         }else{
         document.querySelector('body').classList.add('no-webp');
         }
         });*/
         
         feather.replace();
         
         (function () {
         var sidebar = document.querySelector('.sidebar'),
           catSubMenu = document.querySelector('.cat-sub-menu'),
           sidebarBtns = document.querySelectorAll('.sidebar-toggle');
         
         var _iterator = _createForOfIteratorHelper(sidebarBtns),
           _step;
         
         try {
         for (_iterator.s(); !(_step = _iterator.n()).done;) {
           var sidebarBtn = _step.value;
         
           if (sidebarBtn && catSubMenu && sidebarBtn) {
             sidebarBtn.addEventListener('click', function () {
               var _iterator2 = _createForOfIteratorHelper(sidebarBtns),
                   _step2;
         
               try {
                 for (_iterator2.s(); !(_step2 = _iterator2.n()).done;) {
                   var sdbrBtn = _step2.value;
                   sdbrBtn.classList.toggle('rotated');
                 }
               } catch (err) {
                 _iterator2.e(err);
               } finally {
                 _iterator2.f();
               }
         
               sidebar.classList.toggle('hidden');
               catSubMenu.classList.remove('visible');
             });
           }
         }
         } catch (err) {
         _iterator.e(err);
         } finally {
         _iterator.f();
         }
         })();
         
         (function () {
         var showCatBtns = document.querySelectorAll('.show-cat-btn');
         
         if (showCatBtns) {
         showCatBtns.forEach(function (showCatBtn) {
           var catSubMenu = showCatBtn.nextElementSibling;
           showCatBtn.addEventListener('click', function (e) {
             e.preventDefault();
             catSubMenu.classList.toggle('visible');
             var catBtnToRotate = document.querySelector('.category__btn');
             catBtnToRotate.classList.toggle('rotated');
           });
         });
         }
         })();
         
         (function () {
         var showMenu = document.querySelector('.lang-switcher');
         var langMenu = document.querySelector('.lang-menu');
         var layer = document.querySelector('.layer');
         
         if (showMenu) {
         showMenu.addEventListener('click', function () {
           langMenu.classList.add('active');
           layer.classList.add('active');
         });
         
         if (layer) {
           layer.addEventListener('click', function (e) {
             if (langMenu.classList.contains('active')) {
               langMenu.classList.remove('active');
               layer.classList.remove('active');
             }
           });
         }
         }
         })();
         
         (function () {
         var userDdBtnList = document.querySelectorAll('.dropdown-btn');
         var userDdList = document.querySelectorAll('.users-item-dropdown');
         var layer = document.querySelector('.layer');
         
         if (userDdList && userDdBtnList) {
         var _iterator3 = _createForOfIteratorHelper(userDdBtnList),
             _step3;
         
         try {
           for (_iterator3.s(); !(_step3 = _iterator3.n()).done;) {
             var userDdBtn = _step3.value;
             userDdBtn.addEventListener('click', function (e) {
               layer.classList.add('active');
         
               var _iterator4 = _createForOfIteratorHelper(userDdList),
                   _step4;
         
               try {
                 for (_iterator4.s(); !(_step4 = _iterator4.n()).done;) {
                   var userDd = _step4.value;
         
                   if (e.currentTarget.nextElementSibling == userDd) {
                     if (userDd.classList.contains('active')) {
                       userDd.classList.remove('active');
                     } else {
                       userDd.classList.add('active');
                     }
                   } else {
                     userDd.classList.remove('active');
                   }
                 }
               } catch (err) {
                 _iterator4.e(err);
               } finally {
                 _iterator4.f();
               }
             });
           }
         } catch (err) {
           _iterator3.e(err);
         } finally {
           _iterator3.f();
         }
         }
         
         if (layer) {
         layer.addEventListener('click', function (e) {
           var _iterator5 = _createForOfIteratorHelper(userDdList),
               _step5;
         
           try {
             for (_iterator5.s(); !(_step5 = _iterator5.n()).done;) {
               var userDd = _step5.value;
         
               if (userDd.classList.contains('active')) {
                 userDd.classList.remove('active');
                 layer.classList.remove('active');
               }
             }
           } catch (err) {
             _iterator5.e(err);
           } finally {
             _iterator5.f();
           }
         });
         }
         })();
         
         (function () {
         Chart.defaults.backgroundColor = '#000';
         var darkMode = localStorage.getItem('darkMode');
         var darkModeToggle = document.querySelector('.theme-switcher');
         
         var enableDarkMode = function enableDarkMode() {
         document.body.classList.add('darkmode');
         localStorage.setItem('darkMode', 'enabled');
         };
         
         var disableDarkMode = function disableDarkMode() {
         document.body.classList.remove('darkmode');
         localStorage.setItem('darkMode', null);
         };
         
         if (darkMode === 'enabled') {
         enableDarkMode();
         }
         
         if (darkModeToggle) {
         darkModeToggle.addEventListener('click', function () {
           darkMode = localStorage.getItem('darkMode');
         
           if (darkMode !== 'enabled') {
             enableDarkMode();
           } else {
             disableDarkMode();
           }
         
           addData();
         });
         }
         })();
         
         (function () {
         var checkAll = document.querySelector('.check-all');
         var checkers = document.querySelectorAll('.check');
         
         if (checkAll && checkers) {
         checkAll.addEventListener('change', function (e) {
           var _iterator6 = _createForOfIteratorHelper(checkers),
               _step6;
         
           try {
             for (_iterator6.s(); !(_step6 = _iterator6.n()).done;) {
               var checker = _step6.value;
         
               if (checkAll.checked) {
                 checker.checked = true;
                 checker.parentElement.parentElement.parentElement.classList.add('active');
               } else {
                 checker.checked = false;
                 checker.parentElement.parentElement.parentElement.classList.remove('active');
               }
             }
           } catch (err) {
             _iterator6.e(err);
           } finally {
             _iterator6.f();
           }
         });
         
         var _iterator7 = _createForOfIteratorHelper(checkers),
             _step7;
         
         try {
           var _loop = function _loop() {
             var checker = _step7.value;
             checker.addEventListener('change', function (e) {
               checker.parentElement.parentElement.parentElement.classList.toggle('active');
         
               if (!checker.checked) {
                 checkAll.checked = false;
               }
         
               var totalCheckbox = document.querySelectorAll('.users-table .check');
               var totalChecked = document.querySelectorAll('.users-table .check:checked');
         
               if (totalCheckbox && totalChecked) {
                 if (totalCheckbox.length == totalChecked.length) {
                   checkAll.checked = true;
                 } else {
                   checkAll.checked = false;
                 }
               }
             });
           };
         
           for (_iterator7.s(); !(_step7 = _iterator7.n()).done;) {
             _loop();
           }
         } catch (err) {
           _iterator7.e(err);
         } finally {
           _iterator7.f();
         }
         }
         })();
         
         (function () {
         var checkAll = document.querySelector('.check-all');
         var checkers = document.querySelectorAll('.check');
         var checkedSum = document.querySelector('.checked-sum');
         
         if (checkedSum && checkAll && checkers) {
         checkAll.addEventListener('change', function (e) {
           var totalChecked = document.querySelectorAll('.users-table .check:checked');
           checkedSum.textContent = totalChecked.length;
         });
         
         var _iterator8 = _createForOfIteratorHelper(checkers),
             _step8;
         
         try {
           for (_iterator8.s(); !(_step8 = _iterator8.n()).done;) {
             var checker = _step8.value;
             checker.addEventListener('change', function (e) {
               var totalChecked = document.querySelectorAll('.users-table .check:checked');
               checkedSum.textContent = totalChecked.length;
             });
           }
         } catch (err) {
           _iterator8.e(err);
         } finally {
           _iterator8.f();
         }
         }
         })();
         
         (function () {
         var tabs = document.querySelectorAll('.tab-menu a');
         
         if (tabs) {
         var _iterator9 = _createForOfIteratorHelper(tabs),
             _step9;
         
         try {
           for (_iterator9.s(); !(_step9 = _iterator9.n()).done;) {
             var tab = _step9.value;
             tab.addEventListener('click', function (e) {
               var _iterator10 = _createForOfIteratorHelper(tabs),
                   _step10;
         
               try {
                 for (_iterator10.s(); !(_step10 = _iterator10.n()).done;) {
                   var _tab = _step10.value;
         
                   _tab.classList.remove('active');
                 }
               } catch (err) {
                 _iterator10.e(err);
               } finally {
                 _iterator10.f();
               }
         
               e.currentTarget.classList.add('active');
             });
           }
         } catch (err) {
           _iterator9.e(err);
         } finally {
           _iterator9.f();
         }
         }
         })();
         
         (function () {
         var dragItems = document.querySelectorAll('.draggable');
         var dropZones = document.querySelectorAll('.drag-zone');
         var draggedItem = null;
         var droppedItem = null;
         dragItems.forEach(function (dragItem) {
         dragItem.addEventListener('dragstart', handleDragStart);
         dragItem.addEventListener('dragend', handleDragEnd);
         dragItem.addEventListener('drag', handleDrag);
         dragItem.addEventListener('dragenter', function () {
           if (draggedItem !== droppedItem) {
             droppedItem = dragItem;
           }
         });
         dragItem.addEventListener('dragleave', function () {
           droppedItem = null;
         });
         });
         dropZones.forEach(function (dropZone) {
         dropZone.addEventListener('dragenter', handleDragEnter);
         dropZone.addEventListener('dragleave', handleDragLeave);
         dropZone.addEventListener('dragover', handleDragOver);
         dropZone.addEventListener('drop', handleDrop);
         });
         
         function handleDragStart(e) {
         // e.dataTransfer.setData('dragItem', this.dataset.item);
         draggedItem = this;
         this.classList.add('draggable--active');
         }
         
         function handleDragEnd() {
         this.classList.remove('draggable--active');
         
         if (this.parentElement.classList.contains('appearance-sidebar')) {
           this.querySelector('.icon').classList = 'icon settings-line';
         } else {
           if (this.querySelector('.icon').classList.contains('settings-line')) {
             this.querySelector('.icon').classList = 'icon move';
           }
         }
         
         if (this.parentElement.classList.contains('drag-top-navbar')) {
           this.classList.add('clipped');
         } else {
           if (this.classList.contains('clipped')) {
             this.classList.remove('clipped');
           }
         }
         
         draggedItem = null;
         }
         
         function handleDrag() {}
         
         function handleDragEnter(e) {
         e.preventDefault();
         }
         
         function handleDragLeave() {}
         
         function handleDragOver(e) {
         e.preventDefault();
         }
         
         function handleDrop(e) {
         var _this$querySelector;
         
         // const dragFlag = e.dataTransfer.getData('dragItem');
         // const dragItem = document.querySelector(`[data-item="${dragFlag}"]`);
         // this.append(dragItem);
         (_this$querySelector = this.querySelector('.appearance-sidebar-title')) === null || _this$querySelector === void 0 ? void 0 : _this$querySelector.classList.add('active');
         
         if (droppedItem) {
           if (droppedItem.parentElement === draggedItem.parentElement) {
             var children = Array.from(droppedItem.parentElement.children);
             var draggedIndex = children.indexOf(draggedItem);
             var droppedIndex = children.indexOf(droppedItem);
         
             if (draggedIndex > droppedIndex) {
               draggedItem.parentElement.insertBefore(draggedItem, droppedItem);
             } else {
               draggedItem.parentElement.insertBefore(draggedItem, droppedItem.nextElementSibling);
             }
           } else {
             this.insertBefore(draggedItem, droppedItem);
           }
         } else {
           this.append(draggedItem);
         }
         }
         })();
         
         (function () {
         Dropzone.autoDiscover = false;
         var dropzoneID = document.getElementById('dropzone');
         
         if (dropzoneID) {
         var myDropzone = new Dropzone(dropzoneID, {
           url: '/file/post'
         });
         }
         })();
         
         var charts = {};
         var gridLine;
         var titleColor;
         
         (function () {
         /* Add gradient to chart */
         var width, height, gradient;
         
         function getGradient(ctx, chartArea) {
         var chartWidth = chartArea.right - chartArea.left;
         var chartHeight = chartArea.bottom - chartArea.top;
         
         if (gradient === null || width !== chartWidth || height !== chartHeight) {
           width = chartWidth;
           height = chartHeight;
           gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
           gradient.addColorStop(0, 'rgba(255, 255, 255, 0)');
           gradient.addColorStop(1, 'rgba(255, 255, 255, 0.4)');
         }
         
         return gradient;
         }
         /* Visitors chart */
         
         
         var ctx = document.getElementById('myChart');
         
         if (ctx) {
         var myCanvas = ctx.getContext('2d');
         var myChart = new Chart(myCanvas, {
           type: 'line',
           data: {
             labels: ['Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
             datasets: [{
               label: 'Last 6 months',
               data: [35, 27, 40, 15, 30, 25, 45],
               cubicInterpolationMode: 'monotone',
               tension: 0.4,
               backgroundColor: ['rgba(95, 46, 234, 1)'],
               borderColor: ['rgba(95, 46, 234, 1)'],
               borderWidth: 2
             }, {
               label: 'Previous',
               data: [20, 36, 16, 45, 29, 32, 10],
               cubicInterpolationMode: 'monotone',
               tension: 0.4,
               backgroundColor: ['rgba(75, 222, 151, 1)'],
               borderColor: ['rgba(75, 222, 151, 1)'],
               borderWidth: 2
             }]
           },
           options: {
             scales: {
               y: {
                 min: 0,
                 max: 100,
                 ticks: {
                   stepSize: 25
                 },
                 grid: {
                   display: false
                 }
               },
               x: {
                 grid: {
                   color: gridLine
                 }
               }
             },
             elements: {
               point: {
                 radius: 2
               }
             },
             plugins: {
               legend: {
                 position: 'top',
                 align: 'end',
                 labels: {
                   boxWidth: 8,
                   boxHeight: 8,
                   usePointStyle: true,
                   font: {
                     size: 12,
                     weight: '500'
                   }
                 }
               },
               title: {
                 display: true,
                 text: ['Visitor statistics', 'Nov - July'],
                 align: 'start',
                 color: '#171717',
                 font: {
                   size: 16,
                   family: 'Inter',
                   weight: '600',
                   lineHeight: 1.4
                 }
               }
             },
             tooltips: {
               mode: 'index',
               intersect: false
             },
             hover: {
               mode: 'nearest',
               intersect: true
             }
           }
         });
         charts.visitors = myChart;
         }
         /* Customers chart */
         
         
         var customersChart = document.getElementById('customersChart');
         
         if (customersChart) {
         var customersChartCanvas = customersChart.getContext('2d');
         
         var myCustomersChart = new Chart(customersChartCanvas, {
           type: 'line',
           data: {
             labels: ['Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
             datasets: [{
               label: '+958 kg',
               data: [<?php echo $response->stats[0]->count*0.25*21.77/1000; ?>,<?php echo $response->stats[1]->count*0.25*21.77/1000; ?> , <?php echo $response->stats[2]->count*0.25*21.77/1000; ?>, <?php echo $response->stats[3]->count*0.25*21.77/1000; ?>, <?php echo $response->stats[4]->count*0.25*21.77/1000; ?>, <?php echo $response->stats[5]->count*0.25*21.77/1000; ?>, <?php echo $response->stats[6]->count*0.25*21.77/1000; ?>],
               tension: 0.4,
               backgroundColor: function backgroundColor(context) {
                 var chart = context.chart;
                 var ctx = chart.ctx,
                     chartArea = chart.chartArea;
         
                 if (!chartArea) {
                   // This case happens on initial chart load
                   return null;
                 }
         
                 return getGradient(ctx, chartArea);
               },
               borderColor: ['#fff'],
               borderWidth: 2,
               fill: true
             }]
           },
           options: {
             scales: {
               y: {
                 display: false
               },
               x: {
                 display: false
               }
             },
             elements: {
               point: {
                 radius: 0
               }
             },
             plugins: {
               legend: {
                 position: 'top',
                 align: 'end',
                 labels: {
                   color: '#fff',
                   size: 18,
                   fontStyle: 800,
                   boxWidth: 0
                 }
               },
               title: {
                 display: true,
                 text: ['CO2 sechestrat', 'arbori'],
                 align: 'start',
                 color: '#fff',
                 font: {
                   size: 18,
                   family: 'Inter',
                   weight: '600',
                   lineHeight: 1.4
                 },
                 padding: {
                   top: 15,
                   left: 500
                 },
                 margin: {
                   left: 20
                 }
               }            
             },
             maintainAspectRatio: false
           }
         });
         customersChart.customers = myCustomersChart;
         
         }
         })();
         /* Change data of all charts */
         
         
         function addData() {
         var darkMode = localStorage.getItem('darkMode');
         
         if (darkMode === 'enabled') {
         gridLine = '#37374F';
         titleColor = '#EFF0F6';
         } else {
         gridLine = '#EEEEEE';
         titleColor = '#171717';
         }
         
         if (charts.hasOwnProperty('visitors')) {
         charts.visitors.options.scales.x.grid.color = gridLine;
         charts.visitors.options.plugins.title.color = titleColor;
         charts.visitors.options.scales.y.ticks.color = titleColor;
         charts.visitors.options.scales.x.ticks.color = titleColor;
         charts.visitors.update();
         }
         }
         
         addData();
         
         (function () {
         var element = document.querySelector('.editor');
         var options = {
         modules: {
           toolbar: [['bold', 'italic', 'underline', 'strike'], ['image', 'blockquote', 'code-block'], [{
             list: 'ordered'
           }, {
             list: 'bullet'
           }], [{
             indent: '-1'
           }, {
             indent: '+1'
           }], [{
             size: ['small', false, 'large', 'huge']
           }], [{
             header: [1, 2, 3, 4, 5, 6, false]
           }], [{
             color: []
           }, {
             background: []
           }], [{
             font: []
           }], [{
             align: []
           }], ['formula'], ['clean']]
         },
         placeholder: 'Write your text here',
         theme: 'snow'
         };
         
         if (element) {
         var editor = new Quill(element, options);
         }
         })();
         
         (function () {
         var tagContainer = document.querySelector('.tag-container');
         
         if (tagContainer) {
         var createTag = function createTag(label) {
           var div = document.createElement('div');
           div.setAttribute('class', 'tag');
           var span = document.createElement('span');
           span.setAttribute('class', 'tag__title');
           span.innerHTML = label;
           var closeBtn = document.createElement('i');
           closeBtn.setAttribute('class', 'icon');
           closeBtn.setAttribute('data-item', label);
           closeBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
           div.appendChild(span);
           div.appendChild(closeBtn);
           return div;
         };
         
         var reset = function reset() {
           document.querySelectorAll('.tag').forEach(function (tag) {
             tag.parentElement.removeChild(tag);
           });
         };
         
         var addTags = function addTags() {
           reset();
           tags.slice().reverse().forEach(function (tag) {
             var input = createTag(tag);
             tagContainer.prepend(input);
           });
         };
         
         var input = document.querySelector('.tag-container input');
         var tags = [];
         input.addEventListener('keyup', function (e) {
           var trimmed = input.value.replace(/\s+/g, ' ').trim();
         
           if (e.keyCode === 32 && trimmed.length >= 2) {
             tags.push(input.value);
             addTags();
             var tagCloseBtns = document.querySelectorAll('.tag .icon');
         
             if (tagCloseBtns) {
               var _iterator11 = _createForOfIteratorHelper(tagCloseBtns),
                   _step11;
         
               try {
                 var _loop2 = function _loop2() {
                   var tagCloseBtn = _step11.value;
                   tagCloseBtn.addEventListener('click', function (e) {
                     var btnAttr = tagCloseBtn.getAttribute('data-item');
         
                     var _iterator12 = _createForOfIteratorHelper(tags),
                         _step12;
         
                     try {
                       for (_iterator12.s(); !(_step12 = _iterator12.n()).done;) {
                         var tagsItem = _step12.value;
         
                         if (btnAttr === tagsItem) {
                           tagCloseBtn.parentElement.remove();
                           tags = tags.filter(function (item) {
                             return item !== btnAttr;
                           });
                         }
                       }
                     } catch (err) {
                       _iterator12.e(err);
                     } finally {
                       _iterator12.f();
                     }
                   });
                 };
         
                 for (_iterator11.s(); !(_step11 = _iterator11.n()).done;) {
                   _loop2();
                 }
               } catch (err) {
                 _iterator11.e(err);
               } finally {
                 _iterator11.f();
               }
             }
         
             input.value = '';
           }
         });
         var tagBtns = document.querySelectorAll('.tag-btn');
         tagBtns.forEach(function (btn) {
           btn.addEventListener('click', function (e) {
             var value = btn.textContent;
             createTag(value);
             tags.push(value);
             addTags();
             var tagCloseBtns = document.querySelectorAll('.tag .icon');
         
             if (tagCloseBtns) {
               var _iterator13 = _createForOfIteratorHelper(tagCloseBtns),
                   _step13;
         
               try {
                 var _loop3 = function _loop3() {
                   var tagCloseBtn = _step13.value;
                   tagCloseBtn.addEventListener('click', function (e) {
                     var btnAttr = tagCloseBtn.getAttribute('data-item');
         
                     var _iterator14 = _createForOfIteratorHelper(tags),
                         _step14;
         
                     try {
                       for (_iterator14.s(); !(_step14 = _iterator14.n()).done;) {
                         var tagsItem = _step14.value;
         
                         if (btnAttr === tagsItem) {
                           tagCloseBtn.parentElement.remove();
                           tags = tags.filter(function (item) {
                             return item !== btnAttr;
                           });
                         }
                       }
                     } catch (err) {
                       _iterator14.e(err);
                     } finally {
                       _iterator14.f();
                     }
                   });
                 };
         
                 for (_iterator13.s(); !(_step13 = _iterator13.n()).done;) {
                   _loop3();
                 }
               } catch (err) {
                 _iterator13.e(err);
               } finally {
                 _iterator13.f();
               }
             }
           });
         });
         }
         })();
         }); 
      </script>
      <script type="text/javascript">
         $(document).ready(function(){
              $('#20').click(function(){
                    var value = "20";
                    $('#suma').val(value);
          });
         
                   $('#50').click(function(){
                    var value = "50";
                    $('#suma').val(value);
          });
         
                        $('#100').click(function(){
                    var value = "100";
                    $('#suma').val(value);
          });
                        var url = window.location.href;
         //alert(url);
         if(url.indexOf('#despre_noi') != -1) {
         // alert("ok");
          $('#desprenoi').modal('show');
         }
         
         if(url.indexOf('#25arbori') != -1) {
         // alert("ok");
          $('#utilizator').modal('show');
         }
         
         if(url.indexOf('?email_edit_25') != -1) {
         // alert("ok");
          $('#edit_25').modal('show');
         }
         
         if(url.indexOf('?incarcare_imagini') != -1) {
         // alert("ok");
          $('#imagini_25').modal('show');
         }
         
         if(url.indexOf('?email_edit_1000') != -1) {
         // alert("ok");
          $('#edit_1000').modal('show');
         }
         
         if(url.indexOf('#1000arbori') != -1) {
         // alert("ok");
          $('#puieti').modal('show');
         }
         
         if(url.indexOf('#voluntariat') != -1) {
         // alert("ok");
          $('#inscriere').modal('show');
         }
         
         if(url.indexOf('#ecommerce') != -1) {
         // alert("ok");
          $('#inscriere2').modal('show');
         }
         
         if(url.indexOf('#pachetecompanii') != -1) {
         // alert("ok");
          $('#pachete').modal('show');
         }
         if(url.indexOf('#doneaza') != -1) {
         // alert("ok");
          $('#doneaza').modal('show');
         }
         
         if(url.indexOf('#plata') != -1) {
         // alert("ok");
          $('#plata').modal('show');
         }
         if(url.indexOf('#cupon') != -1) {
         // alert("ok");
          $('#cupon').modal('show');
         }
          if(url.indexOf('?procent_prindere') != -1) {
         // alert("ok");
          $('#procent').modal('show');
         }
           if(url.indexOf('#harta') != -1) {
         // alert("ok");
          $('#harta').modal('show');
         }
        if(url.indexOf('#contract-voluntariat') != -1) {
         // alert("ok");
          $('#contract').modal('show');
         }
         
         });
      </script>
    
        <!-- Customs Scripts -->
          <script src="https://eco4.ro/assets/js/mapController.js"></script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDmYeNrzWZV2GLPNyg_fWuNGGVxbae2uQg&libraries=places&callback=startFunc"></script>
     <script src="markerclusterer.js"></script> 
    <script type="text/javascript">
$(document).ready(function(){
    var maxField = 10; //Input fields increment limitation
    var addButton = $('.add_button'); //Add button selector
    var wrapper = $('.copiiZona'); //Input field wrapper
    var fieldHTML = ' <input type="text" class="form-control-plaintext input-normal  text-center" id="adresaemail" name="copii[]"  required/><a href="javascript:void(0);" class="remove_button">X</a>'; //New input field html 
      var fieldHTML = ' <input type="text" class="form-control-plaintext input-normal place-cen text-center" id="adresaemail" name="copii[]"  />'; 
    var x = 1; //Initial field counter is 1
    
    //Once add button is clicked
    $(addButton).click(function(){
     
        //Check maximum number of input fields
        if(x < maxField){ 
            x++; //Increment field counter
            $(wrapper).append(fieldHTML); //Add field html
        }
    });
    
    //Once remove button is clicked
    $(wrapper).on('click', '.remove_button', function(e){
        e.preventDefault();
        $(this).parent('div').remove(); //Remove field html
        x--; //Decrement field counter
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
  }

   function initMap2(){
    map2 = new google.maps.Map(document.getElementById("map-din"), {
      center: new google.maps.LatLng(45.784611, 24.377160),
      zoom: 7,
      mapTypeId: google.maps.MapTypeId.ROADMAP
    });
      map_function();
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
        icon: 'https://planteazainromania.ro/tree.png'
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
</script>


  
   </body>
</html>