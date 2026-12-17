SET NAMES utf8mb4;

INSERT INTO `categories` (`name`) VALUES
    ('Musik'),
    ('Teater'),
    ('Film'),
    ('Litteratur'),
    ('Kreative værksteder');

INSERT INTO `stages` (`name`) VALUES
    ('Kedelhallen'),
    ('Gårdrumsscenen'),
    ('Kulturloftet');

INSERT INTO `events` (
    `title`, `description`, `starts_at`, `location`, `price`,
    `category_id`, `ends_at`, `minimum_age`, `scene_id`, `image_filename`
)
SELECT
    seed.title,
    seed.description,
    TIMESTAMP(DATE_ADD(CURRENT_DATE, INTERVAL seed.day_offset DAY), seed.start_time),
    seed.location,
    seed.price,
    (SELECT MAX(`id`) FROM `categories` WHERE `name` = seed.category_name),
    TIMESTAMP(DATE_ADD(CURRENT_DATE, INTERVAL seed.day_offset DAY), seed.end_time),
    seed.minimum_age,
    (SELECT MAX(`id`) FROM `stages` WHERE `name` = seed.stage_name),
    CASE seed.category_name
        WHEN 'Musik' THEN 'fredagsjazz.png'
        WHEN 'Kreative værksteder' THEN 'keramikvaerksted.png'
        WHEN 'Teater' THEN 'elektronisk-aften.png'
        WHEN 'Litteratur' THEN 'quiz-og-hygge.png'
        ELSE 'fotowalk.png'
    END
