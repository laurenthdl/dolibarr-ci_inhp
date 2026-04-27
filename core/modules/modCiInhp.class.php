<?php
/* Copyright (C) 2025 LAURENTHDL <contact@laurenthdl.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

/**
 *  \defgroup   ci_inhp     Module CI INHP
 *  \brief      Module for DHIS2 health reporting integration with INHP in Côte d'Ivoire
 */

/**
 *  \file       htdocs/custom/ci_inhp/core/modules/modCiInhp.class.php
 *  \ingroup    ci_inhp
 *  \brief      Description and activation file for module CI INHP
 */

class modCiInhp extends DolibarrModules
{
    /**
     * Constructor. Define names, constants, directories, boxes, permissions
     *
     * @param DoliDB $db Database handler
     */
    public function __construct($db)
    {
        global $langs, $conf;

        $this->db = $db;
        $this->numero = 500005;
        $this->rights_class = 'ci_inhp';
        $this->family = "other";
        $this->module_position = '90';
        $this->name = preg_replace('/^mod/i', '', get_class($this));
        $this->description = "Module for DHIS2 health reporting integration with INHP in Côte d'Ivoire";
        $this->version = '1.0';
        $this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);
        $this->picto = 'generic';

        // Data directories to create when module is enabled
        $this->dirs = array();

        // Config pages
        $this->config_page_url = array("setup.php@ci_inhp");

        // Dependencies
        $this->depends = array('modProduct', 'modFacture');
        $this->requiredby = array();
        $this->conflictwith = array();
        $this->langfiles = array("ci_inhp@ci_inhp");

        $this->phpmin = array(7, 0);
        $this->need_dolibarr_version = array(14, -3);

        // Constants
        $this->const = array();

        // Dictionaries
        $this->dictionaries = array();

        // Boxes
        $this->boxes = array();

        // Cronjobs
        $this->cronjobs = array();

        // Rights
        $this->rights = array();
        $this->rights[0][0] = 500005001;
        $this->rights[0][1] = 'Read CI INHP data';
        $this->rights[0][3] = 0;
        $this->rights[0][4] = 'read';
        $this->rights[1][0] = 500005002;
        $this->rights[1][1] = 'Create/Update CI INHP data';
        $this->rights[1][3] = 0;
        $this->rights[1][4] = 'write';

        // Menus
        $this->menu = array();
        $r = 0;
        $this->menu[$r++] = array(
            'fk_menu'=>'fk_mainmenu=ci_inhp',
            'type'=>'left',
            'titre'=>'CiInhpDashboard',
            'prefix'=>img_picto('', $this->picto, 'class="paddingright pictofixedwidth valignmiddle"'),
            'mainmenu'=>'ci_inhp',
            'leftmenu'=>'ci_inhp_dashboard',
            'url'=>'/custom/ci_inhp/index.php',
            'langs'=>'ci_inhp@ci_inhp',
            'position'=>100,
            'enabled'=>'$conf->ci_inhp->enabled',
            'perms'=>'1',
            'target'=>'',
            'user'=>2
        );
    }

    /**
     * Function called when module is enabled.
     * The init function add constants, boxes, permissions and menus
     * (defined in constructor) into Dolibarr database.
     * It also creates data directories
     *
     * @param string $options   Options when enabling module ('', 'noboxes')
     * @return int              1 if OK, 0 if KO
     */
    public function init($options = '')
    {
        $sql = array();
        $this->_load_tables('/ci_inhp/sql/');
        return $this->_init($sql, $options);
    }

    /**
     * Function called when module is disabled.
     * Remove from database constants, boxes and permissions from Dolibarr database.
     * Data directories are not deleted
     *
     * @param string $options   Options when disabling module ('', 'noboxes')
     * @return int              1 if OK, 0 if KO
     */
    public function remove($options = '')
    {
        $sql = array();
        return $this->_remove($sql, $options);
    }
}
