<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<!-- Header -->
<header class="header">
    <div class="container">
        <div class="nav-brand">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/Logo.png" alt="Logo">
        </div>
        
        <nav class="nav-menu">
            <a href="#home">Home</a>
            <a href="#about">About Us</a>
            <a href="#services">Our Services</a>
            <a href="#pricing">Pricing</a>
            <a href="#faq">FAQ</a>
            <a href="#contact">Contact</a>
        </nav>
        
        <button class="contact-btn">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/Contact-icon.png" alt="Contact" width="16" height="16">
            Contact Us
        </button>
        <button class="hamburger" onclick="toggleSidebar()">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/Menu.png" alt="Menu">
        </button>
    </div>
</header>

<!-- Mobile Sidebar -->
<div class="sidebar" id="sidebar">
    <button class="close-btn" onclick="toggleSidebar()">
        <i class="fas fa-times"></i>
    </button>
    <div class="sidebar-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/Logo.png" alt="Logo">
    </div>
    <nav class="sidebar-nav">
        <a href="#home"><img src="<?php echo get_template_directory_uri(); ?>/assets/Home.png" alt="Home"> Home</a>
        <a href="#about"><img src="<?php echo get_template_directory_uri(); ?>/assets/AboutUs.png" alt="About"> About Us</a>
        <a href="#services"><img src="<?php echo get_template_directory_uri(); ?>/assets/Our Services.png" alt="Services"> Our Services</a>
        <a href="#pricing"><img src="<?php echo get_template_directory_uri(); ?>/assets/Pricing.png" alt="Pricing"> Pricing</a>
        <a href="#faq"><img src="<?php echo get_template_directory_uri(); ?>/assets/FAQ.png" alt="FAQ"> FAQ</a>
        <a href="#contact"><img src="<?php echo get_template_directory_uri(); ?>/assets/Contact.png" alt="Contact"> Contact</a>
    </nav>
    <button class="sidebar-contact-btn">Contact Us</button>
</div>