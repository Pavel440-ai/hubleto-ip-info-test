<?php

/**
 * Home Controller - Main page of IpInfoTest application
 * 
 * Displays the IP lookup form and user's current IP information.
 * Allows users to search for any IP address and view detailed information.
 */

namespace Hubleto\App\Custom\IpInfoTest\Controllers;

class Home extends \Hubleto\Erp\Controller
{
  public function getBreadcrumbs(): array
  {
    return array_merge(parent::getBreadcrumbs(), [
      ['url' => 'ipinfotest', 'content' => $this->translate('IP Lookup')],
    ]);
  }

  public function prepareView(): void
  {
    parent::prepareView();
    $this->setView('@Hubleto:App:Custom:IpInfoTest/Home.twig');
    
    // Get client IP address
    $clientIp = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    if (strpos($clientIp, ',') !== false) {
      $clientIp = trim(explode(',', $clientIp)[0]);
    }
    
    $this->viewParams['clientIp'] = $clientIp;
    $this->viewParams['now'] = date('Y-m-d H:i:s');
    
    // Try to get IP info if not localhost
    $ipInfo = null;
    if ($clientIp !== '127.0.0.1' && $clientIp !== '::1' && !str_starts_with($clientIp, '172.') && !str_starts_with($clientIp, '192.168.')) {
      $apiUrl = "https://api.techniknews.net/ipgeo/{$clientIp}";
      $context = stream_context_create(['http' => ['timeout' => 5]]);
      $response = @file_get_contents($apiUrl, false, $context);
      if ($response) {
        $ipInfo = json_decode($response, true);
      }
    }
    $this->viewParams['ipInfo'] = $ipInfo;
  }
}