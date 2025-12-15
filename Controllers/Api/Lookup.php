<?php

/**
 * API Controller for IP Address Lookup
 * 
 * Fetches IP address information from external API (ip-api.com)
 * and returns structured JSON response.
 * 
 * @endpoint GET /ipinfotest/api/lookup?ip=X.X.X.X
 */

namespace Hubleto\App\Custom\IpInfoTest\Controllers\Api;

class Lookup extends \Hubleto\Erp\Controller
{
  public function prepareView(): void
  {
    parent::prepareView();
    
    $ip = $_GET['ip'] ?? $_POST['ip'] ?? '';
    
    // Validate IP address
    if (empty($ip) || !filter_var($ip, FILTER_VALIDATE_IP)) {
      $this->setJsonResponse([
        'success' => false,
        'error' => 'Invalid IP address',
      ]);
      return;
    }
    
    // Fetch IP info from external API
    $apiUrl = "http://ip-api.com/json/{$ip}";
    
    try {
      $context = stream_context_create([
        'http' => [
          'timeout' => 10,
          'ignore_errors' => true,
        ],
      ]);
      
      $response = @file_get_contents($apiUrl, false, $context);
      
      if ($response === false) {
        $this->setJsonResponse([
          'success' => false,
          'error' => 'Failed to fetch IP information',
        ]);
        return;
      }
      
      $data = json_decode($response, true);
      
      if (json_last_error() !== JSON_ERROR_NONE) {
        $this->setJsonResponse([
          'success' => false,
          'error' => 'Invalid response from API',
        ]);
        return;
      }
      
      // Check for API error
      if (isset($data['status']) && $data['status'] === 'fail') {
        $this->setJsonResponse([
          'success' => false,
          'error' => $data['message'] ?? 'API returned an error',
        ]);
        return;
      }
      
      $this->setJsonResponse([
        'success' => true,
        'data' => [
          'ip' => $ip,
          'country' => $data['country'] ?? '',
          'countryCode' => $data['countryCode'] ?? '',
          'region' => $data['regionName'] ?? $data['region'] ?? '',
          'city' => $data['city'] ?? '',
          'zip' => $data['zip'] ?? '',
          'lat' => $data['lat'] ?? '',
          'lon' => $data['lon'] ?? '',
          'timezone' => $data['timezone'] ?? '',
          'isp' => $data['isp'] ?? '',
          'org' => $data['org'] ?? '',
          'as' => $data['as'] ?? '',
        ],
      ]);
    } catch (\Exception $e) {
      $this->setJsonResponse([
        'success' => false,
        'error' => 'Error: ' . $e->getMessage(),
      ]);
    }
  }
  
  /**
   * Send JSON response and exit
   * 
   * @param array $data Response data to encode as JSON
   */
  protected function setJsonResponse(array $data): void
  {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
  }
}
