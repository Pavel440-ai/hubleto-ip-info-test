<?php

/**
 * API Controller for Saving Favorite IP Addresses
 * 
 * Saves IP address information to the database.
 * Prevents duplicate entries.
 * 
 * @endpoint POST /ipinfotest/api/save-favorite
 */

namespace Hubleto\App\Custom\IpInfoTest\Controllers\Api;

use Hubleto\App\Custom\IpInfoTest\Models\FavoriteIp;

class SaveFavorite extends \Hubleto\Erp\Controller
{
  public function prepareView(): void
  {
    parent::prepareView();
    
    // Get POST data
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    
    $ip = $input['ip'] ?? '';
    
    if (empty($ip)) {
      $this->setJsonResponse([
        'success' => false,
        'error' => 'IP address is required',
      ]);
      return;
    }
    
    try {
      // Direct database insert
      $pdo = $this->db()->connection;
      
      // Check if IP already exists
      $stmt = $pdo->prepare("SELECT id FROM ip_info_favorites WHERE ip_address = ?");
      $stmt->execute([$ip]);
      if ($stmt->fetch()) {
        $this->setJsonResponse([
          'success' => false,
          'error' => 'This IP address is already in favorites',
        ]);
        return;
      }
      
      // Insert new record
      $stmt = $pdo->prepare("
        INSERT INTO ip_info_favorites 
        (ip_address, country, country_code, region, city, zip, lat, lon, timezone, isp, org, as_info, date_added)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
      ");
      
      $stmt->execute([
        $ip,
        $input['country'] ?? '',
        $input['countryCode'] ?? '',
        $input['region'] ?? '',
        $input['city'] ?? '',
        $input['zip'] ?? '',
        $input['lat'] ?? '',
        $input['lon'] ?? '',
        $input['timezone'] ?? '',
        $input['isp'] ?? '',
        $input['org'] ?? '',
        $input['as'] ?? '',
        date('Y-m-d'),
      ]);
      
      $this->setJsonResponse([
        'success' => true,
        'message' => 'IP address saved to favorites',
        'id' => $pdo->lastInsertId(),
      ]);
    } catch (\Exception $e) {
      $this->setJsonResponse([
        'success' => false,
        'error' => 'Error saving: ' . $e->getMessage(),
      ]);
    }
  }
  
  protected function setJsonResponse(array $data): void
  {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
  }
}
