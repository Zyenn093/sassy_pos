<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class KHQRServiceTest extends TestCase
{
    public function test_qr_generation_uses_the_configured_service_url(): void
    {
        config(['services.khqr.url' => 'http://khqr.internal/']);
        Http::fake([
            'khqr.internal/generate' => Http::response(['success' => true]),
        ]);

        $this->actingAs(new User)
            ->postJson('/cart/khqr/generate', ['amount' => 1])
            ->assertOk()
            ->assertJson(['success' => true]);

        Http::assertSent(fn (ClientRequest $request) => $request->url() === 'http://khqr.internal/generate');
    }
}
