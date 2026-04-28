<?php

declare(strict_types=1);

namespace App\Tests\Notification;

use Symfony\Component\Notifier\Notification\Notification;
use Symfony\Component\Notifier\NotifierInterface;
use Symfony\Component\Notifier\Recipient\RecipientInterface;

final class SpyNotifier implements NotifierInterface
{
    public ?Notification $notification = null;

    /**
     * @var list<RecipientInterface>
     */
    public array $recipients = [];

    public int $sendCount = 0;

    public function send(Notification $notification, RecipientInterface ...$recipients): void
    {
        $this->notification = $notification;
        $this->recipients = array_values($recipients);
        ++$this->sendCount;
    }
}
