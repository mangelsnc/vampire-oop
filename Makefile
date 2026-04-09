IMAGE := vampire-oop

.PHONY: build run test shell rebuild clean

## Construye la imagen Docker con PHP 8.4 y las dependencias de Composer.
build:
	docker build -t $(IMAGE) .

## Ejecuta app.php dentro del contenedor y muestra el combate.
run: build
	docker run --rm $(IMAGE)

## Lanza la suite de PHPUnit dentro del contenedor.
test: build
	docker run --rm $(IMAGE) vendor/bin/phpunit --colors=always

## Abre una shell interactiva dentro del contenedor.
shell: build
	docker run --rm -it $(IMAGE) sh

## Reconstruye la imagen desde cero, sin usar caché.
rebuild:
	docker build --no-cache -t $(IMAGE) .

## Elimina la imagen local.
clean:
	docker rmi $(IMAGE) || true
