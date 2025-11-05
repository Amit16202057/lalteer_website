<style>
    ul .li {
        text-decoration: none;
        color: black;
    }
</style>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <!-- Video Loader -->
        max-width: 80%; max-height: 80%
            <source src="/uploads/website-loading-video.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="bg-light">
        <div class="container-fluid topbar px-5 d-none d-lg-block">
            <div class="row gx-0 align-items-center">
                <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                    <div class="d-flex flex-wrap">
                        <a href="tel:+880244862012-18" class="text-muted small me-4"><i
                                class="fas fa-phone-alt text-primary me-2"></i>
                                @if(session('lang'))
                                            @if(session('lang') == 'en')
                                                {{ $setting->phone_one }}
                                            @else
                                               {{ getTranslatedValue('settings', 'phone_one', $setting->id) }}
                                            @endif
                                @endif
                                <!--{{ $setting->phone_one }}-->
                                </a>
                        <a href="tel:+880 2 58610012-18" class="text-muted small me-4"><i
                                class="fas fa-phone-alt text-primary me-2"></i>
                                @if(session('lang'))
                                            @if(session('lang') == 'en')
                                                {{ $setting->phone_two }}
                                            @else
                                               {{ getTranslatedValue('settings', 'phone_two', $setting->id) }}
                                            @endif
                                @endif
                                <!--{{ $setting->phone_two }}-->
                                </a>
                    </div>
                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        <span id="catalogue-id" class="me-3 text-dark text-decoration-none">
                            <a href="/#catalogue-section" class="text-black" data-lang="en">{{ session('lang') == 'en' ? 'CATALOGUE' : 'ক্যাটালগ'}}</a>
                        </span>
                        @php
                            $lang = session('lang', 'en'); // Default to 'en' if not set
                        @endphp

                        <div class="bg-white px-4 py-1 rounded d-flex justify-content-between align-items-center">
                            <a href="{{ url('set-language/en') }}"
                               id="lang-en"
                               class="me-2 text-lang {{ $lang == 'en' ? 'text-danger' : '' }}"
                               data-lang="en">EN</a>

                            <div class="vr mx-2"></div>

                            <a href="{{ url('set-language/bn') }}"
                               id="lang-bn"
                               class="text-lang {{ $lang == 'bn' ? 'text-danger' : '' }}"
                               data-lang="bn">বাং</a>
                        </div>



                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Add event listeners to language options
    document.querySelectorAll('.text-lang').forEach(function (element) {
        element.addEventListener('click', function () {
            const lang = this.getAttribute('data-lang'); // Get the selected language (en or bn)

            // Send the selected language to the server via AJAX
            fetch("/set-language", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ lang: lang })
            })
            .then(response => response.json())
            .then(data => {
                // Optionally, do something with the response, like updating the UI
                if (data.success) {
                    window.location.reload(); // Reload the page after the language is set
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
</script>

    <!-- Topbar End -->

    <!-- Navbar & Hero Start -->
    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-1 px-lg-1 py-3 py-lg-0">
            <a href="{{ url('/') }}" class="navbar-brand p-0">
                <!-- <h1 class="text-primary"><i class="fas fa-search-dollar me-3"></i>Stocker</h1> -->
                <img src="{{ asset('/uploads/setting/' . $setting->logo_path) }}" alt="Logo">
            </a>
            <div class="bg-white px-3 py-1 rounded d-flex justify-content-between align-items-center d-block d-md-none">
                            <a href="{{ url('set-language/en') }}"
                               id="lang-en"
                               class="me-2 text-lang {{ $lang == 'en' ? 'text-danger' : '' }}"
                               data-lang="en">EN</a>

                            <div class="vr mx-2"></div>

                            <a href="{{ url('set-language/bn') }}"
                               id="lang-bn"
                               class="text-lang {{ $lang == 'bn' ? 'text-danger' : '' }}"
                               data-lang="bn">বাং</a>

            </div>
            <span id="catalogue-id" class=" text-dark text-decoration-none d-block d-md-none">
                            <a href="/#catalogue-section" class="text-black" data-lang="en">{{ session('lang') == 'en' ? 'CATALOGUE' : 'ক্যাটালগ'}}</a>
                        </span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <!-- <a href="{{ route('home') }}" class="nav-item nav-link {{ Request::routeIs('home') ? 'active' : '' }}">{{ session('lang') == 'en' ? 'HOME' : 'হোম' }}</a> -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link {{ Request::routeIs('aboutus', 'aboutushistory') ? 'active' : '' }}" data-bs-toggle="dropdown">
                            <span class="dropdown-toggle">{{ session('lang') == 'en' ? 'ABOUT US' : 'আমাদের সম্পর্কে' }}</span>
                        </a>
                        <div class="dropdown-menu m-0">
                            <a href="{{ route('aboutus') }}" class="dropdown-item {{ Request::routeIs('aboutus') ? 'active' : '' }}">{{ session('lang') == 'en' ? 'ABOUT US' : 'আমাদের সম্পর্কে' }}</a>
                            <a href="{{ route('aboutushistory') }}" class="dropdown-item {{ Request::routeIs('aboutushistory') ? 'active' : '' }}">{{ session('lang') == 'en' ? 'HISTORY' : 'ইতিহাস' }}</a>
                        </div>
                    </div>
                    @php
                        $categories = \App\Models\CropsCategory::get();

                    @endphp
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link {{ Request::routeIs('crops*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                            <span class="dropdown-toggle">{{ session('lang') == 'en' ? 'CROPS' : 'ফসল' }}</span>
                        </a>
                        <div class="dropdown-menu m-0 dropdown-grid">
                            @foreach ($categories as $category)
                                <a href="{{ route('crops', $category->slug) }}"
                                    class="dropdown-item text-start {{ Request::is('crops/' . $category->slug) ? 'active' : '' }}">
                                    @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $category->title }}
                                        @else
                                           {{ getTranslatedValue('crops_categories', 'title', $category->id) }}
                                        @endif
                                    @endif
                                    <!--{{ $category->title }}-->
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('researchanddevelopment') }}" class="nav-item nav-link {{ Request::routeIs('researchanddevelopment') ? 'active' : '' }}">
                        {{ session('lang') == 'en' ? 'R & D' : 'গবেষণা ও উন্নয়ন ' }}
                    </a>
                    <a href="{{ route('farmers') }}" class="nav-item nav-link {{ Request::routeIs('farmers') ? 'active' : '' }}">{{ session('lang') == 'en' ? 'FARMERS ' : 'কৃষকরা ' }}</a>
                     <div class="nav-item dropdown">
                        <a href="#" class="nav-link {{ Request::routeIs('projects*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                            <span class="dropdown-toggle">{{ session('lang') == 'en' ? 'PROJECTS ' : 'প্রকল্প ' }}</span>
                        </a>
                        <div class="dropdown-menu m-0">
                            <a href="{{ route('projects') }}" class="dropdown-item {{ Request::routeIs('projects') ? 'active' : '' }}">{{ session('lang') == 'en' ? 'ALL' : 'সব ' }}</a>
                            <a href="{{ route('projects', ['status' => 'ongoing']) }}" class="dropdown-item {{ Request::routeIs('projects') && Request::get('status') === 'ongoing' ? 'active' : '' }}">
                                {{ session('lang') == 'en' ? 'ON GOING' : 'চলছে' }}
                            </a>
                            <a href="{{ route('projects', ['status' => 'completed']) }}" class="dropdown-item {{ Request::routeIs('projects') && Request::get('status') === 'completed' ? 'active' : '' }}">
                                {{ session('lang') == 'en' ? 'COMPLETE' : 'সম্পূর্ণ ' }}
                            </a>
                        </div>
                    </div>
                  <!-- <div class="nav-item dropdown">
                        <a href="#" class="nav-link {{ Request::is('newsletter*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                            <span class="dropdown-toggle">{{ session('lang') == 'en' ? 'NEWSLETTER' : 'নিউজলেটার ' }}</span>
                        </a>
                        <div class="dropdown-menu m-0">
                            <a href="{{ route('newsletter', ['section' => 'photos']) }}"
                               class="dropdown-item {{ Request::get('section') === 'photos' ? 'active' : '' }}">{{ session('lang') == 'en' ? 'PHOTOS' : 'ছবি ' }}</a>
                            <a href="{{ route('newsletter', ['section' => 'videos']) }}"
                               class="dropdown-item {{ Request::get('section') === 'videos' ? 'active' : '' }}">{{ session('lang') == 'en' ? 'VIDEOS' : 'ভিডিও ' }}</a>
                            <a href="{{ route('newsletter', ['section' => 'news']) }}"
                               class="dropdown-item {{ Request::get('section') === 'news' ? 'active' : '' }}">{{ session('lang') == 'en' ? 'NEWS & BLOGS' : 'সংবাদ ও ব্লগ ' }}</a>
                        </div>
                    </div> -->


                   <a href="{{ route('gallery') }}" class="nav-item nav-link {{ Request::routeIs('gallery') ? 'active' : '' }}">{{ session('lang') == 'en' ? 'GALLERY' : 'গ্যালারি ' }}</a>
                    <!-- <a href="{{ route('contactus') }}" class="nav-item nav-link {{ Request::routeIs('contactus') ? 'active' : '' }}">{{ session('lang') == 'en' ? 'CONTACT US' : 'যোগাযোগ ' }}</a> -->
                </div>
              <!-- <a href="http://organic.lalteer.com/"
                   class="btn buynow-btn rounded-pill py-2 px-4 my-3 my-lg-0 flex-shrink-0"
                   target="_blank"
                   rel="noopener noreferrer">
                   {{ session('lang') == 'en' ? 'BUY NOW' : 'এখনই কিনুন ' }}
                </a> -->

                <button type="button" class="btn btn-danger ms-2" data-bs-toggle="modal"
                    data-bs-target="#exampleModal"><i class="bi bi-list">Achievements</i></button>
            </div>
        </nav>



        <div class="modal fade h-100" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="text-center">
                            <img src="{{ asset('/uploads/setting/' . $setting->logo_path) }}" alt=""
                                style="width: 80px; height: auto;">
                            <h4 class="text-success mt-3">
                                @if(session('lang'))
                                         @if(session('lang') == 'en')
                                            {{ $setting->tag_line }}
                                        @else
                                           {{ getTranslatedValue('settings', 'tag_line', $setting->id) }}
                                        @endif
                                    @endif
                                <!--{{ $setting->tag_line ?? 'Write Your Tag Line Here' }}-->
                            </h4>
                        </div>
                        <div style="margin-top: 50px;">
                            <div class="row">
                                <div class="col-md-3" style="border-right: 3px solid red;">
                                    <div>
                                        <h4 style="color: #4D4C4C;">{{ session('lang') == 'en' ? 'Our Certification' : 'আমাদের সার্টিফিকেশন ' }}</h4>
                                        <div>
                                            @php
                                                $images = json_decode($setting->certification_multiple_images, true); // Decode the JSON string to an array
                                            @endphp
                                            @if (!empty($images) && is_array($images))
                                                @forelse ($images as $index=>$image)
                                                    <img src="{{ asset('/uploads/certifications/' . $image) }}"
                                                        alt="" class="img-fluid"
                                                        style="width: 50px; height: auto;">
                                                @empty
                                                @endforelse
                                            @endif
                                        </div>
                                    </div>
                                    <div style="margin-top: 50px;">
                                        <h4 style="color: #4D4C4C;">{{ session('lang') == 'en' ? 'Our Achievements' : 'আমাদের অর্জনসমূহ ' }}</h4>
                                        <div class="mt-3 bg-light rounded-2 border-1 text-center p-2">
                                            <div class="row">
                                                @php
                                                    $images = json_decode($setting->achievement_multiple_images, true); // Decode the JSON string to an array
                                                @endphp

                                                @if (!empty($images) && is_array($images))
                                                    @forelse ($images as $index=>$image)
                                                        <div class="col-md-6 d-flex justify-content-center mt-2">
                                                            <img src="{{ asset('/uploads/achievements/' . $image) }}"
                                                                alt="" class="img-fluid"
                                                                style="width: 175px; height: 154px;">
                                                        </div>
                                                    @empty
                                                    @endforelse
                                                @endif

                                            </div>



                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-9 px-4">
                                    <div class="row">
                                        <div class="col-md-3 text-center">
                                            <a href="{{ route('home') }}" class="nav-item nav-link active">{{ session('lang') == 'en' ? 'Home' : 'হোম' }}</a>
                                            <div class="nav-item dropdown">
                                                <a href="#" class="nav-link" data-bs-toggle="dropdown">
                                                    <span class="dropdown-toggle">{{ session('lang') == 'en' ? 'ABOUT US' : 'আমাদের সম্পর্কে' }}</span>
                                                </a>
                                                <div class="dropdown-menu m-0">
                                                    <a href="{{ route('aboutus') }}" class="dropdown-item">
                                                        {{ session('lang') == 'en' ? 'ABOUT US' : 'আমাদের সম্পর্কে' }}
                                                        </a>
                                                    <a href="{{ route('aboutushistory') }}"
                                                        class="dropdown-item">{{ session('lang') == 'en' ? 'History' : 'ইতিহাস' }}</a>
                                                </div>
                                            </div>

                                            <div class="nav-item dropdown">
                                                <a href="#" class="nav-link dropdown-toggle"
                                                    id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    {{ session('lang') == 'en' ? 'CROPS' : 'ফসল' }}
                                                </a>
                                                <div class="dropdown-menu m-0" aria-labelledby="navbarDropdown">
                                                    <div class="dropdown__grid">
                                                        @foreach ($categories as $category)
                                                            <a href="{{ route('crops', $category->slug) }}"
                                                                class="dropdown-item text-start">
                                                                @if(session('lang'))
                                                                     @if(session('lang') == 'en')
                                                                        {{ $category->title }}
                                                                    @else
                                                                       {{ getTranslatedValue('crops_categories', 'title', $category->id) }}
                                                                    @endif
                                                                @endif
                                                                <!--{{ $category->title }}-->
                                                                </a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <div class="nav-item dropdown">
                                                <a href="#" class="nav-link" data-bs-toggle="dropdown">
                                                    <span class="dropdown-toggle">{{ session('lang') == 'en' ? 'PROJECTS ' : 'প্রকল্প '}}</span>
                                                </a>
                                                <div class="dropdown-menu m-0">
                                                    <a href="{{ route('projects') }}" class="dropdown-item">{{ session('lang') == 'en' ? 'ALL' : 'সব ' }}</a>
                                                    <a href="{{ route('projects') }}" class="dropdown-item">
                                                        {{ session('lang') == 'en' ? 'ON GOING' : 'চলছে' }}
                                                        </a>
                                                    <a href="{{ route('projects') }}"
                                                        class="dropdown-item">{{ session('lang') == 'en' ? 'COMPLETE' : 'সম্পূর্ণ ' }}</a>
                                                </div>
                                            </div>
                                            <!-- <div class="nav-item dropdown">
                                                <a href="#" class="nav-link" data-bs-toggle="dropdown">
                                                    <span class="dropdown-toggle">{{ session('lang') == 'en' ? 'NEWSLETTER' : 'নিউজলেটার ' }}</span>
                                                </a>
                                                <div class="dropdown-menu m-0">
                                                    <a href="{{ route('newsletter') }}"
                                                        class="dropdown-item">{{ session('lang') == 'en' ? 'PHOTOS' : 'ছবি ' }}</a>
                                                    <a href="{{ route('newsletter') }}"
                                                        class="dropdown-item">{{ session('lang') == 'en' ? 'VIDEOS' : 'ভিডিও ' }}</a>
                                                    <a href="{{ route('newsletter') }}" class="dropdown-item">
                                                        {{ session('lang') == 'en' ? 'NEWS & BLOGS' : 'সংবাদ ও ব্লগ ' }}
                                                        </a>
                                                </div>
                                            </div> -->
                                        </div>
                                        <div class="col-md-3 text-center">
                                            <ul style="list-style: none;">
                                                <li class="mb-3"><a href="{{ route('researchanddevelopment') }}">
                                                    {{ session('lang') == 'en' ? 'R & D' : 'গবেষণা ও উন্নয়ন ' }}
                                                        </a></li>
                                                <li class="mb-3"><a href="{{ route('farmers') }}">{{ session('lang') == 'en' ? 'Farmers' : 'কৃষকরা ' }}</a></li>
                                                <li class="mb-3"><a href="{{ route('gallery') }}">{{ session('lang') == 'en' ? 'GALLERY' : 'গ্যালারি ' }}</a></li>
                                                <li class="mb-3"><a href="#">{{ session('lang') == 'en' ? 'Career' : 'কেরিয়ার ' }}</a></li>
                                                <!-- <li class="mb-3"><a href="{{ route('contactus') }}">{{ session('lang') == 'en' ? 'CONTACT US' : 'যোগাযোগ ' }}</a> -->
                                                </li>
                                            </ul>

                                        </div>
                                        <div class="col-md-3 text-center">
                                            <a href=""
                                                class="btn buynow-btn rounded-pill py-2 px-4 my-3 my-lg-0 flex-shrink-0">
                                                {{ session('lang') == 'en' ? 'BUY NOW' : 'এখনই কিনুন ' }}
                                                </a>
                                            <h5 class="my-3">{{ session('lang') == 'en' ? 'FOLLOW US' : 'আমাদের অনুসরণ করুন  ' }}</h5>
                                            <div class="d-flex justify-content-center align-items-center">
                                                <a class="btn btn-success btn-sm-square rounded-circle me-3"
                                                    href="{{ $social->facebook }}"><i
                                                        class="fab fa-facebook-f text-white"></i></a>
                                                <a class="btn btn-success btn-sm-square rounded-circle me-3"
                                                    href="{{ $social->twitter }}"><i
                                                        class="fab fa-twitter text-white"></i></a>
                                                <a class="btn btn-success btn-sm-square rounded-circle me-3"
                                                    href="{{ $social->instagram }}"><i
                                                        class="fab fa-instagram text-white"></i></a>
                                                <a class="btn btn-success btn-sm-square rounded-circle me-0"
                                                    href="{{ $social->linkedin }}"><i
                                                        class="fab fa-linkedin-in text-white"></i></a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>


    </div>
    <!-- Navbar & Hero End -->
