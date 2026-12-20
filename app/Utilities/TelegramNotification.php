<?php

namespace App\Utilities;

class TelegramNotification
{
    /**
     * Send a message to Telegram.
     * This is a static helper so callers can use TelegramNotification::sendMessage(...).
     */
    public static function sendMessage(string $message = ''): ?array
    {
        $botToken = config('telegram.bot_token');
        $chatId = config('telegram.chat_id');

        if (empty($botToken) || empty($chatId)) {
            return null;
        }

        $parseMode = config('telegram.parse_mode');
        $disableNotification = config('telegram.disable_notification');
        $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
        $body = [
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => $parseMode,
            'disable_notification' => $disableNotification,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($body));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        $output = curl_exec($ch);

        if ($output === false) {
            return null;
        }

        $decoded = json_decode($output, true);

        return is_array($decoded) ? $decoded : null;
    }
}
