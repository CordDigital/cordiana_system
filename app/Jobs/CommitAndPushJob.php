<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Process\Process;

class CommitAndPushJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    public function handle()
    {
        $repoPath = base_path(); // Adjust if your repo isn't in the Laravel root directory

        try {
            // Navigate to the repository path
            $process = new Process(['git', '-C', $repoPath, 'add', '.']);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \Exception($process->getErrorOutput());
            }

            // Commit the changes
            $commitMessage = 'Automated commit on ' . now();
            $process = new Process(['git', '-C', $repoPath, 'commit', '-m', $commitMessage]);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \Exception($process->getErrorOutput());
            }

            // Push the changes
            $process = new Process(['git', '-C', $repoPath, 'push', 'origin', 'main']);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \Exception($process->getErrorOutput());
            }

            Log::info('Automated commit and push completed successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to commit and push changes: ' . $e->getMessage());
        }
    }
}
