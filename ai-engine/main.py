import os
import json
import math
from typing import List, Dict, Any, Optional
from fastapi import FastAPI, HTTPException, Security, Depends
from fastapi.security.api_key import APIKeyHeader
from pydantic import BaseModel
import pandas as pd
import numpy as np

app = FastAPI(title="Candidate Screening AI Engine", version="1.0.0")

# Security API Key setup
API_KEY_NAME = "X-API-KEY"
api_key_header = APIKeyHeader(name=API_KEY_NAME, auto_error=False)

# Get API key from environment variable
AI_ENGINE_KEY = os.getenv("AI_ENGINE_KEY", "secret-api-key-12345")

async def get_api_key(header_key: str = Depends(api_key_header)):
    if header_key == AI_ENGINE_KEY:
        return header_key
    raise HTTPException(status_code=403, detail="Could not validate credentials (Invalid API Key)")

# Model storage path
MODEL_PATH = os.path.join(os.path.dirname(__file__), "model.json")

# Continuous columns to discretize
NUMERICAL_COLS = [
    "ssc_percentage",
    "hsc_percentage",
    "degree_percentage",
    "emp_test_percentage",
    "mba_percent"
]

def discretize_value(col_name: str, val: Any) -> str:
    try:
        fval = float(val)
        if col_name in ["degree_percentage", "mba_percent"]:
            # GPA/IPK scale (0.0 - 4.0)
            if fval < 2.0:
                return "Rendah"
            elif fval <= 3.0:
                return "Sedang"
            else:
                return "Tinggi"
        else:
            # Percentage scale (0 - 100)
            if fval < 50.0:
                return "Rendah"
            elif fval <= 75.0:
                return "Sedang"
            else:
                return "Tinggi"
    except (ValueError, TypeError):
        return str(val)

class CandidateData(BaseModel):
    gender: str
    ssc_percentage: Any
    ssc_board: str
    hsc_percentage: Any
    hsc_board: str
    hsc_subject: str
    degree_percentage: Any
    undergrad_degree: str
    work_experience: str
    emp_test_percentage: Any
    specialisation: str
    mba_percent: Any
    status: Optional[str] = None # 'Placed' or 'Not Placed', only required for training

class TrainRequest(BaseModel):
    data: List[CandidateData]

class PredictRequest(BaseModel):
    gender: str
    ssc_percentage: Any
    ssc_board: str
    hsc_percentage: Any
    hsc_board: str
    hsc_subject: str
    degree_percentage: Any
    undergrad_degree: str
    work_experience: str
    emp_test_percentage: Any
    specialisation: str
    mba_percent: Any

class BulkPredictRequest(BaseModel):
    data: List[Dict[str, Any]] # Will contain applicant ID and feature values

# Global variable to hold trained model in memory
_MODEL_CACHE: Optional[Dict[str, Any]] = None

def load_model() -> Dict[str, Any]:
    global _MODEL_CACHE
    if _MODEL_CACHE is not None:
        return _MODEL_CACHE
    
    if os.path.exists(MODEL_PATH):
        try:
            with open(MODEL_PATH, "r") as f:
                _MODEL_CACHE = json.load(f)
                return _MODEL_CACHE
        except Exception:
            pass
    return {}

def save_model(model_data: Dict[str, Any]):
    global _MODEL_CACHE
    _MODEL_CACHE = model_data
    with open(MODEL_PATH, "w") as f:
        json.dump(model_data, f, indent=4)

@app.get("/")
def index():
    model = load_model()
    is_trained = bool(model)
    return {
        "status": "online",
        "model_trained": is_trained,
        "metrics": model.get("metrics", {}) if is_trained else None
    }

