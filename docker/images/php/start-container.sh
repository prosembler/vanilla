#!/bin/bash

php -d xdebug.idekey="PHPSTORM" \
    -d xdebug.mode="debug" \
    -d xdebug.start_with_request="trigger" \
    -d xdebug.output_dir="/var/log/xdebug" \
    -d xdebug.profiler_output_name="trace.%R" \
    -d xdebug.log="/var/log/xdebug/www.log" \
    -d xdebug.client_host="host.docker.internal" &

PHP_PID=$!

trap "kill -TERM $PHP_PID" TERM INT

wait $PHP_PID
