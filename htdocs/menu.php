<!DOCTYPE html>
<html>
<head>
  <title>SamgyupSeat | Menu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include('navbar.php'); ?>

  <section class="container menu-section text-center">
    <h1><span>UNLI</span> MENU</h1>
    <p>All day, Same Price! From Monday to Sunday<br>All comes with unlimited rice, soup, cheese, and side dishes.</p>

    <div class="row justify-content-center menu-types">
      <div class="col-md-3 col-10 mb-3">PORK LOVERS<br><span>₱549/pax</span></div>
      <div class="col-md-3 col-10 mb-3">THE CLASSIC<br><span>₱599/pax</span></div>
      <div class="col-md-3 col-10 mb-3">THE SIGNATURE<br><span>₱649/pax</span></div>
    </div>

    <h2>PORK</h2>
    <div class="row justify-content-center menu-grid">
      <div class="col-md-3 col-sm-5 col-10"><img src="images/thin pork.png" class="img-fluid"><p>Thin Sliced Pork Belly</p></div>
      <div class="col-md-3 col-sm-5 col-10"><img src="images/sweet and spicy pork.png" class="img-fluid"><p>Honeycomb Pork Cut Marinated in Sweet and Spicy Sauce</p></div>
      <div class="col-md-3 col-sm-5 col-10"><img src="images/honeycomb pork.png" class="img-fluid"><p>Honeycomb Pork Cut</p></div>
      <div class="col-md-3 col-sm-5 col-10"><img src="images/leaner pork.png" class="img-fluid"><p>Leaner Textured Pork</p></div>
    </div>

    <h2>BEEF</h2>
    <div class="row justify-content-center menu-grid">
      <div class="col-md-3 col-sm-5 col-10"><img src="images/thin beef.png" class="img-fluid"><p>Thin Sliced Beef</p></div>
      <div class="col-md-3 col-sm-5 col-10"><img src="images/enoki beef.png" class="img-fluid"><p>Beef Enoki</p></div>
      <div class="col-md-3 col-sm-5 col-10"><img src="images/sweet and spicy beef.png" class="img-fluid"><p>Marinated Beef Slices Coated in Sweet and Spicy Sauce</p></div>
      <div class="col-md-3 col-sm-5 col-10"><img src="images/sweet soy beef.png" class="img-fluid"><p>Marinated Beef Slices in Sweet Soy Sauce</p></div>
    </div>

    <div class="review-section mt-4">
      <label>REVIEW / COMMENT:</label><br>
      <textarea class="form-control d-inline-block w-50 mt-2" placeholder="Write your review here..."></textarea>
      <button class="send-btn">➤</button>
    </div>
  </section>
</body>
</html>
