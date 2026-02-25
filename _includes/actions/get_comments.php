<?php

    if ($_POST['post']) { 

        // Datos enviados desde el formulario
        $post_id = intval($_POST['post']);
        $limit = !empty($_POST['limit']) ? intval($_POST['limit']) : 5 ;

        $token_api = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkRQUy1SYWRpb0FncmljdWx0dXJhIiwiaWF0IjoyMDI0MTEwNjk2MzI1ODc0MH0.9cvricvkJkgfgF_TVwyg8rkYubL_8Cdkyvq_ZvxlsDQ';

        // URL del endpoint GET de tu API
        $url = "https://mongo_php.test/api_comment.php?action=approved&post_id=".$post_id."&limit=".$limit;

        // Inicializar cURL
        $ch = curl_init($url);

        // Configurar opciones de cURL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Retornar la respuesta como un string
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        // Configurar headers
        $headers = [
            "Origin: https://backend.eldinamo.test",
            "Authorization: " . $token_api,
            "Content-Type: application/json",
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Ejecutar la solicitud
        $response = curl_exec($ch);

        if ($response) {
            // Decodificar la respuesta y reenviar como JSON
            $decodedResponse = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                echo json_encode($decodedResponse); // Enviar la respuesta al cliente
            } else {
                echo json_encode([
                    'status' => 'error',
                    'msg' => 'Error decodificando la respuesta del servidor: ' . json_last_error_msg(),
                ]);
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'msg' => curl_error($ch),
            ]);
        }

        curl_close($ch);

    }

?>