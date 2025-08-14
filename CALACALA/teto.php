<!DOCTYPE html> 
<html>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content />
        <meta name="author" content />
        <title>Modern Business - Start Bootstrap Template</title>
        <link href="css/bootstrap.css" rel="stylesheet">
    </head>
    <body class="d-flex flex-column h-100 bg-light">
        <main class="flex-shrink-0">
            <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4"> <!-- Small width -->
        <div class="card shadow-sm rounded-4">
          <div class="card-header bg-primary text-white text-center">
            <h5>Enter Two Numbers</h5>
          </div>
          <div class="card-body">
            <form method="post" action="compute.php">
              <div class="mb-3">
                <label for="firstNumber" class="form-label">First Number</label>
                <input type="number" class="form-control" id="firstNumber" placeholder="First number" name="num1">
              </div>

              <div class="mb-3">
                <label for="secondNumber" class="form-label">Second Number</label>
                <input type="number" class="form-control" id="secondNumber" placeholder="Second number" name="num2">
              </div>

              <input type="submit" class="btn btn-success w-100">Submit</input>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
        <script src="js/scripts.js"></script>
    </body>
</html>