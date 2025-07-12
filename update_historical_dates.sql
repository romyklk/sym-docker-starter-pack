-- Script SQL pour mettre à jour les dates de création et de mise à jour des budgets et donations
-- avec des dates aléatoires depuis 2019

-- Mise à jour des budgets avec des dates aléatoires
UPDATE budget
SET
    created_at = DATE_ADD(
        '2019-01-01',
        INTERVAL FLOOR(
            RAND() * DATEDIFF(NOW(), '2019-01-01')
        ) DAY
    ),
    updated_at = DATE_ADD(
        created_at,
        INTERVAL FLOOR(RAND() * 30) DAY
    )
WHERE
    id > 0;

-- Mise à jour des donations avec des dates aléatoires
UPDATE donation
SET
    created_at = DATE_ADD(
        '2019-01-01',
        INTERVAL FLOOR(
            RAND() * DATEDIFF(NOW(), '2019-01-01')
        ) DAY
    ),
    updated_at = DATE_ADD(
        created_at,
        INTERVAL FLOOR(RAND() * 7) DAY
    )
WHERE
    id > 0;

-- Mise à jour des cultes avec des dates aléatoires
UPDATE worship
SET
    created_at = DATE_ADD(
        '2019-01-01',
        INTERVAL FLOOR(
            RAND() * DATEDIFF(NOW(), '2019-01-01')
        ) DAY
    ),
    updated_at = DATE_ADD(
        created_at,
        INTERVAL FLOOR(RAND() * 5) DAY
    )
WHERE
    id > 0;

-- Vérification des données
SELECT
    'Budget' as type,
    COUNT(*) as total,
    MIN(created_at) as earliest_date,
    MAX(created_at) as latest_date
FROM budget
UNION ALL
SELECT
    'Donation' as type,
    COUNT(*) as total,
    MIN(created_at) as earliest_date,
    MAX(created_at) as latest_date
FROM donation
UNION ALL
SELECT
    'Worship' as type,
    COUNT(*) as total,
    MIN(created_at) as earliest_date,
    MAX(created_at) as latest_date
FROM worship;