<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reverve Holdings | Carbon Credit Purchase Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
/* ==========================================================================
   BUYERS PAGE UNIQUE STYLES
   ========================================================================== */

/* Buyers Hero Section */
.buyers-hero {
    background: linear-gradient(180deg, rgba(7, 10, 12, 0.5) 0%, rgba(7, 10, 12, 0.95) 100%),
                url('assets/img/buyers-bg.jpg') center center/cover no-repeat;
    padding: 120px 0 60px;
    border-bottom: 1px solid var(--border-glass);
}

.buyers-hero-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

.buyers-hero-content h1 {
    font-size: 56px;
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -1.5px;
    margin-bottom: 24px;
    color: var(--text-light);
}

.buyers-hero-content p {
    font-size: 18px;
    color: var(--text-muted);
    line-height: 1.6;
    margin-bottom: 40px;
}

.trusted-badge {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid var(--border-glass);
    padding: 10px 20px;
    border-radius: 8px;
    margin-bottom: 32px;
}

.trusted-badge svg {
    color: var(--accent-gold);
}

.trusted-badge span {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--text-light);
}

/* ESG Metrics Row */
.esg-metrics-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 60px;
}

.esg-metric-card {
    background: rgba(12, 16, 17, 0.6);
    border: 1px solid var(--border-glass);
    border-radius: 12px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.esg-metric-icon {
    width: 48px;
    height: 48px;
    background: rgba(21, 183, 158, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--accent-emerald);
    margin-bottom: 16px;
}

.esg-metric-value {
    font-size: 32px;
    font-weight: 800;
    color: var(--text-light);
    margin-bottom: 4px;
}

.esg-metric-label {
    font-size: 13px;
    color: var(--text-muted);
}

/* Live Analytics Dashboard Section */
.dashboard-section {
    padding: 80px 0;
}

.section-heading {
    margin-bottom: 48px;
    max-width: 600px;
}

.section-heading h2 {
    font-size: 36px;
    font-weight: 700;
    letter-spacing: -1px;
    margin-bottom: 16px;
    color: var(--text-light);
}

.section-heading p {
    font-size: 15px;
    color: var(--text-muted);
    line-height: 1.6;
}

.dashboard-analytics-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
}

.dashboard-panel {
    background: var(--bg-card);
    border: 1px solid var(--border-glass);
    border-radius: 16px;
    padding: 32px;
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.panel-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-light);
}

.chart-placeholder {
    width: 100%;
    height: 300px;
    background: rgba(0,0,0,0.2);
    border: 1px dashed rgba(255,255,255,0.1);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
    font-size: 14px;
}

.stats-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.stat-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 16px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.stat-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.stat-name {
    font-size: 14px;
    color: var(--text-muted);
}

.stat-number {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-light);
}

/* Pricing Table */
.pricing-section {
    padding: 80px 0;
    background: linear-gradient(to bottom, transparent, rgba(12, 16, 17, 0.5));
    border-top: 1px solid var(--border-glass);
}

.pricing-table-container {
    width: 100%;
    background: var(--bg-card);
    border: 1px solid var(--border-glass);
    border-radius: 16px;
    overflow: hidden;
}

.pricing-header-row {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr;
    background: rgba(0,0,0,0.4);
    padding: 20px 24px;
    border-bottom: 1px solid var(--border-glass);
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--text-muted);
    font-weight: 700;
}

.pricing-row {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr 1fr;
    padding: 24px;
    border-bottom: 1px solid rgba(255,255,255,0.03);
    align-items: center;
    transition: background 0.2s ease;
}

.pricing-row:hover {
    background: rgba(255,255,255,0.02);
}

.pricing-row:last-child {
    border-bottom: none;
}

.pricing-cell {
    font-size: 15px;
    color: var(--text-light);
}

.tier-name {
    font-weight: 700;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.price-val {
    font-size: 20px;
    font-weight: 800;
    color: var(--accent-emerald);
}

.buy-btn {
    display: inline-block;
    padding: 10px 20px;
    background: var(--accent-emerald);
    color: #000;
    font-weight: 700;
    font-size: 13px;
    text-decoration: none;
    border-radius: 6px;
    text-align: center;
    width: 100%;
}

/* SDG Alignment */
.sdg-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    padding-bottom: 80px;
}

.sdg-card {
    background: rgba(12, 16, 17, 0.4);
    border: 1px solid var(--border-glass);
    border-radius: 12px;
    padding: 24px;
    display: flex;
    gap: 16px;
}

.sdg-icon {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    flex-shrink: 0;
}

.sdg-info h4 {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 8px;
    color: var(--text-light);
}

