<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contensio_donation_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 200)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('goal_amount')->nullable();   // in cents
            $table->string('currency', 3)->default('USD');
            $table->boolean('show_goal')->default(true);
            $table->boolean('show_donors')->default(true);
            $table->json('suggested_amounts')->nullable();        // e.g. [500, 1000, 2500, 5000]
            $table->boolean('allow_custom_amount')->default(true);
            $table->boolean('allow_recurring')->default(false);
            $table->unsignedInteger('raised_amount')->default(0); // cached, in cents
            $table->unsignedInteger('donor_count')->default(0);   // cached
            $table->timestamps();
        });

        Schema::create('contensio_donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('contensio_donation_campaigns')->cascadeOnDelete();
            $table->unsignedInteger('amount');                    // in cents
            $table->string('currency', 3)->default('USD');
            $table->enum('frequency', ['one_time', 'monthly', 'yearly'])->default('one_time');
            $table->enum('payment_method', ['stripe', 'paypal'])->default('stripe');
            $table->string('payment_id', 200)->nullable();        // Stripe payment intent or PayPal order ID
            $table->string('subscription_id', 200)->nullable();   // Stripe subscription ID
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
            $table->string('donor_name', 200)->nullable();
            $table->string('donor_email', 200)->nullable();
            $table->text('donor_message')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->timestamps();

            $table->index(['campaign_id', 'status']);
            $table->index('payment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contensio_donations');
        Schema::dropIfExists('contensio_donation_campaigns');
    }
};
