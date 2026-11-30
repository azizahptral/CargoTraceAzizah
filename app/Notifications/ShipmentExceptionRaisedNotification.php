<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShipmentExceptionRaisedNotification extends Notification
{
    use Queueable;

    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'EXCEPTION_RAISED',
            'title' => 'Exception Incident Logged',
            'shipment_id' => $this->data['shipment_id'],
            'shipment_number' => $this->data['shipment_number'],
            'exception_type' => $this->data['type'],
            'severity' => $this->data['severity'],
            'message' => "An incident [{$this->data['type']}] ({$this->data['severity']}) was reported for shipment {$this->data['shipment_number']}.",
            'time' => now()->toIso8601String(),
        ];
    }
}
