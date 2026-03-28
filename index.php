<!DOCTYPE html>
<html lang="en">

    <?php
        include('./head.php');
    ?>

<body>

    <!-- header -->
    <?php
        include('./header.php');
    ?>


    <main>

        <!-- About us -->
        <section id="about-us">
            <div class="wrapper">
                <div class="about-us-sub-container about-us-left-container">
                    <div class="about-us-heading">
                        <h1>About us</h1>
                        <div class="heading-underline"></div>
                    </div>
                    <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Labore unde veniam at dolor voluptatem
                        accusantium libero dolore quas assumenda placeat.</p>
                    <a href="./index.html" class="secondary-btn">Readmore</a>
                </div>
                <div class="about-us-sub-container about-us-right-container">
                    <img src="./images/home/about-img.png" alt="">
                </div>
            </div>
        </section>

        <!-- Explore Courses -->
        <section id="explore-courses">
            <div class="wrapper">
                <div class="explore-heading-container">
                    <h1>Explore Courses</h1>
                    <p>do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam
                    </p>
                </div>
                <div class="explore-card-container">

                    <!-- Card -->
                    <div class="card">
                        <div class="card-image-container">
                            <img src="./images/home/card-one.png" alt="">
                        </div>
                        <div class="card-info-container">
                            <h2>Introduction to CSS</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                ut labore et d</p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-image-container">
                            <img src="./images/home/card-one.png" alt="">
                        </div>
                        <div class="card-info-container">
                            <h2>The Complete Web Development</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                ut labore et d</p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-image-container">
                            <img src="./images/home/card-one.png" alt="">
                        </div>
                        <div class="card-info-container">
                            <h2>PHP Tips, Tricks, and Techniques</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                ut labore et d</p>
                        </div>
                    </div>

                    <!-- Carousel Indicator -->
                    <div class="carousel-indicator carousel-prev-indicator">
                        <i class="fa-solid fa-chevron-left"></i>
                    </div>
                    <div class="carousel-indicator carousel-next-indicator">
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Blog -->
        <section id="our-blog">
            <div class="wrapper">
                <div class="our-blog-heading-container">
                    <h1>Our Blog</h1>
                    <p>It is a long established fact that a reader will be distracted by the readable content of a page
                    </p>
                </div>
                <div class="our-blog-info-container">
                    <div class="our-blog-info-sub-container our-blog-info-sub-container-left">
                        <h1>Our Blog</h1>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde doloremque officiis quam
                            expedita alias eum, ab ratione mollitia voluptate omnis eius veritatis molestias impedit
                            iusto nemo optio, ullam blanditiis voluptas id dolores? Non soluta dolores, itaque tenetur
                            totam sed ut expedita provident asperiores at praesentium consequuntur in nostrum! Iure,
                            dolorem.</p>
                        <a href="./index.html" class="primary-btn">Read More</a>
                    </div>
                    <div class="our-blog-info-sub-container our-blog-info-sub-container-right">
                        <img src="./images/home/blog-img.png" alt="">
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact us -->
        <?php
            include('./contact-us.php');
        ?>

    </main>

    <!-- Footer -->
    <?php
        include('./footer.php');
    ?>

</body>

</html>


