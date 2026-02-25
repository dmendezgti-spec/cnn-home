<?php
class tableRealTime extends WP_List_Table {

    function __construct(){
        global $status, $page;
        parent::__construct( array(
            'plural'   => 'rtb_real_times',
            'singular' => 'rtb_real_time',
            'ajax'     => false
        ) );
    }
    public static function get_list( $per_page = 10, $page_number = 1 ) {

        global $wpdb;

        // AL SER SOLO UNA TABLA PARA TODA LA BD (SI ES MULTISITE), VALIDAMOS SEGUN EL CASO
        $prefix = $wpdb->prefix;
        if( is_multisite() )
            $prefix = $wpdb->base_prefix;

        $where_arr = [];
        if(isset($_REQUEST["s"]) and !empty($_REQUEST["s"]) )
            $where_arr[] = ' (rt.real_time_title LIKE "%'.urldecode($_REQUEST["s"]).'%" OR rt.real_time_key LIKE "%'.urldecode($_REQUEST["s"]).'%" )';

        $sql = "
        SELECT SQL_CALC_FOUND_ROWS rt.idrt, rt.real_time_title, rt.real_time_key, rt.real_time_date, rt.real_time_update, rt.real_time_status, u.display_name,
            date_format(rt.real_time_date,'%d-%m-%Y | %H:%i') as real_time_date_f,
            date_format(rt.real_time_update,'%d-%m-%Y | %H:%i') as real_time_update_f,
            (select count(*) from ".$prefix."real_time_items AS rti where rti.idrt=rt.idrt ) AS t_items
        FROM ".$prefix."real_time AS rt
        INNER JOIN ".$prefix."users AS u ON rt.id_author = u.ID
        ";

        if(is_array($where_arr) && count($where_arr)>0 ){

            $sql .= 'WHERE '.implode(' AND ', $where_arr);
        }
        if ( ! empty( $_REQUEST['orderby'] ) and strtolower($_REQUEST['orderby'])!='accion' ) {
            $sql .= ' ORDER BY ' . esc_sql( $_REQUEST['orderby'] );
            $sql .= ! empty( $_REQUEST['order'] ) ? ' ' . esc_sql( $_REQUEST['order'] ) : ' ASC';
        }else
            $sql .= ' ORDER BY rt.real_time_date desc';

        $sql .= " LIMIT $per_page";
        $sql .= ' OFFSET ' . ( $page_number - 1 ) * $per_page;
        $result = $wpdb->get_results( $sql, 'ARRAY_A' );
        return $result;
    }
    
    public static function get_total() {
        global $wpdb;
        $sql = "SELECT FOUND_ROWS()";
        $result = $wpdb->get_var( $sql );
        return $result;
    }

    function column_default($item, $column_name){
        global $_shorcode_real_time;

        switch($column_name){
            case 'real_time_title':
                $real_time_title = '<strong>'.stripslashes_deep($item[$column_name]).'</strong>';
                $display_name    = '<br>-Autor: <span class="">'.stripslashes($item['display_name']).'</span>';
                $t_items         = '<br>-Items: <span class="">'.(int)$item['t_items'].'</span>';
                
                $shorcode        = $_shorcode_real_time['shorcode'];
                $shorcode        = sprintf($shorcode, $item['real_time_key']);
                $shorcode        = '<div style="display:none;" class="js-shorcode"><br><div class="form-group"><input data-clipboard-target="#shorcode-'.$item['idrt'].'" id="shorcode-'.$item['idrt'].'" readonly value="'.htmlentities($shorcode).'" class="form-control js-input-copy" /></div></div>';
                return $real_time_title.$display_name.$t_items.$shorcode;
            case 'real_time_date':
                return $item['real_time_date_f'];
            case 'real_time_update':
                return $item['real_time_update_f'];
            case 'real_time_status':
                $real_time_status=$item['real_time_status'];
                if($real_time_status==0){
                    return '<span class="badge badge-danger">No Publicado</span>';
                }
                if($real_time_status==1){
                    return '<span class="badge badge-success">Publicado</span>';
                }
            case 'accion':
                return '<button class="btn btn-secondary btn-sm rtbRealTimeBtnShowShorcode" title="Shorcode"><i class="fa fa-eye"></i></button>
                        <a class="btn btn-secondary btn-sm thickbox js-edit-real-time" title="Editar" href="#TB_inline?height=500&width=500&inlineId=myModalRealTime" data-id="'.$item['idrt'].'"><i class="fa fa-pencil"></i></a>
                        <a class="btn btn-info btn-sm" title="Agregar elementos" href="'.admin_url().'admin.php?page=rtb_real_time_content&real_time='.$item['idrt'].'"><i class="fa fa-cog"></i></a>
                        <button class="btn btn-danger btn-sm rtbRealTimeBtnDelete" title="Eliminar" data-id="'.$item['idrt'].'"><i class="fa fa-remove"></i></button>';
        }
    }
    function get_columns(){
        $columns = array(
            'real_time_title'  => 'TITULO',
            'real_time_date'   => 'CREADO',
            'real_time_update' => 'ACTUALIZADO',
            'real_time_status' => 'ESTADO',
            'accion'           => 'ACCIÓN'
        );
        return $columns;
    }
    function get_sortable_columns() {
        $sortable_columns = array(
            'real_time_title'  => array('real_time_title',false),
            'real_time_date'   => array('real_time_date',false),
            'real_time_update' => array('real_time_update',false),
            'real_time_status' => array('real_time_status',false),
            'accion'           => array('accion', false),
        );
        return $sortable_columns;
    }
    function prepare_items() {
        $per_page              = 10;
        $columns               = $this->get_columns();
        $hidden                = array();
        $sortable              = $this->get_sortable_columns();
        $this->_column_headers = array($columns, $hidden, $sortable);
        
        /* Datos y paginacion */
        $this->items           = self::get_list( $per_page, $this->get_pagenum() );
        $total_items           = self::get_total();

        $this->set_pagination_args( array(
            'total_items' => $total_items,
            'per_page'    => $per_page,
            'total_pages' => ceil($total_items/$per_page)
        ) );
    }
}

?>
