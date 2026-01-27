<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
opcache_invalidate(__FILE__, true);

class Api_model extends CI_Model
{

    public $testUsers = [33053, 17011, 510, 558, 1307, 31467, 32008, 32160, 32923, 33036, 33047, 33195];

    public function __construct()
    {
        $this->load->helper('url');
        $this->load->model('utils_model');
    }

    //get auth
    public function get_auth($key)
    {
        // echo '<pre>'; print_r($_SERVER); echo '</pre>';
        // $ins = ['IP' => $_SERVER['REMOTE_ADDR'], 'Domain' => $_SERVER['HTTP_REFERER']];
        //$this->db->insert('LogAccess', $ins);
        $check  = $this->check_key($key);
        if (!empty($check)) {
            return true;
        } else {
            echo json_encode(['error' => 'Invalid APiKey']);
            return false;
        }
    }

    public function check_key($key){
      
        $date = date('Y-m-d H:i:s');
        $sql="Select * from ApiToken where ValidUntil > '$date' and BINARY Token = '$key' ";    
        $query = $this->db->query($sql);
        $data= $query->result_array();
        if(!empty($data)){
            return true;
        }
        return false;
    }

    public function generate_declaratia_pdf($project, $partner, $userinfos)
    {

        $name = 'pdf_declaratia_2_' . $partner['Name'] . '_' . $userinfos['Name'];
        $name = preg_replace('/[\s]+/', '_', $name);

        $datawrite = '';

        $this->load->library('Pdf');
        $pdf = new Pdf('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetTitle('Declaratia 2%');
        $pdf->SetHeaderMargin(0);
        $pdf->SetTopMargin(0);
        $pdf->setFooterMargin(0);
        $pdf->SetAutoPageBreak(true, 0);
        $pdf->SetAuthor('RenasteRomania');
        $pdf->SetDisplayMode('real', 'default');
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->AddPage('P');


        $nume = $this->input->post('nume');
        $prenume = $this->input->post('prenume');
        $cnp = $this->input->post('cnp');
        $initialat = $this->input->post('initialat');
        $strada = $this->input->post('strada');
        $judet = $this->input->post('judet');
        $localitate = $this->input->post('localitate');
        $bloc = $this->input->post('bloc');
        $scara = $this->input->post('scara');
        $etaj = $this->input->post('etaj');
        $ap = $this->input->post('ap');
        $numar = $this->input->post('numar');
        $email = $this->input->post('email');
        $telefon = $this->input->post('telefon');
        $codpostal = $this->input->post('codpostal');

        //$pdf->writeHTMLCell(0, 0, '', '',  $datawrite , 0, 1, 0, true, '', true);
        $pdf->setJPEGQuality(100);
        $pdf->Image('static/img/blank_pdf.jpg', 0, 0, 0, 0, 'JPG', '', '', false, 150, '', false, false, 1, false, false, false);

        //year
        $pdf->SetXY(107, 33);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:14px;letter-spacing:8;">' . date("Y") . '</font>', 0, 1, 0, true, '', true);

        $arr = str_split($cnp);

        //CNP******************
        if (!empty($arr)) {
            $h = 118.5;
            foreach ($arr as $l) {
                $pdf->SetXY($h, 53.5);
                $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:9px;">' . $l . '</font>', 0, 1, 0, true, '', true);
                $h = $h + 6.4;
            }
        }

        //end CNP******************

        //name
        $pdf->SetXY(24, 50.6);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:9px;letter-spacing:0;">' . $nume . '</font>', 0, 1, 0, true, '', true);

        //surname
        $pdf->SetXY(24, 58.2);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:9px;letter-spacing:0;">' . $prenume . '</font>', 0, 1, 0, true, '', true);

        //initiala tata
        $pdf->SetXY(104, 50.6);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:9px;letter-spacing:0;">' . $initialat . '</font>', 0, 1, 0, true, '', true);


        //strada
        $pdf->SetXY(24, 66.2);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:9px;letter-spacing:0;">' . $strada . '</font>', 0, 1, 0, true, '', true);

        //nr
        $pdf->SetXY(101, 66.2);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:9px;letter-spacing:0;">' . $nume . '</font>', 0, 1, 0, true, '', true);


        //bloc
        $pdf->SetXY(17, 74);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:9px;letter-spacing:0;">' . $bloc . '</font>', 0, 1, 0, true, '', true);

        //scara
        $pdf->SetXY(38, 74);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:9px;letter-spacing:0;">' . $scara . '<</font>', 0, 1, 0, true, '', true);

        //etaj
        $pdf->SetXY(52, 74);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:9px;letter-spacing:0;">' . $etaj . '</font>', 0, 1, 0, true, '', true);

        //ap
        $pdf->SetXY(65, 74);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:9px;letter-spacing:0;">' . $ap . '</font>', 0, 1, 0, true, '', true);

        //judet
        $pdf->SetXY(90, 74);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:8px;letter-spacing:0;">' . $judet . '</font>', 0, 1, 0, true, '', true);

        //localitate
        $pdf->SetXY(24, 82);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:8px;letter-spacing:0;">' . $localitate . '</font>', 0, 1, 0, true, '', true);

        //cod postal
        $pdf->SetXY(93, 82);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:8px;letter-spacing:0;">' . $codpostal . '</font>', 0, 1, 0, true, '', true);


        //email
        $pdf->SetXY(128, 62);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:8px;letter-spacing:0;">' . $email . '</font>', 0, 1, 0, true, '', true);


        //telefon
        $pdf->SetXY(128, 72);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:8px;letter-spacing:0;">' . $telefon . '</font>', 0, 1, 0, true, '', true);

        //fax
        $pdf->SetXY(128, 81.5);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:8px;letter-spacing:0;"></font>', 0, 1, 0, true, '', true);


        //sociatete
        $pdf->SetXY(62, 138);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:8px;letter-spacing:0;">' . $partner['Name'] . '</font>', 0, 1, 0, true, '', true);

        //CUI
        $pdf->SetXY(159, 131);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:8px;letter-spacing:0;">' . $partner['CUI'] . '</font>', 0, 1, 0, true, '', true);

        //IBAN
        $pdf->SetXY(36, 145.5);
        $pdf->writeHTMLCell(0, 0, '', '', '<font style="color:#000000;font-size:8px;letter-spacing:0;">' . $partner['BankAccount'] . '</font>', 0, 1, 0, true, '', true);

        $pdf->Output('static/' . $name . '.pdf', 'F');
        $file = FRONT_PATH . 'static/' . $name . '.pdf';

        $this->load->model('email_model');

        $message = '
            Salut ' . $userinfos['Name'] . ',

            <p>Ai atasat un exemplu pdf pentru redirectionarea a 2% din impozit catre ' . $partner['Name'] . ' <br/> </p>

            <p>Toate cele bune,<br/>
            <a href="' . SITE_PATH . '">' . ADMIN_NAME . '</a></p>';

        $this->email_model->sendEmail($userinfos['Email'], 'Declaratia 2% ' . ADMIN_NAME, $message, ADMIN_NAME, $file);


    }

    public function get_donez_list($user, $projectid)
    {

        $result = array();

        $project = $this->get_project_by_id_array($projectid);
        $partner = $this->get_partner_by_id_array($project['PartnerID']);

        $temp['id'] = 1;
        $temp['name'] = "Plata online cu cardul";
        $temp['type'] = 1;
        $temp['logo'] = FRONT_PATH . CARD_IMAGES . 'mobilpay.png';
        $result[] = $temp;

        if ($partner['EmailPayPal'] != "") {
            $temp['id'] = 2;
            $temp['name'] = "Plata prin PayPal";
            $temp['type'] = 2;
            $temp['logo'] = FRONT_PATH . CARD_IMAGES . 'paypal.png';
            $result[] = $temp;
        }

        $temp['id'] = 3;
        $temp['name'] = "Declaratia 2%";
        $temp['type'] = 3;
        $temp['logo'] = FRONT_PATH . CARD_IMAGES . 'decl.png';
        $result[] = $temp;



        if ($partner['BankAccount'] != "") {
            $temp['id'] = 4;
            $temp['name'] = "Plata prin transfer bancar";
            $temp['type'] = 4;
            $temp['logo'] = FRONT_PATH . CARD_IMAGES . 'transfer.png';
            $result[] = $temp;
        }
        return $result;
    }


    public function get_donez_new($projectid)
    {

        $project = $this->get_project_by_id_array($projectid);
        $partner = $this->get_partner_by_id_array($project['PartnerID']);

        $result = array();

        $temp['Name'] = '
        <p>
            Îți mulțumim că te gândești să susții această inițiativă.
        </p>

        <h4>' . $partner['Name'] . '</h4>
        <p>
        ' . $partner['Address'] . '<br/>
         CIF: ' . $partner['CUI'] . '<br/>
        ' . $partner['BankAccount'] . '<br/>
        ' . $partner['BankName'] . '
        </p>
        ';
        $result[] = $temp;


        return $result;
    }

    public function get_order_by_id($id)
    {

        $result = '';
        $this->db->select('*');
        $this->db->from('Donatii');
        $this->db->where('id', $id);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }

        return $result;
    }


    public function get_resend_sms($type)
    {
        $html = '';
        if ($type == "sms") {

            $result = array();
            $this->db->select('*');
            $this->db->from('User');
            $this->db->limit(50);
            $this->db->where('Status', 'AwaitingSms');
            $this->db->order_by('ID', 'desc');
            $query = $this->db->get();
            $res = $query->result_array();
            if (count($res) > 0) {
                foreach ($res as $s) {

                    $this->resend_send_sms($s['Phone'], 'Codul de activare cont ' . ADMIN_NAME . ' este: ' . $s['SmsCode']);
                    $html .= '<p>' . $s['Name'] . '  ' . $s['Email'] . ' - ' . $s['Phone'] . ' - sms code: ' . $s['SmsCode'] . '</p>';

                }
            }

        }


        if ($type == "mail") {
            $this->db->select('*');
            $this->db->from('User');
            $this->db->where('Status', 'AwaitingActivation');
            $this->db->order_by('ID', 'desc');
            $this->db->limit(50);
            $query = $this->db->get();
            $resx = $query->result_array();
            if (count($resx) > 0) {

                foreach ($resx as $s) {

                    $cod = $this->utils_model->generatenumber_code(6);
                    $update = array(
                        'SmsCode' => $cod,
                        'Status' => "AwaitingSms",
                        'QRCode' => md5($s['ID'] . '-' . $s['Email']),
                    );

                    $this->db->where('ID', $s['ID']);
                    $this->db->update('User', $update);

                    //generate qr
                    $this->generate_qr($s);

                    //send sms
                    $this->send_sms($s['Phone'], 'Codul de activare cont ' . ADMIN_NAME . ' este: ' . $cod);
                    $html .= '<p>' . $s['Name'] . ' ' . $s['Email'] . ' - ' . $s['Phone'] . ' - sms code: ' . $cod . '</p>';
                }
            }
        }

        echo $html;

    }



    public function resend_send_sms($to, $sms_text)
    {
        if ($to != "") {

            $to = str_replace(".", "", $to);
            $to = str_replace("(", "", $to);
            $to = str_replace(")", "", $to);
            $to = str_replace("+44", "", $to);
            $to = str_replace("+4", "", $to);
            $to = str_replace("+", "", $to);
            $to = str_replace(" ", "", $to);
            $to = str_replace("  ", "", $to);
            $to = str_replace(",", "", $to);
            $postUrl = "https://api.infobip.com/sms/1/text/single";

            $message = array(
                "from" => ADMIN_NAME,
                "to" => "+4" . $to,
                "text" => $sms_text
            );

            $postDataJson = json_encode($message);

            $ch = curl_init();
            $header = array("Content-Type:application/json", "Accept:application/json");
            // setting options
            curl_setopt($ch, CURLOPT_URL, $postUrl);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, INFOBIP_USER . ":" . INFOBIP_PASS);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
            curl_setopt($ch, CURLOPT_MAXREDIRS, 2);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postDataJson);
            // response of the POST request
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            $responseBody = json_decode($response);
            curl_close($ch);

