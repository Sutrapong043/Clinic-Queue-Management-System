# Clinic Queue System (ระบบคิวคลินิก)

ระบบจัดการคิวสำหรับคลินิกที่ทันสมัย รองรับการจองคิวออนไลน์ การเรียกคิว และการแสดงผลผ่านหน้าจอ พร้อมระบบแจ้งเตือนผ่าน Browser

## 🌟 ฟีเจอร์หลัก (Features)

### สำหรับผู้รับบริการ (Patients)
*   **จองคิวออนไลน์**: สามารถกดรับบัตรคิวได้ทั้งแบบ Walk-in และจองล่วงหน้า
*   **ติดตามสถานะเรียลไทม์**: ดูลำดับคิวของตัวเอง และระยะเวลารอโดยประมาณผ่านมือถือ (`my_queue.php`)
*   **Web Notifications**: รับการแจ้งเตือนเมื่อถึงคิว (ไม่ต้องเปิดหน้าจอค้างไว้)

### สำหรับเจ้าหน้าที่ (Staff)
*   **Dashboard**: จัดการคิว เรียกคิว ข้ามคิว หรือยกเลิกคิวได้ง่ายดาย
*   **Queue Logs**: ดูประวัติการเรียกคิวและสถานะต่างๆ

### สำหรับคลินิก (Clinic)
*   **Display Screen**: หน้าจอแสดงผลสถานะคิวสำหรับขึ้นจอทีวีในคลินิก (`display.php`)
*   **Settings**: ตั้งค่าเวลาทำการ, ข้อความวิ่ง, เปิด/ปิดระบบจองคิว
*   **Database**: เก็บข้อมูลผู้ป่วยและประวัติการรักษา

## 🛠️ ความต้องการระบบ (Requirements)

*   Apache Web Server (แนะนำ XAMPP)
*   PHP 7.4 ขึ้นไป
*   MySQL / MariaDB Database

## 🚀 การติดตั้ง (Installation)

1.  **Clone หรือ Download** โปรเจกต์ไปที่โฟลเดอร์ `htdocs` ของ XAMPP
    ```
    c:\XAMPP\htdocs\clinic-queue-system
    ```

2.  **ตั้งค่าฐานข้อมูล (Database Setup)**
    *   เปิด **phpMyAdmin** (ปกติคือ `http://localhost/phpmyadmin`)
    *   สร้างฐานข้อมูลใหม่ชื่อ `clinic_queue` (หรือชื่อที่ต้องการ)
    *   Import ไฟล์ `database.sql` เข้าไปในฐานข้อมูลที่สร้าง

3.  **ตั้งค่าการเชื่อมต่อ (Configuration)**
    *   เปิดไฟล์ `includes/db.php`
    *   แก้ไขค่าการเชื่อมต่อให้ตรงกับเครื่องของคุณ:
        ```php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "clinic_queue"; // ต้องตรงกับที่สร้างไว้
        ```

4.  **เข้าใช้งาน (Usage)**
    *   หน้าแรก (สำหรับผู้ป่วย): `http://localhost/clinic-queue-system/`
    *   หน้าจอแสดงผล (Display): `http://localhost/clinic-queue-system/display.php`
    *   เข้าสู่ระบบเจ้าหน้าที่: `http://localhost/clinic-queue-system/login.php`
        *   **Default Admin**: `admin` / (ตรวจสอบรหัสผ่านในฐานข้อมูล หรือสร้างใหม่)
        *   **Default Staff**: `staff` / (ตรวจสอบรหัสผ่านในฐานข้อมูล หรือสร้างใหม่)

## 📁 โครงสร้างโปรเจกต์ (Project Structure)

*   `api/` - ไฟล์ Backend สำหรับ AJAX Reqeusts (เช่น โหลดคิว, อัพเดทสถานะ)
*   `assets/` - รูปภาพ, CSS, JS 
*   `includes/` - ไฟล์ PHP ที่ใช้ร่วมกัน (Header, Footer, DB Config)
*   `index.php` - หน้าหลักสำหรับรับคิว
*   `my_queue.php` - หน้าตรวจสอบสถานะคิวของผู้ป่วย
*   `dashboard_staff.php` - หน้าจัดการคิวสำหรับเจ้าหน้าที่
*   `display.php` - หน้าจอแสดงลำดับคิว (Digital Signage)
*   `settings.php` - หน้าตั้งค่าระบบ
*   `database.sql` - ไฟล์โครงสร้างฐานข้อมูล

## 📝 หมายเหตุ
*   รหัสผ่านในฐานข้อมูลถูกเข้ารหัสด้วย `password_hash()` (Bcrypt) หากต้องการรีเซ็ตรหัสผ่าน ให้ใช้โค้ด PHP ในการสร้าง Hash ใหม่
