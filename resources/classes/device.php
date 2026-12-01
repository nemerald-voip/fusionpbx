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
	Copyright (C) 2010 - 2019
	All Rights Reserved.

	Contributor(s):
	Mark J Crane <markjcrane@fusionpbx.com>
*/

class device {
	public static function get_vendor($mac) {
		//return if the mac address is empty
			if(empty($mac)) {
				return '';
			}

		//use the mac address to find the vendor
			$mac = preg_replace('#[^a-fA-F0-9./]#', '', $mac);
			$mac = strtolower($mac);
			switch (substr($mac, 0, 6)) {
			case "00085d":
				$device_vendor = "aastra";
				break;
			case "001873":
				$device_vendor = "cisco";
				break;
			case "a44c11":
				$device_vendor = "cisco";
				break;
			case "0021A0":
				$device_vendor = "cisco";
				break;
			case "30e4db":
				$device_vendor = "cisco";
				break;
			case "002155":
				$device_vendor = "cisco";
				break;
			case "68efbd":
				$device_vendor = "cisco";
				break;
			case "000b82":
				$device_vendor = "grandstream";
				break;
			case "00177d":
				$device_vendor = "konftel";
				break;
			case "00045a":
				$device_vendor = "linksys";
				break;
			case "000625":
				$device_vendor = "linksys";
				break;
			case "000e08":
				$device_vendor = "linksys";
				break;
			case "08000f":
				$device_vendor = "mitel";
				break;
			case "0080f0":
				$device_vendor = "panasonic";
				break;
			case "0004f2":
				$device_vendor = "polycom";
				break;
			case "00907a":
				$device_vendor = "polycom";
				break;
			case "64167f":
				$device_vendor = "polycom";
				break;
			case "482567":
				$device_vendor = "polycom";
				break;
			case "000413":
				$device_vendor = "snom";
				break;
			case "001565":
				$device_vendor = "yealink";
				break;
			case "805ec0":
				$device_vendor = "yealink";
				break;
			case "00268B":
				$device_vendor = "escene";
				break;
			case "001fc1":
				$device_vendor = "htek";
				break;
			case "0C383E":
				$device_vendor = "fanvil";
				break;
			case "7c2f80":
				$device_vendor = "gigaset";
				break;
			case "14b370":
				$device_vendor = "gigaset";
				break;
			case "002104":
				$device_vendor = "gigaset";
				break;
			case "bcc342":
				$device_vendor = "panasonic";
				break;
			case "080023":
				$device_vendor = "panasonic";
				break;
			case "0080f0":
				$device_vendor = "panasonic";
				break;
			case "0021f2":
				$device_vendor = "flyingvoice";
				break;
			default:
				$device_vendor = "";
			}
			return $device_vendor;
	}

	public static function get_vendor_by_agent($agent){
		if ($agent) {
				$agent = strtolower($agent);
			//get the vendor
				if (preg_replace('/^.*?(aastra).*$/i', '$1', $agent) == "aastra") {
					return "aastra";
				}
				if (preg_replace('/^.*?(cisco\/spa).*$/i', '$1', $agent) == "cisco/spa") {
					return "cisco-spa";
				}
				if (preg_replace('/^.*?(cisco).*$/i', '$1', $agent) == "cisco") {
					return "cisco";
				}
				if (preg_replace('/^.*?(digium).*$/i', '$1', $agent) == "digium") {
                                                return "digium";
                                        }
				if (preg_replace('/^.*?(grandstream).*$/i', '$1', $agent) == "grandstream") {
					return "grandstream";
				}
				if (preg_replace('/^.*?(linksys).*$/i', '$1', $agent) == "linksys") {
					return "linksys";
				}
				if (preg_replace('/^.*?(polycom).*$/i', '$1', $agent) == "polycom") {
					return "polycom";
				}
				if (preg_replace('/^.*?(yealink).*$/i', '$1', $agent) == "yealink") {
					return "yealink";
				}
				if (preg_replace('/^.*?(vp530p).*$/i', '$1', $agent) == "vp530p") {
					return "yealink";
				}
				if (preg_replace('/^.*?(snom).*$/i', '$1', $agent) == "snom") {
					return "snom";
				}
				if (preg_match('/^.*?addpac.*$/i', $agent)) {
					return "addpac";
				}
				/*Escene use User-Agent string like `ES320VN2 v4.0 ...  or `ES206 v1.0 ...` */
				if (preg_match('/^es\d\d\d.*$/i', $agent)) {
					return "escene";
				}
				if (preg_match('/^.*?panasonic.*$/i', $agent)) {
					return "panasonic";
				}
				if (preg_replace('/^.*?(N510).*$/i', '$1', $agent) == "n510") {
					return "gigaset";
				}
				if (preg_match('/^.*?htek.*$/i', $agent)) {
					return "htek";
				}
				if (preg_replace('/^.*?(fanvil).*$/i', '$1', $agent) == "fanvil") {
					return "fanvil";
				}
				if (preg_replace('/^.*?(flyingvoice).*$/i', '$1', $agent) == "flyingvoice") {
					return "flyingvoice";
				}
				// unknown vendor
				return "";
			}
	}
}
