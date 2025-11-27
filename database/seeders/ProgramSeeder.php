<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;
use App\Http\Controllers\ProgramController;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programController = new ProgramController();
        $reflection = new \ReflectionClass($programController);
        $method = $reflection->getMethod('getHardcodedProgramsData');
        $method->setAccessible(true);
        $hardcodedPrograms = $method->invoke($programController);

        foreach ($hardcodedPrograms as $programData) {
            // Remove 'id' from data as it will be auto-generated
            unset($programData['id']);
            
            // Check if program already exists
            $existing = Program::where('slug', $programData['slug'])->first();
            
            if (!$existing) {
                Program::create($programData);
            }
        }
    }
}
