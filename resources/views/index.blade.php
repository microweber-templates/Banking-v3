<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Banking</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">

    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/banking.css') }}?v=orange1">
</head>
<body class="Banking">

    <div class="edit bk-topbar-region" rel="global" field="banking_topbar">
        <div class="bk-topbar">
            <div class="bk-wrap">
                <div class="bk-social">
                    <a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a>
                    <a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin"></i></a>
                </div>
                <div class="bk-topbar-right">
                    <span class="bk-topbar-phone"><i class="mdi mdi-phone"></i>0888 888 888</span>
                    <a class="bk-btn" href="#contact">Contact us</a>
                </div>
            </div>
        </div>
    </div>

    <header class="edit bk-header" rel="global" field="banking_header">
        <div class="bk-wrap">
            <a class="bk-brand" href="/">
                <span class="bk-brand-mark">B</span>
                <span>Banking</span>
            </a>
            <button class="bk-nav-toggle" type="button" aria-label="Menu" aria-expanded="false" onclick="this.closest('.bk-header').classList.toggle('bk-nav-open')">
                <span></span><span></span><span></span>
            </button>
            <nav class="bk-nav" aria-label="Primary">
                <module type="menu" name="header_menu" id="banking-header-menu" template="simple"/>
            </nav>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">

            <section class="bk-hero" id="top" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
                <div class="bk-hero-inner">
                    <h1>Banking that moves at the speed of your life</h1>
                    <p>Everyday accounts, smart investing and real human support &mdash; all in one simple, secure place built to help you grow with confidence.</p>
                    <a class="bk-btn" href="#services">Open an account</a>
                </div>
            </section>

            <section class="bk-section" id="services">
                <div class="bk-wrap">
                    <div class="bk-section-head">
                        <span class="bk-kicker">What we do</span>
                        <h2>Banking built around your goals</h2>
                        <p>Simple, secure and transparent financial services for people and businesses who want to grow with confidence.</p>
                    </div>
                    <div class="bk-features">
                        <article class="bk-feature">
                            <span class="bk-feature-icon"><i class="mdi mdi-shield-check"></i></span>
                            <h3>Secure Accounts</h3>
                            <p>Bank-grade protection on every account with fraud monitoring and instant alerts around the clock.</p>
                        </article>
                        <article class="bk-feature">
                            <span class="bk-feature-icon"><i class="mdi mdi-chart-line"></i></span>
                            <h3>Smart Investing</h3>
                            <p>Grow your savings with low-fee portfolios and guidance tailored to your plans and timeline.</p>
                        </article>
                        <article class="bk-feature">
                            <span class="bk-feature-icon"><i class="mdi mdi-cellphone-link"></i></span>
                            <h3>Mobile First</h3>
                            <p>Move money, pay bills and track spending from one fast, friendly app wherever you are.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="bk-section bk-section-muted" id="about">
                <div class="bk-wrap">
                    <div class="bk-split">
                        <div>
                            <img src="{{ template_asset('img/he.jpg') }}" alt="Our team at work">
                        </div>
                        <div>
                            <span class="bk-kicker">Our story</span>
                            <h2>A partner you can count on</h2>
                            <p>We help individuals and companies take control of their finances with clear products, fair pricing and support from real people who care about your success.</p>
                            <p>From everyday banking to long-term planning, our team is here to make the complex feel simple.</p>
                            <a class="bk-btn bk-btn-outline" href="#contact">Learn more</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bk-cta" id="contact">
                <div class="bk-wrap">
                    <h2>Ready to open your account?</h2>
                    <p>Join thousands of customers who trust us with their everyday banking and bigger ambitions.</p>
                    <a class="bk-btn" href="#top">Get started today</a>
                </div>
            </section>

        </div>
    </main>

    <footer class="edit bk-footer" rel="global" field="banking_footer">
        <div class="bk-wrap">
            <div class="bk-footer-top">
                <a class="bk-brand" href="/">
                    <span class="bk-brand-mark">B</span>
                    <span>Banking</span>
                </a>
                <div class="bk-footer-social">
                    <a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a>
                    <a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin"></i></a>
                    <a href="https://youtube.com/" aria-label="YouTube"><i class="mdi mdi-youtube"></i></a>
                </div>
            </div>
            <nav class="bk-footer-nav" aria-label="Footer">
                <a href="#top">Home</a>
                <a href="#services">Services</a>
                <a href="#about">About</a>
                <a href="#contact">Contact</a>
            </nav>
            <p class="bk-footer-copy">&copy; All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
