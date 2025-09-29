<?php
    class Database{
      public $conn;
      public function __construct()
      {
        $dsn = 'mysql:host=localhost;dbname=shafa'; //sfgeorgn_shafabillingdb  billing_db
          $dbuser = 'root';
          $dbpass = '';
          try {
            $this->conn = new PDO($dsn, $dbuser, $dbpass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            //echo 'connected';
          } catch (PDOException $e) {
            die("DB Connection failed:" .$e->getMessage());
          }         
      }

      public function query($sql){
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt;
      }

      public function checkExist($sql, $param = []){
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($param);
        return $stmt;
      }
    }

    $db = new Database();
    $storeName = 'Shafa Fertilizer Global Enterprise';
    $subhead = 'Agro-allied, General Merchandise & General Supply of Goods';
    $state = 'Address: B277 Wunti Street, Bauchi State.';
    $phone = '+2348032987462 | +2347066646961';
?>