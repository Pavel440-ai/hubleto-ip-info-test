<?php

namespace Hubleto\App\Custom\IpInfoTest\Controllers\Api;

class Statistics extends \Hubleto\Erp\Controller
{
  public function prepareView(): void
  {
    parent::prepareView();
    
    try {
      $pdo = $this->db()->connection;
      
      $byCountry = $pdo->query("SELECT country, COUNT(*) as count FROM ip_info_favorites GROUP BY country ORDER BY count DESC")->fetchAll(\PDO::FETCH_ASSOC);
      $byTimezone = $pdo->query("SELECT timezone, COUNT(*) as count FROM ip_info_favorites GROUP BY timezone ORDER BY count DESC")->fetchAll(\PDO::FETCH_ASSOC);
      
      $this->setJsonResponse([
        'success' => true,
        'data' => [
          'by_country' => $byCountry,
          'by_timezone' => $byTimezone,
        ],
      ]);
    } catch (\Exception $e) {
      $this->setJsonResponse([
        'success' => false,
        'error' => $e->getMessage(),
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
