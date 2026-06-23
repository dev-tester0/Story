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
<header>
    <div class="content-bound nav-wrapper">
        <div class="brand-signature">
            <a href="index.php">
                <span style="display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; background: var(--accent-emerald-alpha); border: 1px solid var(--border-glass); border-radius: 6px; color: var(--accent-emerald-bright); flex-shrink: 0;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path>
                        <line x1="4" y1="22" x2="4" y2="15"></line>
                    </svg>
                </span>
                <span style="font-weight: 800; font-size: 20px; letter-spacing: 1.5px;">REVERVE</span>
            </a>
        </div>

        <button class="hamburger-menu" id="hamburger-menu" aria-label="Toggle Navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="nav-container" id="desktop-nav-container">
            <ul class="nav-links">
                <li class="<?= ($current_page == 'index.php') ? 'active' : '' ?>"><a href="index.php">Home</a></li>

                <li class="nav-item-dropdown">
                    <a href="javascript:void(0);" class="<?= $is_solutions_active ? 'active' : '' ?>">Solutions </a>
                    <div class="mega-dropdown-grid">
                        <a href="solutions.php" class="dropdown-grid-card">
                            <div class="dd-icon-ring"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="12" height="18" rx="2" ry="2"/><path d="M6 17h4M6 7h4M18 11v6M18 7h.01"/></svg></div>
                            <div class="dd-card-info"><strong>Clean Charging Hubs</strong><span>Off-grid EV infrastructure</span></div>
                        </a>
                        <a href="solutions-bin.php" class="dropdown-grid-card">
                            <div class="dd-icon-ring" style="color: var(--accent-gold);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></div>
                            <div class="dd-card-info"><strong>Smart Waste Bins</strong><span>AI material identification</span></div>
                        </a>
                        <a href="solutions-soil.php" class="dropdown-grid-card">
                            <div class="dd-icon-ring" style="color: var(--accent-emerald-bright);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                            <div class="dd-card-info"><strong>Soil Regeneration</strong><span>AgroChar fertilizer offsets</span></div>
                        </a>
                    </div>
                </li>

                <li class="<?= ($current_page == 'carbon-credits.php') ? 'active' : '' ?>"><a href="carbon-credits.php">Carbon Credits</a></li>

                <li class="nav-item-dropdown">
                    <a href="javascript:void(0);" class="<?= $is_tech_active ? 'active' : '' ?>">Technology </a>
                    <div class="mega-dropdown-grid">
                        <a href="technology.php" class="dropdown-grid-card">
                            <div class="dd-icon-ring"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                            <div class="dd-card-info"><strong>Pyrolysis</strong><span>Advanced fuel conversion</span></div>
                        </a>
                        <a href="technology-infrastructure.php" class="dropdown-grid-card">
                            <div class="dd-icon-ring" style="color: var(--accent-emerald-bright);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></div>
                            <div class="dd-card-info"><strong>Smart Infrastructure</strong><span>IoT & MRV Pipeline</span></div>
                        </a>
                    </div>
                </li>

                <li class="<?= ($current_page == 'impact.php') ? 'active' : '' ?>"><a href="impact.php">Impact</a></li>

                <li class="nav-item-dropdown">
                    <a href="javascript:void(0);" class="<?= $is_about_active ? 'active' : '' ?>">About </a>
                    <div class="mega-dropdown-grid">
                        <a href="about.php" class="dropdown-grid-card">
                            <div class="dd-icon-ring"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M8 6h4M8 10h4M8 14h4"/></svg></div>
                            <div class="dd-card-info"><strong>About Reverve</strong><span>Company profile</span></div>
                        </a>
                        <a href="careers.php" class="dropdown-grid-card">
                            <div class="dd-icon-ring" style="color: var(--accent-gold);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
                            <div class="dd-card-info"><strong>Careers</strong><span>Join our mission</span></div>
                        </a>
                        <a href="team.php" class="dropdown-grid-card">
                            <div class="dd-icon-ring" style="color: var(--accent-emerald-bright);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                            <div class="dd-card-info"><strong>Our People</strong><span>Meet the team</span></div>
                        </a>
                    </div>
                </li>
            </ul>

            <div class="nav-right-actions" style="display: none;">
                <a href="contact.php" class="<?= $is_contact_active ? 'active' : '' ?>" style="color: var(--text-light); text-decoration: none; font-size: 14px;">Contact</a>
                <a href="partner.php" class="trigger-btn secondary <?= $is_partner_active ? 'active' : '' ?>" style="padding: 10px 20px; font-size: 13px;">Partner</a>
            </div>
        </nav>

        <div class="nav-right-actions" id="desktop-static-actions">
            <a href="contact.php" class="<?= $is_contact_active ? 'active' : '' ?>" style="color: var(--text-light); text-decoration: none; font-size: 14px;">Contact</a>
            <a href="partner.php" class="trigger-btn secondary <?= $is_partner_active ? 'active' : '' ?>" style="padding: 10px 20px; font-size: 13px;">Partner</a>
        </div>
    </div>
</header>
<div style="height: 75px;"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburger-menu');
    const navContainer = document.getElementById('desktop-nav-container');
    const dropdownLinks = document.querySelectorAll('.nav-item-dropdown > a');

    hamburger.addEventListener('click', function() {
        this.classList.toggle('open');
        navContainer.classList.toggle('active');
    });

    dropdownLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                const parent = this.parentElement;

                // Optional: close other dropdowns
                document.querySelectorAll('.nav-item-dropdown').forEach(dropdown => {
                    if (dropdown !== parent) {
                        dropdown.classList.remove('active-dropdown');
                    }
                });

                parent.classList.toggle('active-dropdown');
            }
        });
    });
});
</script>