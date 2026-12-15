<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Policy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PolicyIssuanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_issues_policy_and_saves_it_in_database()
    {
        
        $agent = User::create([
            'name' => 'Sara',
            'email' => 'sara-test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'agent',
        ]);

        
        Sanctum::actingAs($agent);

        
        Http::fake([
            '*/oauth/token' => Http::response([
                'access_token' => 'test-access-token',
                'expires_in' => 3600,
            ], 200),

            '*/api/v1/property/policies' => Http::response([
                'id' => 'TEST-123',
                'price' => 991.30,
                'payment_link' => 'https://staging.example.com/payment',
                'status' => 0,
                'policy_url' => null,
                'invoice_url' => null,
            ], 200),
        ]);

        
        $policyData = [
            'insurance_provider' => 'takaful_alrajhi',

            'personal_details' => [
                'name' => 'Sara Test',
                'name_ar' => 'سارة تجريبية',
                'gender' => 'F',
                'email' => 'sara-customer@example.com',
                'phone_number' => '+966500000000',
                'birthdate' => '1995-05-10',
                'nationality' => 'SA',
                'nationality_id' => '1234567890',
            ],

            'building_details' => [
                'building_age' => 5,
                'building_type' => 'apartment',
                'apartment_size' => 120,
            ],

            'address' => [
                'street_name' => 'Test Street',
                'building_number' => '1234',
                'district_name' => 'Test District',
                'city_name' => 'Riyadh',
                'additional_number' => '1234',
                'zip_code' => '12345',
                'unit_number' => '12',
            ],

            'property_cost' => 200000,
            'contents_cost' => 50000,

            'iban' => 'SA0380000000608010167519',

            'start_date' => now()->addDays(2)->toDateString(),

            'has_agreed_to_terms_and_conditions' => true,

            'redirect_url' => 'http://localhost:8000/payment-return?yasmina_policy_id=policyID',
        ];

        
        $response = $this->postJson('/api/policies', $policyData);

        
        $response->assertStatus(201)
            ->assertJsonPath('message', 'Policy created successfully.')
            ->assertJsonPath('data.yasmina_policy_id', 'TEST-123')
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('policies', [
            'user_id' => $agent->id,
            'yasmina_policy_id' => 'TEST-123',
            'insurance_provider' => 'takaful_alrajhi',
            'customer_name' => 'Sara Test',
            'premium' => 991.30,
            'status' => 'pending',
            'payment_link' => 'https://staging.example.com/payment',
        ]);

        $this->assertEquals(1, Policy::count());
    }


    public function test_it_returns_validation_errors_when_yasmina_rejects_policy_data()
    {
        $agent = User::create([
            'name' => 'Sara',
            'email' => 'sara-422@example.com',
            'password' => Hash::make('password123'),
            'role' => 'agent',
        ]);

        Sanctum::actingAs($agent);

        Http::fake([
            '*/oauth/token' => Http::response([
                'access_token' => 'test-access-token',
                'expires_in' => 3600,
            ], 200),

            '*/api/v1/property/policies' => Http::response([
                'message' => 'The submitted information is invalid.',
                'errors' => [
                    'personal_details.phone_number' => [
                        'The phone number is invalid.'
                    ],
                ],
            ], 422),
        ]);

        $policyData = [
            'insurance_provider' => 'takaful_alrajhi',

            'personal_details' => [
                'name' => 'Sara Test',
                'name_ar' => 'سارة تجريبية',
                'gender' => 'F',
                'email' => 'sara-customer@example.com',
                'phone_number' => '+966500000000',
                'birthdate' => '1995-05-10',
                'nationality' => 'SA',
                'nationality_id' => '1234567890',
            ],

            'building_details' => [
                'building_age' => 5,
                'building_type' => 'apartment',
                'apartment_size' => 120,
            ],

            'address' => [
                'street_name' => 'Test Street',
                'building_number' => '1234',
                'district_name' => 'Test District',
                'city_name' => 'Riyadh',
                'additional_number' => '1234',
                'zip_code' => '12345',
                'unit_number' => '12',
            ],

            'property_cost' => 200000,
            'contents_cost' => 50000,
            'iban' => 'SA0380000000608010167519',
            'start_date' => now()->addDays(2)->toDateString(),
            'has_agreed_to_terms_and_conditions' => true,
            'redirect_url' => 'http://localhost:8000/payment-return?yasmina_policy_id=policyID',
        ];

        $response = $this->postJson('/api/policies', $policyData);

        $response->assertStatus(422)
            ->assertJsonPath(
                'message',
                'The submitted information is invalid.'
            )
            ->assertJsonFragment([
                'personal_details.phone_number' => [
                    'The phone number is invalid.'
                ],
            ]);

        $this->assertDatabaseCount('policies', 0);
    }


    public function test_it_handles_yasmina_server_errors()
    {
        $agent = User::create([
            'name' => 'Sara',
            'email' => 'sara-500@example.com',
            'password' => Hash::make('password123'),
            'role' => 'agent',
        ]);

        Sanctum::actingAs($agent);

        Http::fake([
            '*/oauth/token' => Http::response([
                'access_token' => 'test-access-token',
                'expires_in' => 3600,
            ], 200),

            '*/api/v1/property/policies' => Http::response([
                'message' => 'Internal Server Error',
            ], 500),
        ]);

        $policyData = [
            'insurance_provider' => 'takaful_alrajhi',

            'personal_details' => [
                'name' => 'Sara Test',
                'name_ar' => 'سارة تجريبية',
                'gender' => 'F',
                'email' => 'sara-customer@example.com',
                'phone_number' => '+966500000000',
                'birthdate' => '1995-05-10',
                'nationality' => 'SA',
                'nationality_id' => '1234567890',
            ],

            'building_details' => [
                'building_age' => 5,
                'building_type' => 'apartment',
                'apartment_size' => 120,
            ],

            'address' => [
                'street_name' => 'Test Street',
                'building_number' => '1234',
                'district_name' => 'Test District',
                'city_name' => 'Riyadh',
                'additional_number' => '1234',
                'zip_code' => '12345',
                'unit_number' => '12',
            ],

            'property_cost' => 200000,
            'contents_cost' => 50000,
            'iban' => 'SA0380000000608010167519',
            'start_date' => now()->addDays(2)->toDateString(),
            'has_agreed_to_terms_and_conditions' => true,
            'redirect_url' => 'http://localhost:8000/payment-return?yasmina_policy_id=policyID',
        ];

        $response = $this->postJson('/api/policies', $policyData);

        $response->assertStatus(502)
            ->assertJsonPath(
                'message',
                'Unable to issue the policy at the moment.'
            );

        $this->assertDatabaseCount('policies', 0);
    }

    
