@extends('Homelayout')
@section('contact')

<style>
    .banner{
        background-image:url('img/about-bg.png');
        height:300px;

         background-size: cover;
    background-position: center;
    background-repeat: no-repeat;


    }
    </style>
<!-- Crops Section -->
  <section class=""> 
    <div class="container-flude"> 
      <div class="row banner ">
        <div class="text-center pt-5">
             <span class="text-success fw-bold"> AGRICULTURE </span> 
             <h2 class="text-success"> Explore Our Crops </h2>
              <p class="text-muted"> Learn about some of the major crops grown by farmers. </p> 
            </div>
</div>
             <div class="row g-4 pt-5"> 
                <!-- Wheat -->
                 <div class="col-md-4"> 
                    <div class="card crop-card h-100 shadow-sm">
                         <img src="https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b" class="card-img-top crop-img" alt="Wheat">
                          <div class="card-body"> 
                            <span class="badge bg-success"> Cereal Crop </span>
                             <h3 class="mt-3"> Wheat </h3> 
                             <p class="text-muted"> Wheat is an important food crop used to produce flour, bread and many other food products. </p> <a href="#" class="btn btn-success"> Read More </a>
                             </div>
                             </div> 
                            </div>
                             <!-- Rice --> 
                              <div class="col-md-4">
                                 <div class="card crop-card h-100 shadow-sm"> 
                                    <img src="{{ asset('img/rice-img.png') }}" alt="Rice" class="card-img-top crop-img" alt="Rice"> <div class="card-body"> 
                                        <span class="badge bg-success"> Cereal Crop </span>
                                        <h3 class="mt-3"> Rice </h3> 
                                        <p class="text-muted"> Rice is one of the major food crops and is widely cultivated in many regions. </p> 
                                        <a href="#" class="btn btn-success"> Read More </a> </div> </div> </div> <!-- Maize --> <div class="col-md-4"> <div class="card crop-card h-100 shadow-sm"> <img src="https://images.unsplash.com/photo-1551754655-cd27e38d2076" class="card-img-top crop-img" alt="Maize"> <div class="card-body"> <span class="badge bg-success"> Cereal Crop </span> <h3 class="mt-3"> Maize </h3> <p class="text-muted"> Maize is used as food, animal feed and for various agricultural products. </p> <a href="#" class="btn btn-success"> Read More </a> </div> </div> </div> <!-- Vegetables --> <div class="col-md-4"> <div class="card crop-card h-100 shadow-sm"> <img src="https://images.unsplash.com/photo-1597362925123-77861d3fbac7" class="card-img-top crop-img" alt="Vegetables"> <div class="card-body"> <span class="badge bg-success"> Vegetable </span> <h3 class="mt-3"> Vegetables </h3> <p class="text-muted"> Fresh vegetables provide essential nutrients and are important for a healthy diet. </p> <a href="#" class="btn btn-success"> Read More </a> </div> </div> </div> <!-- Fruits --> <div class="col-md-4"> <div class="card crop-card h-100 shadow-sm"> <img src="https://images.unsplash.com/photo-1619566636858-adf3ef46400b" class="card-img-top crop-img" alt="Fruits"> <div class="card-body"> <span class="badge bg-success"> Fruit Crop </span> <h3 class="mt-3"> Fruits </h3> <p class="text-muted"> Fruit crops are an important part of agriculture and provide valuable nutrients. </p> <a href="#" class="btn btn-success"> Read More </a> </div> </div> </div> <!-- Sugarcane --> <div class="col-md-4"> <div class="card crop-card h-100 shadow-sm"> <img src="https://images.unsplash.com/photo-1589923188900-85dae523342b" class="card-img-top crop-img" alt="Sugarcane"> <div class="card-body"> <span class="badge bg-success"> Cash Crop </span> <h3 class="mt-3"> Sugarcane </h3> <p class="text-muted"> Sugarcane is an important commercial crop used mainly for sugar production. </p> <a href="#" class="btn btn-success"> Read More </a> </div> </div> </div> </div> </div> </section> <!-- Farming Message --> <section class="py-5 bg-light"> <div class="container text-center"> <i class="bi bi-flower1 display-3 text-success"></i> <h2 class="mt-3 text-success"> Healthy Crops, Healthy Future </h2> <p class="text-muted"> Sustainable farming helps protect our environment and supports future generations. </p> <a href="/contact" class="btn btn-success"> Contact Us </a> </div>
 </section>
@endsection