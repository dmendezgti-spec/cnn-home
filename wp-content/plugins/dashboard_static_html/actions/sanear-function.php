<?php 

/*
 * SERIALIZE CATEGORIES URL
 *
 * @param  STRING  $value CATEGORIES
*/
if(!function_exists('function_serialize_categories')){
    function function_serialize_categories( $value ){
        return '';
    }
}


/*
 * CLEAN CUT OUT NAMES
 *
 * @param  STRING  $value  VALUE INPUT CUTS
*/
if(!function_exists('function_add_dash_cut_image')){
    function function_add_dash_cut_image( $value ){
        $arr_cuts           = function_string_to_array( $value );
        $clean_string       = '';
        $new_name_cut       = array();
        if( count($arr_cuts)>0 ):
            foreach ($arr_cuts as $key => $cut) {
                $new_name_cut[] = function_clean_string( $cut );
            }
        endif;
        return function_array_to_string( $new_name_cut );
    }
}


/*
 * CONVERTS FROM ARRAY TO STRING
 *
 * @param  STRING  $data  ARRAY VECTOR WITH NAMES
*/
if(!function_exists('function_array_to_string')){
    function function_array_to_string( $data ){
        $separator  = ',';
        $string     = '';
        if(!is_array($data) or count($data)<=0)
            return $string;
        $string=@implode($separator, $data);
        return $string;
    }
}

/*
 * CONVERTS FROM STRING TO ARRAY
 *
 * @param  STRING  $data  STRING SEPARATED BY ","
*/
if(!function_exists('function_string_to_array')){
    function function_string_to_array( $data='' ){
        $separator  = ',';
        $array      = array();
        if(empty($data))
            return $array;

        $array=@explode($separator, $data);
        return $array;
    }
}

/*
 * CLEAN STRING
 *
 * @param  STRING  $value  STRING FROM INPUT
*/
if(!function_exists('function_clean_string')){
	function function_clean_string($value){
		$string = trim($value);

        $string = str_replace(
            array('á', 'à', 'ä', 'â', 'ª', 'Á', 'À', 'Â', 'Ä'),
            array('a', 'a', 'a', 'a', 'a', 'A', 'A', 'A', 'A'),
            $string
        );

        $string = str_replace(
            array('é', 'è', 'ë', 'ê', 'É', 'È', 'Ê', 'Ë'),
            array('e', 'e', 'e', 'e', 'E', 'E', 'E', 'E'),
            $string
        );

        $string = str_replace(
            array('í', 'ì', 'ï', 'î', 'Í', 'Ì', 'Ï', 'Î'),
            array('i', 'i', 'i', 'i', 'I', 'I', 'I', 'I'),
            $string
        );

        $string = str_replace(
            array('ó', 'ò', 'ö', 'ô', 'Ó', 'Ò', 'Ö', 'Ô'),
            array('o', 'o', 'o', 'o', 'O', 'O', 'O', 'O'),
            $string
        );

        $string = str_replace(
            array('ú', 'ù', 'ü', 'û', 'Ú', 'Ù', 'Û', 'Ü'),
            array('u', 'u', 'u', 'u', 'U', 'U', 'U', 'U'),
            $string
        );

        $string = str_replace(
            array('ñ', 'Ñ', 'ç', 'Ç'),
            array('n', 'N', 'c', 'C',),
            $string
        );

        $string = str_replace(" ","_",
            $string
        );

        //Esta parte se encarga de eliminar cualquier caracter extraño
        $string = str_replace(
            array("\\", "¨", "º", "~", "_",
                 "#", "@", "|", "!", "\"",
                 "·", "$", "%", "&", "/",
                 "(", ")", "?", "'", "¡",
                 "¿", "[", "^", "`", "]",
                 "+", "}", "{", "¨", "´",
                 ">", "< ", ";", ",", ":",
                 ".","¬"),
            '_',
            $string
        );

        return $string;
	}
}