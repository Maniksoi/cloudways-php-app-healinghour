# Cloudways PHP Starter

A tiny PHP starter ready for Cloudways. Drop this folder into your Cloudways application root. The `public/` folder is your webroot.

## How to deploy (quick)
1. In Cloudways, **Launch** a server with **Custom PHP** app.
2. Open **Access Details** → get your **SFTP** or **SSH** credentials.
3. Upload this entire folder to: `/home/master/applications/<APP_ID>/` so that the `public` directory replaces/merges with the existing `public`.
4. Visit your **Application URL** to see "Hello from Cloudways".
5. (Optional) Add your domain in **Domain Management** and issue SSL in **SSL Certificate**.

## Database (MySQL) (optional)
- In the Cloudways app panel, open **MySQL Access** and copy the DB name, user, and password.
- Update `config.php` with those values.
- Then visit `/db-test` to verify the connection.

## Git deployment (optional)
- In your Cloudways app → **Deployment via Git**. Generate SSH Key and add it to GitHub/GitLab.
- Set the repo URL and branch. Deploy.
- You can also set up auto-deploy via webhook in the same screen.


## HubSpot Webhook Endpoint
- Endpoint: `POST /webhooks/hubspot`
- Configure your HubSpot **App Webhooks** or **Workflow Webhook** to send JSON to:
  - `https://<your-domain>/webhooks/hubspot` (or your Cloudways temporary URL)
- (Recommended) Set `HUBSPOT_CLIENT_SECRET` in **Application Settings → Variables** so signature verification works.
- Test locally with:
  ```bash
  curl -X POST https://<your-domain>/webhooks/hubspot     -H 'Content-Type: application/json'     -d '[{"eventId":"test","objectId":1}]'
  ```
