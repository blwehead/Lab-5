<?php 
$title = "Home Page";
require_once "./includes/header.php";
?>

      <div class="container">
        <!--row 1-->
        <div class="row">
          <div class="col-md-4">
            <div class="card mb-3">
              <div class="d-flex gap-3">
                <img
                  src="pics/penguins.jpg"
                  alt=""
                  class="img-fluid rounded-circle picture-size"
                />
              </div>
            </div>
          </div>
          <!---->
          <div class="col-md-4">
            <div class="card mb-3">
              <div class="d-flex gap-3">
                <img
                  src="./pics/puppies.webp"
                  alt=""
                  class="img-fluid rounded-circle picture-size"
                />
              </div>
            </div>
          </div>
          <!---->
          <div class="col-md-4">
            <div class="card mb-3">
              <div class="d-flex gap-3">
                <img
                  src="pics/cat.jpg"
                  alt=""
                  class="img-fluid rounded-circle picture-size"
                />
              </div>
            </div>
          </div>
        </div>
      </div>

<?php require_once "./includes/footer.php"; ?>      