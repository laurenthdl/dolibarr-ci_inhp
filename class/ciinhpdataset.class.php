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
 * \file    htdocs/custom/ci_inhp/class/ciinhpdataset.class.php
 * \ingroup ci_inhp
 * \brief   CRUD for dataset
 */

class CiInhpDataset extends CommonObject
{
    /** @var string */
    public $table_element = 'llx_ci_inhp_dataset';

    /** @var string */
    public $element = 'ciinhpdataset';

    /** @var string */
    public $picto = 'generic';

    /** @var int */
    public $rowid;

    /** @var int */
    public $entity;

    /** @var string */
    public $ref;

    /** @var string */
    public $label;

    /** @var string */
    public $dhis2_dataset_id;

    /** @var string */
    public $period_type;

    /** @var int */
    public $fk_datasource;

    /** @var int */
    public $status;

    /** @var string */
    public $last_sync;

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
     * Create dataset
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function create(User $user, $notrigger = 0)
    {
        $sql = "INSERT INTO ".MAIN_DB_PREFIX."ci_inhp_dataset";
        $sql .= " (entity, ref, label, dhis2_dataset_id, period_type, fk_datasource, status)";
        $sql .= " VALUES (";
        $sql .= " ".$this->entity.",";
        $sql .= " '".$this->db->escape($this->ref)."',";
        $sql .= " '".$this->db->escape($this->label)."',";
        $sql .= " '".$this->db->escape($this->dhis2_dataset_id)."',";
        $sql .= " '".$this->db->escape($this->period_type)."',";
        $sql .= " ".((int) $this->fk_datasource).",";
        $sql .= " ".((int) $this->status);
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
     * Fetch dataset
     *
     * @param int    $id
     * @param string $ref
     * @return int
     */
    public function fetch($id, $ref = null)
    {
        $sql = "SELECT rowid, entity, ref, label, dhis2_dataset_id, period_type, fk_datasource, status, last_sync";
        $sql .= " FROM ".MAIN_DB_PREFIX."ci_inhp_dataset";
        if ($ref) {
            $sql .= " WHERE ref = '".$this->db->escape($ref)."'";
        } else {
            $sql .= " WHERE rowid = ".((int) $id);
        }

        $resql = $this->db->query($sql);
        if ($resql) {
            $obj = $this->db->fetch_object($resql);
            if ($obj) {
                $this->id = $obj->rowid;
                $this->rowid = $obj->rowid;
                $this->entity = $obj->entity;
                $this->ref = $obj->ref;
                $this->label = $obj->label;
                $this->dhis2_dataset_id = $obj->dhis2_dataset_id;
                $this->period_type = $obj->period_type;
                $this->fk_datasource = $obj->fk_datasource;
                $this->status = $obj->status;
                $this->last_sync = $this->db->jdate($obj->last_sync);
                return 1;
            }
        }
        return -1;
    }

    /**
     * Update dataset
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function update(User $user, $notrigger = 0)
    {
        $sql = "UPDATE ".MAIN_DB_PREFIX."ci_inhp_dataset SET";
        $sql .= " ref = '".$this->db->escape($this->ref)."',";
        $sql .= " label = '".$this->db->escape($this->label)."',";
        $sql .= " dhis2_dataset_id = '".$this->db->escape($this->dhis2_dataset_id)."',";
        $sql .= " period_type = '".$this->db->escape($this->period_type)."',";
        $sql .= " fk_datasource = ".((int) $this->fk_datasource).",";
        $sql .= " status = ".((int) $this->status).",";
        $sql .= " last_sync = ".($this->last_sync ? "'".$this->db->idate($this->last_sync)."'" : "NULL");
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
     * Delete dataset
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function delete(User $user, $notrigger = 0)
    {
        $sql = "DELETE FROM ".MAIN_DB_PREFIX."ci_inhp_dataset WHERE rowid = ".((int) $this->id);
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
     * Fetch all datasets
     *
     * @param string $sortorder
     * @param string $sortfield
     * @param int    $limit
     * @param int    $offset
     * @return array
     */
    public function fetchAll($sortorder = 'ASC', $sortfield = 'rowid', $limit = 0, $offset = 0)
    {
        $records = array();
        $sql = "SELECT rowid, entity, ref, label, dhis2_dataset_id, period_type, fk_datasource, status, last_sync";
        $sql .= " FROM ".MAIN_DB_PREFIX."ci_inhp_dataset";
        $sql .= " WHERE entity IN (".getEntity('ci_inhp_dataset').")";
        $sql .= $this->db->order($sortfield, $sortorder);
        $sql .= $this->db->plimit($limit, $offset);

        $resql = $this->db->query($sql);
        if ($resql) {
            while ($obj = $this->db->fetch_object($resql)) {
                $records[$obj->rowid] = $obj;
            }
            $this->db->free($resql);
        }
        return $records;
    }
}
