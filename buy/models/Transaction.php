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
 

public function updatetransaction($data) {
    // prepare Query - We use the reference to locate the transaction record
    $this->db->query('UPDATE transaction 
                      SET id = :id, 
                          subcriber = :subcriber, 
                          access_code = :access_code, 
                          amount = :amount, 
                          plan = :plan 
                      WHERE reference = :reference');

    // Bind Values
    $this->db->bind(':id', $data['id']);	
    $this->db->bind(':subcriber', $data['subcriber']);	
    $this->db->bind(':access_code', $data['access_code']);	
    $this->db->bind(':reference', $data['reference']); // Used in the WHERE clause	
    $this->db->bind(':amount', $data['amount']);	
    $this->db->bind(':plan', $data['plan']);	

    // Execute
    if ($this->db->execute()) {
        return true;
    } else {
        return false;
    }	
}    
    
}