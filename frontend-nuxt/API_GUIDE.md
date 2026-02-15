# TumbuhHub API Guide

> Base URL: `/api/v1`

---

## Response Format

### Success Response

```json
{
  "code": 200,
  "message": "Success",
  "data": { ... }
}
```

### Created Response (201)

```json
{
  "code": 201,
  "message": "Created",
  "data": { ... }
}
```

### Error Response

```json
{
    "code": 400,
    "message": "Error message"
}
```

### Validation Error Response (422)

```json
{
    "message": "The email field is required.",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password field must be at least 8 characters."]
    }
}
```

### Unauthorized (401)

```json
{
    "code": 401,
    "message": "Unauthorized"
}
```

### Not Found (404)

```json
{
    "code": 404,
    "message": "Not Found"
}
```

### Paginated Response

```json
{
  "code": 200,
  "message": "Success",
  "data": {
    "current_page": 1,
    "data": [ ... ],
    "per_page": 10,
    "total": 100,
    "last_page": 10
  }
}
```

---

## Common Query Parameters (List Endpoints)

| Parameter          | Type   | Description                  | Default      |
| ------------------ | ------ | ---------------------------- | ------------ |
| `search`           | string | Search keyword               | -            |
| `searchBySpecific` | string | Search in specific column    | -            |
| `orderBy`          | string | Column to sort by            | `updated_at` |
| `order`            | string | Sort direction: `asc`/`desc` | `desc`       |
| `paginate`         | number | Items per page               | `10`         |

---

## 1. Authentication

### POST `/login`

Login and get access token.

**Auth:** No

| Field      | Type   | Validation       |
| ---------- | ------ | ---------------- |
| `email`    | string | required, email  |
| `password` | string | required, string |

**Response:**

```json
{
    "code": 200,
    "message": "Success",
    "data": {
        "token": "1|abc...",
        "token_type": "Bearer"
    }
}
```

---

### POST `/register`

Register a new user.

**Auth:** No

| Field                   | Type   | Validation                                         |
| ----------------------- | ------ | -------------------------------------------------- |
| `name`                  | string | nullable, string, max:255                          |
| `email`                 | string | **required**, email, unique:users                  |
| `phone`                 | string | nullable, numeric, unique:users                    |
| `password`              | string | **required**, string, min:8, confirmed             |
| `password_confirmation` | string | **required** (for confirmed rule)                  |
| `role`                  | string | **required**, string, in: `owner`, `sales`, `user` |

> **Note:** `role=owner` sets status to `inactive`, others are `active`.

---

### PUT `/register`

Validate email with OTP.

**Auth:** No

| Field   | Type   | Validation                        |
| ------- | ------ | --------------------------------- |
| `email` | string | **required**, email, exists:users |
| `otp`   | string | **required**, string              |

---

### POST `/register/resend-otp`

Resend OTP to email.

**Auth:** No

| Field   | Type   | Validation                        |
| ------- | ------ | --------------------------------- |
| `email` | string | **required**, email, exists:users |

---

### POST `/password/reset`

Request password reset OTP.

**Auth:** No

| Field   | Type   | Validation                        |
| ------- | ------ | --------------------------------- |
| `email` | string | **required**, email, exists:users |

---

### PUT `/password/reset`

Reset password with OTP.

**Auth:** No

| Field                   | Type   | Validation                             |
| ----------------------- | ------ | -------------------------------------- |
| `email`                 | string | **required**, email, exists:users      |
| `otp`                   | string | **required**, string                   |
| `password`              | string | **required**, string, min:8, confirmed |
| `password_confirmation` | string | **required** (for confirmed rule)      |

---

### POST `/password/resend-otp`

Resend password reset OTP.

**Auth:** No

| Field   | Type   | Validation                        |
| ------- | ------ | --------------------------------- |
| `email` | string | **required**, email, exists:users |

---

### GET `/me`

Get authenticated user profile.

**Auth:** Yes (Bearer Token)

---

### PUT `/me`

Update authenticated user profile.

**Auth:** Yes (Bearer Token)

| Field      | Type   | Validation                         |
| ---------- | ------ | ---------------------------------- |
| `name`     | string | **required**, string, max:255      |
| `email`    | string | **required**, email, unique:users  |
| `phone`    | string | nullable, unique:users             |
| `referral` | string | nullable, string, unique:users     |
| `password` | string | nullable, string, min:8, confirmed |
| `image`    | file   | nullable, image, max:2048 (2MB)    |

