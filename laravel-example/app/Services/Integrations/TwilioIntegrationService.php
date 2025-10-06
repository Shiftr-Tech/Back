<?php

namespace App\Services\Integrations;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class TwilioIntegrationService
{
    protected Client $client;
    protected string $from;

    public function __construct()
    {
        $this->client = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );

        $this->from = config('services.twilio.from');
    }

    /**
     * Send an SMS message using Twilio.
     *
     * @param string $to The recipient's phone number.
     * @param string $message The message to send.
     * @return bool True if the message was sent successfully, false otherwise.
     */
    public function sendSms(string $to, string $message): bool
    {
        try {
            $this->client->messages->create($to, [
                'from' => $this->from,
                'body' => $message,
            ]);
            return true;
        } catch (\Exception $e) {
            Log::error('Twilio SMS send failed: ' . $e->getMessage());
            return false;
        }
    }
}