
<?php
session_start();
 ini_set("display errors",0);
 error_reporting(0);
?>
<?php
 
 include("database.php");

$password = $_POST["pass"];
$hashed = password_hash($password, PASSWORD_DEFAULT);

if(isset($_POST["Login"])){

    // if(!empty($_POST["email"]) && 
    // !empty($_POST["pass"]) && 
    // password_verify($password, $hashed)){

    //     $_SESSION["email"] = $_POST["email"];
    //     $_SESSION["pass"] = $_POST["pass"];

    //     $dmail = $_POST["email"];
    //     $dpass = $hashed;
        
    //     $loginquery = mysqli_query($conn, "SELECT * FROM users WHERE Email = '$dmail' AND password = '$dpass'");
    //     $rows = mysqli_num_rows($loginquery);
        
    //     if($rows == 1){
    //         echo"";
    //         $_SESSION["email"] = $_POST["email"];
    //         $_SESSION["pass"] = $_POST["pass"];
    //         header("Location: home.php");
    //     }else{
    //         $login_error = "Invalid Email or Password";
    //     }


    // }

    $email = $_POST["email"];
    $password = $_POST["pass"];

    if (!empty($email) && !empty($password)) {

        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE Email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);  

        if ($result && mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            $storedHash = $row["password"];

            if (password_verify($password, $storedHash)) {
                $_SESSION["email"] = $email;
                header("Location: home.php");
                exit;
            } else {
                $login_error = "Incorrect Email or Password.";
            }
        } else {
            $login_error = "Incorrect Email or Password.";
        }
    } else {
        $login_error = "Email and Password required.";
    }


}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <title>Login Page</title>
</head>
<body>
         <section>
  <div class="mask d-flex align-items-center h-100 gradient-custom-3" style="background-color: #013ff6;">
    <div class="container h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">
          <div class="card" style="border-radius: 15px; margin-top: 20px ; margin-bottom: 20px; background-color: #00182e ;">
            <div class="card-body p-5">
              <h2 class="text text-center mb-5" style="color: #ACEC00; font-family:Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif">Login to your Account</h2>

              <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post" id="myform" class="was-validated">

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="email" id="form3Example3cg" class="form-control form-control-lg" name="email" required/>
                  <label class="form-label" for="form3Example3cg" style="color: #ACEC00;">Enter your E-mail</label>
                  <div class="valid-feedback"></div>
                  <div class="invalid-feedback">Enter an E-mail please.</div>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="password" id="form3Example4cg" class="form-control form-control-lg" name="pass" required/>
                  <label class="form-label" for="form3Example4cg" style="color: #ACEC00;">Password</label>
                  <div class="valid-feedback"></div>
                  <div class="invalid-feedback">Enter a password.</div>
                </div>

                <div class="d-flex justify-content-center">
                  <input type="submit" name="Login" value="Login" data-mdb-button-init
                    data-mdb-ripple-init class="btn btn-block btn-lg text-body" style="background-color: #ACEC00;">
                </div>

                <p class="text-center mt-5 mb-0 text-light">Don't have an account? <a href="register.php"
                    class="fw-bold text-body"><u  style="color: #ACEC00">Sign Up here</u></a></p>

                <div id="formalert"></div>

              </form>
              <?php if(isset($login_error)): ?>
                <div class="alert alert-danger" role="alert">Incorrect Email or Password
                    <?php echo $login_error; ?>
                </div>
                <?php endif; ?>


            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
    var mail = myform.email.value;
    var pass = myform.pass.value;
    if(mail.trim() === "" || pass.trim() === ""){
        document.getElementById('formalert').innerHTML = '<div class="alert mt-4" role="alert" style="background-color: #EA2F14; color: white;">Please Enter your Email and Password</div>';
    }
</script>
</body>
</html>
