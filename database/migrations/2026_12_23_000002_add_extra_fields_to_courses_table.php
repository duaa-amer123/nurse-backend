<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'category_id')) {
                $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('courses', 'instructor')) {
                $table->string('instructor')->nullable();
            }
            if (!Schema::hasColumn('courses', 'rating')) {
                $table->decimal('rating', 3, 2)->default(0);
            }
            if (!Schema::hasColumn('courses', 'category')) {
                $table->string('category')->nullable();
            }
            if (!Schema::hasColumn('courses', 'level')) {
                $table->string('level')->nullable();
            }
        });
    }

    public function down(): void
    {
        // لا نحذف الأعمدة لأن بعضها كان موجوداً أصلاً
    }
};
