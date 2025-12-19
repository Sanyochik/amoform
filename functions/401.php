<?php
echo'<head>
<meta charset="utf-8">
</head>';
$subdomain = '';
$link = 'https://' . $subdomain . '.amocrm.ru/api/v4/leads/complex';
$access_token = file_get_contents('../tokens/94602d2b7a77b960af8a46022aa8e8b8/access_token.txt');;
/** Формируем заголовки */
$headers = [
    'Authorization: Bearer ' . $access_token,
    'Content-Type: application/json'
];
$comment =[
    
];
$lead = array(
        array(
            "name" => "Сделка из формы",
            '_embedded'=>array(
                'contacts'=>array(
                    array(
                        'first_name'=>$_POST['name'],
                        "custom_fields_values" => 
                        array(
                            array(
                                "field_id" => 772233,
                                "values" => array(
                                    array(
                                        'enum_code'=>'WORK',
                                        "value" => $_POST['email'],
                                    ),
                                ),
                            ),
                            array(
                                "field_id" => 772231,
                                "values" => array(
                                    array(
                                        'enum_code'=>'WORK',
                                        "value" => $_POST['phone'],
                                    ),
                                ),
                            ),
                        ),
                    )
                )
            )
        ),
    );
//debug
 // echo '<pre>';
 // print_r($lead);
$curl = curl_init();
curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
curl_setopt($curl,CURLOPT_URL, $link);
curl_setopt($curl,CURLOPT_CUSTOMREQUEST,'POST');
curl_setopt($curl,CURLOPT_POSTFIELDS,json_encode($lead));
curl_setopt($curl,CURLOPT_HTTPHEADER, $headers);
curl_setopt($curl,CURLOPT_HEADER, false);
curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
$out = curl_exec($curl);
$code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);
//Обработчик ошибок
$code = (int)$code;
$errors = [
    400 => 'Bad request',
    401 => 'Unauthorized',
    403 => 'Forbidden',
    404 => 'Not found',
    500 => 'Internal server error',
    502 => 'Bad gateway',
    503 => 'Service unavailable',
];
//неизвестные ошибки
try
{
    if ($code < 200 || $code > 204) {
        throw new Exception(isset($errors[$code]) ? $errors[$code] : 'Undefined error', $code);
    }
}
catch(Exception $e)
{
// Debug
// echo $code;
 // echo '<br>';
    die('Ошибка: ' . $e->getMessage() . PHP_EOL . 'Код ошибки: ' . $e->getCode());
}
$id = substr($out,7,7);
// Debug
// echo $code;
// echo '<pre>';
// print_r($out);
//redirect 
  echo'<script type="text/javascript">
          window.location = "note.php?id='.$id.'&comment='.$_POST["comment"].'";
      </script>';