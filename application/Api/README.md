# Weather API Integration

## Endpoint

### POST /api/weather

## Input Parameters
- **coordinates** (string, format: "latitude,longitude") - mandatory
- **location** (string) - mandatory
- **format** (string, default: "j1") - optional

## Response Structure
- **status**: true/false
- **message**: success/error message
- **error**: null/error details
- **data**: weather details or null

## Error Messages
- 400 Bad Request: Either coordinates or location must be provided.
- 400 Bad Request: Invalid coordinates format. Use latitude,longitude.

## Usage Example

### Request
```
POST /api/weather
{
    "coordinates": "40.7128,-74.0060",
    "location": "",
    "format": "j1"
}
```

### Response
```
{
    "status": true,
    "message": "success",
    "error": null,
    "data": { ... }
}
```