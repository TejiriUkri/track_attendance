<?php

/**
 * 
 */
class User{

private $db;

	public function __construct(){
		$this->db = new Database;
	}


public function addUser($data){
	 // prepare Query	
	$this->db->query('INSERT INTO users(email,companyName) VALUES(:email, :companyName)');
	// Bind Values	
	$this->db->bind(':email',$data['email']);	
	$this->db->bind(':companyName',$data['companyName']);	
// Execute	
if ($this->db->execute()){
		return true;
	}else{
		return false;
	}	
}

public function create_password($email, $token){
	 // prepare Query	
	$this->db->query('INSERT INTO create_password(email,token) VALUES(:email, :token)');
	// Bind Values	
	$this->db->bind(':email',$email);	
	$this->db->bind(':token',$token);	
// Execute	
if($this->db->execute()){
		return true;
	}else{
		return false;
	}	
}


public function getToken($token){


	$this->db->query('SELECT * FROM create_password WHERE token = :token ');
	$this->db->bind(':token', $token);	

	$result = $this->db->resultset();	
	return $result;	
}




 public function updateUser($Firstname,$Lastname,$Admin,$password,$company,$mail){

	$this->db->query('UPDATE users SET firstname = :Firstname, lastname = :Lastname, role = :Admin, password = :password, companyName = :company WHERE email = :mail');
	$this->db->bind(':Firstname', $Firstname);	
	$this->db->bind(':Lastname', $Lastname);	
	$this->db->bind(':Admin', $Admin);	
	$this->db->bind(':password', $password);	
	$this->db->bind(':company', $company);	
	$this->db->bind(':mail', $mail);	
if($this->db->execute()){
		return true;
	}else{
		return false;
	}
}



public function countEmail($token){
		$this->db->query('SELECT email FROM create_password WHERE token = :token ');
		$this->db->bind(':token',$token);	

		$result = $this->db->rowCount();

		return $result;		
	}




public function removeuser($email){
	 // prepare Query	
	$this->db->query('DELETE FROM users WHERE email = :email');
	// Bind Values	
	$this->db->bind(':email',$email);		
// Execute	
if($this->db->execute()){
		return true;
	}else{
		return false;
	}	
}

public function removetoken($token){
	 // prepare Query	
	$this->db->query('DELETE FROM create_password WHERE token = :token');
	// Bind Values	
	$this->db->bind(':token',$token);		
// Execute	
if($this->db->execute()){
		return true;
	}else{
		return false;
	}	
}




public function users_count($email){

		$this->db->query('SELECT * FROM users WHERE email = :email ');
		$this->db->bind(':email',$email);	

		$result = $this->db->rowCount();

		return $result;		
	}


}