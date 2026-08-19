<?php

/**
 * Example: Page request model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.0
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

$page = new \PayChef\Models\Request\Page();
$page->setTitle('Form title');
$page->setDescription('Form description');
$page->setPsp(1);

// optional: whether charge payment manually at a later date (type authorization)
$page->setPreAuthorization(false);

// optional: whether charge payment manually at a later date (type reservation)
$page->setReservation(false);

try {
    $response = $paychef->create($page);
    var_dump($response);
} catch (\PayChef\PayChefException $e) {
    print $e->getMessage();
}
