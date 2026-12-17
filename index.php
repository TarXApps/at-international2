

<?php
// Approved client testimonials (from the feedback form). The Clients section and its links only appear when at least one exists.
$at_testimonials = [];
if (@include_once __DIR__.'/feedback-lib.php') { try { $at_testimonials = at_approved(6); } catch (Throwable $e) { $at_testimonials = []; } }
$at_has_testimonials = count($at_testimonials) > 0;
?>
<!DOCTYPE html>
<html  lang="en">
<head>
<meta charset="utf-8">
<title>Web &amp; Software Development in Srinagar | A.T International</title>

<!-- Stylesheets -->
<link href="css/bootstrap.min.css" rel="stylesheet">


<link href="css/style.css" rel="stylesheet">


	<link href="css/style-app4.css" rel="stylesheet">

<link href="css/responsive.css" rel="stylesheet">
<link href="css/brand.css" rel="stylesheet">
<link href="css/hero-motion.css" rel="stylesheet">
<link href="css/sections-motion.css" rel="stylesheet">
<link href="css/revamp.css" rel="stylesheet">
<link href="css/chatbot.css" rel="stylesheet">
<script>if(!window.matchMedia("(prefers-reduced-motion: reduce)").matches){document.documentElement.classList.add("hm-pre");setTimeout(function(){document.documentElement.classList.remove("hm-pre")},6000)}</script>
<meta name="description" content="Websites, custom software and apps from A.T International in Srinagar, for businesses in Kashmir and abroad. Get a free consultation.">
<link rel="canonical" href="https://atinternational.online/">
<meta property="og:type" content="website">
<meta property="og:site_name" content="A.T International">
<meta property="og:title" content="Web &amp; Software Development in Srinagar | A.T International">
<meta property="og:description" content="Websites, custom software and apps from A.T International in Srinagar, for businesses in Kashmir and abroad. Get a free consultation.">
<meta property="og:url" content="https://atinternational.online/">
<meta property="og:image" content="https://atinternational.online/images/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="A.T International: websites, software and apps built in Srinagar">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Web &amp; Software Development in Srinagar | A.T International">
<meta name="twitter:description" content="Websites, custom software and apps from A.T International in Srinagar, for businesses in Kashmir and abroad. Get a free consultation.">
<meta name="twitter:image" content="https://atinternational.online/images/og-image.png">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "A.T International",
  "url": "https://atinternational.online/",
  "logo": "https://atinternational.online/images/at-logo.png",
  "email": "info@atinternational.online",
  "telephone": "+91 60055 61058",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Srinagar",
    "addressRegion": "Kashmir",
    "addressCountry": "IN"
  }
}
</script>

<link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
<link rel="icon" href="images/favicon.png" type="image/x-icon">

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


</head>

<body
>
<div class="page-wrapper bg_linear_full">

	<!-- Preloader -->
<div class="preloader"></div>
	<!-- Main Header-->
	<header class="main-header header-style-four" id="home">
		<!-- Header Lower -->
		<div class="header-lower">
			<!-- Main box -->
			<div class="main-box">
				<div class="logo-box">
					<div class="logo">
												<a href="/" title=""><img src="images/at-logo-white.png" alt="A.T International logo" title=""></a>
					</div>
				</div>

				<!--Nav Box-->
				<div class="nav-outer">

					<nav class="nav main-menu">
												<ul class="navigation onepage-nav">
    <li class="current"><a href="#home">Home</a></li>
    <li><a href="/about/">About</a></li>
    <li><a href="#services">Services</a></li>
    <li><a href="#portfolio">Portfolio</a></li>
    <li><a href="/work/">Work</a></li>
    <?php if ($at_has_testimonials) { ?><li><a href="#clients">Clients</a></li><?php } ?>
    <li><a href="#faq">FAQ</a></li>
    <li><a href="#enquiry">Contact</a></li>
</ul>					</nav>
					<!-- Main Menu End-->
				</div>

				<div class="outer-box">
						<a href="tel:+916005561058" class="info-btn"><i class="icon fa fa-phone"></i><span class="ph-txt"><small>Call us</small><b>+91 60055 61058</b></span></a>

						<!-- Mobile Nav toggler -->
						<div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
				</div>
			</div>
		</div>
		<!-- End Header Lower -->

		<!-- Mobile Menu  -->
		<div class="mobile-menu">
			<div class="menu-backdrop"></div>

			<!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
			<nav class="menu-box">
				<div class="upper-box">
					<div class="nav-logo"><a href="/"><img src="images/at-logo-white.png" alt="A.T International logo" title=""></a></div>
					<div class="close-btn"><i class="icon fa fa-times"></i></div>
				</div>

				<ul class="navigation clearfix">
					<!--Keep This Empty / Menu will come through Javascript-->
				</ul>
				<ul class="contact-list-one">
						<li><div class="contact-info-box"><i class="icon lnr-icon-phone-handset"></i><span class="title">Call Now</span><a href="tel:+916005561058">+91 60055 61058</a></div></li>
						<li><div class="contact-info-box"><span class="icon lnr-icon-envelope1"></span><span class="title">Send Email</span><a href="mailto:info@atinternational.online">info@atinternational.online</a></div></li>
					</ul>
			</nav>
		</div><!-- End Mobile Menu -->

		

		<!-- Sticky Header  -->
		<div class="sticky-header">
			<div class="auto-container">
				<div class="inner-container">
					<!--Logo-->
					<div class="logo">
												<a href="/" title=""><img src="images/at-logo-white.png" alt="A.T International logo" title=""></a>
					</div>

					<!--Right Col-->
					<div class="nav-outer">
						<!-- Main Menu -->
						<nav class="main-menu">
							<div class="navbar-collapse show collapse clearfix">
								<ul class="navigation clearfix">
									<!--Keep This Empty / Menu will come through Javascript-->
								</ul>
							</div>
						</nav><!-- Main Menu End-->

						<!--Mobile Navigation Toggler-->
						<div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
					</div>
				</div>
			</div>
		</div><!-- End Sticky Menu -->
	</header>
	<!--End Main Header -->



