<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("include/head.php"); ?>
</head>
<body>
    <?php include("include/header.php"); ?>
    <main>
        <!-- Our Plan Section -->
         <section class="our-plan-wrap" data-aos="fade-up">
            <div class="container">
                <div class="our-plan">
                    <div class="our-plan-img">
                        <img src="./assets/images/section-bg.svg" alt="" width="1370" height="784" >
                    </div>
                    <div class="content">
                                <div class="quote">
                                    Our Plans
                                </div>
                                <h1 class="h2">Flexible plans built for every stage of the workflow</h1>
                                <p>Whether you're exploring public oil & gas data, building operational workflows, or connecting advanced analytics and AI-assisted tools, WellDatabase offers scalable plans designed to fit the way your team works.</p>
                    </div>
                    <div class="pricing-toggle-wrap">
                        <ul class="nav pricing-toggle" id="pricingTab" role="tablist" aria-label="Billing frequency">
                            <li class="nav-item" role="presentation">
                                <button type="button" class="pricing-toggle-btn active" id="annual-tab" data-bs-toggle="tab" data-bs-target="#annual-plans" role="tab" aria-controls="annual-plans" aria-selected="true">Annual</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button type="button" class="pricing-toggle-btn" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly-plans" role="tab" aria-controls="monthly-plans" aria-selected="false">Monthly</button>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content" id="pricingTabContent">
                        <div class="tab-pane fade show active" id="annual-plans" role="tabpanel" aria-labelledby="annual-tab">
                    <div class="pricing-grid">
                        <div class="pricing-card-frame">
                            <div class="pricing-card">
                                <div class="pricing-card-header">
                                    <span class="pricing-card-icon" aria-hidden="true">
                                 <svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M0.0273816 3.28615C0.0183926 3.19099 0.0183926 3.09517 0.0273816 3C0.0273816 0.941538 4.17113 0 8.01368 0C11.8562 0 16 0.923077 16 3C16.0012 3.19024 15.9639 3.37872 15.8904 3.55385C15.6201 4.00856 15.2574 4.40005 14.8263 4.70239C14.3951 5.00474 13.9054 5.21105 13.3896 5.30769C11.6317 5.80441 9.81118 6.03766 7.98629 6C6.16141 6.03766 4.34094 5.80441 2.583 5.30769C2.07204 5.20743 1.5877 4.99943 1.16153 4.69725C0.735355 4.39506 0.376904 4.00547 0.109526 3.55385C0.0738672 3.46743 0.0463634 3.3778 0.0273816 3.28615ZM13.3987 6.72C11.6318 7.18362 9.81161 7.40713 7.98629 7.38462C6.16097 7.40713 4.34082 7.18362 2.57387 6.72C1.9424 6.54451 1.33064 6.30322 0.74843 6C0.494588 5.86031 0.250612 5.70301 0.0182544 5.52923V9C0.0182544 11.0585 4.162 12 8.00455 12C11.8471 12 15.9908 11.0769 15.9908 9V5.52923C15.7585 5.70301 15.5145 5.86031 15.2607 6C14.6668 6.30561 14.0427 6.54695 13.3987 6.72ZM0 11.5292V15C0 17.0585 4.14375 18 7.98629 18C11.8288 18 15.9726 17.0769 15.9726 15V11.5292C14.2202 12.8585 11.0348 13.3754 7.98629 13.3754C4.93781 13.3754 1.75242 12.8585 0 11.5292Z" fill="#0654F2"/>
