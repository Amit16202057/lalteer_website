<style>
    #pdfViewerContainer {
        width: 100%;
        height: auto;
        background-color: #E6F6EE;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding-top: 50px;
    }

    #pdfCanvas {
        display: block;
        max-width: 80%;
        max-height: 90%;
        margin: auto;
        height: 400px;
    }

    .navigation-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(0, 0, 0, 0.5);
        color: white;
        border: none;
        padding: 10px 20px;
        font-size: 18px;
        cursor: pointer;
        z-index: 1000;
    }

    .left-btn {
        left: 20px;
    }

    .right-btn {
        right: 20px;
    }

    .navigation-btn:hover {
        background-color: rgba(0, 0, 0, 0.8);
    }

    .footer-controls {
        text-align: center;
        padding: 10px;
        background: #333;
        color: #fff;
    }

    .upload-btn {
        padding: 8px 16px;
        background-color: #28a745;
        color: white;
        margin: 10px;
        cursor: pointer;
        border-radius: 4px;
    }

    .upload-btn:hover {
        background-color: #218838;
    }





    #magazine {
        width: 100%;
        max-width: 1152px;
        height: 800px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    #magazine div {
        width: 33%;
        /* Default 3-column layout */
    }

    #magazine img {
        width: 100%;
        height: auto;
        object-fit: cover;
        border-radius: 5px;
    }

    /* Media Queries for Responsiveness */
    @media (max-width: 768px) {
        #magazine {
            width: 100% !important;
            max-width: 1146px;
            height: 220px !important;
        }
    }


    #carouselExample {
        position: relative;
        /* Required for absolute positioning of controls */
    }

    .carousel-control-prev,
    .carousel-control-next {
        position: absolute;
        top: 50%;
        /* Vertically center */
        transform: translateY(-50%);
        /* Correct the exact middle position */
        background-color: rgba(0, 0, 0, 0.5);
        /* Optional: make the buttons semi-transparent */
        border: none;
        padding: 10px;
        z-index: 5;
        /* Ensure buttons are on top */
    }

    /* Left button positioning */
    .carousel-control-prev {
        left: -5px;
        /* Adjust this for desired distance from the left */
    }

    /* Right button positioning */
    .carousel-control-next {
        right: -5px;
        /* Adjust this for desired distance from the right */
    }

    .caresouel-img-class {
        width: 25%;
    }

    /* Ensure the buttons look good on mobile too */
    @media (max-width: 768px) {

        .carousel-control-next {
            padding: 2px;
            align-items: center;
            justify-content: center;
            right: -340px;
            top: 30px;
        }

        .carousel-control-prev {
            padding: 2px;
            align-items: center;
            justify-content: center;
            left: 310px;
            top: 30px;
        }

        .caresouel-img-class {
            width: 100%;
        }
    }

    @media (max-width: 500px) {

        .carousel-control-next {
            padding: 2px;
            align-items: center;
            justify-content: center;
            right: -200px;
            top: 30px;
        }

        .carousel-control-prev {
            padding: 2px;
            align-items: center;
            justify-content: center;
            left: 185px;
            top: 30px;
        }

        .caresouel-img-class {
            width: 100%;
        }
    }

    @media (max-width: 375px) {

        .carousel-control-next {
            padding: 2px;
            align-items: center;
            justify-content: center;
            right: -135px;
            top: 30px;
        }

        .carousel-control-prev {
            padding: 2px;
            align-items: center;
            justify-content: center;
            left: 125px;
            top: 30px;
        }

        .caresouel-img-class {
            width: 100%;
        }
    }

    

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        font-size: 14px;
        width: 10px;
        height: 22px !important;
    }
    
    /*.custom-style-for-first {*/
    /*    margin-left: -30px !important;*/
    /*}*/
    #magazine.custom-style-for-first {
        /*margin-left: -30px !important;*/
        width: 100% !important;
    }
    
    @media (min-width: 768px) {
        .home-catalogue-caresouel-btn {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
        }
    }

</style>


