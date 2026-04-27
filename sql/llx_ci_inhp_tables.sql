-- ============================================================================
-- Table llx_ci_inhp_datasource
-- ============================================================================
CREATE TABLE llx_ci_inhp_datasource (
    rowid INTEGER AUTO_INCREMENT PRIMARY KEY,
    entity INTEGER DEFAULT 1 NOT NULL,
    code VARCHAR(32) NOT NULL,
    label VARCHAR(255) NOT NULL,
    dhis2_uid VARCHAR(128) DEFAULT NULL,
    dhis2_url VARCHAR(255) DEFAULT NULL,
    api_username VARCHAR(128) DEFAULT NULL,
    api_password_hash VARCHAR(255) DEFAULT NULL,
    active TINYINT DEFAULT 1,
    tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE INDEX uk_ci_inhp_datasource_code (code)
) ENGINE=innodb;

-- ============================================================================
-- Table llx_ci_inhp_dataset
-- ============================================================================
CREATE TABLE llx_ci_inhp_dataset (
    rowid INTEGER AUTO_INCREMENT PRIMARY KEY,
    entity INTEGER DEFAULT 1 NOT NULL,
    ref VARCHAR(128) NOT NULL,
    label VARCHAR(255) NOT NULL,
    dhis2_dataset_id VARCHAR(128) NOT NULL,
    period_type VARCHAR(32) DEFAULT 'monthly',
    fk_datasource INTEGER NOT NULL,
    status INTEGER DEFAULT 0,
    last_sync DATETIME DEFAULT NULL,
    tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE INDEX uk_ci_inhp_dataset_ref (ref),
    INDEX idx_ci_inhp_dataset_fk_datasource (fk_datasource),
    INDEX idx_ci_inhp_dataset_status (status)
) ENGINE=innodb;

-- ============================================================================
-- Table llx_ci_inhp_report
-- ============================================================================
CREATE TABLE llx_ci_inhp_report (
    rowid INTEGER AUTO_INCREMENT PRIMARY KEY,
    entity INTEGER DEFAULT 1 NOT NULL,
    ref VARCHAR(128) NOT NULL,
    fk_dataset INTEGER NOT NULL,
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    data_json LONGTEXT DEFAULT NULL,
    status INTEGER DEFAULT 0,
    sent_date DATETIME DEFAULT NULL,
    dhis2_response LONGTEXT DEFAULT NULL,
    tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE INDEX uk_ci_inhp_report_ref (ref),
    INDEX idx_ci_inhp_report_fk_dataset (fk_dataset),
    INDEX idx_ci_inhp_report_status (status),
    INDEX idx_ci_inhp_report_period (period_start, period_end)
) ENGINE=innodb;

-- ============================================================================
-- Table llx_ci_inhp_drug_report
-- ============================================================================
CREATE TABLE llx_ci_inhp_drug_report (
    rowid INTEGER AUTO_INCREMENT PRIMARY KEY,
    entity INTEGER DEFAULT 1 NOT NULL,
    fk_report INTEGER NOT NULL,
    fk_product INTEGER NOT NULL,
    dhis2_dataelement VARCHAR(128) DEFAULT NULL,
    quantity_sold DECIMAL(10,2) DEFAULT 0.00,
    quantity_stock DECIMAL(10,2) DEFAULT 0.00,
    stock_out_days INTEGER DEFAULT 0,
    expiry_alert_count INTEGER DEFAULT 0,
    tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ci_inhp_drug_report_fk_report (fk_report),
    INDEX idx_ci_inhp_drug_report_fk_product (fk_product),
    UNIQUE INDEX uk_ci_inhp_drug_report_line (fk_report, fk_product)
) ENGINE=innodb;

-- ============================================================================
-- Table llx_ci_inhp_log
-- ============================================================================
CREATE TABLE llx_ci_inhp_log (
    rowid INTEGER AUTO_INCREMENT PRIMARY KEY,
    entity INTEGER DEFAULT 1 NOT NULL,
    action VARCHAR(64) NOT NULL,
    fk_report INTEGER DEFAULT NULL,
    message LONGTEXT DEFAULT NULL,
    http_status INTEGER DEFAULT NULL,
    tms TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ci_inhp_log_fk_report (fk_report),
    INDEX idx_ci_inhp_log_action (action)
) ENGINE=innodb;
