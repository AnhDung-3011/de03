<?php
define("HOST", getenv("DB_HOST") ? getenv("DB_HOST") : "sql106.infinityfree.com");
define("DATABASE", getenv("DB_NAME") ? getenv("DB_NAME") : "if0_43723841_bookstore_vn");
define("USERNAME", getenv("DB_USER") ? getenv("DB_USER") : "if0_43723841");
define("PASSWORD", getenv("DB_PASS") !== false ? getenv("DB_PASS") : "<mat-khau-hosting-cua-ban>");