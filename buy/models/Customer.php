<?php

/**
 * 
 */
class Customer{

private $db;

	public function __construct(){
		$this->db = new Database;
	}



public function UpdateadminCustomer($companyName,$category,$mail){

	$this->db->query('UPDATE customer SET subcriber = :companyName, CompanyCategory = :category WHERE subcriber_email = :mail');
	$this->db->bind(':companyName', $companyName);	
	$this->db->bind(':category', $category);	
	$this->db->bind(':mail', $mail);	
if($this->db->execute()){
		return true;
	}else{
		return false;
	}
}




	public function addCustomer($data){
	 // prepare Query	
		$this->db->query('INSERT INTO customer (subcriber,subcriber_email,access_code,reference,amount,plan,setup_already,start,close,updated_at,sub_plan) VALUES(:subcriber,:subcriber_email,:access_code,:reference,:amount,:plan,:setup_already,:start,:close,:updated_at,:sub_plan)');

		// Bind Values
//	$this->db->bind(':id',$data['id']);	
	$this->db->bind(':subcriber',$data['subcriber']);	
	$this->db->bind(':subcriber_email',$data['subcriber_email']);	
	$this->db->bind(':access_code',$data['access_code']);	
	$this->db->bind(':reference',$data['reference']);	
	$this->db->bind(':amount',$data['amount']);
	$this->db->bind(':plan',$data['plan']);
	$this->db->bind(':setup_already',$data['setup']);
	$this->db->bind(':start',$data['start']);
	$this->db->bind(':close',$data['close']);
	$this->db->bind(':updated_at',$data['updated_at']);
	$this->db->bind(':sub_plan',$data['sub_plan']);
		

// Execute	

if ($this->db->execute()) {
		return true;
	}else{
		return false;
	}	



	}

    

public function subcription($id, $access_code, $reference, $amount, $plan, $updated_at, $sub_plan) {
    
    try {
        // Prepare the query
$this->db->query('UPDATE customer SET access_code = :access_code,reference = :reference,amount = :amount,plan = :plan, sub_plan = :sub_plan, updated_at = :updated_at WHERE id = :id');

        // Bind values
        $this->db->bind(':id', $id);
        $this->db->bind(':access_code', $access_code);
        $this->db->bind(':reference', $reference);
        $this->db->bind(':amount', $amount);
        $this->db->bind(':plan', $plan);
        $this->db->bind(':updated_at', $updated_at);
		$this->db->bind(':sub_plan', $sub_plan);

        // Execute and confirm success
        if ($this->db->execute()) {
            return true;
        } else {
            echo "❌ No rows updated — check your ID or values.";
            return false;
        }

    } catch (PDOException $e) {
        echo "⚠️ Database Error: " . $e->getMessage();
        return false;
    }
}
 
  
    
public function updatecustomer($category,$mail){

	$this->db->query('UPDATE customer SET CompanyCategory = :category WHERE subcriber_email = :mail');
	$this->db->bind(':category', $category);	
	$this->db->bind(':mail', $mail);	
if($this->db->execute()){
		return true;
	}else{
		return false;
	}
}

    
	public function customer_count($email){

		$this->db->query('SELECT * FROM customer WHERE subcriber_email = :email');
		$this->db->bind(':email',$email);	

		$result = $this->db->rowCount();

		return $result;		
	}	



 public function confirm_subscribers($subcriber,$email){

		$this->db->query('SELECT * FROM customer WHERE subcriber = :subcriber AND subcriber_email = :email');
		$this->db->bind(':subcriber', $subcriber);	
		$this->db->bind(':email',$email);	

		$result = $this->db->rowCount();

		return $result;		
	}



	public function Getcustomer($email){


		$this->db->query('SELECT * FROM customer WHERE subcriber_email = :email ');
		$this->db->bind(':email',$email);	

		$result = $this->db->resultset();	
		return $result;	

	}

	public function Countattendance($companyName){


		$this->db->query('SELECT * FROM attendance WHERE companyName = :companyName ');
		$this->db->bind(':companyName',$companyName);	

		$result = $this->db->rowCount();

		return $result;	

	}	

	public function Getattendance($companyName,$limit){


		$this->db->query('SELECT * FROM attendance WHERE companyName = :companyName ORDER BY status_date DESC LIMIT ' . $limit);
		$this->db->bind(':companyName',$companyName);	

		$result = $this->db->resultset();	
		return $result;	


	}


public function removecompany($email){
	 // prepare Query	
	$this->db->query('DELETE FROM customer WHERE subcriber_email = :email');
	// Bind Values	
	$this->db->bind(':email',$email);		
// Execute	
if($this->db->execute()){
		return true;
	}else{
		return false;
	}	
}
public function companyname($email){
	 // prepare Query
	$this->db->query('SELECT * FROM customer WHERE subcriber_email = :email');
	// Bind Values	
	$this->db->bind(':email',$email);		
	
	$result = $this->db->resultset();	
	return $result;	
	
}



    



}