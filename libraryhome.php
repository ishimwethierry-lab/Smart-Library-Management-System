<?php

session_start();
if(!isset($_SESSION['username'])){

      header("Location: login.php");

}
elseif($_SESSION['usertype']=='student'){

    header("Location: login.php");
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LIBRARY Dashboard</title>
    <?php
    include("library_css.php");
    ?>
</head>
<body>
    <!--  -->

   <?php
   include("library_sidebar.php");
   ?>

<div class="content">
    <h1>LIBRARY Dashboard</h1>

    <!-- <p>In this example, we have added an accordion and a dropdown menu inside the side navigation.
        click on both to understand how they differ from each
        other.
        the accordion will push down the content, while the dropdown lays over the content.
    </p> -->
</div>
</body>
</html>
