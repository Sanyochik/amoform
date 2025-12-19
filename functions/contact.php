<?php
    echo'<head>
        <meta charset="utf-8">
    </head>';
$subdomain = ''; //Поддомен нужного аккаунта
$link = 'https://' . $subdomain . '.amocrm.ru/api/v4/contacts?query=8950220881'; //Формируем URL для запроса
/** Получаем access_token из вашего хранилища */
$access_token = file_get_contents('../tokens/94602d2b7a77b960af8a46022aa8e8b8/access_token.txt');
/** Формируем заголовки */
$headers = [
    'Authorization: Bearer ' . $access_token,
    'Content-Type: application/json'
];
$test = array();
$array =array('new@mail.ru',
  'test@mail.ru');
// foreach ($array as $key) {
//               $id=$id+1;
//               $test[$id] = array(
//                 'enum_code'=>'WORK',
//                 'value'=>$key,
//               );
//             }
//             // print_r($test[$id]);
// $lead = array(
//                     'name'=>'teseter',
//                     'custom_fields_values'=>
//                     array(
//                         array(
//                             'field_id' => 772233,
//                             'values' =>array(
//                               $test[0],
//                               $test[1],
//                             )
//                             )
//                         )
//                 );
// echo '<pre>';
$curl = curl_init(); //Сохраняем дескриптор сеанса cURL
/** Устанавливаем необходимые опции для сеанса cURL  */
curl_setopt($curl,CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl,CURLOPT_USERAGENT,'amoCRM-oAuth-client/1.0');
curl_setopt($curl,CURLOPT_URL, $link);
// curl_setopt($curl,CURLOPT_CUSTOMREQUEST,'get');
// curl_setopt($curl,CURLOPT_POSTFIELDS,json_encode($lead));
curl_setopt($curl,CURLOPT_HTTPHEADER, $headers);
curl_setopt($curl,CURLOPT_HEADER, false);
curl_setopt($curl,CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt($curl,CURLOPT_SSL_VERIFYHOST, 2);
$out = curl_exec($curl); //Инициируем запрос к API и сохраняем ответ в переменную
$code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);
/** Теперь мы можем обработать ответ, полученный от сервера. Это пример. Вы можете обработать данные своим способом. */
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

try
{
    /** Если код ответа не успешный - возвращаем сообщение об ошибке  */
    if ($code < 200 || $code > 204) {
        throw new Exception(isset($errors[$code]) ? $errors[$code] : 'Undefined error', $code);
    }
}
catch(Exception $e)
{
    echo $code;
echo '<br>';
json_decode($out);
print_r($out);
    die('Ошибка: ' . $e->getMessage() . PHP_EOL . 'Код ошибки: ' . $e->getCode());
}
echo $code;
echo '<pre>';
print_r($out);