<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eCOMMERCE WEBSITE USING PHP & MYSQL</title>
    <!--Botstrap css link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
   
    <!--link Botstrap css file -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
   

    <!--link css file -->
    <link rel="stylesheet" href="style.css">


    <!--font Awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
</head>
<body>
    <div class="container-fluid p-0">
      <!--- first child--->
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">
    <img src="./images/logo.png" alt="ecommerce" class="logo">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">

      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Register</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#"><i class="fa-solid fa-cart-shopping"></i><sup>1</sup></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Total Price:100/</a>
        </li>
      </ul>
      <form action="" class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-light" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<!-- second child-->
 <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
  <ul class="navbar-nav me-auto">
    <li class="nav-item">
      <a href="" class="nav-link">Welcome Guest</a>
    </li>
    <li class="nav-item">
      <a href="" class="nav-link">Login</a>
    </li>
  </ul>
 </nav>

 <!--third child-->
 <div class="bg-light">
  <h3 class="text-center">Store</h3>
  <p class="text-center">Communication ia at the center of e-commerce Community</p>
 </div>

 <!--fourth child-->
 <div class="row">
  <div class="col-md-10">
   <!-- Product-->
    <div class="row">
      <div class="col-md-4 mb-2">
        <div class="card">
          <img src="./images/apple.jpg" alt="" class="card-img-top">
         <div class="card-body">
          <h5 class="card-title">Title</h5>
          <p class="card-text">This is for text description</p>
          <a href="" class="btn btn-info">Add to Cart</a>
          <a href="" class="btn btn-secondary">View More</a>
         </div>
        </div>       
      </div>
      <div class="col-md-4 mb-2">
        <div class="card">
          <img src="./images/orange.jpg" alt="" class="card-img-top">
         <div class="card-body">
          <h5 class="card-title">Title</h5>
          <p class="card-text">This is for text description</p>
          <a href="" class="btn btn-info">Add to Cart</a>
          <a href="" class="btn btn-secondary">View More</a>
         </div>
        </div>
      </div>
      <div class="col-md-4 mb-2">
        <div class="card">
          <img src="./images/shirt.jpg" alt="" class="card-img-top">
         <div class="card-body">
          <h5 class="card-title">Title</h5>
          <p class="card-text">This is for text description</p>
          <a href="" class="btn btn-info">Add to Cart</a>
          <a href="" class="btn btn-secondary">View More</a>
         </div>
        </div>
      </div>
      <div class="col-md-4 mb-2">
        <div class="card">
          <img src="./images/menshoe.jpg" alt="" class="card-img-top">
         <div class="card-body">
          <h5 class="card-title">Title</h5>
          <p class="card-text">This is for text description</p>
          <a href="" class="btn btn-info">Add to Cart</a>
          <a href="" class="btn btn-secondary">View More</a>
         </div>
        </div>       
      </div>
      <div class="col-md-4 mb-2">
        <div class="card">
          <img src="./images/pizza.jpg" alt="" class="card-img-top">
         <div class="card-body">
          <h5 class="card-title">Title</h5>
          <p class="card-text">This is for text description</p>
          <a href="" class="btn btn-info">Add to Cart</a>
          <a href="" class="btn btn-secondary">View More</a>
         </div>
        </div>
      </div>
      <div class="col-md-4 mb-2">
        <div class="card">
          <img src="./images/lena.jpg" alt="" class="card-img-top">
         <div class="card-body">
          <h5 class="card-title">Title</h5>
          <p class="card-text">This is for text description</p>
          <a href="" class="btn btn-info">Add to Cart</a>
          <a href="" class="btn btn-secondary">View More</a>
         </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-2 bg-secondary p-0">
    <!-- Sidenav-->
     <!--Brands to display-->
     <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-info">
        <a href="#" class="nav-link text-light"><h4>Delivery Brands</h4></a>
      </li>
      <li class="nav-item ">
        <a href="#" class="nav-link text-light">Brand 1</a>
      </li>
      <li class="nav-item ">
        <a href="#" class="nav-link text-light">Brand 2</a>
      </li>
      <li class="nav-item ">
        <a href="#" class="nav-link text-light">Brand 3</a>
      </li>
      <li class="nav-item ">
        <a href="#" class="nav-link text-light">Brand 4</a>
      </li>
     </ul>
      <!--Categories to display-->
     <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-info">
        <a href="#" class="nav-link text-light"><h4>Categories</h4></a>
      </li>
      <li class="nav-item ">
        <a href="#" class="nav-link text-light">Category 1</a>
      </li>
      <li class="nav-item ">
        <a href="#" class="nav-link text-light">Category 2</a>
      </li>
      <li class="nav-item ">
        <a href="#" class="nav-link text-light">Category 3</a>
      </li>
      <li class="nav-item ">
        <a href="#" class="nav-link text-light">Category 4</a>
      </li>
     </ul>
  </div>
 </div>

 <!---last child-->
 <div class="bg-info p-3 text-center">
  <p>All rights reserved &copy Designed V-2026</p>
 </div>

    </div>
    

   <!--Botstrap js link -->
   <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

   <!-- Link Local Bootstrap JS Bundle file (Includes Popper.js for dropdowns) -->
    <script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>