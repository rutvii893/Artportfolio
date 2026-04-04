<?php
$page_title = "Contact Us - Art Portfolio";
$page_heading = "Get in Touch";
require_once 'includes/header.php';
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 3rem;">
        <div class="contact-info">
            <h2 style="margin-bottom: 2rem; font-size: 1.8rem;">Let's talk about everything!</h2>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Hate forms? Send us an email instead or give us a call. We're always happy to help.</p>
            
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 40px; height: 40px; background: var(--primary-light); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary-dark);">
                        &excl;
                    </div>
                    <div>
                        <h4 style="font-size: 0.9rem; color: var(--text-muted);">Email Us</h4>
                        <p style="font-weight: 600;">hello@artportfolio.com</p>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 40px; height: 40px; background: var(--primary-light); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary-dark);">
                        &phone;
                    </div>
                    <div>
                        <h4 style="font-size: 0.9rem; color: var(--text-muted);">Call Us</h4>
                        <p style="font-weight: 600;">+91 98765 43210</p>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 40px; height: 40px; background: var(--primary-light); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary-dark);">
                        &map;
                    </div>
                    <div>
                        <h4 style="font-size: 0.9rem; color: var(--text-muted);">Visit Us</h4>
                        <p style="font-weight: 600;">123 Creative Street, Art District, India</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <form action="" method="post">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" placeholder="Jane Doe" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="jane@example.com" required>
                </div>
                <div class="form-group">
                    <label>Subject</label>
                    <select name="subject">
                        <option>General Inquiry</option>
                        <option>Support</option>
                        <option>Feedback</option>
                        <option>Collaboration</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="5" placeholder="How can we help you?" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
