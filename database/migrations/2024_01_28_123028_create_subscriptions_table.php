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
        /**
         * for one-time products we don't create any records in these tables.
         * for one-time product with recurring addons, we create a subscription for the purchased addons as main subscription
         * for subscription products, we create a subscription for the main product and then create subscriptions for the addons
         */
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned()->index();
            $table->string('reference_id')->unique();
            $table->string('purchasable_type')->nullable();
            $table->bigInteger('purchasable_id')->unsigned()->nullable();
            $table->string('name'); // Name of the plan or addon
            $table->tinyInteger('status')->default(getConstant('SUBSCRIPTION_STATUS_INACTIVE'));
            $table->decimal('price')->nullable(); // Overall subscription start
            $table->dateTime('start_date')->nullable(); // Overall subscription start
            $table->dateTime('end_date')->nullable(); // Overall subscription end (e.g., termination)
            $table->dateTime('current_period_start')->nullable();
            $table->dateTime('current_period_end')->nullable();
            $table->dateTime('next_billing_date')->nullable();
            $table->tinyInteger('billing_cycle');
            $table->integer('billing_cycle_count')->nullable()->default(0);
            $table->boolean('trial_active')->default(false);
            $table->date('trial_start_date')->nullable();
            $table->date('trial_end_date')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->tinyInteger('cancellation_reason')->nullable();

            $table->timestamps();
        });

        Schema::create('subscription_addons', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('subscription_id')->unsigned()->index(); // Parent subscription link
            $table->bigInteger('addon_id')->unsigned()->index();        // Addon definition link
            $table->string('name');                                     // Addon name
            $table->decimal('unit_price', 10, 2)->default(0);           // Price per unit of the addon
            $table->integer('quantity')->default(1);                    // Quantity of the addon
            $table->decimal('total_price', 10, 2)->default(0);          // Calculated price (unit_price × quantity)

//            // Addon-specific billing and lifecycle
//            $table->boolean('trial_active')->default(false);
//            $table->date('trial_start_date')->nullable();
//            $table->date('trial_end_date')->nullable();
//
//            // Addon-specific start and end dates
//            $table->dateTime('start_date')->nullable();
//            $table->dateTime('end_date')->nullable();
//
//            // Flexibility for independent billing cycles
//            $table->dateTime('current_period_start')->nullable(); // Addon-specific current cycle start
//            $table->dateTime('current_period_end')->nullable();   // Addon-specific current cycle end
//            $table->dateTime('next_billing_date')->nullable();    // Addon-specific next billing date

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_items');
        Schema::dropIfExists('subscriptions');
    }
};
