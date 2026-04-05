<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('domains_servers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->date('start_date')->nullable();
            $table->date('expiration_date')->nullable();
            $table->string('domain_ownership')->nullable();
            $table->decimal('domain_amount', 10, 2)->nullable();
            $table->string('phone')->nullable();
            $table->string('client_id')->nullable();
            $table->string('server_ownership')->nullable();
            $table->date('server_expiration')->nullable();
            $table->decimal('server_amount', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('domains_servers');
    }
};
