<?php
/*
	FusionPBX
	Version: MPL 1.1

	The contents of this file are subject to the Mozilla Public License Version
	1.1 (the "License"); you may not use this file except in compliance with
	the License. You may obtain a copy of the License at
	http://www.mozilla.org/MPL/

	Software distributed under the License is distributed on an "AS IS" basis,
	WITHOUT WARRANTY OF ANY KIND, either express or implied. See the License
	for the specific language governing rights and limitations under the
	License.

	The Original Code is FusionPBX

	The Initial Developer of the Original Code is
	Mark J Crane <markjcrane@fusionpbx.com>
	Portions created by the Initial Developer are Copyright (C) 2019-2021
	the Initial Developer. All Rights Reserved.

	Contributor(s):
	Mark J Crane <markjcrane@fusionpbx.com>
*/

class user_logs
{
    public static function add($result): void
    {
        $records = ['user_logs' => [[
            'timestamp' => 'now()',
            'domain_uuid' => $result['domain_uuid'] ?? null,
            'user_uuid' => $result['user_uuid'] ?? null,
            'username' => $result['username'] ?? null,
            'type' => 'login',
            'result' => in_array($result['authorized'] ?? false, [true, 'true'], true) ? 'success' : 'failure',
            'remote_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]]];

        $database = new database;
        $database->app_name = 'authentication';
        $database->app_uuid = 'a8a12918-69a4-4ece-a1ae-3932be0e41f1';
        $database->save($records, false, static fn ($permission) => $permission === 'user_log_add');
    }
}
