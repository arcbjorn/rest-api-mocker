# REST API Mocker

Create mock REST APIs for testing and development with custom responses and scenarios.

## Features

- Define mock endpoints with custom responses
- Delay simulation
- Error scenario testing
- Request/response logging
- Dynamic responses with Faker
- OpenAPI/Swagger import
- Conditional responses based on headers/params
- CORS support

## Usage

```php
// Define mock endpoint
Mock::endpoint('/api/users')
    ->method('GET')
    ->response([
        ['id' => 1, 'name' => 'John'],
        ['id' => 2, 'name' => 'Jane']
    ])
    ->status(200);

// With delay
Mock::endpoint('/api/slow')
    ->delay(2000); // 2 seconds

// Error scenario
Mock::endpoint('/api/error')
    ->status(500)
    ->response(['error' => 'Server error']);

// Dynamic response
Mock::endpoint('/api/random')
    ->faker(function($faker) {
        return [
            'name' => $faker->name,
            'email' => $faker->email
        ];
    });
```

## Config File

```json
{
  "/api/users": {
    "GET": {
      "status": 200,
      "response": [...]
    },
    "POST": {
      "status": 201,
      "response": {"id": "{{uuid}}"}
    }
  }
}
```

## CLI

```bash
# Start mock server
php artisan mock:serve --port=8080

# Import OpenAPI spec
php artisan mock:import openapi.yaml
```

## Requirements

- PHP 7.3+
- Laravel 6.0
