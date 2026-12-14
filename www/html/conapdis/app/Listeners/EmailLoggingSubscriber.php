<?php

namespace App\Listeners;

use App\Models\EmailLog;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Email as SymfonyEmail;

class EmailLoggingSubscriber
{
    public function subscribe($events): void
    {
        $events->listen(MessageSending::class, [self::class, 'onMessageSending']);
        $events->listen(MessageSent::class, [self::class, 'onMessageSent']);
        $events->listen(JobFailed::class, [self::class, 'onJobFailed']);
    }

    public function onMessageSending(MessageSending $event): void
    {
        $message = $event->message;

        // Ensure a UUID header exists so we can correlate later
        $uuid = (string) Str::uuid();
        try {
            $this->setHeader($message, 'X-Email-Log-UUID', $uuid);
        } catch (\Throwable $e) {
            // Non-fatal
        }

        // Extract recipients and subject in a way compatible with Swift/Symfony
        [$to, $cc, $bcc, $subject] = $this->extractAddressesAndSubject($message);

        $user = Auth::user();

        EmailLog::create([
            'message_uuid' => $uuid,
            'subject' => $subject,
            'to' => array_values($to),
            'cc' => empty($cc) ? null : array_values($cc),
            'bcc' => empty($bcc) ? null : array_values($bcc),
            'status' => 'sending',
            'user_id' => $user->id ?? null,
            'modulo_id' => $user->modulo_id ?? null,
            'transport' => config('mail.default'),
        ]);
    }

    public function onMessageSent(MessageSent $event): void
    {
        $message = $event->message;
        $uuid = $this->getHeader($message, 'X-Email-Log-UUID');
        $messageId = $this->getMessageId($message);

        $htmlPath = null;
        try {
            $html = $this->getHtmlBody($message);
            if ($html) {
                $uuidForPath = $uuid ?: ($messageId ? sha1($messageId) : (string) Str::uuid());
                $dir = storage_path('app/email-logs');
                if (!is_dir($dir)) {
                    @mkdir($dir, 0775, true);
                }
                $htmlPath = 'email-logs/' . $uuidForPath . '.html';
                $safeHtml = $this->sanitizeHtmlForLogs($html);
                file_put_contents(storage_path('app/' . $htmlPath), $safeHtml);
            }
        } catch (\Throwable $e) {
            // Ignore snapshot errors
        }

        $query = EmailLog::query();
        if ($uuid) {
            $query->where('message_uuid', $uuid);
        } elseif ($messageId) {
            $query->whereNull('message_uuid')->where('message_id', $messageId);
        }

        $query->latest('id')->limit(1)->update([
            'status' => 'sent',
            'message_id' => $messageId,
            'sent_at' => now(),
            'html_path' => $htmlPath,
        ]);
    }

    public function onJobFailed(JobFailed $event): void
    {
        // If a queued mailable failed, mark the latest 'sending' email as failed.
        $name = $event->job->resolveName();
        if (is_string($name) && str_contains($name, 'SendQueuedMailable')) {
            EmailLog::where('status', 'sending')
                ->latest('id')
                ->limit(1)
                ->update([
                    'status' => 'failed',
                    'failed_at' => now(),
                    'error' => substr((string) $event->exception, 0, 8000),
                ]);
        }
    }

    private function extractAddressesAndSubject($message): array
    {
        $to = $cc = $bcc = [];
        $subject = null;

        try {
            if ($message instanceof SymfonyEmail) {
                $to = $this->addressesToArray($message->getTo());
                $cc = $this->addressesToArray($message->getCc() ?? []);
                $bcc = $this->addressesToArray($message->getBcc() ?? []);
                $subject = $message->getSubject();
            } else {
                // Swift_Message fallback
                $to = $message->getTo() ? array_keys($message->getTo()) : [];
                $cc = $message->getCc() ? array_keys($message->getCc()) : [];
                $bcc = $message->getBcc() ? array_keys($message->getBcc()) : [];
                $subject = $message->getSubject();
            }
        } catch (\Throwable $e) {
            // ignore
        }

        return [$to, $cc, $bcc, $subject];
    }

    private function getMessageId($message): ?string
    {
        try {
            if ($message instanceof SymfonyEmail) {
                $h = $message->getHeaders()->get('Message-ID');
                if ($h) {
                    return method_exists($h, 'getBodyAsString') ? $h->getBodyAsString() : (string) $h;
                }
            } else {
                return $message->getId();
            }
        } catch (\Throwable $e) {}
        return null;
    }

    private function setHeader($message, string $name, string $value): void
    {
        if ($message instanceof SymfonyEmail) {
            $message->getHeaders()->addTextHeader($name, $value);
        } else {
            $message->getHeaders()->addTextHeader($name, $value);
        }
    }

    private function getHeader($message, string $name): ?string
    {
        try {
            if ($message instanceof SymfonyEmail) {
                $h = $message->getHeaders()->get($name);
                if ($h) { return method_exists($h, 'getBodyAsString') ? $h->getBodyAsString() : (string) $h; }
            } else {
                $h = $message->getHeaders()->get($name);
                if ($h) { return $h->getFieldBody(); }
            }
        } catch (\Throwable $e) {}
        return null;
    }

    private function getHtmlBody($message): ?string
    {
        try {
            if ($message instanceof SymfonyEmail) {
                return $message->getHtmlBody();
            } else {
                $type = $message->getContentType();
                if (str_contains(strtolower($type ?? ''), 'html')) {
                    return $message->getBody();
                }
            }
        } catch (\Throwable $e) {}
        return null;
    }

    private function addressesToArray($addresses): array
    {
        $out = [];
        foreach ($addresses as $a) {
            try {
                $out[] = method_exists($a, 'getAddress') ? $a->getAddress() : (string) $a;
            } catch (\Throwable $e) {}
        }
        return $out;
    }

    private function sanitizeHtmlForLogs(?string $html): ?string
    {
        return $html;
    }
}
