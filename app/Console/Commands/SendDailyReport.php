<?php

namespace App\Console\Commands;

use App\Mail\DailyReportMail;
use App\Models\Admin;
use App\Models\Post;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class SendDailyReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report:daily';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily report of new posts and users to admin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $yesterday = Carbon::now()->subDay();

        // Get new users from the last 24 hours
        $newUsers = User::where('created_at', '>=', $yesterday)
            ->orderBy('created_at', 'desc')
            ->get();

        // Get new posts from the last 24 hours
        $newPosts = Post::where('created_at', '>=', $yesterday)
            ->orderBy('created_at', 'desc')
            ->get();

        // Prepare data for the email
        $reportData = [
            'newUsers' => $newUsers,
            'newPosts' => $newPosts,
            'reportDate' => now()->format('Y-m-d'),
            'userCount' => $newUsers->count(),
            'postCount' => $newPosts->count(),
        ];

        //    Send email to admin  ///////////////////////////////////////
        
        $email = Admin::pluck('email')->first();
        $this->info('Admin email: ' . $email);

        if (!$email) {
            $this->error('No admin email found!');
            return;
        }
        try {
            Mail::to($email)
                ->send(new DailyReportMail($reportData));
            $this->info('Daily report sent successfully!');
        } catch (\Exception $e) {
            $this->error('Failed to send daily report: ' . $e->getMessage());
        }
        ///////////////////////////////////////////////////////////////////
    }
}
