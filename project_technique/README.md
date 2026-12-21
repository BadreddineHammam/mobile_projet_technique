# Simple Art Gallery and Domains

This is a small PHP, MySQL, JavaScript, and Tailwind project. The art gallery
lets a user add, see, edit, and delete artworks. The original domain form is
still on the page and its logic is kept separate.

## Run the project

1. Put the `k` folder inside the Apache web folder.
2. Set the MySQL connection values in `backend/config/database.php`.
3. Run the SQL in `backend/data/data.sql` in MySQL. It creates the gallery
   table as well as the existing domain table.
4. Open `http://localhost/k/frontend/` in a browser.

Uploaded artwork images are saved in `backend/data/gallery_uploads/`. PHP
creates this folder when the first image is uploaded. Make sure Apache can
write inside `backend/data/`. Each image must be JPEG, PNG, GIF, or WebP and
no larger than 5 MB.

Tailwind CSS is loaded from its CDN, so the page needs an internet connection
to load Tailwind's styles.

## Project files

### Page and JavaScript

- `frontend/index.html` — the page: gallery form and cards, plus the original
  domain form and table.
- `frontend/js/main.js` — starts both the domain form and the gallery.
- `frontend/js/config.js` — URL of the existing domain API.
- `frontend/js/api/http.js` — reads JSON responses and reports server errors.
- `frontend/js/api/domaineApi.js` — sends domain list and create requests.
- `frontend/js/features/domaines.js` — connects domain API requests to the
  domain table and form.
- `frontend/js/features/gallery.js` — loads artwork cards and handles gallery
  create, edit, delete, and image preview.
- `frontend/js/ui/domaineForm.js` — reads and submits the domain form.
- `frontend/js/ui/domaineTable.js` — shows domains in the table.
- `frontend/js/ui/formToggle.js` — opens and closes the domain form.
- `frontend/js/ui/submitButton.js` — disables the domain save button while
  saving.
- `frontend/js/ui/tableElements.js` — creates domain table rows and cells.
- `frontend/js/ui/toast.js` — displays short success and error messages.
- `frontend/js/utils/errors.js` — logs and displays errors.

### PHP and database

- `backend/API/api.php` — entry point for the existing domain API.
- `backend/API/artworks.php` — gallery API. It lists artworks, saves new or
  edited artworks, deletes artworks, and checks uploaded image files.
- `backend/controller/controller.php` — sends domain API requests to the
  domain service.
- `backend/service/service.php` — applies the existing domain rules and calls
  the domain model.
- `backend/service/service_check.php` — checks the existing domain name rule.
- `backend/model/domain.php` — reads and writes domain rows in MySQL.
- `backend/config/database.php` — creates the shared MySQL connection.
- `backend/data/data.sql` — creates the MySQL database tables and sample
  domain rows.
- `backend/data/gallery_uploads/` — created automatically for uploaded images.
- `backend/test_domain.php` — small test for reading, adding, and checking a
  domain. It removes its temporary test row afterward.

## How the two flows work

### Art gallery

1. `frontend/js/features/gallery.js` asks the PHP API for artwork rows.
2. `backend/API/artworks.php` reads or changes rows in the `artworks` table.
3. For a new artwork, the browser sends its text and image in a form.
4. PHP checks the image type and size, saves it in `backend/data/gallery_uploads/`,
   and stores its generated file name in MySQL.
5. The browser displays the artwork. Edit keeps the old image unless a new
   image is selected; delete removes its database row and image file.

```mermaid
flowchart LR
    Browser["Gallery page"] --> JS["gallery.js"]
    JS --> API["backend/API/artworks.php"]
    API --> DB[("MySQL artworks table")]
    API --> Images["gallery_uploads folder"]
    API --> JS
    JS --> Browser
```

### Existing domains

1. `frontend/js/main.js` starts the domain form and loads the domain list.
2. `frontend/js/api/domaineApi.js` calls `backend/API/api.php`.
3. The PHP controller calls the service, which uses the domain model.
4. The model reads or inserts rows in the existing domain table.

```mermaid
flowchart LR
    Page["index.html"] --> Main["main.js"]
    Main --> DomainAPI["domaineApi.js"]
    DomainAPI --> Entry["backend/API/api.php"]
    Entry --> Controller["controller.php"]
    Controller --> Service["service.php"]
    Service --> Model["domain.php"]
    Model --> DB[("MySQL domain table")]
```

### Folder view

```text
k/
├── README.md
├── frontend/
│   ├── index.html
│   └── js/
│       ├── api/          domain HTTP helpers
│       ├── features/     domain and gallery actions
│       ├── ui/           forms, table, and messages
│       ├── utils/        error display
│       ├── config.js
│       └── main.js
└── backend/
    ├── API/              PHP entry points
    ├── config/           database connection
    ├── controller/       domain request handling
    ├── service/          domain rules
    ├── model/            domain database queries
    ├── data/             SQL setup and uploaded images
    └── test_domain.php
```