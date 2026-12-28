<?php

$dictionary = array(
	'HOMEKIT_SERVICE' => 'Служба HomeBridge',
	'HOMEKIT_SYNC' => 'Синхронизировать аксессуары',
	'HOMEKIT_RESET_CONFIRM' => 'Внимание: после сброса придётся удалить и заново добавить аксессуар MajorDoMo в приложении «Дом» на iPhone/iPad. Подтвердите.',
	'HOMEKIT_FULL_RESET_SYNC' => 'Полный сброс и синхронизация аксессуаров',
	'HOMEKIT_ENABLE_SERVICE' => 'Включить службу',
	'HOMEKIT_DISABLE_SERVICE' => 'Отключить службу',
	'HOMEKIT_START' => 'Запустить',
	'HOMEKIT_STOP' => 'Остановить',
	'HOMEKIT_RESTART' => 'Перезапустить',
	'HOMEKIT_DATA_PATH' => 'Путь к данным Homebridge:',
	'HOMEKIT_ACCESSORY_ID' => 'ID аксессуара MajorDoMo:',
	'HOMEKIT_MQTT_HOST' => 'Хост MQTT:',
	'HOMEKIT_MQTT_PORT' => 'Порт MQTT:',
	'HOMEKIT_MQTT_BASE_TOPIC' => 'Базовый топик MQTT:',
	'HOMEKIT_AUTH_REQUIRED' => 'Требуется авторизация:',
	'HOMEKIT_SERVICE_STATUS' => 'Статус службы Homebridge:',
	'HOMEKIT_MSG_STOP_SENT' => 'Команда остановки отправлена',
	'HOMEKIT_MSG_START_SENT' => 'Команда запуска отправлена',
	'HOMEKIT_MSG_DISABLE_SENT' => 'Команда отключения отправлена',
	'HOMEKIT_MSG_SYNC_SENT' => 'Команда SYNC отправлена. Перезапуск.',
	'HOMEKIT_MSG_SETTINGS_SAVED' => 'Настройки сохранены.',
	'HOMEKIT_LOG_RUNNING' => 'запущен %s',
	'HOMEKIT_LOG_SUBSCRIBE' => 'Подписка на %s/from/#',
	'HOMEKIT_LOG_SEND_DATA' => 'Отправка данных в %s: %s',
	'HOMEKIT_LOG_RECEIVE_DATA' => 'Получены данные от %s: %s',
	'HOMEKIT_LOG_UNEXPECTED_CLOSE' => 'Неожиданное завершение цикла: %s',
	'HOMEKIT_LOG_SYNCING_DEVICES' => 'Синхронизация устройств (всего: %d)',
	'HOMEKIT_LOG_MQTT_MESSAGE' => 'MQTT %s: %s',
	'HOMEKIT_LOG_GOT_DEVICES_LIST' => 'Получен список устройств',
	'HOMEKIT_LOG_REMOVING_DEVICE' => 'Homebridge: удаление неизвестного устройства %s',
	'HOMEKIT_LOG_NOTHING_TO_REMOVE' => 'Нечего удалять',
	'HOMEKIT_LOG_DEVICE_SET' => '%s: установлено %s в %s',
	'HOMEKIT_LOG_MQTT_TO_SET' => 'MQTT to_set : %s',
	'HOMEKIT_LOG_TO_REMOVE' => 'HomeBridge.to_remove: %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
