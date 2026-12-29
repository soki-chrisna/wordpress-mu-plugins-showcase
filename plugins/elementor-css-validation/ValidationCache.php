<?php

namespace Showcase\ElementorCss;

defined('ABSPATH') || exit;

final class ValidationCache
{
    private string $prefix;
    private string $reference;
    private string $pointer;
    private string $key;

    public function __construct(string $prefix, string $host, string $uri)
    {
        $baseHash = md5($host . Config::baseUri());
        $this->prefix = $prefix;
        $this->reference = $prefix . $baseHash;
        $this->pointer = 'showcase_css_ref_' . $baseHash;
        $this->key = $prefix . md5($host . $uri);
    }

    public function key(): string
    {
        return $this->key;
    }

    public function resolve($value, $generation)
    {
        if (!is_string($generation) || $generation === '' || $value === $generation
            || $this->reference === $this->key) {
            return $value;
        }
        if (get_transient($this->reference) === $generation) {
            return $generation;
        }

        $prior = get_transient($this->pointer);
        $pattern = '~\A' . preg_quote($this->prefix, '~') . '[0-9a-f]{32}\z~';
        if (!is_string($prior) || $prior === $this->key || !preg_match($pattern, $prior)) {
            return $value;
        }

        return get_transient($prior) === $generation ? $generation : $value;
    }

    public function remember($saved, int $ttl, $generation): void
    {
        if ($ttl > 0 && is_string($saved) && $saved !== ''
            && $saved === $generation && get_transient($this->key) === $saved) {
            set_transient($this->pointer, $this->key, min($ttl, Config::MAX_TTL));
        }
    }
}
