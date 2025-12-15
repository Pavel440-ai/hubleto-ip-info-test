<?php

namespace Hubleto\App\Custom\IpInfoTest\Controllers\Api;

class Favorites extends \Hubleto\Erp\Controller
{
  public function prepareView(): void
  {
    parent::prepareView();
    
    try {
      $pdo = $this->db()->connection;
      $stmt = $pdo->query("SELECT * FROM ip_info_favorites ORDER BY id DESC");
      $data = $stmt->fetchAll(\PDO::FETCH_ASSOC);
      
      $this->setJsonResponse([
        'success' => true,
        'data' => $data,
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
