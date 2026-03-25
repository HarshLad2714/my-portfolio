<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_portfolio_routes_are_registered(): void
    {
        foreach (['home', 'about', 'projects', 'experience', 'education', 'contact', 'contact.store'] as $name) {
            $this->assertTrue(Route::has($name), "Missing route: {$name}");
        }
    }
}
