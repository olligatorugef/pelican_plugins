<?php

namespace Xolli\SystemStatusMonitor\Providers;

use Illuminate\Support\ServiceProvider;
use Xolli\SystemStatusMonitor\Mcp\SystemStatusTools;
use Xolli\SystemStatusMonitor\Support\Permissions;

class SystemStatusMonitorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Our role permission, in Admin → Roles next to the panel's own.
        Permissions::register();

        // Names our permission group in Admin → Roles (merged into the panel's admin/role.php).
        $this->callAfterResolving('translator', function ($translator) {
            $translator->addPath(dirname(__DIR__, 2) . '/resources/panel-lang');
        });
    }

    public function boot(): void
    {
        // With the Pelican MCP plugin installed, add our tool through its documented extension point.
        $registry = 'Xolli\\PelicanMcp\\Mcp\\ToolRegistry';
        if (class_exists($registry) && property_exists($registry, 'groups') && !in_array(SystemStatusTools::class, $registry::$groups, true)) {
            $registry::$groups[] = SystemStatusTools::class;
        }
    }
}