---

### POST `/logout`

Logout current user.

**Auth:** Yes (Bearer Token)

---

## 2. Dashboard

> Base: `/api/v1/dashboard` | **Auth:** Yes (Bearer Token)

### GET `/total-owners`

**Access:** Super Admin only

---

### GET `/total-programs`

Returns total programs (filtered by owner for non-super admin).

---

### GET `/total-program-registrations`

---

### GET `/total-program-views`

| Field  | Type | Validation                          |
| ------ | ---- | ----------------------------------- |
| `from` | date | nullable, date                      |
| `to`   | date | nullable, date, after_or_equal:from |

---

### GET `/total-program-shares`

| Field  | Type | Validation                          |
| ------ | ---- | ----------------------------------- |
| `from` | date | nullable, date                      |
| `to`   | date | nullable, date, after_or_equal:from |

---

### GET `/total-sales`

---

### GET `/top-5-program`

| Field    | Type    | Validation                                                            |
| -------- | ------- | --------------------------------------------------------------------- |
| `period` | string  | **required**, in: `minute`, `hour`, `1hours`, `2hours`, ... `century` |
| `top`    | integer | **required**, integer, min:1, max:20                                  |

---

### GET `/top-sales`

| Field | Type    | Validation                           |
| ----- | ------- | ------------------------------------ |
| `top` | integer | **required**, integer, min:1, max:20 |

---

### GET `/monthly-user-growth`

| Field  | Type    | Validation                                |
| ------ | ------- | ----------------------------------------- |
| `year` | integer | **required**, integer, min:2000, max:2100 |

---

### GET `/list-program-views`

| Field        | Type    | Validation                          |
| ------------ | ------- | ----------------------------------- |
| `program_id` | integer | nullable, exists:programs           |
| `from`       | date    | nullable, date                      |
| `to`         | date    | nullable, date, after_or_equal:from |

---

### GET `/list-program-shares`

| Field        | Type    | Validation                          |
| ------------ | ------- | ----------------------------------- |
| `program_id` | integer | nullable, exists:programs           |
| `from`       | date    | nullable, date                      |
| `to`         | date    | nullable, date, after_or_equal:from |

---

### GET `/list-program-registrations`

| Field        | Type    | Validation                          |
| ------------ | ------- | ----------------------------------- |
| `program_id` | integer | nullable, exists:programs           |
| `sales_id`   | integer | nullable, exists:users              |
| `from`       | date    | nullable, date                      |
| `to`         | date    | nullable, date, after_or_equal:from |

---

## 3. Programs

> Base: `/api/v1/program` | **Auth:** Yes (Bearer Token)

### Program Categories

#### GET `/categories`

List categories with pagination.

#### GET `/categories/{id}`

Get single category.

#### POST `/categories`

| Field         | Type    | Validation                    |
| ------------- | ------- | ----------------------------- |
| `name`        | string  | **required**, string, max:255 |
| `description` | string  | nullable, string              |
| `status`      | boolean | **required**, boolean         |

#### PUT `/categories/{id}`

Same validation as POST.

#### DELETE `/categories/{id}`

---

### Programs

#### GET `/programs`

**Query filters:**

| Parameter             | Type    | Description        |
| --------------------- | ------- | ------------------ |
| `program_category_id` | integer | Filter by category |
| `owner_id`            | integer | Filter by owner    |
| `status`              | string  | Filter by status   |

#### GET `/programs/{id}`

#### POST `/programs`

| Field                 | Type    | Validation                                             |
| --------------------- | ------- | ------------------------------------------------------ |
| `program_category_id` | integer | **required**, exists:program_categories                |
| `owner_id`            | integer | **required**, exists:users                             |
| `title`               | string  | **required**, string, max:255                          |
| `sub_title`           | string  | nullable, string, max:255                              |
| `description`         | string  | nullable, string                                       |
| `value`               | string  | nullable, string                                       |
| `value_description`   | string  | nullable, string                                       |
| `promotion`           | string  | nullable, string                                       |
| `benefit`             | string  | nullable, string                                       |
| `benefit_description` | string  | nullable, string                                       |
| `guide_description`   | string  | nullable, string                                       |
| `parameter`           | string  | nullable, string, max:255                              |
| `commission`          | number  | nullable, numeric                                      |
| `nominal`             | integer | nullable, integer                                      |
| `image`               | file    | nullable, image, max:10240 (10MB)                      |
| `marketing_tools`     | file    | nullable, file, mimes:pdf,jpg,jpeg,png,webp, max:10240 |
| `status`              | boolean | **required**, boolean                                  |

