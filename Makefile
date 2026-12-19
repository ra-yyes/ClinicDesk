.PHONY: build run stop logs clean

build:
	docker compose build

run:
	docker compose up -d --build
	@echo ClinicDesk running at http://localhost:8080

stop:
	docker compose down

logs:
	docker compose logs -f

clean:
	docker compose down -v --rmi local
