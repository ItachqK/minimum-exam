# ER-диаграмма

Схема зависит от дампа. Ниже — вариант «Учусь» (В5-2026). Для других вариантов
имена таблиц и полей смотрите в `config/site.php`.

```mermaid
erDiagram
    USERS ||--o{ APPLICATIONS : "id_user"
    COURSES ||--o{ APPLICATIONS : "id_course"
    STATUSES ||--o{ APPLICATIONS : "id_status"
    APPLICATIONS ||--o| REVIEWS : "id_application"

    USERS {
        int id PK
        varchar fullName
        int phone
        varchar e_mail
        varchar login UK
        varchar password
        enum role
    }

    COURSES {
        int id PK
        varchar nameCourse
        varchar fotoCourse
    }

    STATUSES {
        int id PK
        varchar nameStatus
    }

    APPLICATIONS {
        int id PK
        int id_user FK
        int id_course FK
        date startDate
        enum payMethod
        int id_status FK
    }

    REVIEWS {
        int id
        int id_application FK
        varchar textReview
        timestamp dateReview
    }
```

## Текстом

```
users(id, fullName, phone, e_mail, login UNIQUE, password, role)
courses(id, nameCourse, fotoCourse)
statuses(id, nameStatus)
applications(id, id_user → users.id, id_course → courses.id,
             startDate, payMethod, id_status → statuses.id)
reviews(id, id_application → applications.id, textReview, dateReview)
```

## Связи

| Откуда | Куда | Правило |
|---|---|---|
| applications.id_user | users.id | один пользователь — много заявок |
| applications.id_course | courses.id | один курс — много заявок |
| applications.id_status | statuses.id | статус меняется только вперёд |
| reviews.id_application | applications.id | одна заявка — один отзыв |

## Что доработано по сравнению с дампом

- `users.phone`: `INT` → `VARCHAR(20)` — номер не влезал;
- `users.e_mail`: `VARCHAR(15)` → `VARCHAR(120)`;
- `reviews.id`: добавлен первичный ключ и `AUTO_INCREMENT`.