#### PUT `/programs/{id}`

Same validation as POST.

#### DELETE `/programs/{id}`

#### POST `/programs/share/{id}`

| Field       | Type   | Validation                    |
| ----------- | ------ | ----------------------------- |
| `shared_to` | string | **required**, string, max:255 |

> Rate limited: 1 per 30 minutes per user.

---

### Program Sales

#### GET `/sales`

**Query filters:** `program_id`, `owner_id`, `email`

#### GET `/sales/{id}`

#### POST `/sales`

| Field          | Type    | Validation                    |
| -------------- | ------- | ----------------------------- |
| `program_id`   | integer | **required**, exists:programs |
| `email`        | string  | **required**, email           |
| `is_corporate` | boolean | **required**, boolean         |
| `status`       | boolean | **required**, boolean         |

#### PUT `/sales/{id}`

Same validation as POST.

#### DELETE `/sales/{id}`

#### POST `/sales/export`

#### POST `/sales/import`

---

### Program Registrations

#### GET `/registrations`

**Query filters:** `program_id`, `owner_id`, `sales_id`, `from`, `to`, `email`

#### GET `/registrations/{id}`

#### POST `/registrations`

| Field             | Type    | Validation                    |
| ----------------- | ------- | ----------------------------- |
| `program_id`      | integer | **required**, exists:programs |
| `sales_id`        | integer | nullable, exists:users        |
| `name`            | string  | **required**, string, max:255 |
| `email`           | string  | **required**, email           |
| `phone`           | string  | nullable, string, max:20      |
| `parameter_value` | string  | nullable, string, max:255     |
| `status`          | boolean | **required**, boolean         |

#### PUT `/registrations/{id}`

Same validation as POST.

#### DELETE `/registrations/{id}`

#### POST `/registrations/export`

---

### Program Learnings

#### GET `/learning-categories`

#### GET `/learning-categories/{id}`

#### POST `/learning-categories`

#### PUT `/learning-categories/{id}`

#### DELETE `/learning-categories/{id}`

#### GET `/learnings`

**Query filters:** `program_id`, `program_learning_category_id`

#### GET `/learnings/{id}`

#### POST `/learnings`

| Field                          | Type    | Validation                                       |
| ------------------------------ | ------- | ------------------------------------------------ |
| `program_id`                   | integer | nullable, exists:programs                        |
| `program_learning_category_id` | integer | **required**, exists:program_learning_categories |
| `nomor`                        | integer | nullable, integer, min:0                         |
| `title`                        | string  | **required**, string, max:255                    |
| `description`                  | string  | nullable, string                                 |
| `file_pdf`                     | string  | nullable, string, max:500                        |
| `link_youtube`                 | string  | nullable, url, max:500                           |
| `file_video`                   | string  | nullable, string, max:500                        |
| `status`                       | boolean | **required**, boolean                            |
| `quiz_time_limit_minutes`      | integer | nullable, integer, min:1, max:480                |
| `quiz_minimum_score_percent`   | integer | nullable, integer, min:0, max:100                |

#### PUT `/learnings/{id}`

Same validation as POST.

#### DELETE `/learnings/{id}`

---

### Program Learning Quizzes

#### GET `/learning-quizzes`

**Query filters:** `program_learning_id`

#### GET `/learning-quizzes/{id}`

#### POST `/learning-quizzes`

| Field                 | Type    | Validation                                   |
| --------------------- | ------- | -------------------------------------------- |
| `program_learning_id` | integer | **required**, exists:program_learnings       |
| `nomor`               | integer | nullable, integer, min:0                     |
| `question`            | string  | **required**, string                         |
| `option_a`            | string  | nullable, string, max:500                    |
| `option_b`            | string  | nullable, string, max:500                    |
| `option_c`            | string  | nullable, string, max:500                    |
| `option_d`            | string  | nullable, string, max:500                    |
| `correct_option`      | string  | **required**, string, in: `A`, `B`, `C`, `D` |
| `status`              | boolean | **required**, boolean                        |

#### PUT `/learning-quizzes/{id}`

Same validation as POST.

#### DELETE `/learning-quizzes/{id}`

---

