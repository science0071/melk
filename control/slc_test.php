<?php


header('Content-Type: application/json; charset=UTF-8');

include('../dataBase/Database.php');
use Database\Database;

class Mydb extends Database
{
  public function search()
  {
    $params=[$_GET['query']];
    $sql="SELECT * FROM `data` WHERE address LIKE CONCAT(?,'%') LIMIT 10";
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
            $out2=[];  
             while($row = $result->fetch_assoc())
              {
                  $out[]=$row;   
              }
              foreach($out as $i)
              { 
                $out2[]=$i['address'];
              }

              $uniqueArray = array_unique($out2);
              $response = json_encode($uniqueArray);
              echo $response;
        } 

  }//end_fun
}//end_class  



if(isset($_GET['query']))
{
  $db = new Mydb;
  $db->search();
} else 
{
    
    echo "query is not set!";
} 




