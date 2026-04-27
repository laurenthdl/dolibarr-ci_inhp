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
 * \file    htdocs/custom/ci_inhp/class/ciinhpdatasource.class.php
 * \ingroup ci_inhp
 * \brief   CRUD for datasource config
 */

class CiInhpDatasource extends CommonObject
{
    /** @var string */
    public $table_element = 'llx_ci_inhp_datasource';

    /** @var string */
    public $element = 'ciinhpdatasource';

    /** @var string */
    public $picto = 'generic';

    /** @var int */
    public $rowid;

    /** @var int */
    public $entity;

    /** @var string */
    public $code;

    /** @var string */
    public $label;

    /** @var string */
    public $dhis2_uid;

    /** @var string */
    public $dhis2_url;

    /** @var string */
    public $api_username;

    /** @var string */
    public $api_password_hash;

    /** @var int */
    public $active;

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
     * Create datasource in database
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function create(User $user, $notrigger = 0)
    {
        $sql = "INSERT INTO ".MAIN_DB_PREFIX."ci_inhp_datasource";
        $sql .= " (entity, code, label, dhis2_uid, dhis2_url, api_username, api_password_hash, active)";
        $sql .= " VALUES (";
        $sql .= " ".$this->entity.",";
        $sql .= " '".$this->db->escape($this->code)."',";
        $sql .= " '".$this->db->escape($this->label)."',";
        $sql .= " '".$this->db->escape($this->dhis2_uid)."',";
        $sql .= " '".$this->db->escape($this->dhis2_url)."',";
        $sql .= " '".$this->db->escape($this->api_username)."',";
        $sql .= " '".$this->db->escape($this->api_password_hash)."',";
        $sql .= " ".((int) $this->active);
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
     * Fetch datasource
     *
     * @param int    $id
     * @param string $ref
     * @return int
     */
    public function fetch($id, $ref = null)
    {
        $sql = "SELECT rowid, entity, code, label, dhis2_uid, dhis2_url, api_username, api_password_hash, active";
        $sql .= " FROM ".MAIN_DB_PREFIX."ci_inhp_datasource";
        if ($ref) {
            $sql .= " WHERE code = '".$this->db->escape($ref)."'";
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
                $this->code = $obj->code;
                $this->label = $obj->label;
                $this->dhis2_uid = $obj->dhis2_uid;
                $this->dhis2_url = $obj->dhis2_url;
                $this->api_username = $obj->api_username;
                $this->api_password_hash = $obj->api_password_hash;
                $this->active = $obj->active;
                return 1;
            }
        }
        return -1;
    }

    /**
     * Update datasource
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function update(User $user, $notrigger = 0)
    {
        $sql = "UPDATE ".MAIN_DB_PREFIX."ci_inhp_datasource SET";
        $sql .= " code = '".$this->db->escape($this->code)."',";
        $sql .= " label = '".$this->db->escape($this->label)."',";
        $sql .= " dhis2_uid = '".$this->db->escape($this->dhis2_uid)."',";
        $sql .= " dhis2_url = '".$this->db->escape($this->dhis2_url)."',";
        $sql .= " api_username = '".$this->db->escape($this->api_username)."',";
        $sql .= " api_password_hash = '".$this->db->escape($this->api_password_hash)."',";
        $sql .= " active = ".((int) $this->active);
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
     * Delete datasource
     *
     * @param User $user
     * @param int  $notrigger
     * @return int
     */
    public function delete(User $user, $notrigger = 0)
    {
        $sql = "DELETE FROM ".MAIN_DB_PREFIX."ci_inhp_datasource WHERE rowid = ".((int) $this->id);
        $resql = $this->db->query($sql);
        if ($resql) {
            return 1;
        } else {
            $this->error = $this->db->lasterror();
            $this->errors[] = $this->error;
            return -1;
        }
    }
}
