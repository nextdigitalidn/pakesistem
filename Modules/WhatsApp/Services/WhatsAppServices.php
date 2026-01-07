<?php

namespace Modules\WhatsApp\Services;

use App\Jobs\WhatsAppSendNotifications;
use App\Utils\BusinessUtil;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\Eloquent\Builder;
use Log;
use Modules\Repair\Entities\JobSheet;
use Modules\WhatsApp\Entities\WhatsAppAccounts;
use Modules\WhatsApp\Jobs\SendNotificationCustomer;
use Throwable;

use function Laravel\Prompts\error;

class WhatsAppServices extends Util
{
    public const TEMPLATE_REPAIR = '01c2868e-4ac5-4edb-9bee-2b82e00d3f9d';

    protected string $templateRepairNotification;

    protected string $note;

    protected $sendMe = null;

    protected TransactionUtil $transactionUtil;

    protected BusinessUtil $businessUtil;

    public function __construct(
        $sendMe = null,
        ?TransactionUtil $transactionUtil = null,
        ?BusinessUtil $businessUtil = null
    ) {
        // Try to load SendMeServices if class exists, otherwise set to null
        if ($sendMe !== null) {
            $this->sendMe = $sendMe;
        } else {
            try {
                $sendMeClass = 'App\Services\SendMe\SendMeServices';
                if (class_exists($sendMeClass)) {
                    $this->sendMe = app($sendMeClass);
                }
            } catch (\Exception $e) {
                $this->sendMe = null;
            }
        }
        $this->transactionUtil = $transactionUtil ?? app(TransactionUtil::class);
        $this->businessUtil = $businessUtil ?? app(BusinessUtil::class);
    }

    /**
     * requestData function is for store logic while all data stored and send to whatsapp gateway
     * $isTransfer is optional
     * $note is optional
     *
     * @param [string] $type
     * @param [array] $data
     * @param [string] $isTransfer
     * @param [string] $note
     * @param [int] $phone
     *
     * @throws GuzzleException
     */
    public function requestData(
        $type,
        $data,
        $isTransfer = null,
        $note = null,
        $sellPdfUrl = null
    ): void {
        $accounts = WhatsAppAccounts::where('is_default', 1)->first();
        $this->templateRepairNotification = self::TEMPLATE_REPAIR;
        switch (true) {
            case $type === 'repair' and $isTransfer === 'yes':
                $sessionData = WhatsAppAccounts::customerDataRepairTransfers($data->id);
                $notes = 'Unit saat ini ditransfer ke cabang '.$sessionData->location_transfer.' dan status perbaikan saat ini '.$sessionData->status.'. '.$note;
                $body = $this->templateMessage($accounts, $sessionData, $notes);
                $url = $accounts?->wa_server;
                $this->sendRequest($url, $body);
                break;
            case $type === 'repair' and $isTransfer === 'none':
                $sessionData = WhatsAppAccounts::customerDataRepair($data->id);
                $note = $note ?? '-';
                $body = $this->templateMessage($accounts, $sessionData, $note);
                $url = $accounts?->wa_server;
                $this->sendRequest($url, $body);
                break;
            case $type === 'sell':
                try {
                    $this->activityLog($data, 'whatsapp_notification_sent', null, [], false);

                    Log::info('WhatsApp: Building message body', [
                        'invoice' => $data->invoice_no,
                        'contact' => $data->contact->mobile ?? 'unknown',
                    ]);

                    $body = $this->templateFiles($accounts, $data);

                    Log::debug('WhatsApp: Message body built', [
                        'invoice' => $data->invoice_no,
                        'body_keys' => array_keys($body),
                        'to' => $body['to'] ?? 'unknown',
                        'file' => $body['file'] ?? 'unknown',
                    ]);

                    $this->generateInvoice($data, $body);

                    Log::info('WhatsApp: Job dispatched successfully', [
                        'invoice' => $data->invoice_no,
                        'contact' => $data->contact->mobile ?? 'unknown',
                    ]);
                } catch (Throwable $e) {
                    Log::error('WhatsApp Invoice Failed', [
                        'invoice' => $data->invoice_no ?? 'unknown',
                        'contact' => $data->contact->mobile ?? 'unknown',
                        'error_message' => $e->getMessage(),
                        'error_file' => $e->getFile(),
                        'error_line' => $e->getLine(),
                        'exception' => $e->getTraceAsString(),
                    ]);

                    report($e);
                }

                break;
            case $type === 'notification':
                $sessionData = WhatsAppAccounts::customerDataRepairTransfers($data->id);
                $body = $this->notificationMessage($accounts, $sessionData, $isTransfer, $note);
                $url = $accounts?->wa_server;
                $this->sendRequest($url, $body);
                break;
            default:
                // code...
                break;
        }
    }

