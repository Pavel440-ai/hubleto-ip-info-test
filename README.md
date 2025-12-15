# IpInfoTest - Hubleto Custom Application

A custom Hubleto application for looking up IP address information using external APIs.

## Features

1. **IP Lookup** - Get detailed information about any IP address
2. **Save to Favorites** - Store IP addresses with their information in database
3. **View Favorites** - Browse and manage saved IP addresses
4. **Statistics** - View statistics by country and timezone
5. **Delete Favorites** - Remove IP addresses from favorites

## Installation

1. Copy the `IpInfoTest` folder to your Hubleto `src/apps/` directory
2. Run database migrations or create the table manually:

```sql
CREATE TABLE IF NOT EXISTS ip_info_favorites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ip_address VARCHAR(45) NOT NULL,
  country VARCHAR(100),
  country_code VARCHAR(10),
  region VARCHAR(100),
  city VARCHAR(100),
  zip VARCHAR(20),
  lat VARCHAR(20),
  lon VARCHAR(20),
  timezone VARCHAR(100),
  isp VARCHAR(255),
  org VARCHAR(255),
  as_info VARCHAR(255),
  date_added DATE,
  INDEX idx_ip (ip_address)
);
```

3. Clear Hubleto cache if needed

## Structure

```
IpInfoTest/
├── Loader.php              # Main application loader
├── manifest.yaml           # Application manifest
├── Controllers/
│   ├── Home.php           # Home page controller
│   ├── Favorites.php      # Favorites page controller
│   ├── Statistics.php     # Statistics page controller
│   └── Api/
│       ├── Lookup.php         # IP lookup API
│       ├── SaveFavorite.php   # Save to favorites API
│       ├── DeleteFavorite.php # Delete from favorites API
│       ├── Favorites.php      # List favorites API
│       └── Statistics.php     # Statistics API
├── Models/
│   └── FavoriteIp.php     # Database model
└── Views/
    ├── Home.twig          # Home page template
    ├── Favorites.twig     # Favorites page template
    └── Statistics.twig    # Statistics page template
```

## API Endpoints

- `GET /ipinfotest/api/lookup?ip=X.X.X.X` - Lookup IP information
- `POST /ipinfotest/api/save-favorite` - Save IP to favorites
- `GET /ipinfotest/api/delete-favorite?id=X` - Delete from favorites
- `GET /ipinfotest/api/favorites` - List all favorites
- `GET /ipinfotest/api/statistics` - Get statistics

## External API

This application uses [ip-api.com](http://ip-api.com) for IP geolocation data.

## Author

Created as a test task for PHP Developer position.

## License

MIT License
