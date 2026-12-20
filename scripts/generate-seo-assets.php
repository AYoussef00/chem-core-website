<?php

$root = dirname(__DIR__);
$images = $root . '/public/images';
@mkdir($images, 0755, true);
@mkdir($images . '/products', 0755, true);

function hex(ImagickPixel|string $c): ImagickPixel
{
    return $c instanceof ImagickPixel ? $c : new ImagickPixel($c);
}

function brandCanvas(int $w, int $h, string $from = '#082824', string $to = '#16574d'): Imagick
{
    $img = new Imagick();
    $img->newPseudoImage($w, $h, "gradient:{$from}-{$to}");
    $img->setImageFormat('jpeg');
    $img->setImageCompressionQuality(86);

    $glow = new Imagick();
    $glow->newImage($w, $h, new ImagickPixel('transparent'));
    $draw = new ImagickDraw();
    $draw->setFillColor(new ImagickPixel('rgba(196,163,90,0.22)'));
    $draw->circle($w * 0.82, $h * 0.18, $w * 0.82, $h * 0.18 + min($w, $h) * 0.28);
    $glow->drawImage($draw);
    $img->compositeImage($glow, Imagick::COMPOSITE_OVER, 0, 0);

    return $img;
}

function drawMark(Imagick $img, float $cx, float $cy, float $size): void
{
    $draw = new ImagickDraw();
    $draw->setFillColor(new ImagickPixel('#c4a35a'));
    $draw->setStrokeColor(new ImagickPixel('#f0d48a'));
    $draw->setStrokeWidth(max(2, $size * 0.04));

    $points = [];
    for ($i = 0; $i < 6; $i++) {
        $a = deg2rad(-90 + $i * 60);
        $points[] = ['x' => $cx + cos($a) * $size, 'y' => $cy + sin($a) * $size];
    }
    $draw->polygon($points);
    $img->drawImage($draw);

    $inner = new ImagickDraw();
    $inner->setFillColor(new ImagickPixel('#0e3d36'));
    $inner->circle($cx, $cy, $cx, $cy + $size * 0.38);
    $img->drawImage($inner);

    $drop = new ImagickDraw();
    $drop->setFillColor(new ImagickPixel('#c4a35a'));
    $drop->circle($cx, $cy + $size * 0.04, $cx, $cy + $size * 0.28);
    $img->drawImage($drop);
}

// Logo
$logo = new Imagick();
$logo->newImage(512, 512, new ImagickPixel('#0e3d36'));
$logo->setImageFormat('png');
drawMark($logo, 256, 256, 150);
$logo->writeImage($root . '/public/images/logo.png');

// Apple touch
$apple = clone $logo;
$apple->resizeImage(180, 180, Imagick::FILTER_LANCZOS, 1);
$apple->writeImage($root . '/public/images/apple-touch-icon.png');

// Favicon ICO
$ico = clone $logo;
$ico->resizeImage(48, 48, Imagick::FILTER_LANCZOS, 1);
$ico->setImageFormat('ico');
$ico->writeImage($root . '/public/favicon.ico');

// OG cover 1200x630
$og = brandCanvas(1200, 630);
drawMark($og, 980, 315, 130);
$og->setImageFormat('jpeg');
$og->setImageCompressionQuality(88);
$og->writeImage($root . '/public/images/og-cover.jpg');

// Hero
$hero = brandCanvas(1800, 1000, '#061e1b', '#1a6a5c');
$hero->writeImage($root . '/public/images/hero.jpg');

// About / quality
$about = brandCanvas(1200, 800, '#0b2f2a', '#1d6f62');
drawMark($about, 980, 220, 90);
$about->writeImage($root . '/public/images/about.jpg');

$quality = brandCanvas(1200, 800, '#102c33', '#0e3d36');
drawMark($quality, 220, 560, 90);
$quality->writeImage($root . '/public/images/quality.jpg');

echo "SEO assets generated\n";
echo 'favicon ' . filesize($root . '/public/favicon.ico') . " bytes\n";
echo 'logo ' . filesize($root . '/public/images/logo.png') . " bytes\n";
echo 'og ' . filesize($root . '/public/images/og-cover.jpg') . " bytes\n";