@app.post("/train")
def train_model(payload: TrainRequest, api_key: str = Depends(get_api_key)):
    records = []
    for item in payload.data:
        if item.status is None:
            continue
        
        # Discretize numerical features
        record = {
            "gender": item.gender,
            "ssc_percentage": discretize_value("ssc_percentage", item.ssc_percentage),
            "ssc_board": item.ssc_board,
            "hsc_percentage": discretize_value("hsc_percentage", item.hsc_percentage),
            "hsc_board": item.hsc_board,
            "hsc_subject": item.hsc_subject,
            "degree_percentage": discretize_value("degree_percentage", item.degree_percentage),
            "undergrad_degree": item.undergrad_degree,
            "work_experience": item.work_experience,
            "emp_test_percentage": discretize_value("emp_test_percentage", item.emp_test_percentage),
            "specialisation": item.specialisation,
            "mba_percent": discretize_value("mba_percent", item.mba_percent),
            "status": item.status
        }
        records.append(record)
    
    if len(records) < 10:
        raise HTTPException(status_code=400, detail="Too few training samples. Minimum is 10.")
    
    df = pd.DataFrame(records)
    total_samples = len(df)
    
    # Split into 80% train and 20% test for evaluation
    df_shuffled = df.sample(frac=1, random_state=42).reset_index(drop=True)
    split_idx = int(total_samples * 0.8)
    train_df = df_shuffled.iloc[:split_idx]
    test_df = df_shuffled.iloc[split_idx:]
    
    # Train Naive Bayes helper
    def train_nb(data_df):
        classes = data_df["status"].unique().tolist()
        class_counts = data_df["status"].value_counts().to_dict()
        total_train = len(data_df)
        
        # Priors
        priors = {}
        for c in classes:
            priors[c] = (class_counts[c] + 1) / (total_train + len(classes))
            
        # Conditionals
        conditionals = {}
        features = [col for col in data_df.columns if col != "status"]
        
        for feature in features:
            conditionals[feature] = {}
            unique_vals = df[feature].unique().tolist() # Get vocabulary from full dataset
            vocab_size = len(unique_vals)
            
            for val in unique_vals:
                conditionals[feature][val] = {}
                for c in classes:
                    # Count how many times feature has val in class c
                    subset = data_df[(data_df["status"] == c) & (data_df[feature] == val)]
                    count = len(subset)
                    # Laplace smoothing
                    prob = (count + 1) / (class_counts[c] + vocab_size)
                    conditionals[feature][val][c] = prob
                    
        return {
            "classes": classes,
            "priors": priors,
            "conditionals": conditionals,
            "features": features
        }

    # Evaluate test accuracy
    model_eval = train_nb(train_df)
    correct_eval = 0
    for _, row in test_df.iterrows():
        best_class = None
        max_log_prob = -float("inf")
        for c in model_eval["classes"]:
            log_prob = math.log(model_eval["priors"][c])
            for feat in model_eval["features"]:
                val = row[feat]
                # If a value was never seen in training at all, smooth with default tiny prob
                cond_prob = model_eval["conditionals"][feat].get(val, {}).get(c, 1.0 / (len(train_df) + 1))
                log_prob += math.log(cond_prob)
            if log_prob > max_log_prob:
                max_log_prob = log_prob
                best_class = c
        if best_class == row["status"]:
            correct_eval += 1
            
    eval_accuracy = correct_eval / len(test_df) if len(test_df) > 0 else 1.0
    
    # Now train on the entire dataset for deployment
    final_model = train_nb(df)
    
    # Compute training accuracy
    correct_train = 0
    for _, row in df.iterrows():
        best_class = None
        max_log_prob = -float("inf")
        for c in final_model["classes"]:
            log_prob = math.log(final_model["priors"][c])
            for feat in final_model["features"]:
                val = row[feat]
                cond_prob = final_model["conditionals"][feat].get(val, {}).get(c, 1.0 / (total_samples + 1))
                log_prob += math.log(cond_prob)
            if log_prob > max_log_prob:
                max_log_prob = log_prob
                best_class = c
        if best_class == row["status"]:
            correct_train += 1
    train_accuracy = correct_train / total_samples
    
    # Save model data
    model_data = {
        "classes": final_model["classes"],
        "priors": final_model["priors"],
        "conditionals": final_model["conditionals"],
        "features": final_model["features"],
        "metrics": {
            "total_samples": total_samples,
            "train_accuracy": round(train_accuracy, 4),
            "test_accuracy": round(eval_accuracy, 4),
        }
    }
    
    save_model(model_data)
    
    return {
        "status": "success",
        "message": "Model trained successfully",
        "metrics": model_data["metrics"]
    }