</svg>
                                    </span>
                                    <h2 class="h3">Essential</h2>
                                    <span class="clip-img"></span>
                                </div>
                                <div class="pricing-card-body">
                                    <div class="pricing-price-box">
                                        <div class="pricing-price-row">
                                            <span class="pricing-amount" data-annual="$250" data-monthly="$300">$250</span>
                                            <span class="pricing-period">User /<br>month</span>
                                        </div>
                                        <div class="pricing-billing-row">
                                            <span class="pricing-billed-text" data-annual="Billed annually" data-monthly="Billed monthly">Billed annually</span>
                                            <span class="pricing-save-badge">Save $600/year</span>
                                        </div>
                                        <div class="pricing-alt-text" data-annual="Or $300/user/month, billed monthly" data-monthly="Or $250/user/month, billed annually">Or <span>$300/user/month</span>, billed monthly</div>
                                        <a href="#" class="btn btn-fill pricing-cta">Get Started
                                            <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#fff"/>
                                            </svg>
                                        </a>
                                    </div>
                                    <ul class="pricing-features">
                                        <li>All Lite features</li>
                                        <li>Production analytics</li>
                                        <li>Decline curve analysis</li>
                                        <li>Data exports</li>
                                        <li>5 projects</li>
                                        <li>Advanced map layers</li>
                                    </ul>
                                    <div class="pricing-note-box">
                                        For one analyst who needs the whole dataset and the standard analytics.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-card-frame">
                            <div class="pricing-card">
                                <div class="pricing-card-header">
                                    <span class="pricing-card-icon" aria-hidden="true">
                                 <svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M0.0273816 3.28615C0.0183926 3.19099 0.0183926 3.09517 0.0273816 3C0.0273816 0.941538 4.17113 0 8.01368 0C11.8562 0 16 0.923077 16 3C16.0012 3.19024 15.9639 3.37872 15.8904 3.55385C15.6201 4.00856 15.2574 4.40005 14.8263 4.70239C14.3951 5.00474 13.9054 5.21105 13.3896 5.30769C11.6317 5.80441 9.81118 6.03766 7.98629 6C6.16141 6.03766 4.34094 5.80441 2.583 5.30769C2.07204 5.20743 1.5877 4.99943 1.16153 4.69725C0.735355 4.39506 0.376904 4.00547 0.109526 3.55385C0.0738672 3.46743 0.0463634 3.3778 0.0273816 3.28615ZM13.3987 6.72C11.6318 7.18362 9.81161 7.40713 7.98629 7.38462C6.16097 7.40713 4.34082 7.18362 2.57387 6.72C1.9424 6.54451 1.33064 6.30322 0.74843 6C0.494588 5.86031 0.250612 5.70301 0.0182544 5.52923V9C0.0182544 11.0585 4.162 12 8.00455 12C11.8471 12 15.9908 11.0769 15.9908 9V5.52923C15.7585 5.70301 15.5145 5.86031 15.2607 6C14.6668 6.30561 14.0427 6.54695 13.3987 6.72ZM0 11.5292V15C0 17.0585 4.14375 18 7.98629 18C11.8288 18 15.9726 17.0769 15.9726 15V11.5292C14.2202 12.8585 11.0348 13.3754 7.98629 13.3754C4.93781 13.3754 1.75242 12.8585 0 11.5292Z" fill="#0654F2"/>
