<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\YasminaClient;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class AddressController extends Controller
{
    public function lookupAddress(Request $request, YasminaClient $yasmina)
    {
        
        $validated = $request->validate([
            'short_address' => 'required|string|max:20',
        ]);

        try {
            
            $address = $yasmina->getAddressFromShort(
                $validated['short_address']
            );

            return response()->json([
                'data' => $address,
            ], 200);

        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Yasmina service is unavailable. Please try again later.',
            ], 503);

        } catch (RequestException $e) {
            return response()->json([
                'message' => 'Unable to find this address. Please check the code.',
            ], 422);
        }
    }
}
