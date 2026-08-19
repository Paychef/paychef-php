<?php

use PayChef\CommunicationAdapter\CurlCommunication;
use PayChef\Models\Request\AuthToken;
use PayChef\Models\Response\AuthToken as ResponseAuthToken;
use PayChef\PayChefException;

it('Success response - 200', function () {
    $mockCommunicator = new class() extends CurlCommunication {
        public function requestApi(string $apiUrl, $params = [], $method = 'POST', $httpHeader = []): array
        {
            return getMockResponse(
                200,
                [
                    ['authToken' => 'fake-token'],
                ],
                'Test Message'
            );
        }
    };
    $paychef = new \PayChef\PayChef('demo', 'demo', $mockCommunicator::class);
    $authToken = new AuthToken();
    $authToken->setUserId('1');

    $response = $paychef->create($authToken);
    expect($response->getAuthToken())->toBe('fake-token')
        ->and($response)->toBeInstanceOf(ResponseAuthToken::class);
});

it('Exception response - 400', function () {
    $mockCommunicator = new class() extends CurlCommunication {
        public function requestApi(string $apiUrl, $params = [], $method = 'POST', $httpHeader = []): array
        {
            return getMockResponse(400);
        }
    };
    $paychef = new \PayChef\PayChef('demo', 'demo', $mockCommunicator::class);
    $authToken = new AuthToken();
    $authToken->setUserId('1');
    $paychef->create($authToken);
})->throws(PayChefException::class);

it('Exception response - 401', function () {
    $mockCommunicator = new class() extends CurlCommunication {
        public function requestApi(string $apiUrl, $params = [], $method = 'POST', $httpHeader = []): array
        {
            return getMockResponse(401);
        }
    };
    $paychef = new \PayChef\PayChef('demo', 'demo', $mockCommunicator::class);
    $authToken = new AuthToken();
    $authToken->setUserId('1');
    $paychef->create($authToken);
})->throws(PayChefException::class);

it('Exception response - 403', function () {
    $mockCommunicator = new class() extends CurlCommunication {
        public function requestApi(string $apiUrl, $params = [], $method = 'POST', $httpHeader = []): array
        {
            return getMockResponse(403, [], '');
        }
    };
    $paychef = new \PayChef\PayChef('demo', 'demo', $mockCommunicator::class);
    $authToken = new AuthToken();
    $authToken->setUserId('1');
    $paychef->create($authToken);
})->throws(PayChefException::class);

it('Exception response - 404', function () {
    $mockCommunicator = new class() extends CurlCommunication {
        public function requestApi(string $apiUrl, $params = [], $method = 'POST', $httpHeader = []): array
        {
            return getMockResponse(404);
        }
    };
    $paychef = new \PayChef\PayChef('demo', 'demo', $mockCommunicator::class);
    $authToken = new AuthToken();
    $authToken->setUserId('1');
    $paychef->create($authToken);
})->throws(PayChefException::class);

it('Exception response - 500', function () {
    $mockCommunicator = new class() extends CurlCommunication {
        public function requestApi(string $apiUrl, $params = [], $method = 'POST', $httpHeader = []): array
        {
            return getMockResponse(500);
        }
    };
    $paychef = new \PayChef\PayChef('demo', 'demo', $mockCommunicator::class);
    $authToken = new AuthToken();
    $authToken->setUserId('1');
    $paychef->create($authToken);
})->throws(PayChefException::class);

it('Exception response - 503', function () {
    $mockCommunicator = new class() extends CurlCommunication {
        public function requestApi(string $apiUrl, $params = [], $method = 'POST', $httpHeader = []): array
        {
            return getMockResponse(503, [], 'test', 'test');
        }
    };
    $paychef = new \PayChef\PayChef('demo', 'demo', $mockCommunicator::class);
    $authToken = new AuthToken();
    $authToken->setUserId('1');
    $paychef->create($authToken);
})->throws(PayChefException::class);

it('Success response - 201', function () {
    $mockCommunicator = new class() extends CurlCommunication {
        public function requestApi(string $apiUrl, $params = [], $method = 'POST', $httpHeader = []): array
        {
            return getMockResponse(
                201,
                [
                    ['authToken' => 'fake-token'],
                ],
                'Test Message',
                'Test Reason'
            );
        }
    };
    $paychef = new \PayChef\PayChef('demo', 'demo', $mockCommunicator::class);
    $authToken = new AuthToken();
    $authToken->setUserId('1');

    $response = $paychef->create($authToken);
    expect($response->getAuthToken())->toBe('fake-token');
});
