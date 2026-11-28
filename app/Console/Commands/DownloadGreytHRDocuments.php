<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DownloadGreytHRDocuments extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'greythr:download-docs 
                            {employeeId? : Optional specific employee ID to download}
                            {--limit=0 : Max number of documents to download (0 = all pending)}
                            {--concurrency=10 : Number of concurrent download requests}';

    /**
     * The console command description.
     */
    protected $description = 'Download pending employee documents from GreytHR API into public/assets/graythr_documents';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $employeeId = $this->argument('employeeId');
        $limit = (int) $this->option('limit');
        $concurrency = (int) $this->option('concurrency');
        if ($concurrency < 1 || $concurrency > 25) {
            $concurrency = 10;
        }

        $this->info('====================================================');
        $this->info('GreytHR Document Bulk Downloader');
        $this->info('====================================================');

        $query = DB::table('greythr_employee_documents')->where('download_status', 'pending');
        if (!empty($employeeId)) {
            $query->where('employee_id', $employeeId);
            $this->info("Filtering for Employee ID: {$employeeId}");
        }
        if ($limit > 0) {
            $query->limit($limit);
            $this->info("Limit set to: {$limit} documents");
        }

        $pendingDocs = $query->get();
        $totalToDownload = $pendingDocs->count();

        if ($totalToDownload === 0) {
            $this->info('✓ No pending documents to download. All up to date!');
            return 0;
        }

        $this->info("Found {$totalToDownload} pending documents to download.");
        $this->info("Concurrency: {$concurrency} parallel requests per chunk.");
        $this->info("Target folder: public/assets/graythr_documents");
        $this->line('');

        $token = $this->getAccessToken();
        if (empty($token)) {
            $this->error('Failed to obtain a valid GreytHR access token.');
            return 1;
        }

        $baseUrl = rtrim(env('GREYTHR_BASE_URL', 'https://popo.greythr.com'), '/');
        $host = parse_url($baseUrl, PHP_URL_HOST) ?: 'popo.greythr.com';
        $apiGatewayUrl = rtrim(env('GREYTHR_API_URL', 'https://api.greythr.com'), '/');

        $headers = [
            'x-greythr-domain' => $host,
            'Authorization'    => 'Bearer ' . $token,
            'ACCESS-TOKEN'     => $token,
        ];

        $bar = $this->output->createProgressBar($totalToDownload);
        $bar->start();

        $downloadedCount = 0;
        $failedCount = 0;
        $totalBytes = 0;
        $startTime = microtime(true);

        $chunks = $pendingDocs->chunk($concurrency);

        foreach ($chunks as $chunk) {
            try {
                $responses = Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($chunk, $apiGatewayUrl, $headers) {
                    $poolCalls = [];
                    foreach ($chunk as $doc) {
                        $url = "{$apiGatewayUrl}/employee/v2/emp-docs/{$doc->employee_id}/{$doc->document_id}/{$doc->file_id}";
                        $poolCalls[] = $pool->as($doc->file_id)
                            ->withoutVerifying()
                            ->timeout(60)
                            ->withHeaders($headers)
                            ->get($url);
                    }
                    return $poolCalls;
                });

                foreach ($chunk as $doc) {
                    $resp = $responses[$doc->file_id] ?? null;

                    if ($resp instanceof \Illuminate\Http\Client\Response && $resp->successful()) {
                        $docDir = public_path("assets/graythr_documents/{$doc->employee_id}");
                        if (!file_exists($docDir)) {
                            mkdir($docDir, 0777, true);
                        }

                        $originalFileName = $doc->file_name ?: 'document.pdf';
                        $cleanFileName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $originalFileName);
                        $fileNameOnDisk = "{$doc->file_id}_{$cleanFileName}";
                        $localFilePath = "{$docDir}/{$fileNameOnDisk}";
                        $relativeLocalPath = "assets/graythr_documents/{$doc->employee_id}/{$fileNameOnDisk}";

                        file_put_contents($localFilePath, $resp->body());
                        $fileSizeBytes = strlen($resp->body());
                        $totalBytes += $fileSizeBytes;

                        DB::table('greythr_employee_documents')->where('file_id', $doc->file_id)->update([
                            'local_path'       => $relativeLocalPath,
                            'file_size_bytes'  => $fileSizeBytes,
                            'download_status'  => 'downloaded',
                            'downloaded_at'    => Carbon::now(),
                            'updated_at'       => Carbon::now(),
                        ]);

                        $downloadedCount++;
                    } else {
                        $failedCount++;
                        DB::table('greythr_employee_documents')->where('file_id', $doc->file_id)->update([
                            'download_status' => 'failed',
                            'updated_at'      => Carbon::now(),
                        ]);
                    }

                    $bar->advance();
                }
            } catch (\Exception $e) {
                Log::error("Exception in CLI bulk download chunk: " . $e->getMessage());
                foreach ($chunk as $doc) {
                    $bar->advance();
                }
            }
        }

        $bar->finish();
        $this->line('');
        $this->line('');

        $duration = round(microtime(true) - $startTime, 2);
        $totalMB = round($totalBytes / (1024 * 1024), 2);
        $remaining = DB::table('greythr_employee_documents')->where('download_status', 'pending')->count();

        $this->info('====================================================');
        $this->info("✓ Download Summary:");
        $this->info("- Successfully downloaded : {$downloadedCount} files ({$totalMB} MB)");
        $this->info("- Failed                  : {$failedCount} files");
        $this->info("- Duration                : {$duration} seconds");
        $this->info("- Remaining pending       : {$remaining} files");
        $this->info('====================================================');

        return 0;
    }

    private function getAccessToken()
    {
        $tokenData = DB::table('access_token')->where('id', 1)->where('status', 1)->first();
        if ($tokenData && !empty($tokenData->token) && Carbon::parse($tokenData->timestamp)->gte(Carbon::now()->subDays(30))) {
            return $tokenData->token;
        }

        $baseUrl = rtrim(env('GREYTHR_BASE_URL', 'https://popo.greythr.com'), '/');
        $host = parse_url($baseUrl, PHP_URL_HOST) ?: 'popo.greythr.com';
        $tokenUrl = "https://{$host}/uas/v1/oauth2/client-token";

        $credentials = DB::table('greythr_credentials')->where('status', 1)->first();
        if (!$credentials) {
            return $tokenData ? $tokenData->token : env('GREYTHR_TOKEN');
        }

        try {
            $response = Http::timeout(30)
                ->withBasicAuth($credentials->client_id, $credentials->client_secret)
                ->withHeaders(['Accept' => 'application/json'])
                ->asForm()
                ->post($tokenUrl, ['grant_type' => $credentials->grant_type]);

            if ($response->successful()) {
                $token = $response->json('access_token');
                if ($token) {
                    DB::table('access_token')->updateOrInsert(
                        ['id' => 1],
                        [
                            'token'       => $token,
                            'status'      => 1,
                            'timestamp'   => Carbon::now(),
                            'expiry_time' => $response->json('expires_in', 3887999),
                        ]
                    );
                    return $token;
                }
            }
        } catch (\Exception $e) {
            Log::error("CLI token refresh exception: " . $e->getMessage());
        }

        return $tokenData ? $tokenData->token : env('GREYTHR_TOKEN');
    }
}
