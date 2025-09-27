<?php
  header('Content-Type: application/json; charset=UTF-8');
  include('../dataBase/db.php');

  include('../dataBase/Database.php');
use Database\Database;

class Mydb extends Database
{
  public function search()
  {
    $params=[$_GET['val']];
    // $params=["شهران"];
    $sql="SELECT * FROM `data` WHERE address = ?";
    $stmt=$this->executeStatement($sql,$params);
    $result = $stmt->get_result();

    if($result->num_rows<=0)
        {
         $response =[
             'status'=>'error',
             'message'=>'no record exists in dbs'
         ];
        }else
        {
            $response=[];
            $out=[];
             while($row = $result->fetch_assoc())
              {
                  $out[]=$row;   
              }

              $response = json_encode($out);
              echo $response;
        }
  }//end_fun
}//end_class
  



if(isset($_GET['val']))
{
  $db = new Mydb;
  $db->search();
} else 
{
    
    echo "";
} 


//   if(isset($_GET['val'])){
//   $txt = $_GET['val'];
//   $sql2 = mysqli_query($db,"SELECT * FROM `data` WHERE address = '".$txt."'" );
//   $out=[];
//   //$out2=[];
//   while($row = mysqli_fetch_assoc($sql2)){
//     $out[]=$row;
//    }
  
//   $response = json_encode($out);
//    echo($response);
// }else{
//   echo "NOT FOUND!";
// }
