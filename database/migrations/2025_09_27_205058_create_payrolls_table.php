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
        Schema::create('payrolls', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->date('period'); // yyyy-mm-01
            $t->integer('employees');
            $t->decimal('base_wages', 15, 2);
            $t->decimal('social_security', 15, 2);
            $t->decimal('tax_withheld', 15, 2)->default(0);
            $t->decimal('total', 15, 2); // base + cargas
            $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
