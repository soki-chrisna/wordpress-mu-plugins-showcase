<?php

// Minimal fallback for standalone runs. WP_HOOKS_FILE selects WordPress core instead.
function add_filter($hook, $callback, $priority = 10, $accepted = 1)
{
    $GLOBALS['wp_filter'][$hook][$priority][] = [$callback, $accepted];
}

function add_action(...$args)
{
    add_filter(...$args);
}

function apply_filters($hook, $value, ...$args)
{
    $GLOBALS['wp_current_filter'][] = $hook;
    try {
        $groups = $GLOBALS['wp_filter'][$hook] ?? [];
        ksort($groups);
        foreach ($groups as $callbacks) {
            foreach ($callbacks as [$callback, $accepted]) {
                $value = $callback(...array_slice([$value, ...$args], 0, $accepted));
            }
        }
        return $value;
    } finally {
        array_pop($GLOBALS['wp_current_filter']);
    }
}

function do_action($hook, ...$args)
{
    apply_filters($hook, ...($args ?: ['']));
}

function doing_filter($hook)
{
    return in_array($hook, $GLOBALS['wp_current_filter'] ?? [], true);
}

function doing_action($hook)
{
    return doing_filter($hook);
}
