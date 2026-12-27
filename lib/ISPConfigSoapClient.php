<?php

/**
 * ISPConfig Remote SOAP API Client
 *
 * @license Apache-2.0
 * SPDX-License-Identifier: Apache-2.0
 */
class ISPConfigSoapClient extends SoapClient
{
    public function __construct(string $location, string $uri, array|null $additionalOptions = null)
    {
        parent::__construct(null, array_merge([
            'location'   => $location,
            'uri'        => $uri,
            'trace'      => true,
            'exceptions' => true,
        ], $additionalOptions));
    }

    /**
     * Authenticate against ISPConfig.
     *
     * @param string $username Remote user username
     * @param string $password Remote user password
     * @return string Session id on successfull login
     * @throws SoapFault When authentication fails.
     */
    public function login(string $username, string $password): string
    {
        return parent::__soapCall('login', [
            $username,
            $password,
        ]);
    }

    /**
     * Returns a list of web domains based on the search parameters
     *
     * @param string $session_id the session ID returned by login
     * @param int|array $searchParameters either the webspace id, -1 to return all webspaces or an array fields to search for
     * @return array Record as array or multiple records as array when using -1 or filter parameters
     * @throws SoapFault
     */
    public function sites_web_domain_get(string $session_id, int|array $searchParameters): array
    {
        return parent::__soapCall('sites_web_domain_get', [
            $session_id,
            $searchParameters,
        ]);
    }

    /**
     * Reads the client ID of a panel user.
     *
     * @param string $session_id the session ID returned by login
     * @param int $sys_userid the ID of the panel user (sys_user.userid, e.g. the sys_userid of a record or the userid returned by client_get_by_username)
     * @return int The client ID (0 for the admin).
     * @throws SoapFault Fails with no_client_found when there is no user with this ID.
     */
    public function client_get_id(string $session_id, int $sys_userid): int
    {
        return parent::__soapCall('client_get_id', [
            $session_id,
            $sys_userid
        ]);
    }

    /**
     * Changes a website.
     *
     * @param string $session_id the session ID returned by login
     * @param int $client_id the ID of the client that owns the record (0: keeps the owner; another client moves the record to that client)
     * @param int $domain_id the ID of the website
     * @param array $array the fields to change (fields that are not sent keep their value), see sites_web_domain_add
     *
     * @return int The number of changed records (0 when nothing changed).
     * @throws SoapFault The type of the record stays 'vhost', the ID of a subdomain or alias domain is refused (invalid_id).
     */
    public function sites_web_domain_update(string $session_id, int $client_id, int $domain_id, array $array): int
    {
        return parent::__soapCall('sites_web_domain_update', [
            $session_id,
            $client_id,
            $domain_id,
            $array
        ]);
    }

    /**
     * Ends a session of the remote API.
     *
     * @param string $session_id the session ID returned by login
     * @return bool true when logout was successfull, false if not
     * @throws SoapFault
     */
    public function logout(string $session_id): bool
    {
        return parent::__soapCall('logout', [
            $session_id
        ]);
    }
}