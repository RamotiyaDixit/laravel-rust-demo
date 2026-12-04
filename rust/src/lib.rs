use axum::{http::StatusCode, routing::{get, post}, Json, Router};
use serde::{Deserialize, Serialize};
use std::collections::HashMap;

#[derive(Debug, Deserialize)]
pub struct TextRequest {
    pub text: String,
}

#[derive(Debug, Serialize, PartialEq)]
pub struct WordFrequency {
    pub word: String,
    pub count: usize,
}

#[derive(Debug, Serialize)]
pub struct TextResponse {
    pub word_count: usize,
    pub character_count: usize,
    pub top_words: Vec<WordFrequency>,
}

#[derive(Debug, Deserialize)]
pub struct NumbersRequest {
    pub numbers: Vec<f64>,
}

#[derive(Debug, Serialize)]
pub struct NumbersResponse {
    pub count: usize,
    pub sum: f64,
    pub mean: f64,
    pub median: f64,
    pub min: f64,
    pub max: f64,
}

#[derive(Debug, Serialize)]
struct ErrorResponse {
    error: &'static str,
}

pub fn router() -> Router {
    Router::new()
        .route("/health", get(|| async { Json(serde_json::json!({"status": "ok"})) }))
        .route("/analyze/text", post(analyze_text))
        .route("/analyze/numbers", post(analyze_numbers))
}

async fn analyze_text(Json(payload): Json<TextRequest>) -> Result<Json<TextResponse>, (StatusCode, Json<ErrorResponse>)> {
    if payload.text.len() > 40_000 {
        return Err((StatusCode::UNPROCESSABLE_ENTITY, Json(ErrorResponse { error: "Text is too long" })));
    }
    Ok(Json(text_stats(&payload.text)))
}

pub fn text_stats(text: &str) -> TextResponse {
    let words: Vec<String> = text.split_whitespace()
        .map(|s| s.trim_matches(|c: char| !c.is_alphanumeric()).to_lowercase())
        .filter(|word| !word.is_empty()).collect();
    let mut counts: HashMap<String, usize> = HashMap::new();
    for word in &words {
        *counts.entry(word.clone()).or_insert(0) += 1;
    }
    let mut top_words: Vec<WordFrequency> = counts.into_iter()
        .map(|(word, count)| WordFrequency { word, count }).collect();
    top_words.sort_by(|a, b| b.count.cmp(&a.count).then(a.word.cmp(&b.word)));
    top_words.truncate(5);
    TextResponse { word_count: words.len(), character_count: text.chars().count(), top_words }
}

async fn analyze_numbers(Json(payload): Json<NumbersRequest>) -> Result<Json<NumbersResponse>, (StatusCode, Json<ErrorResponse>)> {
    match number_stats(&payload.numbers) {
        Some(result) => Ok(Json(result)),
        None => Err((StatusCode::UNPROCESSABLE_ENTITY, Json(ErrorResponse { error: "Provide 1 to 100 finite numbers" }))),
    }
}

pub fn number_stats(numbers: &[f64]) -> Option<NumbersResponse> {
    if numbers.is_empty() || numbers.len() > 100 || numbers.iter().any(|v| !v.is_finite()) {
        return None;
    }
    let mut sorted = numbers.to_vec();
    sorted.sort_by(f64::total_cmp);
    let sum: f64 = sorted.iter().sum();
    if !sum.is_finite() { return None; }
    let count = sorted.len();
    let median = if count % 2 == 0 {
        (sorted[count / 2 - 1] / 2.0) + (sorted[count / 2] / 2.0)
    } else { sorted[count / 2] };
    let mean = sum / count as f64;
    if !mean.is_finite() || !median.is_finite() { return None; }
    Some(NumbersResponse { count, sum, mean, median, min: sorted[0], max: sorted[count - 1] })
}

#[cfg(test)]
mod tests {
    use super::*;

    #[test]
    fn text_counts_words_and_unicode_characters() {
        let result = text_stats("Rust rust! café");
        assert_eq!(result.word_count, 3);
        assert_eq!(result.character_count, 15);
        assert_eq!(result.top_words[0], WordFrequency { word: "rust".into(), count: 2 });
    }

    #[test]
    fn numeric_stats_work_for_even_length_dataset() {
        let result = number_stats(&[4., 2., 10., 8.]).unwrap();
        assert_eq!(result.mean, 6.);
        assert_eq!(result.median, 6.);
        assert_eq!(result.min, 2.);
        assert_eq!(result.max, 10.);
    }

    #[test]
    fn invalid_dataset_is_rejected() {
        assert!(number_stats(&[]).is_none());
        assert!(number_stats(&[f64::NAN]).is_none());
        assert!(number_stats(&[f64::INFINITY]).is_none());
    }
}
