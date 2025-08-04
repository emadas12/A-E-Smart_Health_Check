<?php session_start();
?>
<!DOCTYPE html>

<html>
<head>
<style>
 body {
  background-image: url('1212.jpg');
  background-repeat: no-repeat;
  background-attachment: fixed; 
  background-size: 38% 90%;
}

 

.button2 {
  background-color: white; 
  color: black; 
  border: 2px solid #008CBA;
}

.button2:hover {
  background-color: #008CBA;
  color: white;
}

.center {
  margin: 0;
  position: absolute;
  top: 50%;
  left: 60%;
  -ms-transform: translate(-50%, -50%);
  transform: translate(-50%, -50%);
}
h2 {
  text-align: center;
  margin-bottom: 40px;
}
.cb {
  background-color: #4CAF50; /* Green */
  border: none;
  color: white;
  padding: 200px 70px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 22px;
  
  transition-duration: 0.4s;
  cursor: pointer;
  font-size: 20px;
  display: inline-block;
  
  text-decoration: none;
  background-color: white; 
  color: black; 
  border: 2px solid yellow;
}
.cb:hover {
  
  background-color: yellow;
  color: white;
} 
.ca {
  background-color: #4CAF50; /* Green */
  border: none;
  color: white;
  padding: 100px 70px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 22px;
  
  transition-duration: 0.4s;
  cursor: pointer;
  font-size: 20px;
  display: inline-block;
  
  text-decoration: none;
   background-color: Transparent;
  color: black; 
  border: 2px solid red;
}
.ca:hover {
  
  background-color: red;
  color: white;
} 
.cc {
  background-color: #4CAF50; /* Green */
  border: none;
  color: white;
  padding: 200px 70px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 22px;
  
  transition-duration: 0.4s;
  cursor: pointer;
  font-size: 20px;
  display: inline-block;
  
  text-decoration: none;
  background-color: white; 
  color: black; 
  border: 2px solid green;
}
.cc:hover {
 
  background-color: green;
  color: white;
} 
</style>
</head>
<body>

<h2>PATEINT</h2>


    <div class="center">
      <a href="employee.php" class="ca">Salah</a>
      <a href="employee1.php" class="ca">Ahmad</a>  
      <a href="employee2.php" class="ca">Mhmad</a>  
      <a href="employee3.php" class="ca">Karam</a>
      <a href="employee4.php" class="ca">Amiir</a>  
      <a href="employee5.php" class="ca">Mostafa</a> 

       <div class="col-sm-7 slideanim">
      <div class="row">
        <div class="col-sm-6 form-group">
          <a href="laibry.php" class="btn btn-default pull-right" type="submit">BACK</a>
        </div>
      </div>
    </div>
  </div>
</div>
 



</body>
</html>
