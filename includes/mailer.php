<?php

function enviarMail($para, $asunto, $html){

    // 🔥 AHORA LA API KEY SE LEE DESDE VARIABLE DE ENTORNO (NO EXPUESTA EN GIT)
    $apiKey = getenv('BREVO_API_KEY');

    if(!$apiKey){
        return false;
    }

    $data = [
        "sender" => [
            "name" => "UrbanBarber",
            "email" => "morangangna@gmail.com"
        ],
        "to" => [
            [
                "email" => $para
            ]
        ],
        "subject" => $asunto,
        "htmlContent" => $html
    ];

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => "https://api.brevo.com/v3/smtp/email",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            "accept: application/json",
            "api-key: $apiKey",
            "content-type: application/json"
        ],
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);

    curl_close($ch);

    if($error){
        return false;
    }

    return true;
}