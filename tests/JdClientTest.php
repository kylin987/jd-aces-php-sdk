<?php
/**
 * JdClient 基础测试
 */

namespace JdSdk\Tests;

use PHPUnit\Framework\TestCase;
use JdSdk\JdClient;

class JdClientTest extends TestCase
{
    public function testClientInitialization()
    {
        $client = new JdClient();
        
        $this->assertEquals("https://api.jd.com/routerjson", $client->serverUrl);
        $this->assertEquals("2.0", $client->version);
        $this->assertEquals("json", $client->format);
    }

    public function testSignGeneration()
    {
        $client = new JdClient();
        $client->appSecret = "test_secret";
        
        $params = [
            'param1' => 'value1',
            'param2' => 'value2',
        ];
        
        $sign = $client->generateSign($params);
        
        $this->assertNotEmpty($sign);
        $this->assertEquals(32, strlen($sign));
    }

    public function testServerUrlConfiguration()
    {
        $client = new JdClient();
        $client->serverUrl = "https://custom.api.com/routerjson";
        
        $this->assertEquals("https://custom.api.com/routerjson", $client->serverUrl);
    }
}
