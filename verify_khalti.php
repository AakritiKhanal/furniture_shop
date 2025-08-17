<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents("php://input"));

    $token = $data->token;
    $amount = $data->amount;

    $args = http_build_query(array(
        'token' => $token,
        'amount' => $amount
    ));

    $url = "https://khalti.com/api/v2/payment/verify/";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $args);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    // Replace with your Khalti SECRET key
    $headers = ['Authorization: Key test_secret_key_dc74b5ee10f6453a8e7c08f2cf9899d6'];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($ch);
    curl_close($ch);

    echo $response;
}
?>