</svg>
                                    </span>
                                    <h2 class="h3">Plus</h2>
                                <span class="clip-img"></span>
                                </div>
                                <div class="pricing-card-body">
                                    <div class="pricing-price-box">
                                        <div class="pricing-price-row">
                                            <span class="pricing-amount" data-annual="$500" data-monthly="$600">$500</span>
                                            <span class="pricing-period">User /<br>month</span>
                                        </div>
                                        <div class="pricing-billing-row">
                                            <span class="pricing-billed-text" data-annual="Billed annually" data-monthly="Billed monthly">Billed annually</span>
                                            <span class="pricing-save-badge">Save $1,200/year</span>
                                        </div>
                                        <div class="pricing-alt-text" data-annual="Or $600/user/month, billed monthly" data-monthly="Or $500/user/month, billed annually">Or $600/user/month, billed monthly</div>
                                        <a href="#" class="btn btn-fill pricing-cta">Get Started
                                            <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#fff"/>
                                            </svg>
                                        </a>
                                    </div>
                                    <ul class="pricing-features">
                                        <li>All Essential features</li>
                                        <li>Unlimited logs</li>
                                        <li>Embed analytics</li>
                                        <li>Advanced reports</li>
                                        <li>100 projects</li>
                                        <li>Excel add-in</li>
                                    </ul>
                                    <div class="pricing-note-box">
                                        For someone who lives in this daily and needs unlimited exports and their own layers.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-card-frame">
                            <div class="pricing-card">
                                <div class="pricing-card-header">
                                    <span class="pricing-card-icon" aria-hidden="true">
                             <svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M0.0273816 3.28615C0.0183926 3.19099 0.0183926 3.09517 0.0273816 3C0.0273816 0.941538 4.17113 0 8.01368 0C11.8562 0 16 0.923077 16 3C16.0012 3.19024 15.9639 3.37872 15.8904 3.55385C15.6201 4.00856 15.2574 4.40005 14.8263 4.70239C14.3951 5.00474 13.9054 5.21105 13.3896 5.30769C11.6317 5.80441 9.81118 6.03766 7.98629 6C6.16141 6.03766 4.34094 5.80441 2.583 5.30769C2.07204 5.20743 1.5877 4.99943 1.16153 4.69725C0.735355 4.39506 0.376904 4.00547 0.109526 3.55385C0.0738672 3.46743 0.0463634 3.3778 0.0273816 3.28615ZM13.3987 6.72C11.6318 7.18362 9.81161 7.40713 7.98629 7.38462C6.16097 7.40713 4.34082 7.18362 2.57387 6.72C1.9424 6.54451 1.33064 6.30322 0.74843 6C0.494588 5.86031 0.250612 5.70301 0.0182544 5.52923V9C0.0182544 11.0585 4.162 12 8.00455 12C11.8471 12 15.9908 11.0769 15.9908 9V5.52923C15.7585 5.70301 15.5145 5.86031 15.2607 6C14.6668 6.30561 14.0427 6.54695 13.3987 6.72ZM0 11.5292V15C0 17.0585 4.14375 18 7.98629 18C11.8288 18 15.9726 17.0769 15.9726 15V11.5292C14.2202 12.8585 11.0348 13.3754 7.98629 13.3754C4.93781 13.3754 1.75242 12.8585 0 11.5292Z" fill="#0654F2"/>
</svg>
                                    </span>
                                    <h2 class="h3">Pro</h2>
                                <span class="clip-img"></span>
                                </div>
                                <div class="pricing-card-body">
                                    <div class="pricing-price-box">
                                        <div class="pricing-price-row">
                                            <span class="pricing-amount" data-annual="$1,000" data-monthly="$1,200">$1,000</span>
                                            <span class="pricing-period">User /<br>month</span>
                                        </div>
                                        <div class="pricing-billing-row">
                                            <span class="pricing-billed-text" data-annual="Billed annually" data-monthly="Billed monthly">Billed annually</span>
                                            <span class="pricing-save-badge">Save $2,400/year</span>
                                        </div>
                                        <div class="pricing-alt-text" data-annual="Or $1,200/user/month, billed monthly" data-monthly="Or $1,000/user/month, billed annually">Or $1,200/user/month, billed monthly</div>
                                        <a href="#" class="btn btn-fill pricing-cta">Get Started
                                            <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#fff"/>
                                            </svg>
                                        </a>
                                    </div>
                                    <ul class="pricing-features">
                                        <li>All Plus features</li>
                                        <li>API data access</li>
                                        <li>Well file explorer</li>
                                        <li>Customized user data</li>
                                        <li>Unlimited projects</li>
                                        <li>Economics tool</li>
                                    </ul>
                                    <div class="pricing-note-box">
                                        For a team lead running the analysis others depend on
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-card-frame pricing-card-frame--enterprise">
                            <div class="pricing-card">
                                <div class="pricing-card-header">
                                    <span class="pricing-card-icon" aria-hidden="true">
                                 <svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M0.0273816 3.28615C0.0183926 3.19099 0.0183926 3.09517 0.0273816 3C0.0273816 0.941538 4.17113 0 8.01368 0C11.8562 0 16 0.923077 16 3C16.0012 3.19024 15.9639 3.37872 15.8904 3.55385C15.6201 4.00856 15.2574 4.40005 14.8263 4.70239C14.3951 5.00474 13.9054 5.21105 13.3896 5.30769C11.6317 5.80441 9.81118 6.03766 7.98629 6C6.16141 6.03766 4.34094 5.80441 2.583 5.30769C2.07204 5.20743 1.5877 4.99943 1.16153 4.69725C0.735355 4.39506 0.376904 4.00547 0.109526 3.55385C0.0738672 3.46743 0.0463634 3.3778 0.0273816 3.28615ZM13.3987 6.72C11.6318 7.18362 9.81161 7.40713 7.98629 7.38462C6.16097 7.40713 4.34082 7.18362 2.57387 6.72C1.9424 6.54451 1.33064 6.30322 0.74843 6C0.494588 5.86031 0.250612 5.70301 0.0182544 5.52923V9C0.0182544 11.0585 4.162 12 8.00455 12C11.8471 12 15.9908 11.0769 15.9908 9V5.52923C15.7585 5.70301 15.5145 5.86031 15.2607 6C14.6668 6.30561 14.0427 6.54695 13.3987 6.72ZM0 11.5292V15C0 17.0585 4.14375 18 7.98629 18C11.8288 18 15.9726 17.0769 15.9726 15V11.5292C14.2202 12.8585 11.0348 13.3754 7.98629 13.3754C4.93781 13.3754 1.75242 12.8585 0 11.5292Z" fill="#0654F2"/>
