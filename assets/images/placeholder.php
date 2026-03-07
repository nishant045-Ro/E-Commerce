<?php
// SVG Placeholder Image Generator
$width = intval($_GET['w'] ?? 300);
$height = intval($_GET['h'] ?? 300);
$text = substr($_GET['text'] ?? 'Product', 0, 50);
$color = $_GET['color'] ?? '667eea';
$icon = $_GET['icon'] ?? 'box';

// Validate values
$width = max(50, min(1000, $width));
$height = max(50, min(1000, $height));

// Create SVG
$svg = "<?xml version='1.0' encoding='UTF-8'?>";
$svg .= "<svg width='$width' height='$height' xmlns='http://www.w3.org/2000/svg'>";

// Gradient background
$svg .= "<defs>";
$svg .= "<linearGradient id='grad' x1='0%' y1='0%' x2='100%' y2='100%'>";
$svg .= "<stop offset='0%' style='stop-color:#$color;stop-opacity:1' />";
$svg .= "<stop offset='100%' style='stop-color:#" . substr($color, 0, 3) . substr($color, 2) . ";stop-opacity:1' />";
$svg .= "</linearGradient>";
$svg .= "</defs>";

// Background rectangle
$svg .= "<rect width='$width' height='$height' fill='url(#grad)'/>";

// Add icon
$iconSize = min($width, $height) * 0.4;
$iconX = ($width - $iconSize) / 2;
$iconY = ($height - $iconSize) / 2 - $iconSize * 0.2;

switch($icon) {
    case 'laptop':
        $svg .= "<path d='M$iconX $iconY h$iconSize v" . ($iconSize * 0.7) . " h-$iconSize Z' stroke='white' stroke-width='3' fill='none'/>";
        $svg .= "<line x1='$iconX' y1='" . ($iconY + $iconSize * 0.9) . "' x2='" . ($iconX + $iconSize) . "' y2='" . ($iconY + $iconSize * 0.9) . "' stroke='white' stroke-width='2'/>";
        break;
    case 'phone':
        $svg .= "<rect x='$iconX' y='$iconY' width='" . ($iconSize * 0.6) . "' height='$iconSize' rx='8' stroke='white' stroke-width='3' fill='none'/>";
        $svg .= "<circle cx='" . ($iconX + $iconSize * 0.3) . "' cy='" . ($iconY + $iconSize * 0.9) . "' r='4' fill='white'/>";
        break;
    case 'camera':
        $svg .= "<circle cx='" . ($iconX + $iconSize/2) . "' cy='" . ($iconY + $iconSize/2) . "' r='" . ($iconSize*0.3) . "' stroke='white' stroke-width='3' fill='none'/>";
        $svg .= "<rect x='$iconX' y='$iconY' width='$iconSize' height='$iconSize' rx='8' stroke='white' stroke-width='3' fill='none'/>";
        break;
    case 'headphones':
        $svg .= "<path d='M" . ($iconX + $iconSize*0.3) . " " . ($iconY + $iconSize*0.5) . " q0,-30 20,-30 q20,0 20,30 m-40,0 h10 m30,0 h10' stroke='white' stroke-width='3' fill='none'/>";
        break;
    case 'shopping-bag':
        $svg .= "<rect x='" . ($iconX + $iconSize*0.2) . "' y='" . ($iconY + $iconSize*0.3) . "' width='" . ($iconSize*0.6) . "' height='" . ($iconSize*0.6) . "' stroke='white' stroke-width='3' fill='none'/>";
        $svg .= "<line x1='" . ($iconX + $iconSize*0.35) . "' y1='" . ($iconY + $iconSize*0.3) . "' x2='" . ($iconX + $iconSize*0.35) . "' y2='" . ($iconY + $iconSize*0.15) . "' stroke='white' stroke-width='3'/>";
        $svg .= "<line x1='" . ($iconX + $iconSize*0.65) . "' y1='" . ($iconY + $iconSize*0.3) . "' x2='" . ($iconX + $iconSize*0.65) . "' y2='" . ($iconY + $iconSize*0.15) . "' stroke='white' stroke-width='3'/>";
        break;
    case 'gift':
        $svg .= "<rect x='" . ($iconX + $iconSize*0.1) . "' y='" . ($iconY + $iconSize*0.3) . "' width='" . ($iconSize*0.8) . "' height='" . ($iconSize*0.6) . "' stroke='white' stroke-width='3' fill='none'/>";
        $svg .= "<line x1='" . ($iconX + $iconSize*0.5) . "' y1='" . ($iconY + $iconSize*0.2) . "' x2='" . ($iconX + $iconSize*0.5) . "' y2='" . ($iconY + $iconSize*0.9) . "' stroke='white' stroke-width='3'/>";
        break;
    default: // box
        $svg .= "<rect x='$iconX' y='$iconY' width='$iconSize' height='$iconSize' stroke='white' stroke-width='3' fill='none'/>";
        break;
}

// Add text
$textY = $iconY + $iconSize + ($height - $iconY - $iconSize) / 2;
$svg .= "<text x='" . ($width/2) . "' y='$textY' font-family='Arial, sans-serif' font-size='" . ($height/12) . "' fill='white' text-anchor='middle' font-weight='bold'>$text</text>";

$svg .= "</svg>";

header('Content-Type: image/svg+xml');
echo $svg;
?>
