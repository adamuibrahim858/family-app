# Family Heritage & Genealogy Management System - API Documentation

**Backend Framework:** Laravel 12 (PHP 8.4)  
**Authentication:** Laravel Sanctum (Bearer Token)  
**Response Format:** JSON  
**Base URL:** `https://api.example.com/api`  
**API Version:** `v1`  

---

## Table of Contents
1. [Introduction](#1-introduction)
2. [Authentication](#2-authentication)
3. [Users](#3-users)
4. [Persons](#4-persons)
5. [Husbands](#5-husbands)
6. [Wives](#6-wives)
7. [Marriages](#7-marriages)
8. [Children](#8-children)
9. [Galleries](#9-galleries)
10. [Documentaries](#10-documentaries)
11. [Histories](#11-histories)
12. [Events](#12-events)
13. [Notifications](#13-notifications)
14. [Dashboard](#14-dashboard)
15. [Family Tree & Relationship Algorithm](#15-family-tree)
16. [Search](#16-search)
17. [Standard Response Format](#17-standard-response-format)
18. [Validation Rules Summary](#18-validation-rules)
19. [Error Codes](#19-error-codes)
20. [Authentication Flow (Sequence Diagram)](#20-authentication-flow)
21. [Entity Relationship Diagram (ERD)](#21-entity-relationship-diagram)
22. [API Workflows (Flowcharts)](#22-api-flow)
23. [Architecture & Folder Structure](#23-folder-structure)
24. [Security Practices](#24-security)
25. [Pagination Standard](#25-pagination)
26. [Filtering Guidelines](#26-filtering)
27. [Sorting Standards](#27-sorting)
28. [File Uploads](#28-file-uploads)
29. [Versioning Strategy](#29-versioning)
30. [Changelog](#30-changelog)

---

## 1. Introduction

### Project Overview
The **Family Heritage & Genealogy Management System** is an enterprise-grade RESTful API designed to archive, manage, and explore multi-generational family trees, cultural heritage, traditional and court marriages, media galleries, oral documentaries, and life events. 

### Purpose & Clients
This backend serve APIs exclusively to modern client applications:
- **Web App**: Built with React.js.
- **Mobile App**: Built with Flutter.

### Core Features
- Multi-generational genealogy tracking (Ancestors, Descendants, Spouses, Parents, Children).
- Support for polygamous and monogamous marriage records (Traditional, Court, Religious, Customary).
- Media and document archiving (Galleries, Oral History Documentaries, Life Timelines).
- Event planning and RSVP tracking (Reunions, Birthdays, Naming Ceremonies, Burials).
- Real-time notification system and admin audit logging.

### Authentication & Access Control
- **GET Requests (Read Operations)**: Fully public and unauthenticated (`GET /api/persons`, `GET /api/persons/{id}/tree`, `GET /api/marriages`, `GET /api/galleries`, `GET /api/events`, `GET /api/dashboard/statistics`, etc.). No Bearer token required.
- **POST / PUT / PATCH / DELETE Requests (Write Operations)**: Protected via **Laravel Sanctum** middleware. Requires an `Authorization: Bearer <token>` header. Unauthenticated write requests return `401 Unauthorized`.

---

## 2. Authentication

### POST `/api/auth/register`
Create a new admin user account.

**Headers:**
```http
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
  "name": "Dr. Babatunde Adeleke",
  "email": "babatunde@familyheritage.com",
  "password": "Password123!",
  "password_confirmation": "Password123!",
  "phone": "+2348031234567"
}
```

**Response (`201 Created`):**
```json
{
  "data": {
    "id": 1,
    "name": "Dr. Babatunde Adeleke",
    "email": "babatunde@familyheritage.com",
    "role": "admin",
    "status": "active",
    "created_at": "2026-07-23T14:00:00.000000Z"
  },
  "access_token": "1|sanctum_token_string_here",
  "token_type": "Bearer"
}
```

---

### POST `/api/auth/login`
Authenticate user credentials and receive a Sanctum bearer token.

**Request Body:**
```json
{
  "email": "babatunde@familyheritage.com",
  "password": "Password123!"
}
```

**Response (`200 OK`):**
```json
{
  "data": {
    "id": 1,
    "name": "Dr. Babatunde Adeleke",
    "email": "babatunde@familyheritage.com",
    "role": "super_admin"
  },
  "access_token": "2|sanctum_token_string_here",
  "token_type": "Bearer"
}
```

---

### GET `/api/auth/profile`
Retrieve currently authenticated user profile.

**Headers:**
```http
Authorization: Bearer 2|sanctum_token_string_here
Accept: application/json
```

**Response (`200 OK`):**
```json
{
  "data": {
    "id": 1,
    "name": "Dr. Babatunde Adeleke",
    "email": "babatunde@familyheritage.com",
    "passport": "https://example.com/passports/admin.jpg",
    "phone": "+2348031234567",
    "role": "super_admin",
    "status": "active"
  }
}
```

---

### POST `/api/auth/logout`
Revoke active Sanctum bearer token.

**Response (`200 OK`):**
```json
{
  "message": "Logged out successfully"
}
```

---

## 3. Users

### GET `/api/users`
List all system administrators with pagination.

---

## 4. Persons

The `persons` resource is the core entity representing every individual in the genealogy system.

### Endpoint Matrix
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/persons` | List all persons (Paginated, Searchable, Filterable) |
| `POST` | `/api/persons` | Create a new person |
| `GET` | `/api/persons/{id}` | Retrieve details of a specific person |
| `PUT` | `/api/persons/{id}` | Update an existing person record |
| `DELETE` | `/api/persons/{id}` | Soft delete a person record |
| `GET` | `/api/persons/{id}/parents` | Get immediate biological father and mother |
| `GET` | `/api/persons/{id}/children` | Get all children of a person |
| `GET` | `/api/persons/{id}/spouses` | Get all spouses and marriage records |
| `GET` | `/api/persons/{id}/tree` | Get multi-generational ancestor & descendant tree |

---

### POST `/api/persons`
Create a new person record.

**Request Body:**
```json
{
  "title": "Chief",
  "first_name": "Adewale",
  "middle_name": "Babatunde",
  "last_name": "Adeyemi",
  "gender": "male",
  "date_of_birth": "1965-04-12",
  "place_of_birth": "Ibadan",
  "nationality": "Nigerian",
  "state": "Oyo",
  "lga": "Ibadan North",
  "village": "Bodija",
  "home_address": "15 Heritage Way, Bodija, Ibadan",
  "current_address": "15 Heritage Way, Bodija, Ibadan",
  "occupation": "Legal Practitioner",
  "company": "Adeyemi & Co Chambers",
  "phone": "+2348021112233",
  "email": "adewale.adeyemi@family.org",
  "religion": "Christianity",
  "tribe": "Yoruba",
  "marital_status": "married",
  "blood_group": "O+",
  "genotype": "AA",
  "biography": "Senior patriarch and founding partner of Adeyemi Chambers.",
  "father_id": 1,
  "mother_id": 2,
  "status": "alive"
}
```

**Response (`201 Created`):**
```json
{
  "data": {
    "id": 10,
    "title": "Chief",
    "first_name": "Adewale",
    "middle_name": "Babatunde",
    "last_name": "Adeyemi",
    "gender": "male",
    "date_of_birth": "1965-04-12",
    "nationality": "Nigerian",
    "state": "Oyo",
    "marital_status": "married",
    "status": "alive",
    "created_at": "2026-07-23T14:30:00Z"
  }
}
```

---

### GET `/api/persons/{id}/parents`
Retrieve immediate parents of a person.

**Response (`200 OK`):**
```json
{
  "father": {
    "id": 1,
    "first_name": "Olayinka",
    "last_name": "Adeyemi",
    "gender": "male"
  },
  "mother": {
    "id": 2,
    "first_name": "Folashade",
    "last_name": "Adeyemi",
    "gender": "female"
  }
}
```

---

### GET `/api/persons/{id}/tree`
Retrieve a person's family tree node hierarchy.

**Response (`200 OK`):**
```json
{
  "data": {
    "person": {
      "id": 10,
      "name": "Adewale Adeyemi",
      "gender": "male",
      "father": {
        "id": 1,
        "name": "Olayinka Adeyemi",
        "gender": "male"
      },
      "mother": {
        "id": 2,
        "name": "Folashade Adeyemi",
        "gender": "female"
      }
    },
    "children": [
      {
        "id": 25,
        "name": "Folarin Adeyemi",
        "gender": "male"
      }
    ],
    "spouses": [
      {
        "marriage_id": 4,
        "marriage_type": "court",
        "status": "in_marriage",
        "spouse": {
          "id": 12,
          "first_name": "Funke",
          "last_name": "Adeyemi"
        }
      }
    ]
  }
}
```

---

## 5. Husbands & 6. Wives

### POST `/api/husbands`
Assign male person as a husband record.
```json
{
  "person_id": 10,
  "status": "active"
}
```

### POST `/api/wives`
Assign female person as a wife record.
```json
{
  "person_id": 12,
  "status": "active"
}
```

---

## 7. Marriages

### POST `/api/marriages`
Create a marriage bond between a Husband and Wife.

**Request Body:**
```json
{
  "husband_id": 1,
  "wife_id": 2,
  "marriage_type": "traditional",
  "status": "in_marriage",
  "marriage_date": "1990-12-15",
  "marriage_place": "Ibadan, Oyo State",
  "dowry": 250000.00,
  "marriage_certificate": "CERT-99201",
  "remarks": "Traditional wedding according to Yoruba customs."
}
```

**Response (`201 Created`):**
```json
{
  "data": {
    "id": 4,
    "husband_id": 1,
    "wife_id": 2,
    "marriage_type": "traditional",
    "status": "in_marriage",
    "marriage_date": "1990-12-15",
    "husband": {
      "id": 1,
      "person": { "first_name": "Adewale", "last_name": "Adeyemi" }
    },
    "wife": {
      "id": 2,
      "person": { "first_name": "Funke", "last_name": "Adeyemi" }
    }
  }
}
```

---

## 8. Children

### POST `/api/children`
Link a person as a child belonging to a specific marriage.

**Request Body:**
```json
{
  "marriage_id": 4,
  "person_id": 25,
  "wedlock": true,
  "birth_order": 1,
  "adopted": false,
  "status": "alive"
}
```

---

## 9. Galleries & 10. Documentaries

### POST `/api/galleries`
Upload and store photo collections.
```json
{
  "person_id": 10,
  "title": "Graduation & Career Album",
  "description": "Photos from Law School Graduation",
  "photos": [
    "https://example.com/storage/photos/grad1.jpg",
    "https://example.com/storage/photos/grad2.jpg"
  ],
  "cover_photo": "https://example.com/storage/photos/grad1.jpg"
}
```

### POST `/api/documentaries`
Publish family documentaries and oral histories.
```json
{
  "person_id": 10,
  "title": "The Adeyemi Lineage Migration",
  "content": "Comprehensive oral history documenting family relocation in 1960.",
  "photos": ["https://example.com/storage/photos/historical.jpg"],
  "video_url": "https://www.youtube.com/watch?v=example",
  "status": "published"
}
```

---

## 11. Histories & 12. Events

### 12. Events API Matrix

| Method | Endpoint | Description | Auth Required |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/events` | List events (Paginated, Searchable, Filterable by `type` and `status`) | No |
| `POST` | `/api/events` | Create a new family event (Broadcasts notification to all users) | Yes (`Bearer`) |
| `GET` | `/api/events/{id}` | Get single event details with creator, RSVP summary & user status | No |
| `PUT` / `PATCH` | `/api/events/{id}` | Update existing event details | Yes (`Bearer`) |
| `DELETE` | `/api/events/{id}` | Soft delete an event | Yes (`Bearer`) |
| `POST` | `/api/events/{id}/rsvp` | Submit or update current user's RSVP status (`attending`, `maybe`, `declined`) | Yes (`Bearer`) |
| `GET` | `/api/events/{id}/attendees` | Get list of user attendees and RSVP statuses for an event | No |
| `GET` | `/api/events/{id}/participants` | Get list of family member participants and their designated roles | No |
| `POST` | `/api/events/{id}/participants` | Add or update a family member participant with a designated role | Yes (`Bearer`) |
| `DELETE` | `/api/events/{id}/participants/{person_id}` | Remove a family member participant from an event | Yes (`Bearer`) |

---

### GET `/api/events`
Fetch upcoming and past family events with search, filtering, and pagination.

**Query Parameters:**
- `search` (string, optional): Search string in `title`, `description`, or `location`.
- `type` (string, optional): Filter by event type (`birth`, `death`, `marriage`, `burial`, `reunion`, `anniversary`, `other`).
- `status` (string, optional): Filter by status (`scheduled`, `completed`, `cancelled`).
- `sort_field` (string, optional): Field to sort by (default: `starts_at`).
- `sort_direction` (string, optional): `asc` or `desc` (default: `asc`).
- `page` (integer, optional): Page number (default: `1`).
- `per_page` (integer, optional): Items per page (default: `15`).

**Response (`200 OK`):**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Adeyemi Family Annual Reunion 2026",
      "type": "reunion",
      "description": "Multi-generational family gathering and cultural celebration.",
      "starts_at": "2026-12-25T10:00:00.000000Z",
      "ends_at": "2026-12-26T18:00:00.000000Z",
      "location": "Heritage Convention Center, Ibadan",
      "status": "scheduled",
      "created_by": 1,
      "creator": {
        "id": 1,
        "name": "Dr. Babatunde Adeleke",
        "email": "babatunde@familyheritage.com"
      },
      "rsvp_summary": {
        "attending": 12,
        "maybe": 4,
        "declined": 1,
        "total": 17
      },
      "user_rsvp_status": "attending",
      "participants": [
        {
          "id": 1,
          "event_id": 1,
          "person_id": 10,
          "role": "Keynote Speaker & Host",
          "person": {
            "id": 10,
            "first_name": "Adewale",
            "last_name": "Adeyemi",
            "gender": "male",
            "passport": "https://example.com/storage/passports/adewale.jpg"
          }
        }
      ],
      "created_at": "2026-09-04T12:00:00.000000Z",
      "updated_at": "2026-09-04T12:00:00.000000Z"
    }
  ],
  "links": {
    "first": "https://api.example.com/api/events?page=1",
    "last": "https://api.example.com/api/events?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```

---

### POST `/api/events`
Create a new family event. Automatically triggers a system-wide notification broadcast to all users.

**Headers:**
```http
Authorization: Bearer <token>
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
  "title": "Adeyemi Family Annual Reunion 2026",
  "type": "reunion",
  "description": "Multi-generational family gathering and cultural celebration.",
  "starts_at": "2026-12-25 10:00:00",
  "ends_at": "2026-12-26 18:00:00",
  "location": "Heritage Convention Center, Ibadan",
  "status": "scheduled"
}
```

**Response (`201 Created`):**
```json
{
  "data": {
    "id": 1,
    "title": "Adeyemi Family Annual Reunion 2026",
    "type": "reunion",
    "description": "Multi-generational family gathering and cultural celebration.",
    "starts_at": "2026-12-25T10:00:00.000000Z",
    "ends_at": "2026-12-26T18:00:00.000000Z",
    "location": "Heritage Convention Center, Ibadan",
    "status": "scheduled",
    "created_by": 1,
    "creator": {
      "id": 1,
      "name": "Dr. Babatunde Adeleke",
      "email": "babatunde@familyheritage.com"
    },
    "rsvp_summary": {
      "attending": 0,
      "maybe": 0,
      "declined": 0,
      "total": 0
    },
    "user_rsvp_status": null,
    "created_at": "2026-09-04T12:00:00.000000Z"
  }
}
```

---

### POST `/api/events/{id}/rsvp`
Submit or update the authenticated user's RSVP status for an event.

**Request Body:**
```json
{
  "status": "attending"
}
```
*Allowed `status` values:* `attending`, `maybe`, `declined`.

**Response (`200 OK`):**
```json
{
  "message": "RSVP status updated successfully",
  "data": {
    "id": 5,
    "event_id": 1,
    "user_id": 1,
    "status": "attending",
    "user": {
      "id": 1,
      "name": "Dr. Babatunde Adeleke",
      "email": "babatunde@familyheritage.com"
    },
    "created_at": "2026-09-04T12:30:00.000000Z",
    "updated_at": "2026-09-04T12:30:00.000000Z"
  }
}
```

---

### GET `/api/events/{id}/attendees`
Fetch all RSVPs/attendees for a specified event.

**Response (`200 OK`):**
```json
{
  "data": [
    {
      "id": 5,
      "event_id": 1,
      "user_id": 1,
      "status": "attending",
      "user": {
        "id": 1,
        "name": "Dr. Babatunde Adeleke",
        "email": "babatunde@familyheritage.com"
      },
      "created_at": "2026-09-04T12:30:00.000000Z"
    }
  ]
}
```

---

### POST `/api/events/{id}/participants`
Attach or update a family member (`person_id`) as an official participant for an event with a role.

**Request Body:**
```json
{
  "person_id": 10,
  "role": "Keynote Speaker & Host"
}
```

**Response (`201 Created`):**
```json
{
  "data": {
    "id": 1,
    "event_id": 1,
    "person_id": 10,
    "role": "Keynote Speaker & Host",
    "person": {
      "id": 10,
      "first_name": "Adewale",
      "last_name": "Adeyemi",
      "gender": "male"
    },
    "created_at": "2026-09-04T12:35:00.000000Z"
  }
}
```

---

### DELETE `/api/events/{id}/participants/{person_id}`
Remove a family member participant from an event.

**Response (`200 OK`):**
```json
{
  "message": "Participant removed successfully."
}
```

---

## 13. Notifications & 14. Dashboard

### GET `/api/dashboard/statistics`
Fetch system-wide statistics for mobile/web dashboards.

**Response (`200 OK`):**
```json
{
  "data": {
    "total_persons": 150,
    "alive_persons": 120,
    "deceased_persons": 30,
    "total_marriages": 45,
    "active_marriages": 38,
    "total_children": 85,
    "total_galleries": 20,
    "total_documentaries": 15,
    "upcoming_events": 4
  }
}
```

---

## 15. Family Tree & Kinship Algorithm

### Relationship Algorithm
Kinship relationship between two persons ($P_1$ and $P_2$) is calculated using Lowest Common Ancestor (LCA) search over the Directed Acyclic Graph (DAG) formed by `father_id` and `mother_id`:
1. Perform Breadth-First Search (BFS) starting from $P_1$ to build ancestor path $A_1$.
2. Perform BFS starting from $P_2$ to build ancestor path $A_2$.
3. Find closest common ancestor node $C = A_1 \cap A_2$.
4. Compute generational distances $d_1 = \text{depth}(P_1, C)$ and $d_2 = \text{depth}(P_2, C)$.
5. Map distance pair $(d_1, d_2)$ to kinship terminology:
   - $(1, 0)$: Parent / Child
   - $(1, 1)$: Sibling (Full/Half)
   - $(2, 0)$: Grandparent / Grandchild
   - $(2, 2)$: First Cousin
   - $(2, 1)$: Uncle/Aunt or Nephew/Niece

---

## 17. Standard Response Format

### Success Response
```json
{
  "success": true,
  "message": "Resource processed successfully.",
  "data": {}
}
```

### Error Response (`422 Unprocessable Entity`)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email has already been taken."]
  }
}
```

---

## 19. Error Codes
- `400 Bad Request`: Invalid payload parameters.
- `401 Unauthorized`: Missing or invalid Bearer token.
- `403 Forbidden`: Insufficient user privileges.
- `404 Not Found`: Requested resource does not exist.
- `422 Unprocessable Entity`: Validation failed.
- `500 Internal Server Error`: Server error.

---

## 20. Authentication Flow

```mermaid
sequenceDiagram
    autonumber
    actor Client as React / Flutter Client
    participant API as Laravel 12 API
    participant DB as MySQL Database

    Client->>API: POST /api/auth/login (email, password)
    API->>DB: Query User & Check Hash
    alt Invalid Credentials
        API-->>Client: 422 Unprocessable Entity / 401 Unauthorized
    else Valid Credentials
        API->>DB: Generate Sanctum Personal Access Token
        API-->>Client: 200 OK (access_token, token_type: Bearer)
    end

    Client->>API: GET /api/persons (Header: Authorization Bearer Token)
    API->>API: Authenticate Sanctum Middleware
    API->>DB: Query Persons with Filters
    API-->>Client: 200 OK (Paginated JSON Data)

    Client->>API: POST /api/auth/logout
    API->>DB: Revoke Current Access Token
    API-->>Client: 200 OK (Logged out)
```

---

## 21. Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ PERSONS : "creates"
    USERS ||--o{ GALLERIES : "creates"
    USERS ||--o{ DOCUMENTARIES : "creates"
    USERS ||--o{ EVENTS : "creates"
    USERS ||--o{ EVENT_ATTENDEES : "rsvps"
    
    PERSONS ||--o| HUSBANDS : "becomes"
    PERSONS ||--o| WIVES : "becomes"
    PERSONS ||--o{ GALLERIES : "owns"
    PERSONS ||--o{ DOCUMENTARIES : "subject_of"
    PERSONS }o--o| PERSONS : "father"
    PERSONS }o--o| PERSONS : "mother"
    
    HUSBANDS ||--o{ MARRIAGES : "husband"
    WIVES ||--o{ MARRIAGES : "wife"
    MARRIAGES ||--o{ CHILDREN : "produces"
    PERSONS ||--o| CHILDREN : "linked_child"
    
    EVENTS ||--o{ EVENT_PARTICIPANTS : "has"
    EVENTS ||--o{ EVENT_ATTENDEES : "receives_rsvps"
    PERSONS ||--o{ EVENT_PARTICIPANTS : "participates"
```

---

## 22. API Workflows

### Creating a Person & Linkage
```mermaid
flowchart TD
    A[Start: Client submits POST /api/persons] --> B{Validate FormRequest}
    B -- Invalid --> C[Return 422 Validation Error]
    B -- Valid --> D[Execute PersonRepository::create]
    D --> E[Assign created_by = Auth User ID]
    E --> F[Persist to MySQL Database]
    F --> G[Log Activity in activity_logs]
    G --> H[Return 201 Created with PersonResource]
```

---

## 23. Folder Structure Architecture

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       ├── Auth/AuthController.php
│   │       ├── PersonController.php
│   │       ├── HusbandController.php
│   │       ├── WifeController.php
│   │       ├── MarriageController.php
│   │       ├── ChildController.php
│   │       ├── GalleryController.php
│   │       ├── DocumentaryController.php
│   │       ├── EventController.php
│   │       ├── NotificationController.php
│   │       └── DashboardController.php
│   ├── Requests/ (Form Requests per module)
│   └── Resources/ (JSON API Resources per model)
├── Models/ (User, Person, Husband, Wife, Marriage, Child, etc.)
├── Repositories/ (Data access layer abstraction)
└── Services/ (Business logic layer)
```

---

## 25. Pagination & 26. Filtering

All index list endpoints support standard pagination parameters:
- `page`: Page number (default: 1)
- `per_page`: Records per page (default: 15, max: 100)

**Filtering Query Example:**
`GET /api/persons?search=Adeyemi&gender=male&status=alive&state=Oyo&page=1&per_page=15`

---

## 30. Changelog

| Version | Date | Description | Author |
| :--- | :--- | :--- | :--- |
| `v1.0.0` | 2026-07-23 | Initial production release of Family Heritage API | Senior Backend Architect |
| `v1.1.0` | 2026-09-04 | Updated Events API: Added search/filtering, RSVP status endpoint, attendee list, participant role management, and automated broadcast notifications | Senior Backend Architect |\n