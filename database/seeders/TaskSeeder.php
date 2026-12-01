<?php
namespace Database\Seeders;
use App\Models\Task;
use Illuminate\Database\Seeder;
class TaskSeeder extends Seeder {
    public function run(): void {
        foreach ([
            ['title'=>'Review project requirements','description'=>'Review the TSA4 assessment requirements.','status'=>'pending'],
            ['title'=>'Prepare database migration','description'=>'Verify the tasks table and archive flag.','status'=>'pending'],
            ['title'=>'Test completion email','description'=>'Confirm the email is written to the Laravel log.','status'=>'done'],
        ] as $row) Task::firstOrCreate(['title'=>$row['title']], $row + ['is_archived'=>false]);
    }
}
