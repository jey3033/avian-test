-- Soal 1
SELECT p.product_name AS "Product", COUNT(wo.product_code) AS "Total WO", COUNT(DISTINCT wo.employee_no) AS "Total Operator", GROUP_CONCAT(e.full_name ORDER BY e.full_name SEPARATOR ", ") AS "Nama Operator"
FROM product p, work_order wo, employee e
WHERE p.product_code = wo.product_code AND wo.employee_no = e.employee_no
GROUP BY p.product_name
ORDER BY COUNT(DISTINCT wo.employee_no) DESC;

-- Soal 2
WITH achievement AS (
SELECT wo.product_code, FLOOR(SUM(pr.good_qty)/SUM(wo.target_qty)*100) AS "Achievement"
FROM work_order wo, production_result pr
WHERE pr.wo_number = wo.wo_number
GROUP BY wo.product_code
ORDER BY FLOOR(SUM(pr.good_qty)/SUM(wo.target_qty)*100) DESC
)

SELECT p.product_name, COUNT(wo.product_code) AS "Total WO", SUM(wo.target_qty) AS "Target", SUM(pr.good_qty) AS "Good Qty", SUM(pr.reject_qty) AS "Reject Qty", a.Achievement
FROM product p, work_order wo, production_result pr, achievement a
WHERE p.product_code = wo.product_code AND wo.wo_number = pr.wo_number AND a.product_code = wo.product_code
GROUP BY p.product_name
ORDER BY a.Achievement DESC;

-- Soal 2 Efficient
SELECT p.product_name, COUNT(wo.product_code) AS "Total WO", SUM(wo.target_qty) AS "Target", SUM(pr.good_qty) AS "Good Qty", SUM(pr.reject_qty) AS "Reject Qty", FLOOR(SUM(pr.good_qty)/SUM(wo.target_qty)*100) AS "Achievement"
FROM product p, work_order wo, production_result pr
WHERE p.product_code = wo.product_code AND wo.wo_number = pr.wo_number
GROUP BY p.product_name
ORDER BY SUM(pr.good_qty)/SUM(wo.target_qty)*100 DESC;

-- Soal 3
SELECT m.machine_name AS "Machine", SUM(pr.good_qty) AS "Total Good", SUM(pr.reject_qty) AS "Total Reject", ROUND(SUM(pr.good_qty)/SUM(wo.target_qty)*100) AS "Achievement", ROW_NUMBER() OVER (ORDER BY (SUM(pr.good_qty)/SUM(wo.target_qty)*100) DESC) AS "Ranking"
FROM machine m, production_result pr, work_order wo
WHERE pr.wo_number = wo.wo_number AND wo.machine_code = m.machine_code
GROUP BY m.machine_name
ORDER BY (SUM(pr.good_qty)/SUM(wo.target_qty)*100) DESC

-- Soal 4
WITH RECURSIVE prod_date AS (
	SELECT MIN(actual_finish) AS production_date
	FROM production_result
	UNION ALL
	SELECT DATE_ADD(production_date, INTERVAL 1 DAY)
	FROM prod_date
	WHERE production_date < (
		SELECT DATE_SUB(MAX(actual_finish), INTERVAL 1 DAY) FROM production_result
	)
)
SELECT DATE_FORMAT(pd.production_date, '%d-%m-%Y') AS "Date", COALESCE(SUM(pr.good_qty), 0) AS "Total Good",  COALESCE(SUM(pr.reject_qty), 0) AS "Total Reject", ROUND(COALESCE(SUM(pr.good_qty), 0)/COALESCE(SUM(wo.target_qty), 0)*100) AS "Achievement"
FROM prod_date pd LEFT JOIN production_result pr
ON DATE_FORMAT(pd.production_date, '%d-%m-%Y') = DATE_FORMAT(pr.actual_finish, '%d-%m-%Y') 
LEFT JOIN work_order wo ON wo.wo_number = pr.wo_number
GROUP BY DATE_FORMAT(pd.production_date, '%d-%m-%Y')
ORDER BY DATE_FORMAT(pd.production_date, '%d-%m-%Y');