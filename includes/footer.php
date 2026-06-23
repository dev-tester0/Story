<?php
$current_page = basename($_SERVER['PHP_SELF']);

$solutions_pages = ['solutions.php', 'solutions-bin.php', 'solutions-soil.php'];
$is_solutions_active = in_array($current_page, $solutions_pages);

$tech_pages = ['technology.php', 'technology-infrastructure.php'];
$is_tech_active = in_array($current_page, $tech_pages);

$about_pages = ['about.php', 'careers.php', 'team.php'];
$is_about_active = in_array($current_page, $about_pages);

$is_contact_active = ($current_page == 'contact.php');
$is_partner_active = ($current_page == 'partner.php');
?>
<footer>
    <div class="footer-mobile-grid">
        <div>
            <span class="footer-brand-text">REVERVE</span>
            <p>Pioneering the circular economy across Africa through decentralized waste processing, renewable energy, and verified carbon credits.</p>
            <div class="footer-social-icons">
                <a href="#" class="footer-icon-ring" aria-label="LinkedIn"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg></a>
                <a href="#" class="footer-icon-ring" aria-label="Twitter"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg></a>
                <a href="#" class="footer-icon-ring" aria-label="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
            </div>
        </div>
        <div>
            <h5>Solutions</h5>
            <ul class="footer-links-list">
                <li><a href="solutions.php">Clean Charging Hubs</a></li>
                <li><a href="solutions-bin.php">Smart Waste Bins</a></li>
                <li><a href="solutions-soil.php">Soil Regeneration</a></li>
                <li><a href="carbon-credits.php">Carbon Credits</a></li>
            </ul>
        </div>
        <div>
            <h5>Company</h5>
            <ul class="footer-links-list">
                <li><a href="about.php">About Us</a></li>
                <li><a href="technology.php">Technology</a></li>
                <li><a href="impact.php">Impact Report</a></li>
                <li><a href="careers.php">Careers</a></li>
            </ul>
        </div>
        <div>
            <h5>Contact</h5>
            <ul class="footer-links-list">
                <li><a href="contact.php">General Inquiries</a></li>
                <li><a href="partner.php">Partnership Desk</a></li>
                <li><a href="media.php">Media Kit</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom-row">
        <div>&copy; <?php echo date('Y'); ?> Reverve Holdings. All rights reserved.</div>
        <div style="display: flex; gap: 24px;">
            <a href="#" style="color: inherit; text-decoration: none;">Privacy Policy</a>
            <a href="#" style="color: inherit; text-decoration: none;">Terms of Service</a>
        </div>
    </div>
</footer>