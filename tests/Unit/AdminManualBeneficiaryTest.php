<?php

namespace Tests\Unit;

use App\Http\Controllers\Admin\AdminBeneficiaryController;
use App\Models\Admin;
use App\Models\Beneficia;
use App\Models\Personal;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AdminManualBeneficiaryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        Schema::create('personals', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('beneficias', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('personal_id')->nullable();
            $table->string('bank')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('beneficiary_name')->nullable();
            $table->string('first_names')->nullable();
            $table->string('last_name')->nullable();
            $table->string('type')->nullable();
            $table->string('country')->nullable();
            $table->string('currency')->nullable();
            $table->string('transfer_method')->nullable();
            $table->string('bank_code')->nullable();
            $table->string('sort_code')->nullable();
            $table->string('swift_bic')->nullable();
            $table->string('alias')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('default_reference')->nullable();
            $table->string('recipient_id')->nullable();
            $table->string('account_id')->nullable();
            $table->string('unique_reference')->nullable();
            $table->string('customer_reference')->nullable();
            $table->string('mode')->nullable();
            $table->string('provider')->nullable();
            $table->timestamps();
        });

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        Schema::create('admin_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id');
            $table->string('activity');
            $table->string('ip_address');
            $table->text('device');
            $table->timestamps();
        });

        DB::table('currencies')->insert([
            'code' => 'CAD',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = new Admin();
        $admin->id = 1;
        Auth::guard('admin')->setUser($admin);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('admin_activity_logs');
        Schema::dropIfExists('admins');
        Schema::dropIfExists('beneficias');
        Schema::dropIfExists('currencies');
        Schema::dropIfExists('personals');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_admin_can_manually_add_an_unverified_business_beneficiary(): void
    {
        $user = User::create(['email' => 'business@example.com']);

        $response = app(AdminBeneficiaryController::class)->storeBusiness(
            $this->validRequest(),
            (string) $user->id
        );

        $beneficiary = Beneficia::firstOrFail();
        $this->assertSame('manual', $beneficiary->provider);
        $this->assertSame('live', $beneficiary->mode);
        $this->assertSame((string) $user->id, (string) $beneficiary->user_id);
        $this->assertNull($beneficiary->personal_id);
        $this->assertNotEmpty($beneficiary->recipient_id);
        $this->assertSame('Manual beneficiary added. Account ownership has not been validated.', session('success'));
        $this->assertDatabaseCount('admin_activity_logs', 1);
        $this->assertSame(1, Beneficia::count());
    }

    public function test_admin_can_manually_add_an_unverified_personal_beneficiary(): void
    {
        $personal = Personal::create(['email' => 'personal@example.com']);

        app(AdminBeneficiaryController::class)->storePersonal(
            $this->validRequest(),
            (string) $personal->id
        );

        $beneficiary = Beneficia::firstOrFail();
        $this->assertSame((string) $personal->id, (string) $beneficiary->personal_id);
        $this->assertNull($beneficiary->user_id);
        $this->assertSame('manual', $beneficiary->provider);
    }

    public function test_manual_entry_requires_admin_acknowledgement_that_details_are_unverified(): void
    {
        $user = User::create(['email' => 'business@example.com']);
        $request = $this->validRequest();
        $request->request->remove('unverified_acknowledged');

        try {
            app(AdminBeneficiaryController::class)->storeBusiness($request, (string) $user->id);
            $this->fail('Expected unverified-account acknowledgement validation to fail.');
        } catch (ValidationException) {
            $this->assertSame(0, Beneficia::count());
        }
    }

    private function validRequest(): Request
    {
        return Request::create('/admin/manual-beneficiary', 'POST', [
            'type' => 'individual',
            'account_name' => 'Example Recipient',
            'account_number' => '1234567890',
            'bank' => 'Example Bank',
            'country' => 'ca',
            'currency' => 'cad',
            'transfer_method' => 'bank',
            'unverified_acknowledged' => '1',
        ]);
    }
}
