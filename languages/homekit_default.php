<?php

$dictionary = array(
	'HOMEKIT_SERVICE' => 'HomeBridge service',
	'HOMEKIT_SYNC' => 'Sync Accessories',
	'HOMEKIT_RESET_CONFIRM' => 'Warning: you will have to delete and add MajorDoMo accessory in the Home App on your iPhone/iPad. Please confirm.',
	'HOMEKIT_FULL_RESET_SYNC' => 'Full reset & Sync Accessories',
	'HOMEKIT_ENABLE_SERVICE' => 'Enable service',
	'HOMEKIT_DISABLE_SERVICE' => 'Disable service',
	'HOMEKIT_START' => 'Start',
	'HOMEKIT_STOP' => 'Stop',
	'HOMEKIT_RESTART' => 'Restart',
	'HOMEKIT_DATA_PATH' => 'Homebridge data path:',
	'HOMEKIT_ACCESSORY_ID' => 'MajorDoMo accessory id:',
	'HOMEKIT_MQTT_HOST' => 'MQTT host:',
	'HOMEKIT_MQTT_PORT' => 'MQTT port:',
	'HOMEKIT_MQTT_BASE_TOPIC' => 'MQTT base topic:',
	'HOMEKIT_AUTH_REQUIRED' => 'Authorization required:',
	'HOMEKIT_SERVICE_STATUS' => 'Homebridge Service status:',
	'HOMEKIT_MSG_STOP_SENT' => 'Stop command sent',
	'HOMEKIT_MSG_START_SENT' => 'Start command sent',
	'HOMEKIT_MSG_DISABLE_SENT' => 'Disable command sent',
	'HOMEKIT_MSG_SYNC_SENT' => 'SYNC command sent. Restarting.',
	'HOMEKIT_MSG_SETTINGS_SAVED' => 'Settings have been saved.',
	'HOMEKIT_LOG_RUNNING' => 'running %s',
	'HOMEKIT_LOG_SUBSCRIBE' => 'Subscribe to %s/from/#',
	'HOMEKIT_LOG_SEND_DATA' => 'Send data to %s: %s',
	'HOMEKIT_LOG_RECEIVE_DATA' => 'Receive data from %s: %s',
	'HOMEKIT_LOG_UNEXPECTED_CLOSE' => 'Unexpected close of cycle: %s',
	'HOMEKIT_LOG_SYNCING_DEVICES' => 'Syncing devices (total: %d)',
	'HOMEKIT_LOG_MQTT_MESSAGE' => 'MQTT %s: %s',
	'HOMEKIT_LOG_GOT_DEVICES_LIST' => 'Got devices list',
	'HOMEKIT_LOG_REMOVING_DEVICE' => 'Homebridge: removing unknown device %s',
	'HOMEKIT_LOG_NOTHING_TO_REMOVE' => 'Nothing to remove',
	'HOMEKIT_LOG_DEVICE_SET' => '%s set %s to %s',
	'HOMEKIT_LOG_MQTT_TO_SET' => 'MQTT to_set : %s',
	'HOMEKIT_LOG_TO_REMOVE' => 'HomeBridge.to_remove: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
