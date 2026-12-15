<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ComparePricesRequest;
use App\Services\YasminaClient;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;

class PriceController extends Controller
{
    public function compare(ComparePricesRequest $request, YasminaClient $yasmina)
    {
        try {
            $prices = $yasmina->getPropertyPrices(
                $request->property_cost,
                $request->contents_cost
            );

            return response()->json([
                'data' => $prices
            ], 200);

        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Yasmina service is unavailable. Please try again later.'
            ], 503);

        } catch (RequestException $e) {
            Log::error('Yasmina API error', [
                'status' => $e->response->status(),
            ]);

            return response()->json([
                'message' => 'Unable to retrieve insurance prices at the moment.'
            ], 502);

        } catch (\Throwable $e) {
            Log::error('Price comparison failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Something went wrong while comparing prices.'
            ], 500);
        }
    }
}