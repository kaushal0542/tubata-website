<?php
function tubata_send_whatsapp($data)
{
    // ==========================================
    // GET RESERVATION DATA
    // ==========================================

    $customerPhone = $data['phone'] ?? '';
    $name          = $data['name'] ?? '';
    $email         = $data['email'] ?? '';
    $date          = $data['date'] ?? '';
    $time          = $data['time'] ?? '';
    $guests        = $data['guests'] ?? '';
    $occasion      = $data['occasion'] ?? '';
    $notes         = $data['notes'] ?? '';


    // ==========================================
    // ICPaaS CONFIG
    // ==========================================

    $apiKey = "e1fea349-ec24-416e-8a27-cd1426865e8c";
    $phoneNumberId = "1058106594046065";
    $apiUrl = "https://icpaas.in/v23.0/{$phoneNumberId}/messages";

    // ==========================================
    // CLEAN CUSTOMER PHONE
    // ==========================================
    $customerPhone = preg_replace('/[^0-9]/', '', $customerPhone);

    if (strlen($customerPhone) === 10) {
        $customerPhone = "91" . $customerPhone;
    }

    // ==========================================
    // ADMIN WHATSAPP NUMBER
    // ==========================================

    $adminPhone = "919211262640";

    // ==========================================================
    // HELPER FUNCTION - SEND WHATSAPP TEMPLATE
    // ==========================================================

    $sendTemplate = function (
        $to,
        $templateName,
        $parameters,
        $callbackData
    ) use ($apiKey, $apiUrl) {

    
        $bodyParameters = [];
        foreach ($parameters as $value) {
            $bodyParameters[] = [
                "type" => "text",
                "text" => (string) $value
            ];

        }

        // ------------------------------------------
        // WHATSAPP PAYLOAD
        // ------------------------------------------
        $payload = [
            "messaging_product" => "whatsapp",
            "recipient_type" => "individual",
            "to" => $to,
            "type" => "template",
            "template" => [
                "name" => $templateName,
                "language" => [
                    "code" => "en"
                ],
                "components" => [
                   [
                        "type" => "body",
                        "parameters" => $bodyParameters
                    ]
                ]
            ],
            "biz_opaque_callback_data" => $callbackData
        ];

        // ------------------------------------------
        // JSON
        // ------------------------------------------

        $jsonPayload = json_encode(
            $payload,
            JSON_UNESCAPED_SLASHES |
            JSON_UNESCAPED_UNICODE
        );

        // ------------------------------------------
        // CURL
        // ------------------------------------------

        $ch = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . trim($apiKey),
                "Content-Type: application/json",
                "Accept: application/json"
            ],
            CURLOPT_POSTFIELDS => $jsonPayload,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10

        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

        $curlError = curl_error($ch);
        curl_close($ch);

        $decodedResponse = json_decode(
            $response,
            true
        );

        $success = (
            $httpCode >= 200 &&
            $httpCode < 300 &&
            empty($curlError)
        );


        return [

            "success" => $success,
            "http_code" => $httpCode,
            "curl_error" => $curlError ?: null,
            "to" => $to,
            "template" => $templateName,
            "request" => $payload,
            "response" =>
                $decodedResponse !== null
                    ? $decodedResponse
                    : $response

        ];

    };


    // ==========================================================
    // 1. SEND RESERVATION DETAILS TO ADMIN
    // ==========================================================

    $adminParameters = [

        $name,                    // {{1}}
        $email,                   // {{2}}
        $customerPhone,           // {{3}}
        $date,                    // {{4}}
        $time,                    // {{5}}
        $guests . " Guests",      // {{6}}
        $occasion ?: "Regular",   // {{7}}
        $notes ?: "None"          // {{8}}

    ];


    $adminResult = $sendTemplate(
        $adminPhone,
        "reservation_details",
        $adminParameters,
        "TUBATA_RESERVATION"

    );


    // ==========================================================
    // 2. SEND BOOKING CONFIRMATION TO CUSTOMER
    // ==========================================================

    $bookingParameters = [
        $name,                        // {{1}}
        $guests,                        // {{2}}
        $date,                         // {{3}}
        $time                          // {{4}}

    ];

    $customerResult = null;

    // Only send customer message if phone exists
    if (!empty($customerPhone)) {
        $customerResult = $sendTemplate(
            $customerPhone,
            "reservation_confirmation",
            $bookingParameters,
            "BOOKING_" . date("YmdHis")

        );

    }


    // ==========================================================
    // FINAL RESULT
    // ==========================================================

    return [

        "success" =>
            $adminResult["success"] &&
            (
                $customerResult === null ||
                $customerResult["success"]
            ),

        "admin" => $adminResult,
        "customer" => $customerResult

    ];

}