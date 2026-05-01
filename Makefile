SHELL := /bin/bash

.PHONY: build start stop restart logs migrate db-backup db-restore ssl-init ssl-renew

build:
	./scripts/manage.sh build

start:
	./scripts/manage.sh start

stop:
	./scripts/manage.sh stop

restart:
	./scripts/manage.sh restart

logs:
	./scripts/manage.sh logs

migrate:
	./scripts/manage.sh migrate

db-backup:
	./scripts/manage.sh db-backup

db-restore:
	@if [ -z "$(FILE)" ]; then echo "Usage: make db-restore FILE=path/to/file.sql"; exit 1; fi
	./scripts/manage.sh db-restore "$(FILE)"

ssl-init:
	./scripts/manage.sh ssl-init

ssl-renew:
	./scripts/manage.sh ssl-renew
