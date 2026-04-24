CREATE TABLE IF NOT EXISTS page_data (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    contents TEXT NOT NULL,
    update_time TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS upload_file_mng (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    page_id INTEGER NOT NULL,
    file_name TEXT NOT NULL,
    file_type TEXT NOT NULL,
    using_flag INTEGER NOT NULL DEFAULT 1,
    update_time TEXT NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_upload_file_mng_page_id
ON upload_file_mng (page_id);

CREATE INDEX IF NOT EXISTS idx_upload_file_mng_file_name
ON upload_file_mng (file_name);