    /**
     * template message for sending data
     *
     * @param  null  $note
     */
    public function templateMessage(
        $accounts,
        $data,
        $note = null
    ): array {
        return [
            'appkey' => $accounts->app_key,
            'authkey' => $accounts->auth_key,
            'to' => country_code_number($data->mobile),
            'number' => country_code_number($data->mobile),
            'type' => 'text',
            'message' => $this->msgJobsheet($data, $note),
            'instance_id' => '66D6D6B826811',
            'access_token' => '65074c769d3f1',
            'sandbox' => false,
            'template_id' => $this->templateRepairNotification,
            'variables' => [
                '{1}' => $data->job_id,
                '{2}' => format_date_whatsapp($data->date),
                '{3}' => format_date_human($data->date),
                '{4}' => $data->location,
                '{5}' => $data->device,
                '{6}' => $data->status,
                '{7}' => $note,
                '{8}' => trim($data->name),
            ],
            'jobsheet_id' => $data->job_id,
            'messageType' => 'text',
            'requestType' => 'POST',
            'token' => $accounts->app_key,
            'from' => '6281389999128',
            'text' => $this->msgJobsheet($data, $note),
        ];
    }

    public function msgJobsheet(
        $data,
        $note = '-'
    ): string {
        return
            "Hai kak *$data->name* berikut adalah detail status perbaikan untuk *$data->job_id* :
   
```Nama Pelanggan    : $data->name
Nomor Perbaikan   : $data->job_id
Tanggal Perbaikan : ".format_date_whatsapp($data->date).'
Tanggal Terhitung : '.format_date_human($data->date)."
Lokasi Perbaikan  : $data->location
Tipe Perangkat    : $data->device
Status            : $data->status```
      

*Catatan:* $note

Terimakasih sudah mempercayakan perbaikan di Raja Repair️.";
    }

    /**
     * @throws GuzzleException
     */
    public function sendRequest(
        $url,
        $dataSender
    ): void {
        $client = new Client(['verify' => false]);
        $response = $client->post($url, [
            'debug' => false,
            'http_errors' => false,
            'form_params' => $dataSender,
            'headers' => ['Content-Type' => 'application/x-www-form-urlencoded'],
        ]);
        $body = $response->getBody()->getContents();
        $data = json_decode($body, true);

        if ($data['status'] === 'success') {
            $jobSheet = JobSheet::where('job_sheet_no',
                $dataSender['jobsheet_id'])->firstOrFail();
            $jobSheet->is_send_notification = 1;
            $jobSheet->save();
        }

        if ($data['status'] !== 'success') {
            $jobSheet = JobSheet::where('job_sheet_no',
                $dataSender['jobsheet_id'])->firstOrFail();
            $jobSheet->is_send_notification = 0;
            $jobSheet->save();
        }

        // -- fixed for starsetCRM
        if ($data['success'] === 'true') {
            $jobSheet = JobSheet::where('job_sheet_no',
                $dataSender['jobsheet_id'])->firstOrFail();
            $jobSheet->is_send_notification = 1;
            $jobSheet->save();
        }

        if ($data['success'] !== 'true') {
            $jobSheet = JobSheet::where('job_sheet_no',
                $dataSender['jobsheet_id'])->firstOrFail();
            $jobSheet->is_send_notification = 0;
            $jobSheet->save();
        }
    }

    public function templateFiles(
        $accounts,
        $data,
        $link = null
    ): array {
        return [
            'appkey' => $accounts->app_key,
            'authkey' => $accounts->auth_key,
            'instance_id' => '66D6D6B826811',
            'access_token' => '65074c769d3f1',
            'type' => 'media',
            'to' => country_code_number($data->contact->mobile),
            'number' => country_code_number($data->contact->mobile),
            'filename' => "INVOICE-$data->invoice_no.pdf",
            'file' => asset("storage/invoices/INVOICE-$data->invoice_no.pdf"),
            // 'https://apps.asoris.id/storage/invoices/INVOICE-'.$data->invoice_no.'.pdf', //asset("uploads/media/pdf/INVOICE-$data->invoice_no.pdf"),
            'media_url' => asset("storage/invoices/INVOICE-$data->invoice_no.pdf"),
            // 'https://apps.asoris.id/storage/invoices/INVOICE-'.$data->invoice_no.'.pdf', //asset("uploads/media/pdf/INVOICE-$data->invoice_no.pdf"),
            'message' => 'Hai kak, '.$data->contact->name.' berikut adalah invoice kamu dengan nomor invoice #'.$data->invoice_no.' terimakasih sudah mempercayakan perbaikan Device kamu di Raja Repair',
            'messageType' => 'document',
            'docUrl' => asset("storage/invoices/INVOICE-$data->invoice_no.pdf"),
            'caption' => 'Hai kak, '.$data->contact->name.' berikut adalah invoice kamu dengan nomor invoice #'.$data->invoice_no.' terimakasih sudah mempercayakan perbaikan Device kamu di Raja Repair',
            'requestType' => 'POST',
            'token' => $accounts->app_key,
            'from' => '6281389999128',
        ];
    }

