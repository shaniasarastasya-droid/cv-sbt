<?php

namespace App\Libraries;

use App\Models\NotificationModel;
use App\Models\UserModel;

class NotificationService
{
    protected $notifModel;
    protected $userModel;

    public function __construct()
    {
        $this->notifModel = new NotificationModel();
        $this->userModel  = new UserModel();
    }

    public function notifyOrderCreated(int $orderId, string $orderNumber, int $customerId, string $customerType): void
    {
        $customer = $this->userModel->find($customerId);
        if (!$customer) {
            return;
        }

        $adminId = $this->getAdminId();
        $customerName = $customer->full_name;

        if ($adminId) {
            $typeLabel = $customerType === 'corporate' ? 'Corporate' : 'Individual';
            $this->create(
                $adminId,
                $orderId,
                'order_created',
                "Pesanan baru #{$orderNumber} dari {$customerName} ({$typeLabel})",
                "/admin/orders/{$orderId}"
            );
        }

        $this->create(
            $customerId,
            $orderId,
            'order_created',
            "Pesanan #{$orderNumber} berhasil dibuat",
            "/orders/{$orderId}"
        );
    }

    public function notifyStatusChanged(int $orderId, string $orderNumber, int $customerId, string $oldStatus, string $newStatus): void
    {
        $oldLabel = $this->statusLabel($oldStatus);
        $newLabel = $this->statusLabel($newStatus);

        $this->create(
            $customerId,
            $orderId,
            'status_updated',
            "Pesanan #{$orderNumber} status berubah: {$oldLabel} → {$newLabel}",
            "/orders/{$orderId}"
        );
    }

    public function notifyPaymentVerified(int $orderId, string $orderNumber, int $customerId, bool $verified): void
    {
        if ($verified) {
            $message = "Pembayaran pesanan #{$orderNumber} telah diverifikasi";
        } else {
            $message = "Pembayaran pesanan #{$orderNumber} ditolak";
        }

        $this->create(
            $customerId,
            $orderId,
            'payment_verified',
            $message,
            "/orders/{$orderId}"
        );
    }

    public function notifyPaymentUploaded(int $orderId, string $orderNumber, int $customerId): void
    {
        $customer = $this->userModel->find($customerId);
        if (!$customer) {
            return;
        }

        $adminId = $this->getAdminId();
        if ($adminId) {
            $this->create(
                $adminId,
                $orderId,
                'payment_verified',
                "Pembayaran baru diupload untuk pesanan #{$orderNumber} oleh {$customer->full_name}",
                "/admin/orders/{$orderId}"
            );
        }
    }

    public function notifyOrderCancelled(int $orderId, string $orderNumber, int $customerId, string $customerType): void
    {
        $customer = $this->userModel->find($customerId);
        if (!$customer) {
            return;
        }

        $adminId = $this->getAdminId();
        if ($adminId) {
            $typeLabel = $customerType === 'corporate' ? 'Corporate' : 'Individual';
            $this->create(
                $adminId,
                $orderId,
                'status_updated',
                "Pesanan #{$orderNumber} dibatalkan oleh {$customer->full_name} ({$typeLabel})",
                "/admin/orders/{$orderId}"
            );
        }

        $this->create(
            $customerId,
            $orderId,
            'status_updated',
            "Pesanan #{$orderNumber} telah dibatalkan",
            "/orders/{$orderId}"
        );
    }

    protected function create(int $recipientId, ?int $orderId, string $type, string $message, ?string $link = null): void
    {
        $this->notifModel->insert([
            'recipient_id'      => $recipientId,
            'order_id'          => $orderId,
            'notification_type' => $type,
            'message'           => $message,
            'link'              => $link,
            'status'            => 'sent',
            'is_read'           => 0,
            'sent_at'           => date('Y-m-d H:i:s'),
            'created_at'        => date('Y-m-d H:i:s'),
        ]);
    }

    protected function getAdminId(): ?int
    {
        $admin = $this->userModel->where('user_type', 'admin')->first();
        return $admin ? $admin->id : null;
    }

    protected function statusLabel(string $status): string
    {
        $labels = [
            'pending'       => 'Menunggu Verifikasi',
            'verified'      => 'Terverifikasi',
            'processing'    => 'Diproses',
            'ready_to_ship' => 'Siap Dikirim',
            'shipped'       => 'Dikirim',
            'completed'     => 'Selesai',
            'cancelled'     => 'Dibatalkan',
        ];

        return $labels[$status] ?? $status;
    }
}
