<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorGroveInstantNavigationTest extends TestCase
{
    use RefreshDatabase;

    private const ASSET = 'assets/js/calculatorgrove-intent-v167.js';

    public function test_intent_hints_are_off_by_default_and_do_not_change_robots(): void
    {
        config(['rapidcalc_admin.indexable' => true, 'calculatorgrove_navigation.intent_prefetch' => false]);
        $this->get('/')->assertOk()
            ->assertSee('content="index,follow"', false)
            ->assertDontSee(self::ASSET, false);
    }

    public function test_opt_in_guests_receive_deferred_script_on_indexable_page(): void
    {
        config(['rapidcalc_admin.indexable' => true, 'calculatorgrove_navigation.intent_prefetch' => true]);
        $this->get('/')->assertOk()->assertSee(self::ASSET, false);
    }

    public function test_signed_in_user_and_staging_do_not_receive_script(): void
    {
        config(['rapidcalc_admin.indexable' => false, 'calculatorgrove_navigation.intent_prefetch' => true]);
        $this->get('/')->assertOk()->assertDontSee(self::ASSET, false);
        config(['rapidcalc_admin.indexable' => true]);
        $this->actingAs(User::factory()->create())->get('/')->assertOk()
            ->assertDontSee(self::ASSET, false);
    }
}
