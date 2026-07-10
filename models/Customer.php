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
		$this->db->query('INSERT INTO customer (subcriber,subcriber_email,access_code,reference,amount,plan,setup_already,start,close) VALUES(:subcriber,:subcriber_email,:access_code,:reference,:amount,:plan,:setup_already,:start,:close)');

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
		

// Execute	
if ($this->db->execute()) {
		return true;
	}else{
		return false;
	}	



	}

    

public function subcription($id, $access_code, $reference, $amount, $plan, $updated_at) {
    
    try {
        // Prepare the query
$this->db->query('UPDATE customer SET access_code = :access_code,reference = :reference,amount = :amount,plan = :plan,updated_at = :updated_at WHERE id = :id');

        // Bind values
        $this->db->bind(':id', $id);
        $this->db->bind(':access_code', $access_code);
        $this->db->bind(':reference', $reference);
        $this->db->bind(':amount', $amount);
        $this->db->bind(':plan', $plan);
        $this->db->bind(':updated_at', $updated_at);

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
        $this->db->execute();
		$result = $this->db->rowCount();

		return $result;		
	}	



 public function confirm_subscribers($subcriber,$email){

		$this->db->query('SELECT * FROM customer WHERE subcriber = :subcriber AND subcriber_email = :email');
		$this->db->bind(':subcriber', $subcriber);	
		$this->db->bind(':email',$email);	
        $this->db->execute();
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

	$this->db->query('SELECT a.id 
					FROM attendance a
					INNER JOIN users u ON a.userid = u.ID
					WHERE u.companyName = :companyName');

	$this->db->bind(':companyName', $companyName);	

		$result = $this->db->rowCount();

		return $result;	

	}	

	public function Getattendance($companyName,$limit){

$this->db->query('SELECT a.id, a.time_clock_in, a.time_clock_out, a.log_date, a.status_date, a.status, u.firstname, u.lastname, u.department 
                  FROM attendance a
                  INNER JOIN users u ON a.userid = u.ID
                  WHERE u.companyName = :companyName 
                  ORDER BY a.log_date DESC, a.time_clock_in DESC 
                  LIMIT ' . $limit);
$this->db->bind(':companyName', $companyName);
		$result = $this->db->resultset();	
		return $result;	
	}


	public function ExportDbAttendance($companyName){

$this->db->query('SELECT a.id, a.time_clock_in, a.time_clock_out, a.log_date, a.status_date, a.status, u.firstname, u.lastname, u.department, u.role 
                  FROM attendance a
                  INNER JOIN users u ON a.userid = u.ID
                  WHERE u.companyName = :companyName 
                  ORDER BY a.log_date DESC, a.time_clock_in');
$this->db->bind(':companyName', $companyName);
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