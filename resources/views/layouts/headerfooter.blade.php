<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/x-icon" href="images/favicon.png">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Youlead Digital</title>
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/header.css')}}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <link rel="stylesheet" href="{{asset('css/responsive.css')}}">
    <link rel="stylesheet" href="{{asset('css/swiper-bundle.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/lightbox.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.2.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>



    <header>
        <!-- <div class="header_top">
            <div class="container">
                <div class="d-flex">
                    <ul class="social_icons">
                        <li><a href="#" target="_blank"><i class="ri-facebook-line"></i></a></li>
                        <li><a href="#" target="_blank"><i class="ri-instagram-line"></i></a></li>
                        <li><a href="#" target="_blank"><i class="ri-youtube-line"></i></a></li>
                    </ul>
                    <ul class="email-phone">
                        <li class="email">
                            <a href="mailto:mail@example.com"><i class="ri-mail-line"></i>mail@example.com</a>
                        </li>
                    </ul>
                </div>


            </div>
        </div> -->
        <nav>
            <div class="wrapper container">
                <div class="logo">
                    <a href="{{route('home')}}">
                        <img src="{{asset('images/logo.png')}}" class="img-fluid logo-img" alt="">
                    </a>
                </div>

                <input type="radio" name="slide" id="menu-btn">
                <input type="radio" name="slide" id="cancel-btn">
                <ul class="nav-links">
                    <label for="cancel-btn" class="btn cancel-btn"><i class="ri-close-line"></i></label>
                    <li><a href="{{route('home')}}">Home</a></li>
                    <li><a href="{{route('about')}}">About </a></li>
                    <li>
                        <a href="#" class="desktop-item">Services <i class="ri-arrow-down-s-line"></i></a>
                        <input type="checkbox" id="showService">
                        <label for="showService" class="mobile-item">Services <i
                                class="ri-arrow-down-s-line"></i></label>
                        <ul class="drop-menu">
                            <li><a href="web-designing-development.html">Web Designing & Development</a></li>
                            <li><a href="graphic-designing.html">Graphic Designing</a></li>
                            <li><a href="digital-marketing.html">Digital Marketing</a></li>
                            <li><a href="mobile-app-development.html">Mobile App Development</a></li>
                        </ul>
                    </li>
                    <li><a href="{{route('projects')}}">Projects</a></li>
                    <li><a href="{{route('blogs')}}">Blog</a></li>
                    <li><a href="{{route('contact')}}">Contact</a></li>





                </ul>


                <div>
                    <a href="{{url('/contact')}}" class=" main-btn">Get Started <i class="ri-arrow-right-fill"></i></a>
                </div>
                <label for="menu-btn" class="btn menu-btn"><i class="ri-menu-line"></i></label>
            </div>
        </nav>
    </header>



























      <footer>
        <div class="footer_link_details">
            <div class="container">

                <div class="footer_col">
                    <div class="footer_logo">
                        <img src="{{asset('images/white-logo.png')}}" class="img-fluid" alt="">
                    </div>

                    <p class="footer_desc">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ducimus ex
                        laboriosam impedit cumque sequi repellat.</p>
                </div>

                <div class="footer_col">
                    <h6 class="footer_title">Our Services</h6>

                    <ul class="footer_links">
                        <li class="footer_link">
                            <a href="digital-marketing.html">Digital Marketing</a>
                        </li>
                        <li class="footer_link">
                            <a href="web-designing-development.html">Web Designing</a>
                        </li>
                        <li class="footer_link">
                            <a href="web-designing-development.html">Web Development</a>
                        </li>
                        <li class="footer_link">
                            <a href="graphic-designing.html">Graphic Designing</a>
                        </li>
                        <li class="footer_link">
                            <a href="mobile-app-development.html">iOS Development</a>
                        </li>
                        <li class="footer_link">
                            <a href="mobile-app-development.html">Android Development</a>
                        </li>
                    </ul>
                </div>







                <div class="footer_col">
                    <h6 class="footer_title">Our Company</h6>

                    <ul class="footer_links">
                        <li class="footer_link">
                            <a href="about.html">About Company</a>
                        </li>
                        <li class="footer_link">
                            <a href="services.html">Our Services</a>
                        </li>
                        <li class="footer_link">
                            <a href="projects.html">Our Projects</a>
                        </li>

                        <li class="footer_link">
                            <a href="blog.html">Our Blogs</a>
                        </li>
                        <li class="footer_link">
                            <a href="contact.html">Contact Us</a>
                        </li>
                    </ul>
                </div>






                <div class="footer_col address_col">
                    <h6 class="footer_title">Contact Us</h6>

                    <ul>
                        <li><a href="#"><i class="fa-solid fa-location-dot"></i> 2nd floor, UL Cyber Park <br>
                                Nellikkode (PO)
                                Calicut
                            </a></li>
                        <li><a href="tel:+919947801100"><i class="fa-solid fa-phone"></i> +91 9947 801 100</a></li>
                        <li><a href="mailto:mail@example.com"><i class="fa-solid fa-envelope"></i>
                                mail@example.com</a></li>
                    </ul>

                    <ul class="social_icons">
                        <li><a href="#" target="_blank"><i class="ri-facebook-line"></i></a></li>
                        <li><a href="#" target="_blank"><i class="ri-instagram-line"></i></a></li>
                        <li><a href="#" target="_blank"><i class="ri-youtube-line"></i></a></li>
                    </ul>

                </div>

            </div>
        </div>


        <div class="copy_right">
            <p>© Copyright Youlead Digital 2023 . All Rights Reserved.</p>
        </div>

    </footer>


    <a href="//api.whatsapp.com/send?phone=+919947801100&amp;text=Hi ! I would like to get some information. Please help me"
        class="open-button"><i class="ri-whatsapp-line"></i></a>


    <style>
        /* Button used to open the chat form - fixed at the bottom of the page */
        .open-button {
            background-color: var(--primary-color);
            box-shadow: 0 0 3px rgba(0, 0, 0, 0.5);
            color: white;
            padding: 0px;
            border: none;
            cursor: pointer;
            opacity: 1;
            position: fixed;
            bottom: 23px;
            right: 28px;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
            border-radius: 30px;
        }

        .open-button i {
            font-size: 30px;
        }

        .open-button:hover i {
            color: #fff;
        }
    </style>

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
</body>

</html>