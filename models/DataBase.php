<?php
 class DataBase{
## Conexion Azure
public static function connection(){
            $hostname = "serverti.mysql.database.azure.com";
            $port = "3306";
            $database = "db_inventory";
            $username = "adminestruc";
            $password = "Estructura1";
            $options = array(
                PDO::MYSQL_ATTR_SSL_CA=>__DIR__ . 'assets/_docs_/DigiCertGlobalRootG2.crt.pem'
            );
            $pdo = new PDO("mysql:host=$hostname;port=$port;dbname=$database;charset=utf8",$username,$password,$options);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
}

 }
    // class DataBase{
    //     #  Conexión Local
    //     public static function connection(){
    //         $hostname = "localhost";
    //         $port = "3306";
    //         $database = "db_inventory";
    //         $username = "root";
    //         $password = "";
	// 		$pdo = new PDO("mysql:host=$hostname;port=$port;dbname=$database;charset=utf8",$username,$password);
	// 		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	// 		return $pdo;
	// 	}
	// }
?>