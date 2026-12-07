@extends('Homelayout')
@section('contact')
<!-- ================= HERO ================= -->
 <section class="hero">
      <div class="container">
        <div class="hero-content">

        
             <span class="badge bg-success mb-3">SMART AGRICULTURE  </span> 
             <h1>Growing a better <br><span class="text-warning">Tomorrow</span>
             </h1>
              <p> We support farmers with modern agricultural solutions, sustainable farming methods and better crop management. </p>
               <p class="text-success">Method and better crop management</p>
               <a href="/Services" class="btn btn-success btn-lg me-2"> Explore Services </a>
              <a href="/about" class="btn btn-outline-warning btn-lg text-white"> Learn More </a>
             </div>
             </div> 
             </section> 


             <!-- ================= ABOUT ================= -->
              <section id="about" class="py-5">
                <div class="container">
                   <div class="row align-items-center g-5">
                      <div class="col-lg-6">
                         <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449" class="about-img" alt="Agriculture">
                         </div>
                          <div class="col-lg-6">
                            <span class="text-success fw-bold"> ABOUT GREENFARM </span> 
                            <h2 class="section-title display-5 mt-2"> Modern Farming for a Better Future </h2>
                             <p class="text-muted mt-3"> GreenFarm is an agriculture platform focused on helping farmers improve productivity through modern farming techniques and sustainable agricultural practices. </p>
                              <p class="text-muted"> Our goal is to connect farmers with useful information, better farming solutions and technology. </p>
                               <a href="/about" class="btn btn-success"> Read More </a>
                               </div>
                               </div>
                               </div>
                               </section> 
                               <!-- ================= SERVICES ================= -->
                                 <section id="services" class="py-5 bg-light"> <div class="container"> <div class="text-center mb-5"> <span class="text-success fw-bold"> WHAT WE DO </span> <h2 class="section-title display-6"> Our Agriculture Services </h2> <p class="text-muted"> Solutions designed to support modern farmers. </p> </div> <div class="row g-4"> <div class="col-md-4"> <div class="card service-card h-100 p-4 text-center"> <div class="service-icon"> <i class="bi bi-flower1"></i> </div> <h4 class="mt-3"> Crop Management </h4> <p class="text-muted"> Get useful information about crop planning, cultivation and management. </p> <a href="#" class="text-success fw-bold"> Learn More → </a> </div> </div> <div class="col-md-4"> <div class="card service-card h-100 p-4 text-center"> <div class="service-icon"> <i class="bi bi-droplet-half"></i> </div> <h4 class="mt-3"> Smart Irrigation </h4> <p class="text-muted"> Learn about efficient irrigation techniques for healthy crops. </p> <a href="#" class="text-success fw-bold"> Learn More → </a> </div> </div> <div class="col-md-4"> <div class="card service-card h-100 p-4 text-center"> <div class="service-icon"> <i class="bi bi-tree"></i> </div> <h4 class="mt-3"> Organic Farming </h4> <p class="text-muted"> Explore sustainable and environmentally friendly farming practices. </p> <a href="#" class="text-success fw-bold"> Learn More → </a> </div> </div> </div> </div> </section> <!-- ================= CROPS ================= --> <section id="crops" class="py-5"> <div class="container"> <div class="text-center mb-5"> <span class="text-success fw-bold"> POPULAR CROPS </span> <h2 class="section-title display-6"> Explore Our Crops </h2> </div> <div class="row g-4"> <div class="col-md-4"> <div class="card border-0 shadow-sm"> <img src="https://images.unsplash.com/photo-1574323347407-f5e1ad6d020b" class="card-img-top" height="230" style="object-fit:cover;" alt="Wheat"> <div class="card-body"> <h4 class="text-success"> Wheat </h4> <p class="text-muted"> One of the major food crops cultivated around the world. </p> </div> </div>
                                  </div> <div class="col-md-4"> <div class="card border-0 shadow-sm">
                                     <img src="{{asset('img/rice-img.png')}}" class="card-img-top" height="230" style="object-fit:cover;" alt="Rice"> <div class="card-body"> <h4 class="text-success"> Rice </h4> <p class="text-muted"> A widely cultivated crop and an important source of food. </p> </div> </div> </div> <div class="col-md-4"> <div class="card border-0 shadow-sm"> <img src="https://images.unsplash.com/photo-1598512752271-33f913a5af13" class="card-img-top" height="230" style="object-fit:cover;" alt="Vegetables"> <div class="card-body"> <h4 class="text-success"> Vegetables </h4> <p class="text-muted"> Fresh vegetables grown using sustainable farming methods. </p> </div> </div> </div> </div> </div> </section> 
                                    <!-- ================= STATS ================= --> 
                                     <section class="stats py-5">
                                        <div class="container"> 
                                          <div class="row text-center">
                                              <div class="col-md-3">
                                                 <h2>500+</h2> 
                                                 <p>Farmers</p> 
                                                </div>
                                                 <div class="col-md-3"> 
                                                   <h2>50+</h2>
                                                    <p>Villages</p> 
                                                   
                                                   </div>
                                                    <div class="col-md-3">
                                                       <h2>100+</h2> 
                                                       <p>Projects</p> 
                                                      </div>
                                                       <div class="col-md-3"> 
                                                         <h2>10+</h2> 
                                                         <p>Years Experience</p>
                                                       </div>
                                                       </div> 
                                                      </div>
                                                    </section> 
                                                    <!-- ================= CONTACT ================= -->
                                                      <section id="contact" class="py-5">
                                                          <div class="container"> 
                                                            <div class="text-center mb-5"> 
                                                               <span class="text-success fw-bold"> GET IN TOUCH </span>
                                                                <h2 class="section-title display-6"> Contact Us </h2> 
                                                               </div> 
                                                               <div class="row justify-content-center">
                                                                   <div class="col-lg-8"> 
                                                                     

                                                                     <!-- Success Message -->
                    @if(session('success'))

                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>

                    @endif


                    <!-- Validation Errors -->
                    @if($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                                                                   <form action="{{ route('contact.store') }}" method="POST">

                        @csrf


                        <!-- Name -->
                        <div class="mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Enter your name"
                                value="{{ old('name') }}"
                                required
                            >

                        </div>


                        <!-- Email -->
                        <div class="mb-3">

                            <label class="form-label">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                value="{{ old('email') }}"
                                required
                            >

                        </div>


                        <!-- Phone -->
                        <div class="mb-3">

                            <label class="form-label">
                                Phone Number
                            </label>

                            <input
                                type="tel"
                                name="phonenumber"
                                class="form-control"
                                placeholder="Enter your phone number"
                                value="{{ old('phonenumber') }}"
                                required
                            >

                        </div>


                        <!-- Message -->
                        <div class="mb-3">

                            <label class="form-label">
                                Message
                            </label>

                            <textarea
                                name="message"
                                rows="5"
                                class="form-control"
                                placeholder="Write your message..."
                                required
                            >{{ old('message') }}</textarea>

                        </div>


                        <!-- Button -->
                        <button
                            type="submit"
                            class="btn btn-success"
                        >

                            <i class="bi bi-send-fill"></i>

                            Send Message

                        </button>

                    </form>

                                                   </div> 
                                                </div> 
                                             </div> 
                                          </section>
@endsection