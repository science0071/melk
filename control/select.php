<?php
//header("Access-Control-Allow-Orgin:*");
header('Content-Type: application/json; charset=UTF-8');
include('../dataBase/Database.php');
use Database\Database;

class Mydb extends Database
{
    public function selec()
    {
        $sql1 ="SELECT * FROM `data`" ;
        $params=[];
        $stmt=$this->executeStatement($sql1,$params);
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
             while($row = $result->fetch_assoc())
             {
                $out[]=$row;   
             }
             $response = json_encode($out);
             echo $response;
        }       
  
    }//end_of_function
}//end_of_class

$db = new Mydb;
$db->selec(); 

?>