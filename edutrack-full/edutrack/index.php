<?php include "includes/header.php"; ?>

<div class="container py-4 landing-shell">
    <section class="landing-hero">
        <span class="eyebrow mb-3"><i class="bi bi-mortarboard"></i> Student + Job Provider Network</span>
        <h1 class="mb-3">Your student career, in one place.</h1>
        <p class="lead mb-4">Students manage their academic journey, showcase accomplishments, and apply for roles. Job providers publish openings, review applicants, and connect with ready-to-work talent.</p>
        <div class="d-flex flex-wrap gap-2 mb-5">
            <a href="modules/register.php" class="btn btn-primary px-4">Create student profile</a>
            <a href="jobs.php" class="btn btn-outline-primary px-4">Browse jobs</a>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="portal-card">
                    <span class="portal-icon"><i class="bi bi-person-badge"></i></span>
                    <h5>Student Portal</h5>
                    <p class="mb-0">Update your profile, log accomplishments, and apply to curated opportunities from trusted providers.</p>
                    <ul class="portal-list mb-4">
                        <li><i class="bi bi-check2-circle"></i>Personal dashboard &amp; reminders</li>
                        <li><i class="bi bi-check2-circle"></i>Career-ready profile builder</li>
                        <li><i class="bi bi-check2-circle"></i>Direct job applications</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="modules/login.php" class="btn btn-primary btn-sm px-4">Student Login</a>
                        <a href="modules/register.php" class="btn btn-outline-primary btn-sm px-4">Create Profile</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="portal-card">
                    <span class="portal-icon"><i class="bi bi-building"></i></span>
                    <h5>Job Provider Hub</h5>
                    <p class="mb-0">Publish roles, manage applicants, and collaborate with the EduTrack community to fill skill-ready positions.</p>
                    <ul class="portal-list mb-4">
                        <li><i class="bi bi-check2-circle"></i>Post jobs in minutes</li>
                        <li><i class="bi bi-check2-circle"></i>Review student credentials</li>
                        <li><i class="bi bi-check2-circle"></i>Hire from proven cohorts</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="modules/job-provider-login.php" class="btn btn-primary btn-sm px-4">Provider Login</a>
                        <a href="modules/job-provider-register.php" class="btn btn-outline-primary btn-sm px-4">Join the Network</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="stat-stack">
            <div class="stat">
                <span>Students onboarded</span>
                <strong>1200+</strong>
            </div>
            <div class="stat">
                <span>Partner providers</span>
                <strong>85</strong>
            </div>
            <div class="stat">
                <span>Job postings</span>
                <strong>340</strong>
            </div>
        </div>
    </section>

    <section class="row g-4 mt-2 mb-4">
        <div class="col-lg-6">
            <div class="journey-card">
                <p class="text-uppercase text-muted small fw-semibold mb-2">Students</p>
                <h4>Stay ready for every stage of your student career</h4>
                <ul>
                    <li>Capture accomplishments, certifications, and experience.</li>
                    <li>Sync deadlines from coursework and job applications.</li>
                    <li>Get matched to providers seeking your skills.</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="journey-card">
                <p class="text-uppercase text-muted small fw-semibold mb-2">Job Providers</p>
                <h4>Build a predictable hiring pipeline</h4>
                <ul>
                    <li>Launch job posts with milestones and eligibility.</li>
                    <li>Review student portfolios and communication history.</li>
                    <li>Collaborate with mentors to ensure fit and readiness.</li>
                </ul>
            </div>
        </div>
    </section>
</div>

<?php include "includes/footer.php"; ?>
