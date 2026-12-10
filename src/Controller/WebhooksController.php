<?php

namespace App\Controller;

use Airbox\Events\MessageReceived;
use Airbox\Webhook;
use Airbox\WebhookVerificationException;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WebhooksController
{
    #[Route('/webhooks', methods: ['POST'])]
    public function receive(
        Request $request,
        LoggerInterface $logger,
        #[Autowire(env: 'AIRBOX_WEBHOOK_SECRET')] string $secret,
    ): Response {
        try {
            $event = Webhook::verify($request->getContent(), $request->headers->all(), $secret);
        } catch (WebhookVerificationException) {
            return new Response(status: 400);
        }

        if ($event instanceof MessageReceived) {
            $logger->info('{from}: {body}', ['from' => $event->data['from'], 'body' => $event->data['text']['body'] ?? '']);
        }

        return new Response();
    }
}
