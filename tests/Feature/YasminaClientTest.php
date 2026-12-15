<?php

namespace Tests\Feature;

use App\Services\YasminaClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class YasminaClientTest extends TestCase
{
    
public function test_it_reuses_cached_token_for_two_price_requests()
{
    Cache::flush();

    Http::fake([
        '*/oauth/token' => Http::response([
            'access_token' => 'test-access-token',
            'expires_in' => 3600,
        ], 200),

        '*/api/v1/property/prices*' => Http::response([
            'walaa' => ['price' => 1023.50],
            'medgulf' => ['price' => 1117.80],
            'takaful_alrajhi' => ['price' => 991.30],
        ], 200),
    ]);

    $client = app(YasminaClient::class);

    $client->getPropertyPrices(200000, 50000);
    $client->getPropertyPrices(300000, 60000);

    Http::assertSentCount(3);

    Http::assertSent(function ($request) {
        return str_contains($request->url(), '/oauth/token');
    });
}



public function test_it_returns_property_prices_sorted_from_lowest_to_highest()
{
    Cache::flush();

    Http::fake([
        '*/oauth/token' => Http::response([
            'access_token' => 'test-access-token',
            'expires_in' => 3600,
        ], 200),

        '*/api/v1/property/prices*' => Http::response([
            'walaa' => ['price' => 1023.50],
            'medgulf' => ['price' => 1117.80],
            'takaful_alrajhi' => ['price' => 991.30],
        ], 200),
    ]);

    $client = app(YasminaClient::class);

    $prices = $client->getPropertyPrices(200000, 50000);

    $sortedPrices = array_column($prices, 'price');

    $this->assertEquals(
        [991.30, 1023.50, 1117.80],
        array_values($sortedPrices)
    );

    $this->assertEquals(
        'takaful_alrajhi',
        array_key_first($prices)
    );
}

}
