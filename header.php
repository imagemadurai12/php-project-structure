<header>
    <div class="wrapper">
        <nav>
            <label for="navBtn"><i class="fa-solid fa-bars"></i></label>
            <input type="checkbox" name="" id="navBtn">
            <h1>E-Academy</h1>
            <ul>
                <li><a href="./index.php" class=<?php if($pagename=="index.php") { echo "active"; }  ?> >Home</a></li>
                <li><a href="./about.php" class=<?php if($pagename=="about.php") { echo "active"; }  ?> >About</a></li>
                <li><a href="./courses.php" class=<?php if($pagename=="courses.php") { echo "active"; }  ?> >Courses</a></li>
                <li><a href="./blog.php" class=<?php if($pagename=="blog.php") { echo "active"; }  ?> >Blog</a></li>
                <li><a href="./contact.php" class=<?php if($pagename=="contact.php") { echo "active"; }  ?> >Contact</a></li>
            </ul>
        </nav>
        <section id="banner-section">
            <h1>Education Free Online Training Courses
            </h1>
            <p>Libris vivendo eloquentiam ex ius, nec id splendide abhorreant, eu pro alii error homero.</p>
            <a href="./index.html" class="primary-btn">Get Started</a>
        </section>
    </div>
</header>