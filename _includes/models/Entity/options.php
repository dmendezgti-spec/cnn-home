<?php 

// namespace models\Entity;

// use Zend\Db\Adapter\Adapter;
use Zend\Db\Sql\Sql;
use Zend\Db\ResultSet\ResultSet;

class modelOptions{
    public $prefix;
    private $adapter;   

    function __construct($adapter=null, $prefix='wp_')
    {
        if(empty($adapter))
            throw new Exception('No se proporcionó el adaptador');

        $this->adapter = $adapter;
        $this->prefix  = $prefix;
    }


    function setPrefix($prefix='wp_'){
        $this->prefix = $prefix;
    }


    public function getValue($option_name=null, $return=false){

        if(empty($option_name))
            return $return;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('option_value'), 'op');
        $select->from(['op'=>$this->prefix.'options']);

        $select->where(['op.option_name' => $option_name]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();
        $results   = $results->current();

        if(empty($results) || !isset($results['option_value']))
            return $return;

        return $results['option_value'];
    }

    public function getID($option_value=null, $return=false){

        if(empty($option_value))
            return $return;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('option_id'), 'op');
        $select->from(['op'=>$this->prefix.'options']);

        $select->where(['op.option_value' => $option_value]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();
        $results   = $results->current();

        if(empty($results) || !isset($results['option_id']))
            return $return;

        return $results['option_id'];
    }

    public function getValueID($option_id=null, $return=false){

        if(empty($option_id))
            return $return;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('option_value'), 'op');
        $select->from(['op'=>$this->prefix.'options']);

        $select->where(['op.option_id' => $option_id]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();
        $results   = $results->current();

        if(empty($results) || !isset($results['option_value']))
            return $return;

        return $results['option_value'];
    }
    
}
