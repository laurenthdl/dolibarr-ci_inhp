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
 * \file    htdocs/custom/ci_inhp/index.php
 * \ingroup ci_inhp
 * \brief   Dashboard with sync status
 */

require '../main.inc.php';
require_once DOL_DOCUMENT_ROOT . '/core/lib/date.lib.php';

dol_include_once('/ci_inhp/class/ciinhpdatasource.class.php');
dol_include_once('/ci_inhp/class/ciinhpdataset.class.php');
dol_include_once('/ci_inhp/class/ciinhpreport.class.php');

$langs->load("ci_inhp@ci_inhp");

llxHeader('', $langs->trans("CiInhpDashboard"), '');

print load_fiche_titre($langs->trans("CiInhpDashboard"), '', 'generic');

print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<td>'.$langs->trans("CiInhpDatasetRef").'</td>';
print '<td>'.$langs->trans("CiInhpDatasetLabel").'</td>';
print '<td>'.$langs->trans("CiInhpSyncStatus").'</td>';
print '<td>'.$langs->trans("CiInhpLastSync").'</td>';
print '</tr>';

$dataset = new CiInhpDataset($db);
$datasets = $dataset->fetchAll();

if (!empty($datasets)) {
    foreach ($datasets as $ds) {
        $statusLabel = '';
        switch ($ds->status) {
            case 0: $statusLabel = $langs->trans("CiInhpStatusDraft"); break;
            case 1: $statusLabel = $langs->trans("CiInhpStatusValidated"); break;
            case 2: $statusLabel = $langs->trans("CiInhpStatusSent"); break;
            case 3: $statusLabel = $langs->trans("CiInhpStatusError"); break;
            default: $statusLabel = $ds->status; break;
        }
        print '<tr class="oddeven">';
        print '<td>'.dol_escape_htmltag($ds->ref).'</td>';
        print '<td>'.dol_escape_htmltag($ds->label).'</td>';
        print '<td>'.dol_escape_htmltag($statusLabel).'</td>';
        print '<td>'.($ds->last_sync ? dol_print_date($db->jdate($ds->last_sync), 'dayhour') : '').'</td>';
        print '</tr>';
    }
} else {
    print '<tr><td colspan="4" class="opacitymedium">'.$langs->trans("None").'</td></tr>';
}
print '</table>';

print '<br/>';

print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<td>'.$langs->trans("CiInhpReportRef").'</td>';
print '<td>'.$langs->trans("CiInhpPeriodStart").'</td>';
print '<td>'.$langs->trans("CiInhpPeriodEnd").'</td>';
print '<td>'.$langs->trans("CiInhpStatus").'</td>';
print '<td>'.$langs->trans("CiInhpLastSync").'</td>';
print '</tr>';

$report = new CiInhpReport($db);
$sql = "SELECT r.rowid, r.ref, r.period_start, r.period_end, r.status, r.sent_date";
$sql .= " FROM ".MAIN_DB_PREFIX."ci_inhp_report r";
$sql .= " WHERE r.entity IN (".getEntity('ci_inhp_report').")";
$sql .= " ORDER BY r.rowid DESC";
$sql .= " LIMIT 20";
$resql = $db->query($sql);
if ($resql && $db->num_rows($resql) > 0) {
    while ($obj = $db->fetch_object($resql)) {
        $statusLabel = '';
        switch ($obj->status) {
            case 0: $statusLabel = $langs->trans("CiInhpStatusDraft"); break;
            case 1: $statusLabel = $langs->trans("CiInhpStatusValidated"); break;
            case 2: $statusLabel = $langs->trans("CiInhpStatusSent"); break;
            case 3: $statusLabel = $langs->trans("CiInhpStatusError"); break;
            default: $statusLabel = $obj->status; break;
        }
        print '<tr class="oddeven">';
        print '<td>'.dol_escape_htmltag($obj->ref).'</td>';
        print '<td>'.dol_escape_htmltag($obj->period_start).'</td>';
        print '<td>'.dol_escape_htmltag($obj->period_end).'</td>';
        print '<td>'.dol_escape_htmltag($statusLabel).'</td>';
        print '<td>'.($obj->sent_date ? dol_print_date($db->jdate($obj->sent_date), 'dayhour') : '').'</td>';
        print '</tr>';
    }
    $db->free($resql);
} else {
    print '<tr><td colspan="5" class="opacitymedium">'.$langs->trans("None").'</td></tr>';
}
print '</table>';

llxFooter();
$db->close();
