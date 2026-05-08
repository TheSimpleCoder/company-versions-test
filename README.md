# Laravel Company Versioning API

REST API для створення та оновлення компаній з підтримкою версійності даних.

---

# Розгортання проєкту

## Клонування репозиторію

```bash
git clone https://github.com/TheSimpleCoder/company-versions-test.git
cd company-versions-test
```

---

## Встановлення залежностей

```bash
composer install
```

---

## Створення .env

```bash
cp .env.example .env
```

---

## Запуск Laravel Sail

```bash
./vendor/bin/sail up -d
```

---

## Генерація APP_KEY

```bash
./vendor/bin/sail artisan key:generate
```

---

## Виконання міграцій

```bash
./vendor/bin/sail artisan migrate
```

---

# API Routes

## Створення / оновлення компанії

### Endpoint

```http
POST /api/company/store
```

### Тіло запиту

```json
{
  "name": "ТОВ Українська енергетична біржа",
  "edrpou": "37027819",
  "address": "01001, Україна, м. Київ, вул. Хрещатик, 44"
}
```

---

### Приклади відповідей

## Створено

```json
{
  "status": "created",
  "company_id": 1,
  "version": 1
}
```

## Оновлено

```json
{
  "status": "updated",
  "company_id": 1,
  "version": 2
}
```

## Дублікат

```json
{
  "status": "duplicate",
  "company_id": 1,
  "version": 2
}
```

---

# Отримання історії версій компанії

### Endpoint

```http
GET /api/company/{edrpou}/versions
```

### Приклад

```http
GET /api/company/37027819/versions
```

---

### Приклад відповіді

```json
{
  "data": {
    "id": 1,
    "name": "ТОВ Українська енергетична біржа",
    "edrpou": "37027819",
    "address": "01001, Україна, м. Київ, вул. Хрещатик, 44",
    "created_at": "2026-05-08T10:00:00.000000Z",
    "updated_at": "2026-05-08T11:00:00.000000Z"
  },
  "versions": [
    {
      "version": 1,
      "data": {
        "name": "ТОВ Українська енергетична біржа",
        "edrpou": "37027819",
        "address": "Стара адреса"
      },
      "created_at": "2026-05-08T10:00:00.000000Z"
    },
    {
      "version": 2,
      "data": {
        "name": "ТОВ Українська енергетична біржа",
        "edrpou": "37027819",
        "address": "Нова адреса"
      },
      "created_at": "2026-05-08T11:00:00.000000Z"
    }
  ]
}
```
