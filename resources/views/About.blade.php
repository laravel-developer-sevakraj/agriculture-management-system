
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
<!-- About Hero -->

<div class="container-flude">
    <div class="row banner">
  <section class="about-hero">
     <div class="container text-center text-success pt-5 ">
         <h1 >About GreenFarm</h1>
          <p> Growing today for a better tomorrow. </p> 
        </div>
</div>
</div>
     </section> 
     <!-- About Section -->
       <section class="py-5"> 
        <div class="container"> 
            <div class="row align-items-center g-5"> 
                <div class="col-md-6"> 
                    <img src="{{asset('img/agriculture.webp')}}" class="img-fluid rounded" alt="Agriculture"> </div> <div class="col-md-6"> <span class="text-success fw-bold"> WHO WE ARE </span>
                     <h2 class="mt-2"> We Believe in Modern Agriculture </h2> 
                     <p class="text-muted mt-3"> GreenFarm is an agriculture platform created to support farmers with modern farming knowledge, technology and sustainable agricultural practices. </p> <p class="text-muted"> We believe that technology and traditional farming knowledge can work together to create better opportunities for farmers. </p>
                      <p class="text-muted"> Our mission is to promote productive, sustainable and environmentally friendly agriculture. </p> 
                      <a href="/contact" class="btn btn-success"> Contact Us </a>
                     </div>
                     </div>
                     </div>
                     </section> 
                     <!-- Mission & Vision --> 
                      <section class="py-5 bg-light">
                         <div class="container">
                             <div class="text-center mb-5">
                                 <h2 class="text-success"> Our Mission & Vision 

                                 </h2>
                                  <p> Building a stronger agricultural future. </p> 
                                </div> <div class="row g-4"> <div class="col-md-6">
                                     <div class="card border-0 shadow-sm p-4 h-100">
                                         <div class="text-success display-5">
                                             <i class="bi bi-bullseye"></i>
                                             </div>
                                              <h3 class="mt-3"> Our Mission </h3> 
                                              <p class="text-muted"> To provide farmers with useful agricultural information, modern farming solutions and sustainable practices that can improve productivity. </p> 
                                            </div> 
                                        </div> 
                                        <div class="col-md-6">
                                             <div class="card border-0 shadow-sm p-4 h-100"> 
                                                <div class="text-success display-5">
                                                     <i class="bi bi-eye"></i> 
                                                    </div> 
                                                    <h3 class="mt-3"> Our Vision </h3> 
                                                    <p class="text-muted"> To create a future where farmers can use technology and sustainable methods to build a healthier and greener agricultural system. </p> </div> </div> </div> </div> </section>
                                                     <!-- Why Choose Us --> 
                                                      <section class="py-5"> 
                                                        <div class="container">
                                                             <div class="text-center mb-5">
                                                                 <h2 class="text-success"> Why Choose GreenFarm? </h2> 
                                                                </div> <div class="row g-4 text-center">
                                                                     <div class="col-md-3"> 
                                                                        <div class="p-4"> 
                                                                            <i class="bi bi-leaf display-4 text-success"></i> 
                                                                            <h5 class="mt-3"> Sustainable </h5>
                                                                             <p class="text-muted"> Environment-friendly farming practices. </p> 
                                                                            </div> </div> <div class="col-md-3"> 
                                                                                <div class="p-4">
                                                                                 <i class="bi bi-lightbulb display-4 text-success"></i> 
                                                                                 <h5 class="mt-3"> Modern Ideas </h5>
                                                                                  <p class="text-muted"> Modern solutions for modern agriculture. </p>
                                                                                 </div>
                                                                                 </div>
                                                                                  <div class="col-md-3"> 
                                                                                    <div class="p-4">
                                                                                         <i class="bi bi-people display-4 text-success"></i>
                                                                                          <h5 class="mt-3"> Farmer Focused </h5>
                                                                                           <p class="text-muted"> Solutions designed around farmers' needs. </p> 
                                                                                        </div>
                                                                                         </div>
                                                                                          <div class="col-md-3">
                                                                                             <div class="p-4">
                                                                                                 <i class="bi bi-graph-up-arrow display-4 text-success"></i> <h5 class="mt-3"> Better Growth </h5> <p class="text-muted"> Helping agriculture grow sustainably. </p> </div> </div> </div> </div> 
                                                                                                </section>
                                                                                                @endsection
                                                                                                

                                                                                                