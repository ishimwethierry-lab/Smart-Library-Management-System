<?php

session_start();
if(!isset($_SESSION['username'])){

      header("Location: login.php");

}elseif($_SESSION['usertype']=='library'){

    header("Location: login.php");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Dashboard</title>
    <link rel="stylesheet" href="library.css">
    <!-- link bootrap -->
</head>
<body>
    <!--  -->

    <header class="header">
 <a href="">Student Dashboard</a>
        <div class="logout">
            <a href="logout.php" class="btn btn-primary">Logout</a>
        </div>
</header>

<aside>
    <ul>
        <li><a href="">My Books</a></li>
        <!-- <li><a href="">My Result</a></li> -->
        <!-- <li><a href="">View Student</a></li>
        <li><a href="">Add Teacher</a></li>
        <li><a href="">View Teacher</a></li>
        <li><a href="">Add Courses</a></li>
        <li><a href="">View Courses</a></li> -->
    </ul>
</aside>

<div class="content">
    <h1>Sidebar Accordion</h1>

    <p>In this example, we have added an accordion and a dropdown menu inside the side navigation.
        click on both to understand how they differ from each
        other.
        the accordion will push down the content, while the dropdown lays over the content.
    </p>
</div>
</body>
</html>
