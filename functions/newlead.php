<?php
    echo'<head>
        <meta charset="utf-8">
    </head>';
    $_POST['email']=strtolower($_POST['email']);
    if (substr($_POST['phone'],0,1) == 7)
    {
        $_POST['phone'] = substr($_POST['phone'],1);
        $_POST['phone'] = '8'.$_POST['phone'];
    }
    if ($_POST['phone'] == ''){
        $_POST['phone'] = 'none';
    }
    if ($_POST['email'] == ''){
        $_POST['email'] = 'none';
    }
    $_POST['comment']=trim($_POST['comment']);
    if ($_POST['comment']== ''){
        $_POST['comment']= 'nothing';
    }
    class leads
    {
        //объявление переменных
        public $subdomain = 'maal';
        public $leadid;
        public $phonefix;
        public $link;
        public $access_token;
        public $lead;
        public $out;
        public $code;
        public $cheker;
        public $idcont;
        public $idpos;
        public $positionleft;
        public $updateemail;
        public $updatephone;
        public $mails;
        public $phones;
        public $name;
        public $mail;
        public $phone;
        public $duplermail;
        public $duplerphone;
        public $requester;
        public $idsearcher;
        //запрос к АПИ
        public function Request(){
        /** Формируем заголовки */
            $headers = [
                'Authorization: Bearer ' . $this->access_token,
                'Content-Type: application/json'
            ];
            $curl = curl_init();
            curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
            curl_setopt($curl,CURLOPT_URL, $this->link);
            //проверка какой запрос выполняется, т.к. эти строки не нужны при запросе к контактам
            if($this->cheker == 1 or $this->cheker == 2 or $this->cheker == 3){
                if ($this->cheker == 3){
                    curl_setopt($curl,CURLOPT_CUSTOMREQUEST,'PATCH');
                    curl_setopt($curl,CURLOPT_POSTFIELDS,json_encode($this->lead));
                }else{
                    curl_setopt($curl,CURLOPT_CUSTOMREQUEST,'POST');
                    curl_setopt($curl,CURLOPT_POSTFIELDS,json_encode($this->lead));
                }
            }
            curl_setopt($curl,CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl,CURLOPT_HEADER, false);
            curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
            curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
            $this->out = curl_exec($curl);
            $this->code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
            //Обработчик ошибок
            $this->code = (int)$this->code;
            $errors = [
                400 => 'Bad request',
                401 => 'Unauthorized1',
                403 => 'Forbidden',
                404 => 'Not found',
                500 => 'Internal server error',
                502 => 'Bad gateway',
                503 => 'Service unavailable',
            ];
            if($this->code == 401){
                include_once 'connect.php';
                $this->access_token = file_get_contents('../tokens/94602d2b7a77b960af8a46022aa8e8b8/access_token.txt');
                $this->Request();
            }
        }
        //функция добавления новый сделки
        public function NewLead()
        {
        $this->Request();
        //получение id сделки для привязки к ней контакта
        $idleadpos = strpos($this->out,'"id":');
        if ($this->cheker == 2){
            $idleadpos = $idleadpos+6;
        }else{
            $idleadpos = $idleadpos+5;
        }
        $this->leadid = substr($this->out,$idleadpos,7);
        // Debug
        // echo $this->code;
        // echo '<pre>';
        // print_r($this->out);
        //redirect 
        }
        public function AddNote()
        {
            $this->link = 'https://' . $this->subdomain . '.amocrm.ru/api/v4/leads/notes';
            $this->cheker = 1;
            $this->lead = array(
                array(
                    "entity_id" => (int)$this->leadid,
                    'note_type'=>'common',
                    'params'=>array(
                        'text'=>$_POST['comment'],
                    )
                
                ),
            );
            $this->Request();         
            echo'<script type="text/javascript">
                window.location = "../index.html";
            </script>';
        }
        //функция получения списка контактов
        public function GetContacts(){
            if ($this->out != '' && $this->requester != 1){
                $this->GetContactinfo();
            }else{
                if ($_POST['email'] == ''){
                    $_POST['email'] = 'none';
                }
                $this->link = 'https://' . $this->subdomain . '.amocrm.ru/api/v4/contacts?query='.$_POST['email'].'';
                $this->Request();
                if ($this->out != ''){
                    $this->GetContactinfo();
                }
            }
        }
        public function GetContactinfo()
        {
            $this->duplermail = 0;
            $this->duplerphone = 0;
            $this->GetMails();
            $this->GetPhones();
            $this->GetName();
            if(($this->duplermail == 1) && ($this->duplerphone == 1)){
                $this->GetContactId();
            }
            if(($this->duplermail == 0) or ($this->duplerphone == 0)){
                if(($this->duplermail == 0) && ($this->duplerphone == 0) && ($this->requester == 0)){
                    $this->requester = 1;
                    $this->GetContacts();
                }else{
                    $this->GetContactId();
                    $this->UpdateContact();
                }
            }
        }
        public function GetName()
        {
            $namepos = strpos($this->idsearcher,'"name":');
            $namepos = $namepos + 9;
            $this->name = substr($this->idsearcher,$namepos);
            $nameend = strpos($this->name,'"');
            $this->name = substr($this->name,0,$nameend);
        }
        //функция получения id контактка для привязки ранее созданного контакта
        public function GetContactId()
        {
            $this->idpos = strpos($this->idsearcher,'"id":');
            $this->idpos +=6;
            $string = substr($this->idsearcher,$this->idpos);
            $idend = strpos($string,',');
            $this->idcont = substr($string,0,$idend);
        }
        public function GetMails()
        {
            if(strpos($this->out,'"EMAIL",')){
                if (strpos($this->out,'"'.$_POST['email'].'"')){
                    $this->duplermail = 1;
                    $mailpos = strpos($this->out,'"'.$_POST['email'].'"');
                    $mailpos = $phonepos - 10000000;
                    $this->idsearcher=substr($this->out,$mailpos);
                    $idposition = strrpos($this->idsearcher,'"id":');
                    $this->idsearcher=substr($this->out,$idposition);
                }else{
                    if ($_POST['email'] == 'none'){
                        $_POST['email'] = '';
                    }
                    $mailpos = strrpos($this->out,'"EMAIL",');
                    $mailpos = $mailpos + 168;
                    $this->mails = substr($this->out,$mailpos,10000000);
                    $rightborder = strpos($this->mails,']');
                    $rightborder = $rightborder +$mailpos;
                    $endmails = $rightborder - $mailpos - 159;
                    $this->mails = substr($this->out,$mailpos,$endmails);
                    $endmail = strpos($this->mails,'"');
                    $mailremain = substr($this->mails,0,10000000);
                    $id = 0;
                    while ($mailpos < $rightborder)
                    {
                        $id= $id + 1;
                        $this->mail[$id] = substr($mailremain,0,$endmail);
                        $endmail = $endmail + 209;
                        $mailremain = substr($mailremain,$endmail,10000000);  
                        $endmail = strpos($mailremain,'"');
                        $mailpos = $mailpos + 209;
                    }
                }
            }
        }
        public function GetPhones()
        {
            if(strpos($this->out,'"PHONE",')){
                if (strpos($this->out,'"'.$_POST['phone'].'"')){
                    $this->duplerphone = 1;
                    $phonepos = strpos($this->out,'"'.$_POST['phone'].'"');
                    $phonepos = $phonepos - 10000000;
                    $this->idsearcher=substr($this->out,$phonepos);
                    $idposition = strrpos($this->idsearcher,'"id":');
                    $this->idsearcher=substr($this->out,$idposition);
                }else{
                    if ($_POST['phone'] == 'none'){
                        $_POST['phone'] = '';
                    }
                    $phonepos = strrpos($this->out,'"PHONE",');
                    $phonepos = $phonepos + 168;
                    $this->phones = substr($this->out,$phonepos,10000000);
                    $phoneborder = strpos($this->phones,']');
                    $phoneborder = $phoneborder + $phonepos;
                    $endphone = $phoneborder - $phonepos - 159;
                    $this->phones = substr($this->out,$phonepos,$endphone);
                    $endphone = strpos($this->phones,'"');
                    $phoneremain = substr($this->phones,0,10000000);
                    $phoneid = 0;
                    while ($phonepos < $phoneborder)
                    {
                        $phoneid= $phoneid + 1;
                        $this->phone[$phoneid] = substr($phoneremain,0,$endphone);
                        $endphone = $endphone + 209;
                        $phoneremain = substr($phoneremain,$endphone,10000000);  
                        $endphone = strpos($phoneremain,'"');
                        $phonepos = $phonepos + 209;
                    }
                }
            }
        }
        public function UpdateContact()
        {
            $this->link = 'https://' . $this->subdomain . '.amocrm.ru/api/v4/contacts/'.$this->idcont.'';
            $this->access_token = file_get_contents('../tokens/94602d2b7a77b960af8a46022aa8e8b8/access_token.txt');
            $this->cheker = 3;
            if($this->duplermail != 1){
                if ($this->mail != ''){
                    foreach ($this->mail as $key) 
                    {
                        $id+=1;
                        $mails[$id] = array(
                            'enum_code'=>'WORK',
                            'value'=>$key,
                        );
                    }
                };
                $id+=1;
                $mails[$id]=array(
                        'enum_code'=>'WORK',
                        'value'=>$_POST['email'],
                    );
                print_r ($mails);
                $this->lead = array(
                    'name'=>$this->name,
                    'custom_fields_values'=>
                    array(
                        array(
                            'field_id' => 772233,
                            'values' =>
                                $mails,
                        ),
                    )  
                );
            }
            if($this->duplerphone != 1){
                if ($this->phone != ''){
                    foreach ($this->phone as $key) 
                    {
                        $idphone+=1;
                        $phones[$idphone] = array(
                            'enum_code'=>'WORK',
                            'value'=>$key,
                        );
                    }
                }
                $idphone+=1;
                $phones[$idphone]=array(
                        'enum_code'=>'WORK',
                        'value'=>$_POST['phone'],
                    );
                $this->lead = array(
                'name'=>$this->name,
                'custom_fields_values'=>
                array(
                    array(
                        'field_id' => 772231,
                        'values' =>
                            $phones,
                    ),
                )  
            );
                }
            $this->Request();
        }
    };
