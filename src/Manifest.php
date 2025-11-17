<?php

declare(strict_types=1);

namespace BlackCat\Frontend\Catalog;

/**
 * Auto-generated descriptor stub to anchor blackcat-frontend-catalog source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-frontend-catalog';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'FE module descriptions & assets.',
            'integrations' => 'Provides imagery + descriptions of UI modules for AI/humans selecting front-end surfaces.',
            'status' => 'bootstrap',
        ];
    }
}
