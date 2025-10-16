<?php

// WeatherApi.php

// This class handles the weather API integration.

class WeatherApi {

    // Method to get weather details based on coordinates or location.
    public function getWeather($coordinates, $location, $format = 'j1') {
        // Validate input parameters
        if (empty($coordinates) && empty($location)) {
            return $this->response(400, 'Either coordinates or location must be provided.', null);
        }

        // Validate coordinates format if provided
        if (!empty($coordinates) && !$this->validateCoordinates($coordinates)) {
            return $this->response(400, 'Invalid coordinates format. Use latitude,longitude.', null);
        }

        // Construct the API URL
        $url = $this->constructUrl($coordinates, $location, $format);

        // Make the API call
        $response = $this->callWeatherApi($url);

        // Return the response
        return $response;
    }

    // Validate coordinates format
    private function validateCoordinates($coordinates) {
        return preg_match('/^-?\d+(\.\d+)?,-?\d+(\.\d+)?$/', $coordinates);
    }

    // Construct the API URL
    private function constructUrl($coordinates, $location, $format) {
        if (!empty($coordinates)) {
            return "https://wttr.in/{$coordinates}?format={$format}";
        } else {
            return "https://wttr.in/{$location}?format={$format}";
        }
    }

    // Call the weather API
    private function callWeatherApi($url) {
        $response = file_get_contents($url);
        if ($response === FALSE) {
            return $this->response(false, 'Failed to retrieve data from the weather API.', null);
        }

        // Map the response to the defined structure
        return $this->response(true, 'success', json_decode($response, true));
    }

    // Format the response
    private function response($status, $message, $data) {
        return [
            'status' => $status,
            'message' => $message,
            'error' => $status === false ? $message : null,
            'data' => $data
        ];
    }
}

?>