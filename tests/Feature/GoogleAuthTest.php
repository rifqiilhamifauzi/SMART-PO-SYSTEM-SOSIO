<?php

namespace Tests\Feature;

use App\Models\CampusLocation;
use App\Models\Store;
use App\Models\StoreCategory;
use App\Models\StoreVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use DatabaseTransactions;

    public function test_register_page_loads_clean_and_professional(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    public function test_standard_user_registration_creates_buyer_account(): void
    {
        $email = 'mhs.' . uniqid() . '@uinsgd.ac.id';

        $response = $this->post('/register', [
            'name' => 'Ahmad Mahasiswa UIN',
            'email' => $email,
            'phone' => '081234567899',
            'nim' => '1217050999',
            'major' => 'Teknik Informatika',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'user',
            'nim' => '1217050999',
        ]);
    }

    public function test_registered_user_can_submit_store_registration_for_admin_verification(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $category = StoreCategory::first() ?? StoreCategory::create(['name' => 'Kuliner', 'slug' => 'kuliner', 'icon' => 'utensils']);
        $location = CampusLocation::first() ?? CampusLocation::create(['name' => 'Kantin GSG', 'code' => 'GSG-01', 'building_name' => 'Gedung GSG', 'campus_area' => 'Kampus 1', 'is_active' => true]);

        $storeData = [
            'name' => 'Usaha PreOrder ' . uniqid(),
            'type' => 'student', // Wirausaha Mahasiswa
            'store_category_id' => $category->id,
            'campus_location_id' => $location->id,
            'description' => 'Menyediakan aneka rice bowl dan camilan homemade halal.',
            'phone' => '081298765432',
            'whatsapp_number' => '081298765432',
            'booth_number' => 'Lobi GSG Stand 02',
            'estimated_prep_time' => '1 Hari Sebelum (H-1)',
            'student_id_number' => '1217050123',
            'notes' => 'Siap mulai berjualan segera.',
        ];

        $response = $this->actingAs($user)->post('/store/register', $storeData);
        $response->assertRedirect(route('open-store.status'));

        // Check seller_applications is created
        $this->assertDatabaseHas('seller_applications', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_approve_store_registration(): void
    {
        $admin = User::where('role', 'super_admin')->first() ?? User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'super_admin']);
        $user = User::factory()->create(['role' => 'user']);
        $category = StoreCategory::first() ?? StoreCategory::create(['name' => 'Kuliner', 'slug' => 'kuliner', 'icon' => 'utensils']);
        $location = CampusLocation::first() ?? CampusLocation::create(['name' => 'Kantin GSG', 'code' => 'GSG-01', 'building_name' => 'Gedung GSG', 'campus_area' => 'Kampus 1', 'is_active' => true]);

        $store = Store::create([
            'user_id' => $user->id,
            'name' => 'Kios Kantin ' . uniqid(),
            'slug' => 'kios-kantin-' . uniqid(),
            'type' => 'canteen',
            'store_category_id' => $category->id,
            'campus_location_id' => $location->id,
            'description' => 'Kios kantin resmi GSG',
            'phone' => '0812345678',
            'whatsapp_number' => '0812345678',
            'status' => 'pending',
            'is_open' => false,
            'po_status' => 'closed',
        ]);

        $verification = StoreVerification::create([
            'store_id' => $store->id,
            'student_id_number' => 'KIOS-GSG-01',
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        // Admin approves
        $response = $this->actingAs($admin)->post("/admin/verifications/{$verification->id}/approve", [
            'notes' => 'Dokumen dan izin lokasi disetujui.',
        ]);

        $response->assertRedirect();

        // Verification approved
        $this->assertDatabaseHas('store_verifications', [
            'id' => $verification->id,
            'status' => 'approved',
        ]);

        // Store active & open
        $this->assertDatabaseHas('stores', [
            'id' => $store->id,
            'status' => 'active',
            'is_open' => true,
        ]);

        // User role promoted to seller (seller_store / seller_student)
        $this->assertTrue($user->fresh()->isSeller());
    }
}
