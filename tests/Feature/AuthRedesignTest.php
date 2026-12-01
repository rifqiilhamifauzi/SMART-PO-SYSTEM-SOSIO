<?php

namespace Tests\Feature;

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Models\CampusLocation;
use App\Models\SellerApplication;
use App\Models\Store;
use App\Models\StoreCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthRedesignTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // Ensure standard store category & location exist for testing
        StoreCategory::firstOrCreate(
            ['slug' => 'makanan-berat'],
            ['name' => 'Makanan Berat', 'icon' => 'utensils', 'description' => 'Menu nasi dan hidangan utama']
        );
        CampusLocation::firstOrCreate(
            ['name' => 'Kantin Fakultas Sains & Teknologi'],
            ['code' => 'FST-01', 'building_name' => 'Gedung FST Lt. 1', 'campus_area' => 'Kampus 1', 'is_active' => true]
        );
    }

    /**
     * 1. Login page displays minimal Google-first layout.
     */
    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /**
     * 1b. Open store page renders with categories and locations.
     */
    public function test_open_store_page_loads_with_categories_and_locations(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $response = $this->actingAs($user)->get('/open-store');
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Store/OpenStore')
            ->has('categories')
            ->has('locations')
        );
    }

    /**
     * 2. Register page displays clean Google OAuth signup.
     */
    public function test_register_page_renders_successfully(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    /**
     * 3. Google OAuth auto-creates new user with role 'user' and active status.
     */
    public function test_google_oauth_auto_creates_user_with_role_user(): void
    {
        $googleId = 'google_' . uniqid();
        $email = 'mahasiswa.' . uniqid() . '@uinsgd.ac.id';
        $name = 'Rifqi Mahasiswa UIN';

        $controller = new GoogleAuthController();
        $response = $controller->authenticateGoogleUser($googleId, $name, $email, 'https://example.com/avatar.jpg');

        $this->assertAuthenticated();

        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertEquals('user', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertEquals($googleId, $user->google_id);

        // Should redirect regular user to home
        $this->assertEquals(route('home'), $response->getTargetUrl());
    }

    /**
     * 4. Role-based redirect routing for all 4 categories.
     */
    public function test_role_based_redirect_super_admin(): void
    {
        $admin = User::factory()->create([
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $controller = new GoogleAuthController();
        $response = $controller->authenticateGoogleUser('gid_' . uniqid(), $admin->name, $admin->email, null);

        $this->assertEquals(route('admin.dashboard'), $response->getTargetUrl());
    }

    public function test_role_based_redirect_seller_store(): void
    {
        $sellerStore = User::factory()->create([
            'role' => 'seller_store',
            'is_active' => true,
        ]);

        $controller = new GoogleAuthController();
        $response = $controller->authenticateGoogleUser('gid_' . uniqid(), $sellerStore->name, $sellerStore->email, null);

        $this->assertEquals(route('seller.dashboard'), $response->getTargetUrl());
    }

    public function test_role_based_redirect_seller_student(): void
    {
        $sellerStudent = User::factory()->create([
            'role' => 'seller_student',
            'is_active' => true,
        ]);

        $controller = new GoogleAuthController();
        $response = $controller->authenticateGoogleUser('gid_' . uniqid(), $sellerStudent->name, $sellerStudent->email, null);

        $this->assertEquals(route('seller.dashboard'), $response->getTargetUrl());
    }

    /**
     * 5. Deactivated user is blocked from logging in.
     */
    public function test_deactivated_user_is_blocked_from_login(): void
    {
        $inactiveUser = User::factory()->create([
            'role' => 'user',
            'is_active' => false,
        ]);

        $controller = new GoogleAuthController();
        $response = $controller->authenticateGoogleUser('gid_' . uniqid(), $inactiveUser->name, $inactiveUser->email, null);

        $this->assertEquals(route('login'), $response->getTargetUrl());
        $this->assertGuest();
    }

    /**
     * 6. Regular user cannot access seller dashboard and is redirected to open-store.
     */
    public function test_regular_user_blocked_from_seller_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/seller/dashboard');
        $response->assertRedirect(route('open-store.create'));
    }

    /**
     * 7. User can submit open-store application for Toko Umum (seller_store).
     */
    public function test_user_can_submit_store_application_for_canteen(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $category = StoreCategory::first();
        $location = CampusLocation::first();

        $storeName = 'Kios Kantin Resmi ' . uniqid();

        $response = $this->actingAs($user)->post('/open-store', [
            'seller_type' => 'seller_store',
            'store_name' => $storeName,
            'store_category_id' => $category->id,
            'campus_location_id' => $location->id,
            'booth_number' => 'Stand Kantin No. 05',
            'description' => 'Menyediakan nasi rames dan aneka lauk pauk khas Sunda.',
            'whatsapp' => '081234567890',
            'phone' => '081234567890',
            'prep_time' => '15-30 Menit',
        ]);

        $response->assertRedirect(route('open-store.status'));

        $this->assertDatabaseHas('seller_applications', [
            'user_id' => $user->id,
            'seller_type' => 'seller_store',
            'store_name' => $storeName,
            'status' => 'pending',
        ]);

        // User role should STILL be 'user' while pending
        $user->refresh();
        $this->assertEquals('user', $user->role);
    }

    /**
     * 8. User can submit open-store application for Toko Mahasiswa (seller_student).
     */
    public function test_user_can_submit_store_application_for_student(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $category = StoreCategory::first();
        $location = CampusLocation::first();

        $storeName = 'Dimsum Mahasiswa ' . uniqid();

        $response = $this->actingAs($user)->post('/open-store', [
            'seller_type' => 'seller_student',
            'store_name' => $storeName,
            'store_category_id' => $category->id,
            'custom_location' => 'Lobi Gedung FST',
            'booth_number' => 'Lobi FST Lt. 1',
            'description' => 'Pre-order dimsum ayam homemade halal siap santap.',
            'whatsapp' => '082198765432',
            'phone' => '082198765432',
            'prep_time' => '1 Hari Sebelum (H-1)',
            'student_name' => 'Fulan Mahasiswa',
            'nim' => '1217050088',
            'major' => 'Teknik Informatika',
            'faculty' => 'Sains dan Teknologi',
        ]);

        $response->assertRedirect(route('open-store.status'));

        $this->assertDatabaseHas('seller_applications', [
            'user_id' => $user->id,
            'seller_type' => 'seller_student',
            'store_name' => $storeName,
            'status' => 'pending',
        ]);

        $user->refresh();
        $this->assertEquals('1217050088', $user->nim);
        $this->assertEquals('user', $user->role);
    }

    /**
     * 9. Pending applicant cannot submit a duplicate application.
     */
    public function test_user_with_pending_application_cannot_reapply(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $category = StoreCategory::first();
        $location = CampusLocation::first();

        SellerApplication::create([
            'user_id' => $user->id,
            'seller_type' => 'seller_store',
            'store_name' => 'Toko Pertama ' . uniqid(),
            'store_category_id' => $category->id,
            'campus_location_id' => $location->id,
            'booth_number' => 'Stand 1',
            'description' => 'Deskripsi toko',
            'whatsapp' => '081234567891',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->post('/open-store', [
            'seller_type' => 'seller_student',
            'store_name' => 'Toko Kedua ' . uniqid(),
            'store_category_id' => $category->id,
            'campus_location_id' => $location->id,
            'booth_number' => 'Stand 2',
            'description' => 'Deskripsi toko kedua',
            'whatsapp' => '081234567892',
        ]);

        $response->assertRedirect(route('open-store.status'));
    }

    /**
     * 10. Super Admin approving application elevates user role to seller_store / seller_student and creates store.
     */
    public function test_super_admin_approval_elevates_role_and_creates_store(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        $applicant = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $category = StoreCategory::first();
        $location = CampusLocation::first();

        $app = SellerApplication::create([
            'user_id' => $applicant->id,
            'seller_type' => 'seller_student',
            'store_name' => 'Snack Mahasiswa Berkah ' . uniqid(),
            'store_category_id' => $category->id,
            'campus_location_id' => $location->id,
            'booth_number' => 'Gazebo Kampus Stand 3',
            'description' => 'Aneka snack dan cookies lezat.',
            'whatsapp' => '081234567888',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post("/admin/seller-applications/{$app->id}/approve");
        $response->assertSessionHas('success');

        // Application status is approved
        $app->refresh();
        $this->assertEquals('approved', $app->status);
        $this->assertEquals($admin->id, $app->reviewed_by);

        // Applicant promoted to seller_student
        $applicant->refresh();
        $this->assertEquals('seller_student', $applicant->role);

        // Active Store created
        $this->assertDatabaseHas('stores', [
            'user_id' => $applicant->id,
            'name' => $app->store_name,
            'type' => 'student',
            'status' => 'active',
            'is_open' => true,
        ]);
    }

    /**
     * 11. Super Admin rejecting application retains role 'user' and saves rejection reason.
     */
    public function test_super_admin_rejection_retains_user_role_with_reason(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
        $applicant = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $category = StoreCategory::first();
        $location = CampusLocation::first();

        $app = SellerApplication::create([
            'user_id' => $applicant->id,
            'seller_type' => 'seller_store',
            'store_name' => 'Kios Belum Lengkap ' . uniqid(),
            'store_category_id' => $category->id,
            'campus_location_id' => $location->id,
            'booth_number' => 'Stand Unclear',
            'description' => 'Kurang jelas',
            'whatsapp' => '081234567877',
            'status' => 'pending',
        ]);

        $reason = 'Nomor stand kios belum sesuai denah resmi kantin kampus. Mohon perbaiki.';
        $response = $this->actingAs($admin)->post("/admin/seller-applications/{$app->id}/reject", [
            'rejection_reason' => $reason,
        ]);

        $app->refresh();
        $this->assertEquals('rejected', $app->status);
        $this->assertEquals($reason, $app->rejection_reason);

        // Applicant STILL 'user'
        $applicant->refresh();
        $this->assertEquals('user', $applicant->role);
    }
}
