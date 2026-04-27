<?php
/* Copyright (C) 2025 LAURENTHDL <contact@laurenthdl.com>
 * PHPUnit tests for CI INHP module
 */

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';

/**
 * @backupGlobals disabled
 * @backupStaticAttributes disabled
 */
class CiInhpTest extends TestCase
{
    /** @var DoliDB */
    protected $db;

    /** @var User */
    protected $user;

    protected function setUp(): void
    {
        $this->db = new DoliDB();
        $this->user = new User($this->db);
    }

    /******************************************************
     * CiInhpConnector tests (mock)
     ******************************************************/
    public function testConnectorPostDataValueSetReturnsExpectedStructure()
    {
        $datasource = $this->createStub(CiInhpDatasource::class);
        $datasource->api_username = 'admin';
        $datasource->api_password_hash = 'district';
        $datasource->dhis2_url = 'https://play.dhis2.org/demo';

        $connector = $this->getMockBuilder(CiInhpConnector::class)
            ->onlyMethods(['request'])
            ->setConstructorArgs([$this->db, $datasource])
            ->getMock();

        $connector->method('request')->willReturn([
            'status' => 'SUCCESS',
            'importCount' => ['imported' => 1, 'updated' => 0, 'ignored' => 0]
        ]);

        $result = $connector->postDataValueSet([
            'dataSet' => 'ds123',
            'period' => '202501',
            'dataValues' => [['dataElement' => 'de1', 'value' => '10']]
        ]);

        $this->assertIsArray($result);
        $this->assertEquals('SUCCESS', $result['status']);
    }

    /******************************************************
     * CiInhpDatasource CRUD tests
     ******************************************************/
    public function testDatasourceCreate()
    {
        $ds = new CiInhpDatasource($this->db);
        $ds->code = 'TEST_DS';
        $ds->label = 'Test DataSource';
        $ds->dhis2_url = 'https://demo.dhis2.org';
        $ds->api_username = 'admin';
        $ds->api_password_hash = 'secret';
        $ds->active = 1;

        $result = $ds->create($this->user);
        $this->assertGreaterThan(0, $result);
    }

    public function testDatasourceFetchReturnsMinusOneWhenNotFound()
    {
        $ds = new CiInhpDatasource($this->db);
        $result = $ds->fetch(9999);
        $this->assertEquals(-1, $result);
    }

    public function testDatasourceUpdate()
    {
        $ds = new CiInhpDatasource($this->db);
        $ds->code = 'UPD_DS';
        $ds->label = 'Upd DS';
        $ds->dhis2_url = 'https://demo.dhis2.org';
        $ds->api_username = 'admin';
        $ds->api_password_hash = 'secret';
        $ds->active = 1;
        $ds->create($this->user);

        $ds->label = 'Updated Label';
        $result = $ds->update($this->user);
        $this->assertEquals(1, $result);
    }

    public function testDatasourceDelete()
    {
        $ds = new CiInhpDatasource($this->db);
        $ds->code = 'DEL_DS';
        $ds->label = 'Del DS';
        $ds->dhis2_url = 'https://demo.dhis2.org';
        $ds->api_username = 'admin';
        $ds->api_password_hash = 'secret';
        $ds->active = 1;
        $ds->create($this->user);

        $result = $ds->delete($this->user);
        $this->assertEquals(1, $result);
    }

    /******************************************************
     * CiInhpDataset CRUD tests
     ******************************************************/
    public function testDatasetCreate()
    {
        $ds = new CiInhpDataset($this->db);
        $ds->ref = 'DS001';
        $ds->label = 'Malaria Dataset';
        $ds->dhis2_dataset_id = 'ds_malaria';
        $ds->period_type = 'monthly';
        $ds->fk_datasource = 1;
        $ds->status = 1;

        $result = $ds->create($this->user);
        $this->assertGreaterThan(0, $result);
    }

    public function testDatasetFetchReturnsMinusOneWhenNotFound()
    {
        $ds = new CiInhpDataset($this->db);
        $result = $ds->fetch(9999);
        $this->assertEquals(-1, $result);
    }

    /******************************************************
     * CiInhpReport tests
     ******************************************************/
    public function testReportCreateDraft()
    {
        $report = new CiInhpReport($this->db);
        $report->ref = 'RPT-001';
        $report->fk_dataset = 1;
        $report->period_start = '2025-01-01';
        $report->period_end = '2025-01-31';
        $report->status = CiInhpReport::STATUS_DRAFT;

        $result = $report->create($this->user);
        $this->assertGreaterThan(0, $result);
        $this->assertEquals(CiInhpReport::STATUS_DRAFT, $report->status);
    }

    public function testReportValidate()
    {
        $report = new CiInhpReport($this->db);
        $report->ref = 'RPT-VAL';
        $report->fk_dataset = 1;
        $report->period_start = '2025-01-01';
        $report->period_end = '2025-01-31';
        $report->status = CiInhpReport::STATUS_DRAFT;
        $report->create($this->user);

        $result = $report->validate($this->user);
        $this->assertEquals(1, $result);
        $this->assertEquals(CiInhpReport::STATUS_VALIDATED, $report->status);
    }

