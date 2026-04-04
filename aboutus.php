<?php
$page_title = "About Us - Art Portfolio";
$page_heading = "Our Story";
require_once 'includes/header.php';
?>

<div class="about-container" style="max-width: 1000px; margin: 0 auto;">
    <div class="card" style="text-align: center; padding: 4rem; margin-bottom: 3rem; background: linear-gradient(135deg, var(--primary-light) 0%, #fff 100%); border: none;">
        <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem; color: var(--primary-dark);">Creative Minds, Artistic Souls</h2>
        <p style="font-size: 1.2rem; line-height: 1.8; color: var(--text-muted); max-width: 800px; margin: 0 auto;">
            Welcome to Art Portfolio! Since 2025, we've been dedicated to providing a premium platform for artists to showcase their journey.
            Our mission is to bridge the gap between imagination and digital reality.
        </p>
    </div>

    <div class="team-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2.5rem;">
        <div class="card" style="text-align: center; padding: 2.5rem;">
            <div style="width: 150px; height: 150px; margin: 0 auto 1.5rem; border-radius: 50%; overflow: hidden; border: 4px solid var(--primary-light);">
                <img src="https://ui-avatars.com/api/?name=Founder&background=d9a299&color=fff&size=150" alt="Founder" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <h3 style="margin-bottom: 0.5rem;">The Visionary</h3>
            <p style="font-size: 0.9rem; color: var(--text-muted);">Passionate about bringing tech and art together. Founded with a vision to empower every creator.</p>
        </div>

        <div class="card" style="text-align: center; padding: 2.5rem;">
            <div style="width: 150px; height: 150px; margin: 0 auto 1.5rem; border-radius: 50%; overflow: hidden; border: 4px solid var(--primary-light);">
                <img src="https://ui-avatars.com/api/?name=Developer&background=cc6699&color=fff&size=150" alt="Developer" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <h3 style="margin-bottom: 0.5rem;">The Architect</h3>
            <p style="font-size: 0.9rem; color: var(--text-muted);">Crafting seamless digital experiences with clean code and intuitive design.</p>
        </div>

        <div class="card" style="text-align: center; padding: 2.5rem;">
            <div style="width: 150px; height: 150px; margin: 0 auto 1.5rem; border-radius: 50%; overflow: hidden; border: 4px solid var(--primary-light);">
                <img src="https://ui-avatars.com/api/?name=Support&background=7d5a57&color=fff&size=150" alt="Support" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <h3 style="margin-bottom: 0.5rem;">The Journey</h3>
            <p style="font-size: 0.9rem; color: var(--text-muted);">From a small passion project to a global community of diverse artistic voices.</p>
        </div>
    </div>

    <div class="mt-4 card" style="text-align: center; border-left: 5px solid var(--accent-color);">
        <p style="font-weight: 600;">Want to connect? <a href="contactus.php" style="color: var(--accent-color); text-decoration: none;">Reach out to us &rarr;</a></p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
