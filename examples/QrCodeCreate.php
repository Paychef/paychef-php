<?php

/**
 * Example: QrCode request model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.7.5
 */

spl_autoload_register(function($class) {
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

$paychef = new \PayChef\PayChef($instanceName, $secret);

$qrCode = new \PayChef\Models\Request\QrCode();

// An URL where the your customer has to be redirected when they scanned your QR Code.
$qrCode->setWebshopUrl('YOUR_WEBSHOP_URL');

try {
    $response = $paychef->create($qrCode);
    var_dump($response);
} catch (\PayChef\PayChefException $e) {
    print $e->getMessage();
}