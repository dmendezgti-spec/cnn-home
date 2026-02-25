<?php 
use Zend\Db\Adapter\Adapter;
class conexionDB{
    function conexionDB(){
        //============================================
        //Conexion Base de datos
        $host   ="localhost";
        $userbd ="cnnchile_core";
        $passbd ="S2b_w%,gd~fIneat";
        $bd     ="cnnchile_main";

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
        /* 
        RETORNA ADAPTADOR BASE DE DATOS
        Param:
            Conexion de la bd a usar (pueden haber varias conexiones)
        Return:
            Adaptador
    */
    function getDBAdapter($db_connection='db'){
        $configArray = [
            'db' => [
                'driver'   => 'Pdo_Mysql',
                'database' => 'cnnchile_main',
                'username' => 'cnnchile_core',
                'password' => 'S2b_w%,gd~fIneat',
                'driver_options' => [
                    PDO::MYSQL_ATTR_INIT_COMMAND=>'SET NAMES "utf8mb4", lc_time_names = "es_ES" '
                ],
            ]
        ];
        if( !isset($configArray[$db_connection]) || empty($configArray[$db_connection]) || !is_array($configArray[$db_connection]) )
            return false;
        try {
        
            $adapter = new Adapter($configArray[$db_connection]);
        } catch (Exception $e) {
            return false;
        }
        return $adapter;
    }
}
?>
