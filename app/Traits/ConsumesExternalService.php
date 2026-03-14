<?php
namespace App\Traits;

use GuzzleHttp\Client;

trait ConsumesExternalService
{
    /**
     * Send a request to any service
     * @return string
     */
    public function performRequest($method, $requestUrl, $form_params = [], $headers = [])
    {
        // Create a new client request
        $client = new Client([
            'base_uri' => $this->baseUri,
        ]);

        // Perform the request
        $response = $client->request($method, $requestUrl, [
            'form_params' => $form_params, 
            'headers' => $headers
        ]);

        // Return the response body contents
        return $response->getBody()->getContents();
    }
}