<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class MiniPingCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mini:ping {--mode=ok}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'sends a request to /fake-partner';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $mode = $this->option("mode");
        $payload = [
            "lead" => [
                "email" => "john@example.com",
                "phone" => "5551112233",
            ],
            "send" => [
                "campaign" => "TEST",
                "country" => "mx"
            ]
        ];
        
        $response = Http::timeout(10)
            ->withoutVerifying()
            ->asJson()
            ->withHeader("X-Trace", "mini")
            ->post("http://localhost:8000/fake-partner?mode=" . $mode, $payload);

        if($response->status() === 204 || $response->status() !== 200) {
            echo "STATE: invalid";
            return;
        }

        $jsonStatus = $response->json()["result"]["status"];

        if($jsonStatus === "accepted") {
            echo "STATE: valid \n";
            
            $payload["send"]["sessionId"] = $response->json()["result"]["token"];
            echo json_encode($payload, JSON_PRETTY_PRINT);
        }
        else if($jsonStatus === "duplicate") {
            echo "STATE: duplicate \n";
            
            echo json_encode($payload, JSON_PRETTY_PRINT);
        }
    }
}
