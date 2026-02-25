<?php 
class modelPostUrl{
    public $connDB;

    function __construct($conn) {
        $this->connDB=$conn;
    }


    function get_url( $key=null ){

        if($key===null)
            return false;

        $sin_slash_final = rtrim($key, '/');

        // $sql="SELECT new_url 
        //     FROM redirects_latina 
        //     WHERE old_url ='".$key."'
        //     LIMIT 1";

        // if (!$resultado=mysqli_query($this->connDB, $sql)) {
        //     return false;
        // }
        // if(mysqli_num_rows($resultado)<=0){
        //     return false;
        // }

        // return mysqli_fetch_assoc($resultado);

        $sql = "SELECT new_url 
        FROM redirects_play 
        WHERE old_url = ?
        LIMIT 1";

        // Preparar la consulta
        if ($stmt = mysqli_prepare($this->connDB, $sql)) {
            // Asociar el valor de $key a la marca de posición "?"
            mysqli_stmt_bind_param($stmt, "s", $key);

            // Ejecutar la consulta preparada
            if (mysqli_stmt_execute($stmt)) {
                // Obtener el resultado de la consulta
                $resultado = mysqli_stmt_get_result($stmt);

                // Verificar si se obtuvieron resultados y manejarlos según sea necesario
                if ($fila = mysqli_fetch_assoc($resultado)) {
                    // Cerrar la consulta preparada
                    mysqli_stmt_close($stmt);

                    return $fila;
                } else {
                    // No se encontró ninguna fila
                    mysqli_stmt_close($stmt);
                    return false;
                }
            } else {
                // Error en la ejecución de la consulta preparada
                mysqli_stmt_close($stmt);
                return false;
            }

        } else {
            // Error en la preparación de la consulta
            return false;
        }

    }

    
}
?>