<section id="home" class="home_layout_app_4 hero-motion">
	<div class="hm-bg" aria-hidden="true">
		<span class="hm-blob hm-b1"></span><span class="hm-blob hm-b2"></span><span class="hm-blob hm-b3"></span>
		<span class="hm-gridlines"></span>
		<canvas class="hm-particles"></canvas>
	</div>
	<div class="auto-container">
		<div class="hm-layout">
			<div class="hm-copy">
				<h1 class="hm-title"><span class="hm-l">Websites,</span> <span class="hm-l"><span class="hm-grad">software and apps</span></span> <span class="hm-l">built in Srinagar</span></h1>
				<p class="hm-tag"><span data-i="0">Code.</span> <span data-i="1">Commerce.</span> <span data-i="2">Craft.</span></p>
				<p class="hm-sub">We turn your ideas into digital products, from custom software and mobile apps to scalable hosting and digital marketing.</p>
				<div class="hero-actions">
					<a href="#enquiry" class="theme-btn btn-style-one"><span class="btn-title">Get Free Consultation</span></a>
					<a href="#services" class="theme-btn btn-style-two hvr-light"><span class="btn-title">Our Services</span></a>
				</div>
			</div>
			<div class="hm-stage">
				<div class="hm-float"><div class="hm-tilt">
					<div class="hm-art">
						<svg class="hm-rings" viewBox="-110 -110 1320 1109" aria-hidden="true">
							<circle class="hm-ring r1" cx="422.5" cy="422.5" r="470" fill="none" stroke="rgba(255,255,255,.22)" stroke-width="1.5" stroke-dasharray="3 14" stroke-linecap="round"/>
							<circle class="hm-ring r2" cx="422.5" cy="422.5" r="535" fill="none" stroke="rgba(142,147,255,.28)" stroke-width="1.5"/>
							<g class="hm-orbiter"><circle cx="957.5" cy="422.5" r="9" fill="#49FBDF"/><circle cx="957.5" cy="422.5" r="22" fill="#49FBDF" opacity=".18"/></g>
							<g class="hm-orbiter2"><circle cx="422.5" cy="-112.5" r="6" fill="#8E93FF"/></g>
						</svg>
						<img class="hm-plate" src="images/hero/plate.webp" width="1100" height="889" alt="Metal panel with a glowing gear at its centre, inside a circular workflow diagram" decoding="async">
						<svg class="hm-gear" viewBox="0 0 1100 889" aria-hidden="true">
							<defs>
								<linearGradient id="hmBody" gradientUnits="userSpaceOnUse" x1="0" y1="336" x2="0" y2="523"><stop offset="0" stop-color="#49FBDF"/><stop offset="1" stop-color="#444CE1"/></linearGradient>
								<linearGradient id="hmRing" gradientUnits="userSpaceOnUse" x1="0" y1="355.5" x2="0" y2="476"><stop offset="0" stop-color="#4453E1"/><stop offset="1" stop-color="#49FBDF"/></linearGradient>
								<radialGradient id="hmGlow"><stop offset="0" stop-color="#49FBDF" stop-opacity=".55"/><stop offset="1" stop-color="#49FBDF" stop-opacity="0"/></radialGradient>
								<mask id="hmGearMask" maskUnits="userSpaceOnUse" x="0" y="0" width="1100" height="889"><g class="gear-rot"><path fill="#fff" fill-rule="evenodd" d="M414.0 308.4C412.7 308.7 411.4 309.1 410.2 309.6C409.0 310.1 407.7 310.6 406.7 311.3C405.6 312.1 404.7 313.1 404.0 314.2C403.2 315.3 402.7 316.5 402.2 317.7C401.6 318.9 401.2 320.2 400.8 321.4C400.3 322.6 399.9 323.9 399.3 325.1C398.8 326.3 398.1 327.4 397.4 328.6C396.7 329.7 395.9 330.7 395.1 331.8C394.4 332.9 393.7 334.0 392.8 335.0C392.0 336.0 391.1 337.0 390.1 337.9C389.2 338.8 388.2 339.7 387.1 340.5C386.1 341.3 385.1 342.1 384.0 342.9C382.9 343.6 381.8 344.3 380.6 345.0C379.5 345.7 378.4 346.5 377.2 347.0C376.0 347.6 374.8 348.1 373.5 348.5C372.3 348.8 370.9 348.9 369.7 349.2C368.4 349.6 367.1 350.1 365.9 350.4C364.6 350.7 363.3 350.9 362.0 351.0C360.7 351.1 359.3 351.0 358.0 351.0C356.7 351.0 355.3 351.0 354.0 350.8C352.7 350.7 351.5 350.3 350.2 350.0C348.9 349.8 347.6 349.4 346.3 349.2C345.0 349.1 343.6 348.9 342.3 349.1C341.1 349.4 339.9 350.0 338.7 350.6C337.5 351.2 336.3 351.8 335.3 352.7C334.4 353.6 333.6 354.7 332.9 355.7C332.1 356.8 331.5 358.0 330.8 359.1C330.1 360.2 329.5 361.4 328.8 362.5C328.2 363.7 327.6 364.9 327.0 366.0C326.4 367.2 325.7 368.3 325.2 369.6C324.7 370.8 324.3 372.1 324.1 373.4C323.9 374.7 323.9 376.0 324.0 377.3C324.2 378.6 324.4 379.9 324.9 381.1C325.4 382.3 326.3 383.4 327.0 384.5C327.8 385.6 328.7 386.5 329.6 387.6C330.4 388.6 331.3 389.6 332.1 390.6C332.8 391.7 333.5 392.8 334.2 394.0C334.8 395.1 335.4 396.3 336.0 397.5C336.5 398.7 337.0 399.9 337.4 401.2C337.8 402.4 338.3 403.7 338.6 405.0C339.0 406.2 339.3 407.5 339.6 408.8C339.8 410.1 339.9 411.4 340.0 412.7C340.1 414.0 340.0 415.4 340.0 416.7C340.0 418.0 340.1 419.3 340.0 420.7C339.8 422.0 339.5 423.3 339.3 424.5C339.0 425.8 338.8 427.2 338.5 428.4C338.2 429.7 337.7 431.0 337.3 432.2C336.8 433.4 336.4 434.7 335.8 435.9C335.2 437.1 334.5 438.2 333.8 439.3C333.1 440.4 332.2 441.4 331.4 442.5C330.6 443.5 329.8 444.5 329.0 445.6C328.2 446.6 327.3 447.6 326.6 448.7C325.9 449.9 325.2 451.0 324.7 452.2C324.3 453.5 324.1 454.8 324.0 456.1C323.9 457.4 323.8 458.8 324.1 460.1C324.3 461.3 324.9 462.5 325.5 463.7C326.0 464.9 326.7 466.1 327.4 467.2C328.0 468.4 328.7 469.5 329.4 470.6C330.1 471.8 330.7 472.9 331.4 474.0C332.1 475.2 332.8 476.3 333.6 477.3C334.4 478.4 335.2 479.4 336.2 480.2C337.3 481.0 338.5 481.6 339.7 482.2C340.9 482.7 342.1 483.5 343.3 483.6C344.6 483.7 345.9 483.2 347.2 483.0C348.5 482.7 349.8 482.3 351.1 482.2C352.4 482.0 353.8 482.0 355.1 482.0C356.4 482.0 357.7 482.0 359.0 482.0C360.4 482.0 361.7 482.0 363.0 482.0C364.3 482.0 365.7 482.0 367.0 482.2C368.2 482.4 369.5 482.9 370.8 483.3C372.0 483.6 373.3 484.1 374.5 484.5C375.8 485.0 377.0 485.4 378.2 486.0C379.4 486.5 380.5 487.3 381.6 488.0C382.8 488.6 384.0 489.2 385.1 489.9C386.2 490.6 387.2 491.5 388.2 492.4C389.2 493.2 390.1 494.1 391.1 495.1C392.0 496.0 392.9 497.0 393.7 498.0C394.6 499.0 395.5 500.0 396.2 501.1C396.9 502.2 397.5 503.4 398.1 504.6C398.7 505.7 399.4 506.8 400.0 508.0C400.5 509.3 400.8 510.5 401.3 511.8C401.7 513.0 402.1 514.3 402.6 515.5C403.2 516.7 403.8 517.9 404.7 518.9C405.5 519.9 406.5 520.8 407.6 521.5C408.7 522.2 409.9 522.8 411.2 523.2C412.4 523.7 413.7 523.9 415.0 524.0C416.3 524.1 417.7 524.0 419.0 524.0C420.3 524.0 421.6 524.0 422.9 524.0C424.3 524.0 425.6 524.0 426.9 524.0C428.2 524.0 429.6 524.0 430.9 523.8C432.2 523.7 433.5 523.4 434.7 522.9C435.9 522.4 437.1 521.7 438.1 521.0C439.2 520.2 440.2 519.3 441.0 518.2C441.8 517.2 442.4 516.0 442.9 514.8C443.4 513.6 443.7 512.3 444.1 511.0C444.6 509.8 445.0 508.5 445.6 507.4C446.2 506.2 447.0 505.1 447.6 504.0C448.3 502.8 448.9 501.7 449.7 500.5C450.4 499.4 451.1 498.3 451.9 497.3C452.8 496.3 453.7 495.3 454.7 494.5C455.7 493.6 456.8 492.8 457.8 492.0C458.8 491.2 459.8 490.3 460.9 489.5C462.0 488.8 463.1 488.1 464.3 487.5C465.4 486.8 466.5 486.0 467.7 485.4C468.9 484.9 470.1 484.5 471.4 484.0C472.6 483.6 473.9 483.3 475.2 482.9C476.4 482.6 477.7 482.2 479.0 482.1C480.3 481.9 481.7 481.9 483.0 481.8C484.3 481.7 485.6 481.4 486.9 481.4C488.2 481.4 489.5 481.9 490.8 482.0C492.1 482.1 493.5 481.9 494.8 482.0C496.1 482.2 497.3 482.6 498.7 482.8C500.0 482.9 501.3 483.1 502.6 482.9C503.9 482.7 505.1 482.1 506.3 481.6C507.5 481.0 508.7 480.3 509.7 479.4C510.6 478.6 511.4 477.5 512.1 476.4C512.9 475.3 513.5 474.1 514.2 473.0C514.9 471.9 515.6 470.8 516.2 469.6C516.9 468.5 517.6 467.3 518.2 466.1C518.8 465.0 519.3 463.8 519.8 462.5C520.3 461.3 520.9 460.1 521.1 458.8C521.3 457.5 521.2 456.1 521.0 454.8C520.9 453.5 520.6 452.2 520.1 451.0C519.7 449.8 518.8 448.7 518.1 447.6C517.3 446.6 516.4 445.6 515.6 444.6C514.7 443.6 513.8 442.6 513.0 441.5C512.3 440.5 511.6 439.3 510.9 438.2C510.2 437.0 509.6 435.9 509.1 434.7C508.6 433.5 508.1 432.2 507.7 431.0C507.2 429.7 506.8 428.5 506.4 427.2C506.1 425.9 505.7 424.7 505.5 423.4C505.2 422.1 505.1 420.8 505.0 419.4C504.9 418.1 505.0 416.8 505.0 415.5C505.0 414.2 504.9 412.8 505.0 411.5C505.2 410.2 505.5 408.9 505.7 407.6C506.0 406.3 506.4 405.1 506.7 403.8C507.0 402.5 507.3 401.2 507.7 400.0C508.2 398.7 508.8 397.6 509.4 396.4C510.0 395.2 510.6 394.0 511.3 392.9C512.0 391.8 512.7 390.7 513.5 389.6C514.3 388.5 515.2 387.6 516.0 386.5C516.8 385.5 517.6 384.5 518.3 383.3C519.0 382.2 519.8 381.1 520.2 379.9C520.7 378.7 520.9 377.3 521.0 376.0C521.1 374.7 521.1 373.3 520.8 372.1C520.6 370.8 520.0 369.6 519.4 368.4C518.9 367.2 518.3 366.0 517.6 364.8C517.0 363.7 516.3 362.5 515.6 361.4C514.9 360.3 514.2 359.2 513.4 358.1C512.7 357.0 512.2 355.8 511.4 354.7C510.6 353.7 509.6 352.7 508.6 351.9C507.6 351.1 506.4 350.4 505.2 349.9C504.0 349.4 502.7 349.2 501.4 349.0C500.1 348.9 498.7 349.0 497.4 349.1C496.1 349.3 494.8 349.7 493.6 350.0C492.3 350.3 491.0 350.7 489.7 350.9C488.4 351.0 487.1 351.0 485.7 351.0C484.4 351.0 483.1 351.0 481.8 350.8C480.5 350.6 479.2 350.2 477.9 349.9C476.7 349.6 475.4 349.3 474.1 348.9C472.8 348.6 471.5 348.2 470.3 347.8C469.1 347.3 467.8 346.9 466.6 346.3C465.4 345.7 464.3 345.0 463.2 344.3C462.1 343.6 460.9 343.0 459.8 342.2C458.8 341.4 457.7 340.6 456.8 339.7C455.8 338.8 454.9 337.9 453.9 336.9C453.0 336.0 452.0 335.1 451.2 334.1C450.3 333.1 449.5 332.1 448.8 331.0C448.0 329.9 447.4 328.7 446.7 327.6C446.1 326.4 445.5 325.2 445.0 324.0C444.5 322.8 444.0 321.6 443.5 320.3C443.0 319.1 442.6 317.9 442.0 316.7C441.5 315.5 441.0 314.2 440.2 313.2C439.4 312.2 438.3 311.3 437.2 310.6C436.1 309.9 434.9 309.3 433.6 308.9C432.4 308.4 431.1 308.2 429.8 308.0C428.5 307.9 427.2 308.0 425.9 308.0C424.5 308.0 423.2 308.0 421.9 308.0C420.6 308.0 419.2 307.9 417.9 308.0C416.6 308.1 415.3 308.1 414.0 308.4ZM467.5 416.2A45 45 0 1 0 377.5 416.2A45 45 0 1 0 467.5 416.2Z"/></g></mask>
							</defs>
							<circle class="hm-glow" cx="422.5" cy="416.2" r="175" fill="url(#hmGlow)" opacity="0"/>
							<rect width="1100" height="889" fill="url(#hmBody)" mask="url(#hmGearMask)"/>
							<circle cx="422.5" cy="416.2" r="50.5" fill="none" stroke="url(#hmRing)" stroke-width="21"/>
						</svg>
						<span class="hm-pulse" aria-hidden="true"></span>
						<img class="hm-hand" src="images/hero/hand.webp" width="1100" height="889" alt="Robotic hand gripping the gear and turning it" decoding="async">
						<div class="hm-sparks" aria-hidden="true"></div>
					</div>
					<div class="hm-chip hm-c0" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/></svg><b>Code</b></div>
					<div class="hm-chip hm-c1" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h3l2.6 12.2a1.5 1.5 0 0 0 1.5 1.2h8.1a1.5 1.5 0 0 0 1.5-1.1L20.5 8H6"/></svg><b>Commerce</b></div>
					<div class="hm-chip hm-c2" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7zM18 13l-1.5-7.5L2 2l3.5 14.5L13 18zM2 2l7.6 7.6"/><circle cx="11" cy="11" r="2"/></svg><b>Craft</b></div>
				</div></div>
			</div>
		</div>
	</div>
