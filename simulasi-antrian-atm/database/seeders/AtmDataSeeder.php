<?php

namespace Database\Seeders;

use App\Models\AtmData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AtmDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Path ke file CSV
        $csvPath = database_path('data/AggregatedData.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->warn("File CSV tidak ditemukan: {$csvPath}");
            $this->command->info("Membuat data sampel...");
            $this->createSampleData();
            return;
        }

        $this->command->info("Mengimpor data dari CSV...");
        
        $handle = fopen($csvPath, 'r');
        $header = fgetcsv($handle); // Skip header
        
        $batch = [];
        $count = 0;
        
        while (($row = fgetcsv($handle)) !== false) {
            // Parse date dengan format yang fleksibel
            $dateStr = $row[1];
            $date = $this->parseDate($dateStr);
            
            $batch[] = [
                'atm_name' => $row[0],
                'transaction_date' => $date,
                'no_of_withdrawals' => (int) $row[2],
                'no_of_xyz_card_withdrawals' => (int) $row[3],
                'no_of_other_card_withdrawals' => (int) $row[4],
                'total_amount_withdrawn' => (float) $row[5],
                'amount_withdrawn_xyz_card' => (float) $row[6],
                'amount_withdrawn_other_card' => (float) $row[7],
                'weekday' => $row[8] ?? null,
                'festival_religion' => $row[9] ?? null,
                'working_day' => $row[10] ?? null,
                'holiday_sequence' => $row[11] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            $count++;
            
            // Insert in batches of 500
            if (count($batch) >= 500) {
                DB::table('atm_data')->insert($batch);
                $batch = [];
                $this->command->info("Imported {$count} records...");
            }
        }
        
        // Insert remaining
        if (!empty($batch)) {
            DB::table('atm_data')->insert($batch);
        }
        
        fclose($handle);
        
        $this->command->info("Selesai! Total {$count} records diimpor.");
    }

    /**
     * Parse date dari berbagai format.
     */
    protected function parseDate(string $dateStr): string
    {
        // Try different formats
        $formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'm/d/Y'];
        
        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat($format, $dateStr);
            if ($date) {
                return $date->format('Y-m-d');
            }
        }
        
        // Default to today if parsing fails
        return date('Y-m-d');
    }

    /**
     * Create sample data if CSV not found.
     */
    protected function createSampleData(): void
    {
        $atms = ['Big Street ATM', 'Mount Road ATM', 'Airport ATM', 'KK Nagar ATM', 'Christ College ATM'];
        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        
        $startDate = now()->subDays(30);
        
        for ($i = 0; $i < 30; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dayOfWeek = $date->dayOfWeek;
            $isWorkingDay = $dayOfWeek >= 1 && $dayOfWeek <= 5;
            
            foreach ($atms as $atm) {
                $baseWithdrawals = rand(50, 300);
                $xyzWithdrawals = (int) ($baseWithdrawals * rand(30, 60) / 100);
                $otherWithdrawals = $baseWithdrawals - $xyzWithdrawals;
                
                AtmData::create([
                    'atm_name' => $atm,
                    'transaction_date' => $date->format('Y-m-d'),
                    'no_of_withdrawals' => $baseWithdrawals,
                    'no_of_xyz_card_withdrawals' => $xyzWithdrawals,
                    'no_of_other_card_withdrawals' => $otherWithdrawals,
                    'total_amount_withdrawn' => $baseWithdrawals * rand(2000, 5000),
                    'amount_withdrawn_xyz_card' => $xyzWithdrawals * rand(2000, 5000),
                    'amount_withdrawn_other_card' => $otherWithdrawals * rand(2000, 5000),
                    'weekday' => $weekdays[$dayOfWeek],
                    'festival_religion' => 'NH',
                    'working_day' => $isWorkingDay ? 'W' : 'H',
                    'holiday_sequence' => 'WWW',
                ]);
            }
        }
        
        $this->command->info("Created 150 sample records.");
    }
}
