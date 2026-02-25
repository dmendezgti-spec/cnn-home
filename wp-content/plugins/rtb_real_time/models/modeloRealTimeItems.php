<?php
class modeloRealTimeItems{
    public $table_name;
    function __construct(){
        global $wpdb;

        $prefix = $wpdb->prefix;
        if( is_multisite() )
            $prefix = $wpdb->base_prefix;

        $this->table_name = $prefix . "real_time_items";
    }
    public function add( $datos=array() ) {

        global $wpdb;
        $result = $wpdb->insert( 
            $this->table_name, 
            $datos
        );
        if(empty($result) || $result===false)
            return false;
        
        return $wpdb->insert_id;

    }
    
    public function all($idrt=null){
        global $wpdb;
        $sql = "
        SELECT *, 
            date_format(rti.real_time_item_date,'%d.%m.%Y') as real_time_item_date_fecha,
            date_format(rti.real_time_item_date,'%H:%i') as real_time_item_date_hora,
            date_format(rti.real_time_item_date_event,'%d.%m.%Y') as real_time_item_date_event_f,
            date_format(rti.real_time_item_time_event,'%H:%i') as real_time_item_time_event_f
        FROM ".$this->table_name." as rti
        WHERE rti.idrt='".$idrt."'
        ORDER BY rti.real_time_item_order ASC
        ";
        $result = $wpdb->get_results( $sql, 'ARRAY_A' );
        return $result;
    }

    public function get($idrti=null){
        global $wpdb;
        $sql = "
        SELECT *, 
            date_format(rti.real_time_item_date,'%d.%m.%Y') as real_time_item_date_fecha,
            date_format(rti.real_time_item_date,'%H:%i') as real_time_item_date_hora,
            date_format(rti.real_time_item_date_event,'%d.%m.%Y') as real_time_item_date_event_f,
            date_format(rti.real_time_item_time_event,'%H:%i') as real_time_item_time_event_f
        FROM ".$this->table_name." as rti
        WHERE rti.idrti='".$idrti."'
        LIMIT 1
        ";
        $result = $wpdb->get_row( $sql, 'ARRAY_A' );
        return $result;
    }

    public function update( $datos=array(), $idrti=0 ) {
        global $wpdb;

        return $wpdb->update( 
                $this->table_name, 
                $datos,
                array(
                    'idrti'=>$idrti
                ),
                null,
                array( '%d' )
            );
    }

    public function delete($idrti=null){
        global $wpdb;
        return $wpdb->delete( 
                $this->table_name, 
                array(
                    'idrti'=>$idrti
                ),
                array( '%d' )
            );
    }

    public function delete_items($idrt=null){
        global $wpdb;
        return $wpdb->delete( 
                $this->table_name, 
                array(
                    'idrt'=>$idrt
                ),
                array( '%d' )
            );
    }

    public function count_items($idrt=0){
        global $wpdb;
        $total = $wpdb->get_var( "SELECT COUNT(*) FROM ".$this->table_name." WHERE idrt='".$idrt."' " );

        return $total;
    }

}

?>
