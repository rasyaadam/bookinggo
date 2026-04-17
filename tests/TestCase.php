<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase; // Import the trait
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use App\Http\Middleware\VerifyCsrfToken; // Import VerifyCsrfToken

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase; // Use the trait to refresh the database before each test

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling(); // Uncomment to get detailed error messages
        $this->withoutMiddleware(VerifyCsrfToken::class); // Disable CSRF for all tests
    }
}