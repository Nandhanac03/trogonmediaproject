@extends('layouts.headerfooter')


    <div class="contact_page">
        <div class="container">
            <div class="card">

                <div class="card_text">
                    <h2>Get In Touch</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi mollitia aliquam optio sint enim nobis odit minima vero quas aliquid.</p>
                    <div class="flex_row">
                        <div class="item">
                            <div class="contact_icon">
                                <img src="images/telephone-call.png" class="img-fluid" alt="">
                            </div>
                            <div class="contact_details">
                                <h6>Phone</h6>
                                <a href="#">+91 9947 801 100</a>
                            </div>
                        </div>

                        <div class="item">
                            <div class="contact_icon">
                                <img src="images/email.png" class="img-fluid" alt="">
                            </div>
                            <div class="contact_details">
                                <h6>E-mail</h6>
                                <a href="#">info@example.com</a>
                            </div>
                        </div>


                        <div class="item">
                            <div class="contact_icon">
                                <img src="images/location.png" class="img-fluid" alt="">
                            </div>
                            <div class="contact_details">
                                <h6>Address</h6>
                                <a href="#">2nd floor, UL Cyber Park <br>
                                    Nellikkode (PO) Calicut</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="contact_form">

                    <form action="#">
                        <div class="input_box">
                            <label for="fname">First name:</label>
                            <input type="text" placeholder="First Name" id="fname" name="fname">
                        </div>
                        
                        <div class="input_box">
                            <label for="fname">Phone Number:</label>
                            <input type="text" id="fname" placeholder="Phone Number" name="fname">
                        </div>

                        <div class="input_box">
                            <label for="fname">Email:</label>
                            <input type="text" id="fname" placeholder="Email" name="fname">
                        </div>

                        <div class="input_box">
                            <label for="fname">Message </label> <br>
                            <textarea name="" id="" style="width: 100%;" rows="5"></textarea>
                        </div>

                        <div style="display: flex;justify-content: end;">
                            <a href="#" class="main-btn">Submit</a>
                        </div>
                    </form>
                </div>


            </div>
        </div>
    </div>




    <footer>
        <div class="footer_link_details">
            <div class="container">

                <div class="footer_col">
                    <div class="footer_logo">
                        <img src="images/white-logo.png" class="img-fluid" alt="">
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

    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/swiper-bundle.min.js"></script>
    <script src="js/lightbox.js"></script>


</body>

</html>