            //print_r($responseBody);

        }
    }

    //start referral************
    public function get_referral_user_by_code($code, $project)
    {
        //verificam daca are cod pe acel proiect, daca are il afisam daca nu generam altul
        $referral = array();
        $this->db->select('*');
        $this->db->from('ReferralApp');
        $this->db->where('LOWER(`Code`)', trim(strtolower($code)));
        $this->db->where('ProjectID', trim($project));
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) > 0) {
            $referral = $res[0];
        }

        return $referral;
    }


    public function get_referral_code($user, $project)
    {
        //verificam daca are cod pe acel proiect, daca are il afisam daca nu generam altul
        $referral = array();
        $this->db->select('*');
        $this->db->from('ReferralApp');
        $this->db->where('UserID', $user);
        $this->db->where('ProjectID', $project);
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) > 0) {
            $referral = $res;
        } else {

            //generate
            $code = $this->utils_model->generateCode(6);

            //insert
            $insert = array(
                'UserID' => $user,
                'Code' => $code,
                'Date' => date("Y-m-d H:i:s"),
                'ProjectID' => $project,
            );

            $this->db->insert('ReferralApp', $insert);
            $insertid = $this->db->insert_id();

            //get
            $this->db->select('*');
            $this->db->from('ReferralApp');
            $this->db->where('ID', $insertid);
            $query = $this->db->get();
            $resx = $query->result_array();

            if (count($resx) > 0) {
                $referral = $resx;
            }

        }

        return $referral;
    }





    //end referral**************


    public function get_donez($user)
    {

        $result = array();

        $temp['Name'] = '
        <p>
            Îți mulțumim că te gândești să susții această inițiativă.
        </p>

        <h4>Asociatia Crestem Romania Impreuna</h4>
        <p>
        str. Carpatilor nr. 60, Brasov,<br/>
        CIF: 34521305<br/>
        Ro18 FNNB 0029 0309 8016 RO02<br/>
        Credit Europe Bank Brasov
        </p>
        ';
        $result[] = $temp;


        return $result;
    }


    public function get_centre($project)
    {
        $centre = '';
        $this->db->select('*');
        $this->db->from('Centre');
        $this->db->where('online', '1');
        $this->db->order_by('ord', 'asc');
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) > 0) {
            $centrearr = $this->utils_model->group_by_key_to1d($res, "name");
            $temp[0]['id'] = 0;
            $temp[0]['name'] = "Alege Centru Transfuzie";
            foreach ($res as $t) {
                $temp[] = $t;
            }

            $centre = $temp;
        }
        return json_encode($centre);
    }


    public function get_all_implicat_action($user)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Volunteer');
        $this->db->where('UserID', $user);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $this->utils_model->group_by_key_to1d($res, "ActionID");
        }
        return $result;
    }

    public function get_centru_by_idname($c)
    {

        $result = array();
        $this->db->select('*');
        $this->db->from('Centre');
        $this->db->where('id', $c);
        $this->db->order_by('ID', 'desc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }

        return $result;
    }

    public function get_terms($user)
    {

        $result = array();
        $this->db->select('*');
        $this->db->from('Settings');
        $this->db->where('Alias', 'terms');
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp['Name'] = $s['Value'];
                $result[] = $temp;
            }

        }

        return $result;
    }

    public function get_privacy()
    {

        $result = array();
        $this->db->select('*');
        $this->db->from('Settings');
        $this->db->where('Alias', 'privacy_policy');
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp['Name'] = $s['Value'];
                $result[] = $temp;
            }

        }

        return $result;
    }

    public function get_contract()
    {

        $result = array();
        $this->db->select('*');
        $this->db->from('Settings');
        $this->db->where('Alias', 'privacy_policy');
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp['Name'] = $s['Value'];
                $result[] = $temp;
            }

        }

        return $result;
    }

    public function get_scan_project_nop($user, $reader)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('QRCode');
        $this->db->where('QRCode', trim($reader));
        $query = $this->db->get();
        $res = $query->result_array();
        $this->db->limit(1);
        if (count($res) > 0) {
            $infouse = $res[0];

            $project_info = $this->get_project_by_id_array($infouse['ProjectID']);
            $userinfos = $this->get_user_infos($user);
            if (empty($project_info)) {
                $temp['id'] = 0;
                $temp['message'] = 1;
                $temp['title'] = "Cod QR invalid";
                $temp['points'] = "0";
                $result[0] = $temp;
            }
            if (!empty($project_info)) {

                $succes = 0;
                $dateuse = "";

                //verificam daca pe acelasi proiect a mai scanat alt cod,si daca a ascanat luam de la ultimu data
                $this->db->from('UserPoints');
                $this->db->where('ProjectID', $infouse['ProjectID']);
                $this->db->where('UserID', $user);
                $this->db->where('IDAction', 0);
                $this->db->limit(1);
                $this->db->order_by('ID', 'desc');
                $query = $this->db->get();
                $resx = $query->result_array();

                if (count($resx) > 0) {
                    //calculam numarul de zile
                    $days = $project_info['Rescan'];
                    $scanned = $resx[0]['DATE'];
                    $calcdays = date('Y-m-d', strtotime(date('Y-m-d', strtotime($scanned)) . ' + ' . $days . ' days'));

                    //trebui ca data de azi sa fie mai mare ca data rezultata
                    if (strtotime(date("Y-m-d")) <= strtotime($calcdays)) {
                        $succes = 1;
                        $dateuse = $calcdays;
                    } else {
                        $succes = 0;
                    }

                } else {
                    $succes = 0;
                }


                if ($succes == 1) {

                    $temp['id'] = 0;
                    $temp['message'] = 1;
                    $temp['title'] = "Poti scana pe acest proiect inca un cod incepand cu " . strftime("%d %h %G", strtotime($dateuse));
                    $temp['points'] = "0";
                    $result[0] = $temp;

                }


                //daca e succes
                if ($succes == 0) {


                    //ii dam puncte
                    $implicat = $this->is_user_is_implicat_inproject($user, $infouse['ProjectID']);
                    if ($implicat == 1) {

                        $temp['id'] = 0;
                        $temp['message'] = 0;
                        $temp['title'] = "Felicitări! Ai primit " . $project_info['PointsNo'] . " puncte de implicare socială la proiectul " . $project_info['Name'] . "";
                        $temp['points'] = $project_info['PointsNo'];
                        $result[0] = $temp;

                        //stergem QR
                        $this->db->where('ID', $res[0]['ID']);
                        $this->db->delete('QRCode');

                        //save in database
                        $insert = array(
                            'Email' => $userinfos['Email'],
                            'UserID' => $user,
                            'Points' => $project_info['PointsNo'],
                            'Action' => $project_info['Name'],
                            'IDAction' => 0,
                            'Comments' => "din Android scanare QR de catre " . $userinfos['Name'] . " - " . $userinfos['Email'] . " pe " . date("Y-m-d H:i:s"),
                            'DATE' => date("Y-m-d H:i:s"),
                            'ProjectID' => $infouse['ProjectID'],
                        );

                        $this->db->insert('UserPoints', $insert);


                    }

                    if ($implicat == 0) {
                        $temp['id'] = 0;

                        $temp['message'] = 2;
                        $temp['title'] = $infouse['ProjectID'];
                        $temp['points'] = $project_info['HasVolunteerRequests'];
                        $result[0] = $temp;
                    }


                }
            }



        } else {
            $temp['id'] = 0;
            $temp['message'] = 1;
            $temp['title'] = "Cod QR invalid";
            $temp['points'] = "0";
            $result[0] = $temp;
        }


        return $result;
    }


    //scan*******************
    public function get_scan_project($project, $user, $reader)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('QRCode');
        $this->db->where('ProjectID', $project);
        $this->db->where('QRCode', trim($reader));
        $query = $this->db->get();
        $res = $query->result_array();
        $this->db->limit(1);
        if (count($res) > 0) {


            $project_info = $this->get_project_by_id_array($project);
            $userinfos = $this->get_user_infos($user);
            if (empty($project_info)) {
                $temp['id'] = 0;
                $temp['message'] = 1;
                $temp['title'] = "Cod QR invalid";
                $temp['points'] = "0";
                $result[0] = $temp;
            }
            if (!empty($project_info)) {

                $succes = 0;
                $dateuse = "";

                //verificam daca pe acelasi proiect a mai scanat alt cod,si daca a ascanat luam de la ultimu data
                $this->db->from('UserPoints');
                $this->db->where('ProjectID', $project);
                $this->db->where('UserID', $user);
                $this->db->where('IDAction', 0);
                $this->db->limit(1);
                $this->db->order_by('ID', 'desc');
                $query = $this->db->get();
                $resx = $query->result_array();

                if (count($resx) > 0) {
                    //calculam numarul de zile
                    $days = $project_info['Rescan'];
                    $scanned = $resx[0]['DATE'];
                    $calcdays = date('Y-m-d', strtotime(date('Y-m-d', strtotime($scanned)) . ' + ' . $days . ' days'));

                    //trebui ca data de azi sa fie mai mare ca data rezultata
                    if (strtotime(date("Y-m-d")) <= strtotime($calcdays)) {
                        $succes = 1;
                        $dateuse = $calcdays;
                    } else {
                        $succes = 0;
                    }

                } else {
                    $succes = 0;
                }

                if ($succes == 1) {

                    $temp['id'] = 0;
                    $temp['message'] = 1;
                    $temp['title'] = "Poti scana pe acest proiect inca un cod incepand cu " . strftime("%d %h %G", strtotime($dateuse));
                    $temp['points'] = "0";
                    $result[0] = $temp;

                }

                if ($succes == 0) {
                    $temp['id'] = 0;
                    $temp['message'] = 0;
                    $temp['title'] = "Felicitări! Ai primit " . $project_info['PointsNo'] . " puncte de implicare socială la proiectul " . $project_info['Name'] . "";
                    $temp['points'] = $project_info['PointsNo'];
                    $result[0] = $temp;

                    //stergem QR
                    $this->db->where('ID', $res[0]['ID']);
                    $this->db->delete('QRCode');

                    //save in database
                    $insert = array(
                        'Email' => $userinfos['Email'],
                        'UserID' => $user,
                        'Points' => $project_info['PointsNo'],
                        'Action' => $project_info['Name'],
                        'IDAction' => 0,
                        'Comments' => "din Android scanare QR de catre " . $userinfos['Name'] . " - " . $userinfos['Email'] . " pe " . date("Y-m-d H:i:s"),
                        'DATE' => date("Y-m-d H:i:s"),
                        'ProjectID' => $project,
                    );

                    $this->db->insert('UserPoints', $insert);
                }
            }



        } else {
            $temp['id'] = 0;
            $temp['message'] = 1;
            $temp['title'] = "Cod QR invalid";
            $temp['points'] = "0";
            $result[0] = $temp;
        }


        return $result;
    }


    public function get_scan_action($action, $user, $reader)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('QRCode', trim($reader));
        $query = $this->db->get();
        $res = $query->result_array();
        $this->db->limit(1);
        if (count($res) > 0) {
            //verificat daca deja am primit puncte pe aceasta actiune
            $this->db->select('*');
            $this->db->from('UserPoints');
            $this->db->where('UserID', $res[0]['ID']);
            $this->db->where('IDAction', trim($action));
            $query = $this->db->get();
            $resx = $query->result_array();
            $this->db->limit(1);
            if (count($resx) < 1) {

                $action_info = $this->get_action_by_id_array($action);
                if (!empty($action_info)) {


                    $project_info = $this->get_project_by_id_array($action_info['ProjectID']);

                    $temp['id'] = $reader;
                    $temp['message'] = 0;
                    $temp['title'] = $res[0]['Name'] . " a primit " . $project_info['PointsNo'] . " puncte de implicare socială la actiunea " . $action_info['Name'] . "";
                    $temp['points'] = $project_info['PointsNo'];
                    $result[0] = $temp;
                    //update qr
                    $updatearr = array(
                        'Scanned' => 1,
                        'StartDate' => date("Y-m-d H:i:s")
                    );

                    $coordonator = $this->get_user_infos($user);

                    //save in database
                    $insert = array(
                        'Email' => $res[0]['Email'],
                        'UserID' => $res[0]['ID'],
                        'Points' => $project_info['PointsNo'],
                        'Action' => $action_info['Name'],
                        'IDAction' => $action,
                        'Comments' => "din Android scanare QR de catre " . $coordonator['Name'] . " - " . $coordonator['Email'] . " pe " . date("Y-m-d H:i:s"),
                        'DATE' => date("Y-m-d H:i:s"),
                        'ProjectID' => $action_info['ProjectID'],
                    );

                    $this->db->insert('UserPoints', $insert);

                } else {
                    $temp['id'] = $reader;
                    $temp['message'] = 1;
                    $temp['title'] = $res[0]['Name'] . " nu poti primi puncte pe o actiune trecuta.";
                    $temp['points'] = "0";
                    $result[0] = $temp;
                }
            }
            if (count($resx) > 0) {
                $temp['id'] = $reader;
                $temp['message'] = 1;
                $temp['title'] = $res[0]['Name'] . " a primit deja puncte pe actiunea " . $resx[0]['Action'];
                $temp['points'] = "0";
                $result[0] = $temp;
            }

        } else {
            $temp['id'] = $reader;
            $temp['message'] = 1;
            $temp['title'] = "Cod QR invalid";
            $temp['points'] = "0";
            $result[0] = $temp;
        }


        return $result;
    }

    public function get_action_by_id_array_new($actionid, $user = null)
    {
        $result = array();
        $this->db->from('Action');
        //$this->db->where('Date >=', date("Y-m-d"));
        //$this->db->where('Privata',0);
        $this->db->where('Action.ID', $actionid);
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            return $res[0];
        }
        return [];

    }

    public function get_action_by_id_array_new_va($actionid, $user = null)
    {

        $result = array();

        //$this->db->select('*, count(Volunteer.ID) as enrolled');
        $this->db->from('Action');

        $this->db->where('Action.ID', $actionid);
        $this->db->order_by('Action.ID', 'asc');
        $this->db->limit(1);
        //$this->db->group_by("Action.ID");
        $query = $this->db->get();

        $res = $query->result_array();
        $result = [];

        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Image'] = $this->get_action_image($s['ID']) ?? "";
                $temp['Type'] = $this->get_action_type($s['Type']) ?? null;
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']) ?? "";
                $temp['County'] = $this->get_county_by_id($s['JudetID']) ?? null;
                $temp['City'] = $this->get_city_by_id($s['LocationID']) ?? null;
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['Date'] = strftime("%d %B", strtotime($s['Date']));
                $temp['implicat'] = $user != null ? $this->is_user_is_implicat_inaction($user, $s['ID']) : null;
                $temp['Date_utc'] = $s['Date'] . " " . $s['Time'];
                $temp['year'] = strftime("%G", strtotime($s['Date']));
                $temp['Description'] = strip_tags($s['Description']);
                $temp['TypeID'] = strip_tags($s['Type']);
                $temp['volunteer'] = $user != null ? $this->get_volunteer_action($user, $s['ID']) : null;
                $temp['enrolled'] = $this->get_enrolled($actionid);
                $this->utils_model->lcfirstKeys($temp);

                $result = $temp;
            }
        }
        return $result;
    }

    //get pdf cv
    public function get_cv($user)
    {

        $userinfo = $this->get_user_infos($user);
        if (!empty($userinfo)) {

            if ($userinfo['Avatar'] != "") {
                $avatar = $userinfo['Avatar'];
            } else {
                $avatar = 'no-avatar.png';
            }

            $image = new Imagick('../' . AVATAR_IMAGES . $avatar);
            $image->cropThumbnailImage(200, 200);
            $image->roundCorners(100, 100);
            $image->writeImage('../' . AVATAR_IMAGES . 'round_' . $avatar);

            $ph = SITE_PATH . AVATAR_IMAGES . 'round_' . $avatar;

            $city = $this->get_city_by_id($userinfo['LocationID']);

            $istoric = '';
            $medalii = '';


            //get activitate******************
            $points = $this->get_points_by_user($user);
            if (!empty($points)) {
                //print_r($points);
                foreach ($points as $p) {

                    $action = $this->get_action_by_id_array_new($p['IDAction']);
                    if (!empty($action)) {
                        $partner = $this->get_partner_by_id($action['PartnerID']);
                        $project = $this->get_project_by_id($action['ProjectID']);


                        $partner_html = '';
                        if ($partner != "") {
                            $partner_html = '<br/> <span style="color:#777777;font-size:9px;">' . $partner . '</span>';
                        }

                        $istoric .= '<span style="color:#2E74B5;font-size:12px;">' . $project . '</span><br/>
                        <span style="color:#000000;font-size:10px;">' . strftime("%d %h %G", strtotime($action['Date'])) . ' -  ' . $action['Name'] . '</span>
                        ' . $partner_html . '<br/><br/>
                        ';
                    }



                }
            }


            //get medalii***************************


            $pointsu = $this->get_dashboard_points($user);
            $totalpoints = $pointsu['Totalpoints'];

            $medalii_title = '';
            if ($medalii != "") {
                $medalii_title = 'MEDALII VOLUNTAR';
            }

            $badges = $this->get_user_badge($user);
            if (!empty($badges)) {
                foreach ($badges as $b) {
                    $medalii .= '
                    <table border="0" cellpadding="0" cellspacing="0" width="100%" >
                        <tr>
                            <td width="25%" style="text-align:left;vertical-align:"><img src="' . $b['badgeIcon'] . '" alt="" width="30" /><br/></td>
                            <td width="75%" style="text-align:left;vertical-align:baseline;"><span style="font-size:10px;text-align:left;color:#000000;">' . $b['name'] . '</span> <br/><span style="font-size:10px;text-align:left;color:#666666;">' . $b['regDate'] . '</span>
                            <br/></td>
                        </tr>
                    </table>
                    ';
                }
            }


            $medalii_title = '';
            if ($medalii != "") {
                $medalii_title = 'MEDALII VOLUNTAR';
            }

            $activitate_title = '';
            if ($istoric != "") {
                $activitate_title = 'ACTIVITATE VOLUNTAR';
            }




            $datawrite = '

            <table border="0" cellpadding="10" width="100%">
            <tr>
            <td width="35%" style="text-align:left;"><img src="' . $ph . '" alt="" width="170" />
             <br/><br/><span style="font-size:15px;text-align:center;color:#666666;"><strong>' . strtoupper($totalpoints) . ' puncte</strong></span> <br/>
            </td>
            <td width="65%" style="text-align:center;">
             <br/><br/> <br/><br/>
            <strong><span style="font-size:25px;text-align:center;color:#2E74B5;">' . strtoupper($userinfo['Name']) . '</span><br/><br/>
            <span style="font-size:19px;text-align:center;color:#000000;">' . strtoupper($city) . '</span><br/> <br/>

            </strong>
            </td>
            </tr>
             <tr>
            <td width="35%" style="text-align:center;"><br/> <span style="font-size:13px;text-align:left;color:#444444;"><strong>' . $medalii_title . '</strong></span>
            </td>
            <td width="65%" style="text-align:left;"><br/> <span style="font-size:13px;text-align:left;color:#444444;"><strong>' . $activitate_title . '</strong></span>
            </td>
            </tr>

           <tr>
            <td width="35%" style="text-align:left;">
            ' . $medalii . '
            </td>

            <td width="65%" style="text-align:left;">' . $istoric . '</td>
            </tr>

            </table>';


            $name = 'cv_voluntar_' . $userinfo['Name'];
            $name = preg_replace('/[\s]+/', '_', $name);

            $this->load->library('Pdf');
            $pdf = new Pdf('L', 'mm', 'A4', true, 'UTF-8', false);
            $pdf->SetTitle('Cv Voluntar');
            $pdf->SetHeaderMargin(10);
            $pdf->SetTopMargin(15);
            $pdf->setFooterMargin(0);
            $pdf->SetAutoPageBreak(true, 10);
            $pdf->SetAuthor('RenasteRomania');
            $pdf->SetDisplayMode('real', 'default');
            $pdf->SetPrintHeader(false);
            $pdf->SetPrintFooter(false);
            $pdf->AddPage('P');
            $pdf->writeHTMLCell(0, 0, '', '', $datawrite, 0, 1, 0, true, '', true);
            $pdf->Output('../' . PDF_LOCATION . $name . '.pdf', 'F');
            //$pdf->Output('../'.PDF_LOCATION.$name.'.pdf', 'D');
            $file = SITE_PATH . PDF_LOCATION . $name . '.pdf';

            return $file;
        }
    }


    public function get_user_badge($user, $limit = 0)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('VolunteerBadge');
        $this->db->where('UserID', $user);
        if ($limit > 0) {
            $this->db->limit($limit);
        }
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $badge = $this->get_badge_by_id_array($s['BadgeID']);

                $temp['Name'] = $badge['Name'];
                $temp['Description'] = $badge['Description'];
                $temp['PointsNo'] = $badge['PointsNo'];
                $temp['Status'] = $badge['Status'];
                $temp['ProjectID'] = $badge['ProjectID'];

                if ($badge['BadgeIcon'] != "") {
                    $temp['BadgeIcon'] = SITE_PATH . BAGDE_IMAGES . $badge['BadgeIcon'];
                } else {
                    $temp['BadgeIcon'] = "";
                }
                $temp['RegDate'] = strftime("%d %h %G", strtotime($s['RegDate']));


                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }

        }

        return $result;
    }

    public function get_points($user)
    {

        $result = array();
        $this->db->select('*');
        $this->db->from('UserPoints');
        $this->db->where('UserID', $user);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Points'] = $s['Points'] . ' puncte';
                $temp['DATE'] = 'Primite pe ' . strftime("%d %h %G, %H:%M", strtotime($s['DATE']));
                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }

        }

        return $result;
    }


    public function get_volunteer_infos($user, $project, $action = 0)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Volunteer');
        $this->db->where('UserID', $user);
        $this->db->where('ProjectID', $project);
        $this->db->where('ActionID', $action);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            $result = $res[0];
        }

        return $result;
    }

    public function get_user_infos($user)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('ID', $user);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            $result = $res[0];
        }

        return $result;
    }

    public function get_user_by_email($email)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('LOWER(`Email`)', strtolower($email));
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }

        return $result;
    }

    public function get_user_email($email)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('LOWER(`Email`)', strtolower($email));
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        //echo '<pre>'; print_r($this->db->last_query()); echo '</pre>';
        if (count($res) > 0) {
            $temp = $res[0];
            if ($res[0]['Avatar'] != "") {
                $temp['Avatar'] = SITE_PATH . AVATAR_IMAGES . $res[0]['Avatar'];
            } else {
                $temp['Avatar'] = "";
            }

            $temp['Points'] = 0;
            $points = $this->get_dashboard_points($res[0]['ID']);
            if (!empty($points)) {
                $temp['Points'] = $points['Totalpoints'];
            }

            $this->utils_model->lcfirstKeys($temp);
            $result[] = $temp;
        }

        return $result;
    }

    public function get_user($user)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('ID', $user);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $temp = $res[0];
            if ($res[0]['Avatar'] != "") {
                $temp['Avatar'] = SITE_PATH . AVATAR_IMAGES . $res[0]['Avatar'];
            } else {
                $temp['Avatar'] = "";
            }

            //$temp['Points']=0;
            //$points = $this->get_dashboard_points($res[0]['ID']);
            // if(!empty($points)){
            //     $temp['Points'] =  $points['Totalpoints'];
            // }

            $this->utils_model->lcfirstKeys($temp);
            $result[] = $temp;
        }

        return $result;
    }

    //account functions***********************
    public function save_saveaccount($user, $name, $phone, $pass)
    {

        $updatearr = array(
            'Name' => trim($name),
            'Phone' => trim($phone)
        );

        if (strlen(trim($pass)) > 2) {
            $updatearr = array(
                'Name' => trim($name),
                'Phone' => trim($phone),
                'Password' => trim($pass),
            );
        }
        $this->db->where('ID', $user);
        $this->db->update('User', $updatearr);

        echo 1;
    }

    //save with avatar
    public function save_saveaccountph($user, $name, $phone, $pass, $file)
    {

        $updatearr = array(
            'Name' => trim($name),
            'Phone' => trim($phone)
        );

        if (strlen(trim($pass)) > 2) {
            $updatearr = array(
                'Name' => trim($name),
                'Phone' => trim($phone),
                'Password' => trim($pass),
            );
        }
        $this->db->where('ID', $user);
        $this->db->update('User', $updatearr);

        $results = "";
        //start save and crop avatar
        $file = 'file';
        $target_path = '../' . AVATAR_IMAGES;
        if (isset($_FILES[$file]['name'])) {

            $temp = explode(".", $_FILES["file"]["name"]);
            $newfilename = $this->rename_file($temp[0]) . '.' . end($temp);
            $target_path = $target_path . $newfilename;
            try {
                if (!move_uploaded_file($_FILES[$file]['tmp_name'], $target_path)) {
                    $results = "Server problem";
                }


                $ext = (new SplFileInfo($target_path))->getExtension();

                if ($ext == "png" || $ext == "jpg" || $ext == "jpeg") {
                    $img = new Imagick($target_path);
                    $this->autorotate($img);
                    $img->writeImage($target_path);

                    $this->load->library("image_moo");
                    $this->image_moo->load($target_path)
                        ->resize_crop(300, 300)
                        ->save('../' . AVATAR_IMAGES . $newfilename, $overwrite = TRUE);
                }

                //save to db $newfilename
                $update_ph = array(
                    'Avatar' => $newfilename,
                );
                $this->db->where('ID', $user);
                $this->db->update('User', $update_ph);
                $results = 1;
            } catch (Exception $e) {
                // Exception occurred. Make error flag true
                $results = "No file selected";
            }
        } else {
            // File parameter is missing
            $results = "No file selected";
        }

        echo $results;
    }

    //end account************************




    //start list******************************

    public function get_partners_category_type($partner)
    {
        $category = "";
        $this->db->select('*');
        $this->db->from('Project');
        $this->db->where('PartnerID', $partner);
        $this->db->order_by('ID', 'desc');
        $this->db->group_by('CategoryID');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            foreach ($res as $s) {
                //$project = $this->get_project_by_id_array($s['ProjectID']);
                $cat = $this->get_project_category_by_id($s['CategoryID']);
                $category .= $cat . ', ';
            }
            $category = substr($category, 0, strlen($category) - 2);
        }
        return $category;

    }


    public function get_category_from_projects($cat)
    {

        $result = array();
        $this->db->select('*');
        $this->db->from('Project');
        $this->db->where('CategoryID', $cat);

        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $this->utils_model->group_by_key_to1d($res, "PartnerID");
            /*
            $proj1d = $this->utils_model->group_by_key_to1d($res, "ID");
            //acum selectam din partnerproject unde gasim aceste proiecte id si returnam id de partner
            $this->db->select('*');
            $this->db->from('PartnerProject');
            $this->db->where_in('ProjectID', $proj1d);
            $this->db->order_by('ID','desc');
            $query = $this->db->get();
            $resx = $query->result_array();
            if(count($resx)>0)
            {
            $result = $this->utils_model->group_by_key_to1d($resx, "PartnerID");
            }else{
            $result = array(-99);
            }*/

        } else {
            $result = array(-99);
        }

        return $result;

    }

    public function get_partners_id_from_projects()
    {

        $result = array();
        $this->db->select('*');
        $this->db->from('Project');
        $this->db->where('PartnerID !=', 0);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            $proj1d = $this->utils_model->group_by_key_to1d($res, "PartnerID");
            $result = $proj1d;
        } else {
            $result = array(-99);
        }

        return $result;

    }

    //get actions
    public function get_partners($user, $cat = 0, $jud = 0)
    {

        $catids = array();
        if ($cat != 0 && $cat != "") {
            $catids = $this->get_category_from_projects($cat);
        }

        $allprojectids = $this->get_partners_id_from_projects();


        $result = array();
        $this->db->select('*');
        $this->db->from('Partner');
        $this->db->where('Status', 'Active');
        $this->db->where('LOWER(`Type`)', 'ong');
        if ($jud != 0 && $jud != "") {
            $this->db->where('JudetID', $jud);
        }
        if (!empty($catids)) {
            $this->db->where_in('ID', $catids);
        }
        if (!empty($allprojectids)) {
            $this->db->where_in('ID', $allprojectids);
        }
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;

                $temp['Logo'] = "";
                if ($s['Logo'] != "") {
                    $temp['Logo'] = SITE_PATH . PARTNERS_LOGO . $s['Logo'];
                }

                $temp['TypeName'] = $this->get_partners_category_type($s['ID']);

                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);

                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }
        }

        return $result;
    }


    //end partners*************************************

    //get news******************************
    public function get_news($user)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('News');
        //$this->db->where('Email', trim($user));
        $this->db->where('Status', '1');
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                $temp['MainImage'] = SITE_PATH . NEWS_IMAGES . $s['MainImage'];
                $temp['Excerpt'] = strip_tags($s['Excerpt']);
                $temp['Content'] = strip_tags($s['Content']);
                $temp['CreatedDate'] = strftime("%d %h %G", strtotime($s['CreatedDate']));
                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }
        }

        return $result;
    }

    public function get_news_project($poject, $user)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('News');
        $this->db->where('ProjectID', trim($poject));
        $this->db->where('Status', '1');
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                $temp['MainImage'] = SITE_PATH . NEWS_IMAGES . $s['MainImage'];
                $temp['Excerpt'] = strip_tags($s['Excerpt']);
                $temp['Content'] = strip_tags($s['Content']);
                $temp['CreatedDate'] = strftime("%d %h %G", strtotime($s['CreatedDate']));
                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }
        }

        return $result;
    }

    //end news*************************************



    //get actions
    public function get_actions_project($poject, $user)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('ProjectID', trim($poject));
        $this->db->where('Status', 'Active');
        $this->db->where('Date >=', date("Y-m-d"));
        $this->db->where('Privata', 0);
        ;
        $this->db->order_by('ID', 'desc');

        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Image'] = $this->get_action_image($s['ID']);
                $temp['Type'] = $this->get_action_type($s['Type']);
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['implicat'] = $this->is_user_is_implicat_inaction($user, $s['ID']);
                $temp['Date'] = strftime("%d %B", strtotime($s['Date']));
                $temp['Description'] = strip_tags($s['Description']);
                $temp['year'] = strftime("%G", strtotime($s['Date']));
                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }
        }

        return $result;
    }

    public function get_actions($user = null)
    {
        $result = array();

        #$not_actions = implode(',',$not_actions);
        $not_actions = $this->get_partners_actions(false, true);
        $this->db->select('Action.*, count(Volunteer.ID) as enrolled');
        $this->db->from('Action');
        //$this->db->where('Email', trim($user));
        $this->db->where('Action.Status', 'Active');
        $this->db->where('Date >=', date("Y-m-d"));
        $this->db->where('Privata', 0);

        $this->db->where_not_in('Action.ID', $not_actions);
        $this->db->join("Volunteer", 'Volunteer.ActionID=Action.ID', 'left');
        $this->db->order_by('Action.ID', 'desc');

        $this->db->group_by("Action.ID");
        $query = $this->db->get();
        $str = $this->db->last_query();
        #die($str);
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Image'] = $this->get_action_image($s['ID']);
                $temp['Type'] = $this->get_action_type($s['Type']);
                //$temp['Project']=  $this->get_project_by_id($s['ProjectID']);
                $project = $this->get_project_by_id_array($s['ProjectID']);
                $temp['project_data'] = $project;
                if (empty($project['Name'])) {
                    $project['Name'] = '';
                }
                $temp['Project'] = $project['Name'];

                //$temp['Project_data']  =  $this->get_project_by_id_array($s['ProjectID']);
                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['implicat'] = $user != null ? $this->is_user_is_implicat_inaction($user, $s['ID']) : null;
                $temp['Date'] = strftime("%d %B", strtotime($s['Date']));
                $temp['year'] = strftime("%G", strtotime($s['Date']));
                $temp['Description'] = strip_tags($s['Description']);
                $temp['TypeID'] = strip_tags($s['Type']);
                $this->utils_model->lcfirstKeys($temp);
                $temp['Date_utc'] = $s['Date'] . " " . $s['Time'];
                $result[] = $temp;
            }
        }
        //echo '<pre>'; print_r($result); echo '</pre>'; die;
        return $result;
    }


    public function get_actions_user($user)
    {
        $result = array();
        $this->db->select('Action.*, count(Volunteer.ID) as enrolled');
        $this->db->from('Action');
        //$this->db->where('Email', trim($user));
        $this->db->where('Action.Status', 'Active');
        $this->db->where('Date >=', date("Y-m-d"));
        $this->db->where('Privata', 0);
        $this->db->join("Volunteer", 'Volunteer.UserID=' . $user . '');
        $this->db->order_by('Action.ID', 'desc');

        $this->db->group_by("Action.ID");
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Image'] = $this->get_action_image($s['ID']);
                $temp['Type'] = $this->get_action_type($s['Type']);
                //$temp['Project']=  $this->get_project_by_id($s['ProjectID']);
                $project = $this->get_project_by_id_array($s['ProjectID']);
                $temp['project_data'] = $project;
                $temp['Project'] = $project['Name'];

                //$temp['Project_data']  =  $this->get_project_by_id_array($s['ProjectID']);
                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['implicat'] = $user != null ? $this->is_user_is_implicat_inaction($user, $s['ID']) : null;
                $temp['Date'] = strftime("%d %B", strtotime($s['Date']));
                $temp['year'] = strftime("%G", strtotime($s['Date']));
                $temp['Description'] = strip_tags($s['Description']);
                $temp['TypeID'] = strip_tags($s['Type']);
                $this->utils_model->lcfirstKeys($temp);
                $temp['Date_utc'] = $s['Date'] . " " . $s['Time'];
                $result[] = $temp;
            }
        }

        return $result;
    }

    public function get_actions_this_month($fromNow = false, $user = null, $limit = null)
    {
        if ($user == 1) {
            $user = null;
        }
        $not_actions = $this->get_partners_actions(false, true);
        $result = array();
        $this->db->select('Action.*, count(Volunteer.ID) as enrolled');
        $this->db->from('Action');
        //$this->db->where('Email', trim($user));
        $this->db->where('Action.Status', 'Active');

        if ($fromNow != false) {
            $this->db->where('Date >=', date("Y-m-d"));
        } else {
            $this->db->where('Date >=', date('Y-m-01'));
        }

        $this->db->where('Date <=', date('Y-m-t'));
        $this->db->where('Privata', 0);
        $this->db->where_not_in('Action.ID', $not_actions);
        if ($user != null && in_array($user, $this->testUsers)) {

        } else {
            $this->db->where('Action.test', 0);
        }
        $this->db->join("Volunteer", 'Volunteer.ActionID=Action.ID', 'left');
        $this->db->order_by('Action.Date', 'asc');

        $this->db->group_by("Action.ID");
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Image'] = $this->get_action_image($s['ID']);

                $temp['Type'] = $this->get_action_type($s['Type']);
                //$temp['Project']=  $this->get_project_by_id($s['ProjectID']);
                $project = $this->get_project_by_id_array($s['ProjectID']);
                $temp['project_data'] = $project;
                $temp['Project'] = $project['Name'] ?? "";
                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['implicat'] = $user != null ? $this->is_user_is_implicat_inaction($user, $s['ID']) : null;
                $temp['Date'] = strftime("%d %B", strtotime($s['Date']));
                $temp['year'] = strftime("%G", strtotime($s['Date']));
                $temp['Description'] = strip_tags($s['Description']);
                $temp['TypeID'] = strip_tags($s['Type']);
                $temp['Date_utc'] = $s['Date'] . " " . $s['Time'];
                $this->utils_model->lcfirstKeys($temp);
                $temp['volunteer'] = $user != null ? $this->get_volunteer_action($user, $s['ID']) : null;
                $result[] = $temp;
            }
        } else {
            return $this->get_actions_next($user, $limit);
        }

        return $result;
    }

    public function get_actions_next($user = null, $limit = null)
    {
        $result = array();
        $not_actions = $this->get_partners_actions(false, true);
        $this->db->select('Action.*, count(Volunteer.ID) as enrolled');
        $this->db->from('Action');
        //$this->db->where('Email', trim($user));
        $this->db->where('Action.Status', 'Active');

        $this->db->where('Date >=', date('Y-m-t'));
        $this->db->where('Privata', 0);
        $this->db->where_not_in('Action.ID', $not_actions);
        $this->db->join("Volunteer", 'Volunteer.ActionID=Action.ID', 'left');
        $this->db->order_by('Action.Date', 'asc');

        /*if($limit != null){
        $this->db->limit($limit);
        }*/
        if ($user != null && in_array($user, $this->testUsers)) {

        } else {
            $this->db->where('Action.test', 0);
        }
        $this->db->group_by("Action.ID");
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Image'] = $this->get_action_image($s['ID']);
                $temp['Type'] = $this->get_action_type($s['Type']);

                $project = $this->get_project_by_id_array($s['ProjectID']);
                $temp['project_data'] = $project;
                $temp['Project'] = $project['Name'];
                $temp['Name'] = $this->get_coordinatori_actiune($s['ID']);
                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['implicat'] = $user != null ? $this->is_user_is_implicat_inaction($user, $s['ID']) : null;
                $temp['Date'] = strftime("%d %B", strtotime($s['Date']));
                $temp['year'] = strftime("%G", strtotime($s['Date']));
                $temp['Description'] = strip_tags($s['Description']);
                $temp['TypeID'] = strip_tags($s['Type']);
                $temp['Date_utc'] = $s['Date'] . " " . $s['Time'];
                $temp['volunteer'] = $user != null ? $this->get_volunteer_action($user, $s['ID']) : null;
                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }
        }

        return $result;
    }


    public function get_past_actions($user, $limit = 10, $offset = 0)
    {
        $result = array();
        $this->db->select('Action.*, count(Volunteer.ID) as enrolled');

        $this->db->from('Action');
        //$this->db->where('Email', trim($user));
        $this->db->where('Action.Status', 'Active');
        $this->db->where('Date <=', date("Y-m-d"));
        $this->db->where('Privata', 0);
        $this->db->order_by('Action.Date', 'desc');
        $this->db->join("Volunteer", 'Volunteer.ActionID=Action.ID AND Volunteer.UserID=' . $user);
        //$this->db->limit($limit);
        //$this->db->offset($offset);
        if ($user != null && in_array($user, $this->testUsers)) {

        } else {
            $this->db->where('Action.test', 0);
        }
        $this->db->group_by("Action.ID");
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Image'] = $this->get_action_image($s['ID']);
                $temp['Type'] = $this->get_action_type($s['Type']);
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['Name'] = $this->get_coordinatori_actiune($s['ID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['implicat'] = $this->is_user_is_implicat_inaction($user, $s['ID']);
                $temp['Date'] = strftime("%d %B", strtotime($s['Date']));
                $temp['year'] = strftime("%G", strtotime($s['Date']));
                $temp['Description'] = strip_tags($s['Description']);
                $temp['TypeID'] = strip_tags($s['Type']);
                $temp['Date_utc'] = $s['Date'] . " " . $s['Time'];
                $temp['volunteer'] = $user != null ? $this->get_volunteer_action($user, $s['ID']) : null;
                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }
        }

        return $result;
    }

    public function get_coordinatori_actiune($actionID)
    {
        $this->db->select('User.Name');

        $this->db->from('UserRole');
        $this->db->where('ActionID', $actionID);
        $this->db->join("User", 'User.ID=UserRole.UserId');
        $query = $this->db->get();
        $res = $query->result_array();
        $names = [];
        foreach ($res as $row) {
            $names[] = $row['Name'];
        }
        return implode(', ', $names);
    }

    public function get_action_image($actionid)
    {
        $photo = "";
        $this->db->select('*');
        $this->db->from('ActionImage');
        $this->db->where('ActionID', $actionid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $photo = SITE_PATH . ACTIONS_IMAGES . $res[0]['Image'];

        } else {
            $act = $this->get_action_by_id_array_single($actionid);
            if (!empty($act)) {
                $photo = $this->get_project_image($act['ProjectID']);
            }
        }
        return $photo;
    }

    public function get_action_type($actiontype)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('ActionType');
        $this->db->where('ID', $actiontype);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Name'];

        }
        return $type;
    }

    public function get_enrolled($actionid)
    {
        $this->db->from('Volunteer');
        $this->db->select("count(ID) as enrolled");
        $this->db->where('ActionID', $actionid);

        $query = $this->db->get();

        $res = $query->result_array();
        if (count($res) > 0) {
            return ($res[0]["enrolled"]);
        }
    }

    public function get_one_action_by_id($actionid)
    {
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('ID', $actionid);
        $query = $this->db->get();

        $res = $query->result_array();
        if (count($res) > 0) {
            return $res[0];
        }
    }



    public function validate_action($userid, $actionid, $counter = null)
    {
        $this->db->select('*');
        $this->db->from('Volunteer');
        $this->db->where('ActionID', $actionid);
        $this->db->where("UserID", $userid);
        //$this->db->where("ParticipationValidated", 1);

        $query = $this->db->get();

        $volunteers = $query->result_array();

        $va = $this->get_volunteer_action($userid, $actionid);

        if ($va == null) {
            return [
                "error" => "va for user not exist"
            ];
        }

        $action = $this->get_one_action_by_id($actionid);

        $ts = $action['Date'] . ' ' . $action['Time'];
        $tds = new DateTime($ts);

        //if($va['ParticipationValidDate'] != NULL){
        //$tde= new DateTime($va['ParticipationValidDate']);
        //$tde->modify('+'.$action['Timeframe'].' minutes');
        //} else {
        $tde = new DateTime($action['Date_end']);
        $tde->modify('+5 minutes');
        //}

        $tnow = new DateTime();
        $tnows = $tnow->getTimestamp();
        $isBetween = $tnows >= $tds->getTimestamp() && $tnows <= $tde->getTimestamp();

        if ($isBetween) {
            $this->db->where('ActionID', $actionid);
            $this->db->where("UserID", $userid);
            $arr = [
                "ParticipationValidated" => 1,
            ];

            if (count($volunteers) > 0) {
                $va = $volunteers[0];

                if ($va['ParticipationValidDate'] == NULL) {
                    $datetime = date_create()->format('Y-m-d H:i:s');
                    $arr['ParticipationValidDate'] = $datetime;
                }
                $arr['LastValidation'] = date_create()->format('Y-m-d H:i:s');
            }
            if ($counter != null) {
                $arr['ParticipationCounter'] = $counter;
            } else {
                $arr['ParticipationCounter'] = $va['ParticipationCounter'] + 1;
            }

            $this->db->update('Volunteer', $arr);

            return [
                "success" => true
            ];
        } else {
            return [
                "error" => "outside validation time"
            ];
        }

    }

    public function invalidate_action($userid, $actionid)
    {
        $this->db->select('*');
        $this->db->from('Volunteer');
        $this->db->where('ActionID', $actionid);
        $this->db->where("UserID", $userid);

        $query = $this->db->get();

        $res = $query->result_array();
        $datetime = date_create()->format('Y-m-d H:i:s');
        $action = $this->get_one_action_by_id($actionid);

        $ts = $action['Date'] . ' ' . $action['Time'];
        $tds = new DateTime($ts);
        $tde = new DateTime($ts);
        $tde->modify('+' . $action['Timeframe'] . ' minutes');

        $tnow = new DateTime();
        $isBetween = $tnow >= $tds && $tnow <= $tde;

        if ($isBetween) {
            if (count($res) > 0) {
                $this->db->where('ActionID', $actionid);
                $this->db->where("UserID", $userid);
                $this->db->update('Volunteer', array("ParticipationValidated" => 0, 'ParticipationInvalidDate' => $datetime, ));

            }
        }


    }

    public function sendFCMConfirmValidation($actionid, $users)
    {
        $url = "https://api-core.ecotrack.ro/api/volunteer_actions_send_validation_confirmation_notification";

        $data = array('action_id' => $actionid, 'users_ids' => json_encode($users));
        $options = array(
            'http' => array(
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
            )
        );

        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);

        if ($result === FALSE) {
            /* Handle error */
            return [
                "error" => "error validating"
            ];
        }
        return $result;
    }

    public function get_volunteer_action($userid, $actionid)
    {
        $this->db->from('Volunteer');
        $this->db->where('ActionID', $actionid);
        $this->db->where("UserID", $userid);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            return $res[0];
        }
        return null;
    }

    //end actions*************************************

    //get projects*************************************

    public function get_myprojects($user)
    {

        $result = array();
        $implicatarray = $this->get_all_projects_by_user_1d($user);
        if (!empty($implicatarray)) {
            $this->db->select('*');
            $this->db->from('Project');
            $this->db->where_in('ID', $implicatarray); //active
            $this->db->order_by('ViewOrder', 'asc');
            $query = $this->db->get();
            $res = $query->result_array();
            if (count($res) > 0) {

                foreach ($res as $s) {
                    $temp = $s;
                    $temp['Logo'] = "";
                    if ($s['Logo'] != "") {
                        $temp['Logo'] = SITE_PATH . PROJECTS_LOGO . $s['Logo'];
                    }
                    $temp['Image'] = $this->get_project_image($s['ID']);
                    $temp['Category'] = $this->get_project_category_by_id($s['CategoryID']);
                    $temp['Description'] = $this->get_project_description($s);

                    $temp['project_implicat'] = $this->is_user_is_implicat_inproject($user, $s['ID']);
                    $this->utils_model->lcfirstKeys($temp);
                    $result[] = $temp;
                }

            }
        }
        return $result;
    }


    public function get_projects_from_actions_county($jud)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('Status', 'Active');
        $this->db->where('Date >=', date("Y-m-d"));
        $this->db->where('Privata', 0);
        $this->db->where('JudetID', $jud);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $this->utils_model->group_by_key_to1d($res, "ProjectID");
        } else {
            $result = array(-99);
        }
        return $result;
    }

    public function get_projects($user, $cat = 0, $jud = 0)
    {

        $projectids = array();
        if ($jud != 0 && $jud != "") {
            $projectids = $this->get_projects_from_actions_county($jud);
        }

        $result = array();
        $this->db->select('*');
        $this->db->from('Project');

        if ($cat != 0 && $cat != "") {
            $this->db->where('CategoryID', $cat);
        }
        if (!empty($projectids)) {
            $this->db->where_in('ID', $projectids);
        }
        $this->db->where('Status', '1'); //active
        $this->db->order_by('ViewOrder', 'asc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Logo'] = "";
                if ($s['Logo'] != "") {
                    $temp['Logo'] = SITE_PATH . PROJECTS_LOGO . $s['Logo'];
                }
                $temp['Image'] = $this->get_project_image($s['ID']);
                $temp['Description'] = $this->get_project_description($s);
                $temp['Category'] = $this->get_project_category_by_id($s['CategoryID']);
                $temp['project_implicat'] = $this->is_user_is_implicat_inproject($user, $s['ID']);
                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }

        }

        return $result;
    }

    public function get_all_actions_by_project_1d($id)
    {
        $results = array();
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('Date >=', date("Y-m-d"));
        $this->db->where('Privata', 0);
        $this->db->where('ProjectID', $id);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $results = $this->utils_model->group_by_key_to1d($res, "ProjectID");
        }

        return $results;
    }

    public function get_all_projects_by_user_1d($user)
    {
        $results = array();
        $this->db->select('*');
        $this->db->from('Volunteer');
        $this->db->where('UserID', $user);
        //$this->db->where('ActionID',0);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $results = $this->utils_model->group_by_key_to1d($res, "ProjectID");
        }

        return $results;
    }


    public function is_user_is_implicat_inproject($user, $project)
    {
        //daca e in voluntari pe acel proiecte e implicat
        $implicat = 0;
        $this->db->select('*');
        $this->db->from('Volunteer');
        $this->db->where('UserID', $user);
        $this->db->where('ProjectID', $project);
        //$this->db->where('ActionID',0);
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $implicat = 1;
        }
        return $implicat;

    }

    public function is_user_is_points_inaction($user, $action)
    {
        $implicat = 0;
        $this->db->select('*');
        $this->db->from('UserPoints');
        $this->db->where('UserID', $user);
        $this->db->where('IDAction', $action);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $implicat = $res[0]['Points'];
        }
        return $implicat;
    }


    public function is_user_is_implicat_inaction($user, $action)
    {
        $implicat = 0;
        $this->db->select('*');
        $this->db->from('Volunteer');
        $this->db->where('UserID', $user);
        $this->db->where('ActionID', $action);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $implicat = 1;
        }
        return $implicat;

    }

    public function get_project_category_by_id($projectid)
    {
        $category = "";
        $this->db->select('*');
        $this->db->from('ProjectCategory');
        $this->db->where('ID', $projectid);
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $category = $res[0]['Name'];
        }
        return $category;
    }


    public function get_project_category_list()
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('ProjectCategory');
        $this->db->where('Status', 1); //active
        $this->db->order_by('Name', 'asc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res;

        }
        return $result;
    }



    public function get_project_image($projectid)
    {
        $photo = "";
        $this->db->select('*');
        $this->db->from('ProjectImages');
        $this->db->where('ProjectID ', $projectid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $photo = SITE_PATH . PROJECTS_IMAGES . $res[0]['Image'];

        }
        return $photo;
    }

    //end  projects*******************************************

    // adresa ta este in baza noastră de date pentru că ai fost voluntar într-unul din proiectele asociației noastre. Dă click pe "ai uitat parola" și activează-ti contul. Mulțumim!
    //end list*********************************




    //get login,
    public function get_login($user = "", $pass = "")
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('Email', trim($user));
        $this->db->where('Email !=', '');
        //$this->db->where('Password !=', '');
        $where = "( status='Active' or status='AwaitingSms' )";
        $this->db->where($where);
        $query = $this->db->get();
        $res = $query->result_array();
        $pass = hash('sha256', $pass);

        if (count($res) > 0) {

            $temp = $res[0];
            $temp['success'] = -1;

            //nu apare paroal deja
            if ($res[0]['Password'] == "") {
                $temp['success'] = 0;
            }
            if ($res[0]['Password'] != "" && strlen($pass) > 1) {
                $temp['success'] = -1;
            }

            //verificam daca parola e corecta
            if ($res[0]['Password'] == trim($pass) && $res[0]['Password'] != "") {
                $temp['success'] = 1;
            }

            if ($res[0]['Avatar'] != "") {
                $temp['Avatar'] = SITE_PATH . AVATAR_IMAGES . $res[0]['Avatar'];
            } else {
                $temp['Avatar'] = "";
            }

            $badges_html = "";
            $badges = $this->get_user_badge($res[0]['ID']);
            if (!empty($badges)) {
                foreach ($badges as $b) {
                    $badges_html .= $b['badgeIcon'] . '<bg>';
                }
                $badges_html = substr($badges_html, 0, strlen($badges_html) - 4);
            }

            $temp['badges'] = $badges_html;

            // $temp['Points']=0;
            // $points = $this->get_dashboard_points($res[0]['ID']);
            // if(!empty($points)){
            //     $temp['Points'] =  $points['Totalpoints'];
            // }

            $temp['qr'] = $this->generate_qr($res[0]);

            //daca e status  AwaitingSms retrimitem sms
            if ($res[0]['Status'] == 'AwaitingSms') {
                $this->send_sms($res[0]['Phone'], 'Codul de activare cont ' . ADMIN_NAME . ' este: ' . $res[0]['SmsCode']);

            }
            if ($temp['success'] != 1) {
                return 'Parola incorecta sau contul nu este activ!';
            }

            $this->utils_model->lcfirstKeys($temp);
            $result[] = $temp;

        }

        return $result;
    }

    public function resetFirebasePass($email, $pass)
    {
        $url = "https://api-core.ecotrack.ro/api/resetFirebasePass";
        $data = array('email' => $email, 'pass' => $pass);
        $options = array(
            'http' => array(
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data)
            )
        );
        try {
            $context = stream_context_create($options);
            $result = file_get_contents($url, false, $context);
        } catch (Exception $e) {
            echo $e->getMessage();
        }

    }

    public function set_password($userid, $pass)
    {
        $result = '';
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('ID', $userid);
        $this->db->where('Status', 'Active');
        $query = $this->db->get();
        $res = $query->result_array();
        $result = null;
        $pass1 = hash('sha256', $pass);

        if (count($res) > 0) {
            $user = $res[0];
            $this->db->where('ID', $userid);
            $this->db->where('Status', 'Active');
            $this->db->update('User', [
                'Password' => $pass1
            ]);
            $this->resetFirebasePass($user['Email'], $pass);
            $result = 1;
        } else {

        }
        return $result;
    }


    //get login,
    public function get_reset($email)
    {
        $result = '';
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('Email', trim($email));
        $this->db->where('Status', 'Active');
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) > 0) {


            $this->load->model('email_model');
            $newpass = $this->utils_model->generateCode(6);
            $newpassBD = hash('sha256', $newpass);
            $this->db->where('ID', $res[0]['ID']);
            $this->db->update('User', array('Password' => $newpassBD));

            $this->resetFirebasePass($email, $newpass);


            $message = '
            Salut ' . $res[0]['Name'] . ',

            <p>Recuperare parola ' . ADMIN_NAME . '</p>

            <p>Date autentificare in aplicatie <br/>
            Email: <strong>' . $res[0]['Email'] . '</strong><br/>
            Parola: <strong>' . $newpass . '</strong>
            </p>

            <p>Toate cele bune,<br/>
            <a href="' . SITE_PATH . '">' . ADMIN_NAME . '</a></p>
            ';

            $this->email_model->sendEmail($res[0]['Email'], 'Recuperare parola ' . ADMIN_NAME, $message);
            $result = 1;
        }
        if (count($res) == 0) {
            $result = 'Adresa de email nu este asociata unui cont.';
        }
        return $result;
    }

    public function get_contact($email, $name, $telefon, $message)
    {

        $result = 1;
        $insert = array(
            'Email' => trim($email),
            'Name' => trim($name),
            'Phone' => trim($telefon),
            'Message' => trim($message),
            'Date' => date("Y-m-d H:i:s"),
        );

        $this->db->insert('Contact', $insert);

        //trimitem mail sa activeze.
        //send email
        $this->load->model('email_model');
        $message = '
        Salut,<br/>

        Ai primit un mesaj nou din Aplicatia Renaste Romania,<br/> <br/>

        Nume si prenume: ' . trim($name) . '<br>
        Email: ' . trim($email) . '<br>
        Telefon: ' . trim($telefon) . '<br>
        Mesaj: ' . trim($message) . '<br>
        Date:  ' . strftime("%d %h %G", strtotime(date("Y-m-d H:i:s"))) . '<br>

        <p>Toate cele bune,<br/>
        <a href="' . SITE_PATH . '">' . ADMIN_NAME . '</a></p>
        ';

        $this->email_model->sendEmail(CONTACT_EMAIL, 'Mesaj nou din Aplicatie ' . ADMIN_NAME, $message);


        return $result;
    }

    public function set_user_fcm_token($token, $userid)
    {
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('ID', $userid);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) == 0) {
            $result = 'Nu exista utilizator cu acest id';
        }

        $this->db->where('ID', $userid);
        $this->db->update('User', [
            'Fcm_token' => $token
        ]);
        return [
            "message" => "Fcm_token updated",
            "token" => $token,
            "userid" => $userid
        ];
    }

    public function get_register($email, $pass, $name, $telefon, $county, $city, $address = "", $data = "", $noemail = false, $gender, $country, $appleToken = null)
    {
        $result = '';
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('Email', trim($email));
        $query = $this->db->get();
        $res = $query->result_array();
   

        $hashpass = hash('sha256', trim($pass));
        $error = false;
        $update = false;
        if (count($res) > 0) {
            if (!empty($res[0]['Password'])) {
                $result = 'Adresa de email mai este deja folosita.';
                $error = true;
            } else {
                $update = $res[0]['ID'];
            }
        }
        if($data != ""){
            $date = $data;
            $curdate = date("Y-m-d");

            $earlier = new DateTime($date);
            $later = new DateTime($curdate);

            $diff = $later->diff($earlier);
            if ($diff->y < 16) {
                $error = true;
                $result = 'Trebuie sa ai impliniti 16 ani';
            }
        }

        if (empty($error)) {


                $result = 1;
                $codact = $this->utils_model->generateCode();
                $insert = array(
                    'UserName' => "",
                    'Password' => trim($hashpass),
                    'Email' => trim($email),
                    'Name' => trim($name),
                    'Phone' => trim($telefon),
                    'Avatar' => "",
                    'CountryID' => $country,
                    'JudetID' => trim($county),
                    'LocationID' => trim($city),
                    'Address' => trim($address),
                    'UserType' => "User",
                    'SmsCode' => "",
                    'ActivationCode' => $codact,
                    'Status' => "Active",
                    'Gender' => $gender,
                    'FromAPP' => 1,
                );
                if ($appleToken != null) {
                    $insert['AppleToken'] = $appleToken;
                }
                if(empty($update)){
                    $this->db->insert('User', $insert);
                }
                else{
                    $this->db->where('ID', $update);
                    $this->db->update('User', $insert);
                }
                try {
                    $this->resetFirebasePass(trim($email), trim($pass));
                } catch (\Exception $e) {
                    echo "eroare resetare parola firebase";
                }
                if ($noemail != false) {
                    return ['success' => true];
                }

                //trimitem mail sa activeze.
                //send email
                $this->load->model('email_model');
                $message = '
                Salut ' . trim($name) . ',

                <p>Bine ai venit pe ' . ADMIN_NAME . '</p>

                <p>Contul tau a fost activat<br/></p>
               
                <p>Toate cele bune,<br/>
                <a href="' . SITE_PATH . '">' . ADMIN_NAME . '</a></p>
                ';

                $this->email_model->sendEmail(trim($email), 'Activare cont ' . ADMIN_NAME, $message);
           


            // if ($data != "") {

            //     //calculam varsta
            //     $date = $data;
            //     $curdate = date("Y-m-d");

            //     $earlier = new DateTime($date);
            //     $later = new DateTime($curdate);

            //     $diff = $later->diff($earlier);
            //     if ($diff->y < 16) {
            //         $er = 1;
            //         $result = 'Trebuie sa ai impliniti 16 ani';

            //     } else {

            //         //end

            //         $result = 1;
            //         $codact = $this->utils_model->generateCode();
            //         $insert = array(
            //             'UserName' => "",
            //             'Password' => trim($hashpass),
            //             'Email' => trim($email),
            //             'Name' => trim($name),
            //             'Phone' => trim($telefon),
            //             'Avatar' => "",
            //             'JudetID' => trim($county),
            //             'LocationID' => trim($city),
            //             'Address' => trim($address),
            //             'BirthDate' => trim($data),
            //             'UserType' => "User",
            //             'SmsCode' => "",
            //             'ActivationCode' => $codact,
            //             'Status' => "Active",
            //             'FromAPP' => 1,
            //         );
            //         if ($appleToken != null) {
            //             $insert['AppleToken'] = $appleToken;
            //         }
            //         $this->db->insert('User', $insert);

            //         try {
            //             $this->resetFirebasePass(trim($email), trim($pass));
            //         } catch (\Exception $e) {
            //             echo "eroare resetare parola firebase";
            //         }
            //         //trimitem mail sa activeze.
            //         //send email
            //         if ($noemail != false) {
            //             return ['success' => true];
            //         }

            //         $this->load->model('email_model');
            //         $message = '
            //         Salut ' . trim($name) . ',

            //         <p>Bine ai venit pe ' . ADMIN_NAME . '</p>

            //         <p>Contul tau a fost activat<br/></p>

            //         <p>Toate cele bune,<br/>
            //         <a href="' . SITE_PATH . '">' . ADMIN_NAME . '</a></p>
            //         ';

            //         $this->email_model->sendEmail(trim($email), 'Activare cont ' . ADMIN_NAME, $message);
            //     }
            // }


        }

        return $result;
    }




    //send sms
    public function make_activation($key)
    {
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('ActivationCode', trim($key));
        $this->db->where('Status', 'AwaitingActivation');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            $cod = $this->utils_model->generatenumber_code(6);
            $update = array(
                'SmsCode' => $cod,
                'Status' => "AwaitingSms",
                'QRCode' => md5($res[0]['ID'] . '-' . $res[0]['Email']),
            );

            $this->db->where('ID', $res[0]['ID']);
            $this->db->update('User', $update);

            //generate qr
            $this->generate_qr($res[0]);
            $text = "Codul tau pentru activarea contului este: " . $cod . ".Poti activa contul accesand adresa https://crm.cri.org.ro/activare.php?cod=$cod";
            $this->send_sms($res[0]['Phone'], $text);

            echo 'Un sms a fost trimis pentru activare cont.';


        } else {
            echo 'Codul de activare este incorect.';
        }
    }


    public function send_sms($to, $sms_text)
    {
        $url = 'https://portal.bulkgate.com/api/1.0/simple/promotional';

        $data = array('application_id' => '9855', 'application_token' => 'YK6dYeNCtmqjm45oIzJza8RAm6F2gdbvwXrun2tYkgnV1Dmszy', 'number' => $to, 'text' => $sms_text, 'country' => 'ro');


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


    public function get_verifysms($email, $smscode)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('Email', trim($email));
        $this->db->where('SmsCode', trim($smscode));
        $this->db->where('Status', 'AwaitingSms');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = 1;

            $update = array(
                'ActivationCode' => "",
                'SmsCode' => "",
                'Status' => "Active",
            );

            $this->db->where('ID', $res[0]['ID']);
            $this->db->update('User', $update);

            $this->load->model('email_model');
            //send email
            $message = '
            Salut ' . $res[0]['Name'] . ',

            <p>Bine ai venit pe ' . ADMIN_NAME . '</p>

             <p>Date autentificare in aplicatie <br/>
                Email: <strong>' . $res[0]['Email'] . '</strong><br/>
                Parola: <strong>' . $res[0]['Password'] . '</strong>
                </p>

            <p>Toate cele bune,<br/>
            <a href="' . SITE_PATH . '">' . ADMIN_NAME . '</a></p>
            ';

            $this->email_model->sendEmail($res[0]['Email'], 'Activare cont cu succes ' . ADMIN_NAME, $message);
        }
        if (count($res) < 1) {
            $result = 'Codul sms introdus este gresit.';
        }

        return $result;
    }

    public function get_countries($name)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Country');
        if (!empty($name)) {
            $this->db->like('name', $name);
        }
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res;
        }

        return $result;
    }

    public function get_counties()
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Judet');
        $this->db->order_by('Name', 'asc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res;
        }

        return $result;
    }


    public function get_cities($county)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Location');
        $this->db->where('JudetID', trim($county));
        $this->db->order_by('Name', 'asc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res;
        }

        return $result;
    }



    //get notification service
    public function get_notify($user)
    {

        $notify = array();
        $result = array();
        $this->db->select('*');
        $this->db->from('Notification');
        $this->db->where('UserID', $user);
        $this->db->where('Status', 0);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $temp = $res[0];
            $prj = $this->get_project_by_id_array($res[0]['ProjectID']);
            $temp['Project'] = $this->get_project_by_id($res[0]['ProjectID']);
            $temp['Action'] = $this->get_action_by_id($res[0]['ActionID']);
            $temp['ProjectImage'] = $this->get_project_image($res[0]['ProjectID']);
            $temp['ActionImage'] = $this->get_action_image($res[0]['ActionID']);
            $temp['Hasappointment'] = $prj['HasAppointment'];
            $temp['Hasrequest'] = $prj['HasVolunteerRequests'];
            $temp['Projecttype'] = $prj['Type'];
            $temp['Iscontinue'] = $prj['IsContinuous'];
            $temp['project_implicat'] = $this->is_user_is_implicat_inproject($user, $res[0]['ProjectID']);
            $temp['action_implicat'] = $this->is_user_is_implicat_inaction($user, $res[0]['ActionID']);
            $this->utils_model->lcfirstKeys($temp);
            $result[] = $temp;

            //make notification read
            $this->db->where('ID', $res[0]['ID']);
            $this->db->update('Notification', array('Status' => 1));

        }
        return $result;
    }

    //start single projects

    public function get_single_project_by_id($id)
    {

        $result = array();
        $this->db->select('*');
        $this->db->from('Project');
        $this->db->where('ID', $id); //active
        $this->db->order_by('ID', 'desc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Logo'] = "";
                if ($s['Logo'] != "") {
                    $temp['Logo'] = SITE_PATH . PROJECTS_LOGO . $s['Logo'];
                }
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Image'] = $this->get_project_image($s['ID']);
                $temp['Category'] = $this->get_project_category_by_id($s['CategoryID']);

                $result[] = $temp;
            }

        }
        #echo '<pre>'; print_r($result); echo '</pre>'; die;
        return $result;
    }



    public function get_project_single_actions($idp, $user)
    {

        $allaction = $this->get_all_implicat_action($user);
        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('Date >=', date("Y-m-d"));

        $this->db->where('ProjectID', $idp);
        if (!empty($allaction)) {
            $where_au = "( Privata=0 or ID in(" . implode(',', $allaction) . ") )";
            $this->db->where($where_au);
        }
        if (empty($allaction)) {
            $this->db->where('Privata', 0);
        }

        $this->db->where('Status', 'Active');
        $this->db->order_by('ID', 'desc');

        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Image'] = $this->get_action_image($s['ID']);
                $temp['Type'] = $this->get_action_type($s['Type']);
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['Date'] = strftime("%d %B", strtotime($s['Date']));
                $temp['Description'] = strip_tags($s['Description']);
                $temp['year'] = strftime("%G", strtotime($s['Date']));
                $result[] = $temp;
            }
        }


        return $result;

    }

    public function get_project_single_news($idp)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('News');
        $this->db->where('ProjectID', $idp);
        $this->db->limit(PROJECT_NEWS_NUMBER);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                $temp['MainImage'] = SITE_PATH . NEWS_IMAGES . $s['MainImage'];
                $result[] = $temp;
            }
        }

        return $result;

    }




    public function get_single_project($idp, $user)
    {

        $single = array();
        $k = 0;


        //projects = 1
        $projects = $this->get_single_project_by_id($idp);

        if (!empty($projects)) {

            foreach ($projects as $s) {

                $descuse = strip_tags($s['Description']);
                $description = $this->get_project_description($s, 1);


                $single[$k]['ID'] = $s['ID'];
                $single[$k]['Name'] = $s['Name'];
                $single[$k]['Description'] = $description;
                $single[$k]['Logo'] = $s['Logo'];
                $single[$k]['Image'] = $s['Image'];
                $single[$k]['CreatedDate'] = $descuse;
                $single[$k]['Category'] = $s['Category'];
                $single[$k]['Type'] = 1;
                $single[$k]['Author'] = $s['PointsNo'];
                $single[$k]['project_implicat'] = $this->is_user_is_implicat_inproject($user, $s['ID']);
                $single[$k]['Subtitle'] = $s['VolunteerResponsability'];
                $single[$k]['hasAppointment'] = $s['HasAppointment'];
                $single[$k]['hasVolunteerRequests'] = $s['HasVolunteerRequests'];
                $single[$k]['action_implicat'] = $s['Type'];
                $single[$k]['contract'] = $this->get_centre($s['ID']);
                $k++;
            }

        }



        //actiuni = 2
        $actions = $this->get_project_single_actions($idp, $user);
        if (!empty($actions)) {


            //afisam titlu actiuni
            $single[$k]['ID'] = 0;
            $single[$k]['Name'] = 'Actiuni';
            $single[$k]['Description'] = 'icon_actions';
            $single[$k]['Logo'] = '';
            $single[$k]['Image'] = '';
            $single[$k]['CreatedDate'] = '';
            $single[$k]['Category'] = '';
            $single[$k]['Type'] = 4;
            $single[$k]['Subtitle'] = '';
            $single[$k]['Author'] = '';
            $single[$k]['project_implicat'] = '';
            $single[$k]['hasAppointment'] = "";
            $single[$k]['hasVolunteerRequests'] = "";
            $single[$k]['action_implicat'] = "";
            $single[$k]['contract'] = "";
            $k++;


            foreach ($actions as $s) {


                $description = "";


                $single[$k]['ID'] = $s['ID'];
                $single[$k]['Name'] = $s['Name'];
                $single[$k]['Description'] = $description;
                $single[$k]['Logo'] = "";
                $single[$k]['Image'] = $s['Image'];
                $single[$k]['CreatedDate'] = $s['Date'];
                $single[$k]['Category'] = $s['Project'];
                $single[$k]['Subtitle'] = $s['Partner'];
                $single[$k]['Author'] = $s['year'];
                $single[$k]['Type'] = 2;
                $single[$k]['project_implicat'] = '';
                $single[$k]['hasAppointment'] = $s['City'];
                $single[$k]['hasVolunteerRequests'] = $s['County'];
                $single[$k]['action_implicat'] = $this->is_user_is_implicat_inaction($user, $s['ID']);
                $single[$k]['contract'] = "";
                $k++;
            }

            //afisma mai multe doar daca e mai mare ca nr setat
            if (count($actions) > PROJECT_NEWS_NUMBER) {
                //afisam more actiuni
                $single[$k]['ID'] = 0;
                $single[$k]['Name'] = 'Mai multe actiuni';
                $single[$k]['Description'] = 'icon_actions';
                $single[$k]['Logo'] = '';
                $single[$k]['Image'] = '';
                $single[$k]['CreatedDate'] = '';
                $single[$k]['Category'] = '';
                $single[$k]['Type'] = 0;
                $single[$k]['Subtitle'] = '';
                $single[$k]['Author'] = '';
                $single[$k]['project_implicat'] = '';
                $single[$k]['hasAppointment'] = "";
                $single[$k]['hasVolunteerRequests'] = "";
                $single[$k]['action_implicat'] = "";
                $single[$k]['contract'] = "";
                $k++;
            }
        }



        //noutati = 3
        $news = $this->get_project_single_news($idp);
        if (!empty($news)) {


            //afisam titlu noutati
            $single[$k]['ID'] = 0;
            $single[$k]['Name'] = 'Noutati';
            $single[$k]['Description'] = 'icon_news';
            $single[$k]['Logo'] = '';
            $single[$k]['Image'] = '';
            $single[$k]['CreatedDate'] = '';
            $single[$k]['Category'] = '';
            $single[$k]['Subtitle'] = '';
            $single[$k]['Author'] = '';
            $single[$k]['Type'] = 4;
            $single[$k]['project_implicat'] = '';
            $single[$k]['hasAppointment'] = "";
            $single[$k]['hasVolunteerRequests'] = "";
            $single[$k]['action_implicat'] = "";
            $single[$k]['contract'] = "";
            $k++;

            foreach ($news as $s) {

                $single[$k]['ID'] = $s['ID'];
                $single[$k]['Name'] = $s['Title'];
                $single[$k]['Description'] = strip_tags($s['Excerpt']);
                $single[$k]['Logo'] = "";
                $single[$k]['Image'] = $s['MainImage'];
                $single[$k]['CreatedDate'] = strftime("%d %h %G", strtotime($s['CreatedDate']));
                $single[$k]['Category'] = $s['Project'];
                $single[$k]['Subtitle'] = $s['SubTitle'];
                $single[$k]['Author'] = $s['Author'];
                $single[$k]['Type'] = 3;
                $single[$k]['project_implicat'] = '';
                $single[$k]['hasAppointment'] = "";
                $single[$k]['hasVolunteerRequests'] = "";
                $single[$k]['action_implicat'] = "";
                $single[$k]['contract'] = "";
                $k++;
            }

            //afisma mai multe doar daca e mai mare ca nr setat
            if (count($news) > PROJECT_NEWS_NUMBER) {
                //afisam titlu noutati
                $single[$k]['ID'] = 0;
                $single[$k]['Name'] = 'Mai multe noutati';
                $single[$k]['Description'] = 'icon_news';
                $single[$k]['Logo'] = '';
                $single[$k]['Image'] = '';
                $single[$k]['CreatedDate'] = '';
                $single[$k]['Category'] = '';
                $single[$k]['Subtitle'] = '';
                $single[$k]['Author'] = '';
                $single[$k]['Type'] = 5;
                $single[$k]['project_implicat'] = '';
                $single[$k]['hasAppointment'] = "";
                $single[$k]['hasVolunteerRequests'] = "";
                $single[$k]['action_implicat'] = "";
                $single[$k]['contract'] = "";
                $k++;
            }
        }


        return $single;
    }


    //single partners******************************

    public function get_single_partner_by_id($id)
    {

        $result = array();
        $this->db->select('*');
        $this->db->from('Partner');
        $this->db->where('ID', $id);
        $this->db->order_by('ID', 'desc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Logo'] = "";
                if ($s['Logo'] != "") {
                    $temp['Logo'] = SITE_PATH . PARTNERS_LOGO . $s['Logo'];
                }

                $temp['TypeName'] = $this->get_partners_category_type($s['ID']);

                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);

                $result[] = $temp;
            }

        }

        return $result;
    }


    public function get_partners_projects_by_id($idp)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Project');
        $this->db->where('PartnerID', $idp);
        $this->db->order_by('ViewOrder', 'asc');
        $query = $this->db->get();
        $resx = $query->result_array();
        if (count($resx) > 0) {
            $result1d = $this->utils_model->group_by_key_to1d($resx, "ID");
            $this->db->select('*');
            $this->db->from('Project');
            $this->db->where_in('ID', $result1d);
            $this->db->order_by('ViewOrder', 'asc');
            $query = $this->db->get();
            $res = $query->result_array();
            if (count($res) > 0) {
                foreach ($res as $s) {
                    $temp = $s;
                    $temp['Logo'] = "";
                    if ($s['Logo'] != "") {
                        $temp['Logo'] = SITE_PATH . PROJECTS_LOGO . $s['Logo'];
                    }
                    $temp['Image'] = $this->get_project_image($s['ID']);
                    $temp['Category'] = $this->get_project_category_by_id($s['CategoryID']);

                    $result[] = $temp;
                }

            }

        }

        return $result;

    }


    public function get_single_partner($idp, $user)
    {

        $single = array();
        $k = 0;


        //projects = 1
        $partners = $this->get_single_partner_by_id($idp);
        if (!empty($partners)) {

            foreach ($partners as $s) {

                $descuse = strip_tags($s['Description']);
                $description = $descuse;

                $single[$k]['id'] = $s['ID'];
                $single[$k]['name'] = $s['Name'];
                $single[$k]['description'] = $description;
                $single[$k]['logo'] = $s['Logo'];
                $single[$k]['category'] = $s['TypeName'];
                $single[$k]['county'] = $s['County'];
                $single[$k]['web'] = $s['Web'];
                $single[$k]['address'] = $s['Address'];
                $single[$k]['phone'] = $s['Phone'];
                $single[$k]['project_implicat'] = "";
                $single[$k]['image'] = "";
                $single[$k]['type'] = "1";
                $k++;
            }

        }

        //projects = 1
        $projects = $this->get_partners_projects_by_id($idp);
        if (!empty($projects)) {

            //afisam titlu
            $single[$k]['id'] = 0;
            $single[$k]['name'] = 'Proiecte';
            $single[$k]['description'] = 'icon_actions';
            $single[$k]['logo'] = "";
            $single[$k]['category'] = "";
            $single[$k]['county'] = "";
            $single[$k]['web'] = "";
            $single[$k]['address'] = "";
            $single[$k]['phone'] = "";
            $single[$k]['image'] = "";
            $single[$k]['project_implicat'] = "";
            $single[$k]['type'] = "0";

            $k++;

            foreach ($projects as $s) {

                $descuse = strip_tags($s['Description']);
                $description = $descuse;

                if (strlen($descuse) > DESCRIPTION_SIZE) {
                    $description = substr($descuse, 0, DESCRIPTION_SIZE) . '...';
                }


                $description = $this->get_project_description($s);
                $single[$k]['id'] = $s['ID'];
                $single[$k]['name'] = $s['Name'];
                $single[$k]['description'] = $description;
                $single[$k]['logo'] = $s['Logo'];
                ;
                $single[$k]['category'] = $s['Category'];
                $single[$k]['county'] = $s['PointsNo'];
                $single[$k]['web'] = $s['HasAppointment'];
                $single[$k]['address'] = $s['Type'];
                $single[$k]['phone'] = "";
                $single[$k]['image'] = $s['Image'];
                $single[$k]['project_implicat'] = $this->is_user_is_implicat_inproject($user, $s['ID']);
                $single[$k]['type'] = "2";

                $k++;
            }

        }

        return $single;
    }


    //end partners************************

    //save project programare
    public function save_project_programare($user, $project, $date, $time, $note, $centru = "")
    {
        $userinfos = $this->get_user_infos($user);
        $vinfo = $this->get_volunteer_infos($user, $project);
        if (!empty($vinfo)) {

            //verificam daca exista centru
            $centruid = 0;
            if (trim($centru) != "") {

                $cinfo = $this->get_centru_by_idname(trim($centru));
                if (!empty($cinfo)) {
                    $centruid = $cinfo['id'];
                    $userinfo = $this->get_user_infos($user);
                    if ($cinfo['email'] != "") {

                        $this->load->model('email_model');
                        $msg = '
                        Salut ' . $cinfo['name'] . ',
                        <br/>
                        <br/>
                        O noua programare de pe Venevii.ro<br/>
                        <br/>

                        Nume si prenume: ' . $userinfo['Name'] . ' <br/>
                        Email:  ' . $userinfo['Email'] . '<br/>
                        Telefon: ' . $userinfo['Phone'] . '<br/>
                        Centru Transfuzie: ' . $cinfo['name'] . '<br/>
                        Observatii: ' . trim($note) . '<br/>
                        Data:      <strong> ' . strftime("%d %h %G, %H:%M", strtotime(trim($date) . ' ' . trim($time))) . '</strong><br/>

                        <br/>
                        <br/>
                        Toate cele bune,<br>
                        ' . ADMIN_NAME . '';

                        $this->email_model->sendEmail($cinfo['email'], 'Programare de pe Venevii.ro', $msg);


                    }

                }
            }


            $insertr = array(
                'VolunteerID' => $vinfo['ID'],
                'UserID' => trim($user),
                'ProjectID' => trim($project),
                'Notes' => trim($note),
                'Schedule' => trim($date) . ' ' . trim($time),
                'CentruID' => $centruid,
                'RegDate' => date("Y-m-d H:i:s")
            );
            $this->db->insert('VolunteerAppointment', $insertr);
            echo 1;
        } else {
            echo "Trebuie sa fi Voluntar ca sa poti face programare";
        }

    }

    //start save simple implic projects
    public function save_projects_dezimplic($user, $project)
    {

        $this->db->where('UserID', $user);
        $this->db->where('ProjectID', $project);
        $this->db->delete('Volunteer');

        $this->db->where('UserID', $user);
        $this->db->where('ProjectID', $project);
        $this->db->delete('VolunteerAnswer');


        echo 1;
    }

    //ma implic in actiune  - unde salvez
    //ma implic in proiect  - unde salvez
    //ma implic in proiect fara actiuni - unde salvez

    //implic cu qr

    public function save_projects_implic_avqr($user, $project, $result, $reader)
    {
        $userinfos = $this->get_user_infos($user);
        $insert = array(
            'UserID' => $user,
            'Name' => $userinfos['Name'],
            'Email' => $userinfos['Email'],
            'Phone' => $userinfos['Phone'],
            'Address' => $userinfos['Address'],
            'ActionID' => 0,
            'JudetID' => $userinfos['JudetID'],
            'LocationID' => $userinfos['LocationID'],
            'ProjectID' => $project,
            'RegDate' => date("Y-m-d H:i:s")
        );
        $this->db->insert('Volunteer', $insert);
        $idv = $this->db->insert_id();

        //insert $result;
        $finalresult = explode("<res>", trim($result));
        if (!empty($finalresult)) {
            foreach ($finalresult as $r) {
                $resx = explode("<id>", trim($r));
                if (!empty($resx)) {
                    $id = trim($resx[0]);
                    $value = trim($resx[1]);
                    $insertr = array(
                        'RequestID' => $id,
                        'VolunteerID' => $idv,
                        'UserID' => $user,
                        'ProjectID' => $project,
                        'Answer' => $value,
                        'RegDate' => date("Y-m-d H:i:s")
                    );
                    $this->db->insert('VolunteerAnswer', $insertr);
                }
            }
        }

        //salvam cand reaplicam url de save points
        //now save reader **********************
        /*
        $implicat = $this->is_user_is_implicat_inproject($user,$project);
        if($implicat==1)
        {
        $project_info = $this->get_project_by_id_array($project);
        $userinfos = $this->get_user_infos($user);
        if(!empty($project_info)){
        //stergem QR
        $this->db->where('QRCode', trim($reader));
        $this->db->delete('QRCode');
        //save in database
        $insert=array(
        'Email'     =>$userinfos['Email'],
        'UserID'    =>$user,
        'Points'    =>$project_info['PointsNo'],
        'Action'    =>$project_info['Name'],
        'IDAction'  =>0,
        'Comments'  =>"din Android scanare QR de catre ".$userinfos['Name']." - ".$userinfos['Email']." pe ".date("Y-m-d H:i:s"),
        'DATE'      =>date("Y-m-d H:i:s"),
        'ProjectID' =>$project,
        );
        $this->db->insert('UserPoints', $insert);
        }
        }
        */

        echo 1;
    }

    //start save simple implic projects
    public function save_projects_implic_qr($user, $project, $reader)
    {
        $userinfos = $this->get_user_infos($user);
        $insert = array(
            'UserID' => $user,
            'Name' => $userinfos['Name'],
            'Email' => $userinfos['Email'],
            'Phone' => $userinfos['Phone'],
            'Address' => $userinfos['Address'],
            'ActionID' => 0,
            'JudetID' => $userinfos['JudetID'],
            'LocationID' => $userinfos['LocationID'],
            'ProjectID' => $project,
            'RegDate' => date("Y-m-d H:i:s")
        );
        $this->db->insert('Volunteer', $insert);



        /*
        $project_info = $this->get_project_by_id_array($project);
        //salvam in Voluntari , proiect fara actiuni
        if($project_info['Type']==0){
        }
        //salvam in ActionUser +Voluntari
        if($project_info['Type']==1){
        }
        */

        //now save reader **********************
        /*
        $implicat = $this->is_user_is_implicat_inproject($user,$project);
        if($implicat==1)
        {
        $project_info = $this->get_project_by_id_array($project);
        $userinfos = $this->get_user_infos($user);
        if(!empty($project_info)){
        //stergem QR
        $this->db->where('QRCode', trim($reader));
        $this->db->delete('QRCode');
        //save in database
        $insert=array(
        'Email'     =>$userinfos['Email'],
        'UserID'    =>$user,
        'Points'    =>$project_info['PointsNo'],
        'Action'    =>$project_info['Name'],
        'IDAction'  =>0,
        'Comments'  =>"din Android scanare QR de catre ".$userinfos['Name']." - ".$userinfos['Email']." pe ".date("Y-m-d H:i:s"),
        'DATE'      =>date("Y-m-d H:i:s"),
        'ProjectID' =>$project,
        );
        $this->db->insert('UserPoints', $insert);
        }
        }
        */
        echo 1;
    }


    //start save simple implic projects
    public function save_projects_implic($user, $project, $referral = "")
    {
        $userinfos = $this->get_user_infos($user);
        $insert = array(
            'UserID' => $user,
            'Name' => $userinfos['Name'],
            'Email' => $userinfos['Email'],
            'Phone' => $userinfos['Phone'],
            'Address' => $userinfos['Address'],
            'ActionID' => 0,
            'JudetID' => $userinfos['JudetID'],
            'LocationID' => $userinfos['LocationID'],
            'ProjectID' => $project,
            'RegDate' => date("Y-m-d H:i:s")
        );
        $this->db->insert('Volunteer', $insert);

        $nrxy = 1;
        //start rteferral***************
        if ($referral != "") {
            $exist_code = $this->get_referral_user_by_code($referral, $project);
            $project_info = $this->get_project_by_id_array($project);

            if (!empty($exist_code) && !empty($project_info)) {

                $userinfosext = $this->get_user_infos(trim($exist_code['UserID']));

                if (!empty($userinfosext)) {
                    //dam puncte la $exist_code['UserID']

                    //get point nr
                    $points = 0;
                    $this->db->select('*');
                    $this->db->from('Settings');
                    $this->db->where('Alias', 'nr_puncte_referral');
                    $this->db->order_by('ID', 'desc');
                    $query = $this->db->get();
                    $resb = $query->result_array();
                    if (count($resb) > 0) {
                        $points = $resb[0]['Value'];
                    }


                    if ($points > 0) {

                        $insert = array(
                            'Email' => $userinfosext['Email'],
                            'UserID' => $exist_code['UserID'],
                            'Points' => $points,
                            'Action' => $project_info['Name'],
                            'IDAction' => 0,
                            'Comments' => "din Android introducere cod referal " . $referral . " de catre " . $userinfos['Name'] . " - " . $userinfos['Email'] . " pe " . date("Y-m-d H:i:s"),
                            'DATE' => date("Y-m-d H:i:s"),
                            'ProjectID' => $project,
                        );

                        $this->db->insert('UserPoints', $insert);
                        $nrxy = 2;
                    }
                }

            }
        }


        /*
        $project_info = $this->get_project_by_id_array($project);
        //salvam in Voluntari , proiect fara actiuni
        if($project_info['Type']==0){
        }
        //salvam in ActionUser +Voluntari
        if($project_info['Type']==1){
        }
        */

        echo $nrxy;
    }


    public function save_projects_implic_av($user, $project, $result, $referral = "")
    {
        $userinfos = $this->get_user_infos($user);
        $insert = array(
            'UserID' => $user,
            'Name' => $userinfos['Name'],
            'Email' => $userinfos['Email'],
            'Phone' => $userinfos['Phone'],
            'Address' => $userinfos['Address'],
            'ActionID' => 0,
            'JudetID' => $userinfos['JudetID'],
            'LocationID' => $userinfos['LocationID'],
            'ProjectID' => $project,
            'RegDate' => date("Y-m-d H:i:s")
        );
        $this->db->insert('Volunteer', $insert);
        $idv = $this->db->insert_id();

        //insert $result;
        $finalresult = explode("<res>", trim($result));
        if (!empty($finalresult)) {
            foreach ($finalresult as $r) {
                $resx = explode("<id>", trim($r));
                if (!empty($resx)) {
                    $id = trim($resx[0]);
                    $value = trim($resx[1]);
                    $insertr = array(
                        'RequestID' => $id,
                        'VolunteerID' => $idv,
                        'UserID' => $user,
                        'ProjectID' => $project,
                        'Answer' => $value,
                        'RegDate' => date("Y-m-d H:i:s")
                    );
                    $this->db->insert('VolunteerAnswer', $insertr);
                }
            }
        }

        $nrxy = 1;

        //start rteferral***************
        if ($referral != "") {
            $exist_code = $this->get_referral_user_by_code($referral, $project);
            $project_info = $this->get_project_by_id_array($project);

            if (!empty($exist_code) && !empty($project_info)) {

                $userinfosext = $this->get_user_infos(trim($exist_code['UserID']));

                if (!empty($userinfosext)) {
                    //dam puncte la $exist_code['UserID']

                    //get point nr
                    $points = 0;
                    $this->db->select('*');
                    $this->db->from('Settings');
                    $this->db->where('Alias', 'nr_puncte_referral');
                    $this->db->order_by('ID', 'desc');
                    $query = $this->db->get();
                    $resb = $query->result_array();
                    if (count($resb) > 0) {
                        $points = $resb[0]['Value'];
                    }


                    if ($points > 0) {

                        $insert = array(
                            'Email' => $userinfosext['Email'],
                            'UserID' => $exist_code['UserID'],
                            'Points' => $points,
                            'Action' => $project_info['Name'],
                            'IDAction' => 0,
                            'Comments' => "din Android introducere cod referal " . $referral . " de catre " . $userinfos['Name'] . " - " . $userinfos['Email'] . " pe " . date("Y-m-d H:i:s"),
                            'DATE' => date("Y-m-d H:i:s"),
                            'ProjectID' => $project,
                        );

                        $this->db->insert('UserPoints', $insert);
                        $nrxy = 2;
                    }
                }

            }
        }

        echo $nrxy;
    }

    public function get_project_forms($user, $project)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('ProjectVolunteerRequest');
        $this->db->where('ProjectID', $project);
        $this->db->where('Status', 1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            foreach ($res as $s) {

                $options = "";
                if ($s['Type'] == "select") {
                    $opts = json_decode($s['Options']);
                    if (!empty($opts)) {
                        $options = implode(",", $opts);
                    }
                }

                $temp['ID'] = $s['ID'];
                $temp['Label'] = $s['Label'];
                $temp['Description'] = $s['Description'];
                $temp['Type'] = $s['Type'];
                $temp['Options'] = $options;
                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }
        }
        return $result;
    }


    //actions*******************
    public function save_action_dezimplic($user, $action, $project)
    {
        $userinfos = $this->get_user_infos($user);

        $this->db->where('UserID', $user);
        $this->db->where('ActionID', $action);
        $this->db->where('ProjectID', $project);
        $this->db->delete('Volunteer');

        //$this->db->where('UserID', $user);
        //$this->db->where('ActionID', $action);
        //$this->db->delete('ActionUsers');
        echo 1;
    }

    public function save_action_implic($user, $action, $project, $status = null)
    {
        $userinfos = $this->get_user_infos($user);
        $insert = array(
            'UserID' => $user,
            'Name' => $userinfos['Name'],
            'Email' => $userinfos['Email'],
            'Phone' => $userinfos['Phone'],
            'Address' => $userinfos['Address'],
            'ActionID' => $action,
            'JudetID' => $userinfos['JudetID'],
            'LocationID' => $userinfos['LocationID'],
            'ProjectID' => $project,
            'RegDate' => date("Y-m-d H:i:s")
        );
        $this->db->from('Volunteer');
        $this->db->where('ActionID', $action);
        $this->db->where('UserID', $user);
        $query = $this->db->get();
        $res = $query->result_array();

        $enrolled = $this->get_enrolled($action);
        $actionRecord = $this->get_action_by_id_array_new_va($action);
        if ($enrolled != null && $actionRecord != null && isset($actionRecord['number'])) {
            if ($enrolled + 1 > intval($actionRecord['number'])) {
                echo 0;
                die;
            }
        }

        if (count($res) == 0) {
            if ($enrolled != null && isset($actionRecord['number'])) {

                if ($enrolled + 1 > intval($actionRecord['number'])) {
                    echo 0;
                    die;
                }
            }
            $this->db->insert('Volunteer', $insert);
            echo 1;
            return;
        } else {
            if ($status != null && $status == 0) {
                $this->db->from('Volunteer');
                $this->db->where('ActionID', $action);
                $this->db->where('UserID', $user);
                $this->db->delete('Volunteer');
                echo 1;
                return;
            } else {
                if ($enrolled != null && $actionRecord != null && isset($actionRecord['number'])) {
                    if ($enrolled + 1 > intval($actionRecord['number'])) {
                        echo 0;
                        die;
                    }
                }
                $this->db->from('Volunteer');
                $this->db->where('ActionID', $action);
                $this->db->where('UserID', $user);
                $this->db->update('Volunteer', $insert);
                echo 1;
                return;
            }

        }

        $this->db->from('ecotrackuseractivities');
        $this->db->where('ID_Activitate', $action);
        $this->db->where('ID_User', $user);
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) == 0) {
            $this->db->insert('ecotrackuseractivities', [
                "ID_Activitate" => $action,
                "ID_User" => $user,
                "status" => 1,
            ]);
        } else {
            $this->db->from('ecotrackuseractivities');
            $this->db->where('ID_Activitate', $action);
            $this->db->where('ID_User', $user);
            $this->db->update('ecotrackuseractivities', [
                "status" => $status ?? 0,
            ]);
        }

        //$insertact=array(
        //'UserID'    =>$user,
        //'ActionID'  =>$action,
        //);
        //$this->db->insert('ActionUsers', $insertact);

        //insert in
        echo 1;
        die;
    }

    public function get_action_image_front($actionid)
    {
        $photo = "";
        $this->db->select('*');
        $this->db->from('ActionImage');
        $this->db->where('ActionID', $actionid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            $photo = SITE_PATH . ACTIONS_IMAGES . $res[0]['Image'];

        } else {
            $act = $this->get_action_by_id_array_single_front($actionid);
            if (!empty($act)) {
                $photo = $this->get_project_image($act['ProjectID']);
            }
        }
        return $photo;
    }

    public function get_action_by_id_array_single_front($actionid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        //$this->db->where('Date >=', date("Y-m-d"));
        //$this->db->where('Privata',0);
        $this->db->where('ID', $actionid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }

    public function get_single_action_by_id_front($ida)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        //$this->db->where('Date >=', date("Y-m-d"));
        $this->db->where('Privata', 0);
        $this->db->where('ID', $ida);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;

                $temp['Image'] = $this->get_action_image_front($ida);

                $temp['Type'] = $this->get_action_type($s['Type']);
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['Date'] = strftime("%d %B", strtotime($s['Date']));
                $temp['year'] = strftime("%G", strtotime($s['Date']));
                $temp['Description'] = strip_tags($s['Description']);

                $this->utils_model->lcfirstKeys($temp);

                $result[] = $temp;
            }
        }


        return $result;

    }

    public function get_single_action_by_id($ida)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('Date >=', date("Y-m-d"));
        //$this->db->where('Privata',0);
        $this->db->where('ID', $ida);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;

                $temp['Image'] = $this->get_action_image($s['ID']);

                $temp['Type'] = $this->get_action_type($s['Type']);
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['Date'] = strftime("%d %B", strtotime($s['Date']));
                $temp['year'] = strftime("%G", strtotime($s['Date']));
                $temp['Description'] = strip_tags($s['Description']);

                $this->utils_model->lcfirstKeys($temp);

                $result[] = $temp;
            }
        }


        return $result;

    }


    public function get_single_action($ida, $user)
    {
        $single = array();
        $k = 0;

        $actions = $this->get_single_action_by_id($ida);
        if (!empty($actions)) {

            foreach ($actions as $s) {
                $temp = $s;
                $project = $this->get_project_by_id_array($s['projectId']);
                $temp['actiune_implicat'] = $this->is_user_is_implicat_inaction($user, $ida);
                $temp['type'] = $this->if_is_coordonator($user, $ida, $s['projectId'], $s['judetId'], $s['locationId']);
                $temp['contract'] = $project['Contract'];
                $temp['project_implicat'] = $this->is_user_is_implicat_inproject($user, $s['projectId']);
                $temp['have_points'] = $this->is_user_is_points_inaction($user, $ida);

                $single[] = $temp;
                $k++;
            }
        }

        return $single;
    }


    //end actions****************
    public function if_is_coordonator($user, $actionid, $project, $county, $city)
    {
        $coordonator = 0;

        $this->db->select('*');
        $this->db->from('UserRole');
        $this->db->where('UserId', trim($user));
        $this->db->where('RoleId', 3); //coordonator
        $this->db->where('ProjectID', $project);
        //$this->db->where('ActionID !=', 0);
        //$this->db->where('JudetID !=', 0);
        //$where_au = "( ActionID!=0 or JudetID !=0) ";
        //$this->db->where($where_au);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $coordonator = 1;
        }
        return $coordonator;
    }



    public function if_is_coordonator_actiune($user, $actionid, $project, $county, $city)
    {
        $coordonator = 0;

        $this->db->select('*');
        $this->db->from('ActionUsers');
        $this->db->where('UserId', trim($user));
        $this->db->where('ActionID', $actionid);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $coordonator = 1;
        }
        return $coordonator;
    }


    //single news*******************************
    public function get_single_news($idn, $user)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('News');
        $this->db->where('ID', trim($idn));
        $this->db->where('Status', '1');
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                if ($s['MainImage'] != "") {
                    $temp['MainImage'] = SITE_PATH . NEWS_IMAGES . $s['MainImage'];
                }
                if ($s['MainImage'] == "") {
                    $temp['MainImage'] = "";
                }
                $temp['CreatedDate'] = strftime("%d %h %G", strtotime($s['CreatedDate']));
                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }
        }

        return $result;
    }
    //end single news**********************


    //start dashboard******************************

    public function get_dashboard_points($user)
    {
        $points = array();
        $totalpoints = 0;
        $this->db->select('*');
        $this->db->from('UserPoints');
        $this->db->where('UserID', $user);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            foreach ($res as $s) {
                $totalpoints = $totalpoints + $s['Points'];
            }

            $points = $res[0];
            $points['Totalpoints'] = $totalpoints;
        } else {
            $points['ID'] = 0;
            $points['Points'] = 0;

            $points['DATE'] = "";
            $points['Totalpoints'] = $totalpoints;
        }
        return $points;

    }

    public function get_dashboard_actions($user)
    {

        $myproject = $this->get_all_projects_by_user_1d($user);

        $allaction = $this->get_all_implicat_action($user);

        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('Status', 'Active');
        $this->db->where('Date >=', date("Y-m-d"));

        if (!empty($myproject)) {
            $where_au = "(ProjectID IN (" . implode(",", $myproject) . ")) ";
            $this->db->where($where_au);
        }

        if (!empty($allaction)) {
            $where_au = "( Privata=0 or ID in(" . implode(',', $allaction) . ") )";
            $this->db->where($where_au);
        }
        if (empty($allaction)) {
            $this->db->where('Privata', 0);
        }

        $this->db->order_by('ID', 'desc');
        $this->db->limit(LIMIT_ACTIONS_DASHBOARD);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Image'] = $this->get_action_image($s['ID']);
                $temp['Type'] = $this->get_action_type($s['Type']);
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                $temp['Partner'] = $this->get_partner_by_id($s['PartnerID']);
                $temp['Edition'] = $this->get_edition_by_id($s['EditionID']);
                $temp['Description'] = strip_tags($s['Description']);
                $result[] = $temp;
            }
        }


        return $result;

    }

    public function get_dashboard_news($user)
    {

        $myproject = $this->get_all_projects_by_user_1d($user);


        $result = array();
        $this->db->select('*');
        $this->db->from('News');
        $this->db->where('Status', '1');
        if (!empty($myproject)) {
            $where_au = "(ProjectID IN (" . implode(",", $myproject) . ")) ";
            $this->db->where($where_au);
        }
        $this->db->order_by('ID', 'desc');
        $this->db->limit(LIMIT_NEWS_DASHBOARD);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Project'] = $this->get_project_by_id($s['ProjectID']);
                $temp['MainImage'] = SITE_PATH . NEWS_IMAGES . $s['MainImage'];
                $result[] = $temp;
            }
        }

        return $result;

    }


    public function get_dashboard_projects($user)
    {

        $myproject = $this->get_all_projects_by_user_1d($user);

        $result = array();
        $this->db->select('*');
        $this->db->from('Project');
        $this->db->where('Status', '1'); //active
        if (!empty($myproject)) {
            $where_au = "(ID IN (" . implode(",", $myproject) . ")) ";
            $this->db->where($where_au);

            $this->db->order_by('ViewOrder', 'asc');
        }
        if (empty($myproject)) {
            $this->db->order_by('ViewOrder', 'asc');
        }

        $this->db->limit(LIMIT_PROJECTS_DASHBOARD);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;
                $temp['Logo'] = "";
                if ($s['Logo'] != "") {
                    $temp['Logo'] = SITE_PATH . PROJECTS_LOGO . $s['Logo'];
                }
                $temp['Image'] = $this->get_project_image($s['ID']);
                $temp['Category'] = $this->get_project_category_by_id($s['CategoryID']);

                $result[] = $temp;
            }

        }

        return $result;
    }


    public function generate_qr($user)
    {
        $name = md5($user['ID'] . '-' . $user['Email']);
        if (!is_file('../' . QR_LOCATION . '/qr_' . $name . '.png')) {
            $this->load->library('qr');
            $codeContents = $name;
            $pngAbsoluteFilePath = '../' . QR_LOCATION . '/qr_' . $name . '.png';
            QRcode::png($codeContents, $pngAbsoluteFilePath, QR_ECLEVEL_H, 20, 0, 0);
        }

        $file = SITE_PATH . QR_LOCATION . 'qr_' . $name . '.png';

        return $file;
    }

    public function get_number_volunteer($project)
    {
        $nr = 0;
        if ($project['Type'] == 0) {
            $this->db->select('*');
            $this->db->from('Volunteer');
            $this->db->where('ProjectID', $project['ID']);
            $this->db->where('ActionID', 0);
            $this->db->group_by('UserID');
            $query = $this->db->get();
            $res = $query->result_array();
            if (count($res) > 0) {
                $nr = count($res);
            }
        }

        if ($project['Type'] == 1) {
            $this->db->select('*');
            $this->db->from('Volunteer');
            $this->db->where('ProjectID', $project['ID']);
            $this->db->group_by('UserID');
            $query = $this->db->get();
            $res = $query->result_array();
            if (count($res) > 0) {
                $nr = count($res);
            }
        }
        return $nr;
    }


    public function get_last_action_by_project($pid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('Date >=', date("Y-m-d"));
        $this->db->where('Privata', 0);
        $this->db->where('ProjectID', $pid);
        $this->db->order_by('ID', 'desc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;

    }


    public function get_project_description($project, $type = 0)
    {

        $description = "";

        $partner = $this->get_partner_by_id($project['PartnerID']);
        $volunteernr = $this->get_number_volunteer($project);
        $category = $this->get_project_category_by_id($project['CategoryID']);

        $description = '
        <span style="color:#999999">Initiator:</span>
        <span style="color:#222222">' . $partner . '</span><br/>

        <span style="color:#999999">Categorie:</span>
        <span style="color:#222222">' . $category . '</span>

        ';

        //daca sunt voluntari
        if ($volunteernr > 0) {
            $description .= '<br/>
            <span style="color:#999999">Activi:</span>
            <span style="color:#222222">' . $volunteernr . ' voluntari</span>';
        }

        if ($type == 0) {
            //puncte
            $description .= '<br/>
            <span style="color:#999999">Implicare sociala:</span>
            <span style="color:#222222">' . $project['PointsNo'] . ' pct</span> ';
        }
        if ($project['Type'] == 1) {
            $lastaction = $this->get_last_action_by_project($project['ID']);
            if (!empty($lastaction)) {
                $description .= '<br/>
                <span style="color:#999999">Urmatoarea actiune:</span>
                <span style="color:#222222">' . strftime("%d.%m", strtotime($lastaction['Date'])) . '</span>'; // %h %G
            }

        }

        return $description;
    }


    public function get_dashboard($user)
    {

        $dashboard = array();
        $k = 0;
        //0 = type title



        //qr code = 5
        /*$usr = $this->get_user_infos($user);
        if(!empty($usr)){
        //$usr
        $dashboard[$k]['ID']         = -1;
        $dashboard[$k]['Name']       = 'QR code';
        $dashboard[$k]['Description']= '';
        $dashboard[$k]['Logo']       = $code;
        $dashboard[$k]['Image']      = '';
        $dashboard[$k]['CreatedDate']= '';
        $dashboard[$k]['Category']   = '';
        $dashboard[$k]['Subtitle']   = '';
        $dashboard[$k]['Author']     = '';
        $dashboard[$k]['Type']       = 5;
        $dashboard[$k]['hasappointment']    = "";
        $dashboard[$k]['hasrequest']        = "";
        $dashboard[$k]['projecttype']       = "";
        $dashboard[$k]['iscontinue']        = "";
        $dashboard[$k]['project_implicat']      = "";
        $dashboard[$k]['action_implicat']       =  "";
        $k++;
        }
        */




        //nr puncte  =3
        $points = $this->get_dashboard_points($user);
        if (!empty($points)) {

            $code = "";
            $usr = $this->get_user_infos($user);
            if (!empty($usr)) {
                $code = $this->generate_qr($usr);
            }
            $msgp = '';
            if (!empty($points['Action'])) {
                $msgp = 'Ultimele ' . $points['Points'] . ' puncte obtinute pe ' . strftime("%d %h %G", strtotime($points['DATE'])) . ', ' . $points['Action'];
            }

            $dashboard[$k]['ID'] = $points['ID'];
            $dashboard[$k]['Name'] = $points['Totalpoints'];
            $dashboard[$k]['Description'] = $msgp;
            $dashboard[$k]['Logo'] = $code;
            $dashboard[$k]['Image'] = '';
            $dashboard[$k]['CreatedDate'] = strftime("%d %h %G", strtotime($points['DATE']));
            $dashboard[$k]['Category'] = 'puncte implicare';
            $dashboard[$k]['Subtitle'] = '';
            $dashboard[$k]['Author'] = '';
            $dashboard[$k]['Type'] = 4;
            $dashboard[$k]['hasappointment'] = "";
            $dashboard[$k]['hasrequest'] = "";
            $dashboard[$k]['projecttype'] = "";
            $dashboard[$k]['iscontinue'] = "";
            $dashboard[$k]['project_implicat'] = "";
            $dashboard[$k]['action_implicat'] = "";
            $k++;
        }


        if (empty($points)) {

            $code = "";
            $usr = $this->get_user_infos($user);
            if (!empty($usr)) {
                $code = $this->generate_qr($usr);
            }

            $dashboard[$k]['ID'] = 0;
            $dashboard[$k]['Name'] = 0;
            $dashboard[$k]['Description'] = '';
            $dashboard[$k]['Logo'] = $code;
            $dashboard[$k]['Image'] = '';
            $dashboard[$k]['CreatedDate'] = "";
            $dashboard[$k]['Category'] = 'puncte implicare';
            $dashboard[$k]['Subtitle'] = '';
            $dashboard[$k]['Author'] = '';
            $dashboard[$k]['Type'] = 4;
            $dashboard[$k]['hasappointment'] = "";
            $dashboard[$k]['hasrequest'] = "";
            $dashboard[$k]['projecttype'] = "";
            $dashboard[$k]['iscontinue'] = "";
            $dashboard[$k]['project_implicat'] = "";
            $dashboard[$k]['action_implicat'] = "";
            $k++;
        }



        $badges = $this->get_user_badge($user, LIMIT_BADGE_DASHBOARD);
        if (!empty($badges)) {


            //afisam titlu medalii
            $dashboard[$k]['ID'] = 0;
            $dashboard[$k]['Name'] = 'Medalii';
            $dashboard[$k]['Description'] = 'icon_badge';
            $dashboard[$k]['Logo'] = '';
            $dashboard[$k]['Image'] = '';
            $dashboard[$k]['CreatedDate'] = '';
            $dashboard[$k]['Category'] = '';
            $dashboard[$k]['Subtitle'] = '';
            $dashboard[$k]['Author'] = '';
            $dashboard[$k]['Type'] = 0;
            $dashboard[$k]['hasappointment'] = "";
            $dashboard[$k]['hasrequest'] = "";
            $dashboard[$k]['projecttype'] = "";
            $dashboard[$k]['iscontinue'] = "";
            $dashboard[$k]['project_implicat'] = "";
            $dashboard[$k]['action_implicat'] = "";
            $k++;


            foreach ($badges as $b) {


                //$badges
                $dashboard[$k]['ID'] = $b['id'];
                $dashboard[$k]['Name'] = $b['name'];
                $dashboard[$k]['Description'] = $b['notes'];
                $dashboard[$k]['Logo'] = $b['badgeIcon'];
                $dashboard[$k]['Image'] = '';
                $dashboard[$k]['CreatedDate'] = $b['regDate'];
                $dashboard[$k]['Category'] = $b['pointsNo'];
                $dashboard[$k]['Subtitle'] = $b['badgeId'];
                $dashboard[$k]['Author'] = '';
                $dashboard[$k]['Type'] = 6;
                $dashboard[$k]['hasappointment'] = "";
                $dashboard[$k]['hasrequest'] = "";
                $dashboard[$k]['projecttype'] = "";
                $dashboard[$k]['iscontinue'] = "";
                $dashboard[$k]['project_implicat'] = "";
                $dashboard[$k]['action_implicat'] = "";


                $k++;
            }
        }


        //projects = 1
        $projects = $this->get_dashboard_projects($user);
        if (!empty($projects)) {

            //afisam titlu proiecte
            $dashboard[$k]['ID'] = 0;
            $dashboard[$k]['Name'] = 'Proiecte';
            $dashboard[$k]['Description'] = 'icon_projects';
            $dashboard[$k]['Logo'] = '';
            $dashboard[$k]['Image'] = '';
            $dashboard[$k]['CreatedDate'] = '';
            $dashboard[$k]['Category'] = '';
            $dashboard[$k]['Subtitle'] = '';
            $dashboard[$k]['Author'] = '';
            $dashboard[$k]['Type'] = 0;
            $dashboard[$k]['hasappointment'] = "";
            $dashboard[$k]['hasrequest'] = "";
            $dashboard[$k]['projecttype'] = "";
            $dashboard[$k]['iscontinue'] = "";
            $dashboard[$k]['project_implicat'] = "";
            $dashboard[$k]['action_implicat'] = "";

            $k++;

            foreach ($projects as $s) {

                $descuse = strip_tags($s['Description']);
                $description = $descuse;


                $description = $this->get_project_description($s);


                $dashboard[$k]['ID'] = $s['ID'];
                $dashboard[$k]['Name'] = $s['Name'];
                $dashboard[$k]['Description'] = $description;
                $dashboard[$k]['Logo'] = $s['Logo'];
                $dashboard[$k]['Image'] = $s['Image'];
                $dashboard[$k]['CreatedDate'] = strftime("%d %h %G", strtotime($s['CreatedDate']));
                $dashboard[$k]['Category'] = $s['Category'];
                $dashboard[$k]['Type'] = 1;
                $dashboard[$k]['Author'] = "";
                $dashboard[$k]['Subtitle'] = $s['PointsNo'];
                $dashboard[$k]['hasappointment'] = $s['HasAppointment'];
                $dashboard[$k]['hasrequest'] = $s['HasVolunteerRequests'];
                $dashboard[$k]['projecttype'] = $s['Type'];
                $dashboard[$k]['iscontinue'] = $s['IsContinuous'];
                $dashboard[$k]['project_implicat'] = $this->is_user_is_implicat_inproject($user, $s['ID']);
                $dashboard[$k]['action_implicat'] = "";
                $k++;
            }
        }



        //actiuni = 2
        $actions = $this->get_dashboard_actions($user);
        if (!empty($actions)) {

            //afisam titlu actiuni
            $dashboard[$k]['ID'] = 0;
            $dashboard[$k]['Name'] = 'Actiuni';
            $dashboard[$k]['Description'] = 'icon_actions';
            $dashboard[$k]['Logo'] = '';
            $dashboard[$k]['Image'] = '';
            $dashboard[$k]['CreatedDate'] = '';
            $dashboard[$k]['Category'] = '';
            $dashboard[$k]['Type'] = 0;
            $dashboard[$k]['Subtitle'] = '';
            $dashboard[$k]['Author'] = '';
            $dashboard[$k]['hasappointment'] = "";
            $dashboard[$k]['hasrequest'] = "";
            $dashboard[$k]['projecttype'] = "";
            $dashboard[$k]['iscontinue'] = "";
            $dashboard[$k]['project_implicat'] = "";
            $dashboard[$k]['action_implicat'] = "";
            $k++;


            foreach ($actions as $s) {

                $descuse = strip_tags($s['Description']);
                $description = $descuse;

                if (strlen($descuse) > DESCRIPTION_SIZE) {
                    $description = substr($descuse, 0, DESCRIPTION_SIZE) . '...';
                }

                $county = $this->get_county_by_id($s['JudetID']);
                $city = $this->get_city_by_id($s['LocationID']);

                $dashboard[$k]['ID'] = $s['ID'];
                $dashboard[$k]['Name'] = $s['Name'];
                $dashboard[$k]['Description'] = $description;
                $dashboard[$k]['Logo'] = "";
                $dashboard[$k]['Image'] = $s['Image'];
                $dashboard[$k]['CreatedDate'] = strftime("%d %B", strtotime($s['Date']));
                $dashboard[$k]['Category'] = $s['Project'];
                $dashboard[$k]['Subtitle'] = $s['Partner'];
                $dashboard[$k]['Author'] = strftime("%G", strtotime($s['Date']));
                $dashboard[$k]['Type'] = 2;
                $dashboard[$k]['hasappointment'] = $city;
                $dashboard[$k]['hasrequest'] = $county;
                $dashboard[$k]['projecttype'] = "";
                $dashboard[$k]['iscontinue'] = "";
                $dashboard[$k]['project_implicat'] = "";
                $dashboard[$k]['action_implicat'] = $this->is_user_is_implicat_inaction($user, $s['ID']);
                $k++;
            }
        }



        //noutati = 3
        $news = $this->get_dashboard_news($user);
        if (!empty($news)) {

            //afisam titlu noutati
            $dashboard[$k]['ID'] = 0;
            $dashboard[$k]['Name'] = 'Noutati';
            $dashboard[$k]['Description'] = 'icon_news';
            $dashboard[$k]['Logo'] = '';
            $dashboard[$k]['Image'] = '';
            $dashboard[$k]['CreatedDate'] = '';
            $dashboard[$k]['Category'] = '';
            $dashboard[$k]['Subtitle'] = '';
            $dashboard[$k]['Author'] = '';
            $dashboard[$k]['Type'] = 0;
            $dashboard[$k]['hasappointment'] = "";
            $dashboard[$k]['hasrequest'] = "";
            $dashboard[$k]['projecttype'] = "";
            $dashboard[$k]['iscontinue'] = "";
            $dashboard[$k]['project_implicat'] = "";
            $dashboard[$k]['action_implicat'] = "";
            $k++;

            foreach ($news as $s) {

                $dashboard[$k]['ID'] = $s['ID'];
                $dashboard[$k]['Name'] = $s['Title'];
                $dashboard[$k]['Description'] = strip_tags($s['Excerpt']);
                $dashboard[$k]['Logo'] = "";
                $dashboard[$k]['Image'] = $s['MainImage'];
                $dashboard[$k]['CreatedDate'] = strftime("%d %h %G", strtotime($s['CreatedDate']));
                $dashboard[$k]['Category'] = $s['Project'];
                $dashboard[$k]['Subtitle'] = $s['SubTitle'];
                $dashboard[$k]['Author'] = $s['Author'];
                $dashboard[$k]['Type'] = 3;
                $dashboard[$k]['hasappointment'] = "";
                $dashboard[$k]['hasrequest'] = "";
                $dashboard[$k]['projecttype'] = "";
                $dashboard[$k]['iscontinue'] = "";
                $dashboard[$k]['project_implicat'] = "";
                $dashboard[$k]['action_implicat'] = "";
                $k++;
            }
        }


        return $dashboard;
    }

    //general*********************************
    public function get_news_by_id_array($newsid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('News');
        $this->db->where('ID', $newsid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }

    public function get_news_by_id($newsid)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('News');
        $this->db->where('ID', $newsid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Title'];

        }
        return $type;
    }


    public function get_edition_by_id_array($editionid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Edition');
        $this->db->where('ID', $editionid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }

    public function get_edition_by_id($editionid)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('Edition');
        $this->db->where('ID', $editionid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Name'];

        }
        return $type;
    }

    public function get_partner_by_id_array($partnerid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Partner');
        $this->db->where('ID', $partnerid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }

    public function get_partner_by_id($partnerid)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('Partner');
        $this->db->where('ID', $partnerid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Name'];

        }
        return $type;
    }

    public function get_city_by_id_array($cityid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Location');
        $this->db->where('ID', $cityid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }

    public function get_city_by_id($cityid)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('Location');
        $this->db->where('ID', $cityid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Name'];

        }
        return $type;
    }


    public function get_county_by_id_array($countyid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Judet');
        $this->db->where('ID', $countyid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }

    public function get_county_by_id($countyid)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('Judet');
        $this->db->where('ID', $countyid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Name'];

        }
        return $type;
    }


    public function get_project_by_id_array($projectid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Project');
        $this->db->where('ID', $projectid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];
        }
        return $result;
    }

    public function get_project_by_id($projectid)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('Project');
        $this->db->where('ID', $projectid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Name'];

        }
        return $type;
    }

    public function get_action_by_id_array_nodate($actionid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        //$this->db->where('Date >=', date("Y-m-d"));
        $this->db->where('Privata', 0);
        $this->db->where('ID', $actionid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }

    public function get_action_by_id_array_single($actionid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('Date >=', date("Y-m-d"));
        //$this->db->where('Privata',0);
        $this->db->where('ID', $actionid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }


    public function get_action_by_id_array($actionid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('Date >=', date("Y-m-d"));
        $this->db->where('Privata', 0);
        $this->db->where('ID', $actionid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }

    public function get_action_by_id($actionid)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('Action');
        $this->db->where('Date >=', date("Y-m-d"));
        $this->db->where('Privata', 0);
        $this->db->where('ID', $actionid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Name'];

        }
        return $type;
    }

    public function get_badge_by_id_array($id)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('ProjectBadge');
        $this->db->where('ID', $id);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }

    public function get_badge_by_id($id)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('ProjectBadge');
        $this->db->where('ID', $id);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Name'];

        }
        return $type;
    }

    public function get_partners_type_by_id_array($typeid)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('PartnerType');
        $this->db->where('ID', $typeid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0];

        }
        return $result;
    }

    public function get_partners_type_by_id($typeid)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('PartnerType');
        $this->db->where('ID', $typeid);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Name'];

        }
        return $type;
    }
    public function get_partners_type_by_code($typecode)
    {
        $type = "";
        $this->db->select('*');
        $this->db->from('PartnerType');
        $this->db->where('Code', $typecode);
        $this->db->order_by('ID', 'asc');
        $this->db->limit(1);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $type = $res[0]['Name'];

        }
        return $type;
    }

    public function rename_file($file)
    {
        if (!empty($file)) {
            $file = $this->utils_model->make_slug($file);
            return $file;
        }
        if (empty($file)) {
            return round(microtime(true));
        }

    }

    public function get_points_by_user($user)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('UserPoints');
        $this->db->where('UserID', $user);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res;
        }

        return $result;
    }
    public function get_total_points_by_user($user)
    {
        $result = array();
        $this->db->select('SUM(Points)');
        $this->db->from('UserPoints');
        $this->db->where('UserID', $user);
        //$this->db->order_by('ID','desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res[0]['SUM(Points)'] == null ? 0 : $res[0]['SUM(Points)'];
        }
        return $result;
    }


    public function get_actions_by_user($user)
    {
        $result = array();
        $this->db->select('*');
        $this->db->from('ActionUsers');
        $this->db->where('UserID', $user);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res;
        }

        return $result;
    }

    public function autorotate($image)
    {
        switch ($image->getImageOrientation()) {
            case Imagick::ORIENTATION_TOPLEFT:
                break;
            case Imagick::ORIENTATION_TOPRIGHT:
                $image->flopImage();
                break;
            case Imagick::ORIENTATION_BOTTOMRIGHT:
                $image->rotateImage("#000", 180);
                break;
            case Imagick::ORIENTATION_BOTTOMLEFT:
                $image->flopImage();
                $image->rotateImage("#000", 180);
                break;
            case Imagick::ORIENTATION_LEFTTOP:
                $image->flopImage();
                $image->rotateImage("#000", -90);
                break;
            case Imagick::ORIENTATION_RIGHTTOP:
                $image->rotateImage("#000", 90);
                break;
            case Imagick::ORIENTATION_RIGHTBOTTOM:
                $image->flopImage();
                $image->rotateImage("#000", 90);
                break;
            case Imagick::ORIENTATION_LEFTBOTTOM:
                $image->rotateImage("#000", -90);
                break;
            default: // Invalid orientation
                break;
        }
        $image->setImageOrientation(Imagick::ORIENTATION_TOPLEFT);
        return $image;
    }
    ///////////////////////////////////////////////////
    // FUNCTII DOAR PENTRU 'CURĂȚENIA DE PRIMĂVARĂ'  //
    ///////////////////////////////////////////////////

    public function get_cdp_register($email, $pass, $name, $telefon, $county, $city, $address = "", $data = "")
    {
        $result = '';
        $this->db->select('*');
        $this->db->from('User');
        $this->db->where('Email', trim($email));
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = 'Adresa de email mai este deja folosita.';
        }

        if (count($res) < 1) {

            if ($data == "") {
                //end

                $result = 1;
                $codact = $this->utils_model->generateCode();
                $insert = array(
                    'UserName' => "",
                    'Password' => trim($pass),
                    'Email' => trim($email),
                    'Name' => trim($name),
                    'Phone' => trim($telefon),
                    'Avatar' => "",
                    'JudetID' => trim($county),
                    'LocationID' => trim($city),
                    'Address' => trim($address),
                    'UserType' => "User",
                    'SmsCode' => "",
                    'ActivationCode' => $codact,
                    'Status' => "Active",

                );

                $this->db->insert('User', $insert);

                //send email wit account creation confirmation

                // $this->load->model('email_model');
                // $message='
                // Salut '.trim($name).',

                // <p>Bine ai venit pe '.ADMIN_NAME.'</p>

                // <p>Pentru a activa contul tau te rugam sa dai click pe link-ul de mai jos<br/>
                // <a href="'.FRONT_PATH.'activation/'.$codact.'">Activare cont</a>
                // </p>
                // <p>Dupa activare vei primi un sms pe telefonul tau pe care trebuie sa-l introduci in aplicatie.</p>

                // <p>Toate cele bune,<br/>
                // <a href="'.SITE_PATH.'">'.ADMIN_NAME.'</a></p>
                // ';

                // $this->email_model->sendEmail(trim($email), 'Cont creat '.ADMIN_NAME, $message );
            }


            if ($data != "") {

                //calculam varsta
                $date = $data;
                $curdate = date("Y-m-d");

                $earlier = new DateTime($date);
                $later = new DateTime($curdate);

                $diff = $later->diff($earlier);
                if ($diff->y < 16) {
                    $er = 1;
                    $result = 'Trebuie sa ai impliniti 16 ani';

                } else {

                    //end

                    $result = 1;
                    $codact = $this->utils_model->generateCode();
                    $insert = array(
                        'UserName' => "",
                        'Password' => trim($pass),
                        'Email' => trim($email),
                        'Name' => trim($name),
                        'Phone' => trim($telefon),
                        'Avatar' => "",
                        'JudetID' => trim($county),
                        'LocationID' => trim($city),
                        'Address' => trim($address),
                        'BirthDate' => trim($data),
                        'UserType' => "User",
                        'SmsCode' => "",
                        'ActivationCode' => $codact,
                        'Status' => "Active",

                    );

                    $this->db->insert('User', $insert);

                    //send email wit account creation confirmation

                    // $this->load->model('email_model');
                    // $message='
                    // Salut '.trim($name).',

                    // <p>Bine ai venit pe '.ADMIN_NAME.'</p>

                    // <p>Pentru a activa contul tau te rugam sa dai click pe link-ul de mai jos<br/>
                    // <a href="'.FRONT_PATH.'activation/'.$codact.'">Activare cont</a>
                    // </p>
                    // <p>Dupa activare vei primi un sms pe telefonul tau pe care trebuie sa-l introduci in aplicatie.</p>

                    // <p>Toate cele bune,<br/>
                    // <a href="'.SITE_PATH.'">'.ADMIN_NAME.'</a></p>
                    // ';

                    // $this->email_model->sendEmail(trim($email), 'Cont creat '.ADMIN_NAME, $message );
                }
            }


        }

        return $result;
    }

    // salvare actiune


    // insert in 'action' TABLE
    public function post_cdp_new_action($latitudine = NULL, $longitudine = NULL, $descriere = NULL, $county = NULL, $city = NULL, $user_id = NULL, $photos_name = NULL, $teren = NULL, $acces = NULL, $murdar = NULL)
    {
        // insert in 'action' TABLE
        $insert = array(

            'JudetID' => trim($county),
            'LocationID' => trim($city),
            'UserID' => trim($user_id),
            'Longitude' => trim($longitudine),
            'Latitude' => trim($latitudine),
            'Description' => trim($descriere),
            'Status' => "InActive",
            'ProjectID' => 10,
            'Date' => date("Y-m-d"),
            'Number' => 50,
            'Name' => 'Curatenie la ' . $city,
            'EditionID' => 19,

        );
        $this->db->insert('Action', $insert);
        $action_id = $this->db->insert_id();

        // insert in 'actionimage' TABLE

        $imagesName = explode("&", $photos_name); // name1.jpg&name2.jpg&name3.jpg...

        foreach ($imagesName as $item) {
            $insert = array(
                'ActionID' => $action_id,
                'Image' => trim($item),
            );
            $this->db->insert('ActionImage', $insert);
        }

        // insert in 'actiondata' TABLE

        $insert = array(

            'ActionID' => $action_id,
            'Teren' => trim($teren),
            'Acces' => trim($acces),
            'Murdar' => trim($murdar),

        );
        $this->db->insert('actiondata', $insert);

        $insert = array(

            'UserID' => trim($user_id),
            'EditionID' => 19,
            'JudetID' => trim($county),
            'LocalitateId' => trim($city),
            'ActionID' => $action_id,

        );
        $this->db->insert('CoordinatorJudet', $insert);

        //send email with action creation confirmation

        // $this->load->model('email_model');
        // $message='
        // Salut '.trim($name).',

        // <p>Bine ai venit pe '.ADMIN_NAME.'</p>

        // <p>Pentru a activa contul tau te rugam sa dai click pe link-ul de mai jos<br/>
        // <a href="'.FRONT_PATH.'activation/'.$codact.'">Activare cont</a>
        // </p>
        // <p>Dupa activare vei primi un sms pe telefonul tau pe care trebuie sa-l introduci in aplicatie.</p>

        // <p>Toate cele bune,<br/>
        // <a href="'.SITE_PATH.'">'.ADMIN_NAME.'</a></p>
        // ';

        // $this->email_model->sendEmail(trim($email), 'Cont creat '.ADMIN_NAME, $message );

    }



    //////////////////////////////////////
    //              START               //
    //////////////////////////////////////
    // Beta Action_implic with referral //
    //////////////////////////////////////

    public function save_action_implic_referral($user, $action, $project, $referral = "")
    {
        $userinfos = $this->get_user_infos($user);
        $insert = array(
            'UserID' => $user,
            'Name' => $userinfos['Name'],
            'Email' => $userinfos['Email'],
            'Phone' => $userinfos['Phone'],
            'Address' => $userinfos['Address'],
            'ActionID' => $action,
            'JudetID' => $userinfos['JudetID'],
            'LocationID' => $userinfos['LocationID'],
            'ProjectID' => $project,
            'RegDate' => date("Y-m-d H:i:s")
        );
        $this->db->insert('Volunteer', $insert);

        $nrxy = 1;
        //start rteferral***************
        if ($referral != "") {
            $exist_code = $this->get_referral_user_by_code_action($referral, $action);
            $project_info = $this->get_action_by_id_array($action);

            if (!empty($exist_code) && !empty($project_info)) {

                $userinfosext = $this->get_user_infos(trim($exist_code['UserID']));

                if (!empty($userinfosext)) {
                    //dam puncte la $exist_code['UserID']

                    //get point nr
                    $points = 0;
                    $this->db->select('*');
                    $this->db->from('Settings');
                    $this->db->where('Alias', 'nr_puncte_referral');
                    $this->db->order_by('ID', 'desc');
                    $query = $this->db->get();
                    $resb = $query->result_array();
                    if (count($resb) > 0) {
                        $points = $resb[0]['Value'];
                    }

                    if ($points > 0) {

                        $insert = array(
                            'Email' => $userinfosext['Email'],
                            'UserID' => $exist_code['UserID'],
                            'Points' => $points,
                            'Action' => $project_info['Name'],
                            'IDAction' => $action,
                            'Comments' => "din Android introducere cod referal " . $referral . " de catre " . $userinfos['Name'] . " - " . $userinfos['Email'] . " pe " . date("Y-m-d H:i:s"),
                            'DATE' => date("Y-m-d H:i:s")
                        );

                        $this->db->insert('UserPoints', $insert);
                        $nrxy = 2;
                    }
                }

            }
        }

        echo 1;
    }

    //start referral************
    public function get_referral_user_by_code_action($code, $action)
    {
        //verificam daca are cod pe acel proiect, daca are il afisam daca nu generam altul
        $referral = array();
        $this->db->select('*');
        $this->db->from('ReferralApp');
        $this->db->where('LOWER(`Code`)', trim(strtolower($code)));
        $this->db->where('ActionID', trim($action)); // !!!!!!!!!!!!!!!!!!!!!!!!!! Add ActionID in 'ReferralApp'
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) > 0) {
            $referral = $res[0];
        }

        return $referral;
    }

    public function get_referral_code_action($user, $action)
    {
        //verificam daca are cod pe actiune, daca are il afisam daca nu generam altul
        $referral = array();
        $this->db->select('*');
        $this->db->from('ReferralApp');
        $this->db->where('UserID', $user);
        $this->db->where('ActionID', $action); // // !!!!!!!!!!!!!!!!!!!!!!!!!! Add ActionID in 'ReferralApp'
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) > 0) {
            $referral = $res;
        } else {

            //generate
            $code = $this->utils_model->generateCode(6);

            //insert
            $insert = array(
                'UserID' => $user,
                'Code' => $code,
                'Date' => date("Y-m-d H:i:s"),
                'ActionID' => $action,
            );

            $this->db->insert('ReferralApp', $insert);
            $insertid = $this->db->insert_id();

            //get
            $this->db->select('*');
            $this->db->from('ReferralApp');
            $this->db->where('ID', $insertid);
            $query = $this->db->get();
            $resx = $query->result_array();

            if (count($resx) > 0) {
                $referral = $resx;
            }

        }

        return $referral;
    }

    //////////////////////////////////////
    //              END                 //
    //////////////////////////////////////
    // Beta Action_implic with referral //
    //////////////////////////////////////
    // mesaj la coordonator actiune

    public function get_contact_coordonator($email_coordonator, $email, $name, $telefon, $message)
    {

        $result = 1;

        //send email

        $this->load->model('email_model');
        $message = '
        Salut,<br/>

        Ai primit un mesaj nou din Curățenia de primăvară de la:,<br/> <br/>

        Nume si prenume: ' . trim($name) . '<br>
        Email: ' . trim($email) . '<br>
        Telefon: ' . trim($telefon) . '<br>
        Mesaj: ' . trim($message) . '<br>
        Date:  ' . strftime("%d %h %G", strtotime(date("Y-m-d H:i:s"))) . '<br>

        <p>Toate cele bune,<br/>
        <a href="' . SITE_PATH . '">' . ADMIN_NAME . '</a></p>
        ';

        $this->email_model->sendEmail(trim($email_coordonator), 'Mesaj Curățenia de primăvară ' . ADMIN_NAME, $message);

        return $result;
    }

    // numar de voluntari la actiune

    public function get_number_volunteer_action($project, $action)
    {
        $nr = 0;

        $this->db->select('*');
        $this->db->from('Volunteer');
        $this->db->where('ProjectID', $project);
        $this->db->where('ActionID', $action);
        $this->db->group_by('UserID');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $nr = count($res);
        }

        return $nr;
    }

    public function get_photo_list($actionid)
    {
        $temp = array();
        $nr = 0;
        $this->db->select('*');
        $this->db->from('ActionImage');
        $this->db->where('ActionID', $actionid);
        $this->db->order_by('ID', 'asc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            foreach ($res as $s) {
                $temp[$nr]['name'] = $s['Image'];
                $nr = $nr + 1;
            }
        } else {
            return 0;
        }
        $result = json_encode($temp);
        return $result;
    }

    //////////////////////////////////////
    //        eco.Track WEB             //
    //////////////////////////////////////

    public function post_etw_save_stats($time, $foot, $bus, $train, $bicycle, $user, $city)
    {
        $insert = array(
            'Time' => date('Y-m-d'),
            'Distance_Foot' => trim($foot),
            'Distance_Bus' => $bus,
            'Distance_Train' => $train,
            'Distance_Bicycle' => $bicycle,
            'Total_Utilizatori' => $user,
            'Total_Orase' => $city,
        );
        $this->db->insert('ecotrackstatistics', $insert);
        return true;
    }

    public function get_etw_stats()
    {
        $temp = array();
        $nr = 0;
        $this->db->select('*');
        $this->db->from('ecotrackstatistics');
        $this->db->order_by('ID', 'desc');
        $this->db->limit(7);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            foreach ($res as $s) {
                $temp[$nr]['Time'] = $s['Time'];
                $temp[$nr]['Distance_Foot'] = $s['Distance_Foot'];
                $temp[$nr]['Distance_Bus'] = $s['Distance_Bus'];
                $temp[$nr]['Distance_Train'] = $s['Distance_Train'];
                $temp[$nr]['Distance_Bicycle'] = $s['Distance_Bicycle'];
                $temp[$nr]['Total_Utilizatori'] = $s['Total_Utilizatori'];
                $temp[$nr]['Total_Orase'] = $s['Total_Orase'];
                $nr = $nr + 1;
            }
        }
        $result = json_encode($temp);
        return $result;
    }

    public function post_etw_save_scoreboard($scoreboard)
    {
        $this->db->truncate('ecotrackusers');
        $data = json_decode($scoreboard, true);
        if (count($data) > 0) {
            foreach ($data as $s) {
                $insert = array(
                    'ID_Firebase' => $s['ID_Firebase'],
                    'Nume' => $s['Nume'],
                    'Puncte' => $s['Puncte']
                );
                $this->db->insert('ecotrackusers', $insert);
            }
        }
    }

    public function get_etw_scoreboard()
    {
        $temp = array();
        $nr = 0;
        $this->db->select('*');
        $this->db->from('ecotrackusers');
        $this->db->order_by('Puncte', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            foreach ($res as $s) {
                $temp[$nr]['Nume'] = $s['Nume'];
                $temp[$nr]['Puncte'] = $s['Puncte'];
                $temp[$nr]['ID_Firebase'] = $s['ID_Firebase'];
                $nr = $nr + 1;
            }
        }
        $result = json_encode($temp);
        return $result;
    }


    public function post_etw_save_company($phone, $name, $email, $representative, $observation)
    {
        $insert = array(
            'Time' => date('Y-m-d'),
            'Phone' => trim($phone),
            'Name' => $name,
            'Email' => $email,
            'Representative' => $representative,
            'Observation' => $observation,
        );
        $this->db->insert('ecotrackcompanies', $insert);
        return true;
    }

    public function get_etw_stats_total()
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('ecotrackstatistics');
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();

        $temp['Distance_Foot'] = 0;
        $temp['Distance_Bus'] = 0;
        $temp['Distance_Train'] = 0;
        $temp['Distance_Bicycle'] = 0;
        $temp['Total_Utilizatori'] = 0;
        $temp['Total_Orase'] = 8;

        if (count($res) > 0) {
            foreach ($res as $s) {
                $temp['Distance_Foot'] = $temp['Distance_Foot'] + $s['Distance_Foot'];
                $temp['Distance_Bus'] = $temp['Distance_Bus'] + $s['Distance_Bus'];
                $temp['Distance_Train'] = $temp['Distance_Train'] + $s['Distance_Train'];
                $temp['Distance_Bicycle'] = $temp['Distance_Bicycle'] + $s['Distance_Bicycle'];
                $temp['Total_Utilizatori'] = $temp['Total_Utilizatori'] + $s['Total_Utilizatori'];
            }
        }
        $result = json_encode($temp);
        return $result;
    }

    public function get_etw_stats_total_user($id)
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('ecotrackusersdatahistory');
        $this->db->where('ID_User', $id);
        $this->db->order_by('ID', 'desc');
        $query = $this->db->get();
        $res = $query->result_array();
        $nr = 0;

        $temp['Distance_Foot'] = 0;
        $temp['Distance_Bus'] = 0;
        $temp['Distance_Train'] = 0;
        $temp['Distance_Bicycle'] = 0;

        if (count($res) > 0) {
            foreach ($res as $s) {
                $temp['Distance_Foot'] = $temp['Distance_Foot'] + $s['Distance_Foot'];
                $temp['Distance_Bus'] = $temp['Distance_Bus'] + $s['Distance_Bus'];
                $temp['Distance_Train'] = $temp['Distance_Train'] + $s['Distance_Train'];
                $temp['Distance_Bicycle'] = $temp['Distance_Bicycle'] + $s['Distance_Bicycle'];
                if ($nr < 7) {
                    $temp['stats'][$nr]['Time'] = $s['Time'];
                    $temp['stats'][$nr]['Distance_Foot'] = $s['Distance_Foot'];
                    $temp['stats'][$nr]['Distance_Bus'] = $s['Distance_Bus'];
                    $temp['stats'][$nr]['Distance_Train'] = $s['Distance_Train'];
                    $temp['stats'][$nr]['Distance_Bicycle'] = $s['Distance_Bicycle'];
                    $nr = $nr + 1;
                }
            }
        }

        $temp['Total_Activitati'] = 0;
        $temp['posts'] = 0;
        $temp['medals'] = 0;

        $result = json_encode($temp);
        return $result;
    }

    public function get_subaction($id)
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('Subactions');
        $this->db->where('ID_Actiune', $id);
        $this->db->order_by('Time_Start');
        $query = $this->db->get();
        $res = $query->result_array();
        $nr = 0;

        if (count($res) > 0) {
            foreach ($res as $s) {
                $temp[$nr]['ID'] = $s['ID'];
                $temp[$nr]['Time_Start'] = $s['Time_Start'];
                $temp[$nr]['Time_End'] = $s['Time_End'];
                $temp[$nr]['Descriere'] = $s['Descriere'];
                $nr = $nr + 1;
            }
        }

        $result = json_encode($temp);
        return $result;
    }

    public function post_etw_save_subaction_data($actiune, $subactiune, $user, $path)
    {
        $insert = array(
            'ID_Actiune' => $actiune,
            'ID_Subactiune' => $subactiune,
            'ID_User' => $user,
            'Path' => trim($path),
        );
        $this->db->insert('SubactionsData', $insert);
        return true;
    }

    public function get_subaction_status($subactiune, $user)
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('SubactionsData');
        $this->db->where('ID_Subactiune', $subactiune);
        $this->db->where('ID_User', $user);
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) > 0) {
            $temp['status'] = 'true';
        } else {
            $temp['status'] = 'false';
        }

        $result = json_encode($temp);
        return $result;
    }

    public function get_user_medals($user)
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('ecotrackusermedals');
        $this->db->join('ecotrackmedals', 'ecotrackmedals.ID = ecotrackusermedals.ID_Medalie');
        $this->db->where('ID_User', $user);
        $query = $this->db->get();
        $res = $query->result_array();

        $result = json_encode($res);
        return $result;
    }


    public function post_etw_save_user_data($data)
    {
        $data = json_decode($data, true);
        if (count($data) > 0) {
            foreach ($data as $s) {
                $ymd = DateTime::createFromFormat('d-m-Y', '1-' . $s['date'])->format('Y-m-d');
                $insert = array(
                    'ID_User' => $s['id'],
                    'Time' => $ymd,
                    'Distance_Foot' => $s['onFoot'],
                    'Distance_Bus' => $s['onBus'],
                    'Distance_Train' => $s['onTrain'],
                    'Distance_Bicycle' => $s['onBicycle'],
                );
                $this->db->insert('ecotrackusersdatahistory', $insert);
            }
        }
    }

    public function post_etw_save_user_team($user, $team)
    {

        // check if team id exists
        $this->db->select('*');
        $this->db->from('ecotrackteams');
        $this->db->where('ID', $team);
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) > 0) {
            // if exists update/add team user data
            $insert = array(
                'ID_User' => $user,
                'ID_Team' => $team,
            );
            $this->db->replace('ecotrackuserteam', $insert);
        }
    }

    // WIP

    public function get_team_users_id($team)
    {
        $temp = array();
        $nr = 0;
        // get users id
        $this->db->select('*');
        $this->db->from('ecotrackuserteam');
        $this->db->where('ID_Team', $team);
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) > 0) {
            foreach ($res as $s) {
                // get specific user data
                // id
                $temp[$nr]['ID'] = $s['ID_User'];

                //                    // CO2
//                    $temp[$nr]['CO2']        =0;
//                    $this->db->select('*');
//                    $this->db->from('ecotrackusersdatahistory');
//                    $this->db->where('ID_User', $s['ID_User']);
//                    $query = $this->db->get();
//                    $resUser = $query->result_array();
//
//                    $temp[$nr]['foot']      =0;
//                    $temp[$nr]['bus']       =0;
//                    $temp[$nr]['train']     =0;
//                    $temp[$nr]['bicycle']   =0;
//
//                    if(count($resUser)>0)
//                    {
//                        foreach($resUser as $ss){
//                            $temp[$nr]['foot']      =$temp[$nr]['foot'] + ;
//                            $temp[$nr]['bus']       =temp[$nr]['bus'] +;
//                            $temp[$nr]['train']     =$temp[$nr]['train'] + ;
//                            $temp[$nr]['bicycle']   =$temp[$nr]['bicycle'] + ;
//                        }
//                    }
//
//                    // posts
//                    $temp[$nr]['posts']      =0;
//                    // medals
//                    $temp[$nr]['medals']     =0;
//                    // activities
//                    $temp[$nr]['activities'] =0;
                $nr = $nr + 1;
            }
        }

        $result = json_encode($temp);
        return $result;
    }

    public function get_team_users_paginated($team, $page = 1, $perPage = 7, $searchTerm = "")
    {
        $ress = $this->db->query('
            SELECT 
            (
                SELECT 
                    SUM(ecotrackusersdatahistory.Distance_Foot) * 0.00024 +
                    SUM(ecotrackusersdatahistory.Distance_Bus) * 0.00018 +
                    SUM(ecotrackusersdatahistory.Distance_Bicycle) * 0.00022
                 AS "CO2_Salvat"
                FROM ecotrackusersdatahistory
                WHERE ecotrackusersdatahistory.ID_User = User.ID
                GROUP BY User.ID
            ) as "CO2_Salvat",
            User.Name,
            User.ID
            FROM User 
            INNER JOIN ecotrackuserteam ON User.ID = ecotrackuserteam.ID_User
            INNER JOIN ecotrackusersdatahistory ON User.ID = ecotrackusersdatahistory.ID_User
            WHERE ecotrackuserteam.ID_User IN (
                SELECT User.ID
                FROM User
                INNER JOIN ecotrackuserteam ON ecotrackuserteam.ID_User = User.ID
                WHERE ecotrackuserteam.ID_Team = ' . $team . '
            ) AND ecotrackuserteam.ID_Team = ' . $team . ' AND User.Name LIKE "%' . $searchTerm . '%"
            GROUP BY User.ID
            ORDER BY CO2_Salvat DESC
            LIMIT ' . $perPage . '
            OFFSET ' . ($page - 1) * $perPage);

        $res = $ress->result_array();

        foreach ($res as $key => $r) {
            $res[$key]["Total_Activitati"] = 0;
            $res[$key]["Medalii_Primite"] = 0;
            $res[$key]["Postari_scrise"] = 0;
        }

        return json_encode($res);
    }

    public function get_etw_team_stats_total($team)
    {
        $temp = array();
        $nr = 0;
        // get users id
        $this->db->select('*');
        $this->db->from('ecotrackuserteam');
        $this->db->where('ID_Team', $team);
        $query = $this->db->get();
        $res = $query->result_array();

        $temp['Distance_Foot'] = 0;
        $temp['Distance_Bus'] = 0;
        $temp['Distance_Train'] = 0;
        $temp['Distance_Bicycle'] = 0;
        $temp['Total_Activities'] = 0;
        $temp['Top'] = 0;

        if (count($res) > 0) {
            foreach ($res as $s) {

                $this->db->select('*');
                $this->db->from('ecotrackusersdatahistory');
                $this->db->where('ID_User', $s['ID_User']);
                $query = $this->db->get();
                $res2 = $query->result_array();

                foreach ($res2 as $s2) {

                    $temp['Distance_Foot'] = $temp['Distance_Foot'] + $s2['Distance_Foot'];
                    $temp['Distance_Bus'] = $temp['Distance_Bus'] + $s2['Distance_Bus'];
                    $temp['Distance_Train'] = $temp['Distance_Train'] + $s2['Distance_Train'];
                    $temp['Distance_Bicycle'] = $temp['Distance_Bicycle'] + $s2['Distance_Bicycle'];

                }
            }
        }
        $result = json_encode($temp);
        return $result;
    }

    public function get_activities($for)
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('ecotrackactivities');
        $this->db->where('Made_For', $for);
        $this->db->where('Time_Start <=', date("Y-m-d"));
        $this->db->where('Time_End >=', date("Y-m-d"));

        $query = $this->db->get();
        $res = $query->result_array();

        $result = json_encode($res);
        return $result;
    }

    public function get_all_activities()
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('ecotrackactivities');
        $this->db->where('Time_Start <=', date("Y-m-d"));
        $this->db->where('Time_End >=', date("Y-m-d"));

        $query = $this->db->get();
        $res = $query->result_array();

        $result = json_encode($res);
        return $result;
    }

    public function post_user_activity($user, $activity)
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('ecotrackuseractivities');
        $this->db->where('ID_User', $user);
        $this->db->where('ID_Activitate', $activity);

        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) == 0) {
            $insert = array(
                'ID_User' => $user,
                'ID_Activitate' => $activity,
                'Status' => 0,
            );
            $this->db->insert('ecotrackuseractivities', $insert);
        }

        $result = json_encode($res);
        return $result;
    }

    public function get_activity_status($activity, $user)
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('Volunteer');
        $this->db->where('ActionID', $activity);
        $this->db->where('UserID', $user);
        $query = $this->db->get();
        $res = $query->result_array();

        if (count($res) > 0) {
            $temp['status'] = 'true';
        } else {
            $temp['status'] = 'false';
        }

        $result = json_encode($temp);
        return $result;
    }

    public function post_activity($name, $type, $time_start, $time_end, $descriere, $distance, $activity, $points, $made_for)
    {
        $insert = array(
            "Name" => $name,
            "Type" => $type,
            "Time_Start" => $time_start,
            "Time_End" => $time_end,
            "Descriere" => $descriere,
            "Distance" => $distance,
            "Activity" => $activity,
            "Points" => $points,
            "Made_For" => $made_for,
        );
        $this->db->insert('ecotrackactivities', $insert);
        return true;
    }




    public function get_category_activities($category)
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('ecotrackactivities');
        $this->db->where('Category', $category);
        $this->db->where('Made_For', 0);
        $this->db->where('Type', 2);
        $this->db->where('Time_Start <=', date("Y-m-d"));
        $this->db->where('Time_End >=', date("Y-m-d"));

        $query = $this->db->get();
        $res = $query->result_array();

        $result = json_encode($res);
        return $result;
    }

    public function get_type_activities($type)
    {
        $temp = array();
        $this->db->select('*');
        $this->db->from('ecotrackactivities');
        $this->db->where('Type', $type);
        $this->db->where('Made_For', 0);
        $this->db->where('Time_Start <=', date("Y-m-d"));
        $this->db->where('Time_End >=', date("Y-m-d"));

        $query = $this->db->get();
        $res = $query->result_array();

        $result = json_encode($res);
        return $result;
    }

    //////////////////////////////////////

    public function add_points_to_user($email, $userID, $points, $action, $actionID, $project, $comment = false, $type = false)
    {
        if (empty($comment)) {
            $comment = 'Comanda/Sondaj MallTaranesc';
        }
        $column = 'Points';
        if (!empty($type)) {
            if ($type == 1) {
                $column = 'Points';
            }
            if ($type == 2) {
                $column = 'CO2';
            }
        }
        $params = ['Email' => $email, 'UserID' => $userID, 'Points' => $points, 'Action' => $action, 'IDAction' => $actionID, 'ProjectID' => $project, 'Comments' => $comment, 'Tip' => $type];
        $this->db->insert('UserPoints', $params);
        $pointsQ = $column . '+' . $points;
        echo $pointsQ;
        $this->db->where('ID', $userID)
            ->set($column, $pointsQ, FALSE)
            ->update('User');
        $str = $this->db->last_query();
        echo 'Puncte adaugate';
    }

    public function delete_points_from_user($email, $userID, $points, $action, $actionID, $project, $comment = false, $type = false)
    {
        if (empty($comment)) {
            $comment = 'Comanda/Sondaj MallTaranesc';
        }
        $column = 'Points';
        if (!empty($type)) {
            if ($type == 1) {
                $column = 'Points';
            }
            if ($type == 2) {
                $column = 'CO2';
            }
        }
        $val = -$points;
        $params = ['Email' => $email, 'UserID' => $userID, 'Points' => $val, 'Action' => $action, 'IDAction' => $actionID, 'ProjectID' => $project, 'Comments' => $comment, 'Tip' => $type];
        $this->db->insert('UserPoints', $params);
        $pointsQ = $column . '-' . $points;
        echo $pointsQ;
        $this->db->where('ID', $userID)
            ->set($column, $pointsQ, FALSE)
            ->update('User');
        $str = $this->db->last_query();
        echo 'Puncte sterse';
    }

    public function volunteerId($action, $notification_type = null)
    {
        $this->db->select('Volunteer.UserID, Volunteer.SentDiploma');
        $this->db->from('Volunteer');
        $this->db->where('Volunteer.ActionID', $action);
        //$this->db->join('ActionNotification', 'ActionNotification.ActionID=Volunteer.ActionID AND ActionNotification.UserID=Volunteer.UserID', 'left');
        /*if($notification_type != null){
        $this->db->where('ActionNotification.'.$notification_type. ' IS NULL');
        }*/

        $query = $this->db->get();

        $res = $query->result_array();
        if (count($res) > 0) {
            return $res;
        }
        return null;
    }
    public function check_diploma_sent($user, $action)
    {
        $this->db->select('ParticipationValidated');
        $this->db->from('Volunteer');
        $this->db->where('ActionID', $action);
        $this->db->where('UserID', $user);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            return $res[0]['ParticipationValidated'] != 1;
        }
    }

    public function update_action_notification($userID, $actionID, $updateType)
    {
        //die($userID);
        $this->db->from('ActionNotification');
        $this->db->where('UserID', $userID);
        $this->db->where('ActionID', $actionID);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $update = array(
                $updateType => date("Y-m-d H:i:s")
            );

            $this->db->where('UserID', $userID);
            $this->db->where('ActionID', $actionID);
            $this->db->update('ActionNotification', $update);
            return true;
        } else {
            $insert = array(
                'UserID' => $userID,
                'ActionID' => $actionID,
                $updateType => date("Y-m-d H:i:s"),
            );

            $this->db->insert('ActionNotification', $insert);
            $insertid = $this->db->insert_id();
            return;
        }


        /*if($updateType == 'before_validation'){
        $insert=array(
        'UserID'    =>$userID,
        'ActionID'      =>$actionID,
        $updateType      =>date("Y-m-d H:i:s"),
        );
        $this->db->insert('ActionNotification', $insert);
        $insertid = $this->db->insert_id();
        }
        else{
        $update=array(
        $updateType   => date("Y-m-d H:i:s")
        
        );
        $this->db->where('UserID', $userID);
        $this->db->where('ActionID', $actionID);
        $this->db->update('ActionNotification', $update);
        }*/
    }
    public function get_notification_action($userID, $actionID)
    {
        $this->db->select('*');
        $this->db->from('ActionNotification');
        $this->db->where('ActionID', $actionID);
        $this->db->where('UserID', $userID);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            return $res[0];
        }
    }

    public function activity_log($userID, $limit = null, $offset = null, $thisMonth = 0)
    {
        $this->db->select('Volunteer.*, Action.Date, Action.Points');
        $this->db->from('Volunteer');
        $this->db->join('Action', 'Action.ID=Volunteer.ActionID', 'left');
        $this->db->where('Volunteer.UserID', $userID);
        $this->db->where('ParticipationValidated', 1);
        $this->db->where('Action.Points >', 0);

        if ($thisMonth > 0) {
            $this->db->where('Action.Date>=', date('Y-m-01'));
        } else {
            $this->db->where('Action.Date<', date('Y-m-01'));
        }

        /* if($limit != null){
        $this->db->limit($limit);
        }*/
        /*if($offset != null){
        $this->db->offset($offset);
        }*/
        $this->db->order_by('Action.Date', 'desc');

        $query = $this->db->get();
        $res = $query->result_array();

        $temp = [];
        foreach ($res as $s) {
            $t = $s;
            $t['action'] = $this->get_action_by_id($s['ActionID']);
            $temp[] = $t;
        }
        return $temp;
    }

    public function get_fcm_tokens($users)
    {
        $this->db->select("ID,Fcm_token");
        $this->db->from('User');
        $this->db->where_in('ID', $users);
        $query = $this->db->get();
        $res = $query->result_array();
        $temp = [];
        if (count($res) > 0) {
            foreach ($res as $s) {
                if ($s['Fcm_token'] == null)
                    continue;
                $temp[$s['ID']] = $s['Fcm_token'];
            }
        }
        return $temp;
    }

    public function voluntary_actions_involved_count($userid)
    {
        $this->db->select("count(*)");
        $this->db->from('Volunteer');
        $this->db->where('UserID', $userid);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0)
            return array_values($res[0])[0];
        return 0;
    }

    public function voluntary_actions_involved($userid)
    {
        $this->db->select("*");
        $this->db->from('Volunteer');
        $this->db->where('UserID', $userid);
        $query = $this->db->get();
        $res = $query->result_array();

        return $res;
    }

    public function upload_avatar($user)
    {
        $file = "avatar";
        if (isset($_FILES[$file]['name'])) {
            $target_path = '../' . AVATAR_IMAGES;
            $temp = explode(".", $_FILES[$file]["name"]);
            $newfilename = $this->rename_file($temp[0]) . '.' . end($temp);
            $target_path = $target_path . $newfilename;
            try {
                if (!move_uploaded_file($_FILES[$file]['tmp_name'], $target_path)) {
                    $results = "Server problem";
                }

                $ext = (new SplFileInfo($target_path))->getExtension();

                if ($ext == "png" || $ext == "jpg" || $ext == "jpeg") {
                    /*$img = new Imagick($target_path);
                    $this->autorotate($img);
                    $img->writeImage($target_path);
                    $this->load->library("image_moo");
                    $this->image_moo->load($target_path)
                    ->resize_crop(300,300)
                    ->save('../'.AVATAR_IMAGES.$newfilename,$overwrite=TRUE);*/
                }

                //save to db $newfilename
                $update_ph = array(
                    'Avatar' => $newfilename,
                );
                $this->db->where('ID', $user);
                $this->db->update('User', $update_ph);
                $results = 1;
            } catch (Exception $e) {
                // Exception occurred. Make error flag true
                $results = "No file selected";
            }
        } else {
            // File parameter is missing
            $results = "No file selected";
        }
        return $results;
    }

    public function delete_user($userID)
    {
        if (empty($userID)) {
            return ['failed' => 'Eroare'];
            die('Este necesar ID-ul utilizatorului');
        }
        $this->db->where('ID', $userID);
        $this->db->delete('User');

        $this->db->where('UserID', $userID);
        $this->db->delete('Volunteer');

        $this->db->where('UserID', $userID);
        $this->db->delete('UserPoints');

        $this->db->where('UserID', $userID);
        $this->db->delete('ActionNotification');
        return ['success' => 'Date sterse cu succes'];
    }

    public function syncVA($user, $actionid, $validations)
    {
        $arr = [];
        foreach ($validations as $validation) {
            $temp = $validation;
            $temp['UserID'] = $user;
            $temp['ActionID'] = $actionid;
            $arr[] = $temp;
        }
        $res = $this->db->insert_batch('ActionValidationPoints', $arr);
        return $res;
    }

    public function rawSql($sql)
    {
        $query = $this->db->query($sql);
        $res = $query->result_array();
        $arr = [];
        foreach ($res as $key => $r) {
            $arr[] = $r;
        }
        return $arr;
    }

    public function syncVAPoints($vapoints)
    {
        $this->db->trans_start();
        $res = null;
        $vapoints = json_decode($vapoints, true);
        //$sql = $this->insert_batch_string('ActionValidationPoints',$vapoints, true);
        //$r = $this->db->query($sql);
        //$res = $r->result_array();*/
        foreach ($vapoints as $item) {
            $insert_query = $this->db->insert_string('ActionValidationPoints', $item);
            $insert_query = str_replace('INSERT INTO', 'INSERT IGNORE INTO', $insert_query);
            $res = $this->db->query($insert_query);
        }
        $this->db->trans_complete();
        return $res;
    }

    private function insert_batch_string($table = '', $data = [], $ignore = false)
    {
        $CI = &get_instance();
        $sql = '';

        if ($table && !empty($data)) {
            $rows = [];

            foreach ($data as $row) {
                $insert_string = $CI->db->insert_string($table, $row);
                if (empty($rows) && $sql == '') {
                    $sql = substr($insert_string, 0, stripos($insert_string, 'VALUES'));
                }
                $rows[] = trim(substr($insert_string, stripos($insert_string, 'VALUES') + 6));
            }

            $sql .= ' VALUES ' . implode(',', $rows);

            if ($ignore)
                $sql = str_ireplace('INSERT INTO', 'INSERT IGNORE INTO', $sql);
        }
        return $sql;
    }

    public function filter_parteners($userID = false, $partnerID = false, $partnerName = false, $judetID = false)
    {
        $this->db->select("*");
        $this->db->from('Partner');
        if (!empty($userID)) {
            $this->db->where('UserID', $userID);
        }
        if (!empty($partnerID)) {
            $this->db->where('ID', $partnerID);
        }
        if (!empty($partnerName)) {
            $this->db->like('Name', $partnerName);
        }
        if (!empty($judetID)) {
            $this->db->like('JudetID', $judetID);
        }
        $query = $this->db->get();
        $res = $query->result_array();
        $result = [];
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;

                $temp['Logo'] = "";
                if ($s['Logo'] != "") {
                    $temp['Logo'] = SITE_PATH . PARTNERS_LOGO . $s['Logo'];
                }

                $temp['County'] = $this->get_county_by_id($s['JudetID']);
                $temp['City'] = $this->get_city_by_id($s['LocationID']);
                if (!empty($temp['Contract'])) {
                    $temp['Contract'] = 1;
                } else {
                    $temp['Contract'] = 0;
                }
                $this->utils_model->lcfirstKeys($temp);
                $result[] = $temp;
            }
        }
        return $result;

    }

    public function updateUserPoints($action, $column, $userID, $number, $details)
    {
        $type = null;
        if ($column == 'Points') {
            $type = 1;
        }
        if ($column == 'CO2') {
            $type = 2;
        }
        if (empty($type)) {
            die('Parametrii incorecti');
        }
        $userDetails = $this->get_user($userID);
        #echo '<pre>'; print_r($userDetails); echo '</pre>'; die;
        $userDetails = $userDetails[0];
        if ($action == 'add') {
            $this->add_points_to_user($userDetails['email'], $userID, $number, 'Primit prin API CRM', 1, 1, $details, $type);

        }
        if ($action == 'remove') {
            $pointsQ = $column . '-' . $number;
            $this->db->where('ID', $userID)
                ->set($column, $pointsQ, FALSE)
                ->update('User');
        }
    }

    public function generate_diploma($userID, $actionID)
    {
        if (empty($userID) || empty($actionID)) {
            die;
        }
        $diploma = file_get_contents('https://crm.cri.org.ro/user-diploma.php?uid=' . $userID . '&pid=1&aid=' . $actionID . '');
        return $diploma;
    }
    public function save_new_action($Latitude, $Longitude, $description, $judetID, $cityID, $number, $date, $name, $coordinator, $projectID, $editionID, $radius, $timeframe, $dataend,$deseuri, $saci, $points, $type)
    {
        //if(empty($judetID) || empty($cityID) || empty($Latitude) || empty($Longitude) || empty($coordinator) || is_array($coordinator)){
        if (empty($judetID) || empty($cityID) || empty($Latitude) || empty($Longitude)) {
            die('Eroare');
        }
        $insert = [
            'JudetID' => $judetID,
            'LocationID' => $cityID,
            'Longitude' => $Longitude,
            'Latitude' => $Latitude,
            'Description' => $description,
            'Name' => $name,
            'Date' => $date,
            'Number' => $number,
            'ProjectID' => $projectID,
            'EditionID' => $editionID,
            'Status' => 'Active',
            'Radius' => $radius,
            'Timeframe' => $timeframe,
            'Deseuri' => $deseuri,
            'Saci' => $saci,
            'Date_end' => $dataend,
            'Points' => $points,
            'Type'  => $type
        ];
        $this->db->insert('Action', $insert);
        $insertid = $this->db->insert_id();
        if (!empty($coordinator)) {
            $coordinator = json_decode($coordinator);
            foreach ($coordinator as $coord) {
                $insert = ['ActionID' => $insertid, 'UserID' => $coord];
                $this->db->insert('ActionUsers', $insert);
            }
        }
        return $insertid;

    }
    public function update_action($Latitude, $Longitude, $description, $judetID, $cityID, $number, $date, $name, $coordinator, $projectID, $editionID, $radius, $timeframe, $dataend, $deseuri, $saci, $ID)
    {
        if (empty($judetID) || empty($cityID) || empty($Latitude) || empty($Longitude) || empty($status) || empty($coordinator) || empty($ID) || empty($status)) {
            //die('Eroare, nu ai specificat toate valorile necesare!');
        }
        $update = [
            'JudetID' => $judetID,
            'LocationID' => $cityID,
            'Longitude' => $Longitude,
            'Latitude' => $Latitude,
            'Description' => $description,
            'Name' => $name,
            'Date' => $date,
            'Number' => $number,
            'ProjectID' => $projectID,
            'EditionID' => $editionID,
            'Status' => 'Active',
            'Radius' => $radius,
            'Timeframe' => $timeframe,
            'Deseuri' => $deseuri,
            'Saci' => $saci,
            'Date_end' => $dataend
        ];
        $this->db->where('ID', $ID);
        $this->db->update('Action', $update);
        $coordinator = json_decode($coordinator);
        #echo '<pre>'; print_r($coordinator); echo '</pre>';
        if (!empty($coordinator)) {
            $this->db->delete('ActionUsers', array('ActionID' => $ID));
            foreach ($coordinator as $coord) {
                $insert = ['ActionID' => $ID, 'UserID' => $coord];
                $this->db->insert('ActionUsers', $insert);
            }
        }
        echo 'Actiune actualizata cu success!';

        //print_r($this->db->last_query());

    }
    public function get_bulk_user_details($ids)
    {
        if (empty($ids)) {
            die('Eroare, nu ai specificat toate valorile necesare!');
        }
        $this->db->select('ID,Points, CO2');
        $this->db->from('User');
        $this->db->where_in('ID', $ids);
        $query = $this->db->get();
        $res = $query->result_array();
        if (count($res) > 0) {
            $result = $res;

        }

        return $result;

    }
    public function save_new_team($name, $partner, $members, $email, $logo, $maxim)
    {
        $members = json_decode($members);
        if (empty($name) || empty($partner)) {
            die('Eroare');
        }
        $insert = [
            'TeamName' => $name,
            'PartenerID' => $partner,
            'Email' => $email,
            'Logo' => $logo,
            'Maxim' => $maxim


        ];
        $this->db->insert('Team', $insert);
        $insertid = $this->db->insert_id();
        if (!empty($members)) {
            foreach ($members as $member) {
                $insert = ['TeamID' => $insertid, 'UserID' => $member];
                $this->db->insert('TeamMembers', $insert);
            }
        }
        return $insertid;

    }
    public function update_team($name, $partner, $members, $id)
    {
        $members = json_decode($members);
        if (empty($name) || empty($partner) || empty($members) || empty($id)) {
            die('Eroare');
        }
        $update = [
            'TeamName' => $name,
            'PartenerID' => $partner,

        ];
        $this->db->where('id', $id);
        $this->db->update('Team', $update);
        if (!empty($members)) {
            $this->db->delete('TeamMembers', array('TeamID' => $id));
            foreach ($members as $member) {
                $insert = ['TeamID' => $id, 'UserID' => $member];
                $this->db->insert('TeamMembers', $insert);
            }
        }
        return 1;

    }
    public function get_teams($userID = false, $teamID = false, $teamName = false)
    {
        $this->db->select("Team.*,GROUP_CONCAT(TeamMembers.UserID SEPARATOR ', ') as Members");
        $this->db->from('Team');
        $this->db->join('TeamMembers', 'TeamMembers.TeamID = Team.id', 'left');
        if (!empty($userID)) {
            $this->db->where('TeamMembers.UserID', $userID);
        }
        if (!empty($teamID)) {
            $this->db->where('Team.id', $teamID);
        }
        if (!empty($teamName)) {
            $this->db->like('TeamName', $teamName);
        }

        $this->db->group_by("Team.id");
        $query = $this->db->get();
        $res = $query->result_array();
        $result = [];
        if (count($res) > 0) {

            foreach ($res as $s) {
                $temp = $s;


                $result[] = $temp;
            }
        }
        $str = $this->db->last_query();

        return $result;

    }

    public function get_partners_actions($partnerid = false, $onlyIds = false)
    {
        $ids = [];
        $actions = [];
        $this->db->distinct();
        $this->db->select("*");
        $this->db->from('ActionPartners');
        if (!empty($partnerid)) {
            $this->db->where('PartnerID', $partnerid);
        }
        $query = $this->db->get();
        $res = $query->result_array();

        if (!empty($onlyIds)) {
            foreach ($res as $row) {
                $ids[] = $row['ActionID'];
            }
            #echo '<pre>'; print_r($ids); echo '</pre>';
            return $ids;
        }
        if (!empty($partnerid)) {
            foreach ($res as $row) {
                $actions[] = $this->get_single_action_by_id_front($row['ActionID']);
            }
            return $actions;
        }
        return $res;
    }

    public function add_member_to_team($teamID, $userID)
    {
        if (empty($teamID) || empty($userID)) {
            die('Eroare');
        }
        $this->db->select("Team.Maxim, count(TeamMembers.UserID) as Total");
        $this->db->from('Team');
        $this->db->join('TeamMembers', 'TeamMembers.TeamID = Team.id', 'left');
        $this->db->where('Team.id', $teamID);
        $this->db->group_by("Team.id");
        $query = $this->db->get();
        $res = $query->result_array();
        #echo '<pre>'; print_r($res); echo '</pre>';
        $insert = [
            'TeamID' => $teamID,
            'UserID' => $userID,

        ];
        $this->db->insert('TeamMembers', $insert);
        $insertid = $this->db->insert_id();
        if (!empty($insertid)) {
            return "Success!";
        }
        return $insertid;
    }
    public function delete_member_from_team($teamID, $userID)
    {
        if (empty($teamID) || empty($userID)) {
            die('Eroare');
        }
        $this->db->where('UserID', $userID);
        $this->db->where('TeamID', $teamID);
        $this->db->delete('TeamMembers');
        return 1;
    }

    public function volunteer_options()
    {
        $options = ['25' => 'Nevoie de putini voluntari', '75' => 'Nevoie de un numar rezonabil de voluntari', '100' => 'Nevoie de foarte multi voluntari'];
        return $options;
    }

    public function generateProjectKey($key){
        $this->db->select('*');
        $this->db->from('ProjectKeys');
        $this->db->where('ProjectKey', $key);
        $query = $this->db->get();
        $res = $query->result_array();
        $res = $res[0];
        $details = ['error' => 'Invalid ProjectKey'];
        if(!empty($res)){
            $key = $this->generateKey();
            $new_time = date("Y-m-d H:i:s", strtotime('+2 hours'));
            $insert = ['ProjectID' => $res['id'], 'Token' => $key, 'ValidUntil' => $new_time];
            $this->db->insert('ApiToken', $insert);
            $details = ['Token' => $key, 'ValidUntil' => $new_time];      
        }
        return $details;
    }


    public function generateKey(){
        $length = 10;
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public function get_cdn_images($key, $path = false){
        if(empty($key)){
            echo json_encode(['error' => 'Trebuie sa specifici cheia']); die;
        }    
            $ch = curl_init();
            $data = [];
            if(!empty($path)){
                $data = array('path' => $path);
            }        
            curl_setopt($ch, CURLOPT_URL, 'https://cdn.ecotrack.ro/api.php?api='.$key.'&details=1');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $response =  curl_exec($ch);
            $response = json_decode($response, true);
            print_r($response['files']);
            curl_close($ch);
        
    }
}

?>
