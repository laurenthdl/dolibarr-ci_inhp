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
 * \file    htdocs/custom/ci_inhp/admin/setup.php
 * \ingroup ci_inhp
 * \brief   Configuration page (DHIS2 URL, credentials, dataset IDs)
 */

// Load Dolibarr environment
require '../../main.inc.php';
require_once DOL_DOCUMENT_ROOT . '/core/lib/admin.lib.php';

// Translations
$langs->load("ci_inhp@ci_inhp");

// Parameters
$action = GETPOST('action', 'alpha');

dol_include_once('/ci_inhp/class/ciinhpdatasource.class.php');
dol_include_once('/ci_inhp/class/ciinhpdataset.class.php');

/*
 * Actions
 */
if ($action == 'save_datasource') {
    $datasource = new CiInhpDatasource($db);
    $datasource->code = GETPOST('code', 'alpha');
    $datasource->label = GETPOST('label', 'alpha');
    $datasource->dhis2_uid = GETPOST('dhis2_uid', 'alpha');
    $datasource->dhis2_url = GETPOST('dhis2_url', 'alpha');
    $datasource->api_username = GETPOST('api_username', 'alpha');
    $datasource->api_password_hash = GETPOST('api_password', 'alpha');
    $datasource->active = 1;
    $result = $datasource->create($user);
    if ($result > 0) {
        setEventMessage($langs->trans("CiInhpConfigurationSaved"), 'mesgs');
    } else {
        setEventMessage($langs->trans("CiInhpErrorSavingConfig"), 'errors');
    }
}

if ($action == 'save_dataset') {
    $dataset = new CiInhpDataset($db);
    $dataset->ref = GETPOST('ref', 'alpha');
    $dataset->label = GETPOST('label', 'alpha');
    $dataset->dhis2_dataset_id = GETPOST('dhis2_dataset_id', 'alpha');
    $dataset->period_type = GETPOST('period_type', 'alpha');
    $dataset->fk_datasource = GETPOST('fk_datasource', 'int');
    $dataset->status = 1;
    $result = $dataset->create($user);
    if ($result > 0) {
        setEventMessage($langs->trans("CiInhpConfigurationSaved"), 'mesgs');
    } else {
        setEventMessage($langs->trans("CiInhpErrorSavingConfig"), 'errors');
    }
}

/*
 * View
 */
llxHeader('', $langs->trans("CiInhpSetup"), '');

print load_fiche_titre($langs->trans("CiInhpSetup"), '', 'setup');

print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="action" value="save_datasource">';

print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<td colspan="2">'.$langs->trans("CiInhpDataSource").'</td>';
print '</tr>';
print '<tr><td>'.$langs->trans("CiInhpDatasourceCode").'</td><td><input type="text" name="code" value="" /></td></tr>';
print '<tr><td>'.$langs->trans("CiInhpDatasourceLabel").'</td><td><input type="text" name="label" value="" /></td></tr>';
print '<tr><td>'.$langs->trans("CiInhpDatasourceUrl").'</td><td><input type="text" name="dhis2_url" value="" class="minwidth300" /></td></tr>';
print '<tr><td>'.$langs->trans("CiInhpDatasourceUsername").'</td><td><input type="text" name="api_username" value="" /></td></tr>';
print '<tr><td>'.$langs->trans("CiInhpDatasourcePassword").'</td><td><input type="password" name="api_password" value="" /></td></tr>';
print '</table>';
print '<div class="tabsAction"><input type="submit" class="button" value="'.$langs->trans("Save").'" /></div>';
print '</form>';

print '<br/>';

print '<form method="POST" action="'.$_SERVER['PHP_SELF'].'">';
print '<input type="hidden" name="token" value="'.newToken().'">';
print '<input type="hidden" name="action" value="save_dataset">';

print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<td colspan="2">'.$langs->trans("CiInhpDatasets").'</td>';
print '</tr>';
print '<tr><td>'.$langs->trans("CiInhpDatasetRef").'</td><td><input type="text" name="ref" value="" /></td></tr>';
print '<tr><td>'.$langs->trans("CiInhpDatasetLabel").'</td><td><input type="text" name="label" value="" /></td></tr>';
print '<tr><td>'.$langs->trans("CiInhpDatasetId").'</td><td><input type="text" name="dhis2_dataset_id" value="" /></td></tr>';
print '<tr><td>'.$langs->trans("CiInhpPeriodType").'</td><td><input type="text" name="period_type" value="monthly" /></td></tr>';
print '<tr><td>'.$langs->trans("CiInhpDataSource").'</td><td><input type="text" name="fk_datasource" value="" /></td></tr>';
print '</table>';
print '<div class="tabsAction"><input type="submit" class="button" value="'.$langs->trans("Save").'" /></div>';
print '</form>';

llxFooter();
$db->close();
