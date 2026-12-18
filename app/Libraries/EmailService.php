<?php

namespace App\Libraries;

use App\Models\NotificationModel;

class EmailService
{
    protected $email;

    public function __construct()
    {
        $this->email = \Config\Services::email();
    }

    public function sendOrderCreated(int $recipientId, string $email, string $name, string $orderNumber): bool
    {
        $subject = 'Pesanan #' . $orderNumber . ' Berhasil Dibuat';
        $body = 'Halo ' . $name . ',<br><br>'
            . 'Pesanan Anda dengan nomor <strong>' . $orderNumber . '</strong> telah berhasil dibuat.<br><br>'
            . 'Silakan lakukan pembayaran dan upload bukti transfer melalui dashboard pesanan Anda.<br><br>'
            . 'Terima kasih.<br>CV Shania Berkah Tehnik';

        return $this->queue($recipientId, null, 'order_created', $email, $subject, $body);
    }

    public function sendPaymentVerified(int $recipientId, string $email, string $name, string $orderNumber): bool
    {
        $subject = 'Pembayaran Pesanan #' . $orderNumber . ' Telah Diverifikasi';
        $body = 'Halo ' . $name . ',<br><br>'
            . 'Pembayaran untuk pesanan <strong>' . $orderNumber . '</strong> telah diverifikasi.<br><br>'
            . 'Pesanan Anda sedang diproses.<br><br>'
            . 'Terima kasih.<br>CV Shania Berkah Tehnik';

        return $this->queue($recipientId, null, 'payment_verified', $email, $subject, $body);
    }

    public function sendStatusUpdated(int $recipientId, string $email, string $name, string $orderNumber, string $newStatus): bool
    {
        $subject = 'Status Pesanan #' . $orderNumber . ' Telah Berubah';
        $body = 'Halo ' . $name . ',<br><br>'
            . 'Status pesanan <strong>' . $orderNumber . '</strong> telah berubah menjadi: <strong>' . $newStatus . '</strong><br><br>'
            . 'Silakan cek dashboard untuk info lebih lanjut.<br><br>'
            . 'Terima kasih.<br>CV Shania Berkah Tehnik';

        return $this->queue($recipientId, null, 'status_updated', $email, $subject, $body);
    }

    public function sendOrderShipped(int $recipientId, string $email, string $name, string $orderNumber, ?string $trackingNumber = null): bool
    {
        $subject = 'Pesanan #' . $orderNumber . ' Telah Dikirim';
        $body = 'Halo ' . $name . ',<br><br>'
            . 'Pesanan <strong>' . $orderNumber . '</strong> telah dikirim.'
            . ($trackingNumber ? '<br>Nomor Resi: <strong>' . $trackingNumber . '</strong>' : '')
            . '<br><br>Terima kasih.<br>CV Shania Berkah Tehnik';

        return $this->queue($recipientId, null, 'order_shipped', $email, $subject, $body);
    }

    protected function queue(int $recipientId, ?int $orderId, string $type, string $to, string $subject, string $body): bool
    {
        $notifModel = new NotificationModel();

        $notifModel->insert([
            'recipient_id'      => $recipientId,
            'order_id'          => $orderId,
            'notification_type' => $type,
            'email_subject'     => $subject,
            'email_body'        => $body,
            'status'            => 'pending',
        ]);

        try {
            $this->email->setTo($to);
            $this->email->setSubject($subject);
            $this->email->setMessage($body);

            if ($this->email->send()) {
                $notifModel->where('id', $notifModel->insertID())
                    ->set(['status' => 'sent', 'sent_at' => date('Y-m-d H:i:s')])
                    ->update();
                return true;
            }

            $notifModel->where('id', $notifModel->insertID())
                ->set(['status' => 'failed'])
                ->update();
            return false;
        } catch (\Exception $e) {
            $notifModel->where('id', $notifModel->insertID())
                ->set(['status' => 'failed'])
                ->update();
            return false;
        }
    }
}
