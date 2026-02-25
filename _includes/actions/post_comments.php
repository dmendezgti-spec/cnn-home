<?php

    if ($_POST['post']) { 

        $token_api = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkRQUy1SYWRpb0FncmljdWx0dXJhIiwiaWF0IjoyMDI0MTEwNjk2MzI1ODc0MH0.9cvricvkJkgfgF_TVwyg8rkYubL_8Cdkyvq_ZvxlsDQ';

        // URL del endpoint GET de tu API
        $url = "https://mongo_php.test/api_comment.php";

        // Inicializar cURL
        $ch = curl_init($url);

        // Configurar opciones de cURL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Retornar la respuesta como un string
        curl_setopt($ch, CURLOPT_POST, true); // Usar el método POST
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        // Si necesitas enviar headers específicos, como un token de autorización, puedes añadirlo
        $headers = [
            "Origin: https://backend.eldinamo.test",
            "Authorization: ".$token_api,
            "Content-Type: application/json", // Ajusta el tipo de contenido según tus necesidades
        ];

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Datos enviados desde el formulario
        $post_id = $_POST['post'];
        $author_name = $_POST['author_name'];
        $author_email = $_POST['author_email'];
        $content = $_POST['content'];

        $postData = [
            'post_id'      => $post_id, // ID del post asociado
            'author_name'  => $author_name,
            'author_email' => $author_email,
            'content'      => $content
        ];

        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

        // Ejecutar la solicitud
        $response = curl_exec($ch);

    }

    if ($response) {
        $data_return =  $response;
    } else {
        $data_return =  json_encode([
                            'status' => 'error',
                            'msg'    => curl_error($ch),
                        ]);
        
    }
    
    curl_close($ch);

    echo $data_return;

?>