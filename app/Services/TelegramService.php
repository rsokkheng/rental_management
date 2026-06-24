<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TelegramService
{
    private string $token;
    private string $baseUrl;

    public function __construct()
    {
        $this->token   = (string) config('services.telegram.bot_token', '');
        $this->baseUrl = "https://api.telegram.org/bot{$this->token}";
    }

    public function isConfigured(): bool
    {
        return !empty($this->token);
    }

    public function sendMessage(string|int $chatId, string $text): bool
    {
        if (!$this->isConfigured() || !$chatId) return false;

        try {
            $response = Http::timeout(5)->post("{$this->baseUrl}/sendMessage", [
                'chat_id'    => $chatId,
                'text'       => $text,
                'parse_mode' => 'HTML',
            ]);
            return $response->successful();
        } catch (\Throwable) {
            return false;
        }
    }

    public function notifyAdmin(string $text): bool
    {
        $chatId = (string) config('services.telegram.admin_chat_id', '');
        return $this->sendMessage($chatId, $text);
    }

    public function getMe(): array
    {
        if (!$this->isConfigured()) return [];
        try {
            return Http::timeout(5)->get("{$this->baseUrl}/getMe")->json() ?? [];
        } catch (\Throwable) {
            return [];
        }
    }

    public function setWebhook(string $url): array
    {
        if (!$this->isConfigured()) return [];
        try {
            return Http::timeout(5)->post("{$this->baseUrl}/setWebhook", ['url' => $url])->json() ?? [];
        } catch (\Throwable) {
            return [];
        }
    }

    public function deleteWebhook(): array
    {
        if (!$this->isConfigured()) return [];
        try {
            return Http::timeout(5)->post("{$this->baseUrl}/deleteWebhook")->json() ?? [];
        } catch (\Throwable) {
            return [];
        }
    }

    public function getWebhookInfo(): array
    {
        if (!$this->isConfigured()) return [];
        try {
            return Http::timeout(5)->get("{$this->baseUrl}/getWebhookInfo")->json() ?? [];
        } catch (\Throwable) {
            return [];
        }
    }
}
