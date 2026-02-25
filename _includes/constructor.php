<?php 

function rtb_whereSql($where=array(), $operator='AND'){
    //*********************************************
    //CONSTRUIMOS SQL
    $sql_string = array();
    foreach ($where as $key => $value) {
        if(!is_array($value) && !empty($value)){
            $sql_string[] = $value;
        }
    }
    if( count($sql_string)<=0 )
        return false;
    $sql_string = implode(' '.$operator.' ', $sql_string);
    //*********************************************

    return $sql_string;
}

function rtb_result_to_array($resultado=false){
    if($resultado===false)
        return false;

    $array_data =array();
    while ( $row = mysqli_fetch_assoc($resultado)) {
        $array_data[] = $row;
    }

    return $array_data;
}


function rtb_add_query_arg() {
    $args = func_get_args();
    if ( is_array( $args[0] ) ) {
        if ( count( $args ) < 2 || false === $args[1] )
            $uri = $_SERVER['REQUEST_URI'];
        else
            $uri = $args[1];
    } else {
        if ( count( $args ) < 3 || false === $args[2] )
            $uri = $_SERVER['REQUEST_URI'];
        else
            $uri = $args[2];
    }

    if ( $frag = strstr( $uri, '#' ) )
        $uri = substr( $uri, 0, -strlen( $frag ) );
    else
        $frag = '';

    if ( 0 === stripos( $uri, 'http://' ) ) {
        $protocol = 'http://';
        $uri = substr( $uri, 7 );
    } elseif ( 0 === stripos( $uri, 'https://' ) ) {
        $protocol = 'https://';
        $uri = substr( $uri, 8 );
    } else {
        $protocol = '';
    }

    if ( strpos( $uri, '?' ) !== false ) {
        list( $base, $query ) = explode( '?', $uri, 2 );
        $base .= '?';
    } elseif ( $protocol || strpos( $uri, '=' ) === false ) {
        $base = $uri . '?';
        $query = '';
    } else {
        $base = '';
        $query = $uri;
    }

    rtb_wp_parse_str( $query, $qs );
    $qs = rtb_urlencode_deep( $qs ); // this re-URL-encodes things that were already in the query string
    if ( is_array( $args[0] ) ) {
        foreach ( $args[0] as $k => $v ) {
            $qs[ $k ] = $v;
        }
    } else {
        $qs[ $args[0] ] = $args[1];
    }

    foreach ( $qs as $k => $v ) {
        if ( $v === false )
            unset( $qs[$k] );
    }

    $ret = rtb_build_query( $qs );
    $ret = trim( $ret, '?' );
    $ret = preg_replace( '#=(&|$)#', '$1', $ret );
    $ret = $protocol . $base . $ret . $frag;
    $ret = rtrim( $ret, '?' );
    return $ret;
}
function rtb_wp_parse_str( $string, &$array ) {
    parse_str( $string, $array );
    if ( get_magic_quotes_gpc() )
        $array = rtb_stripslashes_deep( $array );
}
function rtb_map_deep( $value, $callback ) {
    if ( is_array( $value ) ) {
        foreach ( $value as $index => $item ) {
            $value[ $index ] = rtb_map_deep( $item, $callback );
        }
    } elseif ( is_object( $value ) ) {
        $object_vars = get_object_vars( $value );
        foreach ( $object_vars as $property_name => $property_value ) {
            $value->$property_name = rtb_map_deep( $property_value, $callback );
        }
    } else {
        $value = call_user_func( $callback, $value );
    }

    return $value;
}
function rtb_stripslashes_deep( $value ) {
    return rtb_map_deep( $value, 'rtb_stripslashes_from_strings_only' );
}
function rtb_urlencode_deep( $value ) {
    return rtb_map_deep( $value, 'urlencode' );//PHP function
}
function rtb_stripslashes_from_strings_only( $value ) {
    return is_string( $value ) ? stripslashes( $value ) : $value;
}
function rtb_build_query( $data ) {
    return rtb_http_build_query( $data, null, '&', '', false );
}

function rtb_http_build_query( $data, $prefix = null, $sep = null, $key = '', $urlencode = true ) {
    $ret = array();

    foreach ( (array) $data as $k => $v ) {
        if ( $urlencode)
            $k = urlencode($k);
        if ( is_int($k) && $prefix != null )
            $k = $prefix.$k;
        if ( !empty($key) )
            $k = $key . '%5B' . $k . '%5D';
        if ( $v === null )
            continue;
        elseif ( $v === false )
            $v = '0';

        if ( is_array($v) || is_object($v) )
            array_push($ret,rtb_http_build_query($v, '', $sep, $k, $urlencode));
        elseif ( $urlencode )
            array_push($ret, $k.'='.urlencode($v));
        else
            array_push($ret, $k.'='.$v);
    }

    if ( null === $sep )
        $sep = ini_get('arg_separator.output');

    return implode($sep, $ret);
}
?>