<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('policies', function (Blueprint $table) {
        $table->id();

        // The agent who created the policy
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();

        // Customer information
        $table->string('customer_name');
        $table->string('customer_email');
        $table->string('customer_phone');

        // Property information
        $table->string('short_address')->nullable();
        $table->string('unit_number')->nullable();
        $table->decimal('property_cost', 15, 2)->nullable();
        $table->decimal('contents_cost', 15, 2)->nullable();

        // Insurance information
        $table->string('insurance_provider');
        $table->decimal('premium', 15, 2)->nullable();

        // Yasmina information
        $table->string('yasmina_policy_id')->nullable();
        $table->string('payment_link')->nullable();
        $table->string('status')->default('pending');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('policies');
    }
};
