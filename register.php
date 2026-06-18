<?php

 ini_set("display errors",0);
 error_reporting(0);

 include("database.php");


$password = $_POST["pass"];
$hashed = password_hash($password, PASSWORD_DEFAULT);
$passmtch = $_POST["passmtch"];
$hashedmtch = password_hash($passmtch, PASSWORD_DEFAULT);

if(isset($_POST["Register"])){


    if(!empty($_POST["username"]) && !empty($_POST["email"]) &&
    !empty($_POST["pass"]) && ($password == $passmtch )){
        
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        

        $dname = $_POST["username"];
        $dpass = $hashed;
        $email = $_POST["email"];
        
        $sql = "INSERT INTO users (user, password, Email) VALUES ('$dname','$dpass','$email')";
       if( mysqli_query($conn, $sql)){
            header("Location: index.php");
            exit();
       }else{
        echo'<div class="alert" role="alert" style="background-color: #EA2F14; color: white;">Database error, You probably have entered a mail that already exists</div>';
       }
    }
    else{
        echo"Incorrect Credentials";
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Special+Gothic+Expanded+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <title>Registeration Form</title>
</head>

<body>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
     <section>
  <div class="mask d-flex align-items-center h-100 gradient-custom-3" style="background-color: #013FF6;">
    <div class="container h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">
          <div class="card" style="border-radius: 15px; margin-top: 20px ; margin-bottom: 20px; background-color: #00182E ;">
            <div class="card-body p-5">
              <h2 class="text text-center mb-5" style="color: #ACEC00; font-family:'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif">Create an account</h2>

              <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post" id="myform" class="was-validated">

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" id="form3Example1cg" class="form-control form-control-lg" name="username" required  />
                  <label class="form-label" for="form3Example1cg" style="color: #ACEC00;">Your Name</label>
                  <div class="valid-feedback"></div>
                  <div class="invalid-feedback">Enter a name please.</div>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="email" id="form3Example3cg" class="form-control form-control-lg" name="email" required/>
                  <label class="form-label" for="form3Example3cg" style="color: #ACEC00;">Your Email</label>
                  <div class="valid-feedback"></div>
                  <div class="invalid-feedback">Enter a valid E-mail please.</div>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="password" id="form3Example4cg" class="form-control form-control-lg" name="pass" required/>
                  <label class="form-label" for="form3Example4cg" style="color: #ACEC00;">Password</label>
                  <div class="valid-feedback"></div>
                  <div class="invalid-feedback">Enter a password.</div>
                </div>

                <div id="passalert"></div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="password" id="form3Example4cdg" class="form-control form-control-lg" name="passmtch" required />
                  <label class="form-label" for="form3Example4cdg" style="color: #ACEC00;">Enter your password again</label>
                  <div class="valid-feedback"></div>
                  <div class="invalid-feedback">Please Re-enter your password</div>
                </div>

                <div class="form-check d-flex justify-content-center mb-5">
                  <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3cg" />
                  <label class="form-check-label text-light" for="form2Example3g">
                    I agree all statements in <a href="#!" class="text-body text-light"><u style="color: #ACEC00;">Terms of service</u></a>
                  </label>
                </div>

                <div class="d-flex justify-content-center">
                  <input type="submit" name="Register" value="Register" data-mdb-button-init
                    data-mdb-ripple-init class="btn btn-block btn-lg text-body" style="background-color: #ACEC00;">
                </div>

                <p class="text-center mt-5 mb-0 text-light">Have already an account? <a href="index.php"
                    class="fw-bold text-body text-light"><bold><u style="color: #ACEC00;">Login here</u></bold></a></p>

                <div id="formalert"></div>

              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
     
       document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('myform');

  form.addEventListener('submit', function(e) {
    const password = form.pass.value;
    const confirm = form.passmtch.value;
    const thename = form.username.value;
    const themail = form.email.value;

    if (password !== confirm) {
      e.preventDefault();
      document.getElementById('passalert').innerHTML =
        '<div class="alert" role="alert" style="background-color: #EA2F14; color: white;">Passwords Do Not Match</div>';
    }
  });
});

     </script>
</body>



</html>
