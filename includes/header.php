<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $title; ?></title>
   
    <link rel="icon" type="image/png" href="./pics/algomau.png">

    <link rel="stylesheet" href="./css/bootstrap.css" />
    <link rel="stylesheet" href="./css/style.css" />
  </head>
  <body class="d-flex flex-column min-vh-100">
    <header class="mb-0">
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo03" aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <a class="navbar-brand" href="algomau.php">Alogma University</a>
    <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="labsolutions.php">Lab Solutions</a>
        </li>
      </ul>
            <!-- Right side buttons, d-flex keeps buttons in a row, me-2 adds spacing between buttons  -->
      <div class="d-flex">
        <a class="btn btn-primary me-2" href="signup.php">Sign Up</a>
        <a class="btn btn-primary me-2" href="loginform.php">Login</a>
        <a class="btn btn-primary" href="index.php">Logout</a>
      </div>
    </div>
  </div>
</nav>

    </header>
  
    <main class="flex-grow-1">