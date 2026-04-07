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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('empid', 20)->unique();
            $table->string('fname');
            $table->string('lname');
            $table->string('mname')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('nickname')->nullable();
            $table->string('suffix')->nullable();
            $table->string('salutation')->nullable();
            $table->string('cnumber', 50)->nullable();
            $table->string('pnumber', 50)->nullable();
            $table->string('gender')->nullable();
            $table->date('bdate')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('addr_street')->nullable();
            $table->string('addr_area')->nullable();
            $table->string('addr_city')->nullable();
            $table->string('addr_prov')->nullable();
            $table->string('addr_code')->nullable();
            $table->string('per_street')->nullable();
            $table->string('per_area')->nullable();
            $table->string('per_city')->nullable();
            $table->string('per_prov')->nullable();
            $table->string('per_code')->nullable();
            $table->string('civil_status')->nullable();
            $table->string('spouse')->nullable();
            $table->integer('nationality')->nullable();
            $table->string('religion')->nullable();
            $table->string('bloodtype')->nullable();
            $table->string('height', 11)->nullable()->comment('cm');
            $table->string('weight', 11)->nullable()->comment('kg');
            $table->string('region')->nullable();
            $table->string('pic')->nullable();
            $table->string('tin', 50)->nullable();
            $table->string('sss', 50)->nullable();
            $table->string('philhealth', 50)->nullable();
            $table->string('pag_ibig', 50)->nullable();
            $table->date('tin_date')->nullable();
            $table->date('sss_date')->nullable();
            $table->date('philhealth_date')->nullable();
            $table->date('pag_ibig_date')->nullable();
            $table->integer('bankid')->nullable();
            $table->string('bank_account', 50)->nullable();
            $table->string('passport', 50)->nullable();
            $table->string('driver_licence', 50)->nullable();
            $table->string('prc_licence', 50)->nullable();
            $table->string('emergency_name')->nullable();
            $table->string('emergency_number', 50)->nullable();
            $table->string('relationship', 50)->nullable();
            $table->tinyInteger('role_access')->default(2)->nullable()->comment('Admin = 1, HR = 2, Employee = 3');
            $table->tinyInteger('status')->default(1)->nullable()->comment('active = 1, inactive = 2, resign = 3');
            $table->tinyInteger('iscorp')->default(1)->nullable()->comment('yes = 1, no = 0');
            $table->tinyInteger('isprivacy')->default(1)->nullable()->comment('yes = 1, no = 0');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
