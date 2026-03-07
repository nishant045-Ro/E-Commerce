<?php
// Hero Banner Image Generator
$width = intval($_GET['w'] ?? 1200);
$height = intval($_GET['h'] ?? 500);
$title = $_GET['title'] ?? 'Summer Sale';
$subtitle = $_GET['subtitle'] ?? 'Up to 50% OFF';
$gradient1 = $_GET['g1'] ?? '667eea';
$gradient2 = $_GET['g2'] ?? '764ba2';

// Validate values
$width = max(300, min(2000, $width));
$height = max(150, min(1000, $height));

// Create SVG
$svg = "<?xml version='1.0' encoding='UTF-8'?>";
$svg .= "<svg width='$width' height='$height' xmlns='http://www.w3.org/2000/svg'>";

// Gradient definitions
$svg .= "<defs>";
$svg .= "<linearGradient id='heroGrad' x1='0%' y1='0%' x2='100%' y2='100%'>";
$svg .= "<stop offset='0%' style='stop-color:#$gradient1;stop-opacity:1' />";
$svg .= "<stop offset='100%' style='stop-color:#$gradient2;stop-opacity:1' />";
$svg .= "</linearGradient>";

// Add pattern
$svg .= "<pattern id='pattern' x='0' y='0' width='100' height='100' patternUnits='userSpaceOnUse'>";
$svg .= "<circle cx='50' cy='50' r='40' fill='rgba(255,255,255,0.1)' />";
$svg .= "</pattern>";
$svg .= "</defs>";

// Background
$svg .= "<rect width='$width' height='$height' fill='url(#heroGrad)'/>";
$svg .= "<rect width='$width' height='$height' fill='url(#pattern)'/>";

// Decorative shapes
$svg .= "<circle cx='" . ($width * 0.1) . "' cy='" . ($height * 0.2) . "' r='80' fill='rgba(255,255,255,0.15)'/>";
$svg .= "<circle cx='" . ($width * 0.9) . "' cy='" . ($height * 0.8) . "' r='120' fill='rgba(255,255,255,0.1)'/>";
$svg .= "<rect x='" . ($width * 0.7) . "' y='" . ($height * 0.1) . "' width='150' height='150' rx='20' fill='rgba(255,255,255,0.08)'/>";

// Title
$titleSize = max(32, $height * 0.3);
$svg .= "<text x='" . ($width * 0.5) . "' y='" . ($height * 0.4) . "' font-family='Arial, sans-serif' font-size='$titleSize' fill='white' text-anchor='middle' font-weight='bold'>$title</text>";

// Subtitle
$subtitleSize = max(16, $height * 0.15);
$svg .= "<text x='" . ($width * 0.5) . "' y='" . ($height * 0.62) . "' font-family='Arial, sans-serif' font-size='$subtitleSize' fill='rgba(255,255,255,0.9)' text-anchor='middle' font-weight='600'>$subtitle</text>";

// CTA Button
$btnWidth = 200;
$btnHeight = 50;
$btnX = ($width - $btnWidth) / 2;
$btnY = $height * 0.75;
$svg .= "<rect x='$btnX' y='$btnY' width='$btnWidth' height='$btnHeight' rx='8' fill='white' opacity='0.95'/>";
$svg .= "<text x='" . ($width * 0.5) . "' y='" . ($btnY + $btnHeight/2 + 8) . "' font-family='Arial, sans-serif' font-size='16' fill='#$gradient1' text-anchor='middle' font-weight='bold'>Shop Now</text>";

$svg .= "</svg>";

header('Content-Type: image/svg+xml');
echo $svg;
?>
