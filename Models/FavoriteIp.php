<?php

/**
 * FavoriteIp Model - Database model for storing favorite IP addresses
 * 
 * Table: ip_info_favorites
 * 
 * Stores IP address information including:
 * - IP address, country, city, region
 * - Timezone, ISP, organization
 * - Geolocation coordinates (lat/lon)
 */

namespace Hubleto\App\Custom\IpInfoTest\Models;

use Hubleto\Erp\Model;
use Hubleto\Framework\Db\Column\Varchar;
use Hubleto\Framework\Db\Column\Text;
use Hubleto\Framework\Db\Column\Date;
use Hubleto\Framework\Description\Table;

class FavoriteIp extends Model
{
  public string $table = 'ip_info_favorites';
  public ?string $lookupSqlValue = '{%TABLE%}.ip_address';

  public function describeColumns(): array
  {
    return array_merge([
      'ip_address' => (new Varchar($this, $this->translate('IP Address')))
        ->setRequired()
        ->setDefaultVisible(),
      'country' => (new Varchar($this, $this->translate('Country')))
        ->setDefaultVisible(),
      'country_code' => (new Varchar($this, $this->translate('Country Code'))),
      'region' => (new Varchar($this, $this->translate('Region'))),
      'city' => (new Varchar($this, $this->translate('City')))
        ->setDefaultVisible(),
      'zip' => (new Varchar($this, $this->translate('ZIP Code'))),
      'lat' => (new Varchar($this, $this->translate('Latitude'))),
      'lon' => (new Varchar($this, $this->translate('Longitude'))),
      'timezone' => (new Varchar($this, $this->translate('Timezone')))
        ->setDefaultVisible(),
      'isp' => (new Varchar($this, $this->translate('ISP')))
        ->setDefaultVisible(),
      'org' => (new Varchar($this, $this->translate('Organization'))),
      'as_info' => (new Varchar($this, $this->translate('AS Info'))),
      'date_added' => (new Date($this, $this->translate('Date Added')))
        ->setReadonly()
        ->setRequired()
        ->setDefaultValue(date('Y-m-d'))
        ->setDefaultVisible(),
    ], parent::describeColumns());
  }

  public function describeTable(): Table
  {
    $description = parent::describeTable();
    $description->ui['title'] = $this->translate('Favorite IP Addresses');
    $description->ui['addButtonText'] = $this->translate('Add IP');
    $description->show(['header', 'fulltextSearch', 'columnSearch']);
    $description->hide(['footer']);
    return $description;
  }

  public function indexes(array $indexes = []): array
  {
    return parent::indexes([
      'ip_address' => [
        'type' => 'index',
        'columns' => [
          'ip_address' => [
            'order' => 'asc',
          ],
        ],
      ],
    ]);
  }
}
