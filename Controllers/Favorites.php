<?php

namespace Hubleto\App\Custom\IpInfoTest\Controllers;

class Favorites extends \Hubleto\Erp\Controller
{
  public function getBreadcrumbs(): array
  {
    return array_merge(parent::getBreadcrumbs(), [
      ['url' => 'ipinfotest', 'content' => $this->translate('IP Lookup')],
      ['url' => 'ipinfotest/favorites', 'content' => $this->translate('Favorites')],
    ]);
  }

  public function prepareView(): void
  {
    parent::prepareView();
    $this->setView('@Hubleto:App:Custom:IpInfoTest/Favorites.twig');
  }
}
