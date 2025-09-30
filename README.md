## Currency Conversion API

This is a Laravel API that converts money from one currency to another using Fixer.io. The conversion results are saved into the database.

### Setup

Clone the project:
git clone https://github.com/milaNasteva/currency-ap.git
cd currency-ap


Copy the env file:

cp .env.example .env


Edit .env with your database and Fixer API key:

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=currency
DB_USERNAME=mila
DB_PASSWORD=root

FIXER_KEY=your_api_key_here


Start Docker:

docker-compose up -d --build


Install dependencies and run migrations:

docker exec -it app composer install
docker exec -it app php artisan migrate

### API Endpoint

POST /api/admin/convert

Request body
{
  "source_currency": "USD",
  "target_currency": "EUR",
  "value": 100
}

Example call
curl -X POST http://localhost:8000/api/convert \
  -H "Content-Type: application/json" \
  -d '{"source_currency":"USD","target_currency":"EUR","value":100}'

Example response
{
  "success": true,
  "id": 1,
  "timestamp": "2025-09-30 12:45:00",
  "provider": "fixer",
  "source_currency": "USD",
  "target_currency": "EUR",
  "value": 100,
  "converted_value": 85.30,
  "exchange_rate": 0.853,
  "meta": {
    "raw_rates": {
      "USD": 1.172291,
      "EUR": 1
    }
  }
}

### Testing

Run tests with:

php artisan test --filter ConversionTest

### Database

Converted values are stored in the conversions table.

You can connect to MySQL inside Docker with:

docker exec -it db mysql -u root -p