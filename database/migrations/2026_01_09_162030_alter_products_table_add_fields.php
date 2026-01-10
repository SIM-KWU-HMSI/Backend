<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // kalau kolom lama beda nama, sesuaikan ya

            if (!Schema::hasColumn('products', 'name')) {
                $table->string('name')->after('id');
            }

            if (!Schema::hasColumn('products', 'category')) {
                $table->string('category')->nullable()->after('name');
            }

            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable()->after('category');
            }

            if (!Schema::hasColumn('products', 'price')) {
                $table->unsignedBigInteger('price')->default(0)->after('description');
            }

            if (!Schema::hasColumn('products', 'stock')) {
                $table->unsignedInteger('stock')->default(0)->after('price');
            }

            if (!Schema::hasColumn('products', 'image_url')) {
                $table->string('image_url')->nullable()->after('stock');
            }

            if (!Schema::hasColumn('products', 'is_promo')) {
                $table->boolean('is_promo')->default(false)->after('image_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'is_promo')) $table->dropColumn('is_promo');
            if (Schema::hasColumn('products', 'image_url')) $table->dropColumn('image_url');
            if (Schema::hasColumn('products', 'stock')) $table->dropColumn('stock');
            if (Schema::hasColumn('products', 'price')) $table->dropColumn('price');
            if (Schema::hasColumn('products', 'description')) $table->dropColumn('description');
            if (Schema::hasColumn('products', 'category')) $table->dropColumn('category');
            // name biasanya jangan dihapus kalau sudah dipakai
        });
    }
};
