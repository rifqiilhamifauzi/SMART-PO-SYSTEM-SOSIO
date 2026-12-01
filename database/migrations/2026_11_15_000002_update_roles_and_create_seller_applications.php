<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update users table with string role and is_active flag
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('user')->change();
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });

        // Migrate existing roles to new standard roles
        DB::table('users')->where('role', 'admin')->update(['role' => 'super_admin']);
        DB::table('users')->where('role', 'buyer')->update(['role' => 'user']);
        DB::table('users')->where('role', 'seller')->update(['role' => 'seller_store']);

        // Check if there are student sellers based on stores type
        $studentUserIds = DB::table('stores')->where('type', 'student')->pluck('user_id');
        if ($studentUserIds->isNotEmpty()) {
            DB::table('users')->whereIn('id', $studentUserIds)->update(['role' => 'seller_student']);
        }

        // 2. Create seller_applications table
        if (!Schema::hasTable('seller_applications')) {
            Schema::create('seller_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->enum('seller_type', ['seller_store', 'seller_student'])->default('seller_student');
                $table->string('store_name');
                $table->foreignId('store_category_id')->nullable()->constrained('store_categories')->nullOnDelete();
                $table->foreignId('campus_location_id')->nullable()->constrained('campus_locations')->nullOnDelete();
                $table->string('booth_number')->nullable();
                $table->text('description')->nullable();
                $table->string('whatsapp', 30);
                $table->string('phone', 30)->nullable();
                $table->string('logo')->nullable();
                $table->string('banner')->nullable();
                $table->json('additional_data')->nullable(); // NIM, Program Studi, Fakultas, KTM, etc.
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
                $table->text('rejection_reason')->nullable();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'status']);
                $table->index('seller_type');
            });
        }

        // 3. Add application_id to stores if not exists
        if (Schema::hasTable('stores') && !Schema::hasColumn('stores', 'application_id')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->foreignId('application_id')->nullable()->after('user_id')
                    ->constrained('seller_applications')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('stores', 'application_id')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->dropForeign(['application_id']);
                $table->dropColumn('application_id');
            });
        }

        Schema::dropIfExists('seller_applications');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};

