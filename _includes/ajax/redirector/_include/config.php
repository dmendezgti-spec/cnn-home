<?php 

class conexionDB{

    function __construct($adapter=null, $prefix=''){

    }

    function conexionDB(){
        //============================================
        //Conexion Base de datos
        $host   = "localhost";
        $userbd = "rag921_core";
        $passbd = "CeS,rb-&-oeq";
        $bd     = "rag921_backend";
        $conn = mysqli_connect($host, $userbd, $passbd, $bd);
        if (!$conn) {
            return false;
        }
        if( !mysqli_set_charset($conn, 'UTF8') ){
            return false;
        }
        return $conn;
    }
    function closeDB($conn){
        mysqli_close($conn);
    }
}
?>