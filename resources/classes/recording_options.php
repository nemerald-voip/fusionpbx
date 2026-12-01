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
	Portions created by the Initial Developer are Copyright (C) 2016-2019
	All Rights Reserved.

	Contributor(s):
	Mark J Crane <markjcrane@fusionpbx.com>
	Matthew Vale <github@mafoo.org>
*/

class recording_options {
	public static function get() {
		$database = new database;
		$rows = $database->select(
			"select recording_filename from v_recordings where domain_uuid = :domain_uuid",
			['domain_uuid' => $_SESSION['domain_uuid']],
			'all'
		);
		$recordings = [];
		foreach ($rows ?: [] as $row) {
			$filename = $row['recording_filename'];
			$recordings[$_SESSION['switch']['recordings']['dir'].'/'.$_SESSION['domain_name'].'/'.$filename] = $filename;
		}
		return $recordings;
	}
}
