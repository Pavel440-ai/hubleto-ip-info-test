<?php

/**
 * API Controller for Deleting Favorite IP Addresses
 * 
 * Removes IP address from favorites by ID.
 * 
 * @endpoint GET /ipinfotest/api/delete-favorite?id=X
 */

namespace Hubleto\App\Custom\IpInfoTest\Controllers\Api;

class DeleteFavorite extends \Hubleto\Erp\Controller
{
  public function prepareView(): void
  {
    parent::prepareView();
    
    $id = $_GET['id'] ?? '';
    
    if (empty($id) || !is_numeric($id)) {
      $this->setJsonResponse([
        'success' => false,
        'error' => 'Valid ID is required',
      ]);
      return;
    }
    
    try {
      $pdo = $this->db()->connection;
      
      // Delete the record
      $stmt = $pdo->prepare("DELETE FROM ip_info_favorites WHERE id = ?");
      $stmt->execute([(int)$id]);
      
      if ($stmt->rowCount() > 0) {
        $this->setJsonResponse([
          'success' => true,
          'message' => 'IP address deleted from favorites',
        ]);
      } else {
        $this->setJsonResponse([
          'success' => false,
          'error' => 'Record not found',
        ]);
      }
    } catch (\Exception $e) {
      $this->setJsonResponse([
        'success' => false,
        'error' => 'Error deleting: ' . $e->getMessage(),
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
