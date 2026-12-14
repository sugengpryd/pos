

SELECT DISTINCT menu_items.menu_id,menu_items.description
FROM menu_items
LEFT JOIN menu
    ON menu_items.menu_id = menu.menu_id
WHERE menu.menu_id IS NULL;