</section><section class="stats-strip"><div class="auto-container"><div class="stats-grid">
	<div class="stat"><b>7</b><span>Projects in our portfolio</span></div>
	<div class="stat"><b>6</b><span>Products of our own</span></div>
	<div class="stat"><b>3</b><span>Countries served</span></div>
	<div class="stat"><b>2017</b><span>Year founded</span></div>
</div></div></section><section id="about" class="about-section-app-4">
	<div class="auto-container"><div class="row">
		<div class="content-column col-xl-6 col-lg-7 col-md-12 col-sm-12 wow fadeInRight" data-wow-delay="600ms"><div class="inner-column">
			<div class="sec-title"><div class="eyebrow">Who we are</div><h2 class="text-white mt-title">One team for software, apps and cloud</h2></div>
			<div class="content-box">
				<div class="about-block-four ts-blt" data-ts="0"><i class="icon flaticon-business-018-startup"></i><h3 class="title">Custom software and web</h3><div class="text">Web applications and enterprise systems built around how your business works.</div></div>
				<div class="about-block-four ts-blt" data-ts="1"><i class="icon flaticon-business-038-telephone"></i><h3 class="title">Mobile apps for iOS and Android</h3><div class="text">Native and cross-platform apps your customers can install and use every day.</div></div>
				<div class="about-block-four ts-blt" data-ts="2"><i class="icon flaticon-business-027-world"></i><h3 class="title">Cloud solutions</h3><div class="text">Scalable infrastructure and smooth migration, so your product grows with your business.</div></div>
			</div>
		</div></div>
		<div class="image-column offset-xl-1 col-xl-5 col-lg-5 col-md-12 col-sm-12"><div class="ts-stack" id="tsStack" aria-hidden="true">
			<div class="ts-layer l1" data-ts="0"><div class="ts-card"><span class="ts-tag">01 &middot; Software</span><div class="ts-vis"><div class="ts-code"><div class="ts-dots"><i></i><i></i><i></i></div><span class="ts-ln a"></span><span class="ts-ln b"></span><span class="ts-ln c"></span><span class="ts-ln d"></span><span class="ts-cur"></span></div></div></div></div>
			<div class="ts-link"><span></span><i></i></div>
			<div class="ts-layer l2" data-ts="1"><div class="ts-card"><span class="ts-tag">02 &middot; Apps</span><div class="ts-vis"><div class="ts-phone"><div class="ts-tiles"><i></i><i></i><i></i><i></i></div></div><div class="ts-bars"><i></i><i></i><i></i><i></i><i></i></div></div></div></div>
			<div class="ts-link k2"><span></span><i></i></div>
			<div class="ts-layer l3" data-ts="2"><div class="ts-card"><span class="ts-tag">03 &middot; Cloud</span><div class="ts-vis"><div class="ts-cloud"><svg viewBox="0 0 112 80"><path d="M30 66a18 18 0 0 1 2-36 24 24 0 0 1 46-4 20 20 0 0 1 4 40z" fill="rgba(255,255,255,.14)" stroke="#fff" stroke-width="2.5" stroke-linejoin="round"/><g class="ts-up" fill="none" stroke="#49FBDF" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M56 58V36M46 45l10-10 10 10"/></g></svg></div><div class="ts-rack"><b><i></i></b><b><i></i></b><b><i></i></b></div></div></div></div>
		</div></div>
	</div></div>