### Program Learning Sales

#### GET `/learning-sales`

#### GET `/learning-sales/{id}`

#### POST `/learning-sales`

#### PUT `/learning-sales/{id}`

#### DELETE `/learning-sales/{id}`

---

### Program Learning Quiz Sales

#### GET `/learning-quiz-sales`

#### GET `/learning-quiz-sales/{id}`

#### POST `/learning-quiz-sales`

#### PUT `/learning-quiz-sales/{id}`

#### DELETE `/learning-quiz-sales/{id}`

---

### Program Top

#### GET `/top-programs`

#### GET `/top-programs/{id}`

#### POST `/top-programs`

#### PUT `/top-programs/{id}`

#### DELETE `/top-programs/{id}`

---

### Program Sales Top

#### GET `/top-sales`

#### GET `/top-sales/{id}`

#### POST `/top-sales`

#### PUT `/top-sales/{id}`

#### DELETE `/top-sales/{id}`

---

### Program Shares

#### GET `/shares`

---

## 4. Public Endpoints

> Base: `/api/v1/public` | **Auth:** No

### POST `/programs/register`

Register for a program (public).

| Field             | Type    | Validation                                       |
| ----------------- | ------- | ------------------------------------------------ |
| `program_id`      | integer | **required**, integer, exists:programs           |
| `name`            | string  | **required**, string, max:255                    |
| `email`           | string  | **required**, email, max:255                     |
| `phone`           | string  | **required**, numeric                            |
| `parameter_value` | string  | nullable, string, max:255                        |
| `referral`        | string  | nullable, string, max:255, exists:users.referral |

---

### POST `/programs/sales`

Register as affiliate (public).

| Field          | Type    | Validation                             |
| -------------- | ------- | -------------------------------------- |
| `program_id`   | integer | **required**, integer, exists:programs |
| `email`        | string  | **required**, email, max:255           |
| `is_corporate` | boolean | **required**, boolean                  |

---

### GET `/program-categories`

### GET `/program-categories/{id}`

### GET `/programs`

**Query filters:** `program_category_id`, `owner_id`, `status`

### GET `/programs/{id}`

> Automatically tracks views and visitor location.

### GET `/programs/{program}/sales`

### GET `/top-programs`

### GET `/top-programs/{id}`

### GET `/top-sales`

### GET `/top-sales/{id}`

---

## 5. Users

> Base: `/api/v1/user` | **Auth:** Yes (Bearer Token)

### GET `/users`

**Query filters:** `role_id`

### GET `/users/{id}`

### POST `/users`

| Field                   | Type    | Validation                                                     |
| ----------------------- | ------- | -------------------------------------------------------------- |
| `role_id`               | integer | **required**, exists:roles                                     |
| `name`                  | string  | **required**, string, max:255                                  |
| `email`                 | string  | **required**, string, email, max:255, unique:users             |
| `phone`                 | string  | nullable, string, unique:users                                 |
| `password`              | string  | **required**, string, min:8, confirmed                         |
| `password_confirmation` | string  | **required** (for confirmed rule)                              |
| `is_corporate`          | boolean | **required**, boolean                                          |
| `status`                | string  | **required**, in: `active`, `inactive`, `pending`, `suspended` |

### PUT `/users/{id}`

| Field          | Type    | Validation                                                       |
| -------------- | ------- | ---------------------------------------------------------------- |
| `role_id`      | integer | **required**, exists:roles                                       |
| `name`         | string  | **required**, string, max:255                                    |
| `email`        | string  | **required**, string, email, max:255, unique:users (except self) |
| `phone`        | string  | nullable, string, max:255, unique:users (except self)            |
| `referral`     | string  | nullable, string, unique:users (except self)                     |
| `is_corporate` | boolean | **required**, boolean                                            |
| `status`       | string  | **required**, in: `active`, `inactive`, `pending`, `suspended`   |

### PUT `/users/{id}/password`

| Field                   | Type   | Validation                             |
| ----------------------- | ------ | -------------------------------------- |
| `password`              | string | **required**, string, min:8, confirmed |
| `password_confirmation` | string | **required** (for confirmed rule)      |

### PUT `/users/{id}/email`

Validate/verify user email.

### POST `/users/status`

Bulk update user status.

| Field    | Type    | Validation                                                     |
| -------- | ------- | -------------------------------------------------------------- |
| `user`   | array   | **required**, array                                            |
| `user.*` | integer | **required**, exists:users                                     |
| `status` | string  | **required**, in: `active`, `inactive`, `pending`, `suspended` |