.sdg-info p {
    font-size: 13px;
    color: var(--text-muted);
    line-height: 1.5;
}

@media (max-width: 768px) {
    .buyers-hero {
        padding: 40px 0;
    }

    .buyers-hero-grid {
        grid-template-columns: 1fr;
        gap: 32px;
    }

    .buyers-hero-content h1 {
        font-size: 32px;
    }

    .esg-metrics-row {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        gap: 16px;
        padding-bottom: 16px;
        /* Hide scrollbar */
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .esg-metrics-row::-webkit-scrollbar {
        display: none;
    }

    .esg-metric-card {
        min-width: 250px;
        scroll-snap-align: start;
        flex-shrink: 0;
    }

    .dashboard-analytics-grid {
        grid-template-columns: 1fr;
    }

    .dashboard-panel {
        width: 100%;
        overflow-x: auto;
    }

    .chart-placeholder {
        min-width: 600px;
    }

    .pricing-table-container {
        overflow-x: auto;
    }

    .pricing-header-row, .pricing-row {
        min-width: 800px;
    }

    .sdg-grid {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        gap: 16px;
        padding-bottom: 16px;
        /* Hide scrollbar */
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .sdg-grid::-webkit-scrollbar {
        display: none;
    }

    .sdg-card {
        min-width: 300px;
        scroll-snap-align: start;
        flex-shrink: 0;
    }
}
    </style>
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<section class="buyers-hero">
    <div class="content-bound">
        <div class="buyers-hero-grid">
            <div class="buyers-hero-content">
                <div class="trusted-badge">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    <span>Gold Standard Verified</span>
                </div>
                <h1>Invest in Verified African Carbon Credits.</h1>
                <p>Purchase high-quality, traceable carbon offsets generated directly from REVERVE's waste-to-energy and pyrolysis operations across Nigeria. Track your impact in real-time.</p>
                <div class="hero-actions" style="justify-content: flex-start;">
                    <a href="#pricing" class="btn-large primary">View Credit Pricing</a>
                    <a href="#methodology" class="btn-large secondary">Download Methodology</a>
                </div>
            </div>

            <div class="hero-right-node-panel">
                 <div class="hero-massive-glass-node" style="aspect-ratio: auto; padding: 40px; width: 100%; border-color: rgba(21, 183, 158, 0.3);">
                    <div style="font-size: 14px; text-transform: uppercase; letter-spacing: 2px; color: var(--text-muted); margin-bottom: 16px;">Current Market Price</div>
                    <div style="font-size: 64px; font-weight: 800; color: var(--accent-emerald); line-height: 1; margin-bottom: 8px;">$18.50</div>
                    <div style="font-size: 16px; color: var(--text-light); margin-bottom: 32px;">Per Metric Ton CO2e</div>
                    <div style="width: 100%; height: 1px; background: rgba(255,255,255,0.1); margin-bottom: 32px;"></div>
                    <div style="display: flex; justify-content: space-between; width: 100%; font-size: 13px;">
                        <span style="color: var(--text-muted);">Available Volume:</span>
                        <span style="color: var(--text-light); font-weight: 700;">14,500 MT</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="esg-metrics-row">
            <div class="esg-metric-card">
                <div class="esg-metric-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div class="esg-metric-value">46,012</div>
                <div class="esg-metric-label">Total Tons Offset (YTD)</div>
            </div>
            <div class="esg-metric-card">
                <div class="esg-metric-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                </div>
                <div class="esg-metric-value">12</div>
                <div class="esg-metric-label">Active Processing Nodes</div>
            </div>
            <div class="esg-metric-card">
                <div class="esg-metric-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
                <div class="esg-metric-value">2,500+</div>
                <div class="esg-metric-label">Local Jobs Created</div>
            </div>
        </div>
    </div>
</section>

<section class="dashboard-section content-bound">
    <div class="section-heading">
        <h2>Live Carbon Analytics Dashboard</h2>
        <p>Transparency is our core principle. Monitor real-time waste processing metrics and automated credit issuance via our IoT-enabled nodes.</p>
    </div>

    <div class="dashboard-analytics-grid">
        <div class="dashboard-panel">
            <div class="panel-header">
                <div class="panel-title">Monthly Carbon Capture Output</div>
                <div class="dropdown-mock" style="padding: 8px 16px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 6px; font-size: 13px; cursor: pointer;">
                    Last 6 Months <span>▼</span>
                </div>
            </div>
            <div class="chart-placeholder">
                [ Interactive D3.js / Chart.js Data Visualization Render Area ]
            </div>
        </div>

        <div class="dashboard-panel">
            <div class="panel-header">
                <div class="panel-title">Network Status</div>
            </div>
            <div class="stats-list">
                <div class="stat-item">
                    <div class="stat-name">Pyrolysis Yield Rate</div>
                    <div class="stat-number">84.2%</div>
                </div>
                <div class="stat-item">
                    <div class="stat-name">Methane Avoided</div>
                    <div class="stat-number">12,400 MT</div>
                </div>
                <div class="stat-item">
                    <div class="stat-name">Bio-Char Produced</div>
                    <div class="stat-number">8,950 MT</div>
                </div>
                <div class="stat-item">
                    <div class="stat-name">Registry Sync Status</div>
                    <div class="stat-number" style="color: var(--accent-emerald);">Live - Optimal</div>
                </div>
                <a href="#" class="btn-large secondary" style="margin-top: 16px; text-align: center; width: 100%;">View Full MRV Log</a>
            </div>
        </div>
    </div>
</section>

<section id="pricing" class="pricing-section">
    <div class="content-bound">
        <div class="section-heading">
            <h2>Credit Tranches & Pricing</h2>
            <p>Flexible purchasing options for enterprises of all sizes. All credits are retired directly to your organization's registry account.</p>
        </div>

        <div class="pricing-table-container">
            <div class="pricing-header-row">
                <div class="pricing-cell">Tranche Tier</div>
                <div class="pricing-cell">Volume Range</div>
                <div class="pricing-cell">Price (USD)</div>
                <div class="pricing-cell">Vintage</div>
                <div class="pricing-cell">Action</div>
            </div>

            <div class="pricing-row">
                <div class="pricing-cell tier-name">
                    <span style="display: block; width: 12px; height: 12px; border-radius: 50%; background: #475569;"></span>
                    Standard Retail
                </div>
                <div class="pricing-cell">1 - 999 MT</div>
                <div class="pricing-cell price-val">$22.00</div>
                <div class="pricing-cell">2023-2024</div>
                <div class="pricing-cell"><a href="#" class="buy-btn" style="background: transparent; border: 1px solid var(--accent-emerald); color: var(--text-light);">Purchase</a></div>
            </div>

            <div class="pricing-row" style="background: rgba(21, 183, 158, 0.05); border-left: 3px solid var(--accent-emerald);">
                <div class="pricing-cell tier-name">
                    <span style="display: block; width: 12px; height: 12px; border-radius: 50%; background: var(--accent-emerald);"></span>
                    Corporate Bulk
                </div>
                <div class="pricing-cell">1,000 - 4,999 MT</div>
                <div class="pricing-cell price-val">$18.50</div>
                <div class="pricing-cell">2023-2024</div>
                <div class="pricing-cell"><a href="#" class="buy-btn">Purchase</a></div>
            </div>

            <div class="pricing-row">
                <div class="pricing-cell tier-name">
                    <span style="display: block; width: 12px; height: 12px; border-radius: 50%; background: var(--accent-gold);"></span>
                    Enterprise Forward
                </div>
                <div class="pricing-cell">5,000+ MT</div>
                <div class="pricing-cell price-val">Custom</div>
                <div class="pricing-cell">2024-2026</div>
                <div class="pricing-cell"><a href="#" class="buy-btn" style="background: #334155; color: #fff;">Contact Sales</a></div>
            </div>
        </div>
    </div>
</section>

<section class="sdg-section content-bound">
    <div class="section-heading">
        <h2>Aligned with UN SDGs</h2>
        <p>Every credit purchased directly funds infrastructure that solves critical environmental and social challenges in developing urban centers.</p>
    </div>

    <div class="sdg-grid">
        <div class="sdg-card">
            <div class="sdg-icon" style="background: #e5243b;"></div>
            <div class="sdg-info">
                <h4>SDG 1: No Poverty</h4>
                <p>Formalizing the informal waste sector by providing steady, living wages and safety equipment to collectors.</p>
            </div>
        </div>
        <div class="sdg-card">
            <div class="sdg-icon" style="background: #f36d25;"></div>
            <div class="sdg-info">
                <h4>SDG 9: Industry & Innovation</h4>
                <p>Building localized, high-tech pyrolysis and processing nodes to leapfrog traditional grid limitations.</p>
            </div>
        </div>
        <div class="sdg-card">
            <div class="sdg-icon" style="background: #3f7e44;"></div>
            <div class="sdg-info">
                <h4>SDG 13: Climate Action</h4>
                <p>Direct mitigation of methane from landfills and displacement of diesel fuel with clean synthetic alternatives.</p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
