<!DOCTYPE html>
<html>
<head>
  <title>SamgyupSeat | Logout</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include('navbar.php'); ?>

  <div class="container d-flex justify-content-center align-items-center vh-100 logout-overlay">
    <div class="logout-box text-center">
      <p>Are you sure to Log out?</p>
      <div class="logout-buttons mt-3">
        <a href="home.php" class="btn btn-success me-3">YES</a>
        <a href="home.php" class="btn btn-danger">NO</a>
      </div>
    </div>
  </div>
</body>
</html>
