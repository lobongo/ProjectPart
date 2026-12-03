CREATE DATABASE IF NOT EXISTS straycare;
USE straycare;
CREATE TABLE IF NOT EXISTS volunteers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 volunteer_id VARCHAR(20) UNIQUE,
 name VARCHAR(100), phone VARCHAR(20), area VARCHAR(50),
 tasks VARCHAR(255), first_aid VARCHAR(10), availability VARCHAR(30), vehicle VARCHAR(30),
 registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS assignments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 volunteer_id VARCHAR(20), task_name VARCHAR(150), assignment_date DATE,
 status VARCHAR(30) DEFAULT 'Assigned'
);
INSERT INTO volunteers (volunteer_id,name,phone,area,tasks,first_aid,availability,vehicle) VALUES
('V10001','Rahim Ahmed','01711111111','Bashundhara','Feeding, Animal Rescue','Yes','Available','Van'),
('V10002','Nusrat Jahan','01722222222','Gulshan','Feeding','No','Available','Cycle'),
('V10003','Sadia Islam','01733333333','Banani','Transportation','No','Unavailable','Pickup'),
('V10004','Tanvir Hasan','01744444444','Uttara','Animal Rescue, First Aid Assistance','Yes','Available','Van'),
('V10005','Farzana Akter','01755555555','Mirpur','Feeding, First Aid Assistance','Yes','Available','Cycle'),
('V10006','Mehedi Hasan','01766666666','Dhanmondi','Transportation','No','Available','Pickup');
INSERT INTO assignments (volunteer_id,task_name,assignment_date,status) VALUES
('V10001','Feed stray animals','2026-12-05','Assigned'),('V10002','Feed stray animals','2026-12-06','Assigned'),
('V10003','Transport rescued cat','2026-12-07','Assigned'),('V10004','Rescue injured dog','2026-12-08','Assigned'),
('V10005','First aid assistance','2026-12-09','Assigned');
