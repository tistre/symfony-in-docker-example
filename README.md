 # Simple example of a Symfony 8 project in Docker

This repository contains a minimal example of using these together: 

* [PHP](https://www.php.net) 8.6
* [Composer](https://getcomposer.org)
* [Symfony](https://symfony.com) 4 framework
* [nginx](https://nginx.org) Web server
* [Docker](https://www.docker.com)

First, build the PHP Docker image:

```shell
docker compose build php
```
After building, test whether the basic software is running:

```shell
docker compose run --rm php composer --version
```

```shell
docker compose run --rm php symfony check:requirements
```

I set up the Symfony application like this (you don’t need to do this if you work with a clone of this repo):

```shell
docker compose run --rm php symfony new app --version="8.2.*" --no-git
```
 
You can now start the app: 

```shell
docker compose up -d
```

You can access the application on `http://localhost:8080/`.

Run commands like this:

```shell
docker compose run --rm php bin/console about
```

To stop the app:

```shell
docker compose down
```

As the next step, you will likely want to [create your first page in Symfony](https://symfony.com/doc/current/page_creation.html)!
