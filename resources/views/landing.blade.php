<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FaciliMath Tutoring | Maths Made Simple</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/landing.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">

        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('assets/images/logo/facilimath-logo.png.jpeg') }}"
                 alt="FaciliMath Tutoring"
                 class="brand-logo">
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#subjects">Subjects</a></li>
                <li class="nav-item"><a class="nav-link" href="#classes">Classes</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>

            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-dark">Sign in</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Register ↗</a>
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-7">
                <span class="section-badge">MATHEMATICS TUTORING / KA-TRINITY</span>

                <h1 class="hero-title">Maths made<br>simple.</h1>

                <p class="hero-description">
                    Weekend mathematics tutoring for Grades 7–12.
                    Get clear explanations, time to practise and the
                    support to tackle your next test with confidence.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('register') }}" class="btn btn-primary">Register now ↗</a>
                    <a href="#classes" class="btn btn-light">View timetable ↓</a>
                </div>
            </div>

            <div class="col-lg-5">
    <x-maths-graph />
</div>

        </div>

        <div class="hero-stats row g-3 mt-4">
            <div class="col-md-4">
                <h3>07–12</h3>
                <p>Grades taught</p>
            </div>
            <div class="col-md-4">
                <h3>Sat + Sun</h3>
                <p>Weekend classes</p>
            </div>
            <div class="col-md-4">
                <h3>R250</h3>
                <p>Monthly tuition</p>
            </div>
        </div>

    </div>
</section>

<section id="about" class="section-padding">
    <div class="container">

        <span class="section-label">01 / ABOUT & SUBJECTS</span>
        <h2 class="section-title">One subject. Six grade levels.</h2>

        <p class="section-description">
            FaciliMath focuses exclusively on mathematics.
            Each weekend, learners work through concepts and practise
            with examples suited to their grade.
        </p>

        <div id="subjects" class="row g-3 mt-2">

            <div class="col-md-6">
                <div class="subject-card">
                    <span class="subject-tag">MATHEMATICS</span>
                    <h3>Grades 7–9</h3>
                    <strong>Senior Phase</strong>
                    <p>
                        Build a solid foundation in numbers, algebra,
                        geometry and problem solving.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="subject-card">
                    <span class="subject-tag">MATHEMATICS</span>
                    <h3>Grades 10–12</h3>
                    <strong>Further Education and Training</strong>
                    <p>
                        Practise functions, trigonometry and other
                        curriculum topics, with extra preparation
                        for assessments.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<section id="classes" class="section-padding classes-section">
    <div class="container">

        <span class="section-label">02 / CLASSES</span>
        <h2 class="section-title">Plan your weekends</h2>

        <p class="section-description">
            Saturday lessons for Grades 7–12.
            Grade 10–12 mathematics lessons are repeated on Sunday.
        </p>

        <div class="table-responsive timetable-wrapper">
            <table class="table timetable-table">
                <thead>
                    <tr>
                        <th>Grade</th>
                        <th>Saturday</th>
                        <th>Sunday repeat</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Grade 7</td><td>08:10–09:10</td><td>—</td></tr>
                    <tr><td>Grade 8</td><td>09:15–10:15</td><td>—</td></tr>
                    <tr><td>Grade 9</td><td>10:20–11:20</td><td>—</td></tr>
                    <tr><td>Grade 10</td><td>11:25–12:25</td><td>13:30–14:30</td></tr>
                    <tr><td>Grade 11</td><td>12:30–13:30</td><td>14:30–15:30</td></tr>
                    <tr><td>Grade 12</td><td>13:35–15:35</td><td>15:30–17:30</td></tr>
                </tbody>
            </table>
        </div>

        <p class="timetable-note">
            All times are local (SAST). Sunday classes repeat the Saturday lesson.
        </p>

    </div>
</section>

<section id="register" class="section-padding">
    <div class="container">
        <div class="row g-3">

            <div class="col-md-6">
                <div class="action-card registration-card">
                    <span class="section-badge">03 / REGISTER</span>
                    <h2>R250 / month</h2>
                    <p>
                        Register as a parent or as an independent learner.
                        Select your grade and submit your first payment by EFT.
                    </p>
                    <a href="#" class="btn btn-light">Start registration ↗</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="action-card booking-card">
                    <span class="section-label">04 / BOOK THE TEACHER</span>
                    <h2>Bring maths support<br>to your school</h2>
                    <p>
                        Schools and organisations can request a group session
                        and receive a tailored quotation.
                    </p>
                    <a href="#" class="btn btn-primary">Request a booking ↗</a>
                </div>
            </div>

        </div>
    </div>
</section>

<footer id="contact" class="footer">
    <div class="container">

        <div class="row g-4">
            <div class="col-md-4">
                <strong>FACILIMATH</strong>
                <small class="d-block">TUTORING</small>
                <h4>Questions about tutoring?</h4>
            </div>

            <div class="col-md-4">
                <small>ENQUIRIES / KHOZA C</small>
                <p>
                    071 892 3880<br>
                    facilitatesassius@gmail.com
                </p>
            </div>

            <div class="col-md-4">
                <small>CLASSROOM LOCATION</small>
                <p>
                    Bridgeway, R36 Road, Ka-Trinity<br>
                    Next to Mart-Med Pharmacy & spaza shop
                </p>
            </div>
        </div>

        <hr>

        <small>© {{ date('Y') }} FaciliMath Tutoring · Mathematics for Grades 7–12</small>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/landing.js') }}"></script>

</body>
</html>