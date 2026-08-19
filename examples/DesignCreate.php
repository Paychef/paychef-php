<?php

/**
 * Example: Design request model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.7.0
 */

use PayChef\Models\Request\Design;
use PayChef\PayChef;
use PayChef\PayChefException;

spl_autoload_register(function ($class) {
    $root = dirname(__DIR__);
    $classFile = $root . '/lib/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($classFile)) {
        require_once $classFile;
    }
});

// $instanceName is a part of the url where you access your paychef installation.
// https://{$instanceName}.paychef.com
$instanceName = 'YOUR_INSTANCE_NAME';

// $secret is the paychef secret for the communication between the applications
// if you think someone got your secret, just regenerate it in the paychef administration
$secret = 'YOUR_SECRET';

$paychef = new PayChef($instanceName, $secret);

$design = new Design();
$design->setDefault(false);
$design->setName('Example Design (via API)');
$design->setHeaderImageShape('square'); // square, rectangular or round
$design->setLogoBackgroundColor('FFFFFF'); // Hex code
$design->setLogoBorderColor('DDDDDD'); // Hex code
$design->setBackground('color'); // color or image
$design->setBackgroundColor('F9FAFA'); // Hex code
$design->setHeaderBackground('color'); // color or image
$design->setHeaderBackgroundColor('00AFF0'); // Hex code
$design->setHeaderImageCustomLink([
    '0' => 'https://paychef.com/en', // default link (All unspecified languages)
    '1' => 'https://paychef.com/de', // link for german
    '3' => 'https://paychef.com/fr', // link for french
    '4' => 'https://paychef.com/it', // link for italian
]);
$design->setVPOSGradientColor1('00AFF0'); // Hex code
$design->setVPOSGradientColor2('00AFF0'); // Hex code
$design->setFontFamily('Arial');
$design->setFontSize('14'); // In pixel
$design->setTextColor('24363A'); // Hex code
$design->setTextColorVPOS('24363A'); // Hex code
$design->setLinkColor('0074D6'); // Hex code
$design->setLinkHoverColor('2A6496'); // Hex code
$design->setButtonColor('99CC33'); // Hex code
$design->setButtonHoverColor('19B8F2'); // Hex code
$design->setEnableRoundedCorners(true);
$design->setUseIndividualEmailLogo(false);
$design->setEmailHeaderBackgroundColor('FAFAFA'); // Hex code

$design->setHeaderImage(new CURLFile(__DIR__ . '/paychef-logo.png'));

try {
    $response = $paychef->create($design);
    var_dump($response);
} catch (PayChefException $e) {
    print $e->getMessage();
}