</section><section class="about-section-app-4 pt-0">
	<div class="auto-container"><div class="row">
		<div class="content-column col-xl-6 col-lg-7 col-md-12 col-sm-12 order-2 wow fadeInRight" data-wow-delay="600ms"><div class="inner-column">
			<div class="sec-title"><div class="eyebrow">Srinagar, Kashmir &middot; Serving the USA, Saudi Arabia and Oman</div><h2 class="text-white mt-title">Your idea, delivered by one team</h2>
			<div class="text text-white">A.T International is a digital solutions company. We work with businesses in the USA, Saudi Arabia and Oman to plan, design, build and grow their digital products.</div></div>
			<div class="content-box"><ul class="list-style-three">
				<li>Websites designed to turn visitors into customers</li>
				<li>Data-driven digital marketing to grow your online presence</li>
				<li>Technology guidance to streamline your operations</li>
			</ul></div>
			<div class="btm-box"><a href="#enquiry" class="theme-btn btn-style-one btn-style-chnage"><span class="btn-title">Get a Quote</span></a></div>
		</div></div>
		<div class="image-column tl-col col-xl-6 col-lg-5 col-md-12 col-sm-12"><div class="tl" id="tlPath"><div class="tl-rail"><div class="tl-fill"></div></div><div class="tl-step"><div class="tl-node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle class="bulb-glow" cx="12" cy="9.5" r="8" stroke="#49FBDF" stroke-width="1" opacity=".3"/><path d="M12 3a6 6 0 0 0-3.5 10.9V17h7v-3.9A6 6 0 0 0 12 3z"/><path d="M9.5 20.5h5M10 18.5h4"/></svg></div><div class="tl-body"><div class="tl-num">Step 01</div><h3>Idea</h3><p>Tell us what you need. We listen first.</p></div></div><div class="tl-step"><div class="tl-node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g class="pen-wob"><path d="M4 20l1-4L16 5a2.1 2.1 0 0 1 3 3L8 19l-4 1z"/><path d="M14.5 6.5l3 3"/></g></svg></div><div class="tl-body"><div class="tl-num">Step 02</div><h3>Design</h3><p>We plan the product and design it with you.</p></div></div><div class="tl-step"><div class="tl-node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g class="gear-spin"><circle cx="12" cy="12" r="3.6"/><circle cx="12" cy="12" r="6.8"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M18.7 5.3l-2.1 2.1M7.4 16.6l-2.1 2.1"/></g></svg></div><div class="tl-body"><div class="tl-num">Step 03</div><h3>Build</h3><p>We code, test and refine until it works.</p></div></div><div class="tl-step"><div class="tl-node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g class="rocket"><path d="M12 2.5c3.2 2.2 5 5.8 5 9.5l-2 3.2H9L7 12c0-3.7 1.8-7.3 5-9.5z"/><circle cx="12" cy="9.5" r="1.6"/><path d="M7 12.5L4 16l3 1M17 12.5l3 3.5-3 1"/><path class="flame" d="M10.4 17.4L12 22l1.6-4.6z" fill="#49FBDF" stroke="#49FBDF"/></g></svg></div><div class="tl-body"><div class="tl-num">Step 04</div><h3>Launch</h3><p>It goes live, and we stay for support.</p></div></div></div></div>
	</div></div>
