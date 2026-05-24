import sys
import json
import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity
import numpy as np
import os

def main():
    try:
        # Get input JSON from command line argument
        if len(sys.argv) < 2:
            print(json.dumps({"error": "Missing input JSON argument."}))
            return
            
        input_data = json.loads(sys.argv[1])
        
        product_type = input_data.get('product_type', '')
        skin_type = input_data.get('skin_type', '')
        problems = input_data.get('problems', [])
        notable_effects = input_data.get('notable_effects', [])

        # Get absolute path to the dataset, assuming it's in the same directory as this script
        base_dir = os.path.dirname(os.path.abspath(__file__))
        csv_path = os.path.join(base_dir, "export_skincare.csv")
        
        # Load dataset
        if not os.path.exists(csv_path):
            print(json.dumps({"error": f"Dataset not found at {csv_path}"}))
            return

        skincare_df = pd.read_csv(csv_path, encoding='utf-8')
        
        # 1. Filter by Category (product_type)
        filtered_df = skincare_df[skincare_df['product_type'].str.lower() == product_type.lower()]
        
        if filtered_df.empty:
            print(json.dumps({"message": "No products found for this category.", "recommendations": []}))
            return

        # 2. Filter by Skin Type
        skin_type_col = skin_type.capitalize()
        if skin_type_col in filtered_df.columns:
            filtered_df = filtered_df[filtered_df[skin_type_col] == 1]
        else:
            filtered_df = filtered_df[filtered_df['skintype'].str.contains(skin_type, case=False, na=False)]

        if filtered_df.empty:
            print(json.dumps({"message": "No products found for this skin type and category.", "recommendations": []}))
            return

        filtered_df = filtered_df.reset_index(drop=True)

        # 3. Content-Based Filtering using TF-IDF on 'notable_effects'
        documents = filtered_df['notable_effects'].fillna("").tolist()
        
        query = " ".join(problems + notable_effects)
        documents.append(query)

        tf = TfidfVectorizer()
        tfidf_matrix = tf.fit_transform(documents)

        query_vector = tfidf_matrix[-1]
        product_vectors = tfidf_matrix[:-1]

        cosine_sim = cosine_similarity(query_vector, product_vectors).flatten()

        if np.max(cosine_sim) == 0:
            top_indices = [0, 1, 2][:len(filtered_df)]
        else:
            top_indices = cosine_sim.argsort()[-3:][::-1]

        recommendations = []
        for idx in top_indices:
            row = filtered_df.iloc[idx]
            
            # Helper function to handle potential NaNs
            def clean_val(val):
                return "" if pd.isna(val) else str(val)

            recommendations.append({
                "product_name": clean_val(row.get('product_name', '')),
                "brand": clean_val(row.get('brand', '')),
                "price": clean_val(row.get('price', '')),
                "description": clean_val(row.get('description', '')),
                "picture_src": clean_val(row.get('picture_src', '')),
                "notable_effects": clean_val(row.get('notable_effects', '')),
                "similarity_score": float(cosine_sim[idx])
            })

        print(json.dumps({
            "message": "Success",
            "recommendations": recommendations
        }))

    except Exception as e:
        print(json.dumps({"error": str(e)}))

if __name__ == "__main__":
    main()
