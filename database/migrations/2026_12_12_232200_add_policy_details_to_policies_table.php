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
    Schema::table('policies', function (Blueprint $table) {
        $table->json('personal_details')->nullable();
        $table->json('building_details')->nullable();
        $table->json('address')->nullable();

        $table->string('iban')->nullable();
        $table->date('start_date')->nullable();

        $table->text('policy_url')->nullable();
        $table->text('invoice_url')->nullable();
        $table->string('provider_policy_id')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('policies', function (Blueprint $table) {
        $table->dropColumn([
            'personal_details',
            'building_details',
            'address',
            'iban',
            'start_date',
            'policy_url',
            'invoice_url',
            'provider_policy_id',
        ]);
    });
}
};
