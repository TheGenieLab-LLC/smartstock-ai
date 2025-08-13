from fastapi import FastAPI
import uvicorn

app = FastAPI(title="SmartStock ML API")

@app.post("/api/ml/predict")
async def predict(data: dict):
    # Simple fallback prediction
    days = data.get('forecast_days', 30)
    sales_data = data.get('sales_data', [])

    if not sales_data:
        avg_sales = 0
    else:
        recent_sales = sales_data[-7:] if len(sales_data) >= 7 else sales_data
        avg_sales = sum(item.get('quantity', 0) for item in recent_sales) / len(recent_sales)

    predictions = []
    for i in range(days):
        predictions.append({
            "quantity": avg_sales,
            "lower_bound": avg_sales * 0.8,
            "upper_bound": avg_sales * 1.2,
            "model": "simple_average",
            "confidence": 0.7
        })

    return {"predictions": predictions}

if __name__ == "__main__":
    uvicorn.run(app, host="0.0.0.0", port=8001)
