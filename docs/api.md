# API Documentation

Base URL: `/api`

All protected routes require the header:
```
Authorization: Bearer <token>
```

---

## Authentication

### POST /register

Create a new account.

**Body**
```json
{
  "name": "string (required)",
  "email": "string (required, unique)",
  "password": "string (required, min:8)",
  "password_confirmation": "string (required)"
}
```

**Response `201`**
```json
{ "token": "string" }
```

---

### POST /login

Authenticate and get a token.

**Body**
```json
{
  "email": "string (required)",
  "password": "string (required)"
}
```

**Response `200`**
```json
{ "token": "string" }
```

**Response `422`** — invalid credentials (Laravel validation envelope):
```json
{
  "message": "string",
  "errors": {
    "email": ["string"]
  }
}
```

---

### POST /logout `auth`

Revoke current token.

**Response `200`**
```json
{ "message": "Logged out" }
```

---

### GET /user `auth`

Return authenticated user.

**Response `200`**
```json
{
  "id": 1,
  "name": "string",
  "email": "string",
  "created_at": "datetime"
}
```

---

## Reviews

### GET /reviews `auth`

Paginated list of the authenticated user's reviews (10 per page).

**Response `200`** — Laravel paginator object with `data[]` containing review objects.

---

### POST /reviews `auth`

Create a review. Triggers automatic analysis.

**Body**
```json
{
  "title": "string (required, max:255)",
  "content": "string (required)",
  "rating": "integer (optional, 1-5)"
}
```

**Response `201`** — review object (with analysis fields if analysis succeeded).

**Review object**
```json
{
  "id": 1,
  "title": "string",
  "content": "string",
  "rating": 4,
  "sentiment": "positive | negative | neutral | null",
  "sentiment_score": 0.87,
  "topics": ["string"],
  "analyzed_at": "datetime | null",
  "created_at": "datetime",
  "updated_at": "datetime"
}
```

---

### GET /reviews/{id} `auth`

Get a single review (must belong to authenticated user).

**Response `200`** — review object.  
**Response `403`** — not owner.  
**Response `404`** — not found.

---

### PATCH /reviews/{id} `auth`

Partially update a review.

**Body** (all optional)
```json
{
  "title": "string (max:255)",
  "content": "string",
  "rating": "integer (1-5)"
}
```

**Response `200`** — updated review object.

---

### DELETE /reviews/{id} `auth`

Delete a review (must belong to authenticated user).

**Response `204`** — no content.

---

## Analysis

### POST /analyze `auth`

(Re-)analyze an existing review.

**Body**
```json
{
  "review_id": "integer (required, must exist)"
}
```

**Response `200`**
```json
{
  "id": 1,
  "title": "string",
  "sentiment": "positive | negative | neutral",
  "sentiment_score": 0.87,
  "topics": ["string"],
  "analyzed_at": "datetime"
}
```

**Response `403`** — not owner.

---

## Stats

### GET /stats `auth`

Aggregated statistics for the authenticated user's reviews.

**Response `200`**
```json
{
  "total": 42,
  "analyzed": 38,
  "avg_sentiment_score": 0.65 | null,
  "avg_rating": 3.8 | null,
  "sentiments": {
    "positive": 20,
    "negative": 10,
    "neutral": 8
  }
}
```

`avg_sentiment_score` and `avg_rating` are `null` when no reviews have been analyzed.

`sentiments` only contains keys for sentiments that exist — missing keys mean 0 (e.g. `{"positive": 5}` means negative and neutral are 0).
