<?php
/**
 * ISPConfig Simple SSL Soap Client
 * 
 * Description: Allows easy changes to SSL Certificates of ISPConfig Websites
 * 
 * @author Aperture Development <developers@aperture-Development.de>
 * @version 1.0.0
 * @license Apache-2.0
 * SPDX-License-Identifier: Apache-2.0
*/
require_once __DIR__ . '/ISPConfigSoapClient.php';
class ISPConfigAPIClient {
    private ?ISPConfigSoapClient $client;
    private ?string $session_id;

    /**
     * Class Constructor
     *
     * Description: Connects the soap client to the ISPConfig API
     *
     * @param string $uri The ISPConfig URI to connect to
     * @param string $username The ISPConfig Soap Username
     * @param string $password The ISPConfig Soap Password
     *
     * @throws SoapFault
     * @throws Exception When login to ISPconfig instance failed
     * @copyright  2021 Aperture Development
     * @author     Aperture Development <developers@aperture-Development.de>
     */
    public function __construct(string $uri, string $username, string $password)
    {
        $context = stream_context_create(array(
            'ssl' => array(
                'verify_peer'      => false,
                'verify_peer_name' => false,
            )
        ));
        
        $this->client = new ISPConfigSoapClient($uri . 'index.php', $uri, ['stream_context' => $context]);

        if ($this->session_id = $this->client->login($username, $password)) {
            echo 'Logged into ISPConfig, SessionID: ' . $this->session_id . PHP_EOL;
        } else {
            throw new Exception('Login failed, aborting execution');
        }
    }

    /**
     * loadUpdatableDomains
     *
     * Description: Loads all available domains for SSL update. If the domain is already updated, it will skip.
     *
     * @param string $domain The root domain to check for in all webspaces
     * @param string $certificate The new certificate to insert into the domain
     *
     * @return array Array that holds all domains where a SSL update is applicable
     *
     * @throws Exception When the session was not initialized prior to load call
     * @throws SoapFault
     * @copyright  2021 Aperture Development
     * @author     Aperture Development <developers@aperture-Development.de>
     */
    public function loadUpdatableDomains(string $domain, string $certificate): array
    {
        if(!$this->session_id) {
            throw new Exception('No session ID was Set, aborting execution!' . PHP_EOL . 'Please verify the username and password to log into ISPConfig');
        }

        $updatableDomains = array();
        $client_ids = array();

        $allDomains = $this->client->sites_web_domain_get($this->session_id, array('domain' => $domain, 'active' => 'y'));

        foreach($allDomains as $val) {
            if($val['ssl'] === 'y'){
                if(md5(trim(str_replace('\r\n', '\n', $certificate))) == md5(trim(str_replace('\r\n', '\n', $val['ssl_cert'])))){
                    echo 'Certificate for \'' . $val['domain'] . '\' did not change, skipping...' . PHP_EOL;
                } else {
                    if(!isset($client_ids[$val['sys_userid']])) {
                        $client_ids[$val['sys_userid']] = $this->client->client_get_id($this->session_id, $val['sys_userid']);
                    }
                    $updatableDomains[$val['domain']] = array(
                        'domain_id' => $val['domain_id'],
                        'client_id' => $client_ids[$val['sys_userid']]
                    );
                    echo 'SSL certificate for \'' . $val['domain'] . '\' does not match, marking for update' . PHP_EOL;
                }
            }
        }

        return $updatableDomains;
    }

    /**
     * updateDomainData
     *
     * Description: Updates the given domain id with the new SSL information
     *
     * @param int $domain_id The ID of the domain to update
     * @param int $client_id The client ID of the domain to update
     * @param array $sslInformation The SSL informations to insert into the webspace
     *
     * @throws Exception When the session was not initialized prior to update call
     * @throws SoapFault
     * @copyright  2021 Aperture Development
     * @author     Aperture Development <developers@aperture-Development.de>
     */
    public function updateDomainData(int $domain_id, int $client_id, array $sslInformation): void
    {
        if(!$this->session_id) {
            throw new Exception('No session ID was Set, aborting execution!' . PHP_EOL . 'Please verify the username and password to log into ISPConfig');
        }

        $this->client->sites_web_domain_update($this->session_id, $client_id, $domain_id, array(
            'ssl_cert' => $sslInformation['ssl_cert'],
            'ssl_bundle' => $sslInformation['ssl_bundle'],
            'ssl_key' => $sslInformation['ssl_key'],
            'ssl_action' => 'save'
        ));
    }

    /**
     * logoutSoapClient
     *
     * Description: Logs out the ISPConfig Soap client
     *
     * @return bool True if logout was successfull, false if not
     *
     * @throws Exception When the session was not initialized prior to logout call
     * @throws SoapFault
     * @author     Aperture Development <developers@aperture-Development.de>
     * @copyright  2021 Aperture Development
     */
    public function logoutSoapClient(): bool
    {
        if(!$this->session_id) {
            throw new Exception('No session ID was Set, aborting execution!' . PHP_EOL . 'Please verify the username and password to log into ISPConfig');
        }

        return $this->client->logout($this->session_id);
    }

    /**
     * Class Deconstructor
     *
     * Description: The class deconstructor logs out the Soap client before deconstructing the class
     *
     * @throws Exception When the session was not initialized prior to destruction
     * @throws SoapFault
     * @author     Aperture Development <developers@aperture-Development.de>
     * @copyright  2021 Aperture Development
     */
    public function __destruct()
    {
        if(!$this->session_id)
        {
            throw new Exception('No session ID was Set, aborting execution!' . PHP_EOL . 'Please verify the username and password to log into ISPConfig');
        }

        $this->client->logout($this->session_id);
    }
}