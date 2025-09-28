<?php
session_start();
header('Content-type: image/png');
$image = imagecreatetruecolor(120, 40);
$bg_color = imagecolorallocate($image, 220, 220, 220);
$text_color = imagecolorallocate($image, 0, 0, 0);
imagefilledrectangle($image, 0, 0, 120, 40, $bg_color);
$captcha_text = '';
for ($i = 0; $i < 6; $i++) {
    $captcha_text .= chr(rand(65, 90));
}
$_SESSION['captcha'] = $captcha_text;
imagestring($image, 5, 25, 10, $captcha_text, $text_color);
imagepng($image);
imagedestroy($image);
?>
