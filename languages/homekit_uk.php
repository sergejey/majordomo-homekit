<?php

$dictionary = array(
	'HOMEKIT_SERVICE' => 'Служба HomeBridge',
	'HOMEKIT_SYNC' => 'Синхронізувати аксесуари',
	'HOMEKIT_RESET_CONFIRM' => 'Увага: після скидання доведеться видалити й заново додати аксесуар MajorDoMo у застосунку «Дім» на iPhone/iPad. Підтвердьте.',
	'HOMEKIT_FULL_RESET_SYNC' => 'Повне скидання та синхронізація аксесуарів',
	'HOMEKIT_ENABLE_SERVICE' => 'Увімкнути службу',
	'HOMEKIT_DISABLE_SERVICE' => 'Вимкнути службу',
	'HOMEKIT_START' => 'Запустити',
	'HOMEKIT_STOP' => 'Зупинити',
	'HOMEKIT_RESTART' => 'Перезапустити',
	'HOMEKIT_DATA_PATH' => 'Шлях до даних Homebridge:',
	'HOMEKIT_ACCESSORY_ID' => 'ID аксесуара MajorDoMo:',
	'HOMEKIT_MQTT_HOST' => 'Хост MQTT:',
	'HOMEKIT_MQTT_PORT' => 'Порт MQTT:',
	'HOMEKIT_MQTT_BASE_TOPIC' => 'Базовий топік MQTT:',
	'HOMEKIT_AUTH_REQUIRED' => 'Потрібна авторизація:',
	'HOMEKIT_SERVICE_STATUS' => 'Статус служби Homebridge:',
	'HOMEKIT_MSG_STOP_SENT' => 'Команду зупинки надіслано',
	'HOMEKIT_MSG_START_SENT' => 'Команду запуску надіслано',
	'HOMEKIT_MSG_DISABLE_SENT' => 'Команду вимкнення надіслано',
	'HOMEKIT_MSG_SYNC_SENT' => 'Команду SYNC надіслано. Перезапуск.',
	'HOMEKIT_MSG_SETTINGS_SAVED' => 'Налаштування збережено.',
	'HOMEKIT_LOG_RUNNING' => 'запущено %s',
	'HOMEKIT_LOG_SUBSCRIBE' => 'Підписка на %s/from/#',
	'HOMEKIT_LOG_SEND_DATA' => 'Надсилання даних до %s: %s',
	'HOMEKIT_LOG_RECEIVE_DATA' => 'Отримано дані від %s: %s',
	'HOMEKIT_LOG_UNEXPECTED_CLOSE' => 'Несподіване завершення циклу: %s',
	'HOMEKIT_LOG_SYNCING_DEVICES' => 'Синхронізація пристроїв (всього: %d)',
	'HOMEKIT_LOG_MQTT_MESSAGE' => 'MQTT %s: %s',
	'HOMEKIT_LOG_GOT_DEVICES_LIST' => 'Отримано список пристроїв',
	'HOMEKIT_LOG_REMOVING_DEVICE' => 'Homebridge: видалення невідомого пристрою %s',
	'HOMEKIT_LOG_NOTHING_TO_REMOVE' => 'Нічого видаляти',
	'HOMEKIT_LOG_DEVICE_SET' => '%s: встановлено %s у %s',
	'HOMEKIT_LOG_MQTT_TO_SET' => 'MQTT to_set : %s',
	'HOMEKIT_LOG_TO_REMOVE' => 'HomeBridge.to_remove: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
