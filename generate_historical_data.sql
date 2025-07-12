-- Script SQL pour générer des données historiques de 2019 à aujourd'hui
-- 5 donations par mois et 3 budgets par mois pour chaque entité

-- Variables pour la génération
SET @start_date = '2019-01-01';

SET @end_date = CURDATE();

-- Générer les donations historiques
INSERT INTO
    donation (
        name,
        amount,
        date_donation,
        type_operation,
        entite_id,
        worship_id,
        type_donation_id,
        created_at,
        updated_at
    )
SELECT
    CONCAT(
        'Don historique ',
        DATE_FORMAT(dates.date_month, '%Y-%m'),
        ' #',
        numbers.n
    ) as name,
    ROUND(RAND() * 500 + 50, 2) as amount,
    DATE_ADD(
        dates.date_month,
        INTERVAL FLOOR(RAND() * 28) DAY
    ) as date_donation,
    CASE
        WHEN RAND() > 0.5 THEN 'cash'
        ELSE 'check'
    END as type_operation,
    entities.id as entite_id,
    (
        SELECT id
        FROM worship
        WHERE
            entity_id = entities.id
        ORDER BY RAND()
        LIMIT 1
    ) as worship_id,
    (
        SELECT id
        FROM type_donation
        ORDER BY RAND()
        LIMIT 1
    ) as type_donation_id,
    DATE_ADD(
        dates.date_month,
        INTERVAL FLOOR(RAND() * 28) DAY
    ) as created_at,
    DATE_ADD(
        dates.date_month,
        INTERVAL FLOOR(RAND() * 28) DAY
    ) as updated_at
FROM (
        SELECT DATE_FORMAT(
                DATE_ADD(
                    @start_date, INTERVAL month_num MONTH
                ), '%Y-%m-01'
            ) as date_month
        FROM (
                SELECT
                    @row_number := @row_number + 1 as month_num
                FROM (
                        SELECT @row_number := 0
                    ) r
                    CROSS JOIN information_schema.columns
                LIMIT (
                        SELECT PERIOD_DIFF(
                                DATE_FORMAT(@end_date, '%Y%m'), DATE_FORMAT(@start_date, '%Y%m')
                            )
                    )
            ) months
    ) dates
    CROSS JOIN (
        SELECT 1 as n
        UNION
        SELECT 2
        UNION
        SELECT 3
        UNION
        SELECT 4
        UNION
        SELECT 5
    ) numbers
    CROSS JOIN (
        SELECT id
        FROM entite
    ) entities
WHERE
    dates.date_month <= @end_date;

-- Générer les budgets historiques
INSERT INTO
    budget (
        name,
        amount,
        note,
        favorite,
        entity_id,
        created_by_id,
        created_at,
        updated_at
    )
SELECT
    CONCAT(
        'Budget historique ',
        DATE_FORMAT(dates.date_month, '%Y-%m'),
        ' #',
        numbers.n
    ) as name,
    ROUND(RAND() * 10000 + 1000, 2) as amount,
    CONCAT(
        'Budget généré automatiquement pour ',
        DATE_FORMAT(dates.date_month, '%B %Y')
    ) as note,
    CASE
        WHEN RAND() > 0.8 THEN 1
        ELSE 0
    END as favorite,
    entities.id as entity_id,
    (
        SELECT id
        FROM user
        WHERE
            entite_id = entities.id
        ORDER BY RAND()
        LIMIT 1
    ) as created_by_id,
    DATE_ADD(
        dates.date_month,
        INTERVAL FLOOR(RAND() * 28) DAY
    ) as created_at,
    DATE_ADD(
        dates.date_month,
        INTERVAL FLOOR(RAND() * 28) DAY
    ) as updated_at
FROM (
        SELECT DATE_FORMAT(
                DATE_ADD(
                    @start_date, INTERVAL month_num MONTH
                ), '%Y-%m-01'
            ) as date_month
        FROM (
                SELECT
                    @row_number := @row_number + 1 as month_num
                FROM (
                        SELECT @row_number := 0
                    ) r
                    CROSS JOIN information_schema.columns
                LIMIT (
                        SELECT PERIOD_DIFF(
                                DATE_FORMAT(@end_date, '%Y%m'), DATE_FORMAT(@start_date, '%Y%m')
                            )
                    )
            ) months
    ) dates
    CROSS JOIN (
        SELECT 1 as n
        UNION
        SELECT 2
        UNION
        SELECT 3
    ) numbers
    CROSS JOIN (
        SELECT id
        FROM entite
    ) entities
WHERE
    dates.date_month <= @end_date;