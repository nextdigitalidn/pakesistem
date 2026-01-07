<?php

namespace Modules\WhatsApp\Jobs;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendNotificationCustomer implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $url;

    protected $senderData;

    protected $type;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($url, $senderData)
    {
        $this->url = $url;
        $this->senderData = $senderData;
    }

    /**
     * Execute the job.
     *
     * @throws GuzzleException
     */
    public function handle(): void
    {
        $client = new Client(['verify' => false]);
        $client->post($this->url, [
            'debug' => false,
            'http_errors' => false,
            'form_params' => $this->senderData,
            'headers' => ['Content-Type' => 'application/x-www-form-urlencoded'],
        ]);
    }
}
