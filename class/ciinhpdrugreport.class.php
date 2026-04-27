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
 * \file    htdocs/custom/ci_inhp/class/ciinhpdrugreport.class.php
 * \ingroup ci_inhp
 * \brief   CRUD for drug-specific report lines
 */

class CiInhpDrugReport extends CommonObjectLine
{
    /** @var string */
    public $table_element = 'llx_ci_inhp_drug_report';

    /** @var string */
    public $element = 'ciinhpdrugreport';

    /** @var int */
    public $rowid;

    /** @var int */
    public $entity;

    /** @var int */
    public $fk_report;

    /** @var int */
    public $fk_product;

    /** @var string */
    public $dhis2_dataelement;

    /** @var float */
    public $quantity_sold;

    /** @var float */
    public $quantity_stock;

    /** @var int */
    public $stock_out_days;

    /** @var int */
    public $expiry_alert_count;

    /**
     * Constructor
     *
     * @param DoliDB $db
     */
    public function __construct($db)
    {
        global $conf;
        $this->db = $db;
        $this->entity = $conf->entity;
    }

    /**
     * Create drug report line
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function create(User $user, $notrigger = 0)
    {
        $sql = "INSERT INTO ".MAIN_DB_PREFIX."ci_inhp_drug_report";
        $sql .= " (entity, fk_report, fk_product, dhis2_dataelement, quantity_sold, quantity_stock, stock_out_days, expiry_alert_count)";
        $sql .= " VALUES (";
        $sql .= " ".$this->entity.",";
        $sql .= " ".((int) $this->fk_report).",";
        $sql .= " ".((int) $this->fk_product).",";
        $sql .= " '".$this->db->escape($this->dhis2_dataelement)."',";
        $sql .= " ".((float) $this->quantity_sold).",";
        $sql .= " ".((float) $this->quantity_stock).",";
        $sql .= " ".((int) $this->stock_out_days).",";
        $sql .= " ".((int) $this->expiry_alert_count);
        $sql .= ")";

        $resql = $this->db->query($sql);
        if ($resql) {
            $this->id = $this->db->last_insert_id($this->table_element);
            $this->rowid = $this->id;
            return $this->id;
        } else {
            $this->error = $this->db->lasterror();
            $this->errors[] = $this->error;
            return -1;
        }
    }

    /**
     * Fetch drug report line
     *
     * @param int $id
     * @return int
     */
    public function fetch($id)
    {
        $sql = "SELECT rowid, entity, fk_report, fk_product, dhis2_dataelement, quantity_sold, quantity_stock, stock_out_days, expiry_alert_count";
        $sql .= " FROM ".MAIN_DB_PREFIX."ci_inhp_drug_report";
        $sql .= " WHERE rowid = ".((int) $id);

        $resql = $this->db->query($sql);
        if ($resql) {
            $obj = $this->db->fetch_object($resql);
            if ($obj) {
                $this->id = $obj->rowid;
                $this->rowid = $obj->rowid;
                $this->entity = $obj->entity;
                $this->fk_report = $obj->fk_report;
                $this->fk_product = $obj->fk_product;
                $this->dhis2_dataelement = $obj->dhis2_dataelement;
                $this->quantity_sold = $obj->quantity_sold;
                $this->quantity_stock = $obj->quantity_stock;
                $this->stock_out_days = $obj->stock_out_days;
                $this->expiry_alert_count = $obj->expiry_alert_count;
                return 1;
            }
        }
        return -1;
    }

    /**
     * Fetch lines by report
     *
     * @param int $fk_report
     * @return array
     */
    public function fetchAllByReport($fk_report)
    {
        $records = array();
        $sql = "SELECT rowid, entity, fk_report, fk_product, dhis2_dataelement, quantity_sold, quantity_stock, stock_out_days, expiry_alert_count";
        $sql .= " FROM ".MAIN_DB_PREFIX."ci_inhp_drug_report";
        $sql .= " WHERE fk_report = ".((int) $fk_report);

        $resql = $this->db->query($sql);
        if ($resql) {
            while ($obj = $this->db->fetch_object($resql)) {
                $records[$obj->rowid] = $obj;
            }
            $this->db->free($resql);
        }
        return $records;
    }

    /**
     * Update drug report line
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function update(User $user, $notrigger = 0)
    {
        $sql = "UPDATE ".MAIN_DB_PREFIX."ci_inhp_drug_report SET";
        $sql .= " fk_report = ".((int) $this->fk_report).",";
        $sql .= " fk_product = ".((int) $this->fk_product).",";
        $sql .= " dhis2_dataelement = '".$this->db->escape($this->dhis2_dataelement)."',";
        $sql .= " quantity_sold = ".((float) $this->quantity_sold).",";
        $sql .= " quantity_stock = ".((float) $this->quantity_stock).",";
        $sql .= " stock_out_days = ".((int) $this->stock_out_days).",";
        $sql .= " expiry_alert_count = ".((int) $this->expiry_alert_count);
        $sql .= " WHERE rowid = ".((int) $this->id);

        $resql = $this->db->query($sql);
        if ($resql) {
            return 1;
        } else {
            $this->error = $this->db->lasterror();
            $this->errors[] = $this->error;
            return -1;
        }
    }

    /**
     * Delete drug report line
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function delete(User $user, $notrigger = 0)
    {
        $sql = "DELETE FROM ".MAIN_DB_PREFIX."ci_inhp_drug_report WHERE rowid = ".((int) $this->id);
        $resql = $this->db->query($sql);
        if ($resql) {
            return 1;
        } else {
            $this->error = $this->db->lasterror();
            $this->errors[] = $this->error;
            return -1;
        }
    }

    /**
     * Accumulate sold quantity for a given drug in current period
     *
     * @param int    $fk_product
     * @param float  $qty
     * @param string $period_start
     * @param User   $user
     * @return int
     */
    public function accumulateQuantitySold($fk_product, $qty, $period_start, User $user)
    {
        $sql = "SELECT rowid, quantity_sold FROM ".MAIN_DB_PREFIX."ci_inhp_drug_report";
        $sql .= " WHERE fk_product = ".((int) $fk_product);
        $sql .= " AND tms >= '".$this->db->escape($period_start)." 00:00:00'";

        $resql = $this->db->query($sql);
        if ($resql && $this->db->num_rows($resql) > 0) {
            $obj = $this->db->fetch_object($resql);
            $this->fetch($obj->rowid);
            $this->quantity_sold += $qty;
            $this->db->free($resql);
            return $this->update($user);
        } else {
            $this->fk_product = $fk_product;
            $this->quantity_sold = $qty;
            $this->quantity_stock = 0;
            $this->stock_out_days = 0;
            $this->expiry_alert_count = 0;
            return $this->create($user);
        }
    }
}
