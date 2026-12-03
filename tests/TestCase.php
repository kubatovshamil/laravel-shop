<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Testing\TestResponse;

abstract class TestCase extends BaseTestCase
{
    /**
     * Laravel's test client не переносит cookies между запросами автоматически.
     * Для сценариев с гостевой корзиной сохраняем session-cookie вручную.
     */
    protected function persistSession(TestResponse $response): TestResponse
    {
        $cookie = $response->getCookie(config('session.cookie'), false);

        if ($cookie !== null) {
            $this->withUnencryptedCookie($cookie->getName(), $cookie->getValue());
        }

        return $response;
    }
}