### DELETE `/users/{id}`

### POST `/users/export`

### POST `/users/import`

---

## 6. Roles

> Base: `/api/v1/role` | **Auth:** Yes (Bearer Token)

### GET `/roles`

### GET `/roles/{id}`

### POST `/roles`

| Field  | Type   | Validation                                  |
| ------ | ------ | ------------------------------------------- |
| `name` | string | **required**, string, max:255, unique:roles |

### PUT `/roles/{id}`

| Field  | Type   | Validation                                                |
| ------ | ------ | --------------------------------------------------------- |
| `name` | string | **required**, string, max:255, unique:roles (except self) |

### DELETE `/roles/{id}`

---

## 7. Settings

> Base: `/api/v1/setting` | **Auth:** Yes (Bearer Token)

### GET `/`

**Query:** `forceRefresh` (optional)

### PUT `/`

| Field                   | Type   | Validation           |
| ----------------------- | ------ | -------------------- |
| `configuration`         | array  | **required**, array  |
| `configuration.*.key`   | string | **required**, string |
| `configuration.*.value` | string | nullable, string     |

### POST `/file`

| Field  | Type | Validation                                                         |
| ------ | ---- | ------------------------------------------------------------------ |
| `file` | file | **required**, file, mimes:png,jpg,jpeg,gif,svg,pdf, max:5120 (5MB) |

---

## 8. Notifications

> Base: `/api/v1/notification` | **Auth:** Yes (Bearer Token)

### GET `/`

List notifications.

### PUT `/read/{id}`

Mark single notification as read.

### PUT `/read-all`

Mark all notifications as read.

---

## 9. Likes

> Base: `/api/v1/like` | **Auth:** Yes (Bearer Token)

### GET `/`

**Query filters:** `user_id`, `likeable_type`, `likeable_id`

### PUT `/`

Toggle like.

| Field           | Type    | Validation                                             |
| --------------- | ------- | ------------------------------------------------------ |
| `likeable_id`   | integer | **required**, integer                                  |
| `likeable_type` | string  | **required**, string, in: `App\Models\Program\Program` |

---

## 10. Invites

> Base: `/api/v1/invite` | **Auth:** No

### POST `/{program}`

Send invite email.

| Field   | Type   | Validation          |
| ------- | ------ | ------------------- |
| `email` | string | **required**, email |

### GET `/{program}/{email}`

Accept invite (requires valid signed URL).

---

## 11. Type Owners

> Base: `/api/v1/type-owner` | **Auth:** Yes (Bearer Token)

### GET `/type-owners`

### GET `/type-owners/{id}`

### POST `/type-owners`

| Field         | Type    | Validation                    |
| ------------- | ------- | ----------------------------- |
| `name`        | string  | **required**, string, max:255 |
| `description` | string  | nullable, string              |
| `max_email`   | integer | **required**, integer, min:0  |
| `max_members` | integer | **required**, integer, min:0  |

### PUT `/type-owners/{id}`

Same validation as POST.

### DELETE `/type-owners/{id}`

---

## 12. Packages

> Base: `/api/v1/package`

### Public (No Auth)

#### POST `/checkout`

#### GET `/packages`

#### GET `/packages/{id}`

#### GET `/features`

#### GET `/features/{id}`

### Protected (Auth Required)

#### POST `/packages`

| Field                  | Type    | Validation                    |
| ---------------------- | ------- | ----------------------------- |
| `name`                 | string  | **required**, string, max:255 |
| `description`          | string  | nullable, string              |
| `number`               | integer | nullable, integer, min:0      |
| `price_month`          | number  | **required**, numeric, min:0  |
| `price_year`           | number  | **required**, numeric, min:0  |
| `price_discount_month` | number  | nullable, numeric, min:0      |
| `price_discount_year`  | number  | nullable, numeric, min:0      |
| `status`               | boolean | **required**, boolean         |
| `max_users`            | integer | nullable, integer, min:0      |
| `max_campaigns`        | integer | nullable, integer, min:0      |
| `features`             | array   | nullable, array               |
| `features.*.label`     | string  | **required**, string, max:255 |
| `features.*.value`     | string  | nullable, string, max:500     |
| `features.*.nomor`     | integer | nullable, integer, min:0      |

#### PUT `/packages/{id}`

