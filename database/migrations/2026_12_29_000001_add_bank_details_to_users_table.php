<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'bank_account_holder')) {
                $table->string('bank_account_holder', 150)->nullable()->after('razorpay_customer_id');
            }
            if (!Schema::hasColumn('users', 'bank_name')) {
                $table->string('bank_name', 150)->nullable()->after('bank_account_holder');
            }
            if (!Schema::hasColumn('users', 'bank_account_number')) {
                $table->string('bank_account_number', 40)->nullable()->after('bank_name');
            }
            if (!Schema::hasColumn('users', 'bank_ifsc_code')) {
                $table->string('bank_ifsc_code', 20)->nullable()->after('bank_account_number');
            }
            if (!Schema::hasColumn('users', 'bank_branch_name')) {
                $table->string('bank_branch_name', 150)->nullable()->after('bank_ifsc_code');
            }
            if (!Schema::hasColumn('users', 'upi_id')) {
                $table->string('upi_id', 120)->nullable()->after('bank_branch_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'bank_account_holder',
                'bank_name',
                'bank_account_number',
                'bank_ifsc_code',
                'bank_branch_name',
                'upi_id',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
