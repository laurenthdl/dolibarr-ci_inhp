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
 * \file    htdocs/custom/ci_inhp/class/ciinhpreport.class.php
 * \ingroup ci_inhp
 * \brief   CRUD for report with methods generateFromPeriod(), sendToDhis2(), validate()
 */

class CiInhpReport extends CommonObject
{
    const STATUS_DRAFT = 0;
    const STATUS_VALIDATED = 1;
    const STATUS_SENT = 2;
    const STATUS_ERROR = 3;

    /** @var string */
    public $table_element = 'llx_ci_inhp_report';

    /** @var string */
    public $element = 'ciinhpreport';

    /** @var string */
    public $picto = 'generic';

    /** @var int */
    public $rowid;

    /** @var int */
    public $entity;

    /** @var string */
    public $ref;

    /** @var int */
    public $fk_dataset;

    /** @var string */
    public $period_start;

    /** @var string */
    public $period_end;

    /** @var string */
    public $data_json;

    /** @var int */
    public $status;

    /** @var string */
    public $sent_date;

    /** @var string */
    public $dhis2_response;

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
        $this->status = self::STATUS_DRAFT;
    }

    /**
     * Create report
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function create(User $user, $notrigger = 0)
    {
        $sql = "INSERT INTO ".MAIN_DB_PREFIX."ci_inhp_report";
        $sql .= " (entity, ref, fk_dataset, period_start, period_end, data_json, status, sent_date, dhis2_response)";
        $sql .= " VALUES (";
        $sql .= " ".$this->entity.",";
        $sql .= " '".$this->db->escape($this->ref)."',";
        $sql .= " ".((int) $this->fk_dataset).",";
        $sql .= " '".$this->db->escape($this->period_start)."',";
        $sql .= " '".$this->db->escape($this->period_end)."',";
        $sql .= " ".($this->data_json ? "'".$this->db->escape($this->data_json)."'" : "NULL").",";
        $sql .= " ".((int) $this->status).",";
        $sql .= " NULL, NULL";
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
     * Fetch report
     *
     * @param int    $id
     * @param string $ref
     * @return int
     */
    public function fetch($id, $ref = null)
    {
        $sql = "SELECT rowid, entity, ref, fk_dataset, period_start, period_end, data_json, status, sent_date, dhis2_response";
        $sql .= " FROM ".MAIN_DB_PREFIX."ci_inhp_report";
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
                $this->fk_dataset = $obj->fk_dataset;
                $this->period_start = $obj->period_start;
                $this->period_end = $obj->period_end;
                $this->data_json = $obj->data_json;
                $this->status = $obj->status;
                $this->sent_date = $obj->sent_date;
                $this->dhis2_response = $obj->dhis2_response;
                return 1;
            }
        }
        return -1;
    }

    /**
     * Update report
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function update(User $user, $notrigger = 0)
    {
        $sql = "UPDATE ".MAIN_DB_PREFIX."ci_inhp_report SET";
        $sql .= " ref = '".$this->db->escape($this->ref)."',";
        $sql .= " fk_dataset = ".((int) $this->fk_dataset).",";
        $sql .= " period_start = '".$this->db->escape($this->period_start)."',";
        $sql .= " period_end = '".$this->db->escape($this->period_end)."',";
        $sql .= " data_json = ".($this->data_json ? "'".$this->db->escape($this->data_json)."'" : "NULL").",";
        $sql .= " status = ".((int) $this->status).",";
        $sql .= " sent_date = ".($this->sent_date ? "'".$this->db->escape($this->sent_date)."'" : "NULL").",";
        $sql .= " dhis2_response = ".($this->dhis2_response ? "'".$this->db->escape($this->dhis2_response)."'" : "NULL");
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
     * Delete report
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function delete(User $user, $notrigger = 0)
    {
        $sql = "DELETE FROM ".MAIN_DB_PREFIX."ci_inhp_report WHERE rowid = ".((int) $this->id);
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
     * Generate report from period by aggregating drug report lines
     *
     * @param int    $fk_dataset
     * @param string $period_start YYYY-MM-DD
     * @param string $period_end   YYYY-MM-DD
     * @param User   $user
     * @return int
     */
    public function generateFromPeriod($fk_dataset, $period_start, $period_end, User $user)
    {
        $this->ref = 'RPT-' . date('Ymd-His');
        $this->fk_dataset = $fk_dataset;
        $this->period_start = $period_start;
        $this->period_end = $period_end;
        $this->status = self::STATUS_DRAFT;

        $result = $this->create($user);
        if ($result < 0) {
            return -1;
        }

        $data = array(
            'dataSet' => '',
            'period'  => date('Ym', strtotime($period_start)),
            'dataValues' => array()
        );

        $sql = "SELECT dhis2_dataelement, SUM(quantity_sold) as qty_sold, SUM(quantity_stock) as qty_stock";
        $sql .= " FROM ".MAIN_DB_PREFIX."ci_inhp_drug_report";
        $sql .= " WHERE entity IN (".getEntity('ci_inhp_drug_report').")";
        $sql .= " AND tms >= '".$this->db->escape($period_start)." 00:00:00'";
        $sql .= " AND tms <= '".$this->db->escape($period_end)." 23:59:59'";
        $sql .= " GROUP BY dhis2_dataelement";

        $resql = $this->db->query($sql);
        if ($resql) {
            while ($obj = $this->db->fetch_object($resql)) {
                $data['dataValues'][] = array(
                    'dataElement' => $obj->dhis2_dataelement,
                    'value'       => $obj->qty_sold
                );
            }
            $this->db->free($resql);
        }

        $this->data_json = json_encode($data);
        return $this->update($user);
    }

    /**
     * Validate report
     *
     * @param User $user
     * @return int
     */
    public function validate(User $user)
    {
        if ($this->status != self::STATUS_DRAFT) {
            $this->error = 'Only draft reports can be validated';
            $this->errors[] = $this->error;
            return -1;
        }
        $this->status = self::STATUS_VALIDATED;
        return $this->update($user);
    }

    /**
     * Send report to DHIS2
     *
     * @param CiInhpConnector $connector
     * @param User            $user
     * @return int
     */
    public function sendToDhis2($connector, User $user)
    {
        if ($this->status != self::STATUS_VALIDATED) {
            $this->error = 'Report must be validated before sending';
            $this->errors[] = $this->error;
            return -1;
        }

        if (empty($this->data_json)) {
            $this->error = 'No data to send';
            $this->errors[] = $this->error;
            return -1;
        }

        $data = json_decode($this->data_json, true);
        $dataset = new CiInhpDataset($this->db);
        $dataset->fetch($this->fk_dataset);
        if (!empty($dataset->dhis2_dataset_id)) {
            $data['dataSet'] = $dataset->dhis2_dataset_id;
        }

        $response = $connector->postDataValueSet($data);
        if ($response === false) {
            $this->status = self::STATUS_ERROR;
            $this->dhis2_response = json_encode(array('error' => $connector->error));
        } else {
            $this->status = self::STATUS_SENT;
            $this->sent_date = date('Y-m-d H:i:s');
            $this->dhis2_response = json_encode($response);
        }

        return $this->update($user);
    }
}
