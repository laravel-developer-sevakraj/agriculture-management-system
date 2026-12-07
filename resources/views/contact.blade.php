@extends('Homelayout')

@section('contact')

<style>
    .banner {
        background-image: url('{{ asset('img/services-img.png') }}');
        height: 300px;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
</style>

<!-- Header -->
<section class="contact-header">

    <div class="container-fluid text-center">

        <div class="row banner">

            <div class="text-success pt-5">

                <h1>Contact GreenFarm</h1>

                <p>
                    We are here to support farmers and promote better agriculture.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- Contact Section -->
<section class="contact-section">

    <div class="container">

        <div class="row g-5">

            <!-- Contact Information -->
            <div class="col-lg-5">

                <h2 class="section-title">
                    Get In Touch
                </h2>

                <p class="text-muted">
                    Have questions about farming, crops, agriculture services
                    or our programs? Contact the GreenFarm team.
                </p>


                <!-- Address -->
                <div class="contact-info-card">

                    <div class="contact-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>

                    <div>
                        <h5>Our Address</h5>

                        <p>
                            GreenFarm Agriculture Center,<br>
                            Varanasi, Uttar Pradesh, India
                        </p>
                    </div>

                </div>


                <!-- Phone -->
                <div class="contact-info-card">

                    <div class="contact-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </div>

                    <div>
                        <h5>Phone</h5>

                        <p>
                            +91 98765 43210
                        </p>
                    </div>

                </div>


                <!-- Email -->
                <div class="contact-info-card">

                    <div class="contact-icon">
                        <i class="bi bi-envelope-fill"></i>
                    </div>

                    <div>
                        <h5>Email</h5>

                        <p>
                            info@greenfarm.com
                        </p>
                    </div>

                </div>

            </div>


            <!-- Contact Form -->
            <div class="col-lg-7">

                <div class="contact-form">

                    <h3>
                        Send Us a Message
                    </h3>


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

    </div>

</section>

@endsection