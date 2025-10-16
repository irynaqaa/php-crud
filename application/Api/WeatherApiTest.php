<?php

// WeatherApiTest.php

// This file contains unit tests for the WeatherApi class.

use PHPUnit\Framework\TestCase;

class WeatherApiTest extends TestCase {

    private $weatherApi;

    protected function setUp(): void {
        $this->weatherApi = new WeatherApi();
    }

    public function testGetWeatherWithCoordinates() {
        $result = $this->weatherApi->getWeather('40.7128,-74.0060', '', 'j1');
        $this->assertArrayHasKey('status', $result);
        $this->assertTrue($result['status']);
    }

    public function testGetWeatherWithLocation() {
        $result = $this->weatherApi->getWeather('', 'New York', 'j1');
        $this->assertArrayHasKey('status', $result);
        $this->assertTrue($result['status']);
    }

    public function testGetWeatherWithInvalidCoordinates() {
        $result = $this->weatherApi->getWeather('invalid_coordinates', '', 'j1');
        $this->assertArrayHasKey('status', $result);
        $this->assertFalse($result['status']);
    }

    public function testGetWeatherWithNoParameters() {
        $result = $this->weatherApi->getWeather('', '', 'j1');
        $this->assertArrayHasKey('status', $result);
        $this->assertFalse($result['status']);
    }
}

?>