</section><section id="services" class="countries-section-4">
	<div class="outer-box pt-0"><div class="auto-container">
		<div class="sec-title text-center light"><div class="eyebrow">What we do</div><h2>Our Services</h2>
		<div class="text text-white">Everything you need to take an idea online, from the first design to the cloud it runs on.</div></div>
		<div class="row">
<div class="country-block-three col-lg-6 col-md-6 col-sm-12"><div class="inner-box"><div class="content">
<div class="flag"><a href="/software-development/" aria-hidden="true" tabindex="-1"><i class="icon flaticon-business-062-diagram"></i></a></div>
<h3 class="title"><a href="/software-development/">Software Development</a></h3><div class="text">Custom web applications and enterprise systems built around how your business works.</div></div></div></div><div class="country-block-three col-lg-6 col-md-6 col-sm-12"><div class="inner-box"><div class="content">
<div class="flag"><a href="#enquiry" aria-hidden="true" tabindex="-1"><i class="icon flaticon-business-038-telephone"></i></a></div>
<h3 class="title"><a href="#enquiry">Mobile App Development</a> <span class="on-request">On request</span></h3><div class="text">Native and cross-platform apps for iOS and Android.</div></div></div></div><div class="country-block-three col-lg-6 col-md-6 col-sm-12"><div class="inner-box"><div class="content">
<div class="flag"><a href="/digital-marketing/" aria-hidden="true" tabindex="-1"><i class="icon flaticon-business-032-megaphone"></i></a></div>
<h3 class="title"><a href="/digital-marketing/">Digital Marketing</a></h3><div class="text">Data-driven strategies to grow your online presence and engagement.</div></div></div></div><div class="country-block-three col-lg-6 col-md-6 col-sm-12"><div class="inner-box"><div class="content">
<div class="flag"><a href="#enquiry" aria-hidden="true" tabindex="-1"><i class="icon flaticon-business-016-world"></i></a></div>
<h3 class="title"><a href="#enquiry">Cloud Solutions</a> <span class="on-request">On request</span></h3><div class="text">Scalable infrastructure and migration for AWS, Azure and Google Cloud.</div></div></div></div><div class="country-block-three col-lg-6 col-md-6 col-sm-12"><div class="inner-box"><div class="content">
<div class="flag"><a href="/web-design/" aria-hidden="true" tabindex="-1"><i class="icon flaticon-business-026-pencil"></i></a></div>
<h3 class="title"><a href="/web-design/">Web Design</a></h3><div class="text">Responsive websites designed to turn visitors into customers.</div></div></div></div><div class="country-block-three col-lg-6 col-md-6 col-sm-12"><div class="inner-box"><div class="content">
<div class="flag"><a href="#enquiry" aria-hidden="true" tabindex="-1"><i class="icon flaticon-business-036-idea"></i></a></div>
<h3 class="title"><a href="#enquiry">IT Consulting</a></h3><div class="text">Technology guidance to support your decisions and streamline operations.</div></div></div></div>
		</div>
	</div></div>
