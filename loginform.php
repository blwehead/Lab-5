<?php 
$title = "Login Page";
require_once "./includes/header.php";
?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
    <form method="POST" action="login.php">
    <div class="form-group mb-2">
        <label for="exampleInputEmail1">Email address</label>
        <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" name="email">
    </div>
    <div class="form-group mb-2">
        <label for="exampleInputPassword1">Password</label>
        <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" name="password">
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
    </form>
    </div>
  </div>
</div>

<?php require_once "./includes/footer.php"; ?>      