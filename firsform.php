<DOCTYPE html>
<html>
    <head>
        <title> first form</title>
    </head>
    <body>
        <form method="post" action="firsform.php">
            Name: <input type="text" name="devo">
            <input type="submit" value="submit">
        </form>
        <?php
        if($_SERVER['REQUEST_METHOD']=="POST"){
            $name=$_REQUEST['devo'];
            if(empty($name)){
                echo"no data please fill it!!";
            }else{
                echo $name;
            }
        }
        ?>
    </body>
</html>