// вызов всех контактов
    $contact = New leads();
    $contact->link = 'https://' . $contact->subdomain . '.amocrm.ru/api/v4/contacts?query='.$_POST['phone'].'';
    $contact->access_token = file_get_contents('../tokens/94602d2b7a77b960af8a46022aa8e8b8/access_token.txt');
    $contact->Request();
    $contact->GetContacts();
//вызов добавления лида если не были найдены совпадения в списке контактов
    if (empty($contact->idcont)){
        if($_POST['email'] != 'none'){
            $emails = array(
                "field_id" => 772233,
                "values" => array(
                    array(
                        'enum_code'=>'WORK',
                        "value" => $_POST['email'],
                    ),
                ),
            );
        }
        if ($_POST['phone'] !='none'){
            $phones = array(
            "field_id" => 772231,
            "values" => array(
                array(
                    'enum_code'=>'WORK',
                    "value" => $_POST['phone'],
                    ),
                ),
            );
        };
            $lead = New leads();
            $lead->link = 'https://' . $lead->subdomain . '.amocrm.ru/api/v4/leads/complex';
            $lead->access_token = file_get_contents('../tokens/94602d2b7a77b960af8a46022aa8e8b8/access_token.txt');
            $lead->cheker = 1;
            $lead->lead = array(
                    array(
                        "name" => "Сделка из формы",
                        '_embedded'=>array(
                            'contacts'=>array(
                                array(
                                    'first_name'=>$_POST['name'],
                                    "custom_fields_values" => 
                                    array(
                                        $emails,
                                        $phones,
                                    ),
                                )
                            )
                        )
                    ),
                );
        $lead->NewLead();
        $lead->AddNote();
        // echo $lead->lead;
    //вызов добавления лида если были найдены совпадения в списке контактов
    }else{
        $lead = New leads();
        $lead->link = 'https://' . $lead->subdomain . '.amocrm.ru/api/v4/leads';
        $lead->access_token = file_get_contents('../tokens/94602d2b7a77b960af8a46022aa8e8b8/access_token.txt');
        $lead->cheker = 2;
        $lead->lead = array(
            array(
                "name" => "Сделка из формы",
                '_embedded'=>array(
                    'contacts'=>array(
                        array(
                            'id'=>(int)$contact->idcont,
                        )
                    )
                )
            ),
        );
    $lead->NewLead();
    $lead->AddNote();
    // print_r($lead->lead);
}