
<?php 
   //echo '<pre>'; print_r($_POST); echo '</pre>';
   opcache_invalidate(__FILE__, true);
   // ini_set('display_errors', 1);
   // ini_set('display_startup_errors', 1);
   // error_reporting(E_ALL);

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
       if(!empty($debug)){
      $editie = ['id' => 9];
     }
   if(!empty($editie)){
        $sql_puieti = 'SELECT * FROM puieti where editie='.$editie['id'].'';
        $puieti = $connection->fetch_result($sql_puieti);
    }
    //var_dump($_GET);
    if(!empty($_GET['id'])){
        $decrypt_result = base64_decode($_GET['id']);
        $_GET['id'] = $decrypt_result;
       // var_dump($_GET['id']);
       $detalii = $connection->fetch_one('SELECT * from 50arbori where id=?',array($_GET['id']));
       #echo '<pre>'; print_r($detalii); echo '</pre>';
       $coord = explode(',', $detalii['coordonate']);
       $l1 = $coord[0];
       $l2 = $coord[1];
       $prindere = $detalii['procent'];
       if(empty($prindere)){
        $prindere = 'N/A';
       }
       $imagini = $connection->fetch_result('SELECT * from images where parent= '.$_GET['id'].' ');
      //echo '<pre>'; print_r($imagini); echo '</pre>';
       $puieti = $detalii['specii_comandate'];
       $puieti = json_decode($puieti, true);
       $intretinere = []; 
       // $imagini_intretinere = $connection->fetch_result('SELECT * from images where parent= '.$_GET['id'].' and tip > 1');
       // if(!empty($imagini_intretinere)){
       //      foreach($imagini_intretinere as $imagine){
       //          $data = date('d-m-Y', $imagine['uploaded_on']);
       //          $intretinere[$data] = $imagine;
       //      }
       // }

       if(!empty($puieti)){
           $obs = '';
           foreach($puieti as $key => $puiet){
            $nume = $connection->fetch_row('puieti', $key);
            $specie = $nume['specie'];
            if($puieti[$key] >0 ){
                    $obs .= ''.$specie.':'.$puieti[$key] . ', ';
                }
            }
        }
        else{
            $obs = 'Salcâm:5, Stejar:5, Frasin:5, Scorus:5, Corcodus:5';
        }
    }

?>
    <?php $hostname = 'https://planteazainromania.ro/';?>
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
    <link rel="stylesheet" href="<?= $hostname ?>styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script>
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  </head>
  <body>
    <header style="margin-bottom: 50px; margin-top: 50px; margin-bottom: 30px;">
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
    
    
    
    
    
    <section class="banner" style="margin-bottom: 30px;">
        <div class="container">
            <div class="row" style="margin-bottom: 20px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <h6 class="text-6" style="font-weight: 600;">Plantare <?= $detalii['localitate'] ?>, <?= $detalii['judet'] ?></h6>
                    <h2 class="text-2">Plantați de: <?= $detalii['nume'] ?></h2>
                  <!--  <h2 class="text-2" style="margin-bottom: 10px;">Sponsor: [nume-sponsor-luat-de-la-felicitari ]</h2> -->
                    <h6 class="text-6">Specii plantate: <?= $obs ?></h6>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <div class="steps-single-wrap g-back">
                    <div class="g-back-inner">
                        <div class="svg-left">
                            <svg width="58" height="35" viewBox="0 0 58 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M52.8057 26.2528C52.5385 24.0449 49.8525 14.6229 48.7697 13.2447L44.7055 26.2669L52.8057 26.2528ZM57.6292 29.881L50.5135 29.9232L50.4713 34.9295L46.8993 34.9436L46.8431 29.9091H39.7273C39.7133 29.6841 47.9822 2.44453 49.2759 1.01013C50.415 4.82114 57.6855 27.7856 57.6292 29.881Z" fill="#E31E24"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.08455 13.2027L4.89384 26.1967L13.1487 26.267L9.54862 13.8918C9.01423 12.8792 9.50643 13.6949 9.08455 13.2027ZM17.916 29.9093L10.8846 29.9233L10.8424 34.9437L7.36889 35L7.15795 29.9374L0 29.9093C0.492197 27.1951 5.38604 12.6824 6.84857 8.4776L9.28143 1.5306C9.32361 1.47434 9.39393 1.36184 9.46424 1.27747C10.2799 2.48686 11.2502 6.60725 11.7846 8.39322C12.8815 12.0495 18.0285 28.3764 17.916 29.9093Z" fill="#2B4176"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M29.152 13.3291C28.1536 14.7072 25.2707 23.9324 24.8348 26.2528L33.1177 26.2387L29.152 13.3291ZM37.9694 29.7966L30.7692 29.9232L30.713 34.8592L27.141 34.9717L27.0567 29.9653L19.969 29.895C19.9268 29.4591 28.0411 2.52889 29.5177 0.953857L37.9694 29.7966Z" fill="#FECC00"/>
                            </svg>
                        </div> 
                        <div class="g-back-2" style="width: 60px;">
                            <p>Rata de prindere:</p>
                        </div>
                        <div class="g-back-3">
                            <p><?= $prindere ?></p>
                        </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                  <div class="steps-single-wrap g-back">
                    <div class="g-back-inner">
                        <div class="svg-left">
                            <svg width="53" height="39" viewBox="0 0 47 33" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M39.48 14.3344C39.7811 13.5462 39.95 12.6844 39.95 11.7857C39.95 7.8817 36.7922 4.71429 32.9 4.71429C31.4533 4.71429 30.102 5.15625 28.9858 5.90759C26.9516 2.37187 23.1548 0 18.8 0C12.3081 0 7.05 5.27411 7.05 11.7857C7.05 11.9846 7.05734 12.1835 7.06469 12.3824C2.95219 13.8335 0 17.767 0 22.3929C0 28.2489 4.73672 33 10.575 33H37.6C42.792 33 47 28.7792 47 23.5714C47 19.0118 43.7687 15.2036 39.48 14.3344Z" fill="#00C2FF"/>
                            </svg>
                        </div> 
                        <div class="g-back-2" style="width: 130px;">
                            <p>În 1 ani, anual se vor sechestra</p>
                        </div>
                        <div class="g-back-3" style="color: #A6CE39;">
                            <p>73 <sup>kg CO2</sup></p>
                        </div>
                    </div>
                  </div>
                </div>
            </div>
            
         <!--    <div class="row" style="margin-top: 30px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <p class="text-6">În N/A ani, anual se vor sechestra</p>
                </div>
            </div>      
            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                    <div class="up-block">
                        <a href="#myModal1" class="up-a">
                            <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.75 20.8125V0.187499H12.25V20.8125H8.75ZM0.1875 12.25V8.75H20.8125V12.25H0.1875Z" fill="white"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                    <div class="up-block">
                        <a href="#myModal2" class="up-a">
                            <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.75 20.8125V0.187499H12.25V20.8125H8.75ZM0.1875 12.25V8.75H20.8125V12.25H0.1875Z" fill="white"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                    <div class="up-block">
                        <a href="#myModal3" class="up-a">
                            <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.75 20.8125V0.187499H12.25V20.8125H8.75ZM0.1875 12.25V8.75H20.8125V12.25H0.1875Z" fill="white"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                    <div class="up-block">
                        <a href="#myModal4" class="up-a">
                            <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.75 20.8125V0.187499H12.25V20.8125H8.75ZM0.1875 12.25V8.75H20.8125V12.25H0.1875Z" fill="white"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>  -->
            
            <div class="row" style="margin-top: 30px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <p class="text-6">Acțiune plantare <?php if(empty($imagini)) { echo ' - Din pacate nu avem inca imagini de la actiune'; } ?></p>
                </div>
            </div>     
            
            <div class="row"> 
                 <?php foreach ($imagini as $image){ //if($image['tip'] != 0) { $find = true; continue; } ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-12">
                    <div class="up-block">
                        <a onclick="openModalImage(this);"  class="single-gal single-img" data-src="<?= $hostname?>libs/ajax/uploads/<?= $image['file_name'] ?> " style="background: url('https://planteazainromania.ro/libs/ajax/uploads/<?= $image['file_name'] ?>');"> 
                            </a>
                    </div>
                </div>
                <?php } ?>
              
            </div>
         
                <div class="modal fade" id="imagem" tabindex="-1" aria-labelledby="imagemModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content" style="padding-bottom: 10px;">
          <div class="modal-header">
            <!--h5 class="modal-title">Despre Noi</h5-->
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> &#206;nchide [x]</button>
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

          <div class="modal fade" id="sendmsg" tabindex="-1" aria-labelledby="pacheteModalLabel" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title">Contacteaza coordonator actiune</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> <span class="inchidere_text_gri">&#206;nchide</span> [x]</button>
               </div>
               <div class="modal-body">
                  <form id="sendmsg_frm">
                     <div class="container">
                        <div class="pop-content">
                           <div class="form-group row">
                              <div class="form-info-text">
                                 <p>Îți mulțumim că vrei sa susții mediul. Îți mulțumim pentru ca vrei sa sprijini
                                    proiectul nostru. 
                                 </p>
                              </div>
                              <div class="alert alert-success" id="pachete-alert" style="display: none;" role="alert">
                                 Te-ai inscris cu succes!
                              </div>
                           </div>
                           <div class="form-group row">
                              <label for="numepre" class="col-sm-5 col-form-label">Numele tau</label>
                              <div class="col-sm-7">
                                 <input type="text" name="companie" class="form-control-plaintext input-normal" id="numepre" value="" required />
                                 <input type="hidden" name="action" value="contact_25">
                                 <input type="hidden" name="to_email" value="<?= $detalii['email'] ?>">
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
                              <label for="adresaemail" class="col-sm-5 col-form-label">Observatii</label>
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
                                    <button class="form-submit" id="sendmsg_btn" type="button">Trimite mesaj</button>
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



            <div class="row" style="margin-top: 30px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="text-center">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#sendmsg">
                        <svg width="307" height="63" viewBox="0 0 307 63" fill="none" xmlns="http://www.w3.org/2000/svg">
