Bem-vindo(a) ao repositório do **deteccao-cola-tcc**! Este projeto foi iniciado com [Laravel](https://laravel.com), um framework PHP elegante e poderoso para construção de aplicações web modernas.

# Rodar do zero

```bash
docker stop $(docker ps -aq) &&  docker system prune -a && docker network create tcc-cola-network && docker compose up --build
```


# Rodar pelo docker 

```bash
docker network create tcc-cola-network
```


```bash
  docker-compose up --build
```
após a rodagem entre na pasta do frontend e rode:

```bash
  npm install --legacy-peer-deps
  ng s --configuration=development
```

# Rodar manualmente
Antes de começar, certifique-se de que você tem os seguintes pré-requisitos instalados:

- PHP >= 8.1
- Composer
- MySQL ou outro banco de dados compatível
- node js

## ⚙️ Instalação Backend
Clone o repositório:
```bash
git init
git remote add origin git@github.com:guipeeix7/deteccao-cola-tcc.com.br.git
git pull origin main
cd ./backend
composer install --no-plugins --no-scripts
php artisan key:generate
php artisan serve
```

## ⚙️ Banco de dados
Rode direto
```bash
cd <pasta do projeto>/backups
mysql -u root -p nome_do_banco < ./<last_database_backup>
```



Trabalhando para relevantar o docker e github ci/cd.
