.PHONY: app-up app-down socket-up socket-down

app-up:
	docker-compose up -d --build

app-down:
	docker-compose down

socket-up:
    docker-compose -f socket.docker-compose.yml up -d --build

socket-down:
    docker-compose -f socket.docker-compose.yml down