</svg>
                                    </span>
                                    <h2 class="h3">Enterprise</h2>
                                <span class="clip-img"></span>
                                </div>
                                <div class="pricing-card-body">
                                <div class="pricing-price-box">
                                    <div class="pricing-enterprise-top">
                                        <div class="pricing-enterprise-copy">
                                            <h3>For an organization,<br> not an account.</h3>
                                            <p>Custom pricing<br> based on your needs</p>
                                        </div>
                                        <div class="pricing-enterprise-mascot">
    <img src="./assets/images/approving-wellie.png" alt="WellDatabase mascot" width="64" height="72">
                                        </div>
                                    
                                    </div>
                                    <a href="#" class="btn btn-fill pricing-cta">Contact Us
                                        <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#fff"/>
                                        </svg>
                                    </a>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                        </div>
                        <div class="tab-pane fade" id="monthly-plans" role="tabpanel" aria-labelledby="monthly-tab">
                    <div class="pricing-grid">
                        <div class="pricing-card-frame">
                            <div class="pricing-card">
                                <div class="pricing-card-header">
                                    <span class="pricing-card-icon" aria-hidden="true">
                                        <img src="./assets/images/Essential.svg" alt="Essential Icon" width="16" height="16">
                                    </span>
                                    <h2 class="h3">Essential</h2>
                                    <span class="clip-img"></span>
                                </div>
                                <div class="pricing-card-body">
                                    <div class="pricing-price-box">
                                        <div class="pricing-price-row">
                                            <span class="pricing-amount">$300</span>
                                            <span class="pricing-period">User /<br>month</span>
                                        </div>
                                        <div class="pricing-billing-row">
                                            <span class="pricing-billed-text">Billed monthly</span>
                                        </div>
                                        <div class="pricing-alt-text">Or $250/user/month, billed annually</div>
                                        <a href="#" class="btn btn-fill pricing-cta">Get Started
                                            <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#fff"/>
                                            </svg>
                                        </a>
                                    </div>
                                    <ul class="pricing-features">
                                        <li>All Lite features</li>
                                        <li>Production analytics</li>
                                        <li>Decline curve analysis</li>
                                        <li>Data exports</li>
                                        <li>5 projects</li>
                                        <li>Advanced map layers</li>
                                    </ul>
                                    <div class="pricing-note-box">
                                        For one analyst who needs the whole dataset and the standard analytics.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-card-frame">
                            <div class="pricing-card">
                                <div class="pricing-card-header">
                                    <span class="pricing-card-icon" aria-hidden="true">
                                        <img src="./assets/images/Essential.svg" alt="Plus Icon" width="16" height="16">
                                    </span>
                                    <h2 class="h3">Plus</h2>
                                    <span class="clip-img"></span>
                                </div>
                                <div class="pricing-card-body">
                                    <div class="pricing-price-box">
                                        <div class="pricing-price-row">
                                            <span class="pricing-amount">$600</span>
                                            <span class="pricing-period">User /<br>month</span>
                                        </div>
                                        <div class="pricing-billing-row">
                                            <span class="pricing-billed-text">Billed monthly</span>
                                        </div>
                                        <div class="pricing-alt-text">Or $500/user/month, billed annually</div>
                                        <a href="#" class="btn btn-fill pricing-cta">Get Started
                                            <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#fff"/>
                                            </svg>
                                        </a>
                                    </div>
                                    <ul class="pricing-features">
                                        <li>All Essential features</li>
                                        <li>Unlimited logs</li>
                                        <li>Embed analytics</li>
                                        <li>Advanced reports</li>
                                        <li>100 projects</li>
                                        <li>Excel add-in</li>
                                    </ul>
                                    <div class="pricing-note-box">
                                        For someone who lives in this daily and needs unlimited exports and their own layers.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-card-frame">
                            <div class="pricing-card">
                                <div class="pricing-card-header">
                                    <span class="pricing-card-icon" aria-hidden="true">
                                        <img src="./assets/images/Essential.svg" alt="Pro Icon" width="16" height="16">
                                    </span>
                                    <h2 class="h3">Pro</h2>
                                    <span class="clip-img"></span>
                                </div>
                                <div class="pricing-card-body">
                                    <div class="pricing-price-box">
                                        <div class="pricing-price-row">
                                            <span class="pricing-amount">$1,200</span>
                                            <span class="pricing-period">User /<br>month</span>
                                        </div>
                                        <div class="pricing-billing-row">
                                            <span class="pricing-billed-text">Billed monthly</span>
                                        </div>
                                        <div class="pricing-alt-text">Or $1,000/user/month, billed annually</div>
                                        <a href="#" class="btn btn-fill pricing-cta">Get Started
                                            <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#fff"/>
                                            </svg>
                                        </a>
                                    </div>
                                    <ul class="pricing-features">
                                        <li>All Plus features</li>
                                        <li>API data access</li>
                                        <li>Well file explorer</li>
                                        <li>Customized user data</li>
                                        <li>Unlimited projects</li>
                                        <li>Economics tool</li>
                                    </ul>
                                    <div class="pricing-note-box">
                                        For a team lead running the analysis others depend on
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-card-frame pricing-card-frame--enterprise">
                            <div class="pricing-card">
                                <div class="pricing-card-header">
                                    <span class="pricing-card-icon" aria-hidden="true">
                                        <img src="./assets/images/Essential.svg" alt="Enterprise Icon" width="16" height="16">
                                    </span>
                                    <h2 class="h3">Enterprise</h2>
                                    <span class="clip-img"></span>
                                </div>
                                <div class="pricing-card-body">
                                    <div class="pricing-enterprise-top">
                                        <div class="pricing-enterprise-copy">
                                            <h3>For an organization, not an account.</h3>
                                            <p>Custom pricing based on your needs</p>
                                        </div>
                                        <img src="./assets/images/approving-wellie.png" alt="WellDatabase mascot" class="pricing-enterprise-mascot" width="64" height="72">
                                    </div>
                                    <a href="#" class="btn btn-fill pricing-cta">Contact Us
                                        <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#fff"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                        </div>
                    </div>
                    <div class="cta">
                        <a href="#" class="btn btn-border">Compare Plans <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#FFFFFF"></path>
