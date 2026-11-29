<?php

namespace Tests\Feature;

use Carbon\CarbonImmutable;
use Tests\TestCase;

class AdventTest extends TestCase
{
    private int $year;

    protected function setUp(): void
    {
        parent::setUp();

        $this->year = (int) date('Y');
        config(['advent.year' => $this->year]);
    }

    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();

        parent::tearDown();
    }

    public function test_a_future_door_is_forbidden_using_the_visitors_timezone(): void
    {
        CarbonImmutable::setTestNow("{$this->year}-12-01 00:30:00 UTC");

        $this->withUnencryptedCookie('tz', 'America/Los_Angeles')
            ->get('/games/1')
            ->assertForbidden();
    }

    public function test_door_unlocks_at_midnight_in_the_visitors_timezone(): void
    {
        CarbonImmutable::setTestNow("{$this->year}-12-01 08:00:00 UTC");

        $this->withUnencryptedCookie('tz', 'America/Los_Angeles')
            ->get('/games/1')
            ->assertOk()
            ->assertSee('Gift Catch')
            ->assertDontSee('Cookie Pop');
    }

    public function test_calendar_links_only_to_unlocked_doors(): void
    {
        CarbonImmutable::setTestNow("{$this->year}-12-02 00:30:00 UTC");

        $this->withUnencryptedCookie('tz', 'America/Los_Angeles')
            ->get('/')
            ->assertOk()
            ->assertSee('href="'.url('/games/1').'"', false)
            ->assertDontSee('href="'.url('/games/2').'"', false)
            ->assertDontSee('Cookie Pop');
    }

    public function test_invalid_timezone_uses_utc_fallback(): void
    {
        CarbonImmutable::setTestNow("{$this->year}-11-30 23:30:00 UTC");

        $this->withUnencryptedCookie('tz', 'Not/A_Timezone')
            ->get('/games/1')
            ->assertForbidden();
    }

    public function test_day_numbers_outside_the_calendar_return_not_found(): void
    {
        CarbonImmutable::setTestNow("{$this->year}-12-31 12:00:00 UTC");

        $this->withUnencryptedCookie('tz', 'UTC')->get('/games/0')->assertNotFound();
        $this->withUnencryptedCookie('tz', 'UTC')->get('/games/32')->assertNotFound();
    }
}