<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('production_expenses', function (Blueprint $table) {
            $table->id('expense_id');
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->date('expense_date');
            $table->string('item_name');
            $table->unsignedBigInteger('amount');
            $table->text('description')->nullable();
            $table->timestamps();

            // optional FK ke users (admin)
            $table->foreign('admin_id')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_expenses');
    }
};