</svg></a>
                    </div>
                </div>
            </div>
         </section>
        <!-- Our Plan Section -->
        <!-- Lite Plan Section -->
        <div class="lite-plan-wrap" data-aos="fade-up">
            <div class="container">
                <div class="lite-plan">
                    <div class="lite-plan-content">
                        <div class="lite-plan-left">
                            <span class="lite-plan-icon" aria-hidden="true">
                        <img src="./assets/images/lite-icon.svg" alt="lite plan icon" width="22" height="22" >
                            </span>
                            <span class="h4">Lite Plan</span>
                            <div class="lite-img">
                                <img src="./assets/images/paper-rip-2.png" alt="" width="40" height="30" >
                            </div>
                    </div>
                    <div class="lite-plan-right">
                        <div class="lite-plan-inner">
                            <p>Looking for the basics? The free Lite plan covers core search and well details.  For anyone who needs to look something up.</p>
                            <a href="#" class="btn btn-fill">Learn about Lite Plan
                                <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#fff"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    </div>
                   
                </div>
            </div>
</div>
        <!-- Lite Plan Section -->
         <!-- Why Pricing Section -->
    <section class="why-pricing-wrap">
        <div class="container">
            <div class="why-pricing" data-aos="fade-up">
                <div class="content">
                    <div class="quote">
                        Enterprise
                    </div>
                    <h2 class="h2">Why enterprise pricing<br>
