<?php
session_start();
opcache_invalidate(__FILE__, true);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('../libs/includes.php');
$connection = new mysqlClass();
$prim = $connection->fetch_result('SELECT * FROM 50arbori where platit = 1 and awb != "" and awb IS NOT NULL and editie = 11');
echo 'SELECT * FROM 50arbori where platit = 1 and awb != "" and awb IS NOT NULL';
//echo 'ok <pre>'; print_r($prim); echo '</pre>'; 

foreach($prim as $row){
  $to = $row['email'];
  $to = 'merlalucian99@gmail.com';

  $subject="25 de arbori - Acțiunea #1 - plantare puieți - Plantează în România";
  $link = "<a href='https://planteazainromania.ro/?incarcare_imagini=1&email_edit_25=".$row['email']."&id_actiune=".$row['id']."&id_notificare=11'>Link</a> ";
  
  $link_padurice = '<a href="https://planteazainromania.ro/actiune-de-plantare-cu-voluntari-25-de-arbori.php?id='.$row['id'].'">Link</a>';
  $link_0 = '<a href="https://planteazainromania.ro/?procent_prindere=0&email='.$row['email'].' &id_actiune='.$row['id'].'">0%</a>';
  $link_25 = '<a href="https://planteazainromania.ro/?procent_prindere=25&email='.$row['email'].' &id_actiune='.$row['id'].'">25%</a>';
  $link_50 = '<a href="https://planteazainromania.ro/?procent_prindere=50&email='.$row['email'].' &id_actiune='.$row['id'].'">50%</a>';
  $link_75 = '<a href="https://planteazainromania.ro/?procent_prindere=75&email='.$row['email'].' &id_actiune='.$row['id'].'">75%</a>';
  $link_100 = '<a href="https://planteazainromania.ro/?procent_prindere=100&email='.$row['email'].' &id_actiune='.$row['id'].'">100%</a>';

//     $continut= 'Salutare draga '.$row['nume'].',

// ai primit puieții, ai citit mail-ul anterior, ai identificat speciile trimise și sperăm că te-ai documentat despre ele. Acum cu siguranță știi mai multe lucruri despre arbori. Da, căci cei din mediul silvic, le spun arbori, nu copaci. Am învățat și noi acest lucru în timp, căci noi nu suntem silvicultori :))) De asemenea, sperăm ca i-ai plantat. Însă acum a venit marele moment în a ne arăta cum este viitoarea ta mică pădure.

// Accesează '.$link.', și încarcă aici 4 poze reprezentative cu puieții plantați de tine. Sau plantați de voi, căci această acțiune noi am gândit-o ca fiind una de familie, de grup, de școală. Pozele primite de la tine vor fi postate pe o hartă digitală, în care, pe măsura trecerii timpului, o vom actualiza cu poze de la următoarele lucrări, astfel încât vom construi, împreună cu tine, un jurnal al acestei mici păduri. Va fi impresionant, iar tu vei fi parte din această minune pe care o construim împreună.
// Și pentru că vrem să te recompensăm, după fiecare acțiune validată de noi, vei primi un număr de puncte de implicare socială, respectiv vei fi mai aproape de a activa depozitul de dioxid de carbon, atunci când arborii vor începe să înmagazineze CO2. Adică, în 5 ani. Ce este cel mai fain, este faptul că vei putea începând cu anul următor să preschimbi punctele de implicare socială în diferite servicii (bilete la teatre, filarmonică, etc), la acest moment lucrând la platforma care să îți permită să faci acest lucru. Și mai pregătim ceva, dar despre asta într-un mail ulterior.

// Sperăm că te bucuri la fel de mult ca și noi, de faptul că ești parte din "Cea mai mare pădure din România", pădure pe care o plantăm împreună.

// Te îmbrățisăm cu mult drag și îți urăm să se prindă toți puieții plantați de tine,
// numai și numai de bine,
// echipa Plantează în România';

$mesaj = '<div class="table-responsive" style="width:100%;text-align:center;">
  <table class="table" style="margin:auto;width:700px;text-align:left">
  <tbody>
  <tr>
    <td style="text-align:center"><img src="https://crm.cri.org.ro/assets/images/logo.png"></td>
</tr>
  <tr>
  <td>
  <span style="color:black;line-height: 23px;" >
  Salut ' . $row['nume'] . ',<br><br>

Ai primit puieții, ai citit mail-ul anterior, ai identificat speciile trimise și sperăm că te-ai documentat despre ele. Acum cu siguranță știi mai multe lucruri despre arbori. Da, căci cei din mediul silvic, le spun arbori, nu copaci. Am învățat și noi acest lucru în timp, căci noi nu suntem silvicultori :))) De asemenea, sperăm ca i-ai plantat. Însă acum a venit marele moment în a ne arăta cum este viitoarea ta mică pădure.<br>

