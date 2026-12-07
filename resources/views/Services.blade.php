@extends('Homelayout')
@section('contact')

<style>
    .banner{
        background-image:url('img/services-img.png');
        height:300px;

         background-size: cover;
    background-position: center;
    background-repeat: no-repeat;


    }
    </style>
<!-- Services Hero -->
  <section class="services-hero">
     <div class="container-flude text-center">
        <div class="row banner">
            <div class="text-success pt-5">
         <h1>Our Services</h1>
          <p> Smart solutions for modern agriculture. </p>
         </div> 
</div>
</div>
        </section> 
        <!-- Services -->
          <section class="py-5">
             <div class="container">
                 <div class="text-center mb-5">
                     <span class="text-success fw-bold"> WHAT WE PROVIDE </span>
                      <h2 class="text-success mt-2"> Agriculture Services </h2> 
                      <p class="text-muted"> We provide useful solutions to support farmers and improve agricultural practices. </p> </div> <div class="row g-4"> <!-- Service 1 --> <div class="col-md-4"> <div class="card service-card border-0 shadow-sm p-4 text-center h-100"> <i class="bi bi-flower1 display-3 text-success"></i> <h4 class="mt-3"> Crop Management </h4> <p class="text-muted"> Learn about crop planning, cultivation, soil preparation and proper crop management. </p> <a href="#" class="btn btn-success"> Learn More </a> </div> </div> <!-- Service 2 --> <div class="col-md-4"> <div class="card service-card border-0 shadow-sm p-4 text-center h-100"> <i class="bi bi-droplet-half display-3 text-success"></i> <h4 class="mt-3"> Smart Irrigation </h4> <p class="text-muted"> Improve water usage with efficient irrigation methods for better crop growth. </p> <a href="#" class="btn btn-success"> Learn More </a> </div> </div> <!-- Service 3 --> <div class="col-md-4"> <div class="card service-card border-0 shadow-sm p-4 text-center h-100"> <i class="bi bi-tree display-3 text-success"></i> <h4 class="mt-3"> Organic Farming </h4> <p class="text-muted"> Promote natural and sustainable farming practices that are better for the environment. </p> <a href="#" class="btn btn-success"> Learn More </a> </div> </div> <!-- Service 4 --> <div class="col-md-4"> <div class="card service-card border-0 shadow-sm p-4 text-center h-100"> <i class="bi bi-moisture display-3 text-success"></i> <h4 class="mt-3"> Soil Management </h4> <p class="text-muted"> Understand soil health, nutrients and techniques for maintaining productive soil. </p> <a href="#" class="btn btn-success"> Learn More </a> </div> </div> <!-- Service 5 --> <div class="col-md-4"> <div class="card service-card border-0 shadow-sm p-4 text-center h-100"> <i class="bi bi-cloud-sun display-3 text-success"></i> <h4 class="mt-3"> Weather Information </h4> <p class="text-muted"> Use weather information to plan farming activities and protect crops. </p> <a href="#" class="btn btn-success"> Learn More </a> </div> </div> <!-- Service 6 --> <div class="col-md-4"> <div class="card service-card border-0 shadow-sm p-4 text-center h-100"> <i class="bi bi-graph-up-arrow display-3 text-success"></i> <h4 class="mt-3"> Farm Development </h4> <p class="text-muted"> Improve farm productivity through better planning and modern agricultural methods. </p> <a href="#" class="btn btn-success"> Learn More </a> </div> </div> </div> </div> </section> <!-- Why Our Services --> <section class="py-5 bg-light"> <div class="container"> <div class="row align-items-center"> <div class="col-md-6"> <span class="text-success fw-bold"> WHY GREENFARM </span> <h2 class="text-success mt-2"> Helping Farmers Grow Better </h2> <p class="text-muted"> Our services focus on modern, practical and sustainable approaches to agriculture. </p> <div class="mt-4"> <p> <i class="bi bi-check-circle-fill text-success me-2"></i> Modern farming solutions </p> <p> <i class="bi bi-check-circle-fill text-success me-2"></i> Sustainable agricultural practices </p> <p> <i class="bi bi-check-circle-fill text-success me-2"></i> Better crop management </p> <p> <i class="bi bi-check-circle-fill text-success me-2"></i> Farmer-focused information </p> </div> </div> <div class="col-md-6"> <img src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9" class="img-fluid rounded" alt="Modern Farming"> </div> </div> </div> </section> <!-- Contact CTA --> <section class="py-5 bg-success text-white"> <div class="container text-center"> <h2> Need Agriculture Support? </h2> <p> Get in touch with GreenFarm for more information. </p> <a href="/contact" class="btn btn-light"> Contact Us </a> </div> </section>
@endsection