<?php

namespace Tests\Feature;

use Tests\TestCase;

class SiteAccessTest extends TestCase
{
    public function test_configured_password_protects_the_website(): void
    {
        config(['site-access.password' => 'review-secret']);

        $this->get('/')->assertRedirect(route('site-access.show'));
        $this->get(route('site-access.show'))->assertOk();
    }

    public function test_correct_password_unlocks_the_session(): void
    {
        config(['site-access.password' => 'review-secret']);

        $this->post(route('site-access.store'), ['password' => 'review-secret'])
            ->assertRedirect(route('home'));

        $this->get('/')->assertOk();
    }

    public function test_incorrect_password_is_rejected(): void
    {
        config(['site-access.password' => 'review-secret']);

        $this->from(route('site-access.show'))
            ->post(route('site-access.store'), ['password' => 'wrong'])
            ->assertRedirect(route('site-access.show'))
            ->assertSessionHasErrors('password');
    }
}
