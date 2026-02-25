<?php 
class controllerPostUrl{
    public $connDB;
    function __construct($conn) {
        $this->connDB=$conn;
    }

    function get(){

        global $__url_default;

        $data        = $_REQUEST;
        $data_return = array();

        if( !isset($data['key']) || empty($data['key']) )
            return false;
        
        $key       = addslashes($data['key']);
        $modelPostUrl  = new modelPostUrl($this->connDB);
        $short_url = $modelPostUrl->get_url( $key );

	    $amp	= $data['goamp'];
	    if($amp==1){
		    $addamp='amp/';
        }
        
        if($short_url==false || !is_array($short_url))
            return false;
        
        if( !isset($short_url['new_url']) || empty($short_url['new_url']))
            return false;

        $data_return = [
            'status' => 'ok',
            'msg'    => 'redirect',
            'url'    => (string)$__url_default.$short_url['new_url'].$addamp,
        ];
        return $data_return;
    }

    function redirect($url){
        //echo $url."-".$amp."-".$addamp;
        header("HTTP/1.1 301 Moved Permanently");
        header("Location: ".$url);
        exit();
    }

    function error(){
        global $__url_default;

        header("Location: $__url_default");
        exit();
    }

    
}
?>