Same validation as POST.

#### DELETE `/packages/{id}`

#### POST `/features`

#### PUT `/features/{id}`

#### DELETE `/features/{id}`

#### GET `/registrations`

**Query filters:** `package_id`, `user_id`

#### GET `/registrations/{id}`

#### GET `/registrations/{id}/usage-summary`

#### POST `/registrations`

| Field        | Type    | Validation                    |
| ------------ | ------- | ----------------------------- |
| `package_id` | integer | **required**, exists:packages |
| `user_id`    | integer | nullable, exists:users        |
| `status`     | boolean | nullable, boolean             |

#### PUT `/registrations/{id}`

Same validation as POST.

#### DELETE `/registrations/{id}`

#### GET `/payments`

#### GET `/payments/{id}`

#### POST `/payments`

#### PUT `/payments/{id}`

#### DELETE `/payments/{id}`

#### POST `/payments/{id}/approve`

#### GET `/registration-logs`

#### GET `/registration-logs/{id}`

#### POST `/registration-logs`

#### PUT `/registration-logs/{id}`

#### DELETE `/registration-logs/{id}`

---

## Validation Rules Reference

| Rule                   | Description                                           | Example                   |
| ---------------------- | ----------------------------------------------------- | ------------------------- |
| `required`             | Field must be present and not empty                   | -                         |
| `nullable`             | Field can be null                                     | -                         |
| `string`               | Must be a string                                      | `"hello"`                 |
| `email`                | Must be valid email format                            | `"a@b.com"`               |
| `numeric`              | Must be numeric                                       | `123` or `"123"`          |
| `integer`              | Must be an integer                                    | `123`                     |
| `boolean`              | Must be boolean                                       | `true`, `false`, `1`, `0` |
| `date`                 | Must be valid date                                    | `"2026-01-01"`            |
| `url`                  | Must be valid URL                                     | `"https://..."`           |
| `image`                | Must be an image file (jpg, png, bmp, gif, svg, webp) | -                         |
| `file`                 | Must be a file upload                                 | -                         |
| `array`                | Must be an array                                      | `[1, 2, 3]`               |
| `min:N`                | Minimum value (number) or length (string)             | `min:8`                   |
| `max:N`                | Maximum value (number) or length (string)             | `max:255`                 |
| `in:a,b,c`             | Must be one of the listed values                      | `in:active,inactive`      |
| `unique:table`         | Must be unique in database table                      | `unique:users,email`      |
| `exists:table`         | Must exist in database table                          | `exists:programs,id`      |
| `confirmed`            | Must have matching `{field}_confirmation`             | `password_confirmation`   |
| `mimes:ext`            | File must be of specified type                        | `mimes:pdf,jpg`           |
| `after_or_equal:field` | Date must be after or equal to field                  | `after_or_equal:from`     |

---

## Authentication Header

All protected endpoints require:

```
Authorization: Bearer {token}
```

Get the token from `POST /login` response.

---

## Nuxt 3 Usage Example

### Composable: `useApi.ts`

```typescript
export const useApi = () => {
    const config = useRuntimeConfig();
    const token = useCookie("token");

    const api = $fetch.create({
        baseURL: config.public.apiBase + "/api/v1",
        headers: {
            Accept: "application/json",
        },
        onRequest({ options }) {
            if (token.value) {
                options.headers = {
                    ...options.headers,
                    Authorization: `Bearer ${token.value}`,
                };
            }
        },
        onResponseError({ response }) {
            if (response.status === 401) {
                token.value = null;
                navigateTo("/login");
            }
        },
    });

    return { api };
};
```

### Usage in pages/components:

```typescript
const { api } = useApi();

// Login
const { data } = await api("/login", {
    method: "POST",
    body: { email: "user@example.com", password: "password123" },
});

// Get programs list
const programs = await api("/public/programs", {
    query: { paginate: 10, search: "keyword" },
});

// Create program (with file upload)
const formData = new FormData();
formData.append("title", "My Program");
formData.append("image", imageFile);

const program = await api("/program/programs", {
    method: "POST",
    body: formData,
});
```

### Validation Error Handling:

```typescript
try {
    await api("/register", {
        method: "POST",
        body: form,
    });
} catch (error: any) {
    if (error.response?.status === 422) {
        // Validation errors
        const errors = error.response._data.errors;
        // errors = { email: ['The email field is required.'], ... }
    }
}
```
