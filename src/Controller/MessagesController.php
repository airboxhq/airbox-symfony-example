<?php

namespace App\Controller;

use Airbox\AirboxException;
use Airbox\Client;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\Routing\Attribute\Route;

final class MessagesController
{
    #[Route('/send-text', methods: ['POST'])]
    public function sendText(Client $client): JsonResponse
    {
        try {
            $data = $client->messages->sendText([
                'to' => '+77011234567',
                'body' => 'Hello! Your order #1042 is ready, and you can pick it up today until 8 pm.',
                'channel' => 'whatsapp',
            ], ['idempotency_key' => 'order-1042']);
        } catch (AirboxException $error) {
            throw new HttpException(502, "{$error->errorCode}: {$error->getMessage()} ({$error->requestId})", $error);
        }

        return new JsonResponse($data);
    }
}
