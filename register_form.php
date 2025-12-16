<!DOCTYPE html>
<html>
    <head>
        <title>Register_form</title>
          <link rel="stylesheet" href="heraricy.css">
        <style>
         .header_content{
              padding: 0;
              margin:0;
              height: 100px;
              background-image: url("devo.png");
              background-repeat: no-repeat;
              background-size: cover;
              height: 150px; 
            }
           .header_content  img{
                width: 90px;
                height: 60px;
                border-radius: 50%;
                margin-left: 40px;
                margin-bottom: 100px;   
               
            }
         .header_content h1{
                font-size: 20px;
                  text-align: center;
                  font-family:cursive;
                  color: darkorange;
                 margin-top: 0px;
            }
         .left-side{
            background-color:rgb(255, 254, 254);
            width: 18vw;
            color: white;
            min-height: 80vh;
            padding: 15px;
            overflow-y: auto;
            border-radius: 0 15px 15px 0;
            left: 0px;
            position: fixed;
            box-shadow: 1px 0px 2px black;
           margin-bottom: 30%;
            
         }
         .left-side ul ul li a:active  {
          background-color: green;
        }
         
            .left-side ul {
                 list-style-type: none;
               }
            .left-side input[type="checkbox"] {
                    display: none;
             }
            .left-side label,
            .left-side a {
                     display: block;
                     padding: 10px;
                     color: black;
                     text-decoration: none;
                     cursor: pointer;
                     transition: background 0.3s;
                     position: relative;
                    }
            .left-side ul ul {
                      margin-left: 20px;
                      max-height: 0;
                      overflow: hidden;
                      background: chocolate
                      transition: max-height 0.3s ease;
                    }
                    
        .left-side label:hover,
        .left-side  a:hover {
            background: #575757;
        }

       .left-side a.active {
            background-color: #1e90ff;
            font-weight: bold;
            border-left: 5px solid #00bcd4;
        }

       .left-side ul ul li a {
            font-size: 0.95em;
            background: whitesmoke;
           box-shadow: 5px 0px 8px black;
           border-radius: 10px 0 0 0px;
           padding: 20px;
        }
        .left-side input[type="checkbox"]:checked+label+ul {
            max-height: 500px;
        }

       .left-side  label::after {
            content: "▸";
            position: absolute;
            right: 20px;
            transition: transform 0.1s;
        }

       .left-side input[type="checkbox"]:checked+label::after {
            transform: rotate(90deg);
        }

       .center_content{
        
        width: 72vw;
        min-height: 123vh;
        margin-left: 23vw;
        border-radius: 15px 0px  0px 15px;
        background-position-x: right;
       }
       .center_content h1{
                 font-size: 30px;
                 margin-left: 10%;
                 font-family:cursive;
                 color: darkorange;
                 margin-top: 0px;
            }
       .register{
        margin-left: 30px;
        color:wheat;
        text-align: center;
        height: 30vw;
        width: 35vw;
        font-size: 30px; 
        font-weight: bold;
        font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
         box-shadow: 1px 0px 2px black; 
         border-radius: 20px;
       }
      .register input{
        font-size: 30px;
        border-radius: 10px;
        font-family: 'Times New Roman', Times, serif;
        
      }
      
       .home{
        margin-left: 35px;
       }
       
      </style>
    </head>
    <body>



        <header class="header_content">
             <div class="dropdown">
               <button class="dropbtn ">menu</button>
                <div class="dropdown-content">
                    <a href="#">Logout</a>
                    <a href="#">Profile</a>
                    <a href="#">Setting</a>
                </div>
             </div>
               <h1>Digital Library Mangnment System</h1>
             <div class="logo">
                 <a class ="imga" href="index1.html"><img src="devo8.png" alt="our group1"> </a>

             </div>
             
            
        </header>
        <section>
         <div class="left-side">
               <div class="home">
                <a href="index1.html">Home</a>
                <a href="register_form.html">Registeration </a>
                <a href="login_form.html">Book Borrow</a>
             </div>
                <ul>
                  <input type="checkbox" id="dashbord">
                  <label for="dashbord">Dashbord</label>
                  <ul>
                    <li><a href="#">Show Borrowed books</a></li>
                    <li><a href="#">Reading history</a></li>
                    <li><a href="#">Admin Dashbord</a></li>
                  </ul>
               </ul>
       </div>
   
       <div class="center_content">
        <h1> Registration</h1>
        <div class="register">
          <?php
$name = $email = $password = $Bdate = $country = $gender = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (empty($_POST["fname"])) {
        $errors['name'] = "Name is required.";
    } else {
        $name = group1($_POST["fname"]);
    }
    if (empty($_POST["email"])) {
        $errors['email'] = "Email is required.";
    } else {
        $email = group1($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format.";
        }
    }
    if (empty($_POST["gender"])) {
        $errors['gender'] = "Gender is required.";
    } else {
        $gender = group1($_POST["gender"]);
    }
    if (empty($_POST["country"])) {
        $errors['country'] = "Country is required.";
    } else {
        $country = group1($_POST["country"]);
    }

    if (empty($_POST["birthdate"])) {
        $errors['birthdate'] = "Birthdate is required.";
    } else {
        $Bdate = group1($_POST["birthdate"]);
    }
        echo "Name: " . $name . "&nbsp;&nbsp;&nbsp;Email: " . $email . "&nbsp;&nbsp;&nbsp;Gender: " . $gender . "&nbsp;&nbsp;&nbsp;Country: " . $country . "&nbsp;&nbsp;&nbsp;Birthdate: " . $Bdate;
    
}

function group1($data) {
    $data = trim($data); 
    $data = htmlspecialchars($data); 
    return $data; 
}
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>

            <form  method="post" action="<?php echo $_SERVER["PHP_SELF"];?> " novalidate>
                <label for="fname">Full Name:</label><br>
                <input type="text" id="fname" name="fname" placeholder="Enter full name..." ><br>
                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" placeholder="Enter email..."t><br>
                <label for="password">Password :</label><br>
                <input type="password" id="password" name="Password" placeholder="Enter password..." ><br>
                <label for="conform"> Conform Password :</label><br>
                <input type="password" id="conform" placeholder="conform password..." ><br>
                <label for="birthdate">Barth_Date:</label><br>
                <input type="date" id="birthdate" name="birthdate" required  style=" width: 250px; font-family: 'Times New Roman', Times, serif;"><br>
                <label >Country:</label><br>
                <select name="country" id="country" namae="country" required style="width: 250px; height: 27px; border-radius: 15px; font-size: 20px; border: none;"><br>
                     <option value="select">select your country</option>
                     <option value="Ethio">Ethiopia</option>
                     <option value="Ken">Kenya</option>
                     <option value="Ert">Ertria</option>
                     <option value="Dg">Dgibut</option>
                </select><br>
                <label for="gender">Gender:</label>
                <input type="radio" id="gender" name="gender" style="width: 40px;">Male
                <input type="radio" id="gender" name="gender" >Famile <br>
                <input type="submit" value="submit" style="background-color: green; color: white; font-size: 20px; font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;">
                <input type="reset" value="clear" style="background-color: rgb(207, 93, 93); color: white; font-size: 20px; font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;">
            </form>
        </div>
    </div>

</section>


</body>

</html>
