# ระบบบัญชีรายรับ-รายจ่าย

ระบบจัดการรายรับ-รายจ่ายสำหรับใช้งานส่วนบุคคล พัฒนาด้วย PHP Laravel Framework

## คุณสมบัติหลัก

- บันทึกรายการรายรับ/รายจ่าย
- แก้ไข และลบรายการ
- ค้นหาและกรองข้อมูลตามเดือน/ปี
- รายงานสรุปรายเดือน
- แสดงยอดคงเหลือ

## การติดตั้ง

1. ติดตั้ง dependencies
```bash
composer install
npm install
```

2. ตั้งค่าฐานข้อมูล
```bash
php artisan migrate:fresh --seed
```

3. เริ่มใช้งาน
```bash
php artisan serve
```

## ผู้พัฒนา

พัฒนาโดย: sadchakorn

## เทคโนโลยีที่ใช้

- PHP Laravel Framework
- MySQL Database
- Bootstrap 5
- HTML/CSS/JavaScript

## License

MIT License