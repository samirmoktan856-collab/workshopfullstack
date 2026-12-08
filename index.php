<?php
// ============================================================
// Week 2: StudyNest with PHP
// index.php holds the data, the function calls and the HTML.
// The reusable functions are in functions.php (Task 5).
// ============================================================

// Load the reusable functions. require_once loads the file only once.
require_once 'functions.php';
// Task 5 check: loading it a second time gives no "function already defined" error.
require_once 'functions.php';

// ---------- Task 2: the course cards stored in one array ----------
// Every course uses the same keys. "category" holds the Level and the Length.
$featuredCourses = [
    [
        "title"       => "HTML Fundamentals",
        "description" => "Learn how every web page is built. You will write your very first page and understand how browsers read HTML.",
        "image"       => "images/course-html.svg",
        "alt"         => "Browser window with the HTML code symbol, a less-than sign, slash and greater-than sign",
        "category"    => [
            "Level"  => "Beginner",
            "Length" => "2 weeks",
        ],
        "lessons"     => 8,
        "hours"       => 4,
        "link"        => "https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Structuring_content",
        "featured"    => true,   // the featured card spans 2 grid columns
        "highlights"  => [
            "The basic structure of an HTML page",
            "Headings, paragraphs and lists",
            "Adding links, images, video and audio",
            "Semantic elements like header, main and footer",
        ],
    ],
    [
        "title"       => "CSS Styling Basics",
        "description" => "Add colours, fonts, spacing and borders to turn plain HTML into a beautiful page.",
        "image"       => "images/course-css.svg",
        "alt"         => "Colourful layout blocks next to a blue paint brush, representing CSS styling",
        "category"    => [
            "Level"  => "Beginner",
            "Length" => "2 weeks",
        ],
        "lessons"     => 10,
        "hours"       => 5,
        "link"        => "https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Styling_basics",
        "featured"    => false,
        "highlights"  => [],
    ],
    [
        "title"       => "Responsive Web Design",
        "description" => "Use Flexbox, Grid and media queries so your site looks great on every screen size.",
        "image"       => "images/course-responsive.svg",
        "alt"         => "The same website shown on a desktop monitor, a tablet and a phone",
        "category"    => [
            "Level"  => "Beginner",
            "Length" => "1 week",
        ],
        "lessons"     => 6,
        "hours"       => 3,
        "link"        => "https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/CSS_layout/Responsive_Design",
        "featured"    => false,
        "highlights"  => [],
    ],
    [
        "title"       => "Git & GitHub Basics",
        "description" => "Save every version of your work, create branches and push your projects to GitHub.",
        "image"       => "images/course-git.svg",
        "alt"         => "Diagram of a Git history with a main branch and a week1 branch joining back into it",
        "category"    => [
            "Level"  => "Beginner",
            "Length" => "1 week",
        ],
        "lessons"     => 5,
        "hours"       => 2,
        "link"        => "https://docs.github.com/en/get-started/start-your-journey/hello-world",
        "featured"    => false,
        "highlights"  => [],
    ],
    [
        "title"       => "JavaScript Essentials",
        "description" => "Make your pages interactive with variables, functions, events and the DOM.",
        "image"       => "images/course-js.svg",
        "alt"         => "Yellow JavaScript JS logo with a line of code that says console dot log Hi",
        "category"    => [
            "Level"  => "Intermediate",
            "Length" => "3 weeks",
        ],
        "lessons"     => 12,
        "hours"       => 6,
        "link"        => "https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Scripting",
        "featured"    => false,
        "highlights"  => [],
    ],
];

