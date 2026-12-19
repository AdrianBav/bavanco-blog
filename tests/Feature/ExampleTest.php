<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Wink\Http\Controllers\ImageUploadsController;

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

    public function testWinkUploadsReturnPublicRelativeUrls()
    {
        $this->withoutExceptionHandling();
        config([
            'wink.storage_disk' => 'wink_public',
            'wink.storage_path' => 'images',
        ]);
        Storage::fake('wink_public', config('filesystems.disks.wink_public'));
        Route::post('/__wink-upload-test', [ImageUploadsController::class, 'upload']);

        $response = $this->post('/__wink-upload-test', [
            'image' => UploadedFile::fake()->create('image.jpg', 1, 'image/jpeg'),
        ]);

        $response->assertOk();
        $url = $response->json('url');
        $this->assertStringStartsWith('/wink/images/', $url);
        Storage::disk('wink_public')->assertExists(substr($url, strlen('/wink/')));
    }
}
