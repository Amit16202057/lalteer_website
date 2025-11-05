<div class="maps-margin-top">
    <div class="text-center crops-margin mb-3 wow fadeInUp">
        <div class="row">
             <div class="col-md-4"></div>
             <div class="col-md-4">
                 <div class="d-flex flex-row justify-content-center align-items-center m-Leaves-responsiveness-ourcrops-home mb-3">
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                                    <div class="px-2">
                                        <h3 class="text-success m-title-responsiveness-aboutus mb-0">{{ session('lang') == 'en' ? 'LOCAL DISTRIBUTION ' : 'স্থানীয় বিতরণ  '}}</h3>
                                    </div>
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                </div>
             </div>
             <div class="col-md-4"></div>
         </div>
        
     <video autoplay muted loop class="w-100" style="height: 600px; object-fit: cover;">
        <source src="{{ asset('uploads/setting/' . $setting->map_path) }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>


    </div>
</div>