// ---------- Tasks 3 and 4: built-in array functions, used through our own functions ----------
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");   // array_filter: keep some
$courseSummaries = getCourseSummaries($featuredCourses);              // array_map: change each one
$totalWeeks      = getTotalWeeks($featuredCourses);                   // array_reduce: add them up
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Basic page settings -->
    <meta charset="UTF-8">
    <!-- This line makes the page scale correctly on phones and tablets -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="StudyNest - free, beginner-friendly learning resources for students.">
    <title>StudyNest | Student Learning Resource Platform</title>

    <!-- Small icon shown in the browser tab -->
    <link rel="icon" href="images/logo.svg" type="image/svg+xml">

    <!-- Link to our stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Hidden link for keyboard users: press Tab once to see it -->
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <!-- ==================== HEADER ==================== -->
    <header class="site-header">
        <div class="container header-inner">

            <!-- Website branding: logo + name -->
            <a href="#home" class="brand">
                <img src="images/logo.svg" alt="StudyNest logo, an open book" class="brand-logo" width="48" height="48">
                <span class="brand-text">
                    <span class="brand-name">StudyNest</span>
                    <span class="brand-tagline">Student Learning Resources</span>
                </span>
            </a>

            <!-- Navigation menu: each link jumps to a section on this page -->
            <nav class="main-nav" aria-label="Main navigation">
                <ul class="nav-list">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#path">Learning Path</a></li>
                    <li><a href="#tutorials">Tutorials</a></li>
                    <li><a href="#study-tools">Study Tools</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
            </nav>

        </div>
    </header>

    <!-- The page layout: main content on the left, sidebar on the right -->
    <div class="container page-layout">

        <!-- ==================== MAIN CONTENT ==================== -->
        <main id="main-content">

            <!-- ---------- 1. HERO / WELCOME ---------- -->
            <section id="home" class="hero">
                <div class="hero-text">
                    <p class="eyebrow">Welcome, new learner!</p>
                    <h1>Learn web development, one small step at a time</h1>
                    <p>
                        StudyNest is a free learning platform for students who are just getting started.
                        Explore beginner-friendly courses, watch short video lessons and find the best
                        study resources, all in one place.
                    </p>
                    <div class="hero-buttons">
                        <a href="#courses" class="btn btn-primary">Browse Courses</a>
                        <a href="#path" class="btn btn-outline">View Learning Path</a>
                    </div>

                    <!-- Quick facts about the platform -->
                    <ul class="hero-stats">
                        <li><strong>5</strong> Courses</li>
                        <li><strong>41</strong> Lessons</li>
                        <li><strong>100%</strong> Free</li>
                    </ul>
                </div>

                <img src="images/hero.svg" class="hero-image" width="520" height="420"
                     alt="Illustration of a laptop showing colourful code, next to a stack of books, a coffee mug and a plant">
            </section>

            <!-- ---------- 2. COURSES ---------- -->
            <section id="courses" class="section">
                <h2 class="section-title">Popular Courses</h2>
                <p class="section-intro">
                    Each course is short, practical and made for complete beginners.
                    Start with HTML, then move on to the others in any order you like.
                </p>

                <!-- The course cards are arranged with CSS Grid.
                     Task 2: one foreach loop prints every card from $featuredCourses. -->
                <div class="course-grid">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="course-card<?= $course["featured"] ? " featured" : "" ?>">
                            <img src="<?= $course["image"] ?>" width="400" height="225"
                                 alt="<?= $course["alt"] ?>">
                            <div class="card-body">
                                <?php if ($course["featured"]): ?>
                                    <span class="tag tag-popular">Most popular</span>
                                <?php else: ?>
                                    <span class="tag tag-<?= strtolower($course["category"]["Level"]) ?>"><?= $course["category"]["Level"] ?></span>
                                <?php endif; ?>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <?php if (!empty($course["highlights"])): ?>
                                    <h4>What you will learn</h4>
                                    <ul class="check-list">
                                        <?php foreach ($course["highlights"] as $highlight): ?>
                                            <li><?= $highlight ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                <ul class="card-meta">
                                    <?php if ($course["featured"]): ?>
                                        <li><?= $course["category"]["Level"] ?></li>
                                    <?php endif; ?>
                                    <li><?= $course["lessons"] ?> lessons</li>
                                    <li><?= $course["hours"] ?> hours</li>
                                </ul>
                                <a href="<?= $course["link"] ?>"
                                   class="btn btn-primary btn-small" target="_blank" rel="noopener">Start course</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- ---------- 2b. BEGINNER COURSES (Task 3.1: array_filter) ---------- -->
            <section id="beginner-courses" class="section">
                <h2 class="section-title">Beginner Courses</h2>
                <p class="section-intro">New to coding? These courses need no experience at all.</p>

                <!-- Only the courses whose Level is "Beginner", printed the same way as above -->
                <div class="course-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="course-card<?= $course["featured"] ? " featured" : "" ?>">
                            <img src="<?= $course["image"] ?>" width="400" height="225"
                                 alt="<?= $course["alt"] ?>">
                            <div class="card-body">
                                <?php if ($course["featured"]): ?>
                                    <span class="tag tag-popular">Most popular</span>
                                <?php else: ?>
                                    <span class="tag tag-<?= strtolower($course["category"]["Level"]) ?>"><?= $course["category"]["Level"] ?></span>
                                <?php endif; ?>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <?php if (!empty($course["highlights"])): ?>
                                    <h4>What you will learn</h4>
                                    <ul class="check-list">
                                        <?php foreach ($course["highlights"] as $highlight): ?>
                                            <li><?= $highlight ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                <ul class="card-meta">
                                    <?php if ($course["featured"]): ?>
                                        <li><?= $course["category"]["Level"] ?></li>
                                    <?php endif; ?>
                                    <li><?= $course["lessons"] ?> lessons</li>
                                    <li><?= $course["hours"] ?> hours</li>
                                </ul>
                                <a href="<?= $course["link"] ?>"
                                   class="btn btn-primary btn-small" target="_blank" rel="noopener">Start course</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- ---------- 2c. COURSE AT A GLANCE (Task 3.2: array_map, Task 3.3: array_reduce) ---------- -->
            <section id="course-glance" class="section">
                <h2 class="section-title">Course at a Glance</h2>
                <p class="section-intro">Every course and how long it takes, in one quick list.</p>

                <!-- One "Title (Length)" line for each course -->
                <ul class="check-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>

                <!-- The lengths of all the courses added together -->
                <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
            </section>

            <!-- ---------- 3. LEARNING PATH ---------- -->
            <section id="path" class="section">
                <h2 class="section-title">Your Learning Path</h2>
                <p class="section-intro">
                    Not sure where to begin? Follow these six steps in order. Each step builds on the one before it.
                </p>

                <!-- An ordered list, because the order matters -->
                <ol class="path-steps">
                    <li>
                        <h3>Learn HTML</h3>
                        <p>Build the structure of a web page with elements and tags.</p>
                    </li>
                    <li>
                        <h3>Style with CSS</h3>
                        <p>Add colours, fonts, spacing and borders.</p>
                    </li>
                    <li>
                        <h3>Master Layouts</h3>
                        <p>Arrange content with Flexbox and CSS Grid.</p>
                    </li>
                    <li>
                        <h3>Go Responsive</h3>
                        <p>Use media queries so it works on phones, tablets and desktops.</p>
                    </li>
                    <li>
                        <h3>Use Git &amp; GitHub</h3>
                        <p>Track your changes and push your code to a repository.</p>
                    </li>
                    <li>
                        <h3>Deploy Your Site</h3>
                        <p>Upload your website to a server so anyone can visit it.</p>
                    </li>
                </ol>

                <!-- A figure with a caption explaining semantic layout -->
                <article class="info-block">
                    <figure class="diagram">
                        <img src="images/page-layout.svg" width="600" height="400"
                             alt="Diagram of a web page layout: header at the top, nav below it, main on the left containing a section with two articles, aside on the right and footer at the bottom">
                        <figcaption>Figure 1: How semantic HTML elements fit together on a typical page.</figcaption>
                    </figure>
                    <div class="info-text">
                        <h3>Why use semantic elements?</h3>
                        <p>
                            Semantic elements have names that describe their meaning. This makes your code easier
                            to read, helps search engines understand your page and helps screen readers guide
                            visually impaired users.
                        </p>
                        <!-- A description list: perfect for terms and their meanings -->
                        <dl class="term-list">
                            <dt>&lt;header&gt;</dt>
                            <dd>The top of the page, usually with the logo and title.</dd>
                            <dt>&lt;nav&gt;</dt>
                            <dd>A group of navigation links.</dd>
                            <dt>&lt;main&gt;</dt>
                            <dd>The main content. Use it only once per page.</dd>
                            <dt>&lt;aside&gt;</dt>
                            <dd>Extra information, such as a sidebar.</dd>
                            <dt>&lt;footer&gt;</dt>
                            <dd>The bottom of the page, with contact details and copyright.</dd>
                        </dl>
                    </div>
                </article>
            </section>

            <!-- ---------- 4. VIDEO TUTORIALS ---------- -->
            <section id="tutorials" class="section">
                <h2 class="section-title">Video Tutorials</h2>
                <p class="section-intro">Short lessons you can watch between classes. Pause and practise as you go!</p>

                <article class="video-lesson">
                    <!-- HTML5 video with controls (play, pause, volume, full screen) -->
                    <video controls preload="metadata" poster="images/video-poster.jpg" width="1280" height="720">
                        <source src="media/html-basics.mp4" type="video/mp4">
                        Sorry, your browser does not support HTML5 video.
                        <a href="media/html-basics.mp4">Download the video</a> instead.
                    </video>
                    <div class="video-info">
                        <span class="tag tag-beginner">Lesson 1</span>
                        <h3>HTML Basics in 60 Seconds</h3>
                        <p>A quick introduction to HTML for absolute beginners. In this video you will see:</p>
                        <ul class="check-list">
                            <li>What HTML stands for</li>
                            <li>The basic skeleton of every web page</li>
                            <li>Opening and closing tags</li>
                            <li>Semantic layout elements</li>
                        </ul>
                    </div>
                </article>

                <!-- A second figure: the CSS box model -->
                <article class="info-block">
                    <figure class="diagram">
                        <img src="images/box-model.svg" width="600" height="380"
                             alt="The CSS box model drawn as four nested boxes: content in the centre, surrounded by padding, then a border, then margin on the outside">
                        <figcaption>Figure 2: The CSS box model. Every element on a page is a box.</figcaption>
                    </figure>
                    <div class="info-text">
                        <h3>Understanding the Box Model</h3>
                        <p>Every HTML element is a rectangular box made of four layers, from inside to outside:</p>
                        <ol>
                            <li><strong>Content</strong>: the text, image or video itself.</li>
                            <li><strong>Padding</strong>: space between the content and the border.</li>
                            <li><strong>Border</strong>: a line around the padding.</li>
                            <li><strong>Margin</strong>: space between this box and other boxes.</li>
                        </ol>
                        <p>
                            <strong>Tip:</strong> right-click any web page, choose <em>Inspect</em> and you can see
                            the box model of every element!
                        </p>
                    </div>
                </article>
            </section>

            <!-- ---------- 5. STUDY TOOLS (AUDIO) ---------- -->
            <section id="study-tools" class="section">
                <h2 class="section-title">Study Tools</h2>
                <p class="section-intro">Stay focused and study smarter with these simple tools.</p>

                <div class="tools-grid">
                    <article class="tool-card audio-card">
                        <h3>Focus Music: Calm Study Beats</h3>
                        <p>Gentle, lyric-free background music to help you concentrate. Press play and start a study session.</p>
                        <!-- HTML5 audio with controls -->
                        <audio controls preload="metadata">
                            <source src="media/focus-music.mp3" type="audio/mpeg">
                            Sorry, your browser does not support HTML5 audio.
                            <a href="media/focus-music.mp3">Download the audio</a> instead.
                        </audio>
                        <p class="small-note">Length: 1 minute 12 seconds. Turn on loop in your player for longer sessions.</p>
                    </article>

                    <article class="tool-card">
                        <h3>The Pomodoro Technique</h3>
                        <p>A simple way to study without getting tired:</p>
                        <ol>
                            <li>Choose one task to work on.</li>
                            <li>Set a timer for 25 minutes.</li>
                            <li>Work until the timer rings.</li>
                            <li>Take a 5-minute break.</li>
                            <li>After 4 rounds, take a longer 20-minute break.</li>
                        </ol>
                    </article>
                </div>

                <!-- Study tips displayed with Flexbox -->
                <h3 class="sub-title">Quick Study Tips</h3>
                <ul class="tips-list">
                    <li><strong>Code every day</strong> Even 20 minutes a day is better than 3 hours once a week.</li>
                    <li><strong>Type, don't copy</strong> Typing code yourself helps you remember it.</li>
                    <li><strong>Break it down</strong> Split big problems into small, easy steps.</li>
                    <li><strong>Ask for help</strong> Stuck for 30 minutes? Ask a classmate or teacher.</li>
                </ul>
            </section>

            <!-- ---------- 6. RESOURCES ---------- -->
            <section id="resources" class="section">
                <h2 class="section-title">Free Learning Resources</h2>
                <p class="section-intro">Our favourite free websites for learning and practising web development. Links open in a new tab.</p>

                <div class="resource-grid">
                    <article class="resource-card">
                        <h3>Documentation</h3>
                        <ul>
                            <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
                            <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
                            <li><a href="https://caniuse.com/" target="_blank" rel="noopener">Can I Use</a></li>
                        </ul>
                    </article>
                    <article class="resource-card">
                        <h3>Practice Games</h3>
                        <ul>
                            <li><a href="https://flexboxfroggy.com/" target="_blank" rel="noopener">Flexbox Froggy</a></li>
                            <li><a href="https://cssgridgarden.com/" target="_blank" rel="noopener">Grid Garden</a></li>
                            <li><a href="https://www.flexboxdefense.com/" target="_blank" rel="noopener">Flexbox Defense</a></li>
                        </ul>
                    </article>
                    <article class="resource-card">
                        <h3>Free Courses</h3>
                        <ul>
                            <li><a href="https://www.freecodecamp.org/" target="_blank" rel="noopener">freeCodeCamp</a></li>
                            <li><a href="https://www.theodinproject.com/" target="_blank" rel="noopener">The Odin Project</a></li>
                            <li><a href="https://web.dev/learn" target="_blank" rel="noopener">web.dev Learn</a></li>
                        </ul>
                    </article>
                    <article class="resource-card">
                        <h3>Tools</h3>
                        <ul>
                            <li><a href="https://code.visualstudio.com/" target="_blank" rel="noopener">VS Code Editor</a></li>
                            <li><a href="https://github.com/" target="_blank" rel="noopener">GitHub</a></li>
                            <li><a href="https://validator.w3.org/" target="_blank" rel="noopener">HTML Validator</a></li>
                        </ul>
                    </article>
                </div>
            </section>

            <!-- ---------- 7. FAQ ---------- -->
            <section id="faq" class="section">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <!-- <details> and <summary> make a click-to-open box with no JavaScript -->
                <details>
                    <summary>I have never coded before. Where should I start?</summary>
                    <p>Start with the <a href="#courses">HTML Fundamentals</a> course, then follow the <a href="#path">Learning Path</a> step by step.</p>
                </details>
                <details>
                    <summary>Do I need to pay for anything?</summary>
                    <p>No. Every course and resource on StudyNest is completely free.</p>
                </details>
                <details>
                    <summary>What software do I need?</summary>
                    <p>Just a web browser (like Chrome or Firefox) and a free code editor such as VS Code.</p>
                </details>
                <details>
                    <summary>How long will it take to learn?</summary>
                    <p>If you study about one hour a day, you can finish the beginner courses in around four weeks.</p>
                </details>
            </section>

        </main>

        <!-- ==================== SIDEBAR ==================== -->
        <aside class="sidebar" aria-label="Announcements and quick information">

            <section class="side-card">
                <h2>Announcements</h2>
                <ul class="news-list">
                    <li>
                        <time datetime="2026-11-28">28 Nov 2026</time>
                        New video lesson: <a href="#tutorials">HTML Basics in 60 Seconds</a>
                    </li>
                    <li>
                        <time datetime="2026-11-25">25 Nov 2026</time>
                        Focus music added to <a href="#study-tools">Study Tools</a>
                    </li>
                    <li>
                        <time datetime="2026-11-20">20 Nov 2026</time>
                        Weekly study group every Friday at 4 PM
                    </li>
                </ul>
            </section>

            <section class="side-card">
                <h2>Upcoming Deadlines</h2>
                <ul class="deadline-list">
                    <li><span>HTML Quiz</span> <time datetime="2026-12-04">4 Dec</time></li>
                    <li><span>CSS Layout Task</span> <time datetime="2026-12-11">11 Dec</time></li>
                    <li><span>Final Website</span> <time datetime="2026-12-18">18 Dec</time></li>
                </ul>
            </section>

            <section class="side-card tip-card">
                <h2>Tip of the Day</h2>
                <blockquote>
                    <p>"Every expert was once a beginner. Be patient with yourself and keep practising."</p>
                </blockquote>
            </section>

            <section class="side-card">
                <h2>Quick Links</h2>
                <ul class="quick-links">
                    <li><a href="#courses">All Courses</a></li>
                    <li><a href="#tutorials">Video Lessons</a></li>
                    <li><a href="#resources">Free Resources</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                </ul>
            </section>

        </aside>

    </div>

    <!-- ==================== FOOTER ==================== -->
    <footer class="site-footer" id="contact">
        <div class="container footer-grid">

            <div class="footer-about">
                <h2>StudyNest</h2>
                <p>Free, beginner-friendly learning resources to help students learn web development with confidence.</p>
            </div>

            <div>
                <h3>Explore</h3>
                <ul>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#path">Learning Path</a></li>
                    <li><a href="#tutorials">Tutorials</a></li>
                    <li><a href="#study-tools">Study Tools</a></li>
                </ul>
            </div>

            <div>
                <h3>Help</h3>
                <ul>
                    <li><a href="#faq">FAQ</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
                </ul>
            </div>

            <div>
                <h3>Contact</h3>
                <address>
                    Email: <a href="mailto:hello@studynest.example">hello@studynest.example</a><br>
                    Study group: Fridays, 4 PM<br>
                    Room 204, Computer Lab
                </address>
            </div>

            <!-- This last row spans all the footer columns -->
            <p class="footer-bottom">
                &copy; 2026 StudyNest. Built with HTML &amp; CSS for the Week 1 Workshop.
                <a href="#home">Back to top &uarr;</a>
            </p>

        </div>
    </footer>

</body>
</html>
