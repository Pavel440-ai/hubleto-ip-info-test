<?php

/**
 * IpInfoTest - Hubleto Custom Application
 * 
 * This application allows users to:
 * - Look up IP address information using external API
 * - Save favorite IP addresses to database
 * - View statistics by country and timezone
 * 
 * @author Your Name
 * @version 1.0.0
 */

namespace Hubleto\App\Custom\IpInfoTest;

/**
 * Main application loader class
 * 
 * Registers routes, menu items and settings for the IpInfoTest application.
 */
class Loader extends \Hubleto\Framework\App
{
  /**
   * Initialize application routes and menu items
   */
  public function init(): void
  {
    parent::init();

    // Register application routes
    $this->router()->get([
      '/^ipinfotest\/?$/' => Controllers\Home::class,
      '/^ipinfotest\/favorites\/?$/' => Controllers\Favorites::class,
      '/^ipinfotest\/favorites\/add\/?$/' => ['controller' => Controllers\Favorites::class, 'vars' => ['recordId' => -1]],
      '/^ipinfotest\/favorites\/(?<recordId>\d+)\/?$/' => Controllers\Favorites::class,
      '/^ipinfotest\/statistics\/?$/' => Controllers\Statistics::class,
      '/^ipinfotest\/api\/lookup\/?$/' => Controllers\Api\Lookup::class,
      '/^ipinfotest\/api\/save-favorite\/?$/' => Controllers\Api\SaveFavorite::class,
      '/^ipinfotest\/api\/favorites\/?$/' => Controllers\Api\Favorites::class,
      '/^ipinfotest\/api\/statistics\/?$/' => Controllers\Api\Statistics::class,
      '/^ipinfotest\/api\/delete-favorite\/?$/' => Controllers\Api\DeleteFavorite::class,
      
    ]);

    // Add menu items
    $appMenu = $this->getService(\Hubleto\App\Community\Desktop\AppMenuManager::class);
    $appMenu->addItem($this, 'ipinfotest', $this->translate('IP Lookup'), 'fas fa-search');
    $appMenu->addItem($this, 'ipinfotest/favorites', $this->translate('Favorites'), 'fas fa-star');
    $appMenu->addItem($this, 'ipinfotest/statistics', $this->translate('Statistics'), 'fas fa-chart-bar');

    
  }

  /**
   * Install database tables for the application
   * 
   * @param int $round Installation round number
   */
  public function installTables(int $round): void
  {
    if ($round == 1) {
      $mFavoriteIp = $this->getModel(Models\FavoriteIp::class);
      $mFavoriteIp->dropTableIfExists()->install();
    }
  }

  /**
   * Generate demo data for testing
   * Creates sample favorite IP addresses (Google DNS and Cloudflare)
   */
  public function generateDemoData(): void
  {
    $mFavoriteIp = $this->getModel(Models\FavoriteIp::class);
    
    $mFavoriteIp->record->recordCreate([
      'ip_address' => '8.8.8.8',
      'country' => 'United States',
      'country_code' => 'US',
      'city' => 'Mountain View',
      'region' => 'California',
      'timezone' => 'America/Los_Angeles',
      'isp' => 'Google LLC',
      'org' => 'Google Public DNS',
    ]);
    
    $mFavoriteIp->record->recordCreate([
      'ip_address' => '1.1.1.1',
      'country' => 'Australia',
      'country_code' => 'AU',
      'city' => 'Sydney',
      'region' => 'New South Wales',
      'timezone' => 'Australia/Sydney',
      'isp' => 'Cloudflare Inc',
      'org' => 'Cloudflare DNS',
    ]);
  }
}