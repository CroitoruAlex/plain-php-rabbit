#!/bin/bash
set -e

host=${RABBITMQ_HOST:-rabbitmq}
port=${RABBITMQ_PORT:-5672}

echo "Waiting for RabbitMQ at $host:$port..."

until nc -z $host $port; do
  echo "RabbitMQ not ready yet. Sleeping..."
  sleep 2
done

echo "✅ RabbitMQ is up. Running setup_queues.php..."
php init/setup_queues.php

echo "🚀 Starting Apache..."
exec apache2-foreground
