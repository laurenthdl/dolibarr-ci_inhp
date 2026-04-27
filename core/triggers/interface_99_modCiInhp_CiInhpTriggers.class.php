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
 * \file    htdocs/custom/ci_inhp/core/triggers/interface_99_modCiInhp_CiInhpTriggers.class.php
 * \ingroup ci_inhp
 * \brief   Triggers on BILL_VALIDATE (auto-create drug report line), BILL_ADDLINE (accumulate quantities)
 */

class InterfaceCiInhpTriggers extends DolibarrTriggers
{
    /** @var string */
    public $family = 'ci_inhp';

    /** @var string */
    public $description = 'Triggers for CI INHP DHIS2 reporting';

    /** @var string */
    public $version = self::VERSION_DOLIBARR;

    /** @var string */
    public $picto = 'generic';

    /**
     * Trigger name
     *
     * @return string
     */
    public function getName()
    {
        return 'InterfaceCiInhpTriggers';
    }

    /**
     * Trigger description
     *
     * @return string
     */
    public function getDesc()
    {
        return $this->description;
    }

    /**
     * Run trigger
     *
     * @param string    $action     Event action code
     * @param Object    $object     Object
     * @param User      $user       User
     * @param Translate $langs      Translate
     * @param Conf      $conf       Conf
     * @return int
     */
    public function runTrigger($action, $object, User $user, Translate $langs, Conf $conf)
    {
        global $db;

        if ($action === 'BILL_VALIDATE') {
            return $this->onBillValidate($object, $user);
        }

        if ($action === 'BILL_ADDLINE') {
            return $this->onBillAddLine($object, $user);
        }

        return 0;
    }

    /**
     * On BILL_VALIDATE: auto-create drug report lines for the invoice
     *
     * @param Facture $facture
     * @param User    $user
     * @return int
     */
    protected function onBillValidate($facture, User $user)
    {
        global $db;

        $lineObj = new CiInhpDrugReport($db);

        foreach ($facture->lines as $line) {
            if (empty($line->fk_product)) {
                continue;
            }

            $lineObj->fk_report = 0; // not yet linked to a report
            $lineObj->fk_product = $line->fk_product;
            $lineObj->dhis2_dataelement = '';
            $lineObj->quantity_sold = $line->qty;
            $lineObj->quantity_stock = 0;
            $lineObj->stock_out_days = 0;
            $lineObj->expiry_alert_count = 0;
            $lineObj->create($user);
        }

        return 1;
    }

    /**
     * On BILL_ADDLINE: accumulate quantities for drug report
     *
     * @param FactureLigne $line
     * @param User         $user
     * @return int
     */
    protected function onBillAddLine($line, User $user)
    {
        global $db;

        if (empty($line->fk_product)) {
            return 0;
        }

        $period_start = date('Y-m-01');
        $lineObj = new CiInhpDrugReport($db);
        $lineObj->accumulateQuantitySold($line->fk_product, $line->qty, $period_start, $user);

        return 1;
    }
}
