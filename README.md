# ISPConfig-AcmeSH
This project is just a simple script to simplify installing new Acme.SH certificates into ISPConfig using their SoapServer.

## Installation and setup

__**Requirements:**__
- [php8.5+](https://www.php.net/) with Soap and OpenSSL extension enabled
- [git](https://git-scm.com/) (preferred), [curl](https://curl.se/) or [wget](https://www.gnu.org/software/wget/) ( to download the project )
- [acme.sh](https://github.com/acmesh-official/acme.sh)
- [ISPConfig](https://www.ispconfig.org/)
- Any code editor you are comfortable with

__**Installation**__
1. Install script
```
cd /usr/local/
git clone https://github.com/Aperture-Development/ISPConfig-AcmeSH.git ispconfig-acmesh
cd ispconfig-acmesh
cp config.sample.php config.php
```
2. Use any editor to edit ``config.php`` with your ISPConfig parameters

__**ISPConfig setup**__
1. Log into ISPConfig
2. Select "System" > "Remote Users" and "Add new user"
3. Create a new remote user with the permissions "Server functions", "Sites Domain functions", "Sites Alias domain functions", "Sites Subdomain functions" and "Client functions"

If you do not want to specify your ISPConfig username or password inside the file, you can use the ``--username`` and ``--password`` parameters to use temporary environment variables.

## Usage

__**Basic Usage:**__

``acmesh_ispconfig.php -d <domain> [-d <domain>...]``

__**Advanced Parameters:**__
```
Usage: acmesh_ispconfig.php [OPTIONS]

Options:
 -d, --domain DOMAIN     pass DOMAIN to be updated ( required )
 -h, --help              display this help message and exit ( optional )
 -s, --service           provide services to be reloaded after the certificate has been updated ( optional )
 -u, --username          the ISPConfig API username ( optional )
 -p, --password          the ISPConfig API password ( optional )
 -l, --uri               the ISPConfig remote URI ( optional )
 -r, --reloadcmd         the reload cmd to be used to restart services ( optional )
```

__**Automatically run the script after renewing a certificate:**__
When you issue the certificate you need to provide the ``--renew-hook`` parameter to run the PHP script after your certificate has been successfully renewed.  
Example parameter: ``acme.sh --issue -d example.com --renew-hook "/path/to/script/acmesh_ispconfig.php -d example.com -s dovecot -s postfix"``

More information can be found here: https://github.com/acmesh-official/acme.sh/wiki/Using-pre-hook-post-hook-renew-hook-reloadcmd

## License

Copyright 2026 Aperture Development

Licensed under the Apache License, Version 2.0 (the "License");
you may not use this file except in compliance with the License.
You may obtain a copy of the License at

http://www.apache.org/licenses/LICENSE-2.0

Unless required by applicable law or agreed to in writing, software
distributed under the License is distributed on an "AS IS" BASIS,
WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
See the License for the specific language governing permissions and
limitations under the License.