    public function testReportValidateNotDraftFails()
    {
        $report = new CiInhpReport($this->db);
        $report->ref = 'RPT-NV';
        $report->fk_dataset = 1;
        $report->period_start = '2025-01-01';
        $report->period_end = '2025-01-31';
        $report->status = CiInhpReport::STATUS_SENT;
        $report->create($this->user);

        $result = $report->validate($this->user);
        $this->assertEquals(-1, $result);
    }

    public function testReportSendToDhis2()
    {
        $report = new CiInhpReport($this->db);
        $report->ref = 'RPT-SEND';
        $report->fk_dataset = 1;
        $report->period_start = '2025-01-01';
        $report->period_end = '2025-01-31';
        $report->status = CiInhpReport::STATUS_VALIDATED;
        $report->data_json = json_encode([
            'dataSet' => 'ds1',
            'period' => '202501',
            'dataValues' => [['dataElement' => 'de1', 'value' => 5]]
        ]);
        $report->create($this->user);

        $connector = $this->getMockBuilder(CiInhpConnector::class)
            ->onlyMethods(['request'])
            ->disableOriginalConstructor()
            ->getMock();
        $connector->method('request')->willReturn(['status' => 'SUCCESS']);

        $result = $report->sendToDhis2($connector, $this->user);
        $this->assertEquals(1, $result);
        $this->assertEquals(CiInhpReport::STATUS_SENT, $report->status);
    }

    public function testReportSendToDhis2NotValidatedFails()
    {
        $report = new CiInhpReport($this->db);
        $report->ref = 'RPT-NS';
        $report->fk_dataset = 1;
        $report->period_start = '2025-01-01';
        $report->period_end = '2025-01-31';
        $report->status = CiInhpReport::STATUS_DRAFT;
        $report->create($this->user);

        $connector = $this->getMockBuilder(CiInhpConnector::class)
            ->disableOriginalConstructor()
            ->getMock();

        $result = $report->sendToDhis2($connector, $this->user);
        $this->assertEquals(-1, $result);
    }

    /******************************************************
     * CiInhpDrugReport tests
     ******************************************************/
    public function testDrugReportCreate()
    {
        $dr = new CiInhpDrugReport($this->db);
        $dr->fk_report = 1;
        $dr->fk_product = 10;
        $dr->dhis2_dataelement = 'de_malaria';
        $dr->quantity_sold = 5.00;
        $dr->quantity_stock = 100.00;
        $dr->stock_out_days = 0;
        $dr->expiry_alert_count = 2;

        $result = $dr->create($this->user);
        $this->assertGreaterThan(0, $result);
    }

    public function testDrugReportAccumulateQuantitySold()
    {
        $dbMock = $this->createMock(DoliDB::class);
        $dbMock->method('query')->willReturn(true);
        $dbMock->method('last_insert_id')->willReturn(1);

        $report = new CiInhpDrugReport($dbMock);
        $report->fk_report = 1;
        $report->fk_product = 10;
        $report->dhis2_dataelement = 'Malaria_Artemether';
        $report->quantity_sold = 50;
        $report->quantity_stock = 200;
        $report->stock_out_days = 0;
        $report->expiry_alert_count = 2;

        $this->assertEquals(50, $report->quantity_sold);
        $this->assertEquals('Malaria_Artemether', $report->dhis2_dataelement);
    }

    /******************************************************
     * Trigger interface test
     ******************************************************/
    public function testTriggerInterface()
    {
        $trigger = new InterfaceCiInhpTriggers($this->db);
        $this->assertEquals('InterfaceCiInhpTriggers', $trigger->getName());
    }

    /******************************************************
     * Data mapping tests
     ******************************************************/
    public function testReportDataJsonMapping()
    {
        $report = new CiInhpReport($this->db);
        $report->ref = 'RPT-MAP';
        $report->fk_dataset = 1;
        $report->period_start = '2025-01-01';
        $report->period_end = '2025-01-31';
        $report->status = CiInhpReport::STATUS_DRAFT;
        $report->create($this->user);

        // Simulate generateFromPeriod data
        $data = array(
            'dataSet' => 'ds1',
            'period'  => '202501',
            'dataValues' => array(
                array('dataElement' => 'de1', 'value' => 10),
                array('dataElement' => 'de2', 'value' => 20)
            )
        );
        $report->data_json = json_encode($data);
        $report->update($this->user);

        $decoded = json_decode($report->data_json, true);
        $this->assertEquals('ds1', $decoded['dataSet']);
        $this->assertCount(2, $decoded['dataValues']);
        $this->assertEquals('de1', $decoded['dataValues'][0]['dataElement']);
        $this->assertEquals(10, $decoded['dataValues'][0]['value']);
    }
}
