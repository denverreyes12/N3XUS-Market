# N3XUS Market — Entity Relationship Diagram

GitHub renders this Mermaid diagram automatically. To export it as an image for the report, paste the code block into <https://mermaid.live> and use **Actions → PNG**.

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ CART_ITEMS : "has in cart"
    USERS ||--o{ WISHLISTS : saves
    USERS ||--o{ REVIEWS : writes
    USERS ||--o{ REVIEW_VOTES : casts
    REVIEWS ||--o{ REVIEW_VOTES : receives
    USERS |o--o{ INQUIRIES : sends
    USERS ||--o{ PASSWORD_RESETS : requests
    USERS ||--o{ ACTIVITY_LOGS : "admin performs"
    CATEGORIES ||--o{ PRODUCTS : groups
    PRODUCTS ||--o{ ORDER_ITEMS : "sold as"
    PRODUCTS ||--o{ CART_ITEMS : "added to"
    PRODUCTS ||--o{ WISHLISTS : "saved in"
    PRODUCTS ||--o{ REVIEWS : receives
    ORDERS ||--|{ ORDER_ITEMS : contains

    USERS {
        int id PK
        varchar first_name
        varchar last_name
        varchar email UK
        varchar password_hash
        enum role "customer | admin"
        enum status "active | suspended"
        varchar security_question
        varchar security_answer_hash
        datetime created_at
        datetime last_login_at
    }
    CATEGORIES {
        int id PK
        varchar name
        varchar slug UK
        varchar description
        int sort_order
    }
    PRODUCTS {
        int id PK
        varchar sku UK
        int category_id FK
        varchar name
        varchar slug UK
        varchar short_desc
        text description
        text whats_included
        decimal price
        varchar image
        varchar file_path
        int file_size
        varchar software_req
        bool is_featured
        enum status "active | draft | archived"
        int downloads_count
    }
    CART_ITEMS {
        int id PK
        int user_id FK
        int product_id FK
        datetime added_at
    }
    WISHLISTS {
        int user_id PK, FK
        int product_id PK, FK
        datetime added_at
    }
    ORDERS {
        int id PK
        varchar order_no UK
        int user_id FK
        decimal subtotal
        decimal discount
        decimal total
        enum payment_method "gcash | maya | bank (card: old orders only)"
        varchar payment_ref
        varchar payer_name "sender name"
        varchar payer_account "sender mobile/account no."
        decimal amount_paid "amount the customer says they sent"
        varchar receipt_path "uploaded payment screenshot"
        datetime verified_at "when an admin marked it paid"
        enum status "pending | paid | completed | cancelled | refunded"
        varchar admin_note
        datetime created_at
    }
    ORDER_ITEMS {
        int id PK
        int order_id FK
        int product_id FK
        varchar product_name "snapshot"
        decimal unit_price "snapshot"
    }
    REVIEWS {
        int id PK
        int product_id FK
        int user_id FK
        tinyint rating "1-5"
        varchar comment
        enum status "visible | hidden"
    }
    REVIEW_VOTES {
        int id PK
        int review_id FK
        int user_id FK
        enum vote "helpful | not_helpful"
        datetime created_at
        datetime updated_at
    }
    INQUIRIES {
        int id PK
        int user_id FK "nullable (guests)"
        varchar name
        varchar email
        varchar order_no
        varchar subject
        text message
        enum status "new | read | resolved"
        text admin_reply
        datetime replied_at
    }
    PASSWORD_RESETS {
        int id PK
        int user_id FK
        char token_hash UK "SHA-256"
        enum created_by "self | admin"
        datetime expires_at
        datetime used_at
    }
    ACTIVITY_LOGS {
        int id PK
        int admin_id FK
        varchar action
        varchar entity
        int entity_id
        varchar details
        datetime created_at
    }
    LOGIN_ATTEMPTS {
        int id PK
        varchar email
        varchar ip
        datetime attempted_at
    }
    TEAM_MEMBERS {
        int id PK
        varchar name
        varchar role
        varchar bio
        varchar photo
        int sort_order
    }
    SETTINGS {
        varchar setting_key PK
        varchar setting_value
        datetime updated_at
    }
```

## Table guide

| Table | Purpose | Key rules |
|---|---|---|
| `users` | Customers and admins | Unique email. Passwords and security answers are stored only as `password_hash()` hashes. |
| `categories` | Product groups (Graphics, Presets, Templates, Video, Audio, Mockups) | `products.category_id` is **RESTRICT**: a category with products can't be deleted |
| `products` | The packs for sale | Unique SKU and slug. `file_path` is a file inside `storage/downloads/`. Ordered products are archived, never deleted. |
| `cart_items` | Saved cart of logged-in users | Unique (user, product). Deleted with the user or product (**CASCADE**). Guests' carts live in the session. |
| `wishlists` | Saved products | Composite primary key (user, product). **CASCADE**. |
| `orders` | One checkout | `order_no` = `N3-<year>-<id>`. `user_id` is **RESTRICT**: customers with orders can't be deleted (suspend them instead). |
| `order_items` | Products in an order | Unique (order, product). Name and price are **snapshots** taken at checkout, so later price changes don't rewrite history. `product_id` is **RESTRICT**. Deleted with its order (**CASCADE**). |
| `reviews` | 1–5 star reviews | Unique (product, user): one review each. Only buyers with a paid or completed order can review (checked in PHP). |
| `review_votes` | Helpful/not-helpful feedback on reviews | Unique (review, user): one vote per user per review. Deleted with the review or user (**CASCADE**). |
| `inquiries` | Support messages | `user_id` is **SET NULL**: messages stay if the account is deleted. Guests may send too. |
| `password_resets` | One-time reset tokens | Only the SHA-256 hash is stored. Tokens expire and are single-use. |
| `login_attempts` | Failed logins | Used for the 5-per-15-minutes lock |
| `activity_logs` | Admin audit trail | Who changed what and when |
| `team_members` | About page team cards | Edited in Admin → Team |
| `settings` | Editable store text | Key/value (support email, tagline, footer notice) |

## Normalization

The schema is in **third normal form**:
- Repeating data has its own tables: order lines in `order_items`, categories in `categories`.
- Every non-key column depends only on its table's key.
- The deliberate exceptions are the order snapshots: `order_items.product_name` and `unit_price`, and the order totals. They keep each order exactly as it was paid, even after a product is renamed or repriced.
