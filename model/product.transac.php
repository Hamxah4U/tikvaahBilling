<?php
  require 'Database.php';

  if($_SERVER['REQUEST_METHOD'] == 'POST'){
    session_start();
    $errors = [];
    $success = [];

    $customername = htmlspecialchars($_POST['customername']);
    $dpt = htmlentities($_POST['dpt']);
    $product = isset($_POST['product']) ? htmlspecialchars($_POST['product']) : '';
    $tcode = htmlspecialchars($_POST['tcode']);
    $price = htmlspecialchars($_POST['cprice']);
    $nhisno = htmlspecialchars($_POST['nhisno']);
    $user = $_SESSION['email'];
    $issuedqty = htmlentities($_POST['issuedqty']);
    $purchaseprice = htmlspecialchars($_POST['purchaseprice']);

    $TestProduct = 29;

    $stmtExist = $db->checkExist('SELECT `tCode`, `tDepartment`, `Product` FROM `transaction_tbl` WHERE `tCode` = :tCode AND `tDepartment` = :tdpt AND `Product` = :Product',[':tCode' => $tcode, ':tdpt' => $dpt, ':Product' => $product ]);
    $proExist = $stmtExist->rowCount();

    $stmtqty = $db->checkExist('SELECT * FROM `supply_tbl` WHERE `Department` = :dpt AND `SupplyID` = :ProductName', [
      ':dpt' => $dpt,
      ':ProductName' => $product
    ]);
      $row = $stmtqty->fetch(PDO::FETCH_ASSOC);
    

    if($proExist > 0){
      $errors['proExist'] = 'Product already on the list!';
    }

    if(!empty($issuedqty) && intval($issuedqty) <= 0){
      $errors['issuedqty_'] = 'Issued quantity cannot be less than or equal to 0';
    }

    if(empty(trim($issuedqty))){
      $errors['issuedqty'] = 'Issued quantity is required';
    }

    if ($product == '--choose--' || empty($product)) {
      $errors['product'] = 'Product is required!';
    }

    if(empty(trim($price ))){
      $errors['price'] = 'Price is required!';
    }   

    if(empty(trim($customername))){
      $errors['customer'] = 'Customer name is required!';
    }

    if(empty($errors)){
      $amount =  $price * $issuedqty;
      $stmt = $db->conn->prepare("INSERT INTO tikvaah_transaction (code, customer_name, `service`, price, qty, tdate, ttime, tuser)
      VALUES(:tcode, :customer_name, :product, :price, :qty, CURDATE(), CURRENT_TIME(), :tuser  ) ");
      $stmt->bindParam(':tcode', $tcode, PDO::PARAM_STR);
      $stmt->bindParam(':customer_name', $customername, PDO::PARAM_STR);
      $stmt->bindParam(':product', $product, PDO::PARAM_STR);
      $stmt->bindParam(':price', $price, PDO::PARAM_INT);
      $stmt->bindParam(':qty', $issuedqty);
      $stmt->bindParam(':tuser', $user);
      $result = $stmt->execute();
    }

    if(count($errors) > 0){
      echo json_encode([
        'status' => false,
        'errors' => $errors,
      ]);
    }else{
      echo json_encode([
        'status' => true,
        'success' => $success,
      ]);
    }
  }
?>