is a conversation.</h2>
<p>Our plans are published because nobody should have to book a call to find out what software costs. Enterprise is the one place we can't put a number on the page, and the reason is straightforward: at that size the shape of the thing changes.</p>
                </div>
            </div>
              <div class="what-change" data-aos="fade-up">
                <div class="content">
                    <h2 class="h3">What changes at enterprise scale?</h2>
                </div>
                <ul>
                    <li>
                        <h3 class="h4">Unlimited<br>
usage</h3>
                        <p>No caps on exports, layers, dashboards or projects.</p>
                    </li>
                      <li>
                        <h3 class="h4">Built for a<br>
whole team</h3>
                        <p>User management, plus shared layers and dashboards across the organisation, so the work doesn't sit in one person's login.</p>
                    </li>
                      <li>
                        <h3 class="h4">API<br>
access</h3>
                        <p>Direct integration into your own systems and warehouses.</p>
                    </li>
                      <li>
                        <h3 class="h4">Add-ons<br>
that fit usage</h3>
                        <p>Data Rooms, Inventory Analysis and the M&A Database, where they're useful.</p>
                    </li>
                      <li>
                        <h3 class="h4">A named person to call.<br>
usage</h3>
                        <p>Pricing depends on how many seats you need and which of the above you'll use. Tell us what your team is trying to do and we'll give you a number</p>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!-- Why Pricing Section -->
        <!-- FAQ Section -->
        <section class="faq-wrap" data-aos="fade-up">
            <div class="container">
                <div class="faq">
                    <div class="faq-bg">
                        <img src="./assets/images/section-bg.svg" alt="" width="1370" height="784"> 
                    </div>
                     <div class="content">
                    <h2 class="h3">Fequently Asked Questions</h2>
                </div>
                <div class="faq-grid">
                    <div class="faq-col">
                        <div class="faq-item">
                            <button class="faq-header" type="button" aria-expanded="false">
                                <span class="faq-question">What’s included in a WellDatabase subscription?</span>
                                <span class="faq-icon" aria-hidden="true"></span>
                            </button>
                            <div class="faq-body">
                                <div class="faq-body-inner">
                                    <div class="faq-answer">
                                        <p>Every WellDatabase subscription includes access to trusted public oil &amp; gas data, interactive mapping, analytics, and connected workflow tools tailored to your team’s package.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item active">
                            <button class="faq-header" type="button" aria-expanded="true">
                                <span class="faq-question">Can plans scale as our team grows?</span>
                                <span class="faq-icon" aria-hidden="true"></span>
                            </button>
                            <div class="faq-body">
                                <div class="faq-body-inner">
                                    <div class="faq-answer">
                                        <p>Yes. WellDatabase plans are designed to scale with operational workflows, allowing organizations to expand users, workflows, datasets, and platform capabilities over time.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-header" type="button" aria-expanded="false">
                                <span class="faq-question">Do you offer demos before purchasing?</span>
                                <span class="faq-icon" aria-hidden="true"></span>
                            </button>
                            <div class="faq-body">
                                <div class="faq-body-inner">
                                    <div class="faq-answer">
                                        <p>Yes, we offer personalized demos so your team can explore WellDatabase features, data coverage, and workflows before choosing a plan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-header" type="button" aria-expanded="false">
                                <span class="faq-question">Can we use our own private operational data?</span>
                                <span class="faq-icon" aria-hidden="true"></span>
                            </button>
                            <div class="faq-body">
                                <div class="faq-body-inner">
                                    <div class="faq-answer">
                                        <p>Yes, you can securely integrate and analyze your own private operational data alongside WellDatabase’s public datasets in one unified platform.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="faq-col">
                        <div class="faq-item">
                            <button class="faq-header" type="button" aria-expanded="false">
                                <span class="faq-question">Is Welly included in every package?</span>
                                <span class="faq-icon" aria-hidden="true"></span>
                            </button>
                            <div class="faq-body">
                                <div class="faq-body-inner">
                                    <div class="faq-answer">
                                        <p>Welly AI capabilities are available across our plans, with expanded usage and enterprise automation options available in higher tiers.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-header" type="button" aria-expanded="false">
                                <span class="faq-question">How quickly can teams get started?</span>
                                <span class="faq-icon" aria-hidden="true"></span>
                            </button>
                            <div class="faq-body">
                                <div class="faq-body-inner">
                                    <div class="faq-answer">
                                        <p>Teams can get started right away with cloud-based access, guided onboarding, and ready-to-use datasets without complex setup.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-header" type="button" aria-expanded="false">
                                <span class="faq-question">Can multiple teams collaborate inside the platform?</span>
                                <span class="faq-icon" aria-hidden="true"></span>
                            </button>
                            <div class="faq-body">
                                <div class="faq-body-inner">
                                    <div class="faq-answer">
                                        <p>Yes, WellDatabase supports multi-team collaboration with shared projects, saved searches, maps, and exports across your organization.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-header" type="button" aria-expanded="false">
                                <span class="faq-question">Do you offer enterprise support?</span>
                                <span class="faq-icon" aria-hidden="true"></span>
                            </button>
                            <div class="faq-body">
                                <div class="faq-body-inner">
                                    <div class="faq-answer">
                                        <p>Yes, enterprise plans include dedicated account support, custom onboarding, API assistance, and priority technical help.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-header" type="button" aria-expanded="false">
                                <span class="faq-question">How does WellDatabase connect workflows across teams?</span>
                                <span class="faq-icon" aria-hidden="true"></span>
                            </button>
                            <div class="faq-body">
                                <div class="faq-body-inner">
                                    <div class="faq-answer">
                                        <p>WellDatabase centralizes public and private data, mapping, analytics, and exports so engineering, land, and operations teams work from a single source of truth.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
               
            </div>
        </section>
        <!-- FAQ Section -->
            <!-- Put Better Section -->
    <section class="put-better-wrap put-pricing-better" data-aos="fade-up">
        <div class="container">
            <div class="put-better">
                <div class="better-img">
                    <img src="./assets/images/put-better-data.png" width="1226" height="524" alt="WellDatabase platform overview">
                </div>
                 <div class="clip-images">
                        <span class="clip-img clip-tl"></span>
                        <span class="clip-img clip-tr"></span>
                        <span class="clip-img clip-bl"></span>
                        <span class="clip-img clip-br"></span>
                    </div>
                <div class="content">
                    <h2 class="h3">Have questions about the right plan
