<?php

class Users_Model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
    }

    /*tabloya veri ekleme  */
    
    public function add($data=array())
    {
       return $this->db->insert("users",$data);
    }

}    

?>