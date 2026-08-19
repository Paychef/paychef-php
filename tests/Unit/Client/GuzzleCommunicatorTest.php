<?php

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PayChef\CommunicationAdapter\GuzzleCommunication;
use PayChef\Communicator;
use PayChef\PayChef;

it('can create a GuzzleCommunication object', function () {
    $mock = new MockHandler([
        new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode(['authToken' => 'fake-token'])
        ),
    ]);

    $handlerStack = HandlerStack::create($mock);
    $client = new Client(['handler' => $handlerStack]);
    $guzzleCommunication = new GuzzleCommunication($client);
    $response = $guzzleCommunication->requestApi("test", ['instance' => 'demo']);

    expect($response)->toBeArray()
        ->and($response)->toHaveKeys(['info', 'body'])
        ->and($response['info'])->toMatchArray([
            'http_code' => 200,
            'contentType' => 'application/json',
        ])
        ->and($response['body'])->toMatchArray(['authToken' => 'fake-token']);
});

it('can create a PayChef instance and newest api version', function () {
    $versions = Communicator::VERSIONS;
    $latestVersion = (string) end($versions);

    $paychef = new PayChef('demo', 'demo');

    expect($paychef)->toBeInstanceOf(PayChef::class)
        ->and($paychef->getVersion())->toBe($latestVersion);
});

it('can create a PayChef instance with GuzzleCommunication as handler', function () {
    new PayChef(
        'demo',
        'demo',
        Communicator::GUZZLE_COMMUNICATION_HANDLER,
        'paychef.com');
})->throwsNoExceptions();