@app.post("/predict")
def predict(payload: PredictRequest, api_key: str = Depends(get_api_key)):
    model = load_model()
    if not model:
        raise HTTPException(status_code=400, detail="Model has not been trained yet. Please trigger training first.")
        
    # Convert input to discretized features
    input_features = {
        "gender": payload.gender,
        "ssc_percentage": discretize_value("ssc_percentage", payload.ssc_percentage),
        "ssc_board": payload.ssc_board,
        "hsc_percentage": discretize_value("hsc_percentage", payload.hsc_percentage),
        "hsc_board": payload.hsc_board,
        "hsc_subject": payload.hsc_subject,
        "degree_percentage": discretize_value("degree_percentage", payload.degree_percentage),
        "undergrad_degree": payload.undergrad_degree,
        "work_experience": payload.work_experience,
        "emp_test_percentage": discretize_value("emp_test_percentage", payload.emp_test_percentage),
        "specialisation": payload.specialisation,
        "mba_percent": discretize_value("mba_percent", payload.mba_percent)
    }
    
    # Calculate Naive Bayes probabilities
    classes = model["classes"]
    priors = model["priors"]
    conditionals = model["conditionals"]
    features = model["features"]
    
    posteriors = {}
    total_samples = model["metrics"]["total_samples"]
    
    for c in classes:
        # We start with the prior
        prob = priors[c]
        for feat in features:
            val = input_features[feat]
            # Get conditional probability, apply fallback smoothing if feature value is unseen
            cond_prob = conditionals[feat].get(val, {}).get(c, 1.0 / (total_samples + 1))
            prob *= cond_prob
        posteriors[c] = prob
        
    # Normalize probabilities
    sum_probs = sum(posteriors.values())
    if sum_probs > 0:
        normalized_probs = {c: p / sum_probs for c, p in posteriors.items()}
    else:
        # Fallback to priors
        normalized_probs = priors.copy()
        
    # Get class with highest probability
    predicted_class = max(normalized_probs, key=normalized_probs.get)
    predicted_prob = normalized_probs[predicted_class]
    
    return {
        "status": "success",
        "prediction": predicted_class,
        "probability": round(predicted_prob, 4),
        "probabilities": {c: round(p, 4) for c, p in normalized_probs.items()},
        "input_discretized": input_features
    }

@app.post("/bulk-predict")
def bulk_predict(payload: BulkPredictRequest, api_key: str = Depends(get_api_key)):
    model = load_model()
    if not model:
        raise HTTPException(status_code=400, detail="Model has not been trained yet. Please trigger training first.")
        
    classes = model["classes"]
    priors = model["priors"]
    conditionals = model["conditionals"]
    features = model["features"]
    total_samples = model["metrics"]["total_samples"]
    
    results = []
    for candidate in payload.data:
        cand_id = candidate.get("id")
        
        # Discretize continuous fields
        input_features = {
            "gender": candidate.get("gender"),
            "ssc_percentage": discretize_value("ssc_percentage", candidate.get("ssc_percentage")),
            "ssc_board": candidate.get("ssc_board"),
            "hsc_percentage": discretize_value("hsc_percentage", candidate.get("hsc_percentage")),
            "hsc_board": candidate.get("hsc_board"),
            "hsc_subject": candidate.get("hsc_subject"),
            "degree_percentage": discretize_value("degree_percentage", candidate.get("degree_percentage")),
            "undergrad_degree": candidate.get("undergrad_degree"),
            "work_experience": candidate.get("work_experience"),
            "emp_test_percentage": discretize_value("emp_test_percentage", candidate.get("emp_test_percentage")),
            "specialisation": candidate.get("specialisation"),
            "mba_percent": discretize_value("mba_percent", candidate.get("mba_percent"))
        }
        
        posteriors = {}
        for c in classes:
            prob = priors[c]
            for feat in features:
                val = input_features[feat]
                cond_prob = conditionals[feat].get(val, {}).get(c, 1.0 / (total_samples + 1))
                prob *= cond_prob
            posteriors[c] = prob
            
        sum_probs = sum(posteriors.values())
        if sum_probs > 0:
            normalized_probs = {c: p / sum_probs for c, p in posteriors.items()}
        else:
            normalized_probs = priors.copy()
            
        predicted_class = max(normalized_probs, key=normalized_probs.get)
        predicted_prob = normalized_probs[predicted_class]
        
        results.append({
            "applicant_id": cand_id,
            "prediction": predicted_class,
            "probability": round(predicted_prob, 4),
            "probabilities": {c: round(p, 4) for c, p in normalized_probs.items()}
        })
        
    return {
        "status": "success",
        "predictions": results
    }
