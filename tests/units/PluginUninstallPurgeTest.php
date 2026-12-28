<?php

/**
 * -------------------------------------------------------------------------
 * Uninstall plugin for GLPI
 * -------------------------------------------------------------------------
 *
 * LICENSE
 *
 * This file is part of Uninstall.
 *
 * Uninstall is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * Uninstall is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Uninstall. If not, see <http://www.gnu.org/licenses/>.
 * -------------------------------------------------------------------------
 * @copyright Copyright (C) 2015-2023 by Teclib'.
 * @license   GPLv2 https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://github.com/pluginsGLPI/uninstall
 * -------------------------------------------------------------------------
 */

namespace GlpiPlugin\Uninstall\Tests\Units;

use Computer;
use Database;
use DatabaseInstance;
use Glpi\Tests\DbTestCase;
use Item_Process;
use PluginUninstallModel;
use PluginUninstallUninstall;
use Transfer;

class PluginUninstallPurgeTest extends DbTestCase
{
    private function uninstallAndCount(int $processes, int $instances): array
    {
        // Only set by the plugin init when the plugin was already active at boot, which is not the case on a fresh install
        $GLOBALS['UNINSTALL_DIRECT_CONNECTIONS_TYPE'] ??= ['Monitor', 'Peripheral', 'Phone', 'Printer'];

        $this->login();
        $entity   = getItemByTypeName('Entity', '_test_root_entity', true);
        $transfer = $this->createItem(Transfer::class, ['name' => 'Test transfer']);
        $model    = $this->createItem(PluginUninstallModel::class, [
            'name'                  => 'Test model',
            'types_id'              => PluginUninstallModel::TYPE_MODEL_UNINSTALL,
            'transfers_id'          => $transfer->getID(),
            'states_id'             => 0,
            'comment'               => '',
            'raz_processes'         => $processes,
            'raz_databaseinstances' => $instances,
        ]);
        $ids = [];
        foreach (['target', 'other'] as $name) {
            $c = $this->createItem(Computer::class, ['name' => $name, 'entities_id' => $entity]);
            $ids[$name] = $c->getID();
            foreach ([1, 2] as $n) {
                $this->createItem(Item_Process::class, ['itemtype' => Computer::class, 'items_id' => $c->getID(), 'cmd' => "p$n", 'pid' => $n, 'is_dynamic' => 1]);
                $i = $this->createItem(DatabaseInstance::class, ['name' => "$name$n", 'entities_id' => $entity, 'itemtype' => Computer::class, 'items_id' => $c->getID(), 'is_dynamic' => 1]);
                $this->createItem(Database::class, ['name' => "db$name$n", 'databaseinstances_id' => $i->getID(), 'entities_id' => $entity]);
            }
        }
        ob_start();
        PluginUninstallUninstall::uninstall('Computer', $model->getID(), ['Computer' => [$ids['target'] => $ids['target']]], '');
        ob_end_clean();

        // [processes, database instances, databases] left on each computer
        $counts = [];
        foreach ($ids as $name => $id) {
            $crit = ['itemtype' => 'Computer', 'items_id' => $id];
            $counts[$name] = [
                countElementsInTable('glpi_items_processes', $crit),
                countElementsInTable('glpi_databaseinstances', $crit),
                countElementsInTable('glpi_databases', ['name' => ["db{$name}1", "db{$name}2"]]),
            ];
        }

        return $counts;
    }

    public function testBothOptionsPurgeOnlyTheUninstalledItem(): void
    {
        $this->assertSame(['target' => [0, 0, 0], 'other' => [2, 2, 2]], $this->uninstallAndCount(1, 1));
    }

    public function testOnlyProcessesArePurged(): void
    {
        $this->assertSame(['target' => [0, 2, 2], 'other' => [2, 2, 2]], $this->uninstallAndCount(1, 0));
    }

    public function testOnlyDatabaseInstancesArePurged(): void
    {
        $this->assertSame(['target' => [2, 0, 0], 'other' => [2, 2, 2]], $this->uninstallAndCount(0, 1));
    }

    public function testNothingIsPurgedWhenDisabled(): void
    {
        $this->assertSame(['target' => [2, 2, 2], 'other' => [2, 2, 2]], $this->uninstallAndCount(0, 0));
    }

    public function testOptionsAreInTheFormAndSearchOptions(): void
    {
        $this->login();
        $model = new PluginUninstallModel();
        $model->getEmpty();
        ob_start();
        $model->showPartFormUninstall();
        $html = ob_get_clean();
        $this->assertStringContainsString("name='raz_processes'", str_replace('"', "'", $html));
        $this->assertStringContainsString("name='raz_databaseinstances'", str_replace('"', "'", $html));
        $this->assertCount(2, array_filter($model->rawSearchOptions(), fn($o) => in_array($o['field'] ?? '', ['raz_processes', 'raz_databaseinstances'])));
    }
}