Accesează '.$link.'-ul acesta, și încarcă aici 4 poze reprezentative cu puieții plantați de tine. Sau plantați de voi, căci această acțiune noi am gândit-o ca fiind una de familie, de grup, de școală. Pozele primite de la tine vor fi postate pe o hartă digitală, care pe măsura trecerii timpului o vom actualiza cu poze de la tine, cu acțiunile de întreținere ale puieților. Astfel, vom construi împreună cu tine, un jurnal al acestei mici păduri. Va fi impresionant, iar tu vei fi parte din această minune pe care o construim împreună.<br>
Și pentru că vrem să te recompensăm, după fiecare acțiune validată de noi, vei primi un număr de puncte de implicare socială, respectiv diploma anuală, dacă faci toate acțiunile pe care le anunțăm. Și mai pregătim ceva, dar despre asta într-un mail ulterior.<br>
Iar pentru a vedea pagina mini pădurii tale, dă click aici: '.$link_padurice.'<br>
Sperăm că te bucuri la fel de mult ca și noi, de faptul că ești parte din "Cea mai mare pădure din România", pădure pe care o plantăm împreună.<br>

Te îmbrățisăm cu mult drag și îți urăm să se prindă toți puieții plantați de tine,<br>
numai și numai de bine,<br>
echipa Plantează în România<br>


  </td>
  </tr>
  <tr style="text-align:right; color:black;">
  <td>
  Te felicităm incă o dată pentru angajamentul pe care ți l-ai luat.<br>
  Cu mult mult drag,<br>
  echipa Plantează în România<br></td>
  </span>
  </tr>
  </tbody>
  </table>
  </div>';




  // $mesaj = '<div class="table-responsive" style="width:100%;text-align:center">



  // <table class="table" style="margin:auto;width:700px;text-align:left">



  // <tbody>



  // <tr>



  // <td style="text-align:center"><img src="https://crm.cri.org.ro/assets/images/logo.png"></td>



  // </tr>



  // <tr>



  // <td>



  // Salut ' . $row['nume'] . ',<br><br>



  // A venit momentul să dăm din nou de veste. Mai ales ca puieții pe care i-ai primit și plantat au nevoie de tine, pentru a ajunge la maturitate. Știm că vrei să pui umărul pentru a avea un mediu mai verde, pentru a fi mai prietenos cu mediul, astfel încât te rugăm să ne spui pentru început câți puieți din cei pe care ți i-am trimis s-au prins(adica au frunze:))).<br>
  // <br><br>
  // <span style="text-align:center;">S-au prins: '.$link_0.'  '.$link_25.' '.$link_50.' '.$link_75.' '.$link_100.'</span><br><br>
  // Răspunsul tău înseamnă 2 puncte de implicare socială, puncte despre care ți-am tot scris în decursul timpului. Vestea ce mai bună este că odată cu acest răspuns ești mai aproape de activarea depozitului tău de dioxid de carbon, in momentul în care puieții ajung la maturitate. Adică 4 ani. Nu în ultimul rând, la fiecare trimitere de astfel de email-uri, vom selecta 3 locații pe care le vom premia, în funcție de gradul de îngrijire al puieților.<br><br><br>
  // Până atunci însă, îți vom trimite 2-3 mail-uri pe an, în care te vom ruga să ne trimiți poze cu mica ta pădurice. În plus, evident, îți vom trimite mail, în care te invita la acțiune de plantare, acțiunile de ecologizare sau alte evenimente de mediu pe care le organizăm. <br><br>
  // Pentru a încărca imagini cu ce ai plantat poți accesa '.$link.'<br>
  // Pentru a vedea ce vad toti utilizatorii despre mini padurea ta, acceseaza acest link '.$link_padurice.'


  // </td>



  // </tr>



  // <tr style="text-align:right">



  // <td>



  // Te felicităm incă o dată pentru angajamentul pe care ți l-ai luat.<br>
  // Cu mult mult drag,<br>
  // echipa Plantează în România<br></td>



  // </tr>



  // </tbody>



  // </table>



  // </div>';




  


  $headers = "MIME-Version: 1.0" . "\r\n";
  $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
  $headers .= "From:contact@planteazainromania.ro \r\n";
  if (mail($to, $subject, $mesaj, $headers)) {
   $error= "Mesajul a fost expediat cu succes";
   $status = 'ok';
   die;
 }
}     
//         $numOld = $row['telefon'];
// $num = preg_replace('/^(?:\+?07|0)?/','+407', $numOld);
// echo $num;
//       $curl = curl_init();
// curl_setopt_array($curl, array(
//   CURLOPT_URL => "https://api.wassenger.com/v1/messages",
//   CURLOPT_RETURNTRANSFER => true,
//   CURLOPT_ENCODING => "",
//   CURLOPT_MAXREDIRS => 10,
//   CURLOPT_TIMEOUT => 30,
//   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//   CURLOPT_CUSTOMREQUEST => "POST",
//   CURLOPT_POSTFIELDS => "{\"phone\":\" '$num' \",\"message\":\" $continut \"}",
//   CURLOPT_HTTPHEADER => array(
//     "content-type: application/json",
//     "token: 48952fe688c9a6cfae9574182731e2d1bfaa75ef943bad8885284b6bc0f7d14b7a69deb7bce7d923"
//   ),
// ));

