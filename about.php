<?php
require_once __DIR__ . '/config/constants.php';
$page_title = 'About';
include __DIR__ . '/includes/header.php';
?>

<main class="about-page">
    <nav class="about-nav" aria-label="About page navigation">
        <a href="<?= BASE_URL ?>index.php" class="landing-brand">
            <img class="landing-brand-mark" src="<?= BASE_URL ?>assets/img/complaints-portal-logo.png" alt="">
            <span>Complaints &amp; Feedback Portal</span>
        </a>
        <a href="<?= BASE_URL ?>index.php" class="btn btn-outline-primary btn-sm">Back to home</a>
    </nav>

    <div class="about-content">
        <section class="about-intro">
            <p class="landing-kicker">ABOUT THE PORTAL</p>
            <h1>A clear way to raise and follow campus concerns.</h1>
            <p>
                The Complaints &amp; Feedback Portal gives students and staff a place to submit
                campus concerns, attach supporting evidence, and follow ticket updates. Staff
                can review requests, respond, and update their status in the same workflow.
            </p>
        </section>

        <section class="about-features" aria-label="Portal features">
            <article>
                <span class="about-number">01</span>
                <h2>Submit a request</h2>
                <p>Choose a category, describe the issue, set its priority, and attach evidence when needed.</p>
            </article>
            <article>
                <span class="about-number">02</span>
                <h2>Track progress</h2>
                <p>Use a ticket reference to check status changes and follow the activity recorded for a request.</p>
            </article>
            <article>
                <span class="about-number">03</span>
                <h2>Coordinate responses</h2>
                <p>Staff can review tickets, reply with next steps, and keep updates connected to the original concern.</p>
            </article>
        </section>

        <p class="about-note">
            This portal supports request handling; it does not replace emergency services or
            official institutional procedures.
        </p>

        <div class="about-actions">
            <a href="<?= BASE_URL ?>register.php" class="btn btn-primary">Create an account</a>
            <a href="<?= BASE_URL ?>login.php" class="btn btn-outline-secondary">Sign in</a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
