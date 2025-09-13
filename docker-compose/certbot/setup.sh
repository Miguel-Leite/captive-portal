#!/bin/bash
# add-apt-repository ppa:certbot/certbot
sudo apt-get install python3-certbot-nginx
pwd && ls -lha ./
certbot certonly --reinstall --webroot --webroot-path=/var/www/certbot
--email $CERTBOT_EMAIL --agree-tos --no-eff-email
-d $APP_TENANT_API