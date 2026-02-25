<?php
class modeloRealTime{
    public $table_name;
    function __construct(){
        global $wpdb;

        $prefix = $wpdb->prefix;
        if( is_multisite() )
            $prefix = $wpdb->base_prefix;

        $this->table_name = $prefix . "real_time";
    }
    public function add( $datos=array() ) {

        global $wpdb;
        return $wpdb->insert( 
            $this->table_name, 
            $datos
        );

    }

    public function all($query=[]){
        global $wpdb;
        $where_arr = [];
        if(isset($query['id_author']))
            $where_arr[] = " rt.id_author='".abs($query['id_author'])."'";
        if(isset($query['real_time_key']))
            $where_arr[] = " rt.real_time_key='".(string)$query['real_time_key']."'";
        if(isset($query['real_time_status']))
            $where_arr[] = " rt.real_time_status='".(int)$query['real_time_status']."'";

        $where = '';
        if(is_array($where_arr) && count($where_arr)>0 ){
            $where = 'WHERE '.implode(' AND ', $where_arr);
        }
        $sql = "
        SELECT *, 
            date_format(rt.real_time_date,'%Y-%m-%d') as real_time_date_fecha,
            date_format(rt.real_time_date,'%H:%i') as real_time_date_hora,
            date_format(rt.real_time_update,'%Y-%m-%d') as real_time_update_fecha,
            date_format(rt.real_time_update,'%H:%i') as real_time_update_hora
        FROM ".$this->table_name." as rt
        $where
        ORDER BY rt.idrt DESC
        ";
        $result = $wpdb->get_results( $sql, 'ARRAY_A' );
        return $result;
    }
    
    public function get($idrt=null){
        global $wpdb;
        $sql = "
        SELECT *, 
            date_format(rt.real_time_date,'%Y-%m-%d') as real_time_date_fecha,
            date_format(rt.real_time_date,'%H:%i') as real_time_date_hora,
            date_format(rt.real_time_update,'%Y-%m-%d') as real_time_update_fecha,
            date_format(rt.real_time_update,'%H:%i') as real_time_update_hora
        FROM ".$this->table_name." as rt
        WHERE rt.idrt='".$idrt."'
        LIMIT 1
        ";
        $result = $wpdb->get_row( $sql, 'ARRAY_A' );
        return $result;
    }

    public function update( $datos=array(), $idrt=0 ) {
        global $wpdb;

        return $wpdb->update( 
                $this->table_name, 
                $datos,
                array(
                    'idrt'=>$idrt
                ),
                null,
                array( '%d' )
            );
    }

    public function delete($idrt=null){
        global $wpdb;
        return $wpdb->delete( 
                $this->table_name, 
                array(
                    'idrt'=>$idrt
                ),
                array( '%d' )
            );
    }

}

?>
