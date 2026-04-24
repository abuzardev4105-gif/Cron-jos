<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sending Email';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $data = array('data' => 'Cron Testing');

        Mail::send('mail', $data, function($message) {
            $message->to('mirzaans203@gmail.com')
                    ->subject('Cron testing mail Example');
        });

    }
}
