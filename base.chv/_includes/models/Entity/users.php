<?php 

// namespace models\Entity;

// use Zend\Db\Adapter\Adapter;
use Zend\Db\Sql\Sql;
use Zend\Db\ResultSet\ResultSet;


class modelUsers{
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


    public function get($ID=null, $user_nicename=null ){

        if( empty($ID) && empty($user_nicename) )
            return false;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('ID','display_name','user_nicename','user_email'), 'u');
        $select->from(['u'=>$this->prefix.'users']);


        if(!empty($ID))
            $select->where(['u.ID' => $ID]);

        if(!empty($user_nicename))
            $select->where(['u.user_nicename' => $user_nicename]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();
        $results   = $results->current();

        return $results;
    }


    /*ONLY POST META VALUE*/
    public function get_post_meta( $user_id=null, $meta_key=null ){

        if($user_id===null or $meta_key===null)
            return false;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('meta_value'), 'pm');
        $select->from(['pm'=>$this->prefix.'usermeta']);


        $select->where(['pm.user_id'  => $user_id]);
        $select->where(['pm.meta_key' => $meta_key]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();
        $results   = $results->current();

        if(empty($results))
            return false;

        return $results['meta_value'];
    }


}

