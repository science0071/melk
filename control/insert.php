<?php
//include('../dataBase/db.php');
include('../dataBase/Database.php');
use Database\Database;

session_start();

class Mydb extends Database
  {

    public function runQuery(){
      $sql1 = "INSERT INTO `data`(`address`, `area`, `price`, `year`) VALUES (? , ? , ?, ?)";

      $params =
      [
        $_POST['address'],
        $_POST['area'],
        $_POST['price'],
        $_POST['year']
     ];


      $stmt=$this->executeStatement($sql1,$params);
      //var_dump($stmt);
      
      if ($stmt) 
      {
        if($stmt->affected_rows==1)
            {
              $_SESSION['status'] = 'اطلاعات با موفقیت ثبت شد';
              echo '<meta http-equiv="refresh" content="0; url=../index.php">';   
            }
            else
            {
              echo "Query executed but no rows were inserted.";
            }
      }else
      {
        echo "Error executing query: " . $this->connection->error;
      }
      
      
      
    
    }//end_runQuery
  }//endOfClass





if(isset($_POST['address']) && isset($_POST['area']) && isset($_POST['price'])&& isset($_POST['year']))
{
  $db = new Mydb;
  $db->runQuery();  
}
else 
{
    // نمایش خطا در صورت عدم موفقیت
    echo "Error: All form fields must be filled.";
}



// if(isset($_POST['address']) && isset($_POST['area']) && isset($_POST['price'])&& isset($_POST['year']))
// {
//   $address=$_POST['address'];
//   $area=$_POST['area'];
//   $price=$_POST['price'];
//   $year=$_POST['year'];

//   $sql = mysqli_query($db,"INSERT INTO `data`(`address`, `area`, `price`, `year`) VALUES ('$address' , '$area' , '$price', '$year')" );

  
//   if($sql){
//     $_SESSION['status'] = 'اطلاعات با موفقیت ثبت شد';
//     echo '<meta http-equiv="refresh" content="0; url=../index.php">';
// } else {
//     // نمایش خطا در صورت عدم موفقیت
//     echo "خطا در ذخیره اطلاعات: " . mysqli_error($db);
// }
// }


?>