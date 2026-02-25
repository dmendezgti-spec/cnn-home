<?php 

// namespace models\Entity;

// use Zend\Db\Adapter\Adapter;
use Zend\Db\Sql\Sql;
use Zend\Db\ResultSet\ResultSet;
use Zend\Db\Sql\Predicate\Expression;

class modelPosts{

    public $prefix;
    private $adapter;   

    function __construct($adapter=null, $prefix='wp_')
    {
        if(empty($adapter))
            throw new Exception('No se proporcionó el adaptador');

        $this->adapter = $adapter;
        $this->prefix  = $prefix;
    }


    public function setPrefix($prefix='wp_'){
        $this->prefix = $prefix;
    }

    function all($start=0, $limit=6, $post_type='post', $args_query=array() ){


        $exp_date       = new Expression("date_format(p.post_date, '%d-%m-%Y')");
        $exp_date_fecha = new Expression("date_format(p.post_date, '%d de %M %Y')");
        $exp_date_hora  = new Expression("date_format(p.post_date, '%H:%i')");

        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('ID', 'post_title', 'post_excerpt','post_name','post_date','post_type', 'post_date_date'=>$exp_date, 'post_date_f'=>$exp_date_fecha, 'post_date_hora'=>$exp_date_hora ), 'p');
        $select->from(['p'=>$this->prefix.'posts']);
        $select->join(['u'=>$this->prefix.'users'], 'p.post_author=u.ID', ['display_name','user_nicename']);

        if(!empty($args_query) || $post_type == 'eldinamo_avisos')
            $select->quantifier(new Expression('SQL_CALC_FOUND_ROWS') );

        // SOLO PUBLICADOS
        $select->where(['p.post_status' => 'publish']);


        //SEARCH
        if( isset($args_query['s']) && !empty($args_query['s']) ){
            $select->where("((p.post_title LIKE '%".$args_query['s']."%') OR (p.post_excerpt LIKE '%".$args_query['s']."%'))");
        }

        if($post_type != 'eldinamo_avisos'){
            if(!empty($args_query)){
                $select->join(['tr'=>$this->prefix.'term_relationships'], 'p.ID = tr.object_id', []);
                $select->join(['tt'=>$this->prefix.'term_taxonomy'], 'tr.term_taxonomy_id = tt.term_taxonomy_id', []);
                $select->group('p.ID');
            }
        }else{
            $select->join(['tr'=>$this->prefix.'term_relationships'], 'p.ID = tr.object_id', [], 'left');
            $select->join(['tt'=>$this->prefix.'term_taxonomy'], 'tr.term_taxonomy_id = tt.term_taxonomy_id', [], 'left');
            $select->group('p.ID');
        }

        // CATEGORIA ID
        if( isset($args_query['category_name']) && !empty($args_query['category_name']) ){

            if($post_type == 'eldinamo_avisos')
                $select->where(['tt.taxonomy' => 'seccion-avisos']);

            $select->where(['tt.term_id' => $args_query['category_name']]);

            if( !isset($args_query['is_program']) ){
                $select->group('p.ID');
            }

        }

        // //EXCLUYE CATEGORIA ESPECIFICA
        // if( isset($args_query['cat_not_in']) && !empty($args_query['cat_not_in']) ){  
        //     $select->join(['t'=>$this->prefix.'terms'], 'tt.term_id = t.term_id', []);
        //     $select->where(['tt.taxonomy' => 'category']);
        //     $select->where->notEqualTo('tt.term_id', $args_query['cat_not_in']);
        // }


        // FORMATO ID
        if( isset($args_query['format_id']) ){

            $select->join(['tr'=>$this->prefix.'term_relationships'], 'p.ID = tr.object_id', []);
            $select->join(['tt'=>$this->prefix.'term_taxonomy'], new Expression('tr.term_taxonomy_id = tt.term_taxonomy_id AND tt.taxonomy="post_format"'), []);

            $select->where(['tt.term_id' => $args_query['format_id']]);
            $select->group('p.ID');
        }

        // PROGRAM ID
        if( isset($args_query['temporada']) ){
            $select->join(['pm'=>$this->prefix.'postmeta'], new Expression('p.ID = pm.post_id AND pm.meta_key="_temporada_capitulo"'), []);
            // $select->group('pm.meta_value');
        }


