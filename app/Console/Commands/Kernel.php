protected function schedule(Schedule $schedule)
{

    $schedule->command('tasks:check-overdue')
        ->daily();

}