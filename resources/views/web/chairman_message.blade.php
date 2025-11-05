  <!-- chairman message -->
  @php
   $chairmanContent = \App\Models\Section::where('slug','chairman_message')->first();
   
  @endphp
  <div class="chairman-msg-color">
      <div class="container-fluid">
          <div class="row">
              <div class="col-md-4 wow fadeInLeft">
                  <div class=" d-flex justify-content-center align-items-center position-relative">
                      <!-- Line Image -->
                      <!--<div class="chairman-line-design position-absolute">-->
                      <!--    <img src="{{ asset('/web/img/Line 52.png') }}" alt="Line" class="img-fluid">-->
                      <!--</div>-->

                      <!-- Main Image -->
                      <div class="chairman-img-margin">
                          <img src="{{ asset('/uploads/chairman_message/' . $chairman_message->image_path) }}"
                              alt="Chairman" class="chairman-img-img">
                      </div>
                  </div>

              </div>
              <div class="col-md-8 home-chariman-message-full-section">
                  <div class="chairman-title-margin-top wow fadeInUp">
                      <div class="d-flex flex-row justify-content-between align-items-center m-Leaves-responsiveness-chairmanmsg-home mb-3">
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                                    <div class="ms-1">
                                        <h2 class="text-success m-title-responsiveness-aboutus mb-0">{{ session('lang') == 'en' ? 'Our Chairman Message' : 'আমাদের চেয়ারম্যানের বার্তা'}}</h2>
                                    </div>
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                    </div>
                      
                      <!--<h2 class="text-success ms-5 chairman-title-margin-top-h2">{{$chairmanContent->title}}</h2>-->
                      <h2 class="chairman-title-margin-top-h2">
                          {{ session('lang') == 'en' ? 'Chairman Message Description' : 'চেয়ারম্যানের বার্তার বর্ণনা '}}
                      </h2>
                      <!--<h2 class="ms-5 chairman-title-margin-top-h2">{{$chairmanContent->description}}</h2>-->
                  </div>
                  <div class="wow fadeInRight">
                      <div class="mt-4">
                          <h3>
                              @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $chairman_message->title }}
                                        @else
                                           {{ getTranslatedValue('chairman_messages', 'title', $chairman_message->id) }}
                                        @endif
                            @endif
                          </h3>
                          <!--<h3>{{ $chairman_message->title }}</h3>-->
                          <h4 class="text-danger">
                              @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ $chairman_message->designation }}
                                        @else
                                           {{ getTranslatedValue('chairman_messages', 'designation', $chairman_message->id) }}
                                        @endif
                            @endif
                          </h4>
                          <!--<h4 class="text-danger">{{ $chairman_message->designation }}</h4>-->
                      </div>
                      <div class="mt-3" id="description" style="text-align: justify !important;">
                          <p class="short-description" style="text-align: justify !important;">
                              @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ \Illuminate\Support\Str::words(strip_tags($chairman_message->description), 250) }}
                                        @else
                                            {!! \Illuminate\Support\Str::words(strip_tags(getTranslatedValue('chairman_messages', 'description', $chairman_message->id))) !!}
                                        @endif
                            @endif
                              <!--{{ \Illuminate\Support\Str::words(strip_tags($chairman_message->description), 60) }}-->
                          </p>
                          <p class="full-description" style="display: none; text-align: justify !important;">
                              @if(session('lang'))
                                        @if(session('lang') == 'en')
                                            {{ strip_tags($chairman_message->description) }}
                                        @else
                                            {!! strip_tags(getTranslatedValue('chairman_messages', 'description', $chairman_message->id)) !!}
                                        @endif
                            @endif
                              <!--{{ strip_tags($chairman_message->description) }}-->
                          </p>
                      </div>
                      <div class="mb-4 mt-3">
                          <a href="javascript:void(0);" id="read-more-btn"
                              class="btn buynow-btn rounded-pill py-2 px-4 my-3 my-lg-0 flex-shrink-0">READ MORE</a>
                      </div>
                  </div>

                  <script>
                      document.getElementById('read-more-btn').addEventListener('click', function() {
                          var shortDescription = document.querySelector('.short-description');
                          var fullDescription = document.querySelector('.full-description');

                          if (shortDescription.style.display === 'none') {
                              // Show short description and hide full description
                              shortDescription.style.display = 'inline';
                              fullDescription.style.display = 'none';
                              this.textContent = 'READ MORE';
                          } else {
                              // Show full description and hide short description
                              shortDescription.style.display = 'none';
                              fullDescription.style.display = 'inline'; // or 'block' if you prefer
                              this.textContent = 'READ LESS';
                          }
                      });
                  </script>


              </div>
          </div>
      </div>
  </div>
