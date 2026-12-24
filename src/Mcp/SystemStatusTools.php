<?php

namespace Xolli\SystemStatusMonitor\Mcp;

use Xolli\PelicanMcp\Mcp\ToolContext;
use Xolli\PelicanMcp\Mcp\Tools\ToolGroup;
use Xolli\SystemStatusMonitor\Services\NodeStatsService;
use Xolli\SystemStatusMonitor\Services\SystemInfoService;
use Xolli\SystemStatusMonitor\Support\Permissions;

/** System Status tools for the Pelican MCP plugin, added through its documented extension point. */
final class SystemStatusTools extends ToolGroup
{
    public function tools(): array
    {
        return [
            $this->tool('system_status', 'Host and node health', 'Live CPU, memory, swap, disk, load and uptime of the panel host, plus every node through Wings when the account may list nodes.',
                'admin:read', [
                    'nodes' => self::bool('Include the nodes (default true).'),
                ], [], fn (array $a, ToolContext $ctx) => $this->status($a, $ctx), [
                    'readOnly' => true,
                    'visible' => fn (ToolContext $ctx) => Permissions::canView($ctx->user),
                ]),
        ];
    }

    private function status(array $a, ToolContext $ctx): array
    {
        $result = ['panel' => SystemInfoService::getSystemInfo()];

        if (($a['nodes'] ?? true) !== false) {
            $result['nodes'] = Permissions::canViewNodes($ctx->user)
                ? NodeStatsService::all()
                : 'Your panel account may not list nodes (missing "View list" on nodes).';
        }

        return $result;
    }
}
