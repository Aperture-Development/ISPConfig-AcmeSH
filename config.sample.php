<?php

return [
    # ISPConfig remote API URI
    'ispConfigUri' => 'https://localhost:8080/remote/',

    # ISPConfig API username
    'username' => 'apiuser',

    # ISPConfig API password
    'password' => 'apipassword',

    # The command on your server to reload a service (%service% gets replaced with the service to be restarted)
    'reloadCmd' => 'systemctl reload %service%',

    # Location of the acme.sh certificates (the path defined with --cert-home at the acme.sh installation, by default it's the same path as acme.sh)
    'acmeshLocation' => '/etc/acmesh/live',
];