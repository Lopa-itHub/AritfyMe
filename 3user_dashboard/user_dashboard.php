<?php 
include_once "../navbar.php"; 
include_once "../dbConnect.php";

if (!isset($_SESSION['id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== "user") {
    header("location: ../login.php");
    exit;
}
?>

<?php if (isset($_GET['review']) && $_GET['review'] === 'success'): ?>
    <div class="alert alert-success mt-3 text-center">
        ⭐ Thank you for your review! We appreciate your feedback.
    </div>
<?php endif; ?>

<style>
.slider-card {
    display: inline-block;
    width: 260px;
    margin-right: 20px;
}

.template-card {
    height: 50vh;
    padding: 10vh;
    background: #fff;
    border-radius: 14px;
    padding: 15px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.08);
    transition: 0.3s ease;
    text-align: center;
}

.template-card:hover {
    transform: translateY(-5px);
}

.template-img {
    width: 35vh;
    height: 45vh;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 12px;
}

.template-title {
    font-size: 18px;
    font-weight: 600;
    color: #003d82;
    margin-bottom: 10px;
}

.like-btn {
    background: #ff5d8f;
    color: white;
    border-radius: 8px;
}

.hero-wrapper {
    background: linear-gradient(135deg, #e8f3ff, #f6fbff);
    padding: 60px 0;
    border-radius: 0 0 35px 35px;
}

.portfolio-box {
    width: 100%;
    height: 420px;
    border-radius: 22px;
    background-size: cover;
    background-position: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

/* ABOUT */
.about-box {
    padding: 35px;
    border-radius: 20px;
    background: linear-gradient(135deg, #dcecff, #bedeff);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* DIVIDER */
.section-divider {
    height: 4px;
    background: linear-gradient(to right, #008CFF, #6EC8FF);
    opacity: .6;
    border-radius: 3px;
    margin: 50px 0;
}

/* TEMPLATE SCROLLER */
.template-container {
    white-space: nowrap;
    overflow-x: auto;
    padding: 10px 0;
}

.scroll-btn {
    width: 50px;
    height: 150px;
    background: linear-gradient(135deg, #008CFF, #5AC4FF);
    color: white;
    border-radius: 14px;
    font-size: 26px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

/* REVIEW */
.review-box {
    background: linear-gradient(135deg, #e8f2ff, #d5e7ff);
    border-radius: 18px;
    padding: 25px;
}

.review-btn {
    background: linear-gradient(135deg, #006eff, #48b0ff);
    color: white;
    border-radius: 10px;
}

/* SOCIAL BOX */
.contact-social-box {
    background: linear-gradient(135deg, #f3f9ff, #dff0ff);
    border-radius: 18px;
    padding: 25px;
}

.social-link {
    font-size: 18px;
    color: #005fcc;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: 0.3s ease;
}

.social-link:hover {
    transform: translateX(6px);
    color: #008cff;
}

</style>

<div class="container mt-4">

    <h2 class="welcome-title fw-bold mb-3">Welcome To ArtifyMe 👋</h2>
    <p class="welcome-subtext mb-5">
        Build your digital presence effortlessly! Explore templates and create your portfolio with ease.
    </p>

    <section class="hero-wrapper">
        <div class="row g-4 align-items-center">

            <div class="col-lg-6 text-center">
                <div class="portfolio-box"
                     style="background-image:url('https://images.unsplash.com/photo-1526948128573-703ee1aeb6fa?auto=format&fit=crop&w=1100&q=80');">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about-box">
                    <h3 class="fw-bold text-primary">About ArtifyMe</h3>
                    <p>
                        ArtifyMe helps you create beautiful, modern portfolios quickly—no coding needed.
                    </p>
                    <p>
                        Choose templates, customize them, and publish your unique portfolio.
                    </p>
                    <p class="fw-semibold">Create. Customize. Artify your presence.</p>
                </div>
            </div>

        </div>
    </section>

    <div class="section-divider"></div>

    <section class="template-section">
        <h3 class="fw-bold mb-3">Templates For You</h3>

        <div class="d-flex align-items-center">
            <div class="scroll-btn me-3" onclick="scrollTemplates(-300)">&#8249;</div>

            <div id="templateScroll" class="template-container">

                <?php
                $sql = "SELECT * FROM templates WHERE status='approved'";
                $res = $con->query($sql);

                if ($res->num_rows === 0): ?>
                    <p>No approved templates available.</p>
                <?php endif; ?>

                <?php while ($row = $res->fetch_assoc()): 
                    $previewPath = "../templates/" . $row['preview_image'];
                    if (!file_exists($previewPath) || !$row['preview_image']) {
                        $previewPath = "assets/no-preview.png";
                    }
                ?>
                <div class="slider-card">
    <div class="template-card">

        <img src="<?php echo $previewPath; ?>" alt="Preview" class="template-img">

        <h4 class="template-title"><?php echo $row['template_name']; ?></h4>

        <a href="template_preview.php?id=<?php echo $row['id']; ?>" 
           class="btn btn-primary btn-sm view-btn">
            View Template
        </a>

        <button class="btn like-btn btn-sm w-50" onclick="likeTemplate(<?php echo $row['id']; ?>)">
            ❤️ Like
        </button>

    </div>
</div>

                <?php endwhile; ?>

            </div>

            <div class="scroll-btn ms-3" onclick="scrollTemplates(300)">&#8250;</div>
        </div>

        <a href="templates.php" class="btn see-all-btn mt-3">See all templates →</a>
    </section>

    <div class="section-divider"></div>

    <div class="row g-4 mt-4">

        <div class="col-md-6">
            <div class="review-box p-4">
                <h3 class="fw-bold welcome-title mb-3">Share Your Experience</h3>
                <p class="text-muted mb-4">We value your feedback — help us improve ArtifyMe!</p>

                <form method="POST" action="save_review.php" class="row g-3">
                    <input type="text" name="name" class="form-control contact-input" placeholder="Your Name" required>
                    <input type="email" name="email" class="form-control contact-input" placeholder="Your Email" required>
                    <textarea name="review" class="form-control contact-input" rows="4" placeholder="Write your review..." required></textarea>
                    <button class="btn review-btn w-100">Submit Review</button>
                </form>
            </div>
        </div>

        <div class="col-md-6" id="contact">
            <div class="contact-social-box p-4">
                <h3 class="fw-bold welcome-title mb-3">Contact Us</h3>
                <p class="text-muted mb-4">Get in touch with us through our social platforms.</p>

                <div class="social-icons d-flex flex-column gap-3">
                    <a href="#" class="social-link"><i class="bi bi-instagram"></i> Instagram</a>
                    <a href="mailto:artifyme@gmail.com" class="social-link"><i class="bi bi-envelope"></i> Email Us</a>
                    <a href="#" class="social-link"><i class="bi bi-linkedin"></i> LinkedIn</a>
                    <a href="#" class="social-link"><i class="bi bi-twitter"></i> Twitter</a>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
function scrollTemplates(amount) {
    document.getElementById('templateScroll').scrollBy({
        left: amount,
        behavior: 'smooth'
    });
}

function likeTemplate(templateId) {
    fetch('like_template.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'template_id=' + templateId
    })
    .then(res => res.text())
    .then(msg => alert(msg));
}
</script>

<?php include_once "../footer.php"; ?>
