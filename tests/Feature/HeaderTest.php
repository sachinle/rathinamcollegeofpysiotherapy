<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HeaderTest extends TestCase
{
    public function test_header_renders_common_utility_bar_links_and_actions(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('https://rathinamglobal.edu.in/blog', false)
            ->assertSee(route('contact'), false)
            ->assertSee('https://rathinamglobal.edu.in/storage/assets/rgu-brochure-2027-28.pdf', false)
            ->assertSee('tel:+918448448909', false)
            ->assertSee('+91 844 844 8909')
            ->assertSee('Enquire Now')
            ->assertSee('https://www.rathinamglobaluniversity.org.in/', false)
            ->assertSee('Register - RGUSAT')
            ->assertSee('https://rgpuedu.in/', false)
            ->assertSee('Bangalore Off Campus')
            ->assertSee('https://rathinamglobal.edu.in/admission', false)
            ->assertSee('Apply Now');
    }

    public function test_header_renders_rcp_logo_mega_menus_and_mobile_drawer(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('images/rcp-logo.png', false)
            ->assertSee('data-mega-trigger', false)
            ->assertSee('id="mega-0"', false)
            ->assertSee('id="mega-5"', false)
            ->assertSeeInOrder(['Home', 'About RCP', 'Academics', 'Admissions', 'Infrastructure', 'Campus Life', 'Rathinam Group Institutions'])
            ->assertSee('href="'.route('about').'"', false)
            ->assertSee('href="'.route('academics').'"', false)
            ->assertSee('href="'.route('admission').'"', false)
            ->assertSee('href="'.route('infrastructure').'"', false)
            ->assertSee('href="'.route('events').'"', false)
            ->assertSee(route('gallery'), false)
            ->assertSee(route('achievements'), false)
            ->assertSee(route('careers'), false)
            ->assertSee('id="mobile-menu"', false)
            ->assertSee('data-mobile-menu-open', false);
    }

    #[DataProvider('pageRouteProvider')]
    public function test_all_rcp_pages_render_with_the_header(string $uri): void
    {
        $response = $this->get($uri);

        $response->assertStatus(200)
            ->assertSee('class="site-header site-header--sticky"', false)
            ->assertSee('images/rcp-logo.png', false);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function pageRouteProvider(): array
    {
        return [
            'home' => ['/'],
            'about' => ['/about'],
            'academics' => ['/academics'],
            'infrastructure' => ['/infrastructure'],
            'admission' => ['/admission'],
            'careers' => ['/careers'],
            'contact' => ['/contact-us'],
            'events' => ['/events'],
            'gallery' => ['/gallery'],
            'achievements' => ['/achievements'],
        ];
    }
}
