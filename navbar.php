 <!-- Spinner Start (FOR FADING ANIMATION) -->
 <div id="spinner"
     class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
     <div class="spinner-grow text-primary" role="status"></div>
 </div>
 <!-- Spinner End (FOR FADING ANIMATION) -->




 <!-- Topbar start -->
 <div class="container-fluid fixed-top">
     <div class="mt-5"></div>
     <div class="container topbar d-none d-lg-block">

         <!-- FACEBOOK, EMAIL, MESSAGES ETC -->
         <!-- <div class="topbar-inner">
            <div class="row gx-0">
                <div class="col-lg-7 text-start">
                    <div class="h-100 d-inline-flex align-items-center me-4">
                        <span class="fa fa-phone-alt me-2 text-dark"></span>
                        <a href="#" class="text-secondary"><span>+012 345 6789</span></a>
                    </div>
                    <div class="h-100 d-inline-flex align-items-center">
                        <span class="far fa-envelope me-2 text-dark"></span>
                        <a href="#" class="text-secondary"><span>info@example.com</span></a>
                    </div>
                </div>
                <div class="col-lg-5 text-end">
                    <div class="h-100 d-inline-flex align-items-center">
                        <span class="text-body">Follow Us:</span>
                        <a class="text-dark px-2" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="text-dark px-2" href=""><i class="fab fa-twitter"></i></a>
                        <a class="text-dark px-2" href=""><i class="fab fa-linkedin-in"></i></a>
                        <a class="text-dark px-2" href=""><i class="fab fa-instagram"></i></a>
                        <a class="text-body ps-4" href=""><i class="fa fa-lock text-dark me-1"></i> Signup/login</a>
                    </div>
                </div>
            </div>
        </div> -->
     </div>
     <div class="container">
         <nav class="navbar navbar-light navbar-expand-lg py-3">
             <a href="index.html" class="navbar-brand">
                 <h1 class="mb-0"><span class="text-primary">QURAN</span>ACADEMY</h1>
             </a>
             <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                 <span class="fa fa-bars text-primary"></span>
             </button>
             <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                 <div class="navbar-nav ms-lg-auto mx-xl-auto">
                     <a href="#home" class="nav-item nav-link <?php if($page == "home"){echo "active";}?>">Home</a>
                     <a href="#activity"
                         class="nav-item nav-link <?php if($page == "activity"){echo "active";}?>">Activities</a>
                     <a href="#about" class="nav-item nav-link <?php if($page == "about"){echo "active";}?>">About</a>
                     <a href="#contact"
                         class="nav-item nav-link <?php if($page == "contact"){echo "active";}?>">Contact</a>

                     <!-- <a href="event.html" class="nav-item nav-link">Events</a> -->
                     <!-- <a href="sermon.html" class="nav-item nav-link">Sermons</a> -->
                     <!-- <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu m-0 rounded-0">
                            <a href="blog.html" class="dropdown-item">Latest Blog</a>
                            <a href="team.html" class="dropdown-item">Our Team</a>
                            <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                            <a href="404.html" class="dropdown-item">404 Page</a>
                        </div>
                    </div> -->
                 </div>

                 <!-- Button trigger modal -->
                 <a href="register.php" target="blank" class="btn btn-primary py-2 px-4 d-none d-xl-inline-block btn-round">REGISTER NOW</a>
             </div>
         </nav>
     </div>
 </div>
 <!-- Topbar End -->

 <!-- JQUERY CDN -->
 <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
     crossorigin="anonymous"></script>

 <script>
$(document).ready(function() {
    $('.nav-link').on('click', function() {
        $('.nav-link').removeClass('active');
        $(this).addClass('active');
    });
});

/* ADDING ACTIVE CLASS TO NAVBAR BY JS 

const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(navlink => {
        navlink.addEventListener('click', () => {
            document.querySelector('.active')?.classList.remove('active');
            navlink.classList.add('active');
    });
})
*/
 </script>