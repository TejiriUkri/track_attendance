<?php 

/**
 * 
 */
class Transaction{
	
 private $db;

  public function __construct(){
		$this->db = new Database;
	}



  public function  addtransaction($data){

  	$this->db->query('INSERT INTO transaction(id,subcriber,access_code,reference,amount,plan) VALUES(:id,:subcriber,:access_code,:reference,:amount,:plan)');

  	$this->db->bind(':id',$data['id']);	
  	$this->db->bind(':subcriber',$data['subcriber']);	
  	$this->db->bind(':access_code',$data['access_code']);	
  	$this->db->bind(':reference',$data['reference']);	
  	$this->db->bind(':amount',$data['amount']);	
  	$this->db->bind(':plan',$data['plan']);	


  	if ($this->db->execute()) {
		return true;
	}else{
		return false;
	}	

  }



 public function confirm_transaction($id){

    $this->db->query('SELECT * FROM transaction WHERE id = :id');
    $this->db->bind(':id', $id);  

    $result = $this->db->rowCount();

    return $result;   
  }
 

}