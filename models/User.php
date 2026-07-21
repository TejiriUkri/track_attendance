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



public function Addamin($datas){
    // prepare Query
    $this->db->query('INSERT INTO users (firstname, lastname, email, phoneNO, country, state, role, password, companyName) VALUES (:firstname, :lastname, :email, :phoneNO, :country, :state, :role, :password, :companyName)');
    
    // Bind Values
    $this->db->bind(':firstname', $datas['firstname']);	
    $this->db->bind(':lastname', $datas['lastname']);
    $this->db->bind(':email', $datas['email']);	
    $this->db->bind(':phoneNO', $datas['phoneNO']);	
	$this->db->bind(':country', $datas['country']);	
    $this->db->bind(':state', $datas['state']);	
    $this->db->bind(':role', $datas['role']);	
    $this->db->bind(':password', $datas['password']);	
    $this->db->bind(':companyName', $datas['companyName']);	

    // Execute
    if ($this->db->execute()) {
        return $this->db->lastInsertId();
    } else {
        return false;
    }
}


public function Addcompanies($new_user_id, $company_name){
    // prepare Query
    $this->db->query('INSERT INTO companies(user_id, company_name) VALUES (:user_id, :company_name)');
        // Bind Values
    $this->db->bind(':user_id', $new_user_id);	
    $this->db->bind(':company_name', $company_name);
   
    // Execute
    if ($this->db->execute()) {
        return true;
    } else {
        return false;
    }
}