FROM (
    SELECT 'Jazz ved fjorden' AS title,
           'En lokal jazztrio spiller egne numre og fortolker danske jazzklassikere. Dørene åbner en halv time før koncerten.' AS description,
           -49 AS day_offset, '19:30:00' AS start_time, '21:00:00' AS end_time,
           'Musicon, Roskilde' AS location, 145.00 AS price, NULL AS minimum_age,
           'Musik' AS category_name, 'Kedelhallen' AS stage_name
    UNION ALL SELECT 'Collage af gamle plakater',
           'Lav din egen collage af kasserede koncertplakater og tryksager. Papir, lim og sakse er inkluderet i prisen.',
           -38, '13:00:00', '15:30:00', 'Roskilde centrum', 65.00, 10, 'Kreative værksteder', 'Kulturloftet'
    UNION ALL SELECT 'Friluftsfilm: Vandet omkring os',
           'En dokumentar følger tre mennesker, der arbejder på og omkring Roskilde Fjord. Tag et tæppe med til visningen i gården.',
           -28, '18:30:00', '20:00:00', 'Sankt Hans, Roskilde', 0.00, NULL, 'Film', 'Gårdrumsscenen'
    UNION ALL SELECT 'Den sidste kuvert',
           'To søskende rydder op i deres barndomshjem og finder et brev, der ændrer deres syn på familien. Stykket spilles uden pause.',
           -16, '19:00:00', '20:15:00', 'Musicon, Roskilde', 160.00, 13, 'Teater', 'Kedelhallen'
    UNION ALL SELECT 'Digte fra gågaden',
           'Tre lokale digtere læser op af nye tekster om byliv. Publikum kan tage et eget digt med til den åbne mikrofon bagefter.',
           -7, '17:00:00', '18:30:00', 'Roskilde centrum', 0.00, NULL, 'Litteratur', 'Kulturloftet'
    UNION ALL SELECT 'Fortællinger fra køkkenbordet',
           'Tag et familiefoto med og brug det som afsæt for en kort fortælling. En skriveunderviser giver øvelser og hjælper deltagerne i gang.',
           3, '16:30:00', '18:00:00', 'Roskilde centrum', 0.00, 15, 'Litteratur', 'Kulturloftet'
    UNION ALL SELECT 'Nordlys over beton',
           'En Roskilde-kvartet spiller dansksproget indiepop med synthesizere og flerstemmig sang. Et lokalt band åbner aftenen.',
           8, '20:00:00', '22:15:00', 'Musicon, Roskilde', 185.00, 16, 'Musik', 'Kedelhallen'
    UNION ALL SELECT 'Tryk din egen mulepose',
           'Tegn et enkelt motiv, skær det ud som skabelon og tryk det på stof. En mulepose og tekstilfarver er med i prisen.',
           12, '11:00:00', '13:30:00', 'Roskilde centrum', 125.00, 12, 'Kreative værksteder', 'Kulturloftet'
    UNION ALL SELECT 'Fuglen der glemte sin sang',
           'To dukkespillere og en harmonika fortæller historien om en solsort, der må bede naboerne om hjælp. Forestillingen er for børn fra fire år.',
           17, '10:30:00', '11:15:00', 'Musicon, Roskilde', 70.00, 4, 'Teater', 'Kedelhallen'
    UNION ALL SELECT 'Kortfilm i kedelhallen',
           'Fire danske kortfilm om venskab og opbrud vises samlet. Efter visningen fortæller en af instruktørerne om arbejdet med sin film.',
           22, '18:45:00', '20:30:00', 'Musicon, Roskilde', 85.00, 15, 'Film', 'Kedelhallen'
    UNION ALL SELECT 'Fællessang i gården',
           'En pianist og en sangleder tager publikum med gennem viser, højskolesange og nyere danske numre. Sangark uddeles ved indgangen.',
           29, '15:00:00', '16:00:00', 'Sankt Hans, Roskilde', 0.00, NULL, 'Musik', 'Gårdrumsscenen'
    UNION ALL SELECT 'Byen i romanen',
           'En forfatter og en bibliotekar taler om, hvordan en by kan forme personerne i en roman. Der er tid til spørgsmål efter samtalen.',
           36, '19:00:00', '20:30:00', 'Roskilde centrum', 95.00, NULL, 'Litteratur', 'Kulturloftet'
    UNION ALL SELECT 'Små skulpturer af genbrugstræ',
           'Byg en lille figur af afskær fra et lokalt snedkerværksted. Underviseren hjælper med at save delene til og samle dem.',
           43, '12:00:00', '14:30:00', 'Sankt Hans, Roskilde', 110.00, 8, 'Kreative værksteder', 'Gårdrumsscenen'
    UNION ALL SELECT 'Scener fra en baggård',
           'En improvisationstrup spiller korte scener ud fra steder og personer foreslået af publikum. Forestillingen foregår udendørs.',
           50, '16:00:00', '17:10:00', 'Sankt Hans, Roskilde', 0.00, NULL, 'Teater', 'Gårdrumsscenen'
    UNION ALL SELECT 'Når byen sover',
           'En dansk dokumentar følger en nattevagt, en bager og en buschauffør gennem timerne før daggry. En filmformidler introducerer visningen.',
           57, '19:30:00', '21:10:00', 'Musicon, Roskilde', 100.00, 12, 'Film', 'Kedelhallen'
) AS seed;

INSERT INTO `visitors` (`name`) VALUES
    ('Alma Lund'),
    ('Jonas Bak'),
    ('Nadia Holm'),
    ('Søren Vestergaard');

INSERT INTO `saved_events` (`visitor_id`, `event_id`)
SELECT
    (SELECT MAX(`id`) FROM `visitors` WHERE `name` = seed.visitor_name),
    (SELECT MAX(`id`) FROM `events` WHERE `title` = seed.event_title)
FROM (
    SELECT 'Alma Lund' AS visitor_name, 'Nordlys over beton' AS event_title
    UNION ALL SELECT 'Alma Lund', 'Digte fra gågaden'
    UNION ALL SELECT 'Jonas Bak', 'Fuglen der glemte sin sang'
    UNION ALL SELECT 'Jonas Bak', 'Små skulpturer af genbrugstræ'
    UNION ALL SELECT 'Nadia Holm', 'Kortfilm i kedelhallen'
    UNION ALL SELECT 'Nadia Holm', 'Tryk din egen mulepose'
    UNION ALL SELECT 'Søren Vestergaard', 'Fællessang i gården'
    UNION ALL SELECT 'Søren Vestergaard', 'Byen i romanen'
) AS seed;
