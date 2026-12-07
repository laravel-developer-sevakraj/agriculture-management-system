
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GreenFarm - Agriculture</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
              <link rel="stylesheet" href="{{ asset('css/style.css') }}">
      
         
       
</head>

<body>

<!-- ================= NAVBAR ================= --> <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top"> <div class="container"> 
    <a class="navbar-brand text-success" href="#"> 🌱 GreenFarm </a>
     <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"> <span class="navbar-toggler-icon"></span>
     </button> 
     <div class="collapse navbar-collapse" id="navbarMenu"> 
        <ul class="navbar-nav ms-auto">
             <li class="nav-item"> <a class="nav-link active" href="/">Home</a> 
            </li>
             <li class="nav-item"> <a class="nav-link" href="/about">About</a> 
            </li>
              <li class="nav-item"> <a class="nav-link" href="/Services">Services</a> 
            </li>
               <li class="nav-item"> <a class="nav-link" href="/crops">Crops</a> </li> 
              
             </ul>
              <a href="/contact" class="btn btn-success ms-lg-3"> Contact  </a> </div>
             </div>
             </nav>

     @yield('contact')

<!-- ================= FOOTER ================= -->

<footer class="footer py-4">

    <div class="container">

        <div class="row">

            <div class="col-md-3">

                <h4>🌱 GreenFarm</h4>

                <p class="text-white-50">
                    Growing together for a greener and better future.
                </p>

            </div>

             <div class="col-md-3 text-center">

              <p>  <a href="/" class="me-3">Home</a><p>
              <p>  <a href="/about" class="me-3">About</a></p>
              <p>  <a href="/Services" class="me-3">Services</a></p>
               <p> <a href="/contact">Contact</a><p>

            </div>

            <div class="col-md-3 text-center">

            </div>

             <div class="col-md-3 text-center">

               <p></p>
            </div>

        </div>

        <hr>

        <p class="text-center mb-0 text-white-50">
            © 2026 GreenFarm. All Rights Reserved.
        </p>

    </div>

</footer>


<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

