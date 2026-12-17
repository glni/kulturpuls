#!/usr/bin/env bash

# The MySQL entrypoint sources this file after schema.sql and seed.sql.
# To upgrade an existing volume, or fill images after a manual SQL import:
# docker compose up -d --wait mysql
# docker compose exec -T mysql bash /docker-entrypoint-initdb.d/zz-event-images.sh
(
    set -e

    music=$(base64 -w 0 /festival-assets/fredagsjazz.png)
    workshop=$(base64 -w 0 /festival-assets/keramikvaerksted.png)
    theatre=$(base64 -w 0 /festival-assets/elektronisk-aften.png)
    film=$(base64 -w 0 /festival-assets/fotowalk.png)
    literature=$(base64 -w 0 /festival-assets/quiz-og-hygge.png)

    # Create the table on older volumes and keep any images already assigned.
    MYSQL_PWD="$MYSQL_PASSWORD" mysql --default-character-set=utf8mb4 \
        --user="$MYSQL_USER" --database="$MYSQL_DATABASE" <<SQL
CREATE TABLE IF NOT EXISTS event_images (
    event_id INTEGER UNSIGNED NOT NULL PRIMARY KEY,
    image_data MEDIUMBLOB NOT NULL,
    media_type VARCHAR(32) NOT NULL,
    FOREIGN KEY (event_id) REFERENCES events (id) ON DELETE CASCADE
);

INSERT INTO event_images (event_id, image_data, media_type)
SELECT events.id,
       FROM_BASE64(CASE categories.name
           WHEN 'Musik' THEN '$music'
           WHEN 'Kreative værksteder' THEN '$workshop'
           WHEN 'Teater' THEN '$theatre'
           WHEN 'Litteratur' THEN '$literature'
           ELSE '$film'
       END),
       'image/png'
FROM events
JOIN categories ON categories.id = events.category_id
LEFT JOIN event_images ON event_images.event_id = events.id
WHERE event_images.event_id IS NULL;
SQL
)