public function ImportedUsers($data){
	 // prepare Query	
		$this->db->query('INSERT INTO users(firstname,lastname,address,email,birthday,phoneNO,status,Date_added,gender,department,image,role,companyName) VALUES(:firstname,:lastname,:address,:email,:birthday,:phoneNO,:status,:Date_added,:gender,:department,:image,:role,:companyName)');


if (empty($data['email'])) {
    throw new Exception("Email cannot be null — check input data before inserting.");
    }
		// Bind Values
	$this->db->bind(':firstname',$data['firstname']);	
	$this->db->bind(':lastname',$data['lastname']);	
	$this->db->bind(':address',$data['address']);	
	$this->db->bind(':email',$data['email']);	
	$this->db->bind(':birthday',$data['birthday']);	
	$this->db->bind(':phoneNO',$data['phoneNO']);
	$this->db->bind(':status',$data['status']);
	$this->db->bind(':Date_added',$data['Date_Added']);
	$this->db->bind(':gender',$data['gender']);
	$this->db->bind(':department',$data['department']);
	$this->db->bind(':image',$data['image']);
	$this->db->bind(':role',$data['role']);
	$this->db->bind(':companyName',$data['companyName']);
		

// Execute	

if ($this->db->execute()) {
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

public function forgot_password($email, $token){
	 // prepare Query	
	$this->db->query('INSERT INTO forgot_password(email,token) VALUES(:email, :token)');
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

public function markTokenAsUsed($token) {
    $sql = "UPDATE create_password SET is_used = 1 WHERE token = :token";
    
    $this->db->query($sql);
    $this->db->bind(':token', $token);
    
    return $this->db->execute();
}
    
public function getToken($token){


	$this->db->query('SELECT * FROM create_password WHERE token = :token ');
	$this->db->bind(':token', $token);	

	$result = $this->db->resultset();	
	return $result;	
}
    
public function getTokenDetails($token) {
        // Query to find the token record
        $sql = "SELECT email, is_used, token, created_at FROM create_password WHERE token = :token LIMIT 1";    
        $this->db->query($sql);
        $this->db->bind(':token', $token);
        
        // Return the single row as an associative array
        return $this->db->single(); 
    }    

public function storedPassword($email){


	$this->db->query('SELECT * FROM users WHERE email = :email ');
	$this->db->bind(':email', $email);	

	$result = $this->db->resultset();	
	return $result;	
}

public function countUsers($email){

	$this->db->query('SELECT * FROM users WHERE email = :email ');
	$this->db->bind(':email', $email);	

	$result = $this->db->rowCount();
	return $result;	
}



public function CountNotAdmin($companyName,$Admin){


	$this->db->query("SELECT * FROM users WHERE companyName = :companyName AND role != :Admin ");
	$this->db->bind(':companyName',$companyName);	
	$this->db->bind(':Admin',$Admin);	

	$result = $this->db->rowCount();

	return $result;	

}	


public function users($companyName,$Admin,$limit = null){


		$this->db->query("SELECT * FROM users WHERE companyName = :companyName AND role != :Admin LIMIT " . $limit);
		$this->db->bind(':companyName',$companyName);	
		$this->db->bind(':Admin',$Admin);	

		$result = $this->db->resultset();	
		return $result;	


	}

public function GetAllusers($companyName,$Admin){


		$this->db->query("SELECT * FROM users WHERE companyName = :companyName AND role != :Admin ");
		$this->db->bind(':companyName',$companyName);	
		$this->db->bind(':Admin',$Admin);	

		$result = $this->db->resultset();	
		return $result;	


	}


public function Getuser($email,$storedPassword){

	$this->db->query('SELECT * FROM users WHERE email = :email AND password = :storedPassword');
	$this->db->bind(':email', $email);
	$this->db->bind(':storedPassword', $storedPassword);	

	$result = $this->db->resultset();	
	return $result;	
}


public function CountUserRow($email,$storedPassword){

	$this->db->query('SELECT * FROM users WHERE email = :email AND password = :storedPassword');
	$this->db->bind(':email', $email);	
	$this->db->bind(':storedPassword', $storedPassword);	

		$result = $this->db->rowCount();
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

 public function updateWorkHour($start,$close,$companyName,$mail){

	$this->db->query('UPDATE customer SET start = :start, close = :close WHERE subcriber = :companyName AND subcriber_email =  :mail');
	$this->db->bind(':start', $start);	
	$this->db->bind(':close', $close);	
	$this->db->bind(':companyName', $companyName);	
	$this->db->bind(':mail', $mail);	
if($this->db->execute()){
		return true;
	}else{
		return false;
	}
}


public function countEmail($token){
		$this->db->query('SELECT * FROM create_password WHERE token = :token ');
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


// public function removeuser($email){
// 	 // prepare Query	
// 	$this->db->query('DELETE FROM users WHERE email = :email');
// 	// Bind Values	
// 	$this->db->bind(':email',$email);		
// // Execute	
// if($this->db->execute()){
// 		return true;
// 	}else{
// 		return false;
// 	}	
// }   

public function getForget_password($token){
	 // prepare Query	
	$this->db->query('SELECT email FROM forgot_password WHERE token = :token');
	// Bind Values	
	$this->db->bind(':token',$token);
	$result = $this->db->resultset();	
	
	return $result;				
	
}


public function getQrcode($codeString, $company){
	 // prepare Query	
	$this->db->query('SELECT * FROM users WHERE email = :codeString AND companyName = :company');
	// Bind Values	
	$this->db->bind(':codeString',$codeString);
	$this->db->bind(':company',$company);
	$result = $this->db->resultset();	
	
	return $result;				
	
}

public function countQrcode($codeString, $company){
	 // prepare Query	
	$this->db->query('SELECT * FROM users WHERE email = :codeString AND companyName = :company');
	// Bind Values	
	$this->db->bind(':codeString',$codeString);
	$this->db->bind(':company',$company);
	$result = $this->db->rowCount();
	
	return $result;				
	
}

public function CountForget_password($token){
	 // prepare Query	
	$this->db->query('SELECT email FROM forgot_password WHERE token = :token');
	// Bind Values	
	$this->db->bind(':token',$token);
	$result = $this->db->rowCount();
	
	return $result;				
	
}


 public function updatepassword($password,$mail){

	$this->db->query('UPDATE users SET password = :password WHERE email = :mail ');
	$this->db->bind(':password', $password);	
	$this->db->bind(':mail', $mail);	
if($this->db->execute()){
		return true;
	}else{
		return false;
	}
}


public function removeforgottentoken($token){
	 // prepare Query	
	$this->db->query('DELETE FROM forgot_password WHERE token = :token');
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