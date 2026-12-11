<?php
     $host = "localhost";
     $user = "root";
     $pass = "";
     $db = "db_web_fadly";


//     public function __construct(){
//         $this->conn = new mysqli($this->host, $this->user,$this->pass,$this->db);
//         if($this->conn->connect_error):
//             die('gagal terkoneksi');
//         else: echo 'terhubung ke databse ' .$this->db;
//         endif;
//     }

//     public function getConnection(){
//         return $this->conn;
//     }
// }

// $tesKoneksi = new Connection();
// $tesKoneksi->getConnection();


$conn = mysqli_connect($host,  $user, $pass, $db);

if (!$conn){
    die("Koneksi database GAGAL!!!!!!!" . mysqli_connect_error());
}
?>