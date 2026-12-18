<?php /** @noinspection PhpMultipleClassesDeclarationsInOneFile */
declare(strict_types=1);
namespace Dgm\UspsSimple\Calc;

use DateTimeImmutable;
use DateTimeZone;

class Cache
{
    public static function noop(): Cache
    {
        $c = new self();
        $c->noop = true;
        return $c;
    }

    public function get(string $key, DateTimeImmutable $now): ?array
    {
        $res = $this->noop ? false : get_transient(self::key($key, $now));
        return $res === false ? null : $res;
    }

    public function set(string $key, DateTimeImmutable $now, array $rates): void
    {
        if (!$this->noop) {
            set_transient(self::key($key, $now), $rates, self::TTL);
        }
    }

    private $noop = false;

    private const KEY_PREFIX = "usps_simple_quote_";
    private const TTL = DAY_IN_SECONDS;

    /**
     * USPS prices change at midnight US Central, so a quote must not outlive the day it was made.
     *
     * @internal
     */
    public static function key(string $k, DateTimeImmutable $now): string
    {
        $day = $now->setTimezone(new DateTimeZone('America/Chicago'))->format('Ymd');
        return self::KEY_PREFIX.$day.'_'.$k;
    }
}