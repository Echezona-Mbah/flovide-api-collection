<?php

namespace Tests\Unit;

use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RegistrationCurrencyResolutionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code');
            $table->string('currency');
            $table->string('currency_code');
            $table->timestamps();
        });

        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('currency_code')->nullable();
            $table->string('name');
            $table->string('country_code')->nullable();
            $table->string('country_name')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('currencies');
        Schema::dropIfExists('countries');

        parent::tearDown();
    }

    public function test_it_resolves_currency_from_country_name_or_country_code(): void
    {
        \DB::table('countries')->insert([
            'name' => 'Canada',
            'code' => 'CA',
            'currency' => 'Canadian Dollar',
            'currency_code' => 'CAD',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertSame('CAD', $this->resolveCurrency('Canada'));
        $this->assertSame('CAD', $this->resolveCurrency('ca'));
    }

    public function test_it_uses_the_currencies_country_data_when_country_record_is_missing(): void
    {
        \DB::table('currencies')->insert([
            'code' => 'CAD',
            'currency_code' => 'CAD',
            'name' => 'Canadian Dollar',
            'country_code' => 'CA',
            'country_name' => 'Canada',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertSame('CAD', $this->resolveCurrency('Canada'));
        $this->assertNull($this->resolveCurrency('Unknownland'));
    }

    private function resolveCurrency(string $country): ?string
    {
        $controller = new RegisterController();
        $method = new \ReflectionMethod($controller, 'resolveRegistrationCurrencyCode');

        return $method->invoke($controller, $country);
    }
}
