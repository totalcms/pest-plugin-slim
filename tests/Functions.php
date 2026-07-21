<?php

declare(strict_types=1);

namespace Tests;

use Fig\Http\Message\StatusCodeInterface;

use function TotalCMS\Slim\Pest\delete;
use function TotalCMS\Slim\Pest\deleteJson;
use function TotalCMS\Slim\Pest\get;
use function TotalCMS\Slim\Pest\getJson;
use function TotalCMS\Slim\Pest\head;
use function TotalCMS\Slim\Pest\options;
use function TotalCMS\Slim\Pest\optionsJson;
use function TotalCMS\Slim\Pest\patch;
use function TotalCMS\Slim\Pest\patchJson;
use function TotalCMS\Slim\Pest\post;
use function TotalCMS\Slim\Pest\postJson;
use function TotalCMS\Slim\Pest\put;
use function TotalCMS\Slim\Pest\putJson;
use function TotalCMS\Slim\Pest\withBasicAuth;
use function TotalCMS\Slim\Pest\withHeader;
use function TotalCMS\Slim\Pest\withHeaders;
use function TotalCMS\Slim\Pest\withToken;

it('can send a head request that exists', function (): void {
    head('/head/true')->assertOk();
});

it('can send a head request does not exists', function (): void {
    head('/head/false')->assertNotFound();
});

it('can send a get request and receive text in response', function (): void {
    get('/text/plain')
        ->assertOk()
        ->assertSee('hello, world')
        ->assertDontSee('see, not');
});

it('can send a post request and receive text in response', function (): void {
    post('/text/plain')
        ->assertOk()
        ->assertSee('hello, world');
});

it('can send a put request and receive text in response', function (): void {
    put('/text/plain')
        ->assertOk()
        ->assertSee('hello, world');
});

it('can send a patch request and receive text in response', function (): void {
    patch('/text/plain')
        ->assertOk()
        ->assertSee('hello, world');
});

it('can send a upload request and receive text in response', function (): void {
    patch('/upload')
        ->assertOk()
        ->assertSee('file uploaded');
});

it('can send a delete request and receive text in response', function (): void {
    delete('/text/plain')
        ->assertOk()
        ->assertSee('hello, world');
});

it('can send an options request and receive text in response', function (): void {
    options('/text/plain')
        ->assertOk()
        ->assertSee('hello, world');
});

it('can send a get request with json data and receive json in response', function (): void {
    getJson('/json/one')
        ->assertOk()
        ->assertJson(['hello' => 'world']);
});

it('can send a post request with json data and receive json in response', function (): void {
    postJson('/json/one')
        ->assertOk()
        ->assertJson(['hello' => 'world']);
});

it('can send a put request with json data and receive json in response', function (): void {
    putJson('/json/one')
        ->assertOk()
        ->assertJson(['hello' => 'world']);
});

it('can send a patch request with json data and receive json in response', function (): void {
    patchJson('/json/one')
        ->assertOk()
        ->assertJson(['hello' => 'world']);
});

it('can send a delete request with json data and receive json in response', function (): void {
    deleteJson('/json/one')
        ->assertOk()
        ->assertJson(['hello' => 'world']);
});

it('can send an options request with json data and receive json in response', function (): void {
    optionsJson('/json/one')
        ->assertOk()
        ->assertJson(['hello' => 'world']);
});

it('can send a request and receive not found status in response', function (): void {
    post('/status/404')->assertNotFound();
});

it('can send a request and receive created status in response', function (): void {
    post('/status/201')
        ->assertCreated()
        ->assertNoContent(StatusCodeInterface::STATUS_CREATED);
});

it('can send a request and receive forbidden status in response', function (): void {
    post('/status/403')->assertForbidden();
});

it('can send a request and receive unauthorized status in response', function (): void {
    post('/status/401')->assertUnauthorized();
});

it('can send a request and receive unprocessable status in response', function (): void {
    post('/status/422')->assertUnprocessable();
});

it('can request with header and get response headers', function (): void {
    withHeader('X-Test', 'Test')
        ->get('/head/test')
        ->assertOk()
        ->assertHeader('X-Test', 'Test');
});

it('can send a request with multiple headers at once', function (): void {
    withHeaders(['X-Test' => 'Test'])
        ->get('/head/test')
        ->assertOk()
        ->assertHeader('X-Test', 'Test');
});

it('can send a request with authorization token in the headers', function (): void {
    withToken(base64_encode('test:123456'), 'Basic')
        ->get('/head/auth')
        ->assertOk()
        ->assertHeaderMissing('X-Test')
        ->assertHeader('Authorization', 'Basic ' . base64_encode('test:123456'));
});

it('can send a request with authorization with basic authorization', function (): void {
    withBasicAuth('test', '123456')
        ->get('/head/auth')
        ->assertOk()
        ->assertHeaderMissing('X-Test')
        ->assertHeader('Authorization', 'Basic ' . base64_encode('test:123456'));
});