        // ID TAG
        if( isset($args_query['tag']) && !empty($args_query['tag']) ){

            $select->join(['tr2'=>$this->prefix.'term_relationships'], 'p.ID = tr2.object_id', []);
            $select->join(['tt2'=>$this->prefix.'term_taxonomy'], 'tr2.term_taxonomy_id = tt2.term_taxonomy_id', []);

            $select->where(['tt2.term_id' => $args_query['tag']]);
            $select->group('p.ID');

        }

        // ID COLUMNISTA
        if( isset($args_query['columnista']) && !empty($args_query['columnista']) ){

            $select->join(['t'=>$this->prefix.'terms'], 'tt.term_id = t.term_id', []);
            $select->where(['tt.taxonomy' => 'columnista']);
            $select->where(['t.term_id' => $args_query['columnista']]);

        }


        // ID TAG
        // if( isset($args_query['seccion']) && !empty($args_query['seccion']) ){

        //     $select->join(['tr3'=>$this->prefix.'term_relationships'], 'p.ID = tr3.object_id', []);
        //     $select->join(['tt3'=>$this->prefix.'terms'], 'tr3.term_taxonomy_id = tt3.term_id', []);
        //     $select->join(['ttt3'=>$this->prefix.'term_taxonomy'], 'tt3.term_id = ttt3.term_id', []);

        //     $select->where(['tt3.slug'      => $args_query['seccion']]);
        //     $select->where(['ttt3.taxonomy' => 'seccion_programa']);
        //     $select->group('p.ID');

        // }


        //ID AUTOR
        if( isset($args_query['author_name']) && !empty($args_query['author_name']) ){
            $select->where(['p.post_author' => $args_query['author_name']]);
            $select->where(new Expression('p.post_date > ?', '2024-01-24 00:00:00'));
        }

        // FECHAS
        if (!empty($args_query['avisos_date_from']) && !empty($args_query['avisos_date_until'])) {
            // Si vienen ambas fechas: desde y hasta
            $select->where->between('p.post_date', $args_query['avisos_date_from'], $args_query['avisos_date_until']);
        } elseif (!empty($args_query['avisos_date_from'])) {
            // Solo viene la fecha "desde"
            $select->where->greaterThanOrEqualTo('p.post_date', $args_query['avisos_date_from']);
        } elseif (!empty($args_query['avisos_date_until'])) {
            // Solo viene la fecha "hasta"
            $select->where->lessThanOrEqualTo('p.post_date', $args_query['avisos_date_until']);
        }


        if( isset($args_query['temporada']) && !empty($args_query['temporada']) )
            $select->where(['pm.meta_value' => $args_query['temporada']]);


        //POST TYPE
        if( !empty($post_type) ){

            $all_posttypes = array("post","noticieros-completos");

            if($post_type=="any"){
                $select->where->In('p.post_type',$all_posttypes);
            }
            else{
                $select->where(['p.post_type' => $post_type]);
            }


        }

        // $select->where->notIn('tt.term_id',[148]);

        //***********************************************************
        //POST NOT ID
        if( isset($args_query['post_not_id']) && is_array($args_query['post_not_id']) ){            
            $select->where->notIn('p.ID',$args_query['post_not_id']);
        }
        //***********************************************************

        // START Y LIMIT PARA PAGINAR
        if($start!==null && $limit!==null){
            $select->offset($start);
            $select->limit($limit);
        }
        else{
            $select->offset(0);
            $select->limit(6);
        }

        if( isset($args_query['is_program']) ){
            $select->order('pm.meta_value DESC');
        }
        else{
            if( isset($args_query['orderby']) && !empty($args_query['orderby']) )
                $select->order($args_query['orderby']);
            else 
                $select->order('p.post_date DESC');
        }

