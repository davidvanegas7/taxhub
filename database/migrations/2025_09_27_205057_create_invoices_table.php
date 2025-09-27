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
        Schema::create('invoices', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->string('external_id')->nullable();   // FE60, FEID38...
            $t->string('cufe')->nullable();
            $t->date('issue_date');
            $t->date('due_date')->nullable();
            $t->string('customer_name');
            $t->string('customer_nit')->nullable();
            $t->decimal('net_amount', 15, 2);
            $t->decimal('vat_amount', 15, 2)->default(0);
            $t->decimal('total_amount', 15, 2);
            $t->json('raw_xml')->nullable();
            $t->string('status')->default('validated'); // validated|draft|error|paid|overdue
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