<g filter="url(#filter0_d_0_1)">
<rect x="10" y="5" width="287" height="43" rx="7" fill="#A6CE39"/>
<rect x="10.5" y="5.5" width="286" height="42" rx="6.5" stroke="#EFEFEF"/>
</g>
<path d="M29.7727 24H28.3636C28.2803 23.5947 28.1345 23.2386 27.9261 22.9318C27.7216 22.625 27.4716 22.3674 27.1761 22.1591C26.8845 21.947 26.5606 21.7879 26.2045 21.6818C25.8485 21.5758 25.4773 21.5227 25.0909 21.5227C24.3864 21.5227 23.7481 21.7008 23.1761 22.0568C22.608 22.4129 22.1553 22.9375 21.8182 23.6307C21.4848 24.3239 21.3182 25.1742 21.3182 26.1818C21.3182 27.1894 21.4848 28.0398 21.8182 28.733C22.1553 29.4261 22.608 29.9508 23.1761 30.3068C23.7481 30.6629 24.3864 30.8409 25.0909 30.8409C25.4773 30.8409 25.8485 30.7879 26.2045 30.6818C26.5606 30.5758 26.8845 30.4186 27.1761 30.2102C27.4716 29.9981 27.7216 29.7386 27.9261 29.4318C28.1345 29.1212 28.2803 28.7652 28.3636 28.3636H29.7727C29.6667 28.9583 29.4735 29.4905 29.1932 29.9602C28.9129 30.4299 28.5644 30.8295 28.1477 31.1591C27.7311 31.4848 27.2633 31.733 26.7443 31.9034C26.2292 32.0739 25.678 32.1591 25.0909 32.1591C24.0985 32.1591 23.2159 31.9167 22.4432 31.4318C21.6705 30.947 21.0625 30.2576 20.6193 29.3636C20.1761 28.4697 19.9545 27.4091 19.9545 26.1818C19.9545 24.9545 20.1761 23.8939 20.6193 23C21.0625 22.1061 21.6705 21.4167 22.4432 20.9318C23.2159 20.447 24.0985 20.2045 25.0909 20.2045C25.678 20.2045 26.2292 20.2898 26.7443 20.4602C27.2633 20.6307 27.7311 20.8807 28.1477 21.2102C28.5644 21.536 28.9129 21.9337 29.1932 22.4034C29.4735 22.8693 29.6667 23.4015 29.7727 24ZM35.0134 32.1818C34.2255 32.1818 33.5342 31.9943 32.9395 31.6193C32.3486 31.2443 31.8865 30.7197 31.5531 30.0455C31.2236 29.3712 31.0588 28.5833 31.0588 27.6818C31.0588 26.7727 31.2236 25.9792 31.5531 25.3011C31.8865 24.6231 32.3486 24.0966 32.9395 23.7216C33.5342 23.3466 34.2255 23.1591 35.0134 23.1591C35.8012 23.1591 36.4906 23.3466 37.0815 23.7216C37.6762 24.0966 38.1384 24.6231 38.4679 25.3011C38.8012 25.9792 38.9679 26.7727 38.9679 27.6818C38.9679 28.5833 38.8012 29.3712 38.4679 30.0455C38.1384 30.7197 37.6762 31.2443 37.0815 31.6193C36.4906 31.9943 35.8012 32.1818 35.0134 32.1818ZM35.0134 30.9773C35.6118 30.9773 36.1043 30.8239 36.4906 30.517C36.877 30.2102 37.163 29.8068 37.3486 29.3068C37.5342 28.8068 37.627 28.2652 37.627 27.6818C37.627 27.0985 37.5342 26.5549 37.3486 26.0511C37.163 25.5473 36.877 25.1402 36.4906 24.8295C36.1043 24.5189 35.6118 24.3636 35.0134 24.3636C34.4149 24.3636 33.9224 24.5189 33.5361 24.8295C33.1497 25.1402 32.8637 25.5473 32.6781 26.0511C32.4925 26.5549 32.3997 27.0985 32.3997 27.6818C32.3997 28.2652 32.4925 28.8068 32.6781 29.3068C32.8637 29.8068 33.1497 30.2102 33.5361 30.517C33.9224 30.8239 34.4149 30.9773 35.0134 30.9773ZM41.9557 26.75V32H40.6148V23.2727H41.9102V24.6364H42.0239C42.2284 24.1932 42.539 23.8371 42.9557 23.5682C43.3723 23.2955 43.9102 23.1591 44.5693 23.1591C45.1602 23.1591 45.6773 23.2803 46.1205 23.5227C46.5636 23.7614 46.9083 24.125 47.1545 24.6136C47.4008 25.0985 47.5239 25.7121 47.5239 26.4545V32H46.183V26.5455C46.183 25.8598 46.0049 25.3258 45.6489 24.9432C45.2928 24.5568 44.8042 24.3636 44.183 24.3636C43.7549 24.3636 43.3723 24.4564 43.0352 24.642C42.7019 24.8277 42.4386 25.0985 42.2455 25.4545C42.0523 25.8106 41.9557 26.2424 41.9557 26.75ZM53.3696 23.2727V24.4091H48.8469V23.2727H53.3696ZM50.1651 21.1818H51.506V29.5C51.506 29.8788 51.5609 30.1629 51.6707 30.3523C51.7844 30.5379 51.9283 30.6629 52.1026 30.7273C52.2806 30.7879 52.4681 30.8182 52.6651 30.8182C52.8128 30.8182 52.934 30.8106 53.0287 30.7955C53.1234 30.7765 53.1991 30.7614 53.256 30.75L53.5287 31.9545C53.4378 31.9886 53.3109 32.0227 53.148 32.0568C52.9851 32.0947 52.7787 32.1136 52.5287 32.1136C52.1499 32.1136 51.7787 32.0322 51.4151 31.8693C51.0552 31.7064 50.756 31.4583 50.5173 31.125C50.2825 30.7917 50.1651 30.3712 50.1651 29.8636V21.1818ZM57.5548 32.2045C57.0018 32.2045 56.4999 32.1004 56.0491 31.892C55.5984 31.6799 55.2404 31.375 54.9753 30.9773C54.7101 30.5758 54.5776 30.0909 54.5776 29.5227C54.5776 29.0227 54.676 28.6174 54.873 28.3068C55.07 27.9924 55.3332 27.7462 55.6628 27.5682C55.9923 27.3902 56.356 27.2576 56.7537 27.1705C57.1552 27.0795 57.5586 27.0076 57.9639 26.9545C58.4942 26.8864 58.9241 26.8352 59.2537 26.8011C59.587 26.7633 59.8295 26.7008 59.981 26.6136C60.1363 26.5265 60.2139 26.375 60.2139 26.1591V26.1136C60.2139 25.553 60.0605 25.1174 59.7537 24.8068C59.4507 24.4962 58.9904 24.3409 58.373 24.3409C57.7329 24.3409 57.231 24.4811 56.8673 24.7614C56.5037 25.0417 56.248 25.3409 56.1003 25.6591L54.8276 25.2045C55.0548 24.6742 55.3579 24.2614 55.7366 23.9659C56.1192 23.6667 56.5359 23.4583 56.9866 23.3409C57.4412 23.2197 57.8882 23.1591 58.3276 23.1591C58.6079 23.1591 58.9298 23.1932 59.2935 23.2614C59.6609 23.3258 60.0151 23.4602 60.356 23.6648C60.7007 23.8693 60.9866 24.178 61.2139 24.5909C61.4412 25.0038 61.5548 25.5568 61.5548 26.25V32H60.2139V30.8182H60.1457C60.0548 31.0076 59.9033 31.2102 59.6912 31.4261C59.4791 31.642 59.1969 31.8258 58.8446 31.9773C58.4923 32.1288 58.0624 32.2045 57.5548 32.2045ZM57.7594 31C58.2897 31 58.7366 30.8958 59.1003 30.6875C59.4677 30.4792 59.7442 30.2102 59.9298 29.8807C60.1192 29.5511 60.2139 29.2045 60.2139 28.8409V27.6136C60.1571 27.6818 60.0321 27.7443 59.8389 27.8011C59.6495 27.8542 59.4298 27.9015 59.1798 27.9432C58.9336 27.9811 58.6931 28.0152 58.4582 28.0455C58.2272 28.072 58.0397 28.0947 57.8957 28.1136C57.5473 28.1591 57.2215 28.233 56.9185 28.3352C56.6192 28.4337 56.3768 28.5833 56.1912 28.7841C56.0094 28.9811 55.9185 29.25 55.9185 29.5909C55.9185 30.0568 56.0908 30.4091 56.4355 30.6477C56.784 30.8826 57.2253 31 57.7594 31ZM67.1477 32.1818C66.3295 32.1818 65.625 31.9886 65.0341 31.6023C64.4432 31.2159 63.9886 30.6837 63.6705 30.0057C63.3523 29.3277 63.1932 28.553 63.1932 27.6818C63.1932 26.7955 63.3561 26.0133 63.6818 25.3352C64.0114 24.6534 64.4697 24.1212 65.0568 23.7386C65.6477 23.3523 66.3371 23.1591 67.125 23.1591C67.7386 23.1591 68.2917 23.2727 68.7841 23.5C69.2765 23.7273 69.6799 24.0455 69.9943 24.4545C70.3087 24.8636 70.5038 25.3409 70.5795 25.8864H69.2386C69.1364 25.4886 68.9091 25.1364 68.5568 24.8295C68.2083 24.5189 67.7386 24.3636 67.1477 24.3636C66.625 24.3636 66.1667 24.5 65.7727 24.7727C65.3826 25.0417 65.0777 25.4223 64.858 25.9148C64.642 26.4034 64.5341 26.9773 64.5341 27.6364C64.5341 28.3106 64.6402 28.8977 64.8523 29.3977C65.0682 29.8977 65.3712 30.286 65.7614 30.5625C66.1553 30.839 66.6174 30.9773 67.1477 30.9773C67.4962 30.9773 67.8125 30.9167 68.0966 30.7955C68.3807 30.6742 68.6212 30.5 68.8182 30.2727C69.0152 30.0455 69.1553 29.7727 69.2386 29.4545H70.5795C70.5038 29.9697 70.3163 30.4337 70.017 30.8466C69.7216 31.2557 69.3295 31.5814 68.8409 31.8239C68.3561 32.0625 67.7917 32.1818 67.1477 32.1818ZM75.9352 23.2727V24.4091H71.4125V23.2727H75.9352ZM72.7307 21.1818H74.0716V29.5C74.0716 29.8788 74.1265 30.1629 74.2364 30.3523C74.35 30.5379 74.4939 30.6629 74.6682 30.7273C74.8462 30.7879 75.0337 30.8182 75.2307 30.8182C75.3784 30.8182 75.4996 30.8106 75.5943 30.7955C75.689 30.7765 75.7648 30.7614 75.8216 30.75L76.0943 31.9545C76.0034 31.9886 75.8765 32.0227 75.7136 32.0568C75.5508 32.0947 75.3443 32.1136 75.0943 32.1136C74.7155 32.1136 74.3443 32.0322 73.9807 31.8693C73.6208 31.7064 73.3216 31.4583 73.083 31.125C72.8481 30.7917 72.7307 30.3712 72.7307 29.8636V21.1818ZM81.1176 32.1818C80.2767 32.1818 79.5513 31.9962 78.9415 31.625C78.3354 31.25 77.8676 30.7273 77.5381 30.0568C77.2123 29.3826 77.0494 28.5985 77.0494 27.7045C77.0494 26.8106 77.2123 26.0227 77.5381 25.3409C77.8676 24.6553 78.3259 24.1212 78.9131 23.7386C79.504 23.3523 80.1934 23.1591 80.9813 23.1591C81.4358 23.1591 81.8847 23.2348 82.3278 23.3864C82.771 23.5379 83.1744 23.7841 83.5381 24.125C83.9017 24.4621 84.1915 24.9091 84.4074 25.4659C84.6233 26.0227 84.7313 26.7083 84.7313 27.5227V28.0909H78.004V26.9318H83.3676C83.3676 26.4394 83.2691 26 83.0722 25.6136C82.879 25.2273 82.6025 24.9223 82.2426 24.6989C81.8866 24.4754 81.4661 24.3636 80.9813 24.3636C80.4472 24.3636 79.985 24.4962 79.5949 24.7614C79.2085 25.0227 78.9112 25.3636 78.7028 25.7841C78.4945 26.2045 78.3903 26.6553 78.3903 27.1364V27.9091C78.3903 28.5682 78.504 29.1269 78.7313 29.5852C78.9623 30.0398 79.2824 30.3864 79.6915 30.625C80.1006 30.8598 80.5759 30.9773 81.1176 30.9773C81.4699 30.9773 81.7881 30.928 82.0722 30.8295C82.36 30.7273 82.6081 30.5758 82.8165 30.375C83.0248 30.1705 83.1858 29.9167 83.2994 29.6136L84.5949 29.9773C84.4585 30.4167 84.2294 30.803 83.9074 31.1364C83.5854 31.4659 83.1877 31.7235 82.7142 31.9091C82.2407 32.0909 81.7085 32.1818 81.1176 32.1818ZM88.9392 32.2045C88.3862 32.2045 87.8843 32.1004 87.4335 31.892C86.9828 31.6799 86.6248 31.375 86.3597 30.9773C86.0945 30.5758 85.9619 30.0909 85.9619 29.5227C85.9619 29.0227 86.0604 28.6174 86.2574 28.3068C86.4544 27.9924 86.7176 27.7462 87.0472 27.5682C87.3767 27.3902 87.7403 27.2576 88.1381 27.1705C88.5396 27.0795 88.943 27.0076 89.3483 26.9545C89.8786 26.8864 90.3085 26.8352 90.6381 26.8011C90.9714 26.7633 91.2138 26.7008 91.3653 26.6136C91.5206 26.5265 91.5983 26.375 91.5983 26.1591V26.1136C91.5983 25.553 91.4449 25.1174 91.1381 24.8068C90.835 24.4962 90.3748 24.3409 89.7574 24.3409C89.1172 24.3409 88.6153 24.4811 88.2517 24.7614C87.8881 25.0417 87.6324 25.3409 87.4847 25.6591L86.2119 25.2045C86.4392 24.6742 86.7422 24.2614 87.121 23.9659C87.5036 23.6667 87.9203 23.4583 88.371 23.3409C88.8256 23.2197 89.2725 23.1591 89.7119 23.1591C89.9922 23.1591 90.3142 23.1932 90.6778 23.2614C91.0453 23.3258 91.3994 23.4602 91.7403 23.6648C92.085 23.8693 92.371 24.178 92.5983 24.5909C92.8256 25.0038 92.9392 25.5568 92.9392 26.25V32H91.5983V30.8182H91.5301C91.4392 31.0076 91.2877 31.2102 91.0756 31.4261C90.8635 31.642 90.5813 31.8258 90.229 31.9773C89.8767 32.1288 89.4468 32.2045 88.9392 32.2045ZM89.1438 31C89.6741 31 90.121 30.8958 90.4847 30.6875C90.8521 30.4792 91.1286 30.2102 91.3142 29.8807C91.5036 29.5511 91.5983 29.2045 91.5983 28.8409V27.6136C91.5415 27.6818 91.4165 27.7443 91.2233 27.8011C91.0339 27.8542 90.8142 27.9015 90.5642 27.9432C90.318 27.9811 90.0775 28.0152 89.8426 28.0455C89.6116 28.072 89.4241 28.0947 89.2801 28.1136C88.9316 28.1591 88.6059 28.233 88.3028 28.3352C88.0036 28.4337 87.7612 28.5833 87.5756 28.7841C87.3938 28.9811 87.3028 29.25 87.3028 29.5909C87.3028 30.0568 87.4752 30.4091 87.8199 30.6477C88.1684 30.8826 88.6097 31 89.1438 31ZM94.7366 32V30.9773L99.6912 24.6136V24.5227H94.8957V23.2727H101.418V24.3409L96.6003 30.6591V30.75H101.578V32H94.7366ZM105.811 32.2045C105.258 32.2045 104.756 32.1004 104.305 31.892C103.855 31.6799 103.497 31.375 103.232 30.9773C102.966 30.5758 102.834 30.0909 102.834 29.5227C102.834 29.0227 102.932 28.6174 103.129 28.3068C103.326 27.9924 103.589 27.7462 103.919 27.5682C104.249 27.3902 104.612 27.2576 105.01 27.1705C105.411 27.0795 105.815 27.0076 106.22 26.9545C106.75 26.8864 107.18 26.8352 107.51 26.8011C107.843 26.7633 108.086 26.7008 108.237 26.6136C108.393 26.5265 108.47 26.375 108.47 26.1591V26.1136C108.47 25.553 108.317 25.1174 108.01 24.8068C107.707 24.4962 107.247 24.3409 106.629 24.3409C105.989 24.3409 105.487 24.4811 105.124 24.7614C104.76 25.0417 104.504 25.3409 104.357 25.6591L103.084 25.2045C103.311 24.6742 103.614 24.2614 103.993 23.9659C104.375 23.6667 104.792 23.4583 105.243 23.3409C105.697 23.2197 106.144 23.1591 106.584 23.1591C106.864 23.1591 107.186 23.1932 107.55 23.2614C107.917 23.3258 108.271 23.4602 108.612 23.6648C108.957 23.8693 109.243 24.178 109.47 24.5909C109.697 25.0038 109.811 25.5568 109.811 26.25V32H108.47V30.8182H108.402C108.311 31.0076 108.16 31.2102 107.947 31.4261C107.735 31.642 107.453 31.8258 107.101 31.9773C106.749 32.1288 106.319 32.2045 105.811 32.2045ZM106.016 31C106.546 31 106.993 30.8958 107.357 30.6875C107.724 30.4792 108 30.2102 108.186 29.8807C108.375 29.5511 108.47 29.2045 108.47 28.8409V27.6136C108.413 27.6818 108.288 27.7443 108.095 27.8011C107.906 27.8542 107.686 27.9015 107.436 27.9432C107.19 27.9811 106.949 28.0152 106.714 28.0455C106.483 28.072 106.296 28.0947 106.152 28.1136C105.804 28.1591 105.478 28.233 105.175 28.3352C104.875 28.4337 104.633 28.5833 104.447 28.7841C104.266 28.9811 104.175 29.25 104.175 29.5909C104.175 30.0568 104.347 30.4091 104.692 30.6477C105.04 30.8826 105.482 31 106.016 31ZM107.788 20.3636H109.038C109.038 20.9773 108.826 21.4792 108.402 21.8693C107.978 22.2595 107.402 22.4545 106.675 22.4545C105.959 22.4545 105.389 22.2595 104.964 21.8693C104.544 21.4792 104.334 20.9773 104.334 20.3636H105.584C105.584 20.6591 105.665 20.9186 105.828 21.142C105.995 21.3655 106.277 21.4773 106.675 21.4773C107.072 21.4773 107.357 21.3655 107.527 21.142C107.701 20.9186 107.788 20.6591 107.788 20.3636ZM119.504 32.1818C118.686 32.1818 117.981 31.9886 117.39 31.6023C116.799 31.2159 116.345 30.6837 116.027 30.0057C115.709 29.3277 115.549 28.553 115.549 27.6818C115.549 26.7955 115.712 26.0133 116.038 25.3352C116.368 24.6534 116.826 24.1212 117.413 23.7386C118.004 23.3523 118.693 23.1591 119.481 23.1591C120.095 23.1591 120.648 23.2727 121.14 23.5C121.633 23.7273 122.036 24.0455 122.351 24.4545C122.665 24.8636 122.86 25.3409 122.936 25.8864H121.595C121.493 25.4886 121.265 25.1364 120.913 24.8295C120.565 24.5189 120.095 24.3636 119.504 24.3636C118.981 24.3636 118.523 24.5 118.129 24.7727C117.739 25.0417 117.434 25.4223 117.214 25.9148C116.998 26.4034 116.89 26.9773 116.89 27.6364C116.89 28.3106 116.996 28.8977 117.209 29.3977C117.424 29.8977 117.727 30.286 118.118 30.5625C118.512 30.839 118.974 30.9773 119.504 30.9773C119.852 30.9773 120.169 30.9167 120.453 30.7955C120.737 30.6742 120.977 30.5 121.174 30.2727C121.371 30.0455 121.512 29.7727 121.595 29.4545H122.936C122.86 29.9697 122.673 30.4337 122.373 30.8466C122.078 31.2557 121.686 31.5814 121.197 31.8239C120.712 32.0625 120.148 32.1818 119.504 32.1818ZM128.041 32.1818C127.254 32.1818 126.562 31.9943 125.968 31.6193C125.377 31.2443 124.915 30.7197 124.581 30.0455C124.252 29.3712 124.087 28.5833 124.087 27.6818C124.087 26.7727 124.252 25.9792 124.581 25.3011C124.915 24.6231 125.377 24.0966 125.968 23.7216C126.562 23.3466 127.254 23.1591 128.041 23.1591C128.829 23.1591 129.519 23.3466 130.11 23.7216C130.704 24.0966 131.166 24.6231 131.496 25.3011C131.829 25.9792 131.996 26.7727 131.996 27.6818C131.996 28.5833 131.829 29.3712 131.496 30.0455C131.166 30.7197 130.704 31.2443 130.11 31.6193C129.519 31.9943 128.829 32.1818 128.041 32.1818ZM128.041 30.9773C128.64 30.9773 129.132 30.8239 129.519 30.517C129.905 30.2102 130.191 29.8068 130.377 29.3068C130.562 28.8068 130.655 28.2652 130.655 27.6818C130.655 27.0985 130.562 26.5549 130.377 26.0511C130.191 25.5473 129.905 25.1402 129.519 24.8295C129.132 24.5189 128.64 24.3636 128.041 24.3636C127.443 24.3636 126.951 24.5189 126.564 24.8295C126.178 25.1402 125.892 25.5473 125.706 26.0511C125.521 26.5549 125.428 27.0985 125.428 27.6818C125.428 28.2652 125.521 28.8068 125.706 29.3068C125.892 29.8068 126.178 30.2102 126.564 30.517C126.951 30.8239 127.443 30.9773 128.041 30.9773ZM137.188 32.1818C136.4 32.1818 135.709 31.9943 135.114 31.6193C134.524 31.2443 134.061 30.7197 133.728 30.0455C133.399 29.3712 133.234 28.5833 133.234 27.6818C133.234 26.7727 133.399 25.9792 133.728 25.3011C134.061 24.6231 134.524 24.0966 135.114 23.7216C135.709 23.3466 136.4 23.1591 137.188 23.1591C137.976 23.1591 138.666 23.3466 139.257 23.7216C139.851 24.0966 140.313 24.6231 140.643 25.3011C140.976 25.9792 141.143 26.7727 141.143 27.6818C141.143 28.5833 140.976 29.3712 140.643 30.0455C140.313 30.7197 139.851 31.2443 139.257 31.6193C138.666 31.9943 137.976 32.1818 137.188 32.1818ZM137.188 30.9773C137.787 30.9773 138.279 30.8239 138.666 30.517C139.052 30.2102 139.338 29.8068 139.524 29.3068C139.709 28.8068 139.802 28.2652 139.802 27.6818C139.802 27.0985 139.709 26.5549 139.524 26.0511C139.338 25.5473 139.052 25.1402 138.666 24.8295C138.279 24.5189 137.787 24.3636 137.188 24.3636C136.59 24.3636 136.097 24.5189 135.711 24.8295C135.325 25.1402 135.039 25.5473 134.853 26.0511C134.668 26.5549 134.575 27.0985 134.575 27.6818C134.575 28.2652 134.668 28.8068 134.853 29.3068C135.039 29.8068 135.325 30.2102 135.711 30.517C136.097 30.8239 136.59 30.9773 137.188 30.9773ZM142.79 32V23.2727H144.085V24.5909H144.176C144.335 24.1591 144.623 23.8087 145.04 23.5398C145.456 23.2708 145.926 23.1364 146.449 23.1364C146.547 23.1364 146.67 23.1383 146.818 23.142C146.966 23.1458 147.078 23.1515 147.153 23.1591V24.5227C147.108 24.5114 147.004 24.4943 146.841 24.4716C146.682 24.4451 146.513 24.4318 146.335 24.4318C145.911 24.4318 145.532 24.5208 145.199 24.6989C144.869 24.8731 144.608 25.1155 144.415 25.4261C144.225 25.733 144.131 26.0833 144.131 26.4773V32H142.79ZM151.373 32.1818C150.645 32.1818 150.003 31.9981 149.447 31.6307C148.89 31.2595 148.454 30.7367 148.14 30.0625C147.825 29.3845 147.668 28.5833 147.668 27.6591C147.668 26.7424 147.825 25.947 148.14 25.2727C148.454 24.5985 148.892 24.0777 149.452 23.7102C150.013 23.3428 150.661 23.1591 151.395 23.1591C151.964 23.1591 152.412 23.2538 152.742 23.4432C153.075 23.6288 153.329 23.8409 153.503 24.0795C153.681 24.3144 153.82 24.5076 153.918 24.6591H154.032V20.3636H155.373V32H154.077V30.6591H153.918C153.82 30.8182 153.68 31.0189 153.498 31.2614C153.316 31.5 153.056 31.714 152.719 31.9034C152.382 32.089 151.933 32.1818 151.373 32.1818ZM151.555 30.9773C152.092 30.9773 152.547 30.8371 152.918 30.5568C153.289 30.2727 153.572 29.8807 153.765 29.3807C153.958 28.8769 154.055 28.2955 154.055 27.6364C154.055 26.9848 153.96 26.4148 153.77 25.9261C153.581 25.4337 153.301 25.0511 152.93 24.7784C152.558 24.5019 152.1 24.3636 151.555 24.3636C150.986 24.3636 150.513 24.5095 150.134 24.8011C149.759 25.089 149.477 25.4811 149.287 25.9773C149.102 26.4697 149.009 27.0227 149.009 27.6364C149.009 28.2576 149.104 28.822 149.293 29.3295C149.486 29.8333 149.77 30.2348 150.145 30.5341C150.524 30.8295 150.994 30.9773 151.555 30.9773ZM161.16 32.1818C160.372 32.1818 159.681 31.9943 159.086 31.6193C158.495 31.2443 158.033 30.7197 157.7 30.0455C157.37 29.3712 157.206 28.5833 157.206 27.6818C157.206 26.7727 157.37 25.9792 157.7 25.3011C158.033 24.6231 158.495 24.0966 159.086 23.7216C159.681 23.3466 160.372 23.1591 161.16 23.1591C161.948 23.1591 162.637 23.3466 163.228 23.7216C163.823 24.0966 164.285 24.6231 164.615 25.3011C164.948 25.9792 165.115 26.7727 165.115 27.6818C165.115 28.5833 164.948 29.3712 164.615 30.0455C164.285 30.7197 163.823 31.2443 163.228 31.6193C162.637 31.9943 161.948 32.1818 161.16 32.1818ZM161.16 30.9773C161.759 30.9773 162.251 30.8239 162.637 30.517C163.024 30.2102 163.31 29.8068 163.495 29.3068C163.681 28.8068 163.774 28.2652 163.774 27.6818C163.774 27.0985 163.681 26.5549 163.495 26.0511C163.31 25.5473 163.024 25.1402 162.637 24.8295C162.251 24.5189 161.759 24.3636 161.16 24.3636C160.562 24.3636 160.069 24.5189 159.683 24.8295C159.297 25.1402 159.011 25.5473 158.825 26.0511C158.639 26.5549 158.547 27.0985 158.547 27.6818C158.547 28.2652 158.639 28.8068 158.825 29.3068C159.011 29.8068 159.297 30.2102 159.683 30.517C160.069 30.8239 160.562 30.9773 161.16 30.9773ZM168.103 26.75V32H166.762V23.2727H168.057V24.6364H168.171C168.375 24.1932 168.686 23.8371 169.103 23.5682C169.519 23.2955 170.057 23.1591 170.716 23.1591C171.307 23.1591 171.824 23.2803 172.267 23.5227C172.711 23.7614 173.055 24.125 173.301 24.6136C173.548 25.0985 173.671 25.7121 173.671 26.4545V32H172.33V26.5455C172.33 25.8598 172.152 25.3258 171.796 24.9432C171.44 24.5568 170.951 24.3636 170.33 24.3636C169.902 24.3636 169.519 24.4564 169.182 24.642C168.849 24.8277 168.586 25.0985 168.392 25.4545C168.199 25.8106 168.103 26.2424 168.103 26.75ZM178.289 32.2045C177.736 32.2045 177.234 32.1004 176.784 31.892C176.333 31.6799 175.975 31.375 175.71 30.9773C175.445 30.5758 175.312 30.0909 175.312 29.5227C175.312 29.0227 175.41 28.6174 175.607 28.3068C175.804 27.9924 176.068 27.7462 176.397 27.5682C176.727 27.3902 177.09 27.2576 177.488 27.1705C177.89 27.0795 178.293 27.0076 178.698 26.9545C179.229 26.8864 179.659 26.8352 179.988 26.8011C180.321 26.7633 180.564 26.7008 180.715 26.6136C180.871 26.5265 180.948 26.375 180.948 26.1591V26.1136C180.948 25.553 180.795 25.1174 180.488 24.8068C180.185 24.4962 179.725 24.3409 179.107 24.3409C178.467 24.3409 177.965 24.4811 177.602 24.7614C177.238 25.0417 176.982 25.3409 176.835 25.6591L175.562 25.2045C175.789 24.6742 176.092 24.2614 176.471 23.9659C176.854 23.6667 177.27 23.4583 177.721 23.3409C178.176 23.2197 178.623 23.1591 179.062 23.1591C179.342 23.1591 179.664 23.1932 180.028 23.2614C180.395 23.3258 180.749 23.4602 181.09 23.6648C181.435 23.8693 181.721 24.178 181.948 24.5909C182.176 25.0038 182.289 25.5568 182.289 26.25V32H180.948V30.8182H180.88C180.789 31.0076 180.638 31.2102 180.426 31.4261C180.213 31.642 179.931 31.8258 179.579 31.9773C179.227 32.1288 178.797 32.2045 178.289 32.2045ZM178.494 31C179.024 31 179.471 30.8958 179.835 30.6875C180.202 30.4792 180.479 30.2102 180.664 29.8807C180.854 29.5511 180.948 29.2045 180.948 28.8409V27.6136C180.891 27.6818 180.766 27.7443 180.573 27.8011C180.384 27.8542 180.164 27.9015 179.914 27.9432C179.668 27.9811 179.427 28.0152 179.193 28.0455C178.962 28.072 178.774 28.0947 178.63 28.1136C178.282 28.1591 177.956 28.233 177.653 28.3352C177.354 28.4337 177.111 28.5833 176.926 28.7841C176.744 28.9811 176.653 29.25 176.653 29.5909C176.653 30.0568 176.825 30.4091 177.17 30.6477C177.518 30.8826 177.96 31 178.494 31ZM188.132 23.2727V24.4091H183.609V23.2727H188.132ZM184.928 21.1818H186.268V29.5C186.268 29.8788 186.323 30.1629 186.433 30.3523C186.547 30.5379 186.691 30.6629 186.865 30.7273C187.043 30.7879 187.231 30.8182 187.428 30.8182C187.575 30.8182 187.696 30.8106 187.791 30.7955C187.886 30.7765 187.962 30.7614 188.018 30.75L188.291 31.9545C188.2 31.9886 188.073 32.0227 187.911 32.0568C187.748 32.0947 187.541 32.1136 187.291 32.1136C186.912 32.1136 186.541 32.0322 186.178 31.8693C185.818 31.7064 185.518 31.4583 185.28 31.125C185.045 30.7917 184.928 30.3712 184.928 29.8636V21.1818ZM193.201 32.1818C192.413 32.1818 191.722 31.9943 191.127 31.6193C190.536 31.2443 190.074 30.7197 189.741 30.0455C189.411 29.3712 189.246 28.5833 189.246 27.6818C189.246 26.7727 189.411 25.9792 189.741 25.3011C190.074 24.6231 190.536 24.0966 191.127 23.7216C191.722 23.3466 192.413 23.1591 193.201 23.1591C193.989 23.1591 194.678 23.3466 195.269 23.7216C195.864 24.0966 196.326 24.6231 196.655 25.3011C196.989 25.9792 197.155 26.7727 197.155 27.6818C197.155 28.5833 196.989 29.3712 196.655 30.0455C196.326 30.7197 195.864 31.2443 195.269 31.6193C194.678 31.9943 193.989 32.1818 193.201 32.1818ZM193.201 30.9773C193.799 30.9773 194.292 30.8239 194.678 30.517C195.064 30.2102 195.35 29.8068 195.536 29.3068C195.722 28.8068 195.814 28.2652 195.814 27.6818C195.814 27.0985 195.722 26.5549 195.536 26.0511C195.35 25.5473 195.064 25.1402 194.678 24.8295C194.292 24.5189 193.799 24.3636 193.201 24.3636C192.602 24.3636 192.11 24.5189 191.724 24.8295C191.337 25.1402 191.051 25.5473 190.866 26.0511C190.68 26.5549 190.587 27.0985 190.587 27.6818C190.587 28.2652 190.68 28.8068 190.866 29.3068C191.051 29.8068 191.337 30.2102 191.724 30.517C192.11 30.8239 192.602 30.9773 193.201 30.9773ZM198.802 32V23.2727H200.098V24.5909H200.189C200.348 24.1591 200.636 23.8087 201.052 23.5398C201.469 23.2708 201.939 23.1364 202.461 23.1364C202.56 23.1364 202.683 23.1383 202.831 23.142C202.978 23.1458 203.09 23.1515 203.166 23.1591V24.5227C203.12 24.5114 203.016 24.4943 202.853 24.4716C202.694 24.4451 202.526 24.4318 202.348 24.4318C201.923 24.4318 201.545 24.5208 201.211 24.6989C200.882 24.8731 200.62 25.1155 200.427 25.4261C200.238 25.733 200.143 26.0833 200.143 26.4773V32H198.802ZM208.455 35.2727V23.2727H209.751V24.6591H209.91C210.008 24.5076 210.145 24.3144 210.319 24.0795C210.497 23.8409 210.751 23.6288 211.08 23.4432C211.414 23.2538 211.864 23.1591 212.433 23.1591C213.168 23.1591 213.815 23.3428 214.376 23.7102C214.936 24.0777 215.374 24.5985 215.688 25.2727C216.003 25.947 216.16 26.7424 216.16 27.6591C216.16 28.5833 216.003 29.3845 215.688 30.0625C215.374 30.7367 214.938 31.2595 214.382 31.6307C213.825 31.9981 213.183 32.1818 212.455 32.1818C211.895 32.1818 211.446 32.089 211.109 31.9034C210.772 31.714 210.512 31.5 210.33 31.2614C210.149 31.0189 210.008 30.8182 209.91 30.6591H209.796V35.2727H208.455ZM209.774 27.6364C209.774 28.2955 209.87 28.8769 210.063 29.3807C210.257 29.8807 210.539 30.2727 210.91 30.5568C211.281 30.8371 211.736 30.9773 212.274 30.9773C212.834 30.9773 213.302 30.8295 213.677 30.5341C214.056 30.2348 214.34 29.8333 214.529 29.3295C214.722 28.822 214.819 28.2576 214.819 27.6364C214.819 27.0227 214.724 26.4697 214.535 25.9773C214.349 25.4811 214.067 25.089 213.688 24.8011C213.313 24.5095 212.842 24.3636 212.274 24.3636C211.728 24.3636 211.27 24.5019 210.899 24.7784C210.527 25.0511 210.247 25.4337 210.058 25.9261C209.868 26.4148 209.774 26.9848 209.774 27.6364ZM219.146 20.3636V32H217.805V20.3636H219.146ZM223.77 32.2045C223.217 32.2045 222.716 32.1004 222.265 31.892C221.814 31.6799 221.456 31.375 221.191 30.9773C220.926 30.5758 220.793 30.0909 220.793 29.5227C220.793 29.0227 220.892 28.6174 221.089 28.3068C221.286 27.9924 221.549 27.7462 221.878 27.5682C222.208 27.3902 222.572 27.2576 222.969 27.1705C223.371 27.0795 223.774 27.0076 224.18 26.9545C224.71 26.8864 225.14 26.8352 225.469 26.8011C225.803 26.7633 226.045 26.7008 226.197 26.6136C226.352 26.5265 226.43 26.375 226.43 26.1591V26.1136C226.43 25.553 226.276 25.1174 225.969 24.8068C225.666 24.4962 225.206 24.3409 224.589 24.3409C223.948 24.3409 223.447 24.4811 223.083 24.7614C222.719 25.0417 222.464 25.3409 222.316 25.6591L221.043 25.2045C221.27 24.6742 221.573 24.2614 221.952 23.9659C222.335 23.6667 222.752 23.4583 223.202 23.3409C223.657 23.2197 224.104 23.1591 224.543 23.1591C224.823 23.1591 225.145 23.1932 225.509 23.2614C225.877 23.3258 226.231 23.4602 226.572 23.6648C226.916 23.8693 227.202 24.178 227.43 24.5909C227.657 25.0038 227.77 25.5568 227.77 26.25V32H226.43V30.8182H226.361C226.27 31.0076 226.119 31.2102 225.907 31.4261C225.695 31.642 225.413 31.8258 225.06 31.9773C224.708 32.1288 224.278 32.2045 223.77 32.2045ZM223.975 31C224.505 31 224.952 30.8958 225.316 30.6875C225.683 30.4792 225.96 30.2102 226.145 29.8807C226.335 29.5511 226.43 29.2045 226.43 28.8409V27.6136C226.373 27.6818 226.248 27.7443 226.055 27.8011C225.865 27.8542 225.645 27.9015 225.395 27.9432C225.149 27.9811 224.909 28.0152 224.674 28.0455C224.443 28.072 224.255 28.0947 224.111 28.1136C223.763 28.1591 223.437 28.233 223.134 28.3352C222.835 28.4337 222.592 28.5833 222.407 28.7841C222.225 28.9811 222.134 29.25 222.134 29.5909C222.134 30.0568 222.306 30.4091 222.651 30.6477C223 30.8826 223.441 31 223.975 31ZM231.159 26.75V32H229.818V23.2727H231.113V24.6364H231.227C231.432 24.1932 231.742 23.8371 232.159 23.5682C232.575 23.2955 233.113 23.1591 233.772 23.1591C234.363 23.1591 234.88 23.2803 235.324 23.5227C235.767 23.7614 236.111 24.125 236.358 24.6136C236.604 25.0985 236.727 25.7121 236.727 26.4545V32H235.386V26.5455C235.386 25.8598 235.208 25.3258 234.852 24.9432C234.496 24.5568 234.007 24.3636 233.386 24.3636C232.958 24.3636 232.575 24.4564 232.238 24.642C231.905 24.8277 231.642 25.0985 231.449 25.4545C231.255 25.8106 231.159 26.2424 231.159 26.75ZM242.573 23.2727V24.4091H238.05V23.2727H242.573ZM239.368 21.1818H240.709V29.5C240.709 29.8788 240.764 30.1629 240.874 30.3523C240.988 30.5379 241.131 30.6629 241.306 30.7273C241.484 30.7879 241.671 30.8182 241.868 30.8182C242.016 30.8182 242.137 30.8106 242.232 30.7955C242.327 30.7765 242.402 30.7614 242.459 30.75L242.732 31.9545C242.641 31.9886 242.514 32.0227 242.351 32.0568C242.188 32.0947 241.982 32.1136 241.732 32.1136C241.353 32.1136 240.982 32.0322 240.618 31.8693C240.258 31.7064 239.959 31.4583 239.72 31.125C239.486 30.7917 239.368 30.3712 239.368 29.8636V21.1818ZM246.758 32.2045C246.205 32.2045 245.703 32.1004 245.252 31.892C244.802 31.6799 244.444 31.375 244.178 30.9773C243.913 30.5758 243.781 30.0909 243.781 29.5227C243.781 29.0227 243.879 28.6174 244.076 28.3068C244.273 27.9924 244.536 27.7462 244.866 27.5682C245.195 27.3902 245.559 27.2576 245.957 27.1705C246.358 27.0795 246.762 27.0076 247.167 26.9545C247.697 26.8864 248.127 26.8352 248.457 26.8011C248.79 26.7633 249.033 26.7008 249.184 26.6136C249.339 26.5265 249.417 26.375 249.417 26.1591V26.1136C249.417 25.553 249.264 25.1174 248.957 24.8068C248.654 24.4962 248.194 24.3409 247.576 24.3409C246.936 24.3409 246.434 24.4811 246.07 24.7614C245.707 25.0417 245.451 25.3409 245.303 25.6591L244.031 25.2045C244.258 24.6742 244.561 24.2614 244.94 23.9659C245.322 23.6667 245.739 23.4583 246.19 23.3409C246.644 23.2197 247.091 23.1591 247.531 23.1591C247.811 23.1591 248.133 23.1932 248.497 23.2614C248.864 23.3258 249.218 23.4602 249.559 23.6648C249.904 23.8693 250.19 24.178 250.417 24.5909C250.644 25.0038 250.758 25.5568 250.758 26.25V32H249.417V30.8182H249.349C249.258 31.0076 249.106 31.2102 248.894 31.4261C248.682 31.642 248.4 31.8258 248.048 31.9773C247.695 32.1288 247.266 32.2045 246.758 32.2045ZM246.962 31C247.493 31 247.94 30.8958 248.303 30.6875C248.671 30.4792 248.947 30.2102 249.133 29.8807C249.322 29.5511 249.417 29.2045 249.417 28.8409V27.6136C249.36 27.6818 249.235 27.7443 249.042 27.8011C248.853 27.8542 248.633 27.9015 248.383 27.9432C248.137 27.9811 247.896 28.0152 247.661 28.0455C247.43 28.072 247.243 28.0947 247.099 28.1136C246.75 28.1591 246.425 28.233 246.122 28.3352C245.822 28.4337 245.58 28.5833 245.394 28.7841C245.212 28.9811 245.122 29.25 245.122 29.5909C245.122 30.0568 245.294 30.4091 245.639 30.6477C245.987 30.8826 246.428 31 246.962 31ZM252.805 32V23.2727H254.101V24.5909H254.192C254.351 24.1591 254.639 23.8087 255.055 23.5398C255.472 23.2708 255.942 23.1364 256.464 23.1364C256.563 23.1364 256.686 23.1383 256.834 23.142C256.982 23.1458 257.093 23.1515 257.169 23.1591V24.5227C257.124 24.5114 257.019 24.4943 256.857 24.4716C256.697 24.4451 256.529 24.4318 256.351 24.4318C255.927 24.4318 255.548 24.5208 255.214 24.6989C254.885 24.8731 254.624 25.1155 254.43 25.4261C254.241 25.733 254.146 26.0833 254.146 26.4773V32H252.805ZM261.752 32.1818C260.911 32.1818 260.186 31.9962 259.576 31.625C258.97 31.25 258.502 30.7273 258.172 30.0568C257.847 29.3826 257.684 28.5985 257.684 27.7045C257.684 26.8106 257.847 26.0227 258.172 25.3409C258.502 24.6553 258.96 24.1212 259.547 23.7386C260.138 23.3523 260.828 23.1591 261.616 23.1591C262.07 23.1591 262.519 23.2348 262.962 23.3864C263.405 23.5379 263.809 23.7841 264.172 24.125C264.536 24.4621 264.826 24.9091 265.042 25.4659C265.258 26.0227 265.366 26.7083 265.366 27.5227V28.0909H258.638V26.9318H264.002C264.002 26.4394 263.904 26 263.707 25.6136C263.513 25.2273 263.237 24.9223 262.877 24.6989C262.521 24.4754 262.1 24.3636 261.616 24.3636C261.082 24.3636 260.619 24.4962 260.229 24.7614C259.843 25.0227 259.546 25.3636 259.337 25.7841C259.129 26.2045 259.025 26.6553 259.025 27.1364V27.9091C259.025 28.5682 259.138 29.1269 259.366 29.5852C259.597 30.0398 259.917 30.3864 260.326 30.625C260.735 30.8598 261.21 30.9773 261.752 30.9773C262.104 30.9773 262.422 30.928 262.707 30.8295C262.994 30.7273 263.243 30.5758 263.451 30.375C263.659 30.1705 263.82 29.9167 263.934 29.6136L265.229 29.9773C265.093 30.4167 264.864 30.803 264.542 31.1364C264.22 31.4659 263.822 31.7235 263.349 31.9091C262.875 32.0909 262.343 32.1818 261.752 32.1818Z" fill="white"/>
<path d="M286.744 27.645L280.103 34.2856C279.644 34.7446 278.902 34.7446 278.448 34.2856L277.344 33.1821C276.885 32.7231 276.885 31.981 277.344 31.5269L282.051 26.8198L277.344 22.1128C276.885 21.6538 276.885 20.9116 277.344 20.4575L278.443 19.3442C278.902 18.8853 279.644 18.8853 280.098 19.3442L286.739 25.9849C287.203 26.4438 287.203 27.186 286.744 27.645Z" fill="white"/>
<defs>
<filter id="filter0_d_0_1" x="0" y="0" width="307" height="63" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
<feFlood flood-opacity="0" result="BackgroundImageFix"/>
<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
<feOffset dy="5"/>
<feGaussianBlur stdDeviation="5"/>
<feComposite in2="hardAlpha" operator="out"/>
<feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.05 0"/>
<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_0_1"/>
<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_0_1" result="shape"/>
</filter>
</defs>
</svg>
</a>
                    </div>
                </div>
            </div>  
            
        </div>
    </section>
    
    <style>
        .up-block{
            background: #D9D9D9;
            border-radius: 6px;
            width: 100%;
            height: 130px;
            display: table;
            text-align: center;
            margin-bottom: 20px;
        }
        .up-block a{
            display: table-cell;
            vertical-align: middle;
        }
        .text-6{
            font-family: 'Inter';
            font-style: normal;
            font-weight: 500;
            font-size: 16px;
            line-height: 120%;
            /* or 19px */
            letter-spacing: -0.4px;
            /* Title */
            color: #171717;
        }
        .text-2{
            font-family: 'Inter';
            font-style: normal;
            font-weight: 500;
            font-size: 30px;
            line-height: 140%;
            /* identical to box height, or 42px */
            letter-spacing: -0.3px;
            color: #000000;
            margin-bottom: 0;
        }
        .g-back{
            background: #F2FFE2;
        }
        .g-back-inner{
            display: flex;
            width: 100%;
            max-width: 400px;
            margin: auto;
            flex-direction: row;
            align-items: flex-start;
            width: 370px;
        }
        .g-back-inner div{
            margin-right: 15px;
        }
        .g-back > div p{
            margin-bottom: 0;
            line-height: 20px;
        }
        .g-back > div p sup{
            font-size: 22px;
        }
        .g-back-2{
            font-family: 'Inter';
            font-style: normal;
            font-weight: 500;
            font-size: 16px;
            line-height: 140%;
            /* or 22px */
            letter-spacing: -0.3px;
            color: #000000;
        }
        .g-back-3{
            font-family: 'Inter';
            font-style: normal;
            font-weight: 500;
            font-size: 40px;
            line-height: 140%;
            /* identical to box height, or 56px */
            letter-spacing: -0.3px;
            color: #FECC00;
            margin-top: 10px;
        }
        @media(max-width: 510px){
            .g-back-3{
                font-size: 25px;
            }
            .g-back > div p sup {
                font-size: 13px;
                top: -12px;
            }
            .g-back-inner div {
                margin-right: 9px;
            }
        }
    </style>
    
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
    
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="footer-menu">
                        <ul>
                        
                            <li>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#tandc">Termeni si conditii</a>
                            </li>
                            <li>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#pandc">Politica de confidentialitate</a>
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
    
    
    
    
    <div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
       <div class="modal-dialog">
          <div class="modal-content">
             <div class="modal-header">
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	Închide [x]</button>
              </div>
             <div class="modal-body">
                
             </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-default btn-prev">Prev</button>
                <button type="button" class="btn btn-default btn-next">Next</button>
             </div>
          </div>
       </div>
    </div>
    
    <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
       <div class="modal-dialog">
          <div class="modal-content">
             <div class="modal-header">
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	Închide [x]</button>
              </div>
             <div class="modal-body">
                
             </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-default btn-prev">Prev</button>
                <button type="button" class="btn btn-default btn-next">Next</button>
             </div>
          </div>
       </div>
    </div>
    
    <div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
       <div class="modal-dialog">
          <div class="modal-content">
             <div class="modal-header">
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	Închide [x]</button>
              </div>
             <div class="modal-body">
                
             </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-default btn-prev">Prev</button>
                <button type="button" class="btn btn-default btn-next">Next</button>
             </div>
          </div>
       </div>
    </div>
    
    <div class="modal fade" id="myModal4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
       <div class="modal-dialog">
          <div class="modal-content">
             <div class="modal-header">
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	Închide [x]</button>
              </div>
             <div class="modal-body">
                
             </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-default btn-prev">Prev</button>
                <button type="button" class="btn btn-default btn-next">Next</button>
             </div>
          </div>
       </div>
    </div>
    
    <div class="modal fade" id="myModal5" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
       <div class="modal-dialog">
          <div class="modal-content">
             <div class="modal-header">
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	Închide [x]</button>
              </div>
             <div class="modal-body">
                
             </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-default btn-prev">Prev</button>
                <button type="button" class="btn btn-default btn-next">Next</button>
             </div>
          </div>
       </div>
    </div>
    
    <div class="modal fade" id="myModal6" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
       <div class="modal-dialog">
          <div class="modal-content">
             <div class="modal-header">
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	Închide [x]</button>
              </div>
             <div class="modal-body">
                
             </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-default btn-prev">Prev</button>
                <button type="button" class="btn btn-default btn-next">Next</button>
             </div>
          </div>
       </div>
    </div>
    
    <div class="modal fade" id="myModal7" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
       <div class="modal-dialog">
          <div class="modal-content">
             <div class="modal-header">
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	Închide [x]</button>
              </div>
             <div class="modal-body">
                
             </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-default btn-prev">Prev</button>
                <button type="button" class="btn btn-default btn-next">Next</button>
             </div>
          </div>
       </div>
    </div>
    
    <div class="modal fade" id="myModal8" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
       <div class="modal-dialog">
          <div class="modal-content">
             <div class="modal-header">
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">	Închide [x]</button>
              </div>
             <div class="modal-body">
                
             </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-default btn-prev">Prev</button>
                <button type="button" class="btn btn-default btn-next">Next</button>
             </div>
          </div>
       </div>
    </div>
    <script>
    jQuery(document).ready(function() {
      jQuery('.up-a').click(function(e){
        e.preventDefault();
        var href = jQuery(this).attr('href');
        jQuery(href).modal('toggle');
        return false;
      });
      
      jQuery("div[id^='myModal']").each(function(){
          
          var currentModal = jQuery(this);
          
          //click next
          currentModal.find('.btn-next').click(function(){
            currentModal.modal('hide');
            currentModal.closest("div[id^='myModal']").nextAll("div[id^='myModal']").first().modal('show'); 
          });
          
          //click prev
          currentModal.find('.btn-prev').click(function(){
            currentModal.modal('hide');
            currentModal.closest("div[id^='myModal']").prevAll("div[id^='myModal']").first().modal('show'); 
          });
        
        });
      
    });  
    </script>
    
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    
    <!-- Include all compiled plugins (below), or include individual files as needed -->

    <script src="<?= $hostname ?>plugins/chart.min.js"></script>
    <!-- Dropzone JS -->
    <script src="<?= $hostname ?>plugins/dropzone/dropzone.js"></script>
    <!-- Icons library -->
    <script src=" <?= $hostname ?>plugins/feather.min.js"></script>
    <!-- Quill library -->
    <script src="<?= $hostname ?>plugins/quill.js"></script>
    <script src="<?= $hostname ?>script.js"></script>
    <script src="<?= $hostname ?>charts-scripts.js"></script>
        <script src="<?= $hostname ?>scripts.js?v=<?= rand(0,100) ?>"></script>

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
    opacity: 0.5;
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
  </body>
</html>