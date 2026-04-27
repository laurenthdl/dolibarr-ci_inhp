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
 * \file    htdocs/custom/ci_inhp/class/ciinhpconnector.class.php
 * \ingroup ci_inhp
 * \brief   HTTP client for DHIS2 API
 */

class CiInhpConnector
{
    /** @var DoliDB */
    protected $db;

    /** @var CiInhpDatasource */
    protected $datasource;

    /** @var string */
    protected $authHeader;

    /** @var string */
    public $error;

    /** @var array */
    public $errors = array();

    /**
     * Constructor
     *
     * @param DoliDB           $db
     * @param CiInhpDatasource $datasource
     */
    public function __construct($db, $datasource = null)
    {
        $this->db = $db;
        if ($datasource) {
            $this->setDataSource($datasource);
        }
    }

    /**
     * Set datasource and build auth header
     *
     * @param CiInhpDatasource $datasource
     * @return void
     */
    public function setDataSource($datasource)
    {
        $this->datasource = $datasource;
        if (!empty($this->datasource->api_username) && !empty($this->datasource->api_password_hash)) {
            $this->authHeader = 'Basic ' . base64_encode($this->datasource->api_username . ':' . $this->datasource->api_password_hash);
        }
    }

    /**
     * Get data elements from DHIS2
     *
     * @param array $filters
     * @return array|false
     */
    public function getDataElements($filters = array())
    {
        $url = rtrim($this->datasource->dhis2_url, '/') . '/api/dataElements.json';
        if (!empty($filters)) {
            $url .= '?' . http_build_query($filters);
        }
        return $this->request('GET', $url);
    }

    /**
     * Get organisation units from DHIS2
     *
     * @param array $filters
     * @return array|false
     */
    public function getOrganisationUnits($filters = array())
    {
        $url = rtrim($this->datasource->dhis2_url, '/') . '/api/organisationUnits.json';
        if (!empty($filters)) {
            $url .= '?' . http_build_query($filters);
        }
        return $this->request('GET', $url);
    }

    /**
     * Post data value set to DHIS2
     *
     * @param array $data
     * @return array|false
     */
    public function postDataValueSet($data)
    {
        $url = rtrim($this->datasource->dhis2_url, '/') . '/api/dataValueSets.json';
        $payload = json_encode($data);
        return $this->request('POST', $url, $payload);
    }

    /**
     * Execute HTTP request
     *
     * @param string $method  GET or POST
     * @param string $url
     * @param string|null $payload
     * @return array|false
     */
    protected function request($method, $url, $payload = null)
    {
        $this->error = '';
        $this->errors = array();

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: ' . $this->authHeader
        ));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($payload !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            }
        } else {
            curl_setopt($ch, CURLOPT_HTTPGET, true);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($response === false) {
            $this->error = curl_error($ch);
            $this->errors[] = $this->error;
            curl_close($ch);
            return false;
        }

        curl_close($ch);

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error = 'JSON decode error: ' . json_last_error_msg();
            $this->errors[] = $this->error;
            return false;
        }

        if ($httpCode >= 400) {
            $this->error = 'HTTP error ' . $httpCode . (isset($decoded['message']) ? ': ' . $decoded['message'] : '');
            $this->errors[] = $this->error;
            return false;
        }

        return $decoded;
    }
}