<div class="container-fluid py-4" id="catalogue-section" style="background: url('/web/img/steptodown.com782570 1.jpg') no-repeat center center / cover;">
    <div class="d-flex flex-row justify-content-between align-items-center text-center crops-margin mb-3 wow fadeInUp">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="d-flex flex-row justify-content-center align-items-center m-Leaves-responsiveness-ourcatalouge-home">
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
                                    <div class="px-2">
                                        <h3 class="text-success fw-bold mb-0">
                                            {{ session('lang') == 'en' ? 'OUR CATALOGUE' : 'আমাদের ক্যাটালগ'}}
                                        </h3>
                                    </div>
                                    <div>
                                        <img src="{{ asset('/web/img/loader 2.png') }}" alt=""
                                                class="img-fluid">
                                    </div>
            </div>
        </div>
        <div class="col-md-4"></div>
    </div>

    {{-- <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div id="pdfViewerContainer" class="text-center">
                <!-- Left navigation button -->
                <button id="prevPage" class="navigation-btn left-btn">❮</button>

                <!-- PDF canvas -->
                <canvas id="pdfCanvas"></canvas>

                <!-- Right navigation button -->
                <button id="nextPage" class="navigation-btn right-btn">❯</button>
            </div>
        </div>
        <div class="col-md-3"></div>
    </div>

    <div class="footer-controls" class="text-center">
        <input type="file" id="fileInput" accept="application/pdf" style="display: none;">
        <span class="text-center">Page: <span id="currentPage">1</span> / <span id="totalPages">--</span></span>
    </div> --}}
    {{-- 

    <div id="pdfViewerContainer" class="text-center">
        <canvas id="pdfCanvas"></canvas>
    </div> --}}


    <div id="magazine">
        @if (session('lang') == 'en')
            @foreach ($catalogues as $catalogue)
                <div class="{{ $loop->first ? 'custom-style-for-first' : '' }}">
                    <img src="{{ asset($catalogue->photos_path) }}" alt="Catalogue Image">
                </div>
            @endforeach
        @else
            @foreach ($balanglacatalogues as $balanglacatalogue)
                <div class="{{ $loop->first ? 'custom-style-for-first' : '' }}">
                    <img src="{{ asset($balanglacatalogue->photos_path) }}" alt="Catalogue Image">
                </div>
            @endforeach
        @endif
    </div>





    <div class="home-catalogue-caresouel-btn" style="margin-top: 35px;">
        <!-- Left control button -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleSmall" data-bs-slide="prev"
            onclick="turn_now('previous')">

            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>

        <!-- Right control button -->
        <button id="next_button_" class="carousel-control-next" type="button" data-bs-target="#carouselExampleSmall" data-bs-slide="next"
            onclick="turn_now('next')">
            <span  class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    {{-- <div id="carouselExample" class="carousel slide">
        <div class="carousel-inner d-flex justify-content-center">
            @foreach ($catalogues as $index => $catalogue)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    <img src="{{ asset($catalogue->photos_path) }}" class="d-block img-fluid" alt="Catalogue Image">
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center" style="margin-top: 35px;">
            <!-- Left control button -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>

            <!-- Right control button -->
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div> --}}

<div class="text-center mt-4">
    @if ($dcatalogues && $dcatalogues->pdf_path)
        <div>
            <a href="{{ asset('/uploads/setting/' . (session('lang') == 'en' ? $dcatalogues->pdf_path : $dcatalogues->catalogue_path)) }}"
                download="{{ basename(session('lang') == 'en' ? $dcatalogues->pdf_path : $dcatalogues->catalogue_path) }}"
                class="btn buynow-btn rounded-pill py-2 px-4 my-3 my-lg-0 flex-shrink-0">
                {{ session('lang') == 'en' ? 'Download' : 'ডাউনলোড করুন' }}
                <i class="bi bi-file-earmark-arrow-down-fill ms-2"></i>
            </a>


          <a href="javascript:void(0)" 
           class="btn buynow-btn rounded-pill py-2 px-4 my-3 my-lg-0 flex-shrink-0" 
           data-bs-toggle="modal" 
           data-bs-target="#pdfPreviewModal">
           {{ session('lang') == 'en' ? 'Preview' : 'প্রিভিউ'}} <i class="bi bi-file-break ms-3"></i>
        </a>
        </div>
    @else
        <p>No catalogue available for download.</p>
    @endif
</div>

<!-- Modal for PDF Preview -->
<div class="modal fade" id="pdfPreviewModal" tabindex="-1" aria-labelledby="pdfPreviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="pdfPreviewModalLabel">{{ session('lang') == 'en' ? 'PDF Preview' : 'পিডিএফ প্রিভিউ'}}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
        <!-- PDF Preview Container -->
        <div id="pdfContainer"></div>
      </div>
    </div>
  </div>
</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const pdfUrl = "{{ asset('/uploads/setting/' . $dcatalogues->pdf_path) }}";

    $('#pdfPreviewModal').on('shown.bs.modal', function () {
        loadPDF(pdfUrl);
    });

    function loadPDF(url) {
        const pdfContainer = document.getElementById('pdfContainer');
        pdfContainer.innerHTML = "";
    
        pdfjsLib.getDocument(url).promise.then(function(pdfDoc) {
            for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
                pdfDoc.getPage(pageNum).then(function(page) {
                    const canvas = document.createElement('canvas');
                    canvas.setAttribute('data-page', page.pageNumber); // ← mark page
                    canvas.style.display = 'block';
                    const context = canvas.getContext('2d');
                    const scale = 1.2;
                    const viewport = page.getViewport({ scale });
    
                    canvas.width = viewport.width;
                    canvas.height = viewport.height;
    
                    const renderContext = {
                        canvasContext: context,
                        viewport: viewport
                    };
    
                    pdfContainer.appendChild(canvas);
    
                    // Observe visibility of canvas
                    observer.observe(canvas);
    
                    page.render(renderContext);
                });
            }
        }).catch(console.error);
    }
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            const isFirstPage = entry.target.getAttribute('data-page') === '1';
    
            if (entry.isIntersecting && isFirstPage) {
                pdfContainer.classList.add('custom-style-for-first');
            } else if (isFirstPage) {
                pdfContainer.classList.remove('custom-style-for-first');
            }
        });
    }, {
        threshold: 0.5
    });

  });
</script>
