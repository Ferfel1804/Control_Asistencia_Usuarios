 
<?php
	
 	session_start();
	
	$BD='control_a_u_2026';
	$User='root';
	$Cont='';
	$ip='127.0.0.1:3308';



	$mysqli=new mysqli("$ip","$User","$Cont","$BD"); 
	
	if(mysqli_connect_errno()){
		echo 'Conexion Fallida : ', mysqli_connect_error();
		exit();
	}

	 if (!$mysqli->set_charset("utf8")) {
        printf("Error loading character set utf8: %s\n", $mysqli->error);
    } else {
         $mysqli->character_set_name();
    }
?>


-->


