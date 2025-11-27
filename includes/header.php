<?php
/**
 * Header Include File - PHP Fundamentals Demo
 * This file demonstrates PHP includes and dynamic content generation
 */

// Include configuration file
require_once 'php/config.php';
?>
<!DOCTYPE html>
<html lang="pt">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <!-- Dynamic Title using PHP variables -->
    <title><?php echo SITE_NAME; ?> - <?php echo SITE_TAGLINE; ?></title>
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/base.css" />
    <link rel="stylesheet" href="assets/css/header.css" />
    <link rel="stylesheet" href="assets/css/hero.css" />
    <link rel="stylesheet" href="assets/css/features.css" />
    <link rel="stylesheet" href="assets/css/video.css" />
    <link rel="stylesheet" href="assets/css/pricing.css" />
    <link rel="stylesheet" href="assets/css/responsive.css" />
  </head>
  <body>
    <!-- Header com Navegação Fixa -->
    <header id="header">
      <img
        id="header-img"
        src="assets/images/techwatch-logo.svg"
        alt="Logo <?php echo SITE_NAME; ?>"
      />
      <nav id="nav-bar">
        <?php
        // PHP Loop - Generate navigation menu dynamically
        $nav_links = ['#features', '#how-it-works', '#pricing'];
        
        for ($i = 0; $i < count($navigation_menu); $i++) {
            echo '<a href="' . $nav_links[$i] . '" class="nav-link">' . $navigation_menu[$i] . '</a>';
        }
        ?>
      </nav>
    </header>
