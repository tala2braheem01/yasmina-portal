<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class YasminaClient
{

    private function clearAccessToken()
    {
        Cache::forget('yasmina_access_token');
    }

    public function getAccessToken()
    {
        $token = Cache::get('yasmina_access_token');

        if ($token) {
            return $token;
        }

        $response = Http::timeout(30)->post(
            rtrim(config('yasmina.base_url'), '/') . '/oauth/token',
            [
                'grant_type' => 'client_credentials',
                'client_id' => config('yasmina.client_id'),
                'client_secret' => config('yasmina.client_secret'),
            ]
        );

        $response->throw();

        $token = $response->json('access_token');

        if (!$token) {
            throw new \Exception('Failed to get Yasmina access token');
        }

        Cache::put('yasmina_access_token', $token, now()->addMinutes(50));

        return $token;
    }

    
    public function getPropertyPrices($propertyCost = null, $contentsCost = null)
    {

        $query = [];

        if ($propertyCost !== null) {
            $query['property_cost'] = $propertyCost;
        }

        if ($contentsCost !== null) {
            $query['contents_cost'] = $contentsCost;
        }

        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->timeout(30)
            ->get(
                rtrim(config('yasmina.base_url'), '/') . '/api/v1/property/prices',
                $query
            );

        if ($response->status() == 401) {

            $this->clearAccessToken();

            $token = $this->getAccessToken();

            $response = Http::withToken($token)
                ->timeout(30)
                ->get(
                    rtrim(config('yasmina.base_url'), '/') . '/api/v1/property/prices',
                    $query
                );
        }   

        $response->throw();

        $prices = $response->json();

        uasort($prices, function ($a, $b) {
            return $a['price'] <=> $b['price'];
        });

        return $prices;
    }


    public function issuePolicy(array $data)
    {
     
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->timeout(30)
            ->post(
                rtrim(config('yasmina.base_url'), '/') . '/api/v1/property/policies',
                $data
            );

        if ($response->status() == 401) {
            $this->clearAccessToken();

            $token = $this->getAccessToken();

            $response = Http::withToken($token)
                ->timeout(30)
                ->post(
                    rtrim(config('yasmina.base_url'), '/') . '/api/v1/property/policies',
                    $data
                );
        }

        $response->throw();

        return $response->json();
    }



public function getAddressFromShort(string $shortAddress)
{
    $token = $this->getAccessToken();

    
    $response = Http::withToken($token)
        ->timeout(30)
        ->get(
            rtrim(config('yasmina.base_url'), '/') . '/api/v1/property/address-from-short',
            [
                'short_address' => $shortAddress,
            ]
        );

    if ($response->status() == 401) {
        $this->clearAccessToken();

        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->timeout(30)
            ->get(
                rtrim(config('yasmina.base_url'), '/') . '/api/v1/property/address-from-short',
                [
                    'short_address' => $shortAddress,
                ]
            );
    }

    $response->throw();

    return $response->json();
}


public function getPolicy(string|int $policyId)
{
    $token = $this->getAccessToken();

    $url = rtrim(config('yasmina.base_url'), '/')
        . '/api/v1/property/policies/' . $policyId;

    $response = Http::withToken($token)
        ->timeout(30)
        ->get($url);

    if ($response->status() == 401) {
        $this->clearAccessToken();

        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->timeout(30)
            ->get($url);
    }

    $response->throw();

    return $response->json();
}

// bonus
public function uploadPolicyDocument($policyId, $file)
{
    $token = $this->getAccessToken();

    $url = rtrim(config('yasmina.base_url'), '/')
        . '/api/v1/property/policies/' . $policyId . '/documents';

    $response = Http::withToken($token)
        ->timeout(60)
        ->attach(
            'document',
            $file->get(),
            $file->getClientOriginalName()
        )
        ->post($url);

    if ($response->status() == 401) {
        $this->clearAccessToken();

        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->timeout(60)
            ->attach(
                'document',
                $file->get(),
                $file->getClientOriginalName()
            )
            ->post($url);
    }

    $response->throw();

    return $response->json();
}

}
