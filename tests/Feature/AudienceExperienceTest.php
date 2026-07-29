<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AudienceExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_visit_opens_the_privacy_and_compliance_experience(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Your Outsourced Privacy & Compliance Legal Department')
            ->assertDontSee('Dr. Jephnei Orina')
            ->assertSeeText('Immigration Overview')
            ->assertSee(route('immigration.index', ['experience' => 'individual']), false);

        $this->assertSame('business', session('visitor_audience'));
    }

    public function test_individual_is_routed_to_an_immigration_only_experience(): void
    {
        $this->post('/audience', ['audience' => 'individual'])
            ->assertRedirect(route('immigration.index'));

        $this->withSession(['visitor_audience' => 'individual'])
            ->get(route('immigration.index'))
            ->assertOk()
            ->assertSee('Immigration')
            ->assertSee('/privacy-compliance', false)
            ->assertSeeText('Subscription Plans')
            ->assertSee(route('subscriptions', ['experience' => 'business']), false);

        $this->withSession(['visitor_audience' => 'individual'])
            ->get(route('privacy-compliance.index'))
            ->assertRedirect(route('immigration.index'));
    }

    public function test_business_is_routed_to_a_compliance_only_experience(): void
    {
        $this->post('/audience', ['audience' => 'business'])
            ->assertRedirect(route('privacy-compliance.index'));

        $this->withSession(['visitor_audience' => 'business'])
            ->get(route('privacy-compliance.index'))
            ->assertOk()
            ->assertSee('Privacy')
            ->assertSee('/immigration', false)
            ->assertDontSee('Privacy &amp; Compliance Overview', false);

        $this->withSession(['visitor_audience' => 'business'])
            ->get(route('immigration.index'))
            ->assertRedirect(route('privacy-compliance.index'));
    }

    public function test_a_visitor_can_confirm_switching_to_the_other_experience(): void
    {
        $this->withSession(['visitor_audience' => 'business'])
            ->patch(route('audience.switch'))
            ->assertRedirect(route('immigration.index'));

        $this->assertSame('individual', session('visitor_audience'));
    }

    public function test_immigration_navigation_link_enters_the_requested_immigration_page(): void
    {
        $this->withSession(['visitor_audience' => 'business'])
            ->get(route('immigration.family', ['experience' => 'individual']))
            ->assertOk()
            ->assertSeeText('Family Immigration');

        $this->assertSame('individual', session('visitor_audience'));
    }
}
