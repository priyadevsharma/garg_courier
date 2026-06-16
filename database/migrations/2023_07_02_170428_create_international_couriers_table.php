<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInternationalCouriersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('international_couriers', function (Blueprint $table) {
            $table->id();
            $table->string('parcel_number')->nullable();
            $table->string('courier_company')->nullable();
            $table->string('firm_name')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('sender_name')->nullable();
            $table->string('sender_address')->nullable();
            $table->string('receiver_name')->nullable();
            $table->string('receiver_address')->nullable();
            $table->longText('item_details')->nullable();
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
        Schema::dropIfExists('international_couriers');
    }
}
