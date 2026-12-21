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
use Glpi\Tests\DbTestCase;
use PluginUninstallModel;
use PluginUninstallPreference;
use PluginUninstallUninstall;
use Session;
use Transfer;

class PluginUninstallLocationDropdownTest extends DbTestCase
{
    /**
     * The location dropdown labels must be escaped once: "Garder l'ancien lieu" was
     * displayed as "Garder l&#039;ancien lieu"
     */
    public function testKeepPreviousLocationLabelIsNotDoubleEscaped(): void
    {
        $this->login();
        $_SESSION['glpilanguage'] = Session::loadLanguage('fr_FR');

        $entities_id = $this->getTestRootEntity(true);
        $transfer = $this->createItem(Transfer::class, ['name' => 'Transfer ' . __FUNCTION__]);
        $model = $this->createItem(PluginUninstallModel::class, [
            'name'         => 'Model ' . __FUNCTION__,
            'types_id'     => PluginUninstallModel::TYPE_MODEL_UNINSTALL,
            'transfers_id' => $transfer->getID(),
            'states_id'    => 0,
            'entities_id'  => $entities_id,
            'is_recursive' => 0,
            'comment'      => '',
        ]);
        $computer = $this->createItem(Computer::class, [
            'name'        => 'Computer ' . __FUNCTION__,
            'entities_id' => $entities_id,
        ]);

        // "Keep previous location" preference, so that its label is the selected value
        $this->createItem(PluginUninstallPreference::class, [
            'users_id'     => Session::getLoginUserID(),
            'templates_id' => $model->getID(),
            'entities_id'  => $entities_id,
            'locations_id' => -1,
        ], ['locations_id']);

        $html = PluginUninstallUninstall::showFormUninstallation(
            $computer->getID(),
            $computer,
            Session::getLoginUserID(),
            $model->getID(),
            false,
        );

        $this->assertStringContainsString('Garder l&#039;ancien lieu', $html);
        $this->assertStringNotContainsString('&amp;#039;', $html);
    }
}
