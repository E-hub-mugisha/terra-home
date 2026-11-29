# Marketplace → Terra Home: featured properties API

Terra Home (www.terra.rw) shows a **Featured properties** section built from live
marketplace data. The marketplace app has to expose one read-only JSON endpoint.

## Endpoint

```
GET {TERRA_MARKETPLACE_API_URL}/featured-properties?limit=6
Accept: application/json
Authorization: Bearer <token>   (optional, only if TERRA_MARKETPLACE_API_TOKEN is set)
```

## Response

```json
{
  "data": [
    {
      "id": 42,
      "title": "4-bedroom villa in Kibagabaga",
      "url": "https://marketplace.terra.rw/properties/4-bedroom-villa-kibagabaga",
      "image": "https://marketplace.terra.rw/storage/properties/42/cover.jpg",
      "purpose": "sale",
      "type": "house",
      "location": "Kibagabaga, Gasabo",
      "price": 250000000,
      "currency": "RWF",
      "bedrooms": 4,
      "bathrooms": 3,
      "area_sqm": 420,
      "is_verified": true
    }
  ]
}
```

| Field | Required | Notes |
|---|---|---|
| `title` | yes | Items without a title are skipped |
| `url` | yes | Absolute `http(s)` link to the listing page; items without one are skipped |
| `image` | no | Absolute `http(s)` URL; a placeholder icon is shown when missing |
| `purpose` | no | `sale` (default) or `rent`; rent prices are shown "/ month" |
| `type` | no | e.g. `house`, `apartment`, `land`, `design` |
| `location` | no | Display text |
| `price` | no | Number, no formatting |
| `currency` | no | Defaults to `RWF` |
| `bedrooms`, `bathrooms`, `area_sqm` | no | Positive integers |
| `is_verified` | no | Shows the verified badge |

Terra Home caches the response for 10 minutes and waits at most 3 seconds. If the API is
down, it keeps showing the last good result. If it has never succeeded, the section is hidden.

## Example implementation (marketplace app, Laravel)

Adjust model and column names to the marketplace schema.

```php
// routes/api.php
use App\Http\Controllers\Api\FeaturedPropertyController;

Route::get('/featured-properties', FeaturedPropertyController::class)
    ->middleware('throttle:60,1');
```

```php
// app/Http/Controllers/Api/FeaturedPropertyController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;

class FeaturedPropertyController extends Controller
{
    public function __invoke(Request $request)
    {
        $limit = min((int) $request->query('limit', 6), 12);

        $properties = Property::query()
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->limit($limit)
            ->get();

        return response()->json([
            'data' => $properties->map(fn (Property $p) => [
                'id' => $p->id,
                'title' => $p->title,
                'url' => route('properties.show', $p),
                'image' => $p->cover_image_url,
                'purpose' => $p->purpose,          // 'sale' | 'rent'
                'type' => $p->type,
                'location' => $p->location_label,
                'price' => $p->price,
                'currency' => $p->currency ?? 'RWF',
                'bedrooms' => $p->bedrooms,
                'bathrooms' => $p->bathrooms,
                'area_sqm' => $p->area_sqm,
                'is_verified' => (bool) $p->is_verified,
            ]),
        ]);
    }
}
```

The data is public listing info, so a token is optional. To require one, check
`$request->bearerToken()` against a secret in the marketplace's `.env`, and set the same
value as `TERRA_MARKETPLACE_API_TOKEN` in Terra Home.

## Turning it on in Terra Home

```
TERRA_MARKETPLACE_API_URL=https://marketplace.terra.rw/api
TERRA_MARKETPLACE_API_TOKEN=            # optional
```

Then run `php artisan config:clear`. To refresh immediately instead of waiting for the
cache, run `php artisan cache:forget terra.marketplace.featured`.