</section><section id="portfolio" class="countries-section-4 portfolio-section">
	<div class="outer-box pt-0"><div class="auto-container">
		<div class="sec-title text-center light"><div class="eyebrow">Our Work</div><h2>Our products</h2>
		<div class="text text-white">A selection of products we have designed, built and launched.</div></div>
		<div class="row"><div class="col-lg-4 col-md-6 col-sm-12"><a class="port-card" href="https://digitalfinds.live/" target="_blank" rel="noopener">
<div class="port-thumb"><img src="images/portfolio/digitalfinds.jpg" alt="Screenshot of the DigitalFinds Store website" loading="lazy"></div>
<div class="port-body"><div class="port-tag">Digital products store</div><h3 class="port-title">DigitalFinds Store</h3><div class="port-desc">Printable planner templates with instant PDF download</div><div class="port-link">View project <i class="fa fa-arrow-right"></i></div></div></a></div><div class="col-lg-4 col-md-6 col-sm-12"><a class="port-card" href="https://digitalfinds.website/" target="_blank" rel="noopener">
<div class="port-thumb"><img src="images/portfolio/digitalfinds2.jpg" alt="Screenshot of the DigitalFinds Guide website" loading="lazy"></div>
<div class="port-body"><div class="port-tag">Content &amp; affiliate</div><h3 class="port-title">DigitalFinds Guide</h3><div class="port-desc">Reviewed courses, exam prep, tools and books</div><div class="port-link">View project <i class="fa fa-arrow-right"></i></div></div></a></div><div class="col-lg-4 col-md-6 col-sm-12"><a class="port-card" href="https://shopyfair.in/" target="_blank" rel="noopener">
<div class="port-thumb"><img src="images/portfolio/shopyfair.jpg" alt="Screenshot of the ShopyFair website" loading="lazy"></div>
<div class="port-body"><div class="port-tag">E-commerce</div><h3 class="port-title">ShopyFair</h3><div class="port-desc">Cash-on-delivery store for Islamic essentials</div><div class="port-link">View project <i class="fa fa-arrow-right"></i></div></div></a></div><div class="col-lg-4 col-md-6 col-sm-12"><a class="port-card" href="https://shopyfair.co.in/" target="_blank" rel="noopener">
<div class="port-thumb"><img src="images/portfolio/shopyfair-foods.jpg" alt="Screenshot of the ShopyFair Foods website" loading="lazy"></div>
<div class="port-body"><div class="port-tag">E-commerce</div><h3 class="port-title">ShopyFair Foods</h3><div class="port-desc">Honey, saffron, spices and dry fruits</div><div class="port-link">View project <i class="fa fa-arrow-right"></i></div></div></a></div><div class="col-lg-4 col-md-6 col-sm-12"><a class="port-card" href="https://hiringbot.online/" target="_blank" rel="noopener">
<div class="port-thumb"><img src="images/portfolio/hiringbot-city.jpg" alt="A hand holding a laptop showing the HiringBot website over a city skyline" loading="lazy"></div>
<div class="port-body"><div class="port-tag">AI SaaS</div><h3 class="port-title">HiringBot</h3><div class="port-desc">AI-powered resume and job-application tool</div><div class="port-link">View project <i class="fa fa-arrow-right"></i></div></div></a></div><div class="col-lg-4 col-md-6 col-sm-12"><a class="port-card" href="https://mulchsoilgravel.online/" target="_blank" rel="noopener">
<div class="port-thumb"><img src="images/portfolio/mulchsoilgravel.jpg" alt="Mulch, Soil and Gravel Calculator website shown on a tablet" loading="lazy"></div>
<div class="port-body"><div class="port-tag">Web tool</div><h3 class="port-title">Mulch &amp; Soil Calculator</h3><div class="port-desc">Calculate how much mulch, soil or gravel your project needs</div><div class="port-link">View project <i class="fa fa-arrow-right"></i></div></div></a></div></div>
		<div class="sec-title text-center light port-client-title"><div class="eyebrow">For clients</div><h2>Client work</h2></div>
		<div class="row"><div class="col-lg-4 offset-lg-4 col-md-6 offset-md-3 col-sm-12"><a class="port-card" href="https://www.smdsummit2026.in/" target="_blank" rel="noopener">
