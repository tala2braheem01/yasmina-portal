<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IssuePolicyRequest;
use App\Models\Policy;
use App\Models\User;
use App\Services\YasminaClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PolicyController extends Controller
{
    public function refresh(Policy $policy, YasminaClient $yasmina)
    {
        $user = auth()->user();

        if ($user->role !== 'manager' && $policy->user_id !== $user->id) {
            return response()->json([
                'message' => 'You are not allowed to refresh this policy.',
            ], 403);
        }

        try {
            $response = $yasmina->getPolicy($policy->yasmina_policy_id);
            $response = $response['data'] ?? $response;

            $policy->update([
                'status' => $response['status'] == 1 ? 'active' : 'pending',
                'premium' => $response['price'] ?? $policy->premium,
                'payment_link' => $response['payment_link'] ?? $policy->payment_link,
                'policy_url' => $response['policy_url'] ?? $policy->policy_url,
                'invoice_url' => $response['invoice_url'] ?? $policy->invoice_url,
                'provider_policy_id' => $response['provider_policy_id'] ?? $policy->provider_policy_id,
            ]);

            return response()->json([
                'message' => 'Policy refreshed successfully.',
                'data' => $policy->fresh(),
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Policy refresh failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Unable to refresh policy at the moment.',
            ], 502);
        }
    }

    public function store(IssuePolicyRequest $request, YasminaClient $yasmina)
    {
        try {
            $data = $request->validated();

            $response = $yasmina->issuePolicy($data);

            $personalDetails = $data['personal_details'];

            $policy = Policy::create([
                'user_id' => $request->user()->id,
                'customer_name' => $personalDetails['name'],
                'customer_email' => $personalDetails['email'],
                'customer_phone' => $personalDetails['phone_number'],
                'unit_number' => $data['address']['unit_number'],
                'property_cost' => $data['property_cost'] ?? null,
                'contents_cost' => $data['contents_cost'] ?? null,
                'insurance_provider' => $data['insurance_provider'],
                'premium' => $response['price'],
                'yasmina_policy_id' => $response['id'],
                'payment_link' => $response['payment_link'],
                'status' => $response['status'] == 1 ? 'active' : 'pending',
                'personal_details' => $personalDetails,
                'building_details' => $data['building_details'],
                'address' => $data['address'],
                'iban' => $data['iban'],
                'start_date' => $data['start_date'],
                'policy_url' => $response['policy_url'] ?? null,
                'invoice_url' => $response['invoice_url'] ?? null,
                'provider_policy_id' => $response['provider_policy_id'] ?? null,
            ]);

            return response()->json([
                'message' => 'Policy created successfully.',
                'data' => $policy,
            ], 201);

        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Yasmina service is unavailable. Please try again later.',
            ], 503);

        } catch (RequestException $e) {
            if ($e->response->status() === 422) {
                return response()->json([
                    'message' => 'The submitted information is invalid.',
                    'errors' => $e->response->json('errors') ?? [],
                ], 422);
            }

            Log::error('Yasmina policy issuance failed', [
                'status' => $e->response->status(),
            ]);

            return response()->json([
                'message' => 'Unable to issue the policy at the moment.',
            ], 502);

        } catch (\Throwable $e) {
            Log::error('Policy creation failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Something went wrong while creating the policy.',
            ], 500);
        }
    }

    public function getPolicies(Request $request)
    {
        $user = auth()->user();

        $query = Policy::query()->with('user');

        if ($user->role !== 'manager') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                ->orWhere('personal_details->nationality_id', 'like', "%{$search}%")
                ->orWhere('yasmina_policy_id', 'like', "%{$search}%");
            });
        }

        if ($user->role === 'manager' && $request->filled('agent_id')) {
            $query->where('user_id', $request->agent_id);
        }

        return response()->json([
            'data' => $query->latest()->paginate(10),
        ], 200);
    }

    public function getPolicyDetails(Policy $policy)
    {
        $user = auth()->user();

        if ($user->role !== 'manager' && $policy->user_id !== $user->id) {
            return response()->json([
                'message' => 'You are not allowed to view this policy.',
            ], 403);
        }

        return response()->json([
            'data' => $policy->load('user'),
        ], 200);
    }

    public function report()
    {
        $user = auth()->user();

        if ($user->role !== 'manager') {
            return response()->json([
                'message' => 'You are not authorized to view this report.',
            ], 403);
        }

        $report = User::where('role', 'agent')
            ->withCount('policies')
            ->withCount([
                'policies as paid_policies_count' => function ($query) {
                    $query->where('status', 'active');
                },
            ])
            ->withSum([
                'policies as paid_policies_total' => function ($query) {
                    $query->where('status', 'active');
                },
            ], 'premium')
            ->get(['id', 'name', 'email']);

        return response()->json([
            'data' => $report,
        ], 200);
    }

    // bonus 



public function uploadDocument(Request $request, Policy $policy, YasminaClient $yasmina)
{
    $user = auth()->user();

    if ($user->role !== 'manager' && $policy->user_id !== $user->id) {
        return response()->json([
            'message' => 'You are not allowed to upload documents for this policy.',
        ], 403);
    }

    if (!$policy->yasmina_policy_id) {
        return response()->json([
            'message' => 'This policy does not have a Yasmina ID.',
        ], 422);
    }

    $request->validate([
        'document' => 'required|file|max:10240',
    ]);

    try {
        $originalName = $request->file('document')->getClientOriginalName();

        $response = $yasmina->uploadPolicyDocument(
            $policy->yasmina_policy_id,
            $request->file('document')
        );

        $yasminaDocuments = data_get($response, 'meta_data.documents', []);

        $documents = $policy->documents ?? [];

        $existingNames = array_column($documents, 'yasmina_name');

        foreach ($yasminaDocuments as $document) {
            if (!in_array($document, $existingNames, true)) {
                $documents[] = [
                    'original_name' => $originalName,
                    'yasmina_name' => $document,
                ];
            }
        }



        $policy->update([
            'documents' => $documents,
        ]);

        return response()->json([
            'message' => 'Document uploaded successfully.',
            'data' => $response,
        ], 200);

    } catch (\Throwable $e) {
        Log::error('Document upload failed', [
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'message' => 'Unable to upload the document. Please try again.',
        ], 502);
    }
}


}
