<?php

namespace Hubleto\App\Custom\IpInfoTest\Controllers;

use Hubleto\App\Custom\IpInfoTest\Models\FavoriteIp;

class Statistics extends \Hubleto\Erp\Controller
{
  public function getBreadcrumbs(): array
  {
    return array_merge(parent::getBreadcrumbs(), [
      ['url' => 'ipinfotest', 'content' => $this->translate('IP Lookup')],
      ['url' => 'ipinfotest/statistics', 'content' => $this->translate('Statistics')],
    ]);
  }

  public function prepareView(): void
  {
    parent::prepareView();
    
    try {
      $pdo = $this->db()->connection;
      
      // Get statistics by timezone
      $stmt = $pdo->query("SELECT timezone, COUNT(*) as count FROM ip_info_favorites WHERE timezone IS NOT NULL AND timezone != '' GROUP BY timezone ORDER BY count DESC");
      $timezoneStats = $stmt->fetchAll(\PDO::FETCH_ASSOC);
      
      // Get statistics by country
      $stmt = $pdo->query("SELECT country, country_code, COUNT(*) as count FROM ip_info_favorites WHERE country IS NOT NULL AND country != '' GROUP BY country, country_code ORDER BY count DESC");
      $countryStats = $stmt->fetchAll(\PDO::FETCH_ASSOC);
      
      // Get total count
      $stmt = $pdo->query("SELECT COUNT(*) as total FROM ip_info_favorites");
      $totalCount = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;
      
      $this->viewParams['timezoneStats'] = $timezoneStats;
      $this->viewParams['countryStats'] = $countryStats;
      $this->viewParams['totalCount'] = $totalCount;
    } catch (\Exception $e) {
      $this->viewParams['timezoneStats'] = [];
      $this->viewParams['countryStats'] = [];
      $this->viewParams['totalCount'] = 0;
      $this->viewParams['error'] = $e->getMessage();
    }
    
    $this->setView('@Hubleto:App:Custom:IpInfoTest/Statistics.twig');
  }
}
