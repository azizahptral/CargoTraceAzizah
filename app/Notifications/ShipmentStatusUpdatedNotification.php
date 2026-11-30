<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShipmentStatusUpdatedNotification extends Notification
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
            'type' => 'STATUS_UPDATE',
            'title' => 'Shipment Status Transition',
            'shipment_id' => $this->data['shipment_id'],
            'shipment_number' => $this->data['shipment_number'],
            'status' => $this->data['status'],
            'message' => "Shipment {$this->data['shipment_number']} status updated to {$this->data['status']} at " . ($this->data['location'] ?? 'checkpoint') . ".",
            'time' => now()->toIso8601String(),
        ];
    }
}
