<?php

namespace App\Services;

use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Кэш каталога с версионной инвалидацией.
 *
 * Ключи API содержат версию, поэтому после изменения товара/категории
 * старые записи просто перестают использоваться и истекают по TTL.
 */
class CatalogCache
{
    public const HOME_KEY = 'catalog.home.v1';

    private const API_VERSION_KEY = 'catalog.api.version';

    /**
     * @param  Closure(): array{categories: mixed, products: mixed}  $resolver
     * @return array{categories: mixed, products: mixed}
     */
    public function rememberHome(Closure $resolver): array
    {
        return Cache::remember(self::HOME_KEY, now()->addMinutes(30), $resolver);
    }

    /**
     * @param  Closure(): array<string, mixed>  $resolver
     * @return array<string, mixed>
     */
    public function rememberApi(string $fingerprint, Closure $resolver): array
    {
        $version = (int) Cache::get(self::API_VERSION_KEY, 1);

        return Cache::remember(
            "catalog.api.v{$version}.{$fingerprint}",
            now()->addMinute(),
            $resolver,
        );
    }

    public function forgetCatalog(): void
    {
        Cache::forget(self::HOME_KEY);
        Cache::forever(self::API_VERSION_KEY, (int) Cache::get(self::API_VERSION_KEY, 1) + 1);
    }
}