    /**
     * @param  null  $sendType
     */
    public function generateInvoice(
        $data,
        $body,
        $sendType = null
    ): void {
        WhatsAppSendNotifications::dispatch($data->id, $body);
    }

    public function notificationMessage(
        $accounts,
        $data,
        $isTransfer,
        $message
    ): array {
        return [
            'appkey' => $accounts->app_key,
            'authkey' => $accounts->auth_key,
            'to' => country_code_number($data->mobile),
            'message' => $message,
            'sandbox' => 'false',
        ];
    }

    public function sendFileRequest(
        $url,
        $dataSender
    ): void {
        try {
            SendNotificationCustomer::dispatch($url, $dataSender);
        } catch (\Exception $e) {
            error($e->getMessage());
        }
    }

    /**
     * @throws GuzzleException
     */
    public function requestDataBot(
        $type,
        $data,
        $isTransfer = null,
        $note = null,
        $phone = null
    ): void {
        $accounts = WhatsAppAccounts::where('is_default', 1)->first();
        $this->templateRepairNotification = self::TEMPLATE_REPAIR;
        switch (true) {
            case $type == 'repair' and $isTransfer == 'yes':
                $sessionData = WhatsAppAccounts::customerDataRepairTransfers($data->id);
                $notes = 'Unit saat ini ditransfer ke cabang '.$sessionData->location_transfer.' dan status perbaikan saat ini '.$sessionData->status.'. '.$note;
                $body = $this->templateMessageBot($accounts, $sessionData, $notes, $phone);
                $url = $accounts?->wa_server;
                $this->sendRequest($url, $body);
                break;
            case $type == 'repair' and $isTransfer == 'none':
                $sessionData = WhatsAppAccounts::customerDataRepair($data->id);
                $note = $note ?? '-';
                $body = $this->templateMessageBot($accounts, $sessionData, $note, $phone);
                $url = $accounts?->wa_server;
                $this->sendRequest($url, $body);
                break;
            case $type == 'sell':
                break;
            case $type == 'notification':
                $sessionData = WhatsAppAccounts::customerDataRepairTransfers($data->id);
                $body = $this->notificationMessage($accounts, $sessionData, $isTransfer, $note);
                $url = $accounts?->wa_server;
                $this->sendRequest($url, $body);
                break;
            default:
                // code...
                break;
        }
    }

    public function templateMessageBot(
        $accounts,
        $data,
        $note,
        $phone
    ): array {
        return [
            'appkey' => $accounts->app_key,
            'authkey' => $accounts->auth_key,
            'to' => $phone,
            'sanbox' => false,
            'template_id' => $this->templateRepairNotification,
            'variables' => [
                '{1}' => $data->job_id,
                '{2}' => format_date($data->date),
                '{3}' => format_date_human($data->date),
                '{4}' => $data->location,
                '{5}' => $data->device,
                '{6}' => $data->status,
                '{7}' => $note,
                '{8}' => trim($data->name),
            ],
            'jobsheet_id' => $data->job_id,
            'messageType' => 'document',
            'requestType' => 'POST',
            'token' => $accounts->app_key,
            'from' => '6281389999128',
            'text' => $this->msgJobsheet($data, $note),
        ];
    }

    public function loadAccounts(): Builder
    {
        return WhatsAppAccounts::query();
    }

    public function saveWhatsAppAccounts(
        $input
    ): WhatsAppAccounts {
        return WhatsAppAccounts::create($input);
    }

    public function deleteWhatsAppAccounts(
        $id
    ): ?bool {
        return WhatsAppAccounts::where('id', $id)->delete();
    }

    public function showWhatsAppAccounts(
        $id
    ): WhatsAppAccounts {
        return WhatsAppAccounts::find($id);
    }

    public function updateWhatsAppAccounts(
        $request,
        $id
    ): void {
        $accounts = WhatsAppAccounts::findOrFail($id);
        $accounts->update($request);
        $accounts->save();
    }

    public function checkAccountsDefaultGateway(): bool
    {
        return WhatsAppAccounts::where('is_default', 1)->exists();
    }
}
