# Blogy.

Блог на PHP 8.1+, Smarty 5 и MySQL 8.4. Стили написаны на SCSS.

## Запуск

```bash
make up
```

[http://localhost:8080](http://localhost:8080)

Нужны Docker и Docker Compose v2. Команда собирает приложение, запускает MySQL и заполняет базу демонстрационными данными.

Без Make:

```bash
docker compose -f .docker/compose.yaml up -d --build --wait
docker compose -f .docker/compose.yaml exec -T app php bin/seed.php
```

Порт и параметры базы можно настроить в `.docker/.env`, скопировав `.docker/.env.example`. MySQL хранит данные и параметры созданных пользователей в Docker volume.

```bash
make seed   # добавить демонстрационные данные повторно
make logs   # логи приложения и MySQL
make down   # остановить контейнеры, сохранив данные
```

## Архитектура

```text
public/index.php         Создание зависимостей
src/
  Router.php             Маршрутизация
  Http/                  HTTP-запрос, методы и статусы
  Database.php           Подключение PDO
  Module/
    Article/             Статьи, сортировка, пагинация и просмотры
    Category/            Категории и их связи со статьями
    Blog/                Сборка данных страниц и рендер Smarty
templates/               Шаблоны страниц и компонентов
database/                Схема MySQL и демонстрационные данные
bin/seed.php             Сидер
assets/scss/             Исходники стилей
.docker/                 Dockerfile, Compose и Apache
```

Маршрутизатор передаёт HTTP-запрос контроллеру, который проверяет параметры и создаёт Request DTO. `BlogApiManageService` получает данные через `ArticleManageServiceInterface` и `CategoryManageServiceInterface`. Каждый модуль использует свой репозиторий. API-сервис преобразует Repository DTO в Response DTO для Smarty.

Зависимости внедряются через конструкторы в `public/index.php`. DTO содержат приватные readonly-свойства и геттеры. Enum `ArticleSort` ограничивает допустимые варианты сортировки.

## Запросы к MySQL

- Главная — выборка категорий со статьями и выборка трёх последних статей каждой категории через `ROW_NUMBER()`. PDO читает результаты без буферизации, PHP-генератор передаёт по одной группе статей в Smarty.
- Категория — по шесть статей на страницу, сортировка по дате или просмотрам по убыванию. При совпадении значений используется дата и ID.
- Статья — каждый GET увеличивает просмотры через `UPDATE ... SET views = views + 1`. Похожие статьи выбираются по количеству общих категорий, затем по дате. Текущая статья исключается.

Таблица `article_category` реализует связь многие-ко-многим. Составной первичный ключ исключает дубликаты связей, внешние ключи поддерживают целостность данных. Запросы используют подготовленные выражения PDO, Smarty экранирует вывод.

Сидер добавляет четыре категории и 16 статей в одной транзакции. Повторный запуск сохраняет накопленные просмотры и существующие записи.

## Стили

Готовый CSS включён в проект. Node.js нужен для пересборки SCSS.

```bash
npm ci
npm run build
make up
```

## Проверка

```bash
make check   # PHPStan (максимальный уровень), PHP-CS-Fixer и PHPUnit
make stan    # статический анализ
make style   # проверка PSR-12
make test    # unit- и интеграционные тесты
```

Приложение и тестовый Docker-образ используют PHP 8.3. PHPUnit использует отдельную MySQL-базу с временным хранилищем. PHPStan, PHP-CS-Fixer и PHPUnit устанавливаются только для разработки.

- Главная — [localhost:8080](http://localhost:8080).
- Категория с двумя страницами — [localhost:8080/category/1](http://localhost:8080/category/1).
- Сортировка по просмотрам — [localhost:8080/category/1?sort=views&page=2](http://localhost:8080/category/1?sort=views&page=2).
- Статья с несколькими категориями — [localhost:8080/article/2](http://localhost:8080/article/2).

## Иллюстрации

Иллюстрации демонстрационных статей сгенерированы через ImageGen и находятся в `public/assets/images/`. Разрешение обложек — 1536 × 1024.
