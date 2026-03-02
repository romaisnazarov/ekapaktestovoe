## Проект на Laravel

Небольшой сервис на **Laravel 12** для работы с заказами.

---

### Требования

- **PHP**: >= 8.4  
- **Composer**  
- **PostgreSQL**  

---

### Как поднять проект

1. **Клонировать репозиторий и перейти в директорию**

```bash
git clone <url-репозитория>
cd ekapaktestovoe
```

2. **Установить зависимости**

```bash
composer install
```

3. **Создать `.env` и сгенерировать ключ**

```bash
cp .env.example .env
php artisan key:generate
```

4. **Настроить БД в `.env`**

Заполнить переменные:

- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

5. **Накатить миграции**

```bash
php artisan migrate
```

### Миграции

- Накатить миграции:

```bash
php artisan migrate
```

- Пересоздать схему БД (очистка и повторный запуск миграций):

```bash
php artisan migrate:fresh
```

---

### Тесты

1. Убедитесь, что зависимости установлены:

```bash
composer install
```

2. Запустите тесты:

```bash
php artisan test
```


