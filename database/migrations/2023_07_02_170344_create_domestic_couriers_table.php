<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDomesticCouriersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('domestic_couriers', function (Blueprint $table) {
            $table->id();
            $table->string('parcel_number')->nullable();
            $table->string('courier_company')->nullable();
            $table->string('firm_name')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('payment_mode')->nullable();
            $table->string('weight')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->date('courier_date')->nullable();
            $table->boolean('is_delivery')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('domestic_couriers');
    }
}
