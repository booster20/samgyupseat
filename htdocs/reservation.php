<!DOCTYPE html>
<html>
<head>
  <title>SamgyupSeat | Reservation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include('navbar.php'); ?>

  <section class="container reservation-section">
    <h1 class="text-center">RESERVATION FORM</h1>
    <form>
      <div class="row g-3 form-grid">
        <div class="col-md-6"><input type="text" class="form-control" placeholder="First Name"></div>
        <div class="col-md-6"><input type="text" class="form-control" placeholder="Last Name"></div>
        <div class="col-md-6"><input type="email" class="form-control" placeholder="Email"></div>
        <div class="col-md-6"><input type="tel" class="form-control" placeholder="Phone"></div>
        <div class="col-md-6"><input type="date" class="form-control"></div>
        <div class="col-md-6"><input type="time" class="form-control"></div>
        <div class="col-12"><input type="number" class="form-control" placeholder="How many persons?"></div>
        <div class="col-12"><textarea class="form-control" placeholder="Note"></textarea></div>
      </div>
      <div class="text-center">
        <button class="confirm-btn mt-3">Confirm</button>
      </div>
    </form>

    <h2 class="mt-5">RESERVATION INFO</h2>
    <div class="table-responsive">
      <table class="table table-bordered text-center text-white res-table">
        <tr><th>No.</th><th>Name</th><th>Code Number</th><th>Confirm/Reject</th><th>Edit</th><th>Cancel</th></tr>
        <tr><td>1</td><td>James Day</td><td>#21</td><td><span class="green">Confirm</span></td><td><button>Edit</button></td><td><button class="cancel">Cancel</button></td></tr>
      </table>
    </div>

    <h2>TABLE</h2>
    <div class="row justify-content-center table-grid">
      <?php for ($i=1; $i<=15; $i++): ?>
        <div class="col-3 col-sm-2 col-md-1 m-2 table-box"><?= $i == 1 ? "#21" : $i; ?></div>
      <?php endfor; ?>
    </div>
  </section>
</body>
</html>