for your team?</h2>
                        <p>Choose a time to talk through your team size, workflows,
and platform requirements.</p>
                        <div class="btn-grp">
                        <a href="#" class="btn btn-arrow">Contact Us
                            <svg width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.99999 4.47946C5.00046 4.56441 4.98471 4.64861 4.95362 4.72724C4.92253 4.80588 4.87673 4.8774 4.81883 4.93771L1.07076 8.81019C0.953128 8.93172 0.793588 9 0.627235 9C0.460882 9 0.301342 8.93172 0.183713 8.81019C0.0660836 8.68866 0 8.52382 0 8.35195C0 8.18007 0.0660836 8.01524 0.183713 7.8937L3.49451 4.47946L0.18996 1.06523C0.087621 0.941758 0.0341443 0.782938 0.040217 0.620502C0.0462896 0.458068 0.111464 0.303982 0.222716 0.189037C0.333968 0.0740929 0.483103 0.00675583 0.64032 0.000481606C0.797537 -0.00579262 0.951255 0.0494576 1.07076 0.155193L4.81883 4.02768C4.93424 4.14789 4.9993 4.31015 4.99999 4.47946Z" fill="#0654F2"/>
                        </svg>
 </a>
                    </div>
                        <a class="logo" href="#">
 <img src="./assets/images/white-logo.png" alt="WellDatabase" width="206" height="32" >
</a>
                       
                </div>
            </div>
        </div>
</section>
         <!-- Put Better Section -->
    </main>
    <?php include("include/footer.php"); ?>
  
</body>
</html>