        $statement = $sql->prepareStatementForSqlObject($select);
        // var_dump($statement); die();
        $results   = $statement->execute();
        $resultSet = new ResultSet;
        $results   = $resultSet->initialize($results);
        return $results->toArray();

        
    }

    public function found() 
    {
        //UTILIZADO PARA OBTENER EL TOTAL DE RESULTADOS SEGUN LA OBTENCION DE RESULTADOS DEL METODO "ALL"
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array( new Expression('FOUND_ROWS() as total') ), '');
        $statement = $sql->prepareStatementForSqlObject($select);
        $result    = $statement->execute();
        $result    = $result->current();
        return (int)$result["total"];
    }

    public function get($ID=null, $post_name=null, $post_type='post', $post_parent=null ){

        if( empty($ID) && empty($post_name) )
            return false;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('ID','post_title','post_name'), 'p');
        $select->from(['p'=>$this->prefix.'posts']);


        if(!empty($ID))
            $select->where(['p.ID' => $ID]);

        if(!empty($post_name))
            $select->where(['p.post_name' => $post_name]);

        if(!empty($taxonomy))
            $select->where(['p.post_type' => $taxonomy]);

        if(!empty($post_parent))
            $select->where(['p.post_parent' => $post_parent]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();
        $results   = $results->current();

        return $results;
    }


    /*ONLY POST META VALUE*/
    public function get_post_meta( $post_id=null, $meta_key=null ){

        if($post_id===null or $meta_key===null)
            return false;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('meta_value'), 'pm');
        $select->from(['pm'=>$this->prefix.'postmeta']);


        $select->where(['pm.post_id'  => $post_id]);
        $select->where(['pm.meta_key' => $meta_key]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();
        $results   = $results->current();

        if(empty($results))
            return false;

        return $results['meta_value'];
    }


    /*ONLY PICTURY DATA*/
    public function getMainPicture( $post_id=null ){

        if($post_id===null)
            return false;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array(), 'pm');
        $select->from(['pm'=>$this->prefix.'postmeta']);
        $select->join(['p'=>$this->prefix.'posts'], 'pm.meta_value=p.ID', ['post_title','guid','ID','post_name']);


        $select->where(['pm.post_id'  => $post_id]);
        $select->where(['pm.meta_key' => '_thumbnail_id']);


        $select->order('p.post_date DESC');
        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        // var_dump($statement);
        $results   = $statement->execute();
        $results   = $results->current();

        return $results;
    }

    function getPostFormat($post_id=null){
        if($post_id===null)
            return false;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array(), 'tt');
        $select->from(['tt'=>$this->prefix.'term_taxonomy']);

        $select->join(['t'=>$this->prefix.'terms'], 'tt.term_taxonomy_id=t.term_id', ['slug']);
        $select->join(['tr'=>$this->prefix.'term_relationships'], 't.term_id=tr.term_taxonomy_id', []);


        $select->where(['tt.taxonomy'  => 'post_format']);
        $select->where(['tr.object_id' => $post_id]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        // var_dump($statement);
        $results   = $statement->execute();
        $results   = $results->current();

        $post_format = "standard";

        if($results){
                   
            if(isset($results["slug"])){
          
                $post_format = $results["slug"];

                $post_format = str_replace("post-format-","",$post_format);

            }
        }

        return $post_format;
    }
    
    function getPostFormat_RR($post_id=null){
        if($post_id===null)
            return false;

        $where = array();

        $where[] = "tt.taxonomy='post_format'";
        $where[] = "tr.object_id='".$post_id."'";

        //************************************
        //SQL
        $where_string = rtb_whereSql($where, 'AND');
        if( $where_string==false )
            return false;
        //************************************



        $sql="SELECT t.slug 
            FROM ".$this->prefix."term_taxonomy AS tt
            INNER JOIN ".$this->prefix."terms AS t ON tt.term_taxonomy_id=t.term_id 
            INNER JOIN ".$this->prefix."term_relationships AS tr ON t.term_id=tr.term_taxonomy_id 
            WHERE $where_string 
            LIMIT 1";


        if (!$resultado=mysqli_query($this->connDB, $sql)) {
            return false;
        }

        $post_format = "standard";

        if(mysqli_num_rows($resultado)>0){
            
            $datos = mysqli_fetch_assoc($resultado);
        
            if(isset($datos["slug"])){
          
                $post_format = $datos["slug"];

                $post_format = str_replace("post-format-","",$post_format);

            }
        }

        return $post_format;
    } 

}
?>