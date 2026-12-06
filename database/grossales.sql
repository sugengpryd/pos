select transaksi.batch_id, menu.menu_id,menu.description,menu.sellingPrice from select(menu_items.harga) menu.menu_id = menu_items.menu_id 


SELECT
    transaksi.batch_id,
    menu.menu_id,
    menu.description,
    menu.sellingPrice,
    menu_items.harga AS hpp,
	sum(menu.sellingPrice - menu_items.harga) as 'grosssales'
	
FROM transaksi
INNER JOIN menu
    ON menu.menu_id = transaksi.menu_id
INNER JOIN menu_items
    ON menu_items.menu_id = menu.menu_id
GROUP BY
    transaksi.batch_id,
    menu.menu_id,
    menu.description,
    menu.sellingPrice;