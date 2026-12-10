# Airbox Symfony example

Send and receive WhatsApp and Instagram messages with [Airbox](https://airboxhq.dev) from a Symfony controller: one REST API for both. The example sends on WhatsApp. To send on Instagram, set `channel` to `instagram` and `to` to the `from` of the customer's message.

## Run it

1. Get a test key: sign up at [app.airboxhq.dev/signup](https://app.airboxhq.dev/signup). A test key sends to a simulator, so nothing reaches a real phone.
2. Put it in `.env.local`, which git ignores:

   ```bash
   echo "AIRBOX_API_KEY=your-test-key" > .env.local
   ```

3. Install and start the server, on PHP 8.2 or later:

   ```bash
   composer install
   php -S localhost:8000 -t public
   ```

Then send a message:

```bash
curl -X POST http://localhost:8000/send-text
```

`config/services.yaml` gives the SDK's `Airbox\Client` the key, so a controller takes it as an argument.

## Receive webhooks

Customers' replies come to `/webhooks`. On the Webhook page of your Airbox account set `https://<your-host>/webhooks`, then copy the signing secret into `AIRBOX_WEBHOOK_SECRET` in `.env.local`. The route is in `src/Controller/WebhooksController.php`. It checks the signature with the SDK and logs each message.

## Docs

The [docs](https://airboxhq.dev/docs) cover every call, and [llms-full.txt](https://airboxhq.dev/llms-full.txt) gives a coding agent the whole API in one file.

## License

MIT