public function test_unauthenticated_users_cannot_access_policies()
{
    $agent = User::create([
        'name' => 'Test Agent',
        'email' => 'test-agent@example.com',
        'password' => Hash::make('password123'),
        'role' => 'agent',
    ]);
    $policy = Policy::create([
        'customer_name' => 'Test Customer',
        'customer_email' => 'customer@example.com',
        'customer_phone' => '+966500000000',
        'unit_number' => '12',
        'property_cost' => 200000,
        'contents_cost' => 50000,
        'insurance_provider' => 'takaful_alrajhi',
        'premium' => 991.30,
        'yasmina_policy_id' => 'TEST-UNAUTH-123',
        'payment_link' => 'https://example.com/payment',
        'status' => 'pending',
        'user_id' => $agent->id,
    ]);

    $this->getJson('/api/policies')->assertUnauthorized();

    $this->getJson("/api/policies/{$policy->id}")->assertUnauthorized();

    $this->postJson("/api/policies/{$policy->id}/refresh")->assertUnauthorized();
}



    public function test_agents_and_managers_can_only_access_authorized_policies()
    {
        
        $tala = User::create([
            'name' => 'Tala',
            'email' => 'tala-auth@example.com',
            'password' => Hash::make('password123'),
            'role' => 'agent',
        ]);

        $sara = User::create([
            'name' => 'Sara',
            'email' => 'sara-auth@example.com',
            'password' => Hash::make('password123'),
            'role' => 'agent',
        ]);

        $manager = User::create([
            'name' => 'Ahmad',
            'email' => 'ahmad-auth@example.com',
            'password' => Hash::make('password123'),
            'role' => 'manager',
        ]);

      
        $policy = Policy::create([
            'user_id' => $sara->id,
            'customer_name' => 'Test Customer',
            'customer_email' => 'customer@example.com',
            'customer_phone' => '+966500000000',
            'unit_number' => '12',
            'property_cost' => 200000,
            'contents_cost' => 50000,
            'insurance_provider' => 'takaful_alrajhi',
            'premium' => 991.30,
            'yasmina_policy_id' => 'TEST-AUTH-123',
            'payment_link' => 'https://example.com/payment',
            'status' => 'pending',
        ]);

    
        $this->actingAs($sara)
            ->getJson("/api/policies/{$policy->id}")
            ->assertOk();

    
        $this->actingAs($tala)
            ->getJson("/api/policies/{$policy->id}")
            ->assertForbidden();

    
        $this->actingAs($manager)
            ->getJson("/api/policies/{$policy->id}")
            ->assertOk();
    }


    public function test_only_managers_can_access_agency_report()
    {
  
        $agent = User::create([
            'name' => 'Tala',
            'email' => 'tala-report@example.com',
            'password' => Hash::make('password123'),
            'role' => 'agent',
        ]);

        $manager = User::create([
            'name' => 'Ahmad',
            'email' => 'ahmad-report@example.com',
            'password' => Hash::make('password123'),
            'role' => 'manager',
        ]);

   
        $this->actingAs($agent)
            ->getJson('/api/agency-report')
            ->assertForbidden();

  
        $this->actingAs($manager)
            ->getJson('/api/agency-report')
            ->assertOk();
    }


}