<div class="port-thumb"><img src="images/portfolio/smd-summit.jpg" alt="Screenshot of the SMD Summit 2026 website" loading="lazy"></div>
<div class="port-body"><div class="port-tag">Event website</div><h3 class="port-title">SMD Summit 2026</h3><div class="port-desc">Sustainable Mountain Development Summit, Srinagar</div><div class="port-link">View project <i class="fa fa-arrow-right"></i></div></div></a></div>
		</div>
	</div></div>
</section><?php if ($at_has_testimonials) { ?><section id="clients" class="countries-section-4 clients-section">
	<div class="outer-box pt-0"><div class="auto-container">
		<div class="sec-title text-center light"><div class="eyebrow">Clients</div><h2>What Our Clients Say</h2></div>
		<div class="row">
<?php at_render_testimonials([], 6); ?>
		</div>
		<div class="text-center fb-cta"><a href="feedback.html">Worked with us? Share your feedback <i class="fa fa-arrow-right"></i></a></div>
	</div></div>
</section><?php } ?><section id="faq" class="faq-section-app-4 pt-0">
	<div class="auto-container">
		<div class="sec-title-app text-center mb-60"><h2 class="text-white">Frequently Asked <br> Questions</h2></div>
		<div class="row justify-content-center"><div class="faq-column col-lg-8 col-md-12 col-sm-12">
			<ul class="accordion-box-app accordion-box-app-4 wow fadeInRight">
<li class="accordion block active-block"><div class="acc-btn border-0 active">What services does A.T International offer?<div class="icon fa fa-plus"></div></div><div class="acc-content current"><div class="content"><div class="text">Software development, mobile app development, digital marketing, cloud solutions, web design and IT consulting.</div></div></div></li><li class="accordion block"><div class="acc-btn border-0">Where are you based, and who do you work with?<div class="icon fa fa-plus"></div></div><div class="acc-content"><div class="content"><div class="text">We are based in Srinagar, Kashmir, India, and work with companies in the USA, Saudi Arabia and Oman.</div></div></div></li><li class="accordion block"><div class="acc-btn border-0">Do you build apps for both iOS and Android?<div class="icon fa fa-plus"></div></div><div class="acc-content"><div class="content"><div class="text">Yes, on request. We build native and cross-platform mobile apps for iOS and Android.</div></div></div></li><li class="accordion block"><div class="acc-btn border-0">How do I get started?<div class="icon fa fa-plus"></div></div><div class="acc-content"><div class="content"><div class="text">Request a free consultation using the form below, or call +91 60055 61058. Tell us about your idea and we will get back to you.</div></div></div></li>
			</ul>
		</div></div>
	</div>
