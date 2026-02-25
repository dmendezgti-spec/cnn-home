<?php 

// namespace models\Entity;

// use Zend\Db\Adapter\Adapter;
use Zend\Db\Sql\Sql;
use Zend\Db\ResultSet\ResultSet;
use Zend\Db\Sql\Predicate\Expression;

class modelStats{
    public $prefix;
    private $adapter;   

    function __construct($adapter=null, $prefix='')
    {
        if(empty($adapter))
            throw new Exception('No se proporcionó el adaptador');

        $this->adapter = $adapter;
        $this->prefix  = $prefix;
    }


    public function setPrefix($prefix=''){
        $this->prefix = $prefix;
    }


    public function get($id_post=null){

        if(empty($id_post))
            return false;
        
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select->columns(array('ID','count'), 's');
        $select->from(['s'=>$this->prefix.'stats']);
        
        if(!empty($id_post))
            $select->where(['s.ID' => $id_post]);

        $select->limit(1);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results   = $statement->execute();
        $results   = $results->current();

        if(empty($results) || !isset($results['count']))
            return $return;

        return $results['count'];
    }

    public function update($id_post=null) 
    {
        if(empty($id_post))
            return false;

        $sql    = new Sql($this->adapter);
        $update = $sql->update();
        $update->table('stats');
        $update->set(['count' =>  new Expression('count + 1') ]);

        $update->where(['ID' => $id_post]);

        $statement = $sql->prepareStatementForSqlObject($update);
        $statement->execute();

    }

    public function add($id_post) 
    {
        if(empty($id_post))
            return false;

        $sql    = new Sql($this->adapter);
        $insert = $sql->insert();
        $insert->into('stats');
        $insert->values(['ID' => $id_post , 'count' => 1]);
        $statement = $sql->prepareStatementForSqlObject($insert);
        $statement->execute();
    }


    
}