// $response = curl_exec($curl);
// $err = curl_error($curl);

// curl_close($curl);

// if ($err) {
//   echo "cURL Error #:" . $err;
// } else {
//   echo $response;
// }

//   $phone = $row['telefon'];
//  // $phone = '0764672602';
//   $sms = 'test';
//         $url = 'https://portal.bulkgate.com/api/1.0/simple/promotional';
//         $data = array('application_id' => '9855', 'application_token' => 'YK6dYeNCtmqjm45oIzJza8RAm6F2gdbvwXrun2tYkgnV1Dmszy', 'number'=>$phone,'text'=>$continut,'country'=>'ro');


// $options = array(
//     'http' => array(
//         'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
//         'method'  => 'POST',
//         'content' => http_build_query($data)
//     )
// );
// $context  = stream_context_create($options);
// $result = file_get_contents($url, false, $context);
// if ($result === FALSE) { /* Handle error */ }


// echo '<pre>'; print_r($result); echo '</pre>';

//}
// die;
// $prim = $connection->fetch_result('SELECT * FROM arbori100');
// echo '<pre>'; print_r($prim); echo '</pre>';
// foreach($prim as $row){
//   if($row['email'] != 'mihai.mihu@zacuscalabs.com'){

//   }
// $to = $row['email'];
//  $subject="Actualizare adresa planteazainromania.ro pentru livrare arbori";
//      $link = "<a href =\"https://planteazainromania.ro/?email_edit_1000=".$to."\">Vezi actiunea</a>";
//     $continut= 'Pentru a putea onora comanda catre tine te rugam sa accesezi urmatorul link si sa actualizezi adresa de livrare '.$link.'  ';
//     $headers = "From:contact@planteazainromania.ro \r\n";
//     if (mail($to, $subject, $continut, $headers)) {
//       $error= "Mesajul a fost expediat cu succes";
//       $status = 'ok';
//     }
// }
echo $error; echo $status;
?>