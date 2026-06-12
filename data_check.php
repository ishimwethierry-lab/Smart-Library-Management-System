<?php
session_start();

include "connection.php";

if(isset($_POST['apply'])){
 $data_title=$_POST['title'];
 $data_author=$_POST['author'];
 $data_category=$_POST['category'];
 $data_quantity=$_POST['quantity'];

 $sql="INSERT INTO books(title,author,category,quantity)
    VALUES ('$data_title',
            '$data_author',
            '$data_category',
            '$data_quantity'
)";

    $result=mysqli_query($data,$sql);

    if($result){
        //  echo "Apply Successfuly!";
        $_SESSION['message']="your add new book successfully";

        header("Location: index.php");
    }else{
        echo "Apply Failed";
    }

}
?>
