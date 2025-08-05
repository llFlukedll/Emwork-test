<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $incomeItems = [
            'เงินเดือน', 'โบนัส', 'ค่าคอมมิชชั่น', 'ดอกเบีย้เงินฝาก', 'เงินปันผล',
            'ขายของออนไลน์', 'รายได้พิเศษ', 'ค่าล่วงเวลา', 'เงินช่วยเหลือ', 'รายได้จากลงทุน'
        ];

        $expenseItems = [
            'ค่าอาหาร', 'ค่าเบนซิน', 'ค่าไฟ', 'ค่าน้ำ', 'ค่าอินเทอร์เน็ต',
            'ค่าโทรศัพท์', 'ซื้อเสื้อผ้า', 'ค่าหนังสือ', 'ค่ารักษาพยาบาล', 'ค่าบำรุงรักษารถ',
            'ค่าเช่าบ้าน', 'ซื้อของใช้ในบ้าน', 'ค่าประกันภัย', 'ค่าซ่อมแซม', 'ค่าเดินทาง'
        ];

        $currentDate = Carbon::now();
        
        for ($monthOffset = 0; $monthOffset < 2; $monthOffset++) {
            $targetMonth = $currentDate->copy()->subMonths($monthOffset);
            
            for ($i = 1; $i <= 20; $i++) {
                $isIncome = rand(1, 10) <= 4;
                $type = $isIncome ? 'income' : 'expense';
                $items = $isIncome ? $incomeItems : $expenseItems;
                
                $randomDay = rand(1, $targetMonth->daysInMonth);
                $transactionDate = $targetMonth->copy()->day($randomDay);
                
                $amount = $isIncome 
                    ? rand(1000, 50000) + (rand(0, 99) / 100)
                    : rand(50, 5000) + (rand(0, 99) / 100);

                Transaction::create([
                    'type' => $type,
                    'description' => $items[array_rand($items)],
                    'amount' => $amount,
                    'transaction_date' => $transactionDate->format('Y-m-d'),
                    'created_at' => $transactionDate->copy()->addHours(rand(0, 23))->addMinutes(rand(0, 59)),
                    'updated_at' => $transactionDate->copy()->addHours(rand(0, 23))->addMinutes(rand(0, 59))
                ]);
            }
        }
    }
}