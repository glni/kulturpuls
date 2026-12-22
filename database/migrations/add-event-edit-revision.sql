SET @event_revision_ddl = IF(
    EXISTS (
        SELECT 1
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'events'
          AND COLUMN_NAME = 'edit_revision'
    ),
    'DO 0',
    'ALTER TABLE events ADD COLUMN edit_revision BIGINT UNSIGNED NOT NULL DEFAULT 0'
);
PREPARE event_revision_statement FROM @event_revision_ddl;
EXECUTE event_revision_statement;
DEALLOCATE PREPARE event_revision_statement;
