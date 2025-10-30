Absolutely! Here’s a **complete `README.md`** for your `running_pops_api.php` file, ready to use for GitHub or internal documentation. It includes **setup instructions, usage, and API details**.

---

```markdown
# Running Pops API

A simple PHP API for managing users and counts in the `running_pops_api_user` table.  
This API supports **full CRUD operations** (Create, Read, Update, Delete) in a single PHP file.

---

## **Base URL**

```

[https://devgene.live/running_pops/running_pops_api.php](https://devgene.live/running_pops/running_pops_api.php)

````

**Content-Type:** `application/json`  
**Allowed Methods:** `GET`, `POST`, `PUT`, `DELETE`, `OPTIONS`

---

## **Features**

- Automatically creates the table if it does not exist
- Full CRUD operations in a single PHP file
- Works with GET/POST/PUT/DELETE methods
- Returns JSON responses
- Case-insensitive nickname search

---

## **Table Structure**

The API uses the table `running_pops_api_user` with the following columns:

| Column       | Type          | Description                          |
|--------------|---------------|--------------------------------------|
| id           | INT(11)       | Auto-increment primary key           |
| nickname     | VARCHAR(255)  | Unique user nickname                 |
| count        | INT(11)       | Counter value                        |
| created_at   | TIMESTAMP     | Record creation timestamp            |

---

## **Setup**

1. Upload `running_pops_api.php` to your server under `/running_pops/`.
2. Ensure the database credentials are correct in the file:

```php
$servername = DB_HOST;
$username   = DB_USER;
$password   = DB_PASSWORD;
$dbname     = DB_NAME;
````

> If using WordPress, the file already supports WordPress DB constants automatically.

3. Make sure your PHP server has **mysqli** enabled.
4. Set proper file permissions if needed.

---

## **API Usage**

### 1. Get All Users

**Method:** `GET`
**URL:** `/running_pops/running_pops_api.php`

**Response:**

```json
[
  {
    "id": 1,
    "nickname": "JohnDoe",
    "count": 5,
    "created_at": "2025-10-30 22:30:00"
  }
]
```

---

### 2. Get Single User

**Method:** `GET`
**URL:** `/running_pops/running_pops_api.php?nickname=JohnDoe`

**Response:**

```json
[
  {
    "id": 1,
    "nickname": "JohnDoe",
    "count": 5,
    "created_at": "2025-10-30 22:30:00"
  }
]
```

---

### 3. Create or Update User

**Method:** `POST`
**Request Body (JSON):**

```json
{
  "nickname": "JohnDoe",
  "count": 5
}
```

**Response (New User Created):**

```json
{
  "message": "User created successfully"
}
```

**Response (User Updated):**

```json
{
  "message": "User updated successfully"
}
```

---

### 4. Update User Count

**Method:** `PUT`
**Request Body (JSON):**

```json
{
  "nickname": "JohnDoe",
  "count": 10
}
```

**Response:**

```json
{
  "message": "User updated successfully"
}
```

---

### 5. Delete User

**Method:** `DELETE`
**Request Body (JSON):**

```json
{
  "nickname": "JohnDoe"
}
```

**Response:**

```json
{
  "message": "User deleted successfully"
}
```

---

## **Error Responses**

| Status | Response                                                    | Cause                                    |
| ------ | ----------------------------------------------------------- | ---------------------------------------- |
| 400    | `{ "error": "Nickname is required" }`                       | Missing `nickname` in POST/DELETE        |
| 400    | `{ "error": "Nickname and count are required for update" }` | Missing required data in PUT             |
| 500    | `{ "error": "DB connection failed: ..." }`                  | Database credentials or connection issue |
| 405    | `{ "error": "Invalid request method" }`                     | HTTP method not supported                |

---

## **Notes**

1. Always set `Content-Type: application/json` for POST, PUT, DELETE requests.
2. GET requests can pass `nickname` as a query parameter.
3. Count is optional during creation — defaults to `0`.
4. All nickname searches are **case-insensitive**.

---

## **Example cURL Requests**

**Create User:**

```bash
curl -X POST -H "Content-Type: application/json" -d '{"nickname":"JohnDoe","count":5}' https://devgene.live/running_pops/running_pops_api.php
```

**Get All Users:**

```bash
curl https://devgene.live/running_pops/running_pops_api.php
```

**Update User:**

```bash
curl -X PUT -H "Content-Type: application/json" -d '{"nickname":"JohnDoe","count":10}' https://devgene.live/running_pops/running_pops_api.php
```

**Delete User:**

```bash
curl -X DELETE -H "Content-Type: application/json" -d '{"nickname":"JohnDoe"}' https://devgene.live/running_pops/running_pops_api.php
```

---

### **License**

This project is free to use and modify.

```
```

---

I can also **create a formatted PDF version of this README** for you that you can directly share with your team — it will look like professional API documentation.

Do you want me to make the PDF too?
