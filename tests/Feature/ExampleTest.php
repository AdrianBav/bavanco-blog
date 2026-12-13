<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function testCookieSessionPersistsAcrossRequests()
    {
        config([
            'app.key' => 'base64:'.base64_encode(str_repeat('a', 32)),
            'session.driver' => 'cookie',
        ]);

        Route::get('/__session-test/cookie', function () {
            session()->increment('visits');

            return (string) session('visits');
        })->middleware('web');

        $response = $this->get('/__session-test/cookie');
        $response->assertOk()->assertSeeText('1');

        $cookies = [];
        foreach ($response->headers->getCookies() as $cookie) {
            $cookies[$cookie->getName()] = $cookie->getValue();
        }

        Session::forgetDrivers();

        $this->withUnencryptedCookies($cookies)
            ->get('/__session-test/cookie')
            ->assertOk()
            ->assertSeeText('2');
    }
}