</section><section id="enquiry" class="enq-section">
	<div class="auto-container"><div class="enq-card"><div class="row">
		<div class="col-lg-5 col-md-12 enq-info-col">
			<div class="eyebrow">Get in touch</div>
			<h2>Ready to Transform Your Business?</h2>
			<p>Tell us about your project and ask for a free consultation.</p>
			<ul class="enq-lines">
				<li><i class="fa fa-phone"></i><a href="tel:+916005561058">+91 60055 61058</a></li>
				<li><i class="fa fa-envelope"></i><a href="mailto:info@atinternational.online">info@atinternational.online</a></li>
				<li><i class="fa fa-map-marker-alt"></i><span>Srinagar, Kashmir, India</span></li>
			</ul>
		</div>
		<div class="col-lg-7 col-md-12">
			<form id="contact-form" class="enq-form" method="post" action="contact.php" novalidate>
				<div class="row">
					<div class="col-md-6"><label for="cf-name">Name</label><input id="cf-name" name="name" type="text" required autocomplete="name"></div>
					<div class="col-md-6"><label for="cf-email">Email</label><input id="cf-email" name="email" type="email" required autocomplete="email"></div>
					<div class="col-12"><label for="cf-phone">Phone (optional)</label><input id="cf-phone" name="phone" type="tel" autocomplete="tel"></div>
					<div class="col-12"><label for="cf-msg">How can we help?</label><textarea id="cf-msg" name="message" rows="4" required></textarea></div>
					<div class="col-12 hp"><label for="cf-web">Leave this empty</label><input id="cf-web" name="website" type="text" tabindex="-1" autocomplete="off"></div>
					<div class="col-12"><button type="submit" class="theme-btn btn-style-one"><span class="btn-title">Get Free Consultation</span></button><div id="cf-status" class="cf-status" role="status" aria-live="polite"></div><p class="enq-consent">By sending this form you agree to our <a href="privacy-policy.html">Privacy Policy</a>.</p></div>
				</div>
			</form>
		</div>
	</div></div></div>
</section>

	<footer class="main-footer-app-4">
		<div class="widgets-section"><div class="auto-container"><div class="row">
			<div class="footer-column col-xl-4 col-lg-12 col-md-6 col-sm-12"><div class="footer-widget about-widget">
				<div class="logo"><a href="#home"><img src="images/at-logo-white.png" alt="A.T International"></a></div>
				<div class="text">Innovating digital solutions for your business. Software, mobile apps, cloud, web design and digital marketing from Srinagar, Kashmir.</div>
			</div></div>
			<div class="footer-column col-xl-2 col-lg-4 col-md-6 col-sm-12"><div class="footer-widget"><h3 class="widget-title">Company</h3>
				<ul class="user-links"><li><a href="/about/">About Us</a></li><?php if ($at_has_testimonials) { ?><li><a href="#clients">Clients</a></li><?php } ?><li><a href="#faq">FAQ</a></li><li><a href="feedback.html">Share Feedback</a></li><li><a href="#enquiry">Contact</a></li><li><a href="privacy-policy.html">Privacy Policy</a></li></ul>
			</div></div>
			<div class="footer-column col-xl-3 col-lg-4 col-md-6 col-sm-12"><div class="footer-widget"><h3 class="widget-title">Services</h3>
				<ul class="user-links"><li><a href="#services">Software Development</a></li><li><a href="#services">Mobile App Development</a></li><li><a href="#services">Digital Marketing</a></li><li><a href="#services">Cloud Solutions</a></li><li><a href="#services">Web Design</a></li><li><a href="#services">IT Consulting</a></li></ul>
			</div></div>
			<div class="footer-column col-xl-3 col-lg-4 col-md-6 col-sm-12"><div class="footer-widget contact-widget-app-4"><h3 class="widget-title">Contact</h3><div class="widget-content">
				<div class="text">Srinagar, Kashmir, India</div>
				<ul class="contact-info">
					<li><i class="fa fa-envelope"></i> <a href="mailto:info@atinternational.online">info@atinternational.online</a><br></li>
					<li><i class="fa fa-phone-square"></i> <a href="tel:+916005561058">+91 60055 61058</a><br></li>
				</ul>
			</div></div></div>
		</div></div></div>
		<div class="footer-bottom"><div class="auto-container"><div class="inner-container" style="background: #12093F;">
			<div class="copyright-text text-white">&copy; 2026 A.T International. All rights reserved. <span class="legal-sep">|</span> <a class="legal-link" href="privacy-policy.html">Privacy Policy</a></div>
		</div></div></div>
	</footer>

</div><!-- End Page Wrapper -->

<div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>

<script src="js/jquery.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.fancybox.js"></script>
<script src="js/jquery-ui.js"></script>
<script src="js/wow.js"></script>
<script src="js/appear.js"></script>
<script src="js/mixitup.js"></script>
<script src="js/bxslider.js"></script>
<script src="js/select2.min.js"></script>
<script src="js/swiper.min.js"></script>
<script src="js/owl.js"></script>
<script src="js/script.js"></script>
<script src="js/vendor/gsap.min.js"></script>
<script src="js/vendor/SplitText.min.js"></script>
<script src="js/hero-motion.js"></script>
<script src="js/sections-motion.js"></script>
<script src="js/chatbot.js" defer></script>
<script>
(function(){
  var f=document.getElementById('contact-form'),s=document.getElementById('cf-status');
  if(!f)return;
  f.addEventListener('submit',function(e){
    e.preventDefault();
    var n=f.name.value.trim(),m=f.email.value.trim(),t=f.message.value.trim();
    if(!n||!/^\S+@\S+\.\S+$/.test(m)||!t){s.textContent='Please enter your name, a valid email and a message.';s.className='cf-status err';return;}
    s.textContent='Sending...';s.className='cf-status';
    fetch('contact.php',{method:'POST',body:new FormData(f)}).then(function(r){return r.json();}).then(function(j){
      if(j&&j.ok){s.textContent='Thank you. We have received your message and will get back to you soon.';s.className='cf-status ok';f.reset();}
      else throw new Error();
    }).catch(function(){s.textContent='The message could not be sent. Please email info@atinternational.online or call +91 60055 61058.';s.className='cf-status err';});
  });
})();
</script>
</body>
</html>