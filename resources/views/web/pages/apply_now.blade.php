  @extends('web.layouts.master')
@section('content')
    <div class="container-fluid bredcrumb-bg-image"
        style="background: url('{{ asset('uploads/section/' . $section->image_path) }}'); position: relative; overflow: hidden; width: auto; height: 596px; background-position: center center; background-repeat: no-repeat; background-size: cover; padding: 140px 0 60px 0; transition: 0.5s;">
        <div class="container text-center py-5 bredcrumb-bg-img-text" style="max-width: 900px">
            <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                Career
            </h4>
            <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active text-primary">Career</li>
            </ol>
        </div>
        <div class="bredcrumb-bottom-img-div">
            <img class="bredcrumb-bottom-img" src="{{ asset('/web/img/Group 52 (1).png') }}" alt=""
                style="width: 100%;">
        </div>
    </div>
  <div class="container" style="padding-top:60px;padding-bottom:60px">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <div class="card contact_border">
                        <div class="card-header apply_head">
                            <div class="text-center header_text pb-0 make_all_title">Write Here</div>
                        </div>
                      <div class="card shadow-lg rounded-lg">
                        <div class="card-body p-4">
                            <h5 class="card-title text-center text-primary mb-4">Apply Now</h5>
                            <form action="{{ route('applyMail') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <!-- Name -->
                                <div class="form-row row mb-3">
                                    <div class="col-md-12">
                                        <label for="name" class="font-weight-bold text-secondary mb-2">Name:</label>
                                        <input type="text" class="form-control rounded-pill shadow-sm" id="name" name="name"
                                            placeholder="Enter Your Name*" required>
                                    </div>
                                </div>
                                <div class="form-row row mb-3">
                                    <div class="col-md-12">
                                        <label for="applying_for" class="font-weight-bold text-secondary mb-2">Applying For:</label>
                                        <input type="text" class="form-control rounded-pill shadow-sm" id="applying_for" name="applying_for"
                                            value="{{$career->title}}" readonly>
                                    </div>
                                </div>
                                
                                <!-- Email and Phone -->
                                <div class="form-row row mb-3">
                                    <div class="col-md-6">
                                        <label for="email" class="font-weight-bold text-secondary mb-2">Email:</label>
                                        <input type="email" class="form-control rounded-pill shadow-sm" id="email" name="email"
                                            placeholder="Enter Your Email*" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone" class="font-weight-bold text-secondary mb-2">Phone:</label>
                                        <input type="tel" class="form-control rounded-pill shadow-sm" id="phone" name="phone"
                                            placeholder="Enter Your Phone*" required>
                                    </div>
                                </div>
                    
                                <!-- CV Upload -->
                            <div class="form-group mb-4">
                                <label for="cv" class="font-weight-bold text-secondary mb-2">Upload Your Updated CV:</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="cv" name="cv">
                                    <label class="custom-file-label shadow-sm rounded-pill" for="cv">Choose file</label>
                                </div>
                            </div>
                    
                    
                                <!-- Submit Button -->
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-lg">
                                        Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>


                    </div>
                </div>
            </div>
        </div>
        <style>
            .custom-file-input {
    visibility: hidden;
    position: absolute;
}

.custom-file-label {
    display: block;
    width: 100%;
    padding: 0.5rem 1rem;
    text-align: center;
    cursor: pointer;
    border: 1px solid #ced4da;
    border-radius: 25px;
    background-color: #f8f9fa;
    transition: background-color 0.2s ease-in-out;
}

.custom-file-label:hover {
    background-color: #e9ecef;
}

        </style>
        @endsection