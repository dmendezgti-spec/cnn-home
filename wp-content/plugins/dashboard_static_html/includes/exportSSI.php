<?php 
/**
 * 
 */
class rtbExportSSI
{

    function __construct()
    {
    }
    public function create(){
    	if( !isset($_GET['export_setting_ssi']) || !is_numeric($_GET['export_setting_ssi']) || (int)$_GET['export_setting_ssi']!=1 )
    		return false;

        $file_name = current_time('d-m-Y-His').'_ssi.json';
        header("Pragma: public", true);
        header("Expires: 0", true);
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0", true);
        header("Cache-Control: private", true);
        header("Content-Type: application/json;charset=UTF-8", true);
        header("Content-Disposition: attachment; filename=\"$file_name\";", true );
        header("Content-Transfer-Encoding: binary", true);
    	
        //**************************************
        // GET DATA
        $response = $this->getData();
        //**************************************


        //**************************************
        // SET DATA
        if( version_compare(PHP_VERSION, '5.4.0', '>=') ) {
            $result = json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        else{
            // PHP less than 5.4
            $json = json_encode($response);

            // http://snipplr.com/view.php?codeview&id=60559
            $result      = '';
            $pos         = 0;
            $strLen      = strlen($json);
            $indentStr   = "    ";
            $newLine     = "\n";
            $prevChar    = '';
            $outOfQuotes = true;

            for ($i=0; $i<=$strLen; $i++) {

                // Grab the next character in the string.
                $char = substr($json, $i, 1);

                // Are we inside a quoted string?
                if ($char == '"' && $prevChar != '\\') {
                    $outOfQuotes = !$outOfQuotes;
                
                // If this character is the end of an element, 
                // output a new line and indent the next line.
                } else if(($char == '}' || $char == ']') && $outOfQuotes) {
                    $result .= $newLine;
                    $pos --;
                    for ($j=0; $j<$pos; $j++) {
                        $result .= $indentStr;
                    }
                }
                
                // Add the character to the result string.
                $result .= $char;
                
                // If this character is ':' adda space after it
                if($char == ':' && $outOfQuotes) {
                    $result .= ' ';
                }
                
                // If the last character was the beginning of an element, 
                // output a new line and indent the next line.
                if (($char == ',' || $char == '{' || $char == '[') && $outOfQuotes) {
                    $result .= $newLine;
                    if ($char == '{' || $char == '[') {
                        $pos ++;
                    }
                    
                    for ($j = 0; $j < $pos; $j++) {
                        $result .= $indentStr;
                    }
                }
                
                $prevChar = $char;
            }
        }
        //**************************************
        

        echo $result;
		die;
    }

    public function getData(){
    	global $wpdb;

        $response                    = [];
        $response['vars']            = [];
        $response['custom_ssi']      = '';
        $dashboard_static_setting_if = get_option('dashboard_static_setting_if','');
        $dashboard_static_setting    = get_option('dashboard_static_setting','');
        if(!empty($dashboard_static_setting))
            $dashboard_static_setting = unserialize($dashboard_static_setting);

        if(is_array($dashboard_static_setting) && count($dashboard_static_setting)>0 ){
            foreach ($dashboard_static_setting as $key => $value) {
                $response['vars'][] = [
                    'name'  => stripslashes($value['name']),
                    'value' => stripslashes($value['value']),
                ];
            }
        }
        if( !empty($dashboard_static_setting_if) ){
            $response['custom_ssi'] = stripslashes($dashboard_static_setting_if);
        }
		return $response;
    }


}