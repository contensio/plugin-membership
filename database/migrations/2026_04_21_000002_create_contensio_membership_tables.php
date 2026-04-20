<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contensio_membership_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('price_cents')->default(0);
            $table->string('currency', 3)->default('USD');
            $table->string('interval', 20)->default('month'); // month | year | lifetime | free
            $table->string('stripe_price_id', 255)->nullable();
            $table->json('features')->nullable();     // array of feature strings for pricing page
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('is_active');
            $table->index('slug');
        });

        Schema::create('contensio_memberships', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('email', 200);
            $table->string('name', 200);
            $table->unsignedBigInteger('tier_id')->nullable();
            $table->string('status', 20)->default('pending');
            // active | canceled | past_due | trialing | expired | pending

            $table->string('stripe_customer_id', 255)->nullable();
            $table->string('stripe_subscription_id', 255)->nullable();
            $table->string('stripe_price_id', 255)->nullable();
            $table->timestamp('current_period_start')->nullable();
            $table->timestamp('current_period_end')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('tier_id')->references('id')->on('contensio_membership_tiers')->nullOnDelete();

            $table->index('user_id');
            $table->index('email');
            $table->index('status');
            $table->unique('stripe_subscription_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contensio_memberships');
        Schema::dropIfExists('contensio_membership_tiers');
    }
};
