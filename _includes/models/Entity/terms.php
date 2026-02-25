<?php 

// namespace models\Entity;

// use Zend\Db\Adapter\Adapter;
use Zend\Db\Sql\Sql;
use Zend\Db\ResultSet\ResultSet;
use Zend\Db\Sql\Predicate\Expression;

class modelTerms{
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


    public function all( $taxonomy='category', $parent=null , $termeta=null, $termeta_value=null, $start=null, $limit=null){

        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('term_id', 'name', 'slug'), 't');
        $select->from(['t'=>$this->prefix.'terms']);
        $select->join(['tt'=>$this->prefix.'term_taxonomy'], 't.term_id=tt.term_id', ['description']);

        $select->quantifier(new Expression('SQL_CALC_FOUND_ROWS') );

        if (isset($termeta) && isset($termeta_value)){
            $select->join(['tm'=>$this->prefix.'termmeta'], 't.term_id = tm.term_id', [] , $select::JOIN_LEFT);

            if ($termeta == '_dps_extra_categoria__template' && ($termeta_value == 2 || $termeta_value == 3)) {
                $select->join(['tm2'=>$this->prefix.'termmeta'], new Expression('t.term_id = tm2.term_id AND tm2.meta_key="_dps_extra_categoria__orden_en_categoria_padre" AND tm2.meta_value > 0'));
            }
        }

        if(!empty($taxonomy))
            $select->where(['tt.taxonomy' => $taxonomy]);

        if(!empty($parent))
            $select->where(['tt.parent' => $parent]);

        if (isset($termeta) && isset($termeta_value)){
            $select->where(['tm.meta_key'   => $termeta]);
            $select->where(['tm.meta_value' => $termeta_value]);
        }

        // START Y LIMIT PARA PAGINAR
        if($start!==null && $limit!==null){
            $select->offset($start);
            $select->limit($limit);
        }

        $select->order('t.name ASC');

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();

        $resultSet = new ResultSet;
        $results   = $resultSet->initialize($results);
        return $results->toArray();
    }


    public function get($term_id=null, $slug=null, $taxonomy='category', $parent=null ){

        if( empty($term_id) && empty($slug) )
            return false;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('term_id','name','slug'), 't');
        $select->from(['t'=>$this->prefix.'terms']);
        $select->join(['tt'=>$this->prefix.'term_taxonomy'], 't.term_id=tt.term_id', ['description','parent']);

        if(!empty($term_id))
            $select->where(['t.term_id' => $term_id]);

        if(!empty($slug))
            $select->where(['t.slug' => $slug]);

        if(!empty($taxonomy))
            $select->where(['tt.taxonomy' => $taxonomy]);

        if(!empty($parent))
            $select->where(['tt.parent' => $parent]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();
        $results   = $results->current();

        return $results;
    }



    public function term_post($limit=null, $post_id=null, $taxonomy='category', $parent=null ){

        if(empty($post_id))
            return false;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('object_id'), 'tr');
        $select->from(['tr'=>$this->prefix.'term_relationships']);
        $select->join(['tt'=>$this->prefix.'term_taxonomy'], 'tr.term_taxonomy_id=tt.term_taxonomy_id', ['description']);
        $select->join(['t'=>$this->prefix.'terms'], 't.term_id=tt.term_id', ['term_id','name','slug']);

        $select->where(['tr.object_id' => $post_id]);

        if(!empty($taxonomy))
            $select->where(['tt.taxonomy' => $taxonomy]);

        if(!empty($parent))
            $select->where(['tt.parent' => $parent]);

        if(!empty($limit))
            $select->limit($limit);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();

        if(!empty($limit) && (int)$limit==1 ){
            $results = $results->current();//array asociativo
        }
        else{
            $resultSet = new ResultSet;
            $results   = $resultSet->initialize($results);//multi array
            $results   = $results->toArray();
        }

        return $results;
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

    /*ONLY POST META VALUE*/
    public function get_term_meta( $term_id=null, $meta_key=null ){

        if($term_id===null or $meta_key===null)
            return false;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('meta_value'), 'tm');
        $select->from(['tm'=>$this->prefix.'termmeta']);


        $select->where(['tm.term_id'  => $term_id]);
        $select->where(['tm.meta_key' => $meta_key]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();
        $results   = $results->current();

        if(empty($results))
            return false;

        return $results['meta_value'];
    }

    
}
