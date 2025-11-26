@extends('layouts.headerfooter')

   


    <div class="main_wrapper">

        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6 col-12 mb-5">
                    <h1>A digital agency shaping ideas into products</h1>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ab, eveniet commodi dicta in magni hic
                        ducimus minima praesentium adipisci eaque!</p>
                    <a href="services.html" class="main-btn">Get Started <i class="ri-arrow-right-fill"></i></a>
                </div>
                <div class="col-lg-6 col-md-6 col-12 mb-5">
                    <img src="images/banner5-image.png" class="img-fluid" alt="">
                </div>
            </div>
        </div>

    </div>


    <section class="about_wrapper">
        <div class="container">
            <div class="grid_column">
                <div class="left">
                    <img src="images/about-img.png" class="img-fluid" alt="">
                </div>
                <div class="right">
                    <h2 class="main_heading">We are fully integrated <br> Digital Agency</h2>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Hic voluptatem animi repellendus?
                        Recusandae dolores, reprehenderit in nemo reiciendis quod veritatis aut, iste accusamus nihil
                        distinctio excepturi maiores, animi facilis sed.</p>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ratione impedit, debitis, doloremque
                        alias ea aspernatur a fugit nemo quos adipisci omnis amet ducimus autem? Nulla quisquam
                        doloribus consectetur, sunt placeat possimus est sapiente atque, tempora, laborum delectus
                        soluta perspiciatis expedita aut nihil magnam explicabo id esse nobis aspernatur quo deleniti?
                    </p>
                    <a href="about.html" class="main-btn">Know More <i class="ri-arrow-right-fill"></i></a>
                </div>
            </div>
        </div>
    </section>


    <section class="service_wrapper">
        <div class="container">
            <div class="row">
                <div class="text-center">
                    <h3 class="main_heading">Our Services</h3>


                </div>
            </div>


            <div class="grid_row">
                @foreach($services as $val)
                <div class="item item-{{$loop->iteration}}">
                    <div class="service_icon">
                        <img src="images/services/digital-marketing.png" alt="">
                    </div>
                    <h3 class="service_name">{{$val->name}}</h3>
                    <p class="service_desc">{!!$val->desc!!}</p>

                    <a href="digital-marketing.html" class="know-more-btn">Know More <i class="ri-arrow-right-fill"></i></a>
                </div>
                @endforeach


            



            </div>
        </div>
    </section>

    <div class="testimonial_wrapper">
        <div class="container">
            <div class="row mb-5">
                <div class="text-center">
                    <h3 class="main_heading">Testimonials</h3>
                </div>
            </div>

            <div class="swiper mySwiper">
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <div class="author-area">
                            <div class="author">
                                <div class="author-img">
                                    <img src="images/testimonial/client21.png" alt="image">
                                </div>
                                <div class="author-desig">
                                    <h5>Mr. Majid MK</h5>
                                    <p>Company Name</p>
                                </div>
                            </div>
                        </div>
                        <p class="para">Lorem ipsum dolor sit amet consectetur adipisicing elit. Deleniti asperiores animi voluptates placeat temporibus voluptate tempore rerum ipsam voluptas? Dignissimos corporis doloribus alias quia ullam aut obcaecati voluptatem odit dolorem rem esse voluptates culpa deserunt, maxime quod rerum odio aperiam.</p>

                        

                    </div>

                    <div class="swiper-slide">
                        <div class="author-area">
                            <div class="author ">
                                <div class="author-img">
                                    <img src="images/testimonial/client22.png" alt="image">
                                </div>
                                <div class="author-desig">
                                    <h5>Mr. Noorudheen</h5>
                                    <p>Company Name</p>
                                </div>
                            </div>

                        </div>
                        <p class="para">Lorem ipsum dolor sit amet consectetur adipisicing elit. Rem laboriosam ea cumque esse provident doloribus velit veritatis deserunt voluptatem consectetur fugit dolorum maxime neque unde sit, dolores cum. Eaque aut optio tenetur in incidunt vero consectetur, earum deleniti ducimus rerum.</p>

                        

                    </div>

                    <div class="swiper-slide">
                        <div class="author-area">
                            <div class="author ">
                                <div class="author-img">
                                    <img src="images/testimonial/client21.png" alt="image">
                                </div>
                                <div class="author-desig">
                                    <h5>Miss. Aswathy</h5>
                                    <p>Company Name</p>
                                </div>
                            </div>

                        </div>


                        <p class="para">Lorem ipsum dolor sit amet consectetur adipisicing elit. Minima, voluptas! Est repellat sunt molestiae fugit obcaecati atque iure, alias aspernatur ullam, voluptate explicabo consequuntur impedit. Voluptates ipsa libero ipsum velit doloremque, aliquam assumenda eum doloribus dolor officiis dolore minus nemo?</p>

                        
                    </div>

                </div>
            </div>
        </div>
    </div>





    <div class="blog_section">
        <div class="container">

            <div class="row mb-5">
                <div class="text-center">
                    <h3 class="main_heading">Latest Blogs</h3>


                </div>
            </div>

            <div class="row justify-content-center">
 @foreach($blog as $val)
                <div class="col-lg-4 col-md-6 col-12 mb-5">
                    <div class="blog">
                        <div class="blog_image">
                            <img src="{{ asset('uploads/blog/' . $val->image) }}" class="img-fluid" alt="">
                        </div>
    
                        <div class="date">
                            <p class="text-muted"><i class="ri-calendar-2-fill"></i> 12 Oct 2023</p>
                        </div>
    
                        <h3 class="blog_title">{{$val->name}}</h3>
    
                        <a href="{{ route('blog.details', $val->slug) }}" class="know-more-btn">Read More <i class="ri-arrow-right-fill"></i></a>
                    </div>
                </div>
                @endforeach

              

               

            </div>
        </div>
    </div>


    <section class="clients_section">
        <div class="container">
            <div class="row">
                <div class="text-center">
                    <h3 class="main_heading">Our Clients</h3>


                </div>
            </div>

            <div class="swiper clientSwiper">
                <div class="swiper-wrapper">

                @foreach($clients as $vsls)
                    <div class="swiper-slide">
                        <div class="client_image">
                            <img src="{{ asset('uploads/client/' . $vsls->image) }}" alt="">
                        </div>
                    </div>
                    @endforeach
                   
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>


     <script src="{{asset('js/bootstrap.min.js')}}"></script>
    <script src="{{asset('js/jquery.min.js')}}"></script>
    <script src="{{asset('js/main.js')}}"></script>
    <script src="{{asset('js/swiper-bundle.min.js')}}"></script>
    <script src="{{asset('js/lightbox.js')}}"></script>


 <script>
        var swiper = new Swiper(".mainSlider", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });



        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 10,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 1,
                    spaceBetween: 40,
                },
                1024: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
            },
        });



        var swiper = new Swiper(".clientSwiper", {
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 4,
                    spaceBetween: 40,
                },
                1024: {
                    slidesPerView: 5,
                    spaceBetween: 30,
                },
            },
        });
    </script>
