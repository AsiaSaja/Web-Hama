<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\Facades\MQTT;
use App\Events\MqttMessageReceived;

class MqttSubscribe extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // protected $signature = 'mqtt:subscribe {topic}';
    protected $signature = 'mqtt:subscribe';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Subscribe to a given MQTT topic and display messages in the terminal';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $topic = 'alat/data';

        $mqtt = MQTT::connection();

        $this->info("Subscribing to topic: {$topic}");
        
        // broadcast(new MqttMessageReceived('sensors/temp', '12°C'));
        // broadcast(new MqttMessageReceived('sensors/humidity', '12°C'));
        // broadcast(new MqttMessageReceived('sensors/gps', '12°C'));
        // broadcast(new MqttMessageReceived('sensors/rainfall', '12°C'));
        // broadcast(new MqttMessageReceived('sensors/light', '12°C'));
        // broadcast(new MqttMessageReceived('sensors/battery', '12°C'));
        

        $mqtt->subscribe($topic, function (string $topic, string $message) {
            $this->info(sprintf("Received message on topic [%s]: %s", $topic, $message));
            $msg = json_decode($message);
            foreach ($msg as $key => $value) {
                $this->info(sprintf("Received message on topic [%s]: %s", $key, $value));
                broadcast(new MqttMessageReceived($key, $value));
            }
            // broadcast(new MqttMessageReceived($topic, $message));
        });
        
        $mqtt->loop(true);
    }
}
