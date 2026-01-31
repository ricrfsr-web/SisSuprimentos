<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use App\Http\Middleware\VerifyCsrfToken as AppVerifyCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as IlluminateVerifyCsrfToken;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        // Disable CSRF verification during tests to avoid 419 errors where tests use HTTP verbs directly.
        $this->withoutMiddleware(AppVerifyCsrfToken::class);
        $this->withoutMiddleware(IlluminateVerifyCsrfToken